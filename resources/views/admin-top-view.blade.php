


<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
<div class="iq-sidebar sidebar-default">
    <div class="iq-sidebar-logo d-flex align-items-center justify-content-between">
        <a href="/admin" class="header-logo">
            <img src="/assets/img/logo.svg" class="img-fluid rounded-normal light-logo" alt="logo">
            <img src="/assets/img/logo.svg" class="img-fluid rounded-normal darkmode-logo" alt="logo">
        </a>
        <div class="iq-menu-bt-sidebar">
            <i class="las la-bars wrapper-menu"></i>
        </div>
    </div>

    <div class="btn-group" data-scroll="1">
        <div class="data-scrollbar" data-scroll="1" data-scroll="true" tabindex= "-1" style = "overflow: hidden; outline:none;">
            <div class="new-create select-dropdown input-prepend input-append">
                <div class="btn-group">
                    <div class="search-query selet-caption">
                        <i class="bi bi-house-fill pr-2"></i> <!-- Home icon -->
                        <a href="{{ url('/dashboard') }}" class="">Dashboard</a>
                        <span class="search-replace"></span>
                    </div>
                </div>
            </div>

            <nav class="iq-sidebar-menu">
                <ul id="iq-sidebar-toggle" class="iq-menu">

                    <!-- Company Sidebar Navigation -->
                    <li class="active">
                        <a href="#company-menu" class="collapsed" data-toggle="collapse"
                           aria-expanded="{{ Request::is('company', 'company-entity', 'add-entity') ? 'true' : 'false' }}">
                            <i class="las la-hdd"></i><span>Group</span>
                            <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                            <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                        </a>
                        <ul id="company-menu" class="iq-submenu collapse {{ Request::is('companies*', 'company-entity*', 'branch*') ? 'show' : '' }}">
                            <li class="{{ Request::is('companies') ? 'active' : '' }}">
                                <a href="{{'/companies'}}">
                                    <i class="lab la-blogger-b"></i><span>Group of Companies </span>
                                </a>
                            </li>
                            <li class="{{ Request::is('company-entity*') ? 'active' : '' }}">
                                <a href="{{'/company-entity'}}">
                                    <i class="lab la-blogger-b"></i><span> Entity List</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('branch*') ? 'active' : '' }}">
                                <a href="{{'/branch'}}">
                                    <i class="lab la-blogger-b"></i><span>Branch List</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Branch Sidebar Navigation -->


                    <!-- Employee Sidebar Navigation -->
                    <li class="active">
                        <a href="#employee-menu" class="collapsed" data-toggle="collapse"
                           aria-expanded="{{ Request::is('employee', 'employee-entity', 'add-employee') ? 'true' : 'false' }}">
                            <i class="las la-user"></i><span>Employee</span>
                            <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                            <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                        </a>
                        <ul id="employee-menu" class="iq-submenu collapse {{ Request::is('employee', 'view-employee', 'add-employee') ? 'show' : '' }}">

                            <li class="{{ Request::is('view-employee') ? 'active' : '' }}">
                                <a href="{{'/view-employee'}}">
                                    <i class="lab la-blogger-b"></i><span>View Employee </span>
                                </a>
                            </li>
                            <li class="{{ Request::is('personal-detail') ? 'active' : '' }}">
                                <a href="{{'/personal-detail'}}">
                                    <i class="las la-plus-circle"></i><span>Add Employee</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                  <!-- Master Sidebar Navigation -->
                <li class="active">
                    <a href="#master-menu" class="collapsed" data-toggle="collapse"
                    aria-expanded="{{ Request::is('zones', 'states', 'city') ? 'true' : 'false' }}">
                        <i class="las la-cogs"></i>
                        <span>Master</span>
                        <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                        <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                    </a>
                    <ul id="master-menu" class="iq-submenu collapse {{ Request::is('zones', 'states', 'cities','company-types','service-types','business-category','bloodgroup','user','user-role') ? 'show' : '' }}">

                        <!-- Zones Sidebar Navigation -->
                        <li class="{{ Request::is('zones') ? 'active' : '' }}">
                            <a href="{{ url('/zones') }}">
                                <i class="las la-map"></i><span>Zones</span>
                            </a>
                        </li>

                        <!-- States Sidebar Navigation -->
                        <li class="{{ Request::is('states') ? 'active' : '' }}">
                            <a href="{{ url('/states') }}">
                                <i class="las la-flag"></i><span>States</span>
                            </a>
                        </li>

                        <!-- Cities Sidebar Navigation -->
                        <li class="{{ Request::is('cities') ? 'active' : '' }}">
                            <a href="{{ url('/cities') }}">
                                <i class="las la-city"></i><span>Cities</span>
                            </a>
                        </li>

                        <li class="{{ Request::is('company-types') ? 'active' : '' }}">
                            <a href="{{ url('/company-types') }}">
                                <i class="lab la-blogger-b"></i><span>Company Type</span>
                            </a>
                        </li>

                        <li class="{{ Request::is('service-types') ? 'active' : '' }}">
                            <a href="{{ url('/service-types') }}">
                                <i class="las la-cogs"></i><span>Service Type</span>
                            </a>
                        </li>

                        <li class="{{ Request::is('business-category') ? 'active' : '' }}">
                            <a href="{{ url('/business-category') }}">
                                <i class="las la-briefcase"></i><span>Business Category</span>
                            </a>
                        </li>

                        <li class="{{ Request::is('bloodgroup') ? 'active' : '' }}">
                            <a href="{{ url('/bloodgroup') }}">
                                <i class="las la-tint"></i><span>Blood Group</span>
                            </a>
                        </li>

                        <li class="{{ Request::is('user') ? 'active' : '' }}">
                            <a href="{{ url('/user') }}">
                                <i class="las la-user"></i><span>User</span>
                            </a>
                        </li>
                        <li class="{{ Request::is('user-role') ? 'active' : '' }}">
                            <a href="{{ url('/user-role') }}">
                            <i class="las la-user-tag"></i><span>User Role</span>
                            </a>
                        </li>
                        <li class="{{ Request::is('designations') ? 'active' : '' }}">
                            <a href="{{ url('/designations') }}">
                            <i class="las la-user-tag"></i><span>Desigantion</span>
                            </a>
                        </li>
                        <li class="{{ Request::is('departments') ? 'active' : '' }}">
                            <a href="{{ url('/departments') }}">
                            <i class="las la-sitemap"></i> <span>Department</span>
                            </a>
                        </li>
                       
                    </ul>
                </li>
                <li class="active">
                        <!-- Attendance and Payroll Menu -->
                        <a href="#attendance-payroll-menu"
                        class="collapsed"
                        data-toggle="collapse"
                        aria-expanded="{{ Request::is('attendence-record') ? 'true' : 'false' }}">
                            <i class="las la-calendar"></i>
                            <span>Attendance & Payroll</span>
                            <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                            <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                        </a>

                        <!-- Submenu -->
                        <ul id="attendance-payroll-menu"
                            class="iq-submenu collapse {{ Request::is('attendence-record') ? 'show' : '' }}">

                            <!-- Attendance Record Navigation -->
                            <li class="{{ Request::is('attendence-record') ? 'active' : '' }}">
                                <a href="{{ url('/attendence-record') }}">
                                    <i class="las la-map"></i>
                                    <span>Attendance Record</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('payroll') ? 'active' : '' }}">
                                <a href="{{ url('/payroll') }}">
                                <i class="las la-wallet"></i>
                                    <span>Payroll</span>
                                </a>
                            </li>
                            <!-- <li class="{{ Request::is('leavemanage') ? 'active' : '' }}">
                                <a href="{{ url('/leavemanage') }}">
                                <i class="las la-calendar"></i>
                                    <span>Leave Management</span>
                                </a>
                            </li> -->
                            <li class="{{ Request::is('taxbenefits') ? 'active' : '' }}">
                                <a href="{{ url('/taxbenefits') }}">
                                <i class="las la-piggy-bank"></i>
                                    <span>Tax Benefits</span>
                                </a>
                            </li>

                        </ul>
                    </li>



                <li class="active">
                    <a href="#holiday-menu" class="collapsed" data-toggle="collapse"
                    aria-expanded="{{ Request::is('master_holidays', 'company_holidays_list', 'add_company_holidays') ? 'true' : 'false' }}">
                        <!-- Updated icon -->
                        <i class="las la-umbrella-beach"></i><span>Holiday Master</span>
                        <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                        <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                    </a>
                    <ul id="holiday-menu" class="iq-submenu collapse {{ Request::is('master-holidays*', 'company-holidays*') ? 'show' : '' }}">
                        <!-- Submenu: Master Holidays -->
                        <li class="{{ Request::is('master-holidays') ? 'active' : '' }}">
                            <a href="{{ url('/master-holidays') }}">
                                <!-- Updated icon -->
                                <i class="las la-sun"></i> <span> Master Holidays</span>
                            </a>
                        </li>
                        <!-- Submenu: Company Holidays -->
                        <li class="{{ Request::is('company-holidays') ? 'active' : '' }}">
                            <a href="{{ url('/company-holidays') }}">
                                <!-- Updated icon -->
                                <i class="las la-tree"></i> <span>Company Holidays</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="active">
                    <a href="#leave-menu" class="collapsed" data-toggle="collapse"
                    aria-expanded="{{ Request::is('add_leave_policies', 'leave_policies_list') ? 'true' : 'false' }}">
                        <!-- Updated icon -->
                        <i class="las la-paper-plane"></i><span>Leave Policy</span>
                        <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                        <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                    </a>
                    <ul id="leave-menu" class="iq-submenu collapse {{ Request::is('leave-policies*') ? 'show' : '' }}">
                        <!-- Submenu: Master Holidays -->
                        <li class="{{ Request::is('leave-policies') ? 'active' : '' }}">
                            <a href="{{ url('/leave-policies') }}">
                                <!-- Updated icon -->
                                <i class="las la-sun"></i> <span>Leave Policy List</span>
                            </a>
                        </li>
                        <!-- <li class="{{ Request::is('leavetypes') ? 'active' : '' }}">
                            <a href="{{ url('/leavetypes') }}">
                            <i class="las la-calendar"></i> <span>Leave type</span>
                            </a>
                        </li> -->
                        <li class="{{ Request::is('leavemanage') ? 'active' : '' }}">
                                <a href="{{ url('/leavemanage') }}">
                                <i class="las la-calendar"></i>
                                    <span>Leave Management</span>
                                </a>
                        </li>
                    </ul>
                </li>
                <li class="active">
                        <a href="#register-menu" class="collapsed" data-toggle="collapse"
                        aria-expanded="{{ Request::is('attendance', 'pay-register', 'child-labour', 'suspension', 'advance-amount', 'maternity-form') ? 'true' : 'false' }}">
                            <i class="las la-calendar"></i>
                            <span>Register</span>
                            <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                            <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                        </a>
                        <ul id="register-menu" class="iq-submenu collapse {{ Request::is('attendance', 'pay-register', 'child-labour', 'suspension', 'advance-amount', 'maternity-form') ? 'show' : '' }}">
                            <li class="{{ Request::is('attendance') ? 'active' : '' }}">
                                <a href="{{ url('/attendance') }}">
                                    <i class="las la-map"></i>
                                    <span>Attendance Register</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('pay-register') ? 'active' : '' }}">
                                <a href="{{ url('/pay-register') }}">
                                    <i class="las la-wallet"></i>
                                    <span>Pay Register</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('child-labour') ? 'active' : '' }}">
                                <a href="{{ url('/child-labour') }}">
                                    <i class="las la-user-slash"></i>
                                    <span>Child Labour List</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('suspension') ? 'active' : '' }}">
                                <a href="{{ url('/suspension') }}">
                                    <i class="las la-ban"></i>
                                    <span>Suspension List</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('advance-amount') ? 'active' : '' }}">
                                <a href="{{ url('/advance-amount') }}">
                                    <i class="las la-coins"></i>
                                    <span>Advance Amount</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('maternity-form') ? 'active' : '' }}">
                                <a href="{{ url('/maternity-form') }}">
                                    <i class="las la-baby"></i>
                                    <span>Maternity Benefit</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('compliance-lwf') ? 'active' : '' }}">
                                <a href="{{ url('/compliance-lwf') }}">
                                    <i class="las la-baby"></i>
                                    <span>Ease of Compliance Skills</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('new-skills-list') ? 'active' : '' }}">
                                <a href="{{ url('/new-skills-list') }}">
                                    <i class="las la-baby"></i>
                                    <span>Compliance Skills Wages</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="active">
                        <a href="#pdf-menu" class="collapsed" data-toggle="collapse"
                        aria-expanded="{{ Request::is('All-pdf-generation-forms', 'child-labour-pdf-list', 'maternity-list', 'form-b-lwf-list', 'leave-register-list', 'advance-register-list', 'suspension-register-list') ? 'true' : 'false' }}">
                            <i class="las la-file-pdf"></i>
                            <span>PDF Generation Forms</span>
                            <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                            <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                        </a>
                        <ul id="pdf-menu" class="iq-submenu collapse {{ Request::is('All-pdf-generation-forms', 'child-labour-pdf-list', 'maternity-list', 'form-b-lwf-list', 'leave-register-list', 'advance-register-list', 'suspension-register-list') ? 'show' : '' }}">
                            <li class="{{ Request::is('All-pdf-generation-forms') ? 'active' : '' }}">
                                <a href="{{ url('/All-pdf-generation-forms') }}">
                                    <i class="las la-list"></i>
                                    <span>Attendance & Payroll List</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('child-labour-pdf-list') ? 'active' : '' }}">
                                <a href="{{ url('/child-labour-pdf-list') }}">
                                    <i class="las la-user-slash"></i>
                                    <span>Child Labour PDF List</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('maternity-list') ? 'active' : '' }}">
                                <a href="{{ url('/maternity-list') }}">
                                    <i class="las la-baby"></i>
                                    <span>Maternity List</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('form-b-lwf-list') ? 'active' : '' }}">
                                <a href="{{ url('/form-b-lwf-list') }}">
                                    <i class="las la-file-alt"></i>
                                    <span>Form B LWF Quarterly List</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('leave-register-list') ? 'active' : '' }}">
                                <a href="{{ url('/leave-register-list') }}">
                                    <i class="las la-sun"></i>
                                    <span>Leave List</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('advance-register-list') ? 'active' : '' }}">
                                <a href="{{ url('/advance-register-list') }}">
                                    <i class="las la-coins"></i>
                                    <span>Advance Amount List</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('suspension-register-list') ? 'active' : '' }}">
                                <a href="{{ url('/suspension-register-list') }}">
                                    <i class="las la-ban"></i>
                                    <span>Suspension List</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('ease-compliance-form') ? 'active' : '' }}">
                                <a href="{{ url('/ease-compliance-form') }}">
                                    <i class="las la-ban"></i>
                                    <span>Ease of Compliance Pdf</span>
                                </a>
                            </li>
                        </ul>
                    </li>



<!-- 
                            <li class="active">
                         
                            <a href="#Form-menu"
                                class="collapsed"
                                data-toggle="collapse"
                                aria-expanded="{{ Request::is('pdfform1','pdfform2','pdfform3','pdfform4','form_5','form_6','form_7','form_8','form_9','form_10','form_11') ? 'true' : 'false' }}">
                                <i class="las la-calendar"></i>
                                <span>Forms</span>
                                <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                                <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                            </a>

                        
                            <ul id="Form-menu"
                                class="iq-submenu collapse {{ Request::is('pdfform1','pdfform2','pdfform3','pdfform4','form5','form6','form7','form8','form9','form10','form11') ? 'show' : '' }}">

                              

                                <li class="{{ Request::is('formats3') ? 'active' : '' }}">
                                    <a href="{{ url('/formats3') }}">
                                        <i class="las la-file-pdf"></i>
                                        <span>Format3</span>
                                    </a>
                                </li>
                                <li class="{{ Request::is('formats4') ? 'active' : '' }}">
                                    <a href="{{ url('/formats4') }}">
                                        <i class="las la-file-pdf"></i>
                                        <span>Format4</span>
                                    </a>
                                </li>
                                <li class="{{ Request::is('form5') ? 'active' : '' }}">
                                    <a href="{{ url('/form5') }}">
                                        <i class="las la-file-pdf"></i>
                                        <span>Format5</span>
                                    </a>
                                </li>
                                <li class="{{ Request::is('form6') ? 'active' : '' }}">
                                    <a href="{{ url('/form6') }}">
                                        <i class="las la-file-pdf"></i>
                                        <span>Format6</span>
                                    </a>
                                </li>
                                <li class="{{ Request::is('form7') ? 'active' : '' }}">
                                    <a href="{{ url('/form7') }}">
                                        <i class="las la-file-pdf"></i>
                                        <span>Format7</span>
                                    </a>
                                </li>
                                <li class="{{ Request::is('form8') ? 'active' : '' }}">
                                    <a href="{{ url('/form8') }}">
                                        <i class="las la-file-pdf"></i>
                                        <span>Format8</span>
                                    </a>
                                </li>
                                <li class="{{ Request::is('form9') ? 'active' : '' }}">
                                    <a href="{{ url('/form9') }}">
                                        <i class="las la-file-pdf"></i>
                                        <span>Format9</span>
                                    </a>
                                </li>
                                <li class="{{ Request::is('form10') ? 'active' : '' }}">
                                    <a href="{{ url('/form10') }}">
                                        <i class="las la-file-pdf"></i>
                                        <span>Format10</span>
                                    </a>
                                </li>
                                <li class="{{ Request::is('form11') ? 'active' : '' }}">
                                    <a href="{{ url('/form11') }}">
                                        <i class="las la-file-pdf"></i>
                                        <span>Format11</span>
                                    </a>
                                </li>
                            </ul>
                        </li> 
 -->


                </ul>
            </nav>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

<script src="{{ asset('assets/js/company-entity.js') }}"></script>

<script src="{{ asset('assets/js/company-hierarchy.js') }}"></script>
<script src="{{ asset('assets/js/leave-policies.min.js') }}"></script>
<script src="{{ asset('assets/js/leave_manage.js') }}"></script>
<script src="{{ asset('assets/js/tax_benefits.js') }}"></script>
<script src="{{ asset('assets/js/leave_type.min.js') }}"></script>

