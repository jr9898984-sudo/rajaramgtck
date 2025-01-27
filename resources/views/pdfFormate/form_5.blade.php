<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <!-- Wage Register Table -->
                            <div class="table-responsive">
                                <table border="1" style="border-collapse: collapse; width: 100%; font-size: 12px;">
                                    <thead>
                                        <tr>
                                            <th colspan="11" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                                FORM A <br>&nbsp; [See Rule 3(1)] <br>
                                                <span style="font-weight: normal; font-size: 14px;">
                                                    The Karnataka Child Labour (Prohibition and Regulation) Rules, 1998
                                                </span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <td colspan="3" style="font-weight: bold;">Name and Address of Establishment</td>
                                            <td colspan="8">
                                                @if (isset($details) && count($details))
                                                    {{ $details[0]['company_name'] }}, <br>
                                                    {{ $details[0]['branch_address'] }} - {{ $details[0]['location_code'] }}, {{ $details[0]['state_name'] }}
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" style="font-weight: bold;">Name and address of the Employer</td>
                                            <td colspan="8">
                                                @if (isset($details) && count($details))
                                                    {{ $details[0]['emp_name'] }} <br>
                                                    {{ $details[0]['branch_address'] }} - {{ $details[0]['location_code'] }}, {{ $details[0]['state_name'] }}
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" style="font-weight: bold;">Nature of work done by the Establishment</td>
                                            <td colspan="8">{{ $details[0]['nature_of_work'] }}</td>
                                        </tr>
                                        <tr>
                                            <th colspan="2">Month & Year</th>
                                            <td colspan="1">{{ \Carbon\Carbon::parse($details[0]['month_year'])->format('M - Y') }}</td>
                                            <th colspan="3">Place of Work</th>
                                            <td colspan="5">
                                                @if (isset($details) && count($details))
                                                    {{ $details[0]['city_name'] }}
                                                @endifpay
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="center-align">SL No</th>
                                            <th class="center-align">Name of the child</th>
                                            <th class="center-align">Father's Name</th>
                                            <th class="center-align">Date of Birth</th>
                                            <th class="center-align">Permanent Address</th>
                                            <th class="center-align">Date of Joining in the establishment</th>
                                            <th class="center-align">Nature of work employed</th>
                                            <th class="center-align">Daily hours of work</th>
                                            <th class="center-align">Intervals of rest</th>
                                            <th class="center-align">Wages Paid</th>
                                            <th class="center-align">Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                            <th class="center-align">1</th><th class="center-align">2</th><th class="center-align">3</th><th class="center-align">4</th><th class="center-align">5</th><th class="center-align">6</th><th class="center-align">7</th><th class="center-align">8</th><th class="center-align">9</th><th class="center-align">10</th><th class="center-align">11</th>
                                        </tr>
                                        @php $i = 1; @endphp
                                        @foreach($details as $detailsValue)
                                            <tr>
                                                <td  class="center-align"  style="font-weight: bold;">{{ $i++ }}</td>
                                                <td  class="center-align">{{ $detailsValue->child_name ?? 'NIL' }}</td>
                                                <td  class="center-align">{{ $detailsValue->father_name ?? 'NIL' }}</td>
                                                <td  class="center-align">{{ \Carbon\Carbon::parse($detailsValue->date_of_birth)->format('d M, Y') ?? 'NIL' }}</td>
                                                <td  class="center-align">{{ $detailsValue->permanent_address ?? 'NIL' }}</td>
                                                <td  class="center-align">{{ \Carbon\Carbon::parse($detailsValue->date_of_joining)->format('d M, Y') ?? 'NIL' }}</td>
                                                <td  class="center-align">{{ $detailsValue->nature_of_work ?? 'NIL' }}</td>
                                                <td  class="center-align">{{ $detailsValue->daily_hours_of_work ?? 'NIL' }}</td>
                                                <td  class="center-align">{{ $detailsValue->intervals_of_rest ?? 'NIL' }}</td>
                                                <td  class="center-align">{{ $detailsValue->wages_paid ?? 'NIL' }}</td>
                                                <td  class="center-align">{{ $detailsValue->remarks ?? 'NIL' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div> <!-- Table Responsive -->
                        </div> <!-- Card Body -->
                    </div> <!-- Card -->
                </div> <!-- Column -->
            </div> <!-- Row -->
        </div> <!-- Container -->
    </div> <!-- Content Page -->
</div> <!-- Wrapper -->

<style>
    .center-align {
        text-align: center;
        vertical-align: middle;
    }

    .text-left {
        text-align: left;
    }

    th, td {
        padding: 8px;
    }

    th {
        font-weight: bold;
    }
</style>
