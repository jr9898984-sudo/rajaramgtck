@foreach ($details as $key => $detaill)
    <div class="wrapper">
        <div class="content-page">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table border="1" style="border-collapse: collapse; width: 100%; text-align: center;">
                                        <thead>
                                            <tr>
                                                <th colspan="14" style="text-align: center; font-weight: bold; font-size: 18px;">
                                                    FORM I <br>[See Rule 8] <br>
                                                    Register of Leave <br>
                                                    Delhi Shops and Establishments Rules, 1954
                                                </th>
                                            </tr>
                                            <tr>
                                                <td colspan="4" class="text-left">Name and address of the Establishment</td>
                                                <th colspan="10" class="text-left">
                                                    {{ $detaill['branch_name'] ?? 'N/A' }},<br>
                                                    {{ $detaill['branch_address'] ?? 'N/A' }} -
                                                    {{ $detaill['location_code'] ?? 'N/A' }},
                                                    {{ $detaill['state_name'] ?? 'N/A' }}
                                                </th>
                                            </tr>
                                            <tr>
                                                <td colspan="4" class="text-left"><strong>Employee ID</strong></td>
                                                <td colspan="4" class="text-left">{{ $detaill['employee_id'] ?? 'Nill' }}</td>
                                                <td colspan="3" class="text-left"><strong>Employee Name</strong></td>
                                                <td colspan="3" class="text-left">{{ $detaill['employee_name'] ?? 'Nill' }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="4" class="text-left"><strong>Date of Employment</strong></td>
                                                <td colspan="4" class="text-left">
                                                    {{ !empty($detaill['date_of_joining']) ? \Carbon\Carbon::parse($detaill['date_of_joining'])->format('d M Y') : 'Nill' }}
                                                </td>
                                                <td colspan="3" class="text-left"><strong>Year</strong></td>
                                                <td colspan="3" class="text-left">{{ $year ?? 'Nill' }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="8">PART I - Casual or Sickness Leave</td>
                                                <td colspan="6">PART II - Privilege Leave</td>
                                            </tr>
                                            <tr>
                                                <td rowspan="2">S.No</td>
                                                <td colspan="3">No. of days worked for the year</td>
                                                <td rowspan="2">Date of Application (If Any)</td>
                                                <td colspan="2">Leave Availed</td>
                                                <td rowspan="2">Total Leave Availed</td>
                                                <td rowspan="2">Date of Application</td>
                                                <td rowspan="2">Whether Application Granted/Refused</td>
                                                <td colspan="2">Leave Availed</td>
                                                <td rowspan="2">Total Availed</td>
                                                <td rowspan="2">Balance Leave (End of Year)</td>
                                            </tr>
                                            <tr>
                                                <td>From</td>
                                                <td>To</td>
                                                <td>Total days worked</td>
                                                <td>From</td>
                                                <td>To</td>
                                                <td>From</td>
                                                <td>To</td>
                                            </tr>
                                            <tr>
                                                <td>1</td><td>2</td><td>3</td><td>4</td>
                                                <td>5</td><td>6</td><td>7</td><td>8</td>
                                                <td>9</td><td>10</td><td>11</td><td>12</td>
                                                <td>13</td><td>14</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>1</td>
                                                <td>{{ $detaill['monthly_start_date'] ?? 'Nill' }}</td>
                                                <td>{{ $detaill['monthly_end_date'] ?? 'Nill' }}</td>
                                                <td>{{ $detaill['no_of_payable_days'] ?? 'Nill' }}</td>
                                                <td>{{ $detaill['cl_sl_date_of_application'] ?? 'Nill' }}</td>

                                                {{-- CL & SL From Dates --}}
                                                <td>
                                                    @php
                                                        $clSlDates = array_merge($detaill['casual_sick_leaves']['CL'] ?? [], $detaill['casual_sick_leaves']['SL'] ?? []);
                                                        sort($clSlDates);
                                                    @endphp
                                                    @forelse ($clSlDates as $date)
                                                        {{ \Carbon\Carbon::parse($date)->format('d-m-Y') }},<br>
                                                    @empty
                                                        Nill
                                                    @endforelse
                                                </td>

                                                {{-- CL & SL To Date --}}
                                                <td>
                                                    @php
                                                        $lastCl = $detaill['last_cl_date'] ?? null;
                                                        $lastSl = $detaill['last_sl_date'] ?? null;
                                                    @endphp

                                                    @if ($lastCl && $lastSl)
                                                        {{ \Carbon\Carbon::parse($lastCl)->format('d-m-Y') }},<br>
                                                        {{ \Carbon\Carbon::parse($lastSl)->format('d-m-Y') }},
                                                    @elseif ($lastCl)
                                                        {{ \Carbon\Carbon::parse($lastCl)->format('d-m-Y') }},
                                                    @elseif ($lastSl)
                                                        {{ \Carbon\Carbon::parse($lastSl)->format('d-m-Y') }},
                                                    @else
                                                        Nill
                                                    @endif
                                                </td>

                                                <td>{{ count($clSlDates) }}</td>
                                                <td>{{ $detaill['pl_date_of_application'] ?? 'Nill' }}</td>
                                                <td>{{ $detaill['date_of_application_status'] ?? 'Nill' }}</td>

                                                {{-- PL From Dates --}}
                                                <td>
                                                    @forelse ($detaill['privilege_leaves']['PL'] ?? [] as $date)
                                                        {{ \Carbon\Carbon::parse($date)->format('d-m-Y') }},<br>
                                                    @empty
                                                        Nill
                                                    @endforelse
                                                </td>

                                                {{-- PL To Date --}}
                                                <td>
                                                    @php
                                                        $lastPl = $detaill['last_pl_date'] ?? null;
                                                    @endphp
                                                    @if ($lastPl)
                                                        {{ \Carbon\Carbon::parse($lastPl)->format('d-m-Y') }},
                                                    @else
                                                        Nill
                                                    @endif
                                                </td>

                                                {{-- Total PL --}}
                                                <td>{{ count($detaill['privilege_leaves']['PL'] ?? []) }}</td>
                                                <td>{{ $detaill['carry_forward_leave'] ?? '0' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div> <!-- table-responsive -->
                            </div> <!-- card-body -->
                        </div> <!-- card -->
                    </div> <!-- col -->
                </div> <!-- row -->
            </div> <!-- container -->
        </div> <!-- content-page -->
        <div class="page-break"></div>
    </div>
@endforeach

{{-- CSS --}}
<style>
    .center-align { text-align: center; vertical-align: middle; }
    .text-left { text-align: left; }
    .page-break { page-break-after: always; }
</style>
