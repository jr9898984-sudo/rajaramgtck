<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark" style="min-height:70px;">
    <!-- Navbar Brand-->
    <a class="navbar-brand ps-3 d-flex flex-column align-items-start" href="/" style="min-width:120px;">
        <img src="/assets/img/logo.svg" alt="Logo" style="height:32px;width:auto;">
        <span style="max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:block;font-size:1rem;margin-top:2px;text-align:left;">
            Welcome, {{ Auth::user() ? Auth::user()->name : 'User' }}
        </span>
    </a>
    <!-- Sidebar Toggle-->
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i
            class="fas fa-bars"></i></button>
    <!-- Navbar Search-->
    <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
        <div class="input-group">
            <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..."
                aria-describedby="btnNavbarSearch" />
            <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
        </div>
    </form>
    <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
        <li class="nav-item">
            <a class="nav-link"  href="/logout"><i class="fas fa-sign-out-alt" style="color:white"></i></a>
        </li>
    </ul>

    <!-- Navbar-->
    <!-- <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown"
                aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="#!">Settings</a></li>
                <li><a class="dropdown-item" href="#!">Activity Log</a></li>
                <li>
                    <hr class="dropdown-divider" />
                </li>
                <li><a class="dropdown-item" href="#!">Logout</a></li>
            </ul>
        </li>
    </ul> -->
</nav>
