<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <!-- Company Section -->
        <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <!-- Company Section Heading -->
                    <div class="sb-sidenav-menu-heading">Company</div>
                    <a class="nav-link {{ Request::is('companies') ? 'active' : '' }}" href="{{ url('/companies') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-building"></i></div>
                        Group of Companies
                    </a>
                    <div class="sb-sidenav-menu-heading">Company Entity</div>
                            <a class="nav-link {{ Request::is('company-entity') ? 'active' : '' }}" href="{{ url('/company-entity') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div> <!-- Changed icon -->
                                Entity List
                            </a>

                            <div class="sb-sidenav-menu-heading">Company Branch</div>
                            <a class="nav-link {{ Request::is('branch') ? 'active' : '' }}" href="{{ url('/branch') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-building"></i></div> <!-- Changed icon -->
                                Branch List
                            </a>


                <!-- Register Section Heading -->
                <div class="sb-sidenav-menu-heading">Register</div>
                <a class="nav-link {{ Request::is('attendance') ? 'active' : '' }}" href="{{ url('/attendance') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-calendar-check"></i></div>
                    Attendance Register
                </a>
                <a class="nav-link {{ Request::is('pay-register') ? 'active' : '' }}" href="{{ url('/pay-register') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-money-bill-wave"></i></div>
                    Pay Register
                </a>
                <a class="nav-link {{ Request::is('child-labour') ? 'active' : '' }}" href="{{ url('/child-labour') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-child"></i></div>
                    Child Labour List
                </a>
                <a class="nav-link {{ Request::is('suspension') ? 'active' : '' }}" href="{{ url('/suspension') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-exclamation-circle"></i></div>
                    Suspension List
                </a>
                <a class="nav-link {{ Request::is('advance-amount') ? 'active' : '' }}" href="{{ url('/advance-amount') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-credit-card"></i></div>
                    Advance Amount
                </a>
                <a class="nav-link {{ Request::is('maternity-form') ? 'active' : '' }}" href="{{ url('/maternity-form') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-baby"></i></div>
                    Maternity Benefit
                </a>
                <a class="nav-link {{ Request::is('compliance-skills') ? 'active' : '' }}" href="{{ url('/compliance-skills') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-cogs"></i></div>
                    Ease of Compliance Skills
                </a>
                <a class="nav-link {{ Request::is('compliance-skills-wages') ? 'active' : '' }}" href="{{ url('/compliance-skills-wages') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-dollar-sign"></i></div>
                    Compliance Skills Wages
                </a>

            <!-- PDF Generation Section -->
            <div class="sb-sidenav-menu-heading">PDF Generation Forms</div>
            <a class="nav-link {{ Request::is('All-pdf-generation-forms') ? 'active' : '' }}" href="{{ url('/All-pdf-generation-forms') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                Attendance & Payroll List
            </a>
            <a class="nav-link {{ Request::is('child-labour-pdf-list') ? 'active' : '' }}" href="{{ url('/child-labour-pdf-list') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                Child Labour PDF List
            </a>
            <a class="nav-link {{ Request::is('maternity-list') ? 'active' : '' }}" href="{{ url('/maternity-list') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                Maternity List
            </a>
            <a class="nav-link {{ Request::is('form-b-lwf-list') ? 'active' : '' }}" href="{{ url('/form-b-lwf-list') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                Form B LWF Quarterly List
            </a>
            <a class="nav-link {{ Request::is('leave-register-list') ? 'active' : '' }}" href="{{ url('/leave-register-list') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                Leave List
            </a>
            <a class="nav-link {{ Request::is('advance-register-list') ? 'active' : '' }}" href="{{ url('/advance-register-list') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                Advance Amount List
            </a>
            <a class="nav-link {{ Request::is('suspension-register-list') ? 'active' : '' }}" href="{{ url('/suspension-register-list') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                Suspension List
            </a>
            <a class="nav-link {{ Request::is('ease-compliance-form') ? 'active' : '' }}" href="{{ url('/ease-compliance-form') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                Ease of Compliance Pdf
            </a>
        </nav>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    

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
