<div class="tab-pane fade show" id="profile-three" role="tabpanel" aria-labelledby="profile-tab-three">
    <div class="col-md-12 col-sm-12"  style="margin-top: 20px ;">
        <div class="card">
        <div class="card-header blur-shadow p-2 shadow-showcase d-flex justify-content-between align-items-center">

        <strong>   <h2 >Personal Details</h2></strong>

            @if(isset($personal_data) && !empty($personal_data))
                <a href="#" class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
                    data-bs-toggle="modal"
                    data-bs-target="#editPersonalDetailsModal">
            Edit
            </a>

            @else
                <a href="#"  class="card-link bg-primary-light pl-3 pr-3 pt-2 pb-2 rounded d-inline-block"
                    data-bs-toggle="modal"
                    data-bs-target="#editPersonalDetailsModal"
                    onclick="setPersonalData({})"> <!-- Empty object for adding -->
                Add
            </a>
            @endif
        </div>

        <div class="card-body ">
        <div class="row mt-2">
            <div class="col-sm-6">
                <blockquote class="blockquote">
                    <h5>Full Name</h5>
                </blockquote>
                <p class="text-muted">
                    {{
                        implode(' ', array_filter([
                            isset($personal_data['title']) ? $personal_data['title'] : null,
                            isset($personal_data['first_name']) ? $personal_data['first_name'] : null,
                            isset($personal_data['middle_name']) ? $personal_data['middle_name'] : null,
                            isset($personal_data['last_name']) ? $personal_data['last_name'] : null
                        ])) ?: 'Not set'
                    }}
                </p>
            </div>
                <div class="col-sm-6">
                    <blockquote class="blockquote">
                        <h5>Father's Name</h5>
                    </blockquote>
                    <p class="text-muted">{{ isset($personal_data['father_name']) ? $personal_data['father_name'] : 'Not set' }}</p>
                </div>
            </div>

            <div class="row mt-2">


            </div>
            <div class="row mt-2">
                <div class="col-sm-6">
                    <blockquote class="blockquote">
                        <h5>Mother's Name</h5>
                    </blockquote>
                    <p class="text-muted">{{ isset($personal_data['mother_name']) ? $personal_data['mother_name'] : 'Not set' }}</p>
                </div>
                <div class="col-sm-6">
                    <blockquote class="blockquote">
                        <h5>Date of Birth</h5>
                    </blockquote>
                    <p class="text-muted">{{ isset($personal_data['date_of_birth']) ? \Carbon\Carbon::parse($personal_data['date_of_birth'])->format('d M, Y') : 'Not set' }}</p>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-sm-6">
                    <blockquote class="blockquote">
                        <h5>Place of Birth</h5>
                    </blockquote>
                    <p class="text-muted">{{ isset($personal_data['place_of_birth']) ? $personal_data['place_of_birth'] : 'Not set' }}</p>
                </div>
                <div class="col-sm-6">
                    <blockquote class="blockquote">
                        <h5>Religion</h5>
                    </blockquote>
                    <p class="text-muted">{{ isset($personal_data['religion']) ? $personal_data['religion'] : 'Not set' }}</p>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-sm-6">
                    <blockquote class="blockquote">
                        <h5>Nationality</h5>
                    </blockquote>
                    <p class="text-muted">{{ isset($personal_data['nationality']) ? $personal_data['nationality'] : 'Not set' }}</p>
                </div>
                <div class="col-sm-6">
                    <blockquote class="blockquote">
                        <h5>Blood Group</h5>
                    </blockquote>
                    <p class="text-muted">{{ isset($personal_data['blood_group']) ? $personal_data['blood_group'] : 'Not set' }}</p>
                </div>
            </div>
            <div class="row mt-2">



                <div class="col-sm-6">
                    <blockquote class="blockquote">
                    <h5>Marital Status</h5>
                    </blockquote>
                    <p class="text-muted">  {{ isset($personal_data['marital_status']) ? ucfirst($personal_data['marital_status']) : 'Not set' }}</p>
                </div>

             <!-- Show Spouse Name only if Marital Status is 'Married' -->
               @if(isset($personal_data['marital_status']) && $personal_data['marital_status'] === 'married')


               <div class="col-sm-6">
                    <blockquote class="blockquote">
                    <h5>Spouse Name</h5>
                    </blockquote>
                    <p class="text-muted">  {{ isset($personal_data['spouse_name']) ? ucfirst($personal_data['spouse_name']) : 'Not set' }}</p>
                </div>


            @endif
             </div>
        <div class="row mt-2">

                <div class="col-sm-6">
                    <blockquote class="blockquote">
                        <h5>Physical Handicapped</h5>
                    </blockquote>
                    <p class="text-muted">{{ isset($personal_data['physical_handicapped']) ? ucfirst($personal_data['physical_handicapped']) : 'Not set' }}</p>
                </div>
            @if(isset($personal_data['emp_per_id']) && (isset($handicapped_img_path) && !empty($handicapped_img_path)) || (old('handicapped_img_path') && !empty(old('handicapped_img_path'))))
            <div class="col-md-4" style="height: 200px; bottom: 20px; padding-left: 6px; right: 70px;">
                <div class="card-body image-thumb">
                    <label class="mb-4 text-center" for="ifsc_code" style="margin-left: 60px;">
                        Physical Handicapped Document Uploaded
                        <i class="las la-check text-success" style="font-size: 20px;"></i>
                    </label>
                    <div class="mb-4 text-center rounded iq-thumb" style="padding-left: 6px; right: 20px; margin-bottom: 4px; bottom: 30px;">
                        <a href="{{ $handicapped_img_path ? route('downloadHandicappedFile', ['emp_per_id' => $personal_data['emp_per_id']]) : '#' }}" target="_blank">
                            <img src="{{ $handicapped_img_path ?? '../assets/images/layouts/page-7/default.png' }}"
                                class="img-fluid"
                                alt="Handicapped Image"
                                style="max-width: 100px; height: auto;" />
                            <h6>{{ 'handicapped_' . ($personal_data['first_name'] ?? 'N/A') }}</h6>
                        </a>
                    </div>
                </div>
            </div>

            @endif
            <div class="col-sm-6">
            <blockquote class="blockquote">
                <h5>Gender</h5>
            </blockquote>
            <p class="text-muted">{{ isset($personal_data['gender']) ? $personal_data['gender'] : 'Not set' }}</p>
        </div>








        </div>
    </div>
</div>

{{-- Modal is included once at card/container level to avoid duplicate DOM IDs --}}
@push('modals')
    @once
        @include('employees.personal_form_modal_pop_up')
    @endonce
@endpush
