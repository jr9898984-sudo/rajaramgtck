<div class="wrapper">
  <div class="content-page">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-12">
          <div class="card">
            <div class="card-body">

              <style>
                body {
                  font-family: Arial, sans-serif;
                  font-size: 12px;
                }

                .table-responsive {
                  overflow-x: auto;
                  width: 100%;
                }

                table {
                  width: 100%;
                  border-collapse: collapse;
                }

                table, th, td {
                  border: 1px solid black;
                }

                th, td {
                  padding: 5px;
                  vertical-align: middle;
                }

                th {
                  font-weight: bold;
                  text-align: center;
                }

                td {
                  text-align: left;
                }

                .text-left {
                  text-align: left;
                }

                .header-title {
                  text-align: center;
                  font-weight: bold;
                  font-size: 18px;
                  line-height: 1.5;
                }

                .note-section {
                  font-weight: bold;
                  text-align: left;
                  padding: 5px;
                }

                .signature {
                  text-align: right;
                  font-weight: bold;
                  font-size: 14px;
                }

                .no-border {
                  border: none;
                }
              </style>

              <div class="table-responsive">
                <table>
                  <thead>
                    <tr>
                      <th colspan="6" class="header-title">
                        FORM - A<br>
                        MUSTER ROLL<br>
                        <span style="font-size:14px; font-weight:bold;">
                          [ See Rule 3 of Haryana Maternity Benefit Rules, 1967 ]
                        </span>
                      </th>
                    </tr>
                  </thead>

                  <tbody>
                    <!-- Establishment Name -->
                   <tr>
                    <td colspan="6" class="text-left">
                        <strong>Name and Address of the Establishment:</strong>

                        @if(isset($details[0]) && !empty($details[0]))
                            {{ isset($details[0]['branch_name']) && !empty($details[0]['branch_name']) ? $details[0]['branch_name'] : 'NIL' }},
                            {{ isset($details[0]['branch_address']) && !empty($details[0]['branch_address']) ? $details[0]['branch_address'] : 'NIL' }} -
                            {{ isset($details[0]['location_code']) && !empty($details[0]['location_code']) ? $details[0]['location_code'] : 'NIL' }},
                            {{ isset($details[0]['state_name']) && !empty($details[0]['state_name']) ? $details[0]['state_name'] : 'NIL' }}
                        @else
                            NIL
                        @endif

                    </td>
                </tr>


                    <!-- Columns 1-4 -->
                    <tr>
                      <td>1</td>
                      <td colspan="2" class="text-left">Serial Number</td>
                      <td colspan="3" class="text-left">{{ $details[0]->serial_number ?? 'NIL' }}</td>
                    </tr>

                    <tr>
                      <td>2</td>
                      <td colspan="2" class="text-left">Name of woman and her father's / husband's name</td>
                      <td colspan="3" class="text-left">{{ $details[0]->employee_name ?? 'NIL' }}</td>
                    </tr>

                    <tr>
                      <td>3</td>
                      <td colspan="2" class="text-left">Date of work</td>
                      <td colspan="3" class="text-left">{{ $details[0]->date_of_work ?? 'NIL' }}</td>
                    </tr>

                    <tr>
                      <td>4</td>
                      <td colspan="2" class="text-left">Nature of work</td>
                      <td colspan="3" class="text-left">{{ $details[0]->nature_of_work ?? 'NIL' }}</td>
                    </tr>

                    <!-- Section 5 Table -->
                    <tr>
                      <td rowspan="3">5</td>
                      <td style="text-align:center;"><b>Month</b></td>
                      <td style="text-align:center;"><b>No. of days employed</b></td>
                      <td style="text-align:center;"><b>No. of days laid off</b></td>
                      <td style="text-align:center;"><b>No. of days not employed</b></td>
                      <td style="text-align:center;"><b>Remarks</b></td>
                    </tr>

                    <tr>
                      <td style="text-align:center">{{ $details[0]->month1 ?? 'NIL' }}</td>
                      <td style="text-align:center">{{ $details[0]->days_employed1 ?? 'NIL' }}</td>
                      <td style="text-align:center">{{ $details[0]->days_laidoff1 ?? 'NIL' }}</td>
                      <td style="text-align:center">{{ $details[0]->days_not_employed1 ?? 'NIL' }}</td>
                      <td style="text-align:center">{{ $details[0]->remarks1 ?? 'NIL' }}</td>
                    </tr>

                    <tr>
                      <td style="text-align:center">{{ $details[0]->month2 ?? 'NIL' }}</td>
                      <td style="text-align:center">{{ $details[0]->days_employed2 ?? 'NIL' }}</td>
                      <td style="text-align:center">{{ $details[0]->days_laidoff2 ?? 'NIL' }}</td>
                      <td style="text-align:center">{{ $details[0]->days_not_employed2 ?? 'NIL' }}</td>
                      <td style="text-align:center">{{ $details[0]->remarks2 ?? 'NIL' }}</td>
                    </tr>

                    <!-- Sections 6-21 -->
                    @for ($i = 6; $i <= 21; $i++)
                      <tr>
                        <td>{{ $i }}</td>
                        <td colspan="4" class="text-left">
                          @switch($i)
                            @case(6) Date on which the woman gives notice under section 6: {{ $details[0]->notice_date ?? 'NIL' }} @break
                            @case(7) Date of discharge/dismissal, if any: {{ $details[0]->discharge_date ?? 'NIL' }} @break
                            @case(8) Date of production of proof of pregnancy under section 6: {{ $details[0]->pregnancy_proof_date ?? 'NIL' }} @break
                            @case(9) Date of birth of child: {{ $details[0]->birth_date ?? 'NIL' }} @break
                            @case(10) Date of production of proof of delivery/miscarriage/death: {{ $details[0]->delivery_proof_date ?? 'NIL' }} @break
                            @case(11) Date of production of proof of illness referred to in section 10: {{ $details[0]->illness_proof_date ?? 'NIL' }} @break
                            @case(12) Date with amount of maternity benefit paid in advance: {{ $details[0]->adv_maternity_payment_date ?? 'NIL' }} @break
                            @case(13) Date with amount of subsequent payment of maternity benefit: {{ $details[0]->subsequent_payment_date ?? 'NIL' }} @break
                            @case(14) Date with amount of bonus, if paid under section 8: {{ $details[0]->bonus_date ?? 'NIL' }} @break
                            @case(15) Date with amount of wages paid on account of leave under section 9: {{ $details[0]->leave_wages_date ?? 'NIL' }} @break
                            @case(16) Date with amount of wages paid on account of leave under Section 10 and period: {{ $details[0]->section10_leave_date ?? 'NIL' }} @break
                            @case(17) Name of the person nominated by the woman under Section 6: {{ $details[0]->nominated_person ?? 'NIL' }} @break
                            @case(18) If the woman dies, the date of her death, name of the person to whom payment was made, and amount: {{ $details[0]->death_payment_details ?? 'NIL' }} @break
                            @case(19) If woman dies & child survives, name of person receiving maternity benefit for child & period: {{ $details[0]->child_payment_details ?? 'NIL' }} @break
                            @case(20) Signature of the employer: {{ $details[0]->employer_signature ?? 'NIL' }} @break
                            @case(21) Remarks for Inspector: {{ $details[0]->inspector_remarks ?? 'NIL' }} @break
                          @endswitch
                        </td>
                        <td style="text-align:center;">{{ $details[0]->column6to21_placeholder ?? '-' }}</td>
                      </tr>
                    @endfor

                    <!-- Footer Note -->
                    <tr>
                      <td colspan="6" class="note-section">
                        Note: TF - Transfer From, TT - Transfer To, DOL - Date of Leaving
                      </td>
                    </tr>

                  </tbody>
                </table>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
