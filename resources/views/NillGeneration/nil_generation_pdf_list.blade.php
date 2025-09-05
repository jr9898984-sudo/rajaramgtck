<div class="wrapper">
    <div class="container-fluid px-4">
        <h1 class="mt-4">PDF Generation</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard / PDF Generation</li>
        </ol>

        <div class="content-page">
            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                </div>
            @endif

            {{-- Search Form --}}
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Nill Generation</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ url('/nil-generation-pdflist') }}" method="GET">
                                @include('states.state_wise_format')
                            </form>

                            {{-- PDF Table --}}
                            <div class="table-responsive mt-3">
                                <table id="easeComplieance" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>State Name</th>
                                            <th>Branch Code</th>
                                            <th>Branch Name</th>
                                            <th>Periodic Cycle</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $serialNumber = 1; @endphp
                                        @foreach($states as $state)
                                            @foreach($state['branches'] as $branch)
                                                <tr>
                                                    <td>{{ $serialNumber++ }}</td>
                                                    <td>{{ $state['state_name'] }}</td>
                                                    <td>{{ $branch['branch_prefix'] ?? 'N/A' }}</td>
                                                    <td>{{ $branch['branch_name'] ?? 'N/A' }}</td>
                                                    <td>{{ $branch['display_month'] ?? 'N/A' }}</td>
                                                   
                                                        <td>
                                                            @if(!empty($branch['registered_urls']))
                                                                <form method="POST" action="{{ route('nil.downloadZip') }}" style="display:inline-block;">
                                                                    @csrf
                                                                    @foreach($branch['registered_urls'] as $url)
                                                                        <input type="hidden" name="state_name" value="{{ $state['state_name'] }}">
                                                                        <input type="hidden" name="branch_name" value="{{ $branch['branch_name'] }}">
                                                                        <input type="hidden" name="month_year" value="{{ $branch['display_month'] }}">
                                                                        <input type="hidden" name="urls[]" value="{{ $url }}">
                                                                    @endforeach
                                                                    <button type="submit" class="btn btn-success btn-sm">Download</button>
                                                                </form>

                                                                <a class="btn btn-primary btn-sm" 
                                                                    href="{{ route('nilGeneration.generate', [
                                                                        $branch['state_id'],
                                                                        $branch['branch_entity_id'],
                                                                        $branch['month'],
                                                                        $branch['year']
                                                                    ]) }}" style="display:inline-block; margin-left: 5px;">
                                                                    Generate Update
                                                                    </a>
                                                                @else
                                                                <a class="btn btn-primary btn-sm" 
                                                                href="{{ route('nilGeneration.generate', [
                                                                    $branch['state_id'],
                                                                    $branch['branch_entity_id'],
                                                                    $branch['month'],
                                                                    $branch['year']
                                                                ]) }}">
                                                                    Generate
                                                                </a>
                                                            @endif
                                                        </td>

                                                </tr>
                                            @endforeach
                                        @endforeach
                                    </tbody>
                                </table>
                            </div> {{-- /table-responsive --}}
                        </div> {{-- /card-body --}}
                    </div> {{-- /card --}}
                </div> {{-- /col --}}
            </div> {{-- /row --}}
        </div> {{-- /content-page --}}
    </div> {{-- /container-fluid --}}
</div> {{-- /wrapper --}}

{{-- CSS & JS --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('assets/js/company-entity-branch-fliteration.js') }}"></script>
<script src="{{ asset('assets/js/select-compines.js') }}"></script>
@include('states.select_state_wise_company_details')

{{-- DataTables --}}
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const table = document.getElementById('easeComplieance');
        if(table) new simpleDatatables.DataTable(table);
    });

    const companyData = @json($companies ?? []);
    let selectedCompanyId = @json(old('company', ''));
    let selectedEntityId  = @json(old('entity', ''));
    let selectedBranchId  = @json(old('branch', ''));
</script>
