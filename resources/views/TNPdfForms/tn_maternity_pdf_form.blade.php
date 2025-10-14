@php
    use Carbon\Carbon;
@endphp

@foreach ($details as $detail)
<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <!-- Wage Register Table -->
                            <div class="table-responsive">
                                <table>
                                    <!-- Form Header -->
                                    <tr>
                                        <th colspan="7" class="form-header">
                                            FORM 'A' <br>(See Sub-rule (1) of rule 3)<br>
                                            <span class="sub-header">Muster Roll<br> {{ $title_name ?? 'Nil' }}</span>
                                        </th>
                                    </tr>

                                    <!-- Establishment Info -->
                                    <tr>
                                        <td colspan="2" class="text-left bold">Name and Address of Establishment</td>
                                        <td colspan="5" class="text-left">
                                            <h2>{{ $detail['branch_name'] ?? 'Nil' }}</h2>
                                            {{ $detail['branch_address'] ?? 'Nil' }} - 
                                            {{ $detail['location_code'] ?? 'Nil' }}, 
                                            {{ $detail['state'] ?? 'Nil' }}
                                        </td>
                                    </tr>

                                    <!-- Employee Info -->
                                    <tr>
                                        <th>1</th>
                                        <th colspan="2" class="text-left">Name of woman and age</th>
                                        <td colspan="4" class="text-left">
                                            {{ $detail['fullname'] ?? 'Nil' }}<br>AND {{ $detail['age'] ?? 'Nil' }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>1(a)</th>
                                        <th colspan="2" class="text-left">Emp. ID</th>
                                        <td colspan="4" class="text-left">{{ $detail['emp_company_id'] ?? 'Nil' }}</td>
                                    </tr>

                                    <tr>
                                        <th>2</th>
                                        <th colspan="2" class="text-left">Name of husband or father</th>
                                        <td colspan="4" class="text-left">
                                            {{ !empty($detail['father_name']) ? $detail['father_name'] : (!empty($detail['spouse_name']) ? $detail['spouse_name'] : 'Nil') }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>3</th>
                                        <th colspan="2" class="text-left">Nature of work</th>
                                        <td colspan="4" class="text-left">{{ $detail['nature_of_work'] ?? 'Nil' }}</td>
                                    </tr>

                                    <tr>
                                        <th>4</th>
                                        <th colspan="2" class="text-left">Date on which employed</th>
                                        <td colspan="4" class="text-left">
                                            <strong>Date of Appointment:</strong> 
                                            {{ !empty($detail['group_date_of_joining']) ? Carbon::parse($detail['group_date_of_joining'])->format('d-M-Y') : 'Nil' }}
                                        </td>
                                    </tr>

                                    <!-- Monthly Attendance -->
                                    <tr>
                                        <th>5</th>
                                        <th colspan="6" class="text-left">Dates with month and year in which she is employed, laid off or not employed</th>
                                    </tr>
                                    <tr>
                                        <th></th>
                                        <th class="center">Month</th>
                                        <th class="center">No. of days employed</th>
                                        <th class="center">No. of days laid off</th>
                                        <th class="center">No. of days not employed</th>
                                        <th colspan="2" class="center">Remarks</th>
                                    </tr>
                                    @if(isset($detail['monthly_attendance']) && count($detail['monthly_attendance']) > 0)
                                        @foreach($detail['monthly_attendance'] as $key => $data)
                                            <tr class="center-align">
                                                <td></td>
                                                <td>{{ $key }}</td>
                                                <td>{{ $data['no_of_payable_days'] ?? 'Nil' }}</td>
                                                <td>{{ $data['mlDays'] ?? 'Nil' }}</td>
                                                <td>
                                                    @php
                                                        $currentMonthYear = date('F Y');
                                                        $monthYear = $data['month_year'] ?? null;
                                                    @endphp
                                                    @if($monthYear && ($monthYear == $currentMonthYear || strtotime($monthYear) < strtotime($currentMonthYear)))
                                                        0
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td colspan="2">{{ $data['remarks'] ?? 'Nil' }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr class="center-align">
                                            <td></td>
                                            @for ($i = 0; $i < 6; $i++)
                                                <td>NIL</td>
                                            @endfor
                                        </tr>
                                    @endif

                                    <!-- Pregnancy & Delivery Info -->
                                    <tr>
                                        <th>6</th>
                                        <th colspan="4" class="text-left">Date of giving notice of pregnancy</th>
                                        <td colspan="2">{{ !empty($detail['pregnancy_proof_date']) ? Carbon::parse($detail['pregnancy_proof_date'])->format('d-M-Y') : 'Nil' }}</td>
                                    </tr>
                                    <tr>
                                        <th>7</th>
                                        <th colspan="4" class="text-left">Date of giving notice of delivery</th>
                                        <td colspan="2">{{ !empty($detail['proof_of_delivery_date']) ? Carbon::parse($detail['proof_of_delivery_date'])->format('d-M-Y') : 'Nil' }}</td>
                                    </tr>
                                    <tr>
                                        <th>8</th>
                                        <th colspan="4" class="text-left">Date of production of proof of birth</th>
                                        <td colspan="2">{{ !empty($detail['proof_illness_date']) ? Carbon::parse($detail['proof_illness_date'])->format('d-M-Y') : 'Nil' }}</td>
                                    </tr>
                                    <tr>
                                        <th>9</th>
                                        <th colspan="4" class="text-left">Date of production of proof of death, if any</th>
                                        <td colspan="2">{{ !empty($detail['proof_of_death_date']) ? Carbon::parse($detail['proof_of_death_date'])->format('d-M-Y') : 'Nil' }}</td>
                                    </tr>

                                    <!-- Payments -->
                                    <tr>
                                        <th>10</th>
                                        <th colspan="4" class="text-left">Date on which payment was made</th>
                                        <th class="center">Amount</th>
                                        <th class="center">Date</th>
                                    </tr>
                                    <tr>
                                        <th>(a)</th>
                                        <th colspan="4" class="text-left">Maternity benefit paid in advance of expected delivery</th>
                                        <td class="right">{{ isset($detail['benefit_amount_paid']) ? number_format($detail['benefit_amount_paid'], 2) : 'Nil' }}</td>
                                        <td>{{ !empty($detail['maternit_benefit_paid_date']) ? Carbon::parse($detail['maternit_benefit_paid_date'])->format('d-M-Y') : 'Nil' }}</td>
                                    </tr>
                                    <tr>
                                        <th>(b)</th>
                                        <th colspan="4" class="text-left">Subsequent payment of maternity benefit</th>
                                        <td class="right">{{ isset($detail['subsequent_amount_paid']) ? number_format($detail['subsequent_amount_paid'], 2) : 'Nil' }}</td>
                                        <td>{{ !empty($detail['subsequent_payment_date']) ? Carbon::parse($detail['subsequent_payment_date'])->format('d-M-Y') : 'Nil' }}</td>
                                    </tr>
                                    <tr>
                                        <th>(c)</th>
                                        <th colspan="4" class="text-left">Bonus</th>
                                        <td class="right">{{ isset($detail['bonus_paid']) ? number_format($detail['bonus_paid'], 2) : 'Nil' }}</td>
                                        <td>{{ !empty($detail['bonus_paid_date']) ? Carbon::parse($detail['bonus_paid_date'])->format('d-M-Y') : 'Nil' }}</td>
                                    </tr>
                                    <tr>
                                        <th>(d)</th>
                                        <th colspan="4" class="text-left">Leave wages as per Section 9</th>
                                        <td class="right">{{ isset($detail['wages_paid_sec_9']) ? number_format($detail['wages_paid_sec_9'], 2) : 'Nil' }}</td>
                                        <td>{{ !empty($detail['wages_paid_date']) ? Carbon::parse($detail['wages_paid_date'])->format('d-M-Y') : 'Nil' }}</td>
                                    </tr>
                                    <tr>
                                        <th>(e)</th>
                                        <th colspan="4" class="text-left">Leave wages as per Section 10</th>
                                        <td class="right">{{ isset($detail['wages_paid_sec_10']) ? number_format($detail['wages_paid_sec_10'], 2) : 'Nil' }}</td>
                                        <td>{{ !empty($detail['leave_granted_date']) ? Carbon::parse($detail['leave_granted_date'])->format('d-M-Y') : 'Nil' }}</td>
                                    </tr>

                                    <!-- Notes & Signature -->
                                    <tr>
                                        <td colspan="7" class="note">
                                            Note * TF - Transfer From, TT - Transfer To, DOL - Date of Leaving
                                            <div class="signature">
                                                Signature of Employer / Manager / Contractor / Authorised Person
                                            </div>
                                        </td>
                                    </tr>

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-break"></div>
@endforeach

<style>
    table {
        width: 100%;
        font-size: 12px;
        border-collapse: collapse;
    }

    th, td {
        border: 1px solid black;
        padding: 4px 6px;
        vertical-align: middle;
    }

    th {
        text-align: center;
        font-weight: bold;
    }

    td {
        text-align: left;
    }

    td.center {
        text-align: center;
    }

    td.right {
        text-align: right;
    }

    .center-align {
        text-align: center;
        vertical-align: middle;
    }

    .text-left {
        text-align: left;
    }

    .bold {
        font-weight: bold;
    }

    .page-break {
        page-break-after: always;
    }

    .form-header {
        font-size: 18px;
    }

    .sub-header {
        font-size: 14px;
    }

    .note {
        font-weight: bold;
        text-align: left;
        padding-top: 20px;
    }

    .signature {
        text-align: right;
        font-weight: bold;
        font-size: 16px;
        padding-top: 20px;
    }
</style>
