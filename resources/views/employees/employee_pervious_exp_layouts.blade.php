
<div class="col-md-6 col-sm-12"  style="margin-top: 20px ;"> <!-- Previous Experience Section -->
    <div class="card">
        <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">
            <h2 >Previous Experience</h2>
            <a href="#"
                class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
                data-toggle="modal"
                data-target="#editexperienceModal"
                onclick="clearExperienceForm()">
                Add Experience
            </a>
        </div>
        <div class="card-body">
            @if(isset($exp_data) && !empty($exp_data))
                @foreach($exp_data as $index => $experience)
                    <!-- Experience Table -->
                    <table class="table table-bordered">
                    <thead>
                            <tr>
                            <th colspan="5" class="text-dark text-center" style="font-size: 1.25rem;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="mx-auto">
                                    {{ $experience->company_name ?? 'N/A' }} ( {{ $experience['job_title'] ?? 'Not Set' }} )                                    </span>
                                    <a href="#" class="btn btn-primary btn-sm"
                                    data-toggle="modal"
                                    data-target="#editexperienceModal"
                                    onclick="populateExperienceForm({{ json_encode($experience) }}, {{ json_encode($latestExperienceFiles[$experience->exp_id] ?? []) }})">

                                        Edit
                                    </a>
                                </div>
                            </th>
                            </tr>
                                </thead>
                                    <tbody>
                                        <tr>
                                        
                                        <td>
                                    <td>
                                        <strong>Duration</strong><br>
                                        {{ isset($experience->date_of_joining) ? \Carbon\Carbon::parse($experience->date_of_joining)->format('M Y') : 'N/A' }}
                                        <strong>TO</strong>
                                        {{ isset($experience->date_of_relieving) ? \Carbon\Carbon::parse($experience->date_of_relieving)->format('M Y') : 'Present' }}
                                    </td>
                                    <td><strong>Pincode</strong><br>{{ $experience->pincode ?? 'N/A' }}</td>
                                        <td><strong>State </strong><br>{{ $experience->state_name ?? 'N/A' }}</td>
                                        <td><strong>city </strong><br>{{ $experience->city_name ?? 'N/A' }}</td>
                                        

                                        </tr>
                                    </tbody>
                                </table>

                   

                    <!-- Edit Button -->
                   
                @endforeach
            @else
                <p>No experience details available.</p>
            @endif
        </div>
    </div>
</div>

</div>
</div> <!-- End of ROW  -->
</div> <!-- End of ROW  -->


