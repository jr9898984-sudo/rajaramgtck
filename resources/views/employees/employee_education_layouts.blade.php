<div class="tab-pane fade show" id="contact-three" role="tabpanel" aria-labelledby="contact-tab-three">
    <div class="col-md-6 col-sm-12">
        <!-- Job Details Card -->
        <div class="card">
            <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                <h2>Education Details</h2>
                <div>
                    <a href="#" class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
                        data-toggle="modal"
                        data-target="#editEducationModal"
                        onclick="clearEducationForm()"> <!-- Attach clearEducationForm function -->
                        Add More Education
                    </a>
                    
                </div>
            </div>
            <div class="card-body">
                @if(isset($education_data) && !empty($education_data))
                    @foreach($education_data as $index => $education)
                    <!-- Personal Information -->
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                            <th colspan="3" class="text-dark text-center" style="font-size: 1.25rem; white-space: nowrap;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="mx-auto">
                                        {{ $education->degree_name ?? 'N/A' }} ({{ $education->branch_name ?? 'N/A' }})
                                    </span>
                                    <a href="#" class="btn btn-primary btn-sm"
                                    data-toggle="modal"
                                    data-target="#editEducationModal"
                                    onclick="populateEducationForm({{ json_encode($education) }})">
                                        Edit
                                    </a>
                                </div>
                            </th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td><strong>CGPA</strong><br>{{ $education->cgpa ?? 'N/A' }}</td>
                                <td><strong>Status </strong><br>{{ $education->degree_status ?? 'N/A' }}</td>
                                <td><strong> Duration</strong><br>{{ $education->degree_joining_date ?? 'N/A' }}
                                                            to
                                                            {{ $education->degree_ending_date ?? 'Present' }}</td>
                            </tr>
                        </tbody>
                    </table>
                @endforeach
            @else
        <p>No education information available.</p>
    @endif
    </div>
</div>
</div>
