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
                @foreach($companies as $index => $company)
                    @foreach($company['entities'] as $entity)
                        @foreach($entity['branches'] as $branch)
                            @if($branch['company_branch_id'] != "")
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $company['company_name'] }}</td>
                                    <td>{{ $entity['entity_name'] }}</td>
                                    <td>{{ $branch['branch_name'] ?? '-' }}</td>
                                    <td>
                                        @foreach ($forms[$branch['branch_state_id']] as $form)

                                            @php
                                                $viewFile = $form['view_file_name'] ?? null;
                                                $formPrefix = $form['form_prefix'] ?? null;

                                                if (!$viewFile)
                                                    continue;
                                                if (in_array($formPrefix, ['KALR', 'KALH'])) {
                                                    $url = url("$viewFile/{$entity['company_entity_id']}/0");
                                                } else {
                                                    $url = url("$viewFile/{$entity['company_entity_id']}");
                                                }

                                            @endphp

                                            @if ($formPrefix === 'KALH')
                                                <select onchange="openForm(this.value,'{{ $url }}')">
                                                    <option value="">Select Year Download (Form H)</option>
                                                    @for ($i = 0; $i < sizeof($branch['attendance_years']); $i++)
                                                        <option value="{{ $branch['attendance_month'][$i] . '-' . $branch['attendance_years'][$i] }}">
                                                            {{ $branch['attendance_years'][$i] }}</option>
                                                    @endfor
                                                </select>
                                            @elseif ($formPrefix === 'KALR')
                                                <select onchange="openForm(this.value,'{{ $url }}')">
                                                    <option value="">Select Year Download (Form F)</option>
                                                    @for ($i = 0; $i < sizeof($branch['attendance_years']); $i++)
                                                        <option value="{{ $branch['attendance_month'][$i] . '-' . $branch['attendance_years'][$i] }}">
                                                            {{ $branch['attendance_years'][$i] }}</option>
                                                    @endfor
                                                </select>
                                            @elseif ($formPrefix === 'TNLR')
                                                <select onchange="openForm(this.value,'{{ $url }}')">
                                                    <option value="">Select Year Download (Form X)</option>
                                                    @for ($i = 0; $i < sizeof($branch['attendance_years']); $i++)
                                                        <option value="{{ $branch['attendance_month'][$i] . '-' . $branch['attendance_years'][$i] }}">
                                                            {{ $branch['attendance_years'][$i] }}</option>
                                                    @endfor
                                                </select>
                                            @else


                                            @endif

                                        @endforeach

                                    </td>
                                </tr>
                            @endif

                        @endforeach
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<script>
    function openForm(value,url) {
        var monthYear = value.split('-');
        console.log( url+'/'+monthYear[1]+'/'+monthYear[0]);
        window.location.href = url+'/'+monthYear[1]+'/'+monthYear[0];
    }
</script>
