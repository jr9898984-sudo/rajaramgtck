<div class="wrapper">
    <div class="table-responsive">
        <table id="formHF" class="table table-striped table-bordered mt-4" role="grid"
            aria-describedby="user-list-page-info">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Group Name</th>
                    <th>Entity Name</th>
                    <th>Branch Name</th>
                    <th>Download Form</th>
                </tr>
            </thead>
            <tbody>
                @php $sno = 1; @endphp
                @foreach($companies as $company)
                    @foreach($company['entities'] as $entity)
                        @foreach($entity['branches'] as $branch)
                            <tr>
                                <td>{{ $sno++ }}</td>
                                <td>{{ $company['company_name'] }}</td>
                                <td>{{ $entity['entity_name'] }}</td>
                                <td>{{ $branch['branch_name'] }}</td>
                                <td>
                                    @foreach($branch['forms'] as $form)
                                        @php
                                            $viewFile = $form['view_file_name'];
                                            $formPrefix = $form['form_prefix'];
                                            $formParts = explode(',', $form['form_name']);
                                            $formShortName = $formParts[2] ?? $formPrefix;



                                            $url = in_array($formPrefix, ['KALR', 'KALH']) 
                                                ? url("$viewFile/{$branch['company_branch_id']}/{$branch['branch_state_id']}/0")
                                                : url("$viewFile/{$branch['company_branch_id']}/{$branch['branch_state_id']}");
                                        @endphp

                                        <select onchange="openForm(this.value, '{{ $url }}')">
                                            <option value="">Select Year Download ({{ $formShortName }})</option>
                                            @foreach($branch['attendance_month'] as $month)
                                                <option value="{{ $month }}">{{ $month }}</option>
                                            @endforeach
                                        </select>
                                    @endforeach
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    function openForm(value, url) {
        var monthYear = value.split('-');
        window.location.href = url + '/' + monthYear[1] + '/' + monthYear[0];
    }
</script>
