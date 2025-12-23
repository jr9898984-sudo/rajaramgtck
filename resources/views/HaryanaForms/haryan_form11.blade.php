<div class="wrapper">
  <div class="content-page">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-12">
          <div class="card">
            <div class="card-body">

              <style>
                table, th, td {
                  border: 1px solid black;
                  border-collapse: collapse;
                }
                th, td {
                  padding: 4px;
                  text-align: center;
                  font-size: 11px;
                  vertical-align: middle;
                }
                .text-left { text-align: left; }
                .table-responsive { overflow-x: auto; }
              </style>

              <div class="table-responsive">
                <table border="1" style="width:100%; border-collapse:collapse;">
                  <thead>

                    <!-- Main Title -->
                   <tr>
                      <th colspan="19" style="text-align:center; font-size:18px; font-weight:bold;">
                          @if(isset($stwa->form_name) && !empty($stwa->form_name))
                              {!! $stwa->form_name !!}
                            @else
                            NIL
                          @endif
                      </th>
                  </tr>


                    <!-- Establishment & Month -->
                    <tr>
                        <th colspan="19" class="text-left" style="font-weight: normal;">
                          <strong>Name and Address of the Establishment:</strong>

                          @if(isset($details[0]) && !empty($details[0]))
                              {{ $details[0]['branch_name'] ?? 'NIL' }},
                              {{ $details[0]['branch_address'] ?? 'NIL' }} -
                              {{ $details[0]['location_code'] ?? 'NIL' }},
                              {{ $details[0]['state_name'] ?? 'NIL' }}
                          @else
                              NIL
                          @endif
                        </th>
                    </tr>

                  <tr>
                      <th colspan="14" class="text-left" style="font-weight: normal;">
                          <strong>Month:</strong>
                          {{ isset($month) ? $month : 'NIL' }}-{{ isset($year) ? $year : 'NIL' }}
                      </th>
                      <th colspan="5" class="text-left" style="font-weight: normal;">
                          <strong>ESI code:</strong>
                          {{ $details[0]['esi_code'] ?? 'NIL' }}
                      </th>
                  </tr>

                    <!-- Main Header -->
                    <tr>
                      <th rowspan="2">Serial No.</th>
                      <th rowspan="2">Emp Code</th>
                      <th rowspan="2">Name and Address of the Injured Person</th>
                      <th rowspan="2">Date of Notice</th>
                      <th rowspan="2">Time of Notice</th>
                      <th rowspan="2">Sex</th>
                      <th rowspan="2">Age</th>
                      <th rowspan="2">Insurance No.</th>
                      <th rowspan="2">Shift / Department and Occupation of Employee</th>
                      <th colspan="5">INJURY</th>
                      <th rowspan="2">What exactly was the injured person doing at the time of the accident</th>
                      <th rowspan="2">Name, Occupation, Address and Signatureor the thumb impression of the person(s) giving notice</th>
                      <th rowspan="2">Signature and designation of the person who makes the entry in Accident Register</th>
                      <th rowspan="2">Name, Address and occupation of two witnesses</th>
                      <th rowspan="2">Remarks (if any)</th>
                    </tr>

                    <!-- Injury Subcolumns -->
                    <tr>
                      <th>Cause</th>
                      <th>Nature</th>
                      <th>Date</th>
                      <th>Time</th>
                      <th>Place</th>
                    </tr>

                    <!-- Column numbers -->
                    <tr>
                      @for ($i = 1; $i <= 19; $i++)
                        <th>{{ $i }}</th>
                      @endfor
                    </tr>

                  </thead>

                  <!-- ======== FIXED & COMPLETE TBODY STARTS HERE ======== -->
                <tbody>

                <?php $i = 1; ?>

                @if(!empty($details))
                    @php $hasData = false; @endphp

                    @foreach($details as $detail)
                        @if(!empty($detail['date_of_notice']))
                            @php $hasData = true; @endphp

                            <tr>

                                <!-- 1. Serial No -->
                                <td>{{ $i++ }}</td>

                                <!-- 2. Emp Code -->
                                <td>{{ $detail['employee_id'] ?? 'NIL' }}</td>

                                <!-- 3. Name + Address -->
                                <td class="text-left">
                                    {{ $detail['fullname'] ?? 'NIL' }} ,
                                    @if(!empty($detail['current_address_line1']))
                                        <br>{{ $detail['current_address_line1'] }}
                                    @endif
                                </td>

                                <!-- 4. Date of Notice -->
                                <td>
                                    {{ !empty($detail['date_of_notice']) 
                                        ? \Carbon\Carbon::parse($detail['date_of_notice'])->format('d-m-Y') 
                                        : 'NIL' 
                                    }}
                                </td>

                                <!-- 5. Time of Notice -->
                                <td>
                                    {{ !empty($detail['time_of_notice']) 
                                        ? \Carbon\Carbon::createFromFormat('H:i:s', $detail['time_of_notice'])->format('h:i A') 
                                        : 'NIL' 
                                    }}
                                </td>

                                <!-- 6. Sex -->
                                <td>{{ ucfirst($detail['gender'] ?? 'NIL') }}</td>

                                <!-- 7. Age -->
                                <td>{{ $detail['age'] ?? 'NIL' }}</td>

                                <!-- 8. Insurance No -->
                                <td>{{ $detail['insurance_no'] ?? 'NIL' }}</td>

                                <!-- 9. Shift / Dept / Designation -->
                                <td class="text-left">

                                    @if(!empty($detail['shift_start_time']) && !empty($detail['shift_end_time']))
                                        {{ \Carbon\Carbon::createFromFormat('H:i:s', $detail['shift_start_time'])->format('h:i A') }}
                                        TO
                                        {{ \Carbon\Carbon::createFromFormat('H:i:s', $detail['shift_end_time'])->format('h:i A') }},
                                    @endif

                                    {{ $detail['department_name'] ?? '' }}

                                    @if(!empty($detail['department_name']) && !empty($detail['designation_name']))
                                        ,
                                    @endif

                                    {{ $detail['designation_name'] ?? '' }}
                                </td>

                                <!-- 10. Cause -->
                                <td>{{ $detail['cause_of_injury'] ?? 'NIL' }}</td>

                                <!-- 11. Nature -->
                                <td>{{ $detail['nature_of_injury'] ?? 'NIL' }}</td>

                                <!-- 12. Date of Injury -->
                                <td>
                                    {{ !empty($detail['date_of_injury'])
                                        ? \Carbon\Carbon::parse($detail['date_of_injury'])->format('d-m-Y')
                                        : 'NIL'
                                    }}
                                </td>

                                <!-- 13. Time of Injury -->
                                <td>
                                    {{ !empty($detail['time_of_injury'])
                                        ? \Carbon\Carbon::createFromFormat('H:i:s', $detail['time_of_injury'])->format('h:i A')
                                        : 'NIL'
                                    }}
                                </td>

                                <!-- 14. Place -->
                                <td>{{ $detail['place_of_injury'] ?? 'NIL' }}</td>

                                <!-- 15. Activity -->
                                <td>{{ $detail['activity_at_time_of_accident'] ?? 'NIL' }}</td>

                                <!-- 16. Person Giving Notice -->
                                <td>{{ $detail['person_giving_notice'] ?? 'NIL' }}</td>

                                <!-- 17. Person Entry -->
                                <td>{{ $detail['person_entry_in_accident_book'] ?? 'NIL' }}</td>

                                <!-- 18. Witnesses -->
                                <td>
                                    {{ $detail['witness_one'] ?? 'NIL' }} ,<br>
                                    {{ $detail['witness_two'] ?? 'NIL' }}
                                </td>

                                <!-- 19. Remarks -->
                                <td>{{ $detail['remarks'] ?? 'NIL' }}</td>

                            </tr>
                        @endif
                    @endforeach

                    <!-- No data found inside loop -->
                    @if(!$hasData)
                        <tr>
                            @for($c = 1; $c <= 19; $c++)
                                <td>NIL</td>
                            @endfor
                        </tr>
                    @endif

                @else
                    <!-- No details at all -->
                    <tr>
                        @for($c = 1; $c <= 19; $c++)
                            <td>NIL</td>
                        @endfor
                    </tr>
                @endif

            </tbody>

                  <!-- ======== END OF FIXED TBODY ======== -->

                </table>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
