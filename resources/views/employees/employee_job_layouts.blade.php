<div class="tab-pane fade show" id="contact-three" role="tabpanel" aria-labelledby="contact-tab-three">
    <div class="col-md-12 col-sm-12">
        <!-- Job Details Card -->
        <div class="card">
            <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                <h2 class="font-weight-bold mb-0">Job Details</h2>
                <a href="#" 
                   class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block" 
                   data-toggle="modal" 
                   data-target="#editJobModal" 
                   onclick="setJobData({{ json_encode($job_data) }})">
                    {{ isset($job_data) && !empty($job_data) ? 'Edit' : 'Add' }}
                </a>
            </div>
            <div class="card-body">
                @if(isset($job_data) && !empty($job_data))
                    <!-- Personal Information -->
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th colspan="3" class="text-dark text-center" style="font-size: 1.25rem; white-space: nowrap;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>
                                            {{ $personal_data->title ?? '' }} {{ $personal_data->first_name ?? '' }} 
                                            {{ $personal_data->middle_name ?? '' }} {{ $personal_data->last_name ?? '' }}
                                            ({{ $job_data->employee_id ?? 'Not Set' }}) 
                                            ({{ $job_data->entity_name ?? 'Not Set' }}) 
                                            ({{ isset($job_data->entity_date_of_joining) ? \Carbon\Carbon::parse($job_data->entity_date_of_joining)->format('d M Y') : 'Not Set' }})
                                        </span>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                    </table>

                    <!-- Department Information -->
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th colspan="3" class="text-dark text-center" style="font-size: 1.25rem; white-space: nowrap;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>
                                            ({{ $job_data->department_name ?? 'Not Set' }}) 
                                            ({{ $job_data->designation_name ?? 'Not Set' }}) 
                                            ({{ $job_data->branch_name ?? 'Not Set' }})
                                        </span>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Employment Type</strong><br>{{ ucfirst(str_replace('_', ' ', $job_data->employment_type ?? 'Not Set')) }}</td>
                                <td><strong>Entity Date of Joining</strong><br>{{ isset($job_data->entity_date_of_joining) ? \Carbon\Carbon::parse($job_data->entity_date_of_joining)->format('d M Y') : 'Not Set' }}</td>
                                <td><strong>Group Date of Joining</strong><br>{{ isset($job_data->group_date_of_joining) ? \Carbon\Carbon::parse($job_data->group_date_of_joining)->format('d M Y') : 'Not Set' }}</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td><strong>Duration </strong><br>{{ isset($job_data->position_start_date) ? \Carbon\Carbon::parse($job_data->position_start_date)->format('d M Y') : 'Not Set' }} <strong>TO</strong> {{ isset($job_data->position_end_date) ? \Carbon\Carbon::parse($job_data->position_end_date)->format('d M Y') : (isset($job_data->position_start_date) ? 'Present' : 'Not Set') }}</td>
                                </tr>
                        </tbody>
                    </table>

                    <!-- Location Information -->
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th colspan="3" class="text-dark text-center" style="font-size: 1.25rem; white-space: nowrap;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>
                                            ({{ $job_data->working_location_name ?? 'Not Set' }})
                                            ({{ $job_data->working_location_code ?? 'Not Set' }}) 

                                        </span>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Working Zone</strong><br>{{ $job_data->working_zone_name ?? 'Not Set' }}</td>
                                <td><strong>Working State</strong><br>{{ $job_data->working_state_name ?? 'Not Set' }}</td>
                                <td><strong>Working City</strong><br>{{ $job_data->working_city_name ?? 'Not Set' }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Statutory Location Information -->
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th colspan="3" class="text-dark text-center" style="font-size: 1.25rem; white-space: nowrap;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>
                                            ({{ $job_data->statutory_location_name ?? 'Not Set' }})
                                            ({{ $job_data->statutory_location_code ?? 'Not Set' }}) 

                                        </span>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Statutory Zone</strong><br>{{ $job_data->statutory_zone_name ?? 'Not Set' }}</td>
                                <td><strong>Statutory State</strong><br>{{ $job_data->statutory_state_name ?? 'Not Set' }}</td>
                                <td><strong>Statutory City</strong><br>{{ $job_data->statutory_city_name ?? 'Not Set' }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Additional Information -->
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <td><strong>Grade</strong><br>{{ $job_data->grade ?? 'Not Set' }}</td>
                                <td><strong>Band</strong><br>{{ $job_data->band ?? 'Not Set' }}</td>
                                <td><strong>Business Unit</strong><br>{{ $job_data->business_unit ?? 'Not Set' }}</td>
                            </tr>
                        </tbody>
                    </table>
                @else
                    <p>No Job Information Available.</p>
                @endif
            </div>
        </div>
    </div>
</div>
