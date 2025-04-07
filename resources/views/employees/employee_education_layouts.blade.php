<div class="row"> <!-- Parent Row for side by side cards -->
    <div class="col-md-6 col-sm-12"  style="margin-top: 20px ;">
        <!-- Job Details Card -->
        <div class="card">
            <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
                <h2>Education Details</h2>
                <div>
                    <a href="#" class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
                        data-toggle="modal"
                        data-target="#editEducationModal"
                        data-title="Add Education Information"
                        onclick="clearEducationForm()"> <!-- Attach clearEducationForm function -->
                        Add Education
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
                                    data-title="Edit Education Information"
                                    onclick="populateEducationForm({{ json_encode($education) }}, {{ json_encode($latestEducationFiles[$education->education_id] ?? []) }})">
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
                                <td>
                                <strong>Duration</strong><br>
                                {{ isset($education->degree_joining_date) ? \Carbon\Carbon::parse($education->degree_joining_date)->format('d M Y') : 'N/A' }}
                                <strong>TO</strong>
                                {{ isset($education->degree_ending_date) ? \Carbon\Carbon::parse($education->degree_ending_date)->format('d M Y') : 'Present' }}
                            </td>


                        </tbody>
                    </table>
                @endforeach
            @else
        <p>No education information available.</p>
    @endif
    </div>
</div>
</div>


