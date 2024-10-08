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
        <div class="data-scrollbar" data-scroll="1">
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
                            <i class="las la-hdd"></i><span>Company</span>
                            <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                            <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                        </a>
                        <ul id="company-menu" class="iq-submenu collapse {{ Request::is('company', 'company-entity', 'add-entity') ? 'show' : '' }}">
                            <li class="{{ Request::is('company') ? 'active' : '' }}">
                                <a href="{{'/company'}}">
                                    <i class="lab la-blogger-b"></i><span>Companies List</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('company-entity') ? 'active' : '' }}">
                                <a href="{{'/company-entity'}}">
                                    <i class="lab la-blogger-b"></i><span>View Entity</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('add-entity') ? 'active' : '' }}">
                                <a href="{{'/add-entity'}}">
                                    <i class="las la-plus-circle"></i><span>Add Entity</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Branch Sidebar Navigation -->
                    <li class="active">
                        <a href="#branch-menu" class="collapsed" data-toggle="collapse"
                           aria-expanded="{{ Request::is('branch', 'branch-entity', 'add-branch') ? 'true' : 'false' }}">
                            <i class="las la-warehouse"></i><span>Branch</span>
                            <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                            <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                        </a>
                        <ul id="branch-menu" class="iq-submenu collapse {{ Request::is('branch','branch/*', 'view-branch', 'add-branch') ? 'show' : '' }}">
                            <li class="{{ Request::is('branch','branch/*') ? 'active' : '' }}">
                                <a href="{{'/branch'}}">
                                    <i class="lab la-blogger-b"></i><span>Branch List</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('branch/create') ? 'active' : '' }}">
                                <a href="{{'/add-branch'}}">
                                    <i class="las la-plus-circle"></i><span>Add Branch</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Employee Sidebar Navigation -->
                    <li class="active">
                        <a href="#employee-menu" class="collapsed" data-toggle="collapse"
                           aria-expanded="{{ Request::is('employee', 'employee-entity', 'add-employee') ? 'true' : 'false' }}">
                            <i class="las la-user"></i><span>Employee</span>
                            <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                            <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                        </a>
                        <ul id="employee-menu" class="iq-submenu collapse {{ Request::is('employee', 'employee-entity', 'add-employee') ? 'show' : '' }}">
                            <li class="{{ Request::is('employee') ? 'active' : '' }}">
                                <a href="{{'/employee'}}">
                                    <i class="lab la-blogger-b"></i><span>Employee List</span>
                                </a>
                            </li>
                            <li class="{{ Request::is('employee-entity') ? 'active' : '' }}">
                                <a href="{{'/employee-entity'}}">
                                    <i class="lab la-blogger-b"></i><span>View Employee </span>
                                </a>
                            </li>
                            <li class="{{ Request::is('add-employee') ? 'active' : '' }}">
                                <a href="{{'/add-employee'}}">
                                    <i class="las la-plus-circle"></i><span>Add Employee</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Zones Sidebar Navigation -->
                    <li class="active">
                        <a href="#zones-menu" class="collapsed" data-toggle="collapse"
                           aria-expanded="{{ Request::is('zones', 'zones/create') ? 'true' : 'false' }}">
                            <i class="las la-map"></i><span>Zones</span>
                            <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                            <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                        </a>
                        <ul id="zones-menu" class="iq-submenu collapse {{ Request::is('zones', 'zones/create') ? 'show' : '' }}">
                            <li class="{{ Request::is('zones') ? 'active' : '' }}">
                                <a href="{{'/zones'}}">
                                    <i class="lab la-list"></i><span>Zones List</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- States Sidebar Navigation -->
                    <li class="active">
                        <a href="#state-menu" class="collapsed" data-toggle="collapse"
                           aria-expanded="{{ Request::is('state', 'state/create') ? 'true' : 'false' }}">
                            <i class="las la-flag"></i><span>States</span>
                            <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                            <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                        </a>
                        <ul id="state-menu" class="iq-submenu collapse {{ Request::is('state', 'state/create') ? 'show' : '' }}">
                            <li class="{{ Request::is('state') ? 'active' : '' }}">
                                <a href="{{'/state'}}">
                                    <i class="lab la-list"></i><span>State List</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Cities Sidebar Navigation -->
                    <li class="active">
                        <a href="#city-menu" class="collapsed" data-toggle="collapse"
                           aria-expanded="{{ Request::is('city', 'city/create') ? 'true' : 'false' }}">
                            <i class="las la-city"></i><span>Cities</span>
                            <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                            <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                        </a>
                        <ul id="city-menu" class="iq-submenu collapse {{ Request::is('city', 'city/create') ? 'show' : '' }}">
                            <li class="{{ Request::is('city') ? 'active' : '' }}">
                                <a href="{{'/city'}}">
                                    <i class="lab la-list"></i><span>City List</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                </ul>
            </nav>
        </div>
    </div>
</div>
