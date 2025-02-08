<div class="content-page">
<div class="container-fluid px-4">
            <!-- Welcome Section -->  
            <h1 class="mt-4">Maternity </h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Maternity View All </li>
            </ol>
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
                    <table class="table table-bordered">
                     <tbody>
                                <!-- Row for Group Name -->
                            <tr>
                                <td scope="row">Group Name:   <strong>{{ $companyName ?? 'N/A' }}</strong></td>
                                <td scope="row">Entity Name:<strong>{{ $companyEntityName ?? 'N/A' }}</strong></td>
                                <td scope="row">Branch Name:<strong>{{ $branchEntityName ?? 'N/A' }}</strong></td>
                            </tr>

                            <!-- Row for Employee ID -->
                            <tr>
                                <td scope="row">Employee ID:<strong>{{ isset($maternity->employee_id) ? $maternity->employee_id : (isset($maternity->emp_company_table) ? $maternity->emp_company_table->employee_id : 'Select Employee') }}</strong></td>
                                <td scope="row">Maternity Start Date:<strong>{{ $maternity->maternity_start_date ? \Carbon\Carbon::parse($maternity->maternity_start_date)->format('d, M Y') : 'N/A' }}</strong></td>
                                <td scope="row">Maternity End Date:  <strong>{{ $maternity->maternity_end_date ? \Carbon\Carbon::parse($maternity->maternity_end_date)->format('d, M Y') : 'N/A' }}</strong></td>
                            </tr>

                            <!-- Row for Discharge Date -->
                            <tr>
                                <td scope="row">Discharge Date:  <strong>{{ $maternity->discharge_date ? \Carbon\Carbon::parse($maternity->discharge_date)->format('d, M Y') : 'N/A' }}</strong></td>
                                <td scope="row">Women Gives Notice Date: <strong>{{ $maternity->women_notice_date ? \Carbon\Carbon::parse($maternity->women_notice_date)->format('d, M Y') : 'N/A' }}</strong></td>
                                <td scope="row">Child Birth Date:  <strong>{{ $maternity->child_birth_date ? \Carbon\Carbon::parse($maternity->child_birth_date)->format('d, M Y') : 'N/A' }}</strong></td>
                            </tr>

                            <!-- Row for Proof of Delivery Date -->
                            <tr>
                                <td scope="row">Proof of Delivery Date:  <strong>{{ $maternity->proof_of_delivery_date ? \Carbon\Carbon::parse($maternity->proof_of_delivery_date)->format('d, M Y') : 'N/A' }}</strong></td>
                                <td scope="row">Proof of Illness Date:  <strong>{{ $maternity->proof_illness_date ? \Carbon\Carbon::parse($maternity->proof_illness_date)->format('d, M Y') : 'N/A' }}</strong></td>
                                <td scope="row">Maternity Benefit Paid Date:  <strong>{{ $maternity->maternit_benefit_paid_date ? \Carbon\Carbon::parse($maternity->maternit_benefit_paid_date)->format('d, M Y') : 'N/A' }}</strong></td>
                            </tr>

                            <!-- Row for Subsequent Payment Date -->
                            <tr>
                                <td scope="row">Subsequent Payment Date:  <strong>{{ $maternity->subsequent_payment_date ? \Carbon\Carbon::parse($maternity->subsequent_payment_date)->format('d, M Y') : 'N/A' }}</strong></td>
                                <td scope="row">Bonus Date:  <strong>{{ $maternity->bonus_date ? \Carbon\Carbon::parse($maternity->bonus_date)->format('d, M Y') : 'N/A' }}</strong></td>
                                <td scope="row">Wages Paid Date:  <strong>{{ $maternity->wages_paid_date ? \Carbon\Carbon::parse($maternity->wages_paid_date)->format('d, M Y') : 'N/A' }}</strong></td>
                            </tr>

                            <!-- Row for Leave Granted Date -->
                            <tr>
                                <td scope="row">Wages Paid Leave Date:  <strong>{{ $maternity->leave_granted_date ? \Carbon\Carbon::parse($maternity->leave_granted_date)->format('d, M Y') : 'N/A' }}</strong></td>
                                <td scope="row">Pregnancy Proof Date:  <strong>{{ $maternity->pregnancy_proof_date ? \Carbon\Carbon::parse($maternity->pregnancy_proof_date)->format('d, M Y') : 'N/A' }}</strong></td>
                                <td scope="row">Date of Leave Granted:   <strong>{{ $maternity->date_of_leave_granted ? \Carbon\Carbon::parse($maternity->date_of_leave_granted)->format('d, M Y') : 'N/A' }}</strong></td>
                            </tr>

                            <!-- Row for Nominated Person Name -->
                            <tr>
                                <td scope="row">Nominated Person Name: <strong>{{ $maternity->nominated_person_name ?? 'N/A' }}</strong></td>
                                <td scope="row">Join Benefit One Name: <strong>{{ $maternity->join_benefit_one_name ?? 'N/A' }}</strong></td>
                                <td scope="row">Maternity Remarks: <strong>{{ $maternity->maternity_remarks ?? 'N/A' }}</strong></td>
                            </tr>

                            <!-- Illness Start Date -->
                            <tr>
                                <td scope="row">Illness Start Date: <strong>{{ $maternity->illness_start_date ?? 'N/A' }}</strong></td>
                                <td scope="row">Illness End Date: <strong>{{ $maternity->illness_end_date ?? 'N/A' }}</strong></td>
                                <td scope="row">Illness Leave Compensation Paid: <strong>{{ $maternity->illness_leave_compensation_paid ?? 'N/A' }}</strong></td>
                            </tr>

                            <!-- Confinement Start Date -->
                            <tr>
                                <td scope="row">Confinement Start Date: <strong>{{ $maternity->confinement_start_date ?? 'N/A' }}</strong></td>
                                <td scope="row">Confinement End Date: <strong>{{ $maternity->confinement_end_date ?? 'N/A' }}</strong></td>
                                <td scope="row">Confinement Leave Compensation Paid: <strong>{{ $maternity->confinement_leave_compensation_paid ?? 'N/A' }}</strong></td>
                            </tr>

                            <!-- Miscarriage Start Date -->
                            <tr>
                                <td scope="row">Miscarriage Start Date: <strong>{{ $maternity->miscarriage_start_date ?? 'N/A' }}</strong></td>
                                <td scope="row">Miscarriage End Date: <strong>{{ $maternity->miscarriage_end_date ?? 'N/A' }}</strong></td>
                                <td scope="row">Miscarriage Leave Compensation Paid: <strong>{{ $maternity->miscarriage_leave_compensation_paid ?? 'N/A' }}</strong></td>
                            </tr>

                            <!-- Leave Sanctioned Dates -->
                            <tr>
                                <td scope="row">Miscarriage Leave Sanctioned Date: <strong>{{ $maternity->miscarriage_leave_sanctioned_date ?? 'N/A' }}</strong></td>
                                <td scope="row">Confinement Leave Sanctioned Date: <strong>{{ $maternity->confinement_leave_sanctioned_date ?? 'N/A' }}</strong></td>
                                <td scope="row">Illness Leave Sanctioned Date: <strong>{{ $maternity->illness_leave_sanctioned_date ?? 'N/A' }}</strong></td>
                            </tr>

                            <!-- Leave Rejected Dates -->
                            <tr>
                                <td scope="row">Miscarriage Leave Rejected Date: <strong>{{ $maternity->miscarriage_leave_rejected_date ?? 'N/A' }}</strong></td>
                                <td scope="row">Confinement Leave Rejected Date: <strong>{{ $maternity->confinement_leave_rejected_date ?? 'N/A' }}</strong></td>
                                <td scope="row">Illness Leave Rejected Date: <strong>{{ $maternity->illness_leave_rejected_date ?? 'N/A' }}</strong></td>
                            </tr>


                            <!-- Row for Join Benefit Two Name -->
                            <tr>
                                <td scope="row">Join Benefit Two Name:  <strong>{{ $maternity->join_benefit_two_name ?? 'N/A' }}</strong></td>
                            </tr>

                                    
                                </tbody>
                            </table>


                        <div class="form-group text-center">
                            <button type="button" class="btn btn-danger mt-2 mx-4 shadow-sm" onclick="window.location='{{ url('/maternity-form') }}'">Back</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
