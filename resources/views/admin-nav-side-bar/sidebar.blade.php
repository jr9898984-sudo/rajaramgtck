<!-- Sidebar with Accordion Functionality -->
<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <!-- Dashboard -->
                    <a class="nav-link" href="index.html" style="font-weight: bold; color: white;">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                        Dashboard
                    </a>

                    <!-- Group of Companies -->
                    <a class="nav-link toggle-section d-flex justify-content-between align-items-center"
                        href="javascript:void(0);" data-target="#group-companies-section">
                        <span><i class="fas fa-building me-2"></i>Group of Companies</span>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </a>
                    <div id="group-companies-section" class="submenu collapse-section d-none">
                        <a class="nav-link  submenu-item {{ Request::is('companies') ? 'active parent-open' : '' }}"
                            href="{{ url('/companies') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-building"></i></div>
                            Companies
                        </a>
                    </div>

                    <!-- Company Entity -->
                    <a class="nav-link toggle-section d-flex justify-content-between align-items-center"
                        href="javascript:void(0);" data-target="#company-entity-section">
                        <!-- Sidebar Refactored for Modern UX and Accessibility -->
                        <div id="layoutSidenav">
                            <div id="layoutSidenav_nav">
                                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion"
                                    aria-label="Sidebar Navigation">
                                    <div class="sb-sidenav-menu"
                                        style="overflow-y:auto; max-height:calc(100vh - 60px);">
                                        <div class="nav">
                                            <!-- SECTION: Company Management -->
                                            <div class="sidebar-section-title">Company Management</div>
                                            <a class="nav-link {{ Request::is('dashboard') ? 'active parent-open' : '' }}"
                                                href="{{ url('/dashboard') }}">
                                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i>
                                                </div>
                                                Dashboard
                                            </a>
                                            <a class="nav-link {{ Request::is('companies') ? 'active parent-open' : '' }}"
                                                href="{{ url('/companies') }}">
                                                <div class="sb-nav-link-icon"><i class="fas fa-building"></i></div>
                                                Companies
                                            </a>
                                            <a class="nav-link {{ Request::is('company-entity') ? 'active parent-open' : '' }}"
                                                href="{{ url('/company-entity') }}">
                                                <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                                                Company Entity
                                            </a>
                                            <a class="nav-link {{ Request::is('branch') ? 'active parent-open' : '' }}"
                                                href="{{ url('/branch') }}">
                                                <div class="sb-nav-link-icon"><i class="fas fa-code-branch"></i></div>
                                                Branches
                                            </a>

                                            <!-- SECTION: Calendar & Holidays -->
                                            <div class="sidebar-section-title">Calendar & Holidays</div>
                                            <a class="nav-link {{ Request::is('calendar-list') ? 'active parent-open' : '' }}"
                                                href="{{ url('/calendar-list') }}">
                                                <div class="sb-nav-link-icon"><i class="fas fa-calendar-alt"></i></div>
                                                Calendar List
                                            </a>
                                            <a class="nav-link {{ Request::is('mail-list') ? 'active parent-open' : '' }}"
                                                href="{{ url('/mail-list') }}">
                                                <div class="sb-nav-link-icon"><i class="fas fa-envelope"></i></div>
                                                Mail Details
                                            </a>
                                            <a class="nav-link {{ Request::is('master-holidays') ? 'active parent-open' : '' }}"
                                                href="{{ url('/master-holidays') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-sun"></i></div>
                                                Master Holidays
                                            </a>
                                            <a class="nav-link {{ Request::is('company-holidays') ? 'active parent-open' : '' }}"
                                                href="{{ url('/company-holidays') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-tree"></i></div>
                                                Company Holidays
                                            </a>

                                            <!-- SECTION: Employee Management -->
                                            <div class="sidebar-section-title">Employee Management</div>
                                            <a class="nav-link {{ Request::is('employee-assigned-leave') ? 'active parent-open' : '' }}"
                                                href="{{ route('employee-assigned-leave.index') }}">
                                                <div class="sb-nav-link-icon"><i class="fas fa-user-check"></i></div>
                                                Employee Assigned Leave Policies
                                            </a>
                                            <a class="nav-link {{ Request::is('company-wise-employee') ? 'active parent-open' : '' }}"
                                                href="{{ url('/company-wise-employee') }}">
                                                <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
                                                View Employee
                                            </a>
                                            <a class="nav-link {{ Request::is('personal-detail') ? 'active parent-open' : '' }}"
                                                href="{{ url('/personal-detail') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-flag"></i></div>
                                                Add Employee
                                            </a>
                                            <a class="nav-link {{ Request::is('employee-status') ? 'active parent-open' : '' }}"
                                                href="{{ url('/employee-status') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-flag"></i></div>
                                                Employee Status
                                            </a>

                                            <!-- SECTION: Masters -->
                                            <div class="sidebar-section-title">Masters</div>
                                            <a class="nav-link {{ Request::is('zones') ? 'active parent-open' : '' }}"
                                                href="{{ url('/zones') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-map"></i></div>
                                                Zones
                                            </a>
                                            <a class="nav-link {{ Request::is('states') ? 'active parent-open' : '' }}"
                                                href="{{ url('/states') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-flag"></i></div>
                                                States
                                            </a>
                                            <a class="nav-link {{ Request::is('cities') ? 'active parent-open' : '' }}"
                                                href="{{ url('/cities') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-city"></i></div>
                                                Cities
                                            </a>
                                            <a class="nav-link {{ Request::is('company-types') ? 'active parent-open' : '' }}"
                                                href="{{ url('/company-types') }}">
                                                <div class="sb-nav-link-icon"><i class="lab la-blogger-b"></i></div>
                                                Company Types
                                            </a>
                                            <a class="nav-link {{ Request::is('service-types') ? 'active parent-open' : '' }}"
                                                href="{{ url('/service-types') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-cogs"></i></div>
                                                Service Type
                                            </a>
                                            <a class="nav-link {{ Request::is('business-category') ? 'active parent-open' : '' }}"
                                                href="{{ url('/business-category') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-briefcase"></i></div>
                                                Business Category
                                            </a>
                                            <a class="nav-link {{ Request::is('bloodgroup') ? 'active parent-open' : '' }}"
                                                href="{{ url('/bloodgroup') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-tint"></i></div>
                                                Blood Group
                                            </a>
                                            <a class="nav-link {{ Request::is('user') ? 'active parent-open' : '' }}"
                                                href="{{ url('/user') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-user"></i></div>
                                                Users
                                            </a>
                                            <a class="nav-link {{ Request::is('user-role') ? 'active parent-open' : '' }}"
                                                href="{{ url('/user-role') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-user-tag"></i></div>
                                                User Role
                                            </a>
                                            <a class="nav-link {{ Request::is('designations') ? 'active parent-open' : '' }}"
                                                href="{{ url('/designations') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-user"></i></div>
                                                Designations
                                            </a>
                                            <a class="nav-link {{ Request::is('departments') ? 'active parent-open' : '' }}"
                                                href="{{ url('/departments') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-sitemap"></i></div>
                                                Department
                                            </a>
                                            <a class="nav-link {{ Request::is('company_wise_register*') ? 'active parent-open' : '' }}"
                                                href="{{ route('company_wise_register.index') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-book"></i></div>
                                                Company Wise Register
                                            </a>
                                            <a class="nav-link {{ Request::is('company_wise_form*') ? 'active parent-open' : '' }}"
                                                href="{{ route('company_wise_form.index') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-file-alt"></i></div>
                                                Company Wise Form
                                            </a>

                                             <a class="nav-link {{ Request::is('working-days*') ? 'active parent-open' : '' }}"
                                                href="{{ route('working-days.index') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-file-alt"></i></div>
                                                Working Days
                                            </a>



                                                                                <!-- SECTION: Andhra Pradesh Forms -->
                                            <div class="sidebar-section-title">AP Forms</div>

                                            <a class="nav-link toggle-section d-flex justify-content-between align-items-center"
                                                href="javascript:void(0);" data-target="#ap-forms-section"
                                                aria-expanded="false" aria-controls="ap-forms-section">
                                                <span><i class="fas fa-file-pdf me-2"></i>Design Forms</span>
                                                <i class="fas fa-chevron-down toggle-icon"></i>
                                            </a>

                                            <div id="ap-forms-section" class="submenu collapse-section d-none">

                                                <a class="nav-link submenu-item {{ Request::is('form6') ? 'active parent-open' : '' }}" href="{{ url('/form6') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-list-ol"></i></div>
                                                    Form 6
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('form11') ? 'active parent-open' : '' }}" href="{{ url('/form11') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-alt"></i></div>
                                                    Form 11
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('formA') ? 'active parent-open' : '' }}" href="{{ url('/formA') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-building"></i></div>
                                                    Form A
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('formB') ? 'active parent-open' : '' }}" href="{{ url('/formB') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                                                    Form B
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('formC') ? 'active parent-open' : '' }}" href="{{ url('/formC') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-money-bill-wave"></i></div>
                                                    Form C
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('formD') ? 'active parent-open' : '' }}" href="{{ url('/formD') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-coins"></i></div>
                                                    Form D
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('formE') ? 'active parent-open' : '' }}" href="{{ url('/formE') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-clipboard-check"></i></div>
                                                    Form E
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('formI') ? 'active parent-open' : '' }}" href="{{ url('/formI') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-ban"></i></div>
                                                    Form I
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('formII') ? 'active parent-open' : '' }}" href="{{ url('/formII') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-minus-circle"></i></div>
                                                    Form II
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('formIII') ? 'active parent-open' : '' }}" href="{{ url('/formIII') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-hand-holding-usd"></i></div>
                                                    Form III
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('formIV') ? 'active parent-open' : '' }}" href="{{ url('/formIV') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-clock"></i></div>
                                                    Form IV
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('formV') ? 'active parent-open' : '' }}" href="{{ url('/formV') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-list-alt"></i></div>
                                                    Form V
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('formX') ? 'active parent-open' : '' }}" href="{{ url('/formX') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-contract"></i></div>
                                                    Form X
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('formXI') ? 'active parent-open' : '' }}" href="{{ url('/formXI') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-invoice"></i></div>
                                                    Form XI
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('formXII') ? 'active parent-open' : '' }}" href="{{ url('/formXII') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-clipboard-list"></i></div>
                                                    Form XII
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('formXXII') ? 'active parent-open' : '' }}" href="{{ url('/formXXII') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-baby"></i></div>
                                                    Form XXII
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('formXXIII') ? 'active parent-open' : '' }}" href="{{ url('/formXXIII') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-child"></i></div>
                                                    Form XXIII
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('formXXV') ? 'active parent-open' : '' }}" href="{{ url('/formXXV') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-exclamation-triangle"></i></div>
                                                    Form XXV
                                                </a>
                                                    </div>

                                                    <!-- SECTION: Haryana Forms -->
                                                    <div class="sidebar-section-title">Haryana Forms</div>

                                                    <a class="nav-link toggle-section d-flex justify-content-between align-items-center"
                                                        href="javascript:void(0);" data-target="#haryana-forms-section"
                                                        aria-expanded="false" aria-controls="haryana-forms-section">
                                                        <span><i class="fas fa-file-pdf me-2"></i>Design Forms</span>
                                                        <i class="fas fa-chevron-down toggle-icon"></i>
                                                    </a>

                                                    <div id="haryana-forms-section" class="submenu collapse-section d-none">

                                                        <a class="nav-link submenu-item {{ Request::is('haryana/form6') ? 'active parent-open' : '' }}"
                                                            href="{{ url('/haryana/form6') }}">
                                                            <div class="sb-nav-link-icon"><i class="fas fa-list-ol"></i></div>
                                                            Form 6
                                                        </a>

                                                        <a class="nav-link submenu-item {{ Request::is('haryana/form11') ? 'active parent-open' : '' }}"
                                                            href="{{ url('/haryana/form11') }}">
                                                            <div class="sb-nav-link-icon"><i class="fas fa-file-alt"></i></div>
                                                            Form 11
                                                        </a>

                                                        <a class="nav-link submenu-item {{ Request::is('haryana/formA_reg_wage') ? 'active parent-open' : '' }}"
                                                            href="{{ url('/haryana/formA_reg_wage') }}">
                                                            <div class="sb-nav-link-icon"><i class="fas fa-building"></i></div>
                                                            Form A (Reg Wage)
                                                        </a>

                                                        <a class="nav-link submenu-item {{ Request::is('haryana/formB_fines') ? 'active parent-open' : '' }}"
                                                            href="{{ url('/haryana/formB_fines') }}">
                                                            <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                                                            Form B (Fines)
                                                        </a>

                                                        <a class="nav-link submenu-item {{ Request::is('haryana/formI') ? 'active parent-open' : '' }}"
                                                            href="{{ url('/haryana/formI') }}">
                                                            <div class="sb-nav-link-icon"><i class="fas fa-ban"></i></div>
                                                            Form I
                                                        </a>

                                                        <a class="nav-link submenu-item {{ Request::is('haryana/formII') ? 'active parent-open' : '' }}"
                                                            href="{{ url('/haryana/formII') }}">
                                                            <div class="sb-nav-link-icon"><i class="fas fa-minus-circle"></i></div>
                                                            Form II
                                                        </a>

                                                        <a class="nav-link submenu-item {{ Request::is('haryana/formIV') ? 'active parent-open' : '' }}"
                                                            href="{{ url('/haryana/formIV') }}">
                                                            <div class="sb-nav-link-icon"><i class="fas fa-clock"></i></div>
                                                            Form IV
                                                        </a>

                                                        <a class="nav-link submenu-item {{ Request::is('haryana/formC_reg_emp') ? 'active parent-open' : '' }}"
                                                            href="{{ url('/haryana/formC_reg_emp') }}">
                                                            <div class="sb-nav-link-icon"><i class="fas fa-money-bill-wave"></i></div>
                                                            Form C (Reg Employee)
                                                        </a>

                                                        <a class="nav-link submenu-item {{ Request::is('haryana/formE') ? 'active parent-open' : '' }}"
                                                            href="{{ url('/haryana/formE') }}">
                                                            <div class="sb-nav-link-icon"><i class="fas fa-clipboard-check"></i></div>
                                                            Form E
                                                        </a>

                                                        <a class="nav-link submenu-item {{ Request::is('haryana/formX') ? 'active parent-open' : '' }}"
                                                            href="{{ url('/haryana/formX') }}">
                                                            <div class="sb-nav-link-icon"><i class="fas fa-file-contract"></i></div>
                                                            Form X
                                                        </a>

                                                        <a class="nav-link submenu-item {{ Request::is('haryana/form_c_bonus') ? 'active parent-open' : '' }}"
                                                            href="{{ url('/haryana/form_c_bonus') }}">
                                                            <div class="sb-nav-link-icon"><i class="fas fa-hand-holding-usd"></i></div>
                                                            Form C Bonus
                                                        </a>

                                                        <a class="nav-link submenu-item {{ Request::is('haryana/formA_maternity') ? 'active parent-open' : '' }}"
                                                            href="{{ url('/haryana/formA_maternity') }}">
                                                            <div class="sb-nav-link-icon"><i class="fas fa-baby"></i></div>
                                                            Form A Maternity
                                                        </a>

                                                        <a class="nav-link submenu-item {{ Request::is('haryana/formB_reg_wage') ? 'active parent-open' : '' }}"
                                                            href="{{ url('/haryana/formB_reg_wage') }}">
                                                            <div class="sb-nav-link-icon"><i class="fas fa-file-invoice"></i></div>
                                                            Form B (Reg Wage)
                                                        </a>

                                                        <a class="nav-link submenu-item {{ Request::is('haryana/formB_reg_fh') ? 'active parent-open' : '' }}"
                                                            href="{{ url('/haryana/formB_reg_fh') }}">
                                                            <div class="sb-nav-link-icon"><i class="fas fa-clipboard-list"></i></div>
                                                            Form B (Reg Festival Holiday)
                                                        </a>

                                                    </div>



                                            <div class="sidebar-section-title">Delhi Forms</div>

                                            <a class="nav-link toggle-section d-flex justify-content-between align-items-center"
                                                href="javascript:void(0);" data-target="#delhi-forms-section"
                                                aria-expanded="false" aria-controls="delhi-forms-section">
                                                <span><i class="fas fa-file-pdf me-2"></i>Delhi Design Forms</span>
                                                <i class="fas fa-chevron-down toggle-icon"></i>
                                            </a>

                                            <div id="delhi-forms-section" class="submenu collapse-section d-none">

                                                <a class="nav-link submenu-item {{ Request::is('delhi_form6') ? 'active parent-open' : '' }}" href="{{ url('/delhi_form6') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-list-ol"></i></div>
                                                    Delhi Form 6
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('delhi_form11') ? 'active parent-open' : '' }}" href="{{ url('/delhi_form11') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-alt"></i></div>
                                                    Delhi Form 11
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('delhi_formB') ? 'active parent-open' : '' }}" href="{{ url('/delhi_formB') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                                                    Delhi Form B
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('delhi_formB_FH') ? 'active parent-open' : '' }}" href="{{ url('/delhi_formB_FH') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-female"></i></div>
                                                    Delhi Form B – FH
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('delhi_formB_MB') ? 'active parent-open' : '' }}" href="{{ url('/delhi_formB_MB') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-baby"></i></div>
                                                    Delhi Form B – MB
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('delhi_form_C_Bonus') ? 'active parent-open' : '' }}" href="{{ url('/delhi_form_C_Bonus') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-gift"></i></div>
                                                    Delhi Form C – Bonus
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('delhi_form_D') ? 'active parent-open' : '' }}" href="{{ url('/delhi_form_D') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-coins"></i></div>
                                                    Delhi Form D
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('delhi_formE_Fines') ? 'active parent-open' : '' }}" href="{{ url('/delhi_formE_Fines') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-clipboard-check"></i></div>
                                                    Delhi Form E – Fines
                                                </a>

                                                <!-- <a class="nav-link submenu-item {{ Request::is('delhi_formG') ? 'active parent-open' : '' }}" href="{{ url('/delhi_formG') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-hand-holding-usd"></i></div>
                                                    Delhi Form G
                                                </a> -->

                                                <!-- <a class="nav-link submenu-item {{ Request::is('delhi_formH') ? 'active parent-open' : '' }}" href="{{ url('/delhi_formH') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-clock"></i></div>
                                                    Delhi Form H
                                                </a> -->

                                                <a class="nav-link submenu-item {{ Request::is('delhi_formI') ? 'active parent-open' : '' }}" href="{{ url('/delhi_formI') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-ban"></i></div>
                                                    Delhi Form I
                                                </a>

                                                <!-- <a class="nav-link submenu-item {{ Request::is('delhi_formI_rg_pay') ? 'active parent-open' : '' }}" href="{{ url('/delhi_formI_rg_pay') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-money-bill-wave"></i></div>
                                                    Delhi Form I – Pay Register
                                                </a> -->

                                                <a class="nav-link submenu-item {{ Request::is('delhi_formII') ? 'active parent-open' : '' }}" href="{{ url('/delhi_formII') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-minus-circle"></i></div>
                                                    Delhi Form II
                                                </a>

                                                <!-- <a class="nav-link submenu-item {{ Request::is('delhi_formII_rg_de_pay') ? 'active parent-open' : '' }}" href="{{ url('/delhi_formII_rg_de_pay') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-receipt"></i></div>
                                                    Delhi Form II – Deduction Pay Register
                                                </a> -->

                                                <!-- <a class="nav-link submenu-item {{ Request::is('delhi_formIII') ? 'active parent-open' : '' }}" href="{{ url('/delhi_formIII') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-hand-holding-usd"></i></div>
                                                    Delhi Form III
                                                </a> -->

                                                <a class="nav-link submenu-item {{ Request::is('delhi_formIV') ? 'active parent-open' : '' }}" href="{{ url('/delhi_formIV') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-clipboard-list"></i></div>
                                                    Delhi Form IV
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('delhi_formV_mustrer_roll') ? 'active parent-open' : '' }}" href="{{ url('/delhi_formV_mustrer_roll') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-list-alt"></i></div>
                                                    Delhi Form V – Muster Roll
                                                </a>

                                                <!-- <a class="nav-link submenu-item {{ Request::is('delhi_form_leave_reg') ? 'active parent-open' : '' }}" href="{{ url('/delhi_form_leave_reg') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-plane"></i></div>
                                                    Leave Register
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('delhi_form_payreg') ? 'active parent-open' : '' }}" href="{{ url('/delhi_form_payreg') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-rupee-sign"></i></div>
                                                    Pay Register
                                                </a> -->

                                                <a class="nav-link submenu-item {{ Request::is('delhi_formX') ? 'active parent-open' : '' }}" href="{{ url('/delhi_formX') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-contract"></i></div>
                                                    Delhi Form X
                                                </a>

                                            </div>


                                            <!-- SECTION: Registers -->
                                            <div class="sidebar-section-title">Registers</div>
                                            <a class="nav-link toggle-section d-flex justify-content-between align-items-center"
                                                href="javascript:void(0);" data-target="#register-section-fixed"
                                                aria-expanded="false" aria-controls="register-section-fixed">
                                                <span><i class="fas fa-file-pdf me-2"></i>Register</span>
                                                <i class="fas fa-chevron-down toggle-icon"></i>
                                            </a>
                                            <div id="register-section-fixed" class="submenu collapse-section d-none">
                                                <a class="nav-link submenu-item {{ Request::is('attendance-month') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/attendance-month') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-calendar-check"></i>
                                                    </div>
                                                    Attendance Register
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('monthly-pay-register') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/monthly-pay-register') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-money-bill-wave"></i>
                                                    </div>
                                                    Pay Register
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('unpaid-accumulations') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/unpaid-accumulations') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-money-bill-wave"></i>
                                                    </div>
                                                    Unpaid Accumulations
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('child-labour') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/child-labour') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-child"></i></div>
                                                    Child Labour List
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('suspension') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/suspension') }}">
                                                    <div class="sb-nav-link-icon"><i
                                                            class="fas fa-exclamation-circle"></i></div>
                                                    Suspension List
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('advance-amount') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/advance-amount') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-credit-card"></i>
                                                    </div>
                                                    Advance Amount
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('maternity-form') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/maternity-form') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-baby"></i></div>
                                                    Maternity Benefit
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('compliance-lwf') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/compliance-lwf') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-cogs"></i></div>
                                                    Ease of Compliance Skills
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('new-skills-list') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/new-skills-list') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-dollar-sign"></i>
                                                    </div>
                                                    Compliance Skills Wages
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('contract-labour') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/contract-labour') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-handshake"></i></div>
                                                    Contract Labours
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('accident-report') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/accident-report') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-car-crash"></i></div>
                                                    Accident Report
                                                </a>

                                                  <a class="nav-link submenu-item {{ Request::is('deduction-reg-list') ? 'active parent-open' : '' }}" href="{{ url('/deduction-reg-list') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                                   Deduction & Bonus List
                                                </a>
                                            </div>

                                            <!-- SECTION: PDF Tools -->
                                            <div class="sidebar-section-title">PDF Tools</div>
                                            <a class="nav-link toggle-section d-flex justify-content-between align-items-center"
                                                href="javascript:void(0);" data-target="#pdf-generation-section-fixed"
                                                aria-expanded="false" aria-controls="pdf-generation-section-fixed">
                                                <span><i class="fas fa-file-pdf me-2"></i>PDF Generation</span>
                                                <i class="fas fa-chevron-down toggle-icon"></i>
                                            </a>
                                            <div id="pdf-generation-section-fixed"
                                                class="submenu collapse-section d-none">
                                                <!-- <a class="nav-link submenu-item {{ Request::is('State-wise-form-generation') ? 'active parent-open' : '' }}" href="{{ url('/State-wise-form-generation') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                                    State Wise All PDF Generation
                                                </a> -->
                                                <a class="nav-link submenu-item {{ Request::is('All-pdf-generation-forms-list') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/All-pdf-generation-forms-list') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                                    Attendance PDF List
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('payroll-pdf-list') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/payroll-pdf-list') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                                    Payroll PDF List
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('child-labour-pdf-list') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/child-labour-pdf-list') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                                    Child Labour PDF List
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('maternity-list') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/maternity-list') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                                    Maternity List
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('form-b-lwf-list') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/form-b-lwf-list') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                                    Form B LWF Quarterly List
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('leave-register-list') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/leave-register-list') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                                    Leave List
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('advance-register-list') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/advance-register-list') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                                    Advance Amount List
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('suspension-register-list') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/suspension-register-list') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                                    Suspension List
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('ease-compliance-form') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/ease-compliance-form') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                                    Ease of Compliance Pdf
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('lwf-monthly-list') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/lwf-monthly-list') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-dollar-sign"></i>
                                                    </div>
                                                    LWF Monthly List
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('formU-list') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/formU-list') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-dollar-sign"></i>
                                                    </div>
                                                    Form U List
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('workmen-form-pdf') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/workmen-form-pdf') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-dollar-sign"></i>
                                                    </div>
                                                    Workmen Form1 List
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('ot-register-list') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/ot-register-list') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-dollar-sign"></i>
                                                    </div>
                                                    OT Register List
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('nf-register-list') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/nf-register-list') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-dollar-sign"></i>
                                                    </div>
                                                    NF Register List
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('accident-form') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/accident-form') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-car-crash"></i></div>
                                                    Accident Register
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('leave-and-holiday-list') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/leave-and-holiday-list') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                                    Leave & Holiday Register List
                                                </a>
                                                <a class="nav-link submenu-item {{ Request::is('emp-pay-reg-list') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/emp-pay-reg-list') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                                    Employee Payment Register List
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('formD-register-list') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/formD-register-list') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                                    Form D
                                                </a>

                                                 <a class="nav-link submenu-item {{ Request::is('deduction-bonus-pdfreg-list') ? 'active parent-open' : '' }}" href="{{ url('/deduction-bonus-pdfreg-list') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                                   Deduction & Bonus Generation List
                                                </a>

                                                <a class="nav-link submenu-item {{ Request::is('festival-casual-sick-leave-list') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/festival-casual-sick-leave-list') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                                    Form B – FC/S 
                                                </a>

                                                  <a class="nav-link submenu-item {{ Request::is('employee_register_listing') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/employee_register_listing') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                                        Form-6 Emp Register (Qtr-Wise)
                                                </a>
                                                 <a class="nav-link submenu-item {{ Request::is('formC_register_employee_list') ? 'active parent-open' : '' }}"
                                                    href="{{ url('/formC_register_employee_list') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                                         FORM C - Emp Register 
                                                </a>

  
                                                                                                
                                                <a class="nav-link submenu-item {{ Request::is('fines-damages-pdf-list') ? 'active parent-open' : '' }}" href="{{ url('/fines-damages-pdf-list') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                                     Fines & Damages
                                                </a>
                                               

                                                <a class="nav-link submenu-item {{ Request::is('nil-generation-pdflist') ? 'active parent-open' : '' }}" href="{{ url('/nil-generation-pdflist') }}">
                                                    <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                                    Nil Generation
                                                </a>
                                            </div>

                                            <!-- SECTION: Leave Policy -->
                                            <div class="sidebar-section-title">Leave Policy</div>
                                            <a class="nav-link {{ Request::is('leavetypes') ? 'active parent-open' : '' }}"
                                                href="{{ route('leavetypes.index') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-plus-circle"></i></div>
                                                Type of Leaves
                                            </a>
                                            <a class="nav-link {{ Request::is('leave-policy/index') ? 'active parent-open' : '' }}"
                                                href="{{ route('leave-policies.index') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-eye"></i></div>
                                                All Branch Leave Policies
                                            </a>
                                           


                                            <li class="nav-item">
                                                <a class="nav-link" href="{{ route('policy-groups.index') }}">
                                                    <i class="fas fa-layer-group"></i>
                                                    Policy Groups
                                                </a>
                                            </li>
                                            <a class="nav-link {{ Request::is('leave/assign') ? 'active parent-open' : '' }}"
                                                href="{{ route('assign-branch-leave.create') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-users-cog"></i></div>
                                                Assign Policy to Employees
                                            </a>
                                            <!-- END: Leave Policy -->

                                            <!-- SECTION: Content Management -->
                                            <div class="sidebar-section-title">Content Management</div>
                                            <a class="nav-link {{ Request::is('content-register') ? 'active parent-open' : '' }}"
                                                href="{{ url('/content-register') }}">
                                                <div class="sb-nav-link-icon"><i class="fas fa-file-alt"></i></div>
                                                Content Register
                                            </a>
                                            <a class="nav-link {{ Request::is('company-wise-content') ? 'active parent-open' : '' }}"
                                                href="{{ url('/company-wise-content') }}">
                                                <div class="sb-nav-link-icon"><i class="fas fa-file-contract"></i></div>
                                                Company-wise Content Register
                                            </a>

                                            <!-- SECTION: State Wise Forms -->
                                            <div class="sidebar-section-title">State Wise Forms</div>
                                            <a class="nav-link {{ Request::is('statewise-form') ? 'active parent-open' : '' }}"
                                                href="{{ url('/statewise-form') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-file-alt"></i></div>
                                                State Wise Forms
                                            </a>
                                            <a class="nav-link {{ Request::is('statewise-register-option') ? 'active parent-open' : '' }}"
                                                href="{{ url('/statewise-register-option') }}">
                                                <div class="sb-nav-link-icon"><i class="las la-clipboard-list"></i>
                                                </div>
                                                State Wise Register Options
                                            </a>
                                        </div>
                                    </div>
                                    <div class="sb-sidenav-footer">
                                        <div class="small">&nbsp;</div>
                                    </div>
                                </nav>
                            </div>
                        </div>

                        <!-- CSS & JS Links -->

                        <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

                        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
                        <script
                            src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
                        <!-- Company Entity -->
                        <a class="nav-link toggle-section d-flex justify-content-between align-items-center"
                            href="javascript:void(0);" data-target="#company-entity-section">
                            <span><i class="fas fa-users me-2"></i>Company Entity</span>
                            <i class="fas fa-chevron-down toggle-icon"></i>
                        </a>
                        <div id="company-entity-section" class="submenu collapse-section d-none">
                            <a class="nav-link submenu-item {{ Request::is('company-entity') ? 'active parent-open' : '' }}"
                                href="{{ url('/company-entity') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                                Entity List
                            </a>
                        </div>
                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> State Wise All PDF
                        Generation
                    </a>
                    <a class="nav-link submenu-item {{ Request::is('All-pdf-generation-forms-list') ? 'active parent-open' : '' }}"
                        href="{{ url('/All-pdf-generation-forms-list') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Attendance PDF List
                    </a>

                    <a class="nav-link submenu-item {{ Request::is('payroll-pdf-list') ? 'active parent-open' : '' }}"
                        href="{{ url('/payroll-pdf-list') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Payroll PDF List
                    </a>

                    <a class="nav-link submenu-item {{ Request::is('child-labour-pdf-list') ? 'active parent-open' : '' }}"
                        href="{{ url('/child-labour-pdf-list') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Child Labour PDF List
                    </a>
                    <a class="nav-link submenu-item {{ Request::is('maternity-list') ? 'active parent-open' : '' }}"
                        href="{{ url('/maternity-list') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Maternity List
                    </a>
                    <a class="nav-link submenu-item {{ Request::is('form-b-lwf-list') ? 'active parent-open' : '' }}"
                        href="{{ url('/form-b-lwf-list') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Form B LWF Quarterly List
                    </a>
                    <a class="nav-link submenu-item {{ Request::is('leave-register-list') ? 'active parent-open' : '' }}"
                        href="{{ url('/leave-register-list') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Leave List
                    </a>
                    <a class="nav-link submenu-item {{ Request::is('advance-register-list') ? 'active parent-open' : '' }}"
                        href="{{ url('/advance-register-list') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Advance Amount List
                    </a>
                    <a class="nav-link submenu-item {{ Request::is('suspension-register-list') ? 'active parent-open' : '' }}"
                        href="{{ url('/suspension-register-list') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Suspension List
                    </a>
                    <a class="nav-link submenu-item {{ Request::is('ease-compliance-form') ? 'active parent-open' : '' }}"
                        href="{{ url('/ease-compliance-form') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Ease of Compliance Pdf
                    </a>
                    <a class="nav-link submenu-item {{ Request::is('lwf-monthly-list') ? 'active parent-open' : '' }}"
                        href="{{ url('/lwf-monthly-list') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-dollar-sign"></i></div> LWF Monthly List
                    </a>
                    <a class="nav-link submenu-item {{ Request::is('formU-list') ? 'active parent-open' : '' }}"
                        href="{{ url('/formU-list') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-dollar-sign"></i></div> Form U List
                    </a>
                    <a class="nav-link submenu-item {{ Request::is('workmen-form-pdf') ? 'active parent-open' : '' }}"
                        href="{{ url('/workmen-form-pdf') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-dollar-sign"></i></div> Workmen Form1 List
                    </a>
                    <a class="nav-link submenu-item {{ Request::is('ot-register-list') ? 'active parent-open' : '' }}"
                        href="{{ url('/ot-register-list') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-dollar-sign"></i></div> OT Register List
                    </a>
                    <a class="nav-link submenu-item {{ Request::is('nf-register-list') ? 'active parent-open' : '' }}"
                        href="{{ url('/nf-register-list') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-dollar-sign"></i></div> NF Register List
                    </a>
                    <a class="nav-link submenu-item {{ Request::is('accident-form') ? 'active parent-open' : '' }}"
                        href="{{ url('/accident-form') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-car-crash"></i></div> Accident Register
                    </a>
                    <a class="nav-link submenu-item {{ Request::is('leave-and-holiday-list') ? 'active parent-open' : '' }}"
                        href="{{ url('/leave-and-holiday-list') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Leave & Holiday Register
                        List
                    </a>
                    <a class="nav-link submenu-item {{ Request::is('emp-pay-reg-list') ? 'active parent-open' : '' }}"
                        href="{{ url('/emp-pay-reg-list') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Employee Payment Register
                        List
                    </a>

                    <a class="nav-link submenu-item {{ Request::is('formD-register-list') ? 'active parent-open' : '' }}"
                        href="{{ url('/formD-register-list') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>Form D
                    </a>
                </div>

            </div>
    </div>
    <div class="sb-sidenav-footer">
        <div class="small">&nbsp;</div>
    </div>
    </nav>
</div>
</div>

<!-- CSS & JS Links -->

<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

<!-- Accordion Script with Icon Toggle & Auto-Expand Active -->
<script>
    $(document).ready(function () {
        // Scroll sidebar to show selected (active) menu item
        var $sidebarMenu = $('.sb-sidenav-menu');
        var $activeItem = $sidebarMenu.find('.active').first();
        if ($activeItem.length) {
            var sidebarHeight = $sidebarMenu.height();
            var itemOffset = $activeItem.offset().top - $sidebarMenu.offset().top;
            var itemHeight = $activeItem.outerHeight();
            // Scroll so the active item is centered (or at least visible)
            $sidebarMenu.animate({
                scrollTop: itemOffset - sidebarHeight / 2 + itemHeight / 2
            }, 300);
        }
        $('.collapse-section').addClass('d-none');

        $('.toggle-section').on('click', function (e) {
            e.preventDefault();
            var target = $(this).data('target');
            var $submenu = $(target);
            var $icon = $(this).find('.toggle-icon');

            // If already open, close it
            if (!$submenu.hasClass('d-none')) {
                $submenu.addClass('d-none');
                $icon.removeClass('fa-chevron-up').addClass('fa-chevron-down');
                return;
            }

            // Close all others
            $('.collapse-section').addClass('d-none');
            $('.toggle-icon').removeClass('fa-chevron-up').addClass('fa-chevron-down');

            // Open this one
            $submenu.removeClass('d-none');
            $icon.removeClass('fa-chevron-down').addClass('fa-chevron-up');
        });

        // Auto-expand parent if child is active
        $('.collapse-section').each(function () {
            if ($(this).find('.active').length > 0) {
                $(this).removeClass('d-none');
                $(this).prev('.toggle-section').find('.toggle-icon').removeClass('fa-chevron-down').addClass('fa-chevron-up');
            }
        });
    });

</script>


<style>
    .parent-open {
        background-color: #343a40 !important;
        color: #ffffff !important;
        font-weight: bold;
    }

    .submenu-item {
        padding-left: 30px;
        /* Adjust this value as needed */
    }

    .sidebar-section-title {
        font-size: 1rem;
        font-weight: bold;
        color: #fff !important;
        padding-left: 18px;
        margin: 1.2rem 0 0.5rem 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
</style>

<script>
    (function () {
        const link = document.getElementById('view-branch-policies-link');
        if (!link) return;
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const base = this.dataset.baseUrl || '{{ url('leave/branch') }}';
            // Try common IDs from state/branch selectors
            const candidates = ['branch_id', 'company_branch_id', 'branchEntity', 'branchSelect'];
            let branchId = null;
            for (const id of candidates) {
                const el = document.getElementById(id);
                if (el && el.value) { branchId = el.value; break; }
            }
            if (!branchId) {
                const input = prompt('Enter Branch ID to view policies:');
                if (input && !isNaN(parseInt(input))) branchId = parseInt(input);
            }
            if (branchId) {
                window.location.href = `${base}/${branchId}/view`;
            } else {
                alert('No branch selected. Please select a branch first.');
            }
        });
    })();
</script>
