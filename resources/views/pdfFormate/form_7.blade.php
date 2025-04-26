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
                                        <th colspan="13" style="text-align: center; font-weight: bold; font-size: 18px; line-height: 1.5;">
                                            FORM 1 <br>&nbsp; [See Rule 3(3)] <br>
                                            <span style="font-weight: normal; font-size: 14px; font-weight: bold;">
                                            (Register of employees placed under suspension)
                                            </span>
                                        </th>
                                    </tr>
                                    <tr>
                                        <td colspan="8">Name and Address of Establishment</td>
                                        <td colspan="5" style="font-weight: bold;">
                                        @if (isset($details[0]))
                                            {{ isset($details[0]['company_name']) ? $details[0]['company_name'] : 'NIL' }}, <br>
                                            {{ isset($details[0]['branch_address']) ? $details[0]['branch_address'] : 'NIL' }} -
                                            {{ isset($details[0]['location_code']) ? $details[0]['location_code'] : 'NIL' }},
                                            {{ isset($details[0]['state_name']) ? $details[0]['state_name'] : 'NIL' }}
                                        @endif

                                        </td>
                                    </tr>

                                    <tr>
                                        <td colspan="8">Month</td>
                                        <td colspan="5">{{ isset($monthyear) ? $monthyear : 'Nill' }}</td>
                                    </tr>

                                    <tr style="text-align: center;">
                                        <td rowspan="2">SL No</td>
                                        <td rowspan="2">Employee Code</td>
                                        <td rowspan="2">Emp. Name</td>
                                        <td rowspan="2">Emp. Designation</td>
                                        <td rowspan="2">Monthly wages paid to the employee</td>
                                        <td rowspan="2">Nature of misconduct and date of suspension</td>
                                        <td colspan="2">Date of enquiry</td>
                                        <td rowspan="2">Result of enquiry</td>
                                        <td rowspan="2">Percentage of subsistence allowance</td>
                                        <td rowspan="2">Amount of subsistence allowance paid</td>
                                        <td rowspan="2">Signature of the employee with date</td>
                                        <td rowspan="2">Remarks</td>
                                    </tr>

                                    <tr style="text-align: center;">
                                        <td>Commencement</td>
                                        <td>Conclusion</td>
                                    </tr>

                                    <?php $i=1; ?>  
                                    @foreach($details as $detail)
                                    <tr style="text-align: center;">
                                            <td>{{ $i++ }}</td>
                                            <td>{{ isset($detail['employee_id']) ? $detail['employee_id'] : 'Nill' }}</td>
                                            <td style="text-align: left;">{{ isset($detail['fullname']) ? $detail['fullname'] : 'Nill' }}</td>
                                            <td style="text-align: left;">{{ isset($detail['designation_name']) ? $detail['designation_name'] : 'Nill' }}</td>
                                            <td>{{ isset($detail['BASIC']) ? $detail['BASIC'] : 'Nill' }}</td>
                                            <td>
                                                {{ isset($detail['nature_of_misconduct']) ? $detail['nature_of_misconduct'] : 'Nill' }} and
                                                {{ isset($detail['date_of_suspension']) ? \Carbon\Carbon::parse($detail['date_of_suspension'])->format('d M, Y') : 'Nill' }}
                                            </td>
                                            <td>
                                                {{ isset($detail['commencement_start_date']) ? \Carbon\Carbon::parse($detail['commencement_start_date'])->format('d M, Y') : 'Nill' }}
                                            </td>
                                            <td>
                                                {{ isset($detail['commencement_end_date']) ? \Carbon\Carbon::parse($detail['commencement_end_date'])->format('d M, Y') : 'Nill' }}
                                            </td>
                                            <td>{{ isset($detail['result_of_enquiry']) ? $detail['result_of_enquiry'] : 'Nill' }}</td>
                                            <td>{{ isset($detail['percentage_subsistance_allowance']) ? $detail['percentage_subsistance_allowance'] : 'Nill' }}</td>
                                            <td>{{ isset($detail['amount_of_subsistance_allowance_paid']) ? $detail['amount_of_subsistance_allowance_paid'] : 'Nill' }}</td>
                                            <td></td>
                                            <td>{{ isset($detail['suspension_remarks']) ? $detail['suspension_remarks'] : 'Nill' }}</td>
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

