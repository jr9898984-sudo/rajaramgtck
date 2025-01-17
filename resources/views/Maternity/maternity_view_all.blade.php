<div class="content-page">
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger shadow-lg">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-sm-12">
                <div class="card shadow-lg">
                    <div class="card-header d-flex justify-content-between align-items-center shadow-sm p-3">
                        <div class="header-title">
                            <h2 class="font-weight-bold mb-0">Maternity Details</h2>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">
        <!-- Group Name -->
                                    <!-- Group Name -->
                                    <div class="form-group col-md-4">
                                    <label for="company_id" class="required">Group Name:</label>
                                    <input type="text" class="form-control" id="company_id" 
                                        value="{{ $companyName ?? 'N/A' }}" readonly>
                                </div>

                                <!-- Entity Name -->
                                <div class="form-group col-md-4">
                                    <label for="entity_name" class="required">Entity Name:</label>
                                    <input type="text" class="form-control" id="entity_name" 
                                        value="{{ $companyEntityName ?? 'N/A' }}" readonly>
                                </div>

                                <!-- Branch Name -->
                                <div class="form-group col-md-4">
                                    <label for="branch_name" class="required">Branch Name:</label>
                                    <input type="text" class="form-control" id="branch_name" 
                                        value="{{ $branchEntityName ?? 'N/A' }}" readonly>
                                </div>


                                                        <div class="form-group col-md-4">
                                <label for="employee_id">Employee ID:</label>
                                <select id="employee_id" class="form-control" name="employee_id" disabled>
                                    <option value="{{ old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($maternity->emp_comapny_job_id) ? $maternity->emp_comapny_job_id : '')) }}"
                                        {{ (old('employee_id', isset($_GET['employee_id']) ? $_GET['employee_id'] : (isset($maternity->emp_comapny_job_id) ? $maternity->emp_comapny_job_id : '')) == (isset($maternity->emp_comapny_job_id) ? $maternity->emp_comapny_job_id : '')) ? 'selected' : '' }}>
                                        {{ isset($maternity->employee_id) ? $maternity->employee_id : 'Select Employee' }}
                                    </option>
                                </select>
                            </div>
                            <!-- Maternity Dates Section -->
                             <div class="form-group col-md-4">
                                <label for="maternity_start_date">Maternity Start Date:</label>
                                <p class="form-control-plaintext">{{ $maternity->maternity_start_date ? \Carbon\Carbon::parse($maternity->maternity_start_date)->format('d, M Y') : 'N/A' }}</p>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="maternity_end_date">Maternity End Date:</label>
                                <p class="form-control-plaintext">{{ $maternity->maternity_end_date ? \Carbon\Carbon::parse($maternity->maternity_end_date)->format('d, M Y') : 'N/A' }}</p>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="discharge_date">Discharge Date:</label>
                                <p class="form-control-plaintext">{{ $maternity->discharge_date ? \Carbon\Carbon::parse($maternity->discharge_date)->format('d, M Y') : 'N/A' }}</p>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="women_notice_date">Women Gives Notice Date:</label>
                                <p class="form-control-plaintext">{{ $maternity->women_notice_date ? \Carbon\Carbon::parse($maternity->women_notice_date)->format('d, M Y') : 'N/A' }}</p>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="child_birth_date">Child Birth Date:</label>
                                <p class="form-control-plaintext">{{ $maternity->child_birth_date ? \Carbon\Carbon::parse($maternity->child_birth_date)->format('d, M Y') : 'N/A' }}</p>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="proof_of_delivery_date">Proof of Delivery Date:</label>
                                <p class="form-control-plaintext">{{ $maternity->proof_of_delivery_date ? \Carbon\Carbon::parse($maternity->proof_of_delivery_date)->format('d, M Y') : 'N/A' }}</p>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="proof_illness_date">Proof of Illness Date:</label>
                                <p class="form-control-plaintext">{{ $maternity->proof_illness_date ? \Carbon\Carbon::parse($maternity->proof_illness_date)->format('d, M Y') : 'N/A' }}</p>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="maternit_benefit_paid_date">Maternity Benefit Paid Date:</label>
                                <p class="form-control-plaintext">{{ $maternity->maternit_benefit_paid_date ? \Carbon\Carbon::parse($maternity->maternit_benefit_paid_date)->format('d, M Y') : 'N/A' }}</p>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="subsequent_payment_date">Subsequent Payment Date:</label>
                                <p class="form-control-plaintext">{{ $maternity->subsequent_payment_date ? \Carbon\Carbon::parse($maternity->subsequent_payment_date)->format('d, M Y') : 'N/A' }}</p>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="bonus_date">Bonus Date:</label>
                                <p class="form-control-plaintext">{{ $maternity->bonus_date ? \Carbon\Carbon::parse($maternity->bonus_date)->format('d, M Y') : 'N/A' }}</p>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="wages_paid_date">Wages Paid Date:</label>
                                <p class="form-control-plaintext">{{ $maternity->wages_paid_date ? \Carbon\Carbon::parse($maternity->wages_paid_date)->format('d, M Y') : 'N/A' }}</p>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="leave_granted_date">Wages Paid Leave Date:</label>
                                <p class="form-control-plaintext">{{ $maternity->leave_granted_date ? \Carbon\Carbon::parse($maternity->leave_granted_date)->format('d, M Y') : 'N/A' }}</p>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="pregnancy_proof_date">Pregnancy Proof Date:</label>
                                <p class="form-control-plaintext">{{ $maternity->pregnancy_proof_date ? \Carbon\Carbon::parse($maternity->pregnancy_proof_date)->format('d, M Y') : 'N/A' }}</p>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="date_of_leave_granted">Date of Leave Granted:</label>
                                <p class="form-control-plaintext">{{ $maternity->date_of_leave_granted ? \Carbon\Carbon::parse($maternity->date_of_leave_granted)->format('d, M Y') : 'N/A' }}</p>
                            </div>


                            <div class="form-group col-md-4">
                                <label for="nominated_person_name">Nominated Person Name:</label>
                                <p class="form-control-plaintext">{{ $maternity->nominated_person_name ?? 'N/A' }}</p>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="join_benefit_one_name">Join Benefit One Name:</label>
                                <p class="form-control-plaintext">{{ $maternity->join_benefit_one_name ?? 'N/A' }}</p>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="maternity_remarks">Maternity Remarks:</label>
                                <p class="form-control-plaintext">{{ $maternity->maternity_remarks ?? 'N/A' }}</p>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="join_benefit_two_name">Join Benefit Two Name:</label>
                                <p class="form-control-plaintext">{{ $maternity->join_benefit_two_name ?? 'N/A' }}</p>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="days_of_not_employed">Days of Not Employed:</label>
                                <p class="form-control-plaintext">{{ $maternity->days_of_not_employed ?? 'N/A' }}</p>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="days_of_laid_off">Days of Laid Off:</label>
                                <p class="form-control-plaintext">{{ $maternity->days_of_laid_off ?? 'N/A' }}</p>
                            </div>

                        </div>

                        <div class="form-group text-center">
                            <button type="button" class="btn btn-danger mt-2 mx-4 shadow-sm" onclick="window.location='{{ url('/maternity-form') }}'">Back</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
