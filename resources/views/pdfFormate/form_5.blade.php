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
                                                {{ $title_name ?? 'NIL' }}
                                                </span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <td colspan="3" style="font-weight: bold;">Name and Address of Establishment</td>
                                            <td colspan="8">
                                            @if (isset($details[0]))
                                                {{ isset($details[0]->branch_name) ? $details[0]->branch_name : 'NIL' }},<br>
                                                {{ isset($details[0]->branch_address) ? $details[0]->branch_address : 'NIL' }} -
                                                {{ isset($details[0]->location_code) ? $details[0]->location_code : 'NIL' }},
                                                {{ isset($details[0]->state_name) ? $details[0]->state_name : 'NIL' }}
                                            @else
                                                NIL
                                            @endif

                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" style="font-weight: bold;">Name and address of the Employer</td>
                                            <td colspan="8">
                                            @if (isset($details[0]))
                                                {{ isset($details[0]->emp_name) ? $details[0]->emp_name : 'NIL' }}<br>
                                                {{ isset($details[0]->branch_address) ? $details[0]->branch_address : 'NIL' }} -
                                                {{ isset($details[0]->location_code) ? $details[0]->location_code : 'NIL' }},
                                                {{ isset($details[0]->state_name) ? $details[0]->state_name : 'NIL' }}
                                            @else
                                                NIL
                                            @endif

                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" style="font-weight: bold;">Nature of work done by the Establishment</td>
                                            <td colspan="8">{{ isset($details[0]->nature_of_work) ? $details[0]->nature_of_work : 'NIL' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            
                                        <th colspan="2">Month & Year</th>
                                        <td colspan="1">
                                            {{ isset($details[0]->monthly_start_date) 
                                                ? \Carbon\Carbon::parse($details[0]->monthly_start_date)->format('M - Y') 
                                                : 'NIL' 
                                            }}
                                        </td>


                                            <th colspan="3">Place of Work</th>
                                            <td colspan="5">
                                                @if (isset($details[0]) && isset($details[0]->city_name))
                                                {{ isset($details[0]->city_name) ? $details[0]->city_name : 'NIL' }}
                                                @else
                                                    NIL
                                                @endif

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

                                        
                                    <tr style="text-align: center;">
                                            @for ($i = 1; $i <= 11; $i++)
                                                <td>{{ $i }}</td>
                                            @endfor
                                        </tr>

                                        @if($details->isEmpty() || $details->every(function($item) {
                                            return empty($item->fullname) && 
                                                empty($item->father_name) &&
                                                empty($item->date_of_birth) &&
                                                empty($item->permanent_address) &&
                                                empty($item->date_of_joining) &&
                                                empty($item->work) &&
                                                empty($item->daily_hours_of_work) &&
                                                empty($item->intervals_of_rest) &&
                                                empty($item->wages_paid) &&
                                                empty($item->remarks);
                                        }))
                                            <tr>
                                                @for ($i = 1; $i <= 11; $i++)
                                                    <td class="center-align">NIL</td>
                                                @endfor
                                            </tr>
                                        @else
                                            @php $i = 1; @endphp
                                            @foreach($details as $detailsValue)
                                                <tr>
                                                    <td class="center-align" style="font-weight: bold;">{{ $i++ }}</td>
                                                    <td class="left-align">{{ isset($detailsValue->fullname) ? $detailsValue->fullname : 'NIL' }}</td>
                                                    <td class="left-align">{{ isset($detailsValue->father_name) ? $detailsValue->father_name : 'NIL' }}</td>
                                                    <td class="center-align">
                                                        {{ isset($detailsValue->date_of_birth) && !empty($detailsValue->date_of_birth) 
                                                            ? \Carbon\Carbon::parse($detailsValue->date_of_birth)->format('d M, Y') 
                                                            : 'NIL' }}
                                                    </td>
                                                    <td class="center-align">{{ isset($detailsValue->permanent_address) ? $detailsValue->permanent_address : 'NIL' }}</td>
                                                    <td class="center-align">
                                                        {{ isset($detailsValue->date_of_joining) && !empty($detailsValue->date_of_joining) 
                                                            ? \Carbon\Carbon::parse($detailsValue->date_of_joining)->format('d M, Y') 
                                                            : 'NIL' }}
                                                    </td>
                                                    <td class="center-align">{{ isset($detailsValue->work) ? $detailsValue->work : 'NIL' }}</td>
                                                    <td class="center-align">{{ isset($detailsValue->daily_hours_of_work) ? $detailsValue->daily_hours_of_work : 'NIL' }}</td>
                                                    <td class="center-align">{{ isset($detailsValue->intervals_of_rest) ? $detailsValue->intervals_of_rest : 'NIL' }}</td>
                                                    <td class="center-align">{{ isset($detailsValue->wages_paid) ? $detailsValue->wages_paid : 'NIL' }}</td>
                                                    <td class="center-align">{{ isset($detailsValue->remarks) ? $detailsValue->remarks : 'NIL' }}</td>
                                                    
                                                </tr>

                                                
                                            @endforeach
                                          

                                        @endif
                                     <tr>
                                        <td colspan="11" style="text-align: right; font-weight: bold; font-size: 16px; padding-top: 60px;">
                                            Signature of Employer / Manager / Contractor / Authorised Person
                                        </td>
                                    </tr>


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
