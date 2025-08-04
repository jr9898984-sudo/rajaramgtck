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
                    <a class="nav-link toggle-section d-flex justify-content-between align-items-center" href="javascript:void(0);" data-target="#group-companies-section">
                        <span><i class="fas fa-building me-2"></i>Group of Companies</span>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </a>
                    <div id="group-companies-section" class="submenu collapse-section d-none">
                        <a class="nav-link  submenu-item {{ Request::is('companies') ? 'active parent-open' : '' }}" href="{{ url('/companies') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-building"></i></div>
                             Companies
                        </a>
                    </div>

                    <!-- Company Entity -->
                    <a class="nav-link toggle-section d-flex justify-content-between align-items-center" href="javascript:void(0);" data-target="#company-entity-section">
                        <span><i class="fas fa-users me-2"></i>Company Entity</span>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </a>
                    <div id="company-entity-section" class="submenu collapse-section d-none">
                        <a class="nav-link  submenu-item {{ Request::is('company-entity') ? 'active parent-open' : '' }}" href="{{ url('/company-entity') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                            Entity List
                        </a>
                       
                    </div>

                    <a class="nav-link toggle-section d-flex justify-content-between align-items-center {{ Request::is('branch') ? 'active parent-open' : '' }}" 
                            href="javascript:void(0);" 
                            data-target="#company-branch-section">
                                <span><i class="fas fa-users me-2"></i> Company Branch </span>
                                <i class="fas fa-chevron-down toggle-icon {{ Request::is('branch') ? 'rotate' : '' }}"></i>
                            </a>

                           <div id="company-branch-section" class="submenu collapse-section {{ Request::is('branch') ? '' : 'd-none' }}">
                                <a class="nav-link submenu-item {{ Request::is('branch') ? 'active' : '' }}" href="{{ url('/branch') }}">
                                    <div class="sb-nav-link-icon"><i class="fas fa-building"></i></div>
                                    Branch List
                                </a>
                            </div>




                    <!-- Calendar -->
                    <a class="nav-link toggle-section d-flex justify-content-between align-items-center" href="javascript:void(0);" data-target="#calendar-section">
                        <span><i class="fas fa-calendar-alt me-2"></i>Calendar</span>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </a>
                    <div id="calendar-section" class="submenu collapse-section d-none">
                        <a class="nav-link submenu-item {{ Request::is('calendar-list') ? 'active parent-open' : '' }}" href="{{ url('/calendar-list') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-calendar-alt"></i></div>
                            Calendar List
                        </a>
                        <a class="nav-link  submenu-item {{ Request::is('mail-list') ? 'active parent-open' : '' }}" href="{{ url('/mail-list') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-envelope"></i></div>
                            Mail Details
                        </a>
                    </div>

                    <!-- Employee -->
                    <a class="nav-link toggle-section d-flex justify-content-between align-items-center" href="javascript:void(0);" data-target="#employee-section">
                        <span><i class="fas fa-user me-2"></i>Employee</span>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </a>
                    <div id="employee-section" class="submenu collapse-section d-none">
                        <a class="nav-link submenu-item {{ Request::is('company-wise-employee') ? 'active parent-open' : '' }}" href="{{ url('/company-wise-employee') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-building"></i></div>
                            View Employee
                        </a>
                        <a class="nav-link submenu-item {{ Request::is('personal-detail') ? 'active parent-open' : '' }}" href="{{ url('/personal-detail') }}">
                            <div class="sb-nav-link-icon"><i class="las la-flag"></i></div>
                            Add Employee
                        </a>
                        <a class="nav-link  submenu-item {{ Request::is('employee-status') ? 'active parent-open' : '' }}" href="{{ url('/employee-status') }}">
                            <div class="sb-nav-link-icon"><i class="las la-flag"></i></div>
                            Employee Status
                        </a>
                    </div>

                    <!-- Masters -->
                    <a class="nav-link toggle-section d-flex justify-content-between align-items-center" href="javascript:void(0);" data-target="#masters-section">
                        <span><i class="fas fa-cogs me-2"></i>Masters</span>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </a>
                    <div id="masters-section" class="submenu collapse-section d-none">
                        <a class="nav-link submenu-item{{ Request::is('zones') ? 'active parent-open' : '' }}" href="{{ url('/zones') }}">
                            <div class="sb-nav-link-icon"><i class="las la-map"></i></div>
                            Zones
                        </a>
                        <a class="nav-link submenu-item{{ Request::is('states') ? 'active parent-open' : '' }}" href="{{ url('/states') }}">
                            <div class="sb-nav-link-icon"><i class="las la-flag"></i></div>
                            States
                        </a>
                        <a class="nav-link submenu-item {{ Request::is('cities') ? 'active parent-open' : '' }}" href="{{ url('/cities') }}">
                            <div class="sb-nav-link-icon"><i class="las la-city"></i></div>
                            Cities
                        </a>
                         <a class="nav-link submenu-item{{ Request::is('company-types') ? 'active' : '' }}" href="{{ url('/company-types') }}">
                        <div class="sb-nav-link-icon"><i class="lab la-blogger-b"></i></div>
                        Company Types
                    </a>
                    <a class="nav-link submenu-item{{ Request::is('service-types') ? 'active' : '' }}" href="{{ url('/service-types') }}">
                        <div class="sb-nav-link-icon"><i class="las la-cogs"></i></div>
                        Service Type
                    </a>
                    <a class="nav-link submenu-item{{ Request::is('business-category') ? 'active' : '' }}" href="{{ url('/business-category') }}">
                        <div class="sb-nav-link-icon"><i class="las la-briefcase"></i></div>
                        Business Category
                    </a>
                    <a class="nav-link submenu-item{{ Request::is('bloodgroup') ? 'active' : '' }}" href="{{ url('/bloodgroup') }}">
                        <div class="sb-nav-link-icon"><i class="las la-tint"></i></div>
                        Blood Group
                    </a>
                    <a class="nav-link submenu-item{{ Request::is('user') ? 'active' : '' }}" href="{{ url('/user') }}">
                        <div class="sb-nav-link-icon"><i class="las la-user"></i></div>
                        Users
                    </a>
                    <a class="nav-link submenu-item{{ Request::is('user-role') ? 'active' : '' }}" href="{{ url('/user-role') }}">
                        <div class="sb-nav-link-icon"><i class="las la-user-tag"></i></div>
                        User Role
                    </a>
                    <a class="nav-link submenu-item{{ Request::is('designations') ? 'active' : '' }}" href="{{ url('/designations') }}">
                        <div class="sb-nav-link-icon"><i class="las la-user"></i></div>
                        Designations
                    </a>
                    <a class="nav-link submenu-item{{ Request::is('departments') ? 'active' : '' }}" href="{{ url('/departments') }}">
                        <div class="sb-nav-link-icon"><i class="las la-sitemap"></i></div>
                        Department
                    </a>
                    </div>





                    
                    <!-- @php
                            $pdfRoutes = [
                                'State-wise-form-generation', 'monthly-pay-register', 'unpaid-accumulations',
                                'child-labour', 'suspension', 'advance-amount', 'maternity-form',
                                'compliance-lwf', 'new-skills-list', 'contract-labour',
                                'accident-report', 'company-wise-bulk'
                            ];
                            $isPdfActive = in_array(Request::segment(1), $pdfRoutes);
                        @endphp

                        <a class="nav-link toggle-section d-flex justify-content-between align-items-center {{ $isPdfActive ? 'active' : '' }}" href="javascript:void(0);" data-target="#pdf-section">
                            <span><i class="fas fa-file-pdf me-2"></i>Register</span>
                            <i class="fas fa-chevron-down toggle-icon {{ $isPdfActive ? 'rotate' : '' }}"></i>
                        </a>

                        <div id="pdf-section" class="submenu collapse-section {{ $isPdfActive ? 'show' : 'd-none' }}">
                            <a class="nav-link submenu-item {{ Request::is('attendance-month') ? 'active' : '' }}" href="{{ url('/attendance-month') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-calendar-check"></i></div>
                                Attendance Register
                            </a>
                            <a class="nav-link submenu-item {{ Request::is('monthly-pay-register') ? 'active' : '' }}" href="{{ url('/monthly-pay-register') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-money-bill-wave"></i></div>
                                Pay Register
                            </a>
                            <a class="nav-link submenu-item {{ Request::is('unpaid-accumulations') ? 'active' : '' }}" href="{{ url('/unpaid-accumulations') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-money-bill-wave"></i></div>
                                Unpaid Accumulations
                            </a>
                            <a class="nav-link submenu-item {{ Request::is('child-labour') ? 'active' : '' }}" href="{{ url('/child-labour') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-child"></i></div>
                                Child Labour List
                            </a>
                            <a class="nav-link submenu-item {{ Request::is('suspension') ? 'active' : '' }}" href="{{ url('/suspension') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-exclamation-circle"></i></div>
                                Suspension List
                            </a>
                            <a class="nav-link  submenu-item {{ Request::is('advance-amount') ? 'active' : '' }}" href="{{ url('/advance-amount') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-credit-card"></i></div>
                                Advance Amount
                            </a>
                            <a class="nav-link submenu-item {{ Request::is('maternity-form') ? 'active' : '' }}" href="{{ url('/maternity-form') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-baby"></i></div>
                                Maternity Benefit
                            </a>
                            <a class="nav-link submenu-item {{ Request::is('compliance-lwf') ? 'active' : '' }}" href="{{ url('/compliance-lwf') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-cogs"></i></div>
                                Ease of Compliance Skills
                            </a>
                            <a class="nav-link submenu-item {{ Request::is('new-skills-list') ? 'active' : '' }}" href="{{ url('/new-skills-list') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-dollar-sign"></i></div>
                                Compliance Skills Wages
                            </a>
                            <a class="nav-link submenu-item {{ Request::is('contract-labour') ? 'active' : '' }}" href="{{ url('/contract-labour') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-handshake"></i></div>
                                Contract Labours
                            </a>
                            <a class="nav-link submenu-item {{ Request::is('accident-report') ? 'active' : '' }}" href="{{ url('/accident-report') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-car-crash"></i></div>
                                Accident Report
                            </a>
                        </div> -->


                            @php
                                    $bulkPdfRoutes = ['company-wise-bulk'];
                                    $isBulkPdfActive = in_array(Request::segment(1), $bulkPdfRoutes);
                                @endphp

                                <a class="nav-link toggle-section d-flex justify-content-between align-items-center {{ $isBulkPdfActive ? 'active' : '' }}" href="javascript:void(0);" data-target="#bulk-pdf-section">
                                    <span><i class="fas fa-file-pdf me-2"></i>Bulk PDF Download</span>
                                    <i class="fas fa-chevron-down toggle-icon {{ $isBulkPdfActive ? 'fa-chevron-up' : '' }}"></i>
                                </a>

                                <div id="bulk-pdf-section" class="submenu collapse-section {{ $isBulkPdfActive ? 'show' : 'd-none' }}">
                                    <a class="nav-link submenu-item  {{ Request::is('company-wise-bulk') ? 'active parent-open' : '' }}" href="{{ url('/company-wise-bulk') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div>
                                        Company Wise Bulk PDF
                                    </a>
                                </div>


                       

                    
                        @php
                            $holidayRoutes = ['master-holidays', 'company-holidays'];
                            $isHolidayActive = in_array(Request::segment(1), $holidayRoutes);
                        @endphp

                        <a class="nav-link toggle-section d-flex justify-content-between align-items-center {{ $isHolidayActive ? 'active' : '' }}" href="javascript:void(0);" data-target="#holiday-section">
                            <span><i class="fas fa-cogs me-2"></i>Holiday Master</span>
                            <i class="fas fa-chevron-down toggle-icon {{ $isHolidayActive ? 'rotate fa-chevron-up' : '' }}"></i>
                        </a>

                        <div id="holiday-section" class="submenu collapse-section {{ $isHolidayActive ? 'show' : 'd-none' }}">
                            <a class="nav-link submenu-item {{ Request::is('master-holidays') ? 'active parent-open' : '' }}" href="{{ url('/master-holidays') }}">
                                <div class="sb-nav-link-icon"><i class="las la-sun"></i></div>
                                Master Holidays
                            </a>
                            <a class="nav-link submenu-item {{ Request::is('company-holidays') ? 'active parent-open' : '' }}" href="{{ url('/company-holidays') }}">
                                <div class="sb-nav-link-icon"><i class="las la-tree"></i></div>
                                Company Holidays
                            </a>
                        </div>

                                    @php
                                        $contentRoutes = ['content-register', 'company-wise-content'];
                                        $isContentActive = in_array(Request::path(), $contentRoutes);
                                    @endphp

                                    <!-- Sidebar Toggle Link -->
                                    <a class="nav-link toggle-section d-flex justify-content-between align-items-center {{ $isContentActive ? 'active' : '' }}"
                                    href="javascript:void(0);" data-target="#content-register-section">
                                        <span><i class="fas fa-file-alt me-2"></i>Content Register</span>
                                        <i class="fas fa-chevron-down toggle-icon {{ $isContentActive ? 'rotate fa-chevron-up' : '' }}"></i>
                                    </a>

                                    <!-- Submenu -->
                                    <div id="content-register-section" class="submenu collapse-section {{ $isContentActive ? 'show' : 'd-none' }}">
                                        <a class="nav-link submenu-item {{ Request::is('content-register') ? 'active parent-open' : '' }}"
                                        href="{{ url('/content-register') }}">
                                            <div class="sb-nav-link-icon"><i class="fas fa-file-alt"></i></div>
                                            Content Register
                                        </a>
                                        <a class="nav-link submenu-item {{ Request::is('company-wise-content') ? 'active parent-open' : '' }}"
                                        href="{{ url('/company-wise-content') }}">
                                            <div class="sb-nav-link-icon"><i class="fas fa-file-contract"></i></div>
                                            Company-wise Content Register
                                        </a>
                                    </div>


                        
                                @php
                                    $isStateFormActive = Request::is('statewise-form*'); // Matches 'statewise-form' and any subpath like 'statewise-form/edit'
                                @endphp

                                <!-- Sidebar Toggle Link -->
                                <a class="nav-link toggle-section d-flex justify-content-between align-items-center {{ $isStateFormActive ? 'active' : '' }}"
                                href="javascript:void(0);" data-target="#statewise-form-section">
                                    <span><i class="fas fa-cogs me-2"></i>State Wise Forms</span>
                                    <i class="fas fa-chevron-down toggle-icon {{ $isStateFormActive ? 'rotate fa-chevron-up' : '' }}"></i>
                                </a>

                                <!-- Submenu -->
                                <div id="statewise-form-section" class="submenu collapse-section {{ $isStateFormActive ? 'show' : 'd-none' }}">
                                    <a class="nav-link submenu-item {{ Request::is('statewise-form') ? 'active parent-open' : '' }}"
                                    href="{{ url('/statewise-form') }}">
                                        <div class="sb-nav-link-icon"><i class="las la-file-alt"></i></div>
                                        State Wise Forms
                                    </a>
                                </div>

                                @php
                                    // Routes for Register Section
                                    $pdfRoutes = [
                                        'attendance-month', 'monthly-pay-register', 'unpaid-accumulations',
                                        'child-labour', 'suspension', 'advance-amount', 'maternity-form',
                                        'compliance-lwf', 'new-skills-list', 'contract-labour',
                                        'accident-report', 'company-wise-bulk'
                                    ];
                                    $isPdfActive = in_array(Request::segment(1), $pdfRoutes);

                                    // Routes for PDF Generation Section
                                    $pdfGenRoutes = [
                                        'State-wise-form-generation', 'All-pdf-generation-forms-list', 'child-labour-pdf-list',
                                        'maternity-list', 'form-b-lwf-list', 'leave-register-list', 'advance-register-list',
                                        'suspension-register-list', 'ease-compliance-form', 'lwf-monthly-list', 'formU-list',
                                        'workmen-form-pdf', 'ot-register-list', 'nf-register-list', 'accident-form',
                                        'leave-and-holiday-list', 'emp-pay-reg-list'
                                    ];
                                    $isPdfGenActive = in_array(Request::segment(1), $pdfGenRoutes);
                                @endphp

                                <!-- 📂 Register Section -->
                                <a class="nav-link toggle-section d-flex justify-content-between align-items-center {{ $isPdfActive ? 'active ' : '' }}"
                                href="javascript:void(0);" data-target="#pdf-section">
                                    <span><i class="fas fa-file-pdf me-2"></i>Register</span>
                                    <i class="fas fa-chevron-down toggle-icon {{ $isPdfActive ? 'fa-chevron-up' : '' }}"></i>
                                </a>
                                <div id="pdf-section" class="submenu collapse-section {{ $isPdfActive ? 'show' : 'd-none' }}">
                                    <a class="nav-link submenu-item {{ Request::is('attendance-month') ? 'active' : '' }}" href="{{ url('/attendance-month') }}">
                                            <div class="sb-nav-link-icon"><i class="fas fa-calendar-check"></i></div>
                                            Attendance Register
                                        </a>
                                    <a class="nav-link submenu-item {{ Request::is('monthly-pay-register') ? 'active  parent-open ' : '' }}" href="{{ url('/monthly-pay-register') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-money-bill-wave"></i></div> Pay Register
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('unpaid-accumulations') ? 'active  parent-open' : '' }}" href="{{ url('/unpaid-accumulations') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-money-bill-wave"></i></div> Unpaid Accumulations
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('child-labour') ? 'active  parent-open' : '' }}" href="{{ url('/child-labour') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-child"></i></div> Child Labour List
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('suspension') ? 'active  parent-open' : '' }}" href="{{ url('/suspension') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-exclamation-circle"></i></div> Suspension List
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('advance-amount') ? 'active  parent-open ' : '' }}" href="{{ url('/advance-amount') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-credit-card"></i></div> Advance Amount
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('maternity-form') ? 'active  parent-open ' : '' }}" href="{{ url('/maternity-form') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-baby"></i></div> Maternity Benefit
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('compliance-lwf') ? 'active  parent-open ' : '' }}" href="{{ url('/compliance-lwf') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-cogs"></i></div> Ease of Compliance Skills
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('new-skills-list') ? 'active  parent-open' : '' }}" href="{{ url('/new-skills-list') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-dollar-sign"></i></div> Compliance Skills Wages
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('contract-labour') ? 'active  parent-open' : '' }}" href="{{ url('/contract-labour') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-handshake"></i></div> Contract Labours
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('accident-report') ? 'active  parent-open' : '' }}" href="{{ url('/accident-report') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-car-crash"></i></div> Accident Report
                                    </a>
                                </div>


                                <!-- 📂 PDF Generation Section -->
                                <a class="nav-link toggle-section d-flex justify-content-between align-items-center {{ $isPdfGenActive ? 'active' : '' }}"
                                href="javascript:void(0);" data-target="#pdf-generation-section">
                                    <span><i class="fas fa-file-pdf me-2"></i>PDF Generation</span>
                                    <i class="fas fa-chevron-down toggle-icon {{ $isPdfGenActive ? 'fa-chevron-up' : '' }}"></i>
                                </a>
                                <div id="pdf-generation-section" class="submenu collapse-section {{ $isPdfGenActive ? 'show' : 'd-none' }}">
                                    <a class="nav-link submenu-item {{ Request::is('State-wise-form-generation') ? 'active parent-open' : '' }}" href="{{ url('/State-wise-form-generation') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> State Wise All PDF Generation
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('All-pdf-generation-forms-list') ? 'active parent-open' : '' }}" href="{{ url('/All-pdf-generation-forms-list') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Attendance PDF List
                                    </a>

                                     <a class="nav-link submenu-item {{ Request::is('payroll-pdf-list') ? 'active parent-open' : '' }}" href="{{ url('/payroll-pdf-list') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Payroll PDF List
                                    </a>

                                    <a class="nav-link submenu-item {{ Request::is('child-labour-pdf-list') ? 'active parent-open' : '' }}" href="{{ url('/child-labour-pdf-list') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Child Labour PDF List
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('maternity-list') ? 'active parent-open' : '' }}" href="{{ url('/maternity-list') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Maternity List
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('form-b-lwf-list') ? 'active parent-open' : '' }}" href="{{ url('/form-b-lwf-list') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Form B LWF Quarterly List
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('leave-register-list') ? 'active parent-open' : '' }}" href="{{ url('/leave-register-list') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Leave List
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('advance-register-list') ? 'active parent-open' : '' }}" href="{{ url('/advance-register-list') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Advance Amount List
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('suspension-register-list') ? 'active parent-open' : '' }}" href="{{ url('/suspension-register-list') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Suspension List
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('ease-compliance-form') ? 'active parent-open' : '' }}" href="{{ url('/ease-compliance-form') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Ease of Compliance Pdf
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('lwf-monthly-list') ? 'active parent-open' : '' }}" href="{{ url('/lwf-monthly-list') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-dollar-sign"></i></div> LWF Monthly List
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('formU-list') ? 'active parent-open' : '' }}" href="{{ url('/formU-list') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-dollar-sign"></i></div> Form U List
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('workmen-form-pdf') ? 'active parent-open' : '' }}" href="{{ url('/workmen-form-pdf') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-dollar-sign"></i></div> Workmen Form1 List
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('ot-register-list') ? 'active parent-open' : '' }}" href="{{ url('/ot-register-list') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-dollar-sign"></i></div> OT Register List
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('nf-register-list') ? 'active parent-open' : '' }}" href="{{ url('/nf-register-list') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-dollar-sign"></i></div> NF Register List
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('accident-form') ? 'active parent-open' : '' }}" href="{{ url('/accident-form') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-car-crash"></i></div> Accident Register
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('leave-and-holiday-list') ? 'active parent-open' : '' }}" href="{{ url('/leave-and-holiday-list') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Leave & Holiday Register List
                                    </a>
                                    <a class="nav-link submenu-item {{ Request::is('emp-pay-reg-list') ? 'active parent-open' : '' }}" href="{{ url('/emp-pay-reg-list') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf"></i></div> Employee Payment Register List
                                    </a>

                                    <a class="nav-link submenu-item {{ Request::is('formD-register-list') ? 'active parent-open' : '' }}" href="{{ url('/formD-register-list') }}">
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
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

<!-- Accordion Script with Icon Toggle & Auto-Expand Active -->
<script>
    $(document).ready(function () {
        $('.collapse-section').addClass('d-none');

        $('.toggle-section').click(function () {
            const target = $(this).data('target');
            const icon = $(this).find('.toggle-icon');

            $('.collapse-section').not(target).addClass('d-none');
            $('.toggle-icon').not(icon).removeClass('fa-chevron-up').addClass('fa-chevron-down');

            $(target).toggleClass('d-none');
            icon.toggleClass('fa-chevron-down fa-chevron-up');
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
    padding-left: 30px; /* Adjust this value as needed */
}

</style>

