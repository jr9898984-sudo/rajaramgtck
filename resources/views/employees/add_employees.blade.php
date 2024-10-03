<div class="wrapper">
    <div class="content-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title"> Add Employees Details</h4>
                            </div>
                        </div>



                        <div class="card-body">
                            <div class="new-user-info">
                                <form action="" method="post">
                                    <div class="row">
                                        <input type="hidden" name="_token" value="{{csrf_token()}}">
                                        <div class="form-group col-md-4">
                                            <label for="entity_name">Company Name:</label>
                                            <!-- <input type="text" class="form-control" id="entity_name"
                                                placeholder="Company Name"> -->
                                                <select id="company_id" name="company_id" class="form-control">
                                                <option selected>--select--</option>
                                                <!-- @foreach ($company as $companies)
                                                    <option value="{{$companies->company_id}}">{{$companies->company_name}}</option>
                                                @endforeach  -->

                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="company_entity_id">Select Entity:</label>
                                            <select id="company_entity_id" name="company_entity_id" class="form-control">
                                                <option value="">Select Entity</option>
                                                <!-- This will be populated with the entities -->
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="employee_type">Branch Name:</label>

                                            <select class="form-control" aria-label="Default select example">
                                                <option selected>--select--</option>
                                                <option>Branch 1</option>
                                                <option>Branch 2</option>
                                                <option>Branch 2</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="employee_id">Employee ID:</label>
                                            <input type="text" class="form-control" id="employee_id"
                                                placeholder="Employee ID">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="employee_full_name">Employee First Name:</label>
                                            <input type="text" class="form-control" id="employee_full_name"
                                                placeholder="Employee Full Name">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="employee_full_name">Employee middle Name:</label>
                                            <input type="text" class="form-control" id="employee_full_name"
                                                placeholder="Employee Full Name">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="employee_full_name">Employee Last Name:</label>
                                            <input type="text" class="form-control" id="employee_full_name"
                                                placeholder="Employee Full Name">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="official_email_id">Official Email ID:</label>
                                            <input type="email" class="form-control" id="official_email_id"
                                                placeholder="Official Email ID">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="group_date_of_joining">Group Date of Joining:</label>
                                            <input type="date" class="form-control" id="group_date_of_joining"
                                                placeholder="Group Date of Joining">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="entity_date_of_joining">Entity Date of Joining:</label>
                                            <input type="date" class="form-control" id="entity_date_of_joining"
                                                placeholder="Entity Date of Joining">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="employee_type">Employment Type:</label>
                                            <select class="form-control" aria-label="Default select example"
                                                onchange="changeStatus()" id="selectid">
                                                <option selected>--select--</option>
                                                <option value="1">Full Time</option>
                                                <option value="2">FTC</option>
                                                <option value="3">Offroll</option>
                                                <option value="4">Consultant</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="employee_status">Employee Status:</label>
                                            <!-- <input type="password" class="form-control" id="employee_status"
                                            placeholder="Employee Status"> -->
                                            <select class="form-control" aria-label="Default select example">
                                                <option selected>--select--</option>
                                                <option>Active</option>
                                                <option>Inactive</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="last_working_day">Last Working Day:</label>
                                            <input type="date" class="form-control" id="last_working_day"
                                                placeholder="Last Working Day">
                                        </div>
                                        <div class="form-group col-md-4" id="contract-group">
                                            <label for="contract_start_date">Contract Start Date:</label>
                                            <input type="date" class="form-control" id="contract_start_date"
                                                placeholder="Contract Start Date">
                                        </div>
                                        <div class="form-group col-md-4" id="contract-group1">
                                            <label for="contract_end_date">Contract End Date:</label>
                                            <input type="date" class="form-control" id="contract_end_date"
                                                placeholder="Contract End Date">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="business_unit">Bussiness Unit:</label>
                                            <input type="text" class="form-control" id="business_unit"
                                                placeholder="Bussiness Unit">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="department">Department:</label>
                                            <input type="text" class="form-control" id="department"
                                                placeholder="Department">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="sub_department">Sub Department:</label>
                                            <input type="text" class="form-control" id="sub_department"
                                                placeholder="Sub Department">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="agreement_date">Agreement Effective Date:</label>
                                            <input type="date" class="form-control" id="agreement_date"
                                                placeholder="Department">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="function">Function:</label>
                                            <input type="text" class="form-control" id="function"
                                                placeholder="Function">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="sub_function">Sub Function:</label>
                                            <input type="text" class="form-control" id="sub_function"
                                                placeholder="Sub Function">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="zone">Zone:</label>
                                            <input type="text" class="form-control" id="zone" placeholder="Zone">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="grade">Grade:</label>
                                            <input type="text" class="form-control" id="grade" placeholder="Grade">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="band">Band:</label>
                                            <input type="number" class="form-control" id="band" placeholder="Band">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="designation">Designation:</label>
                                            <input type="text" class="form-control" id="designation"
                                                placeholder="Designation">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="category">Category:</label>
                                            <input type="text" class="form-control" id="category"
                                                placeholder="Category">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="role">Role:</label>
                                            <input type="text" class="form-control" id="role" placeholder="Role">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="reporting_mngr_name">Reporting Manager Name:</label>
                                            <input type="text" class="form-control" id="reporting_mngr_name"
                                                placeholder="Reporting Manager Name">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="reprorting_mngr_email_id">Reporting Manager Email ID:</label>
                                            <input type="email" class="form-control" id="reprorting_mngr_email_id"
                                                placeholder="Reporting Manager Email ID">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="hrbp_name">HRBP Name:</label>
                                            <input type="text" class="form-control" id="hrbp_name"
                                                placeholder="HRBP Name">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="hrbp_email">HRBP Email ID:</label>
                                            <input type="email" class="form-control" id="hrbp_eamil" placeholder="Role">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="role">HRBP Email ID:</label>
                                            <input type="email" class="form-control" id="role" placeholder="Role">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="work_state">Work State:</label>
                                            <input type="text" class="form-control" id="work_state"
                                                placeholder="Work State">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="work_city">Work City:</label>
                                            <input type="text" class="form-control" id="work_city"
                                                placeholder="Work City">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="work_location_code">Work Location Code:</label>
                                            <input type="text" class="form-control" id="work_location_code"
                                                placeholder="Work Location Code">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="work_location_name">Work Location Name:</label>
                                            <input type="text" class="form-control" id="work_location_nmae"
                                                placeholder="Work Location Name">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="statuory_state">Statuory State:</label>
                                            <input type="text" class="form-control" id="statuory_state"
                                                placeholder="Statuory State">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="statuory_city">Statuory City:</label>
                                            <input type="text" class="form-control" id="statuory_city"
                                                placeholder="Statuory City">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="Statuory_location_code">Statuory Location Code:</label>
                                            <input type="text" class="form-control" id="Statuory_location_code"
                                                placeholder="Statuory Location Code">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="Statuory_location_name">Statuory Location Name:</label>
                                            <input type="text" class="form-control" id="Statuory_location_name"
                                                placeholder="Statuory Location Name">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="probation_confirmed_date">Probation Confirmed Date:</label>
                                            <input type="date" class="form-control" id="probation_confirmed_date"
                                                placeholder="Role">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="notice_periods_in days">Notice Period in Days:</label>
                                            <input type="number" class="form-control" id="notice_periods_in days"
                                                placeholder="Notice Period in Days">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="employees_mob_no">Employee's Mobile Number:</label>
                                            <input type="tele" class="form-control" id="employees_mob_no"
                                                placeholder="Employee's Mobile Number">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="bu_head">BU Head:</label>
                                            <input type="text" class="form-control" id="bu_head" placeholder="BU Head">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="experiance">Do you have Experiance:</label>
                                            <!-- <input type="text" class="form-control" id="experiance"
                                            placeholder="Do you have Experiance"> -->
                                            <select class="form-control" aria-label="Default select example">
                                                <option selected>--select--</option>
                                                <option>yes</option>
                                                <option>No</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="current_exp">Current Experiance:</label>
                                            <input type="number" class="form-control" id="current_exp"
                                                placeholder="Current Experiance">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="total_exp">Toatal Experiance:</label>
                                            <input type="number" class="form-control" id="total_exp"
                                                placeholder="Toatal Experiance">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="current_pf_no">Current Company PF Number:</label>
                                            <input type="text" class="form-control" id="current_pf_no"
                                                placeholder="Current Company PF Number">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="member_pf">Are you a member of PF?:</label>
                                            <!-- <input type="text" class="form-control" id="member_pf"
                                            placeholder="Are you a member of PF"> -->
                                            <select class="form-control" aria-label="Default select example">
                                                <option selected>--select--</option>
                                                <option>yes</option>
                                                <option>No</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="uan_no">UAN Number:</label>
                                            <input type="text" class="form-control" id="uan_no"
                                                placeholder="UAN Number">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="pf_type">PF Type:</label>
                                            <input type="text" class="form-control" id="pf_ype" placeholder="PF Type">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="uan_link">UAN Linked(Yes/NO):</label>
                                            <!-- <input type="text" class="form-control" id="uan_link"
                                            placeholder="UAN Linked"> -->
                                            <select class="form-control" aria-label="Default select example">
                                                <option selected>--select--</option>
                                                <option value>yes</option>
                                                <option value>No</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="probation_confirmed_date">Probation Confirmed Date:</label>
                                            <input type="date" class="form-control" id="probation_confirmed_date"
                                                placeholder="Role">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="member_pension_fund">Are you a member of Pension Fund?:</label>
                                            <!-- <input type="text" class="form-control" id="member_pension_fund"
                                            placeholder="Are you a member of Pension Fund"> -->
                                            <select class="form-control" aria-label="Default select example">
                                                <option selected>--select--</option>
                                                <option value>yes</option>
                                                <option value>No</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="member_esic">Are you a member of ESIC?:</label>
                                            <!-- <input type="text" class="form-control" id="member_esic"
                                            placeholder="Are you a member of ESIC?"> -->
                                            <select class="form-control" aria-label="Default select example">
                                                <option selected>--select--</option>
                                                <option value>yes</option>
                                                <option value>No</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="esi_no">ESI Number:</label>
                                            <input type="text" class="form-control" id="esi_no"
                                                placeholder="ESI Number">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="uan_linked">UAN Linked:</label>
                                            <!-- <input type="text" class="form-control" id="uan_linked"
                                            placeholder="UAN Linked"> -->
                                            <select class="form-control" aria-label="Default select example">
                                                <option selected>--select--</option>
                                                <option value>yes</option>
                                                <option value>No</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="esic_link">ESIC Linked:</label>
                                            <!-- <input type="text" class="form-control" id="esic_no"
                                            placeholder="ESI Number"> -->
                                            <select class="form-control" aria-label="Default select example">
                                                <option selected>--select--</option>
                                                <option value>yes</option>
                                                <option value>No</option>
                                            </select>
                                        </div>


                                    </div>
                                    <button class="btn btn-primary" value="Submit">Submit</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>

    function changeStatus() {
        var status = document.getElementById("selectid");
        if (status.value == "4") {
            document.getElementById("contract-group").style.visibility = "visible";
            document.getElementById("contract-group1").style.visibility = "visible";
        }
        else {
            document.getElementById("contract-group").style.visibility = "hidden";
            document.getElementById("contract-group1").style.visibility = "hidden";
        }
    }
</script>

<script>
$(document).ready(function () { 
    $.ajax({
        url: '/get-all-companies', 
        type: 'GET',
        dataType: 'json',
        success: function (data) {
            if (data.length > 0) {
                $.each(data, function (key, value) {
                    $('#company_id').append('<option value="' + value.company_id + '">' + value.company_name + '</option>');
                });
            } else {
                alert('We don\'t have any company names available.');
            }
        },
        error: function () {
            alert('Error retrieving companies.');
        }
    });
    $('#company_id').change(function () {
        var companyId = $(this).val(); 
        $('#company_entity_id').empty().append('<option value="">Select a Company Entity</option>');

        if (companyId) {
            $.ajax({
                url: '/get-company-entities/' + companyId,
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    if (data.length > 0) {
                        $.each(data, function (key, value) {
                            $('#company_entity_id').append('<option value="' + value.company_entity_id + '">' + value.entity_name + '</option>');
                        });
                    } else {
                        alert('We don\'t have any entity names for this company.');
                    }
                },
                error: function () {
                    alert('Error retrieving company entities.');
                }
            });
        }
    });
});
</script>
