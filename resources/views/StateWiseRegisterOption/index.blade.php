@foreach($modelPopFiles as $file)
    @include($file)
@endforeach
<div class="wrapper">
 <div class="content-page">
  <h1 class="mt-4">State Wise Register Options</h1>
  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Dashboard / Register Options</li>
  </ol>
  @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
  @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
  <div class="card">
   <div class="card-header d-flex justify-content-between">
     <h4 class="card-title">Registers Grouped by State</h4>
     <a href="{{ route('statewise-register-option.create') }}" class="btn btn-primary">Add Register</a>
   </div>
   <div class="card-body">
    <div class="table-responsive">
      <table id="datatablesSimple" data-datatable class="table table-striped table-bordered mt-4">
        <thead>
          <tr>
            <th>#</th>
            <th>State</th>
            <th>Register Count</th>
          </tr>
        </thead>
        <tbody>
        @php $i=1; @endphp
        @foreach($grouped as $g)
          <tr>
            <td>{{ $i++ }}</td>
            <td>{{ $g->state_name }}</td>
            <td>
             <a href="javascript:void(0)" class="view-registers" data-state-id="{{ $g->state_id }}" data-state-name="{{ $g->state_name }}">
                <span class="badge bg-primary">{{ $g->register_count }}</span>
             </a>
            </td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>
   </div>
  </div>
 </div>
</div>
<script>
$(document).ready(function(){
  $(document).on('click','.view-registers', function(){
    const sid = $(this).data('state-id');
    const sname = $(this).data('state-name');
    $('#registersModalLabel').html(`<strong style="font-size:1.3rem;">Registers for ${sname}</strong>`);
    $('#registersList').empty();
    $.get("{{ route('statewise-register-option.list') }}", { state_id: sid }, function(resp){
        if(resp.length===0){
            $('#registersList').html('<tr><td colspan="6">No registers found</td></tr>');
        } else {
            resp.forEach((r,idx)=>{
                const row = `<tr data-id="${r.id}">
                  <td>${idx+1}</td>
                  <td><span class="editable-text" data-field="register_name">${r.register_name||''}</span></td>
                  <td><span class="editable-text" data-field="register_prefix">${r.register_prefix||''}</span></td>
                  <td><span class="editable-text" data-field="html_form_name">${r.html_form_name||''}</span></td>
                  <td><span class="editable-text" data-field="directory_name">${r.directory_name||''}</span></td>
                  <td><span class="editable-text" data-field="view_file_name">${r.view_file_name||''}</span></td>
                  <td><span class="editable-text" data-field="function_url_name">${r.function_url_name||''}</span></td>
                  <td><span class="editable-text" data-field="bulkss3pdfsave_functions">${r.bulkss3pdfsave_functions||''}</span></td>
                  <td><span class="editable-text" data-field="occurrence">${r.occurrence||''}</span></td>
                  <td>${r.state_id===0 ? 'All States' : (r.state_id)}</td>
                  <td>
                    <button class="btn btn-success btn-sm edit-register" data-id="${r.id}">Edit</button>
                    <button class="btn btn-primary btn-sm save-register d-none" data-id="${r.id}">Save</button>
                    <button class="btn btn-danger btn-sm delete-register" data-id="${r.id}" data-name="${r.form_name||r.register_name}">Delete</button>
                  </td>
                </tr>`;
                $('#registersList').append(row);
            });
        }
        const modal = new bootstrap.Modal(document.getElementById('registersModal'));
        modal.show();
    });
  });

  $(document).on('click','.edit-register', function(){
    const row = $(this).closest('tr');
    row.find('.editable-text').each(function(){
        const val = $(this).text().trim();
        const field = $(this).data('field');
        if(field==='occurrence'){
          const opts=['','monthly','quarterly','half_yearly','yearly'];
          const select = `<select class="form-control edit-input" data-field="occurrence">${opts.map(o=>`<option value='${o}' ${o===val?'selected':''}>${o? o.replace('_',' ') : 'Select'}</option>`).join('')}</select>`;
          $(this).replaceWith(select);
          return;
        }
        $(this).replaceWith(`<input type="text" class="form-control edit-input" data-field="${field}" value="${val}">`);
    });
    row.find('.edit-register').addClass('d-none');
    row.find('.save-register').removeClass('d-none');
  });

  $(document).on('click','.save-register', function(){
    const row = $(this).closest('tr');
    const id = row.data('id');
    const payload = {
      id: id,
  register_name: row.find(".edit-input[data-field='register_name']").val().trim(),
  register_prefix: row.find(".edit-input[data-field='register_prefix']").val().trim(),
  html_form_name: row.find(".edit-input[data-field='html_form_name']").val().trim(),
  directory_name: row.find(".edit-input[data-field='directory_name']").val().trim(),
  view_file_name: row.find(".edit-input[data-field='view_file_name']").val().trim(),
  function_url_name: row.find(".edit-input[data-field='function_url_name']").val().trim(),
  bulkss3pdfsave_functions: row.find(".edit-input[data-field='bulkss3pdfsave_functions']").val().trim(),
  occurrence: row.find(".edit-input[data-field='occurrence']").val(),
  description: row.find(".edit-input[data-field='description']").val()?.trim(),
      state_id: 0, // cannot change state inline for now
      _token: '{{ csrf_token() }}'
    };
    $.post("{{ route('statewise-register-option.storeOrUpdate') }}", payload, function(resp){
        if(window.SwalHelpers){SwalHelpers.success('Updated');} else { Swal.fire('Updated','Saved','success'); }
        row.find('.edit-input').each(function(){
            const v=$(this).val(); const f=$(this).data('field');
            $(this).replaceWith(`<span class="editable-text" data-field="${f}">${v}</span>`);
        });
        row.find('.save-register').addClass('d-none');
        row.find('.edit-register').removeClass('d-none');
    }).fail(function(xhr){
        if(window.SwalHelpers){SwalHelpers.error('Failed');} else { Swal.fire('Error','Failed','error'); }
        console.error(xhr.responseText);
    });
  });

  $(document).on('click','.delete-register', function(){
    const id = $(this).data('id');
    const name = $(this).data('name');
    if(window.SwalHelpers){
      SwalHelpers.deleteWithConfirm({
        title: 'Deactivate?',
        text: 'Deactivate register '+name+'?',
        confirmButtonText: 'Yes, deactivate'
      }).then(res=>{ if(res.isConfirmed){ doDelete(id); } });
    } else if(confirm('Deactivate '+name+'?')) { doDelete(id); }
  });

  function doDelete(id){
    $.ajax({url: `{{ url('/statewise-register-option/delete') }}/${id}`, method:'GET'}).done(function(){
        if(window.SwalHelpers){SwalHelpers.success('Deactivated');} else { Swal.fire('Done','Deactivated','success'); }
        $(`#registersList tr[data-id='${id}']`).fadeOut();
    }).fail(function(){
        if(window.SwalHelpers){SwalHelpers.error('Error');} else { Swal.fire('Error','Error','error'); }
    });
  }
});
</script>
