
<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <div class="sb-sidenav-menu-heading">Company</div>
                    <a class="nav-link {{ Request::is('companies') ? 'active' : '' }}" href="{{'/companies'}}">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                        Group of Companies
                    </a>
                </div>
            </div>

        </nav>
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
