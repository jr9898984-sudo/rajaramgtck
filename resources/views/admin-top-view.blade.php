
 <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
<div class="iq-sidebar  sidebar-default ">
    <div class="iq-sidebar-logo d-flex align-items-center justify-content-between">
        <a href="/admin" class="header-logo">
            <img src="/assets/img/logo.svg" class="img-fluid rounded-normal light-logo" alt="logo">
            <img src="/assets/img/logo.svg" class="img-fluid rounded-normal darkmode-logo" alt="logo">
        </a>
        <div class="iq-menu-bt-sidebar">
            <i class="las la-bars wrapper-menu"></i>
        </div>
    </div>
    <div class="data-scrollbar" data-scroll="1">
        <div class="new-create select-dropdown input-prepend input-append">
            <div class="btn-group">
                <div data-toggle="dropdown">
                <div class="search-query selet-caption">
                    <i class="bi bi-house-fill pr-2"></i> <!-- Home icon -->
                    <a href="{{'/dashboard'}}" class="">
                    Dashboard</a>
                    <span class="search-replace"></span>
                </div>

            </div>
        </div>
        <nav class="iq-sidebar-menu">
            <ul id="iq-sidebar-toggle" class="iq-menu">

                        <li class="active">
                          <a href="#mydrive" class="collapsed" data-toggle="collapse" aria-expanded="@if (Request::is('company')||Request::is('company-entity')||Request::is('add-entity')){{'true'}}@else{{'false'}} @endif">
                              <i class="las la-hdd"></i><span>Comapny</span>
                              <i class="las la-angle-right iq-arrow-right arrow-active"></i>
                              <i class="las la-angle-down iq-arrow-right arrow-hover"></i>
                          </a>
                          <ul id="mydrive" class="iq-submenu collapse @if (Request::is('company')||Request::is('company-entity')||Request::is('add-entity')){{'show'}}@endif" data-parent="#iq-sidebar-toggle" style="">

                                <li class="@if (Request::is('company')){{'active'}}@endif">
                                         <a href="{{'/company'}}" class="">
                                            <i class="lab la-blogger-b"></i><span>Companies List</span>
                                          </a>
                                  </li>

                                <li class="@if (Request::is('company-entity')){{'active'}}@endif">
                                          <a href="{{'/company-entity'}}">
                                              <i class="lab la-blogger-b"></i><span>View Entity</span>
                                          </a>
                                  </li>
                                  <li class="@if (Request::is('add-entity')){{'active'}}@endif">
                                          <a href="{{'/add-entity'}}">
                                              <i class="las la-share-alt"></i><span>Add Entity</span>
                                          </a>
                                  </li>

                          </ul>
                       </li>

                <!-- <li class="active">

                    <a href="{{'/company'}}" class="">
                        <i class="las la-home iq-arrow-left"></i><span>Companies</span>

                    </a>


                    <ul id="dashboard" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                    </ul>
                </li> -->

        </nav>

    </div>
</div>
<div class="iq-top-navbar">
    <div class="iq-navbar-custom">
        <nav class="navbar navbar-expand-lg navbar-light p-0">
            <div class="iq-navbar-logo d-flex align-items-center justify-content-between">
                <i class="ri-menu-line wrapper-menu"></i>
                <a href="index.html" class="header-logo">
                    <img src="../assets/images/logo.png" class="img-fluid rounded-normal light-logo" alt="logo">
                    <img src="../assets/images/logo-white.png" class="img-fluid rounded-normal darkmode-logo"
                        alt="logo">
                </a>
            </div>
            <div class="iq-search-bar device-search">

                <form>
                    <div class="input-prepend input-append">
                        <div class="btn-group">
                            <label class="dropdown-toggle searchbox" data-toggle="dropdown">
                                <input class="dropdown-toggle search-query text search-input" type="text"
                                    placeholder="Type here to search..."><span class="search-replace"></span>
                                <a class="search-link" href="#"><i class="ri-search-line"></i></a>
                                <span class="caret"><!--icon--></span>
                            </label>
                        </div>
                    </div>
                </form>
            </div>

            <div class="d-flex align-items-center">
                <div class="change-mode">
                    <div class="custom-control custom-switch custom-switch-icon custom-control-inline">
                        <div class="custom-switch-inner">
                            <p class="mb-0"> </p>
                            <input type="checkbox" class="custom-control-input" id="dark-mode" data-active="true">
                            <label class="custom-control-label" for="dark-mode" data-mode="toggle">
                                <span class="switch-icon-left"><i class="a-left"></i></span>
                                <span class="switch-icon-right"><i class="a-right"></i></span>
                            </label>
                        </div>
                    </div>
                </div>
                <button class="navbar-toggler" type="button" data-toggle="collapse"
                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-label="Toggle navigation">
                    <i class="ri-menu-3-line"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto navbar-list align-items-center">
                        <li class="nav-item nav-icon search-content">
                            <a href="#" class="search-toggle rounded" id="dropdownSearch" data-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="ri-search-line"></i>
                            </a>
                            <div class="iq-search-bar iq-sub-dropdown dropdown-menu" aria-labelledby="dropdownSearch">
                                <form action="#" class="searchbox p-2">
                                    <div class="form-group mb-0 position-relative">
                                        <input type="text" class="text search-input font-size-12"
                                            placeholder="type here to search...">
                                        <a href="#" class="search-link"><i class="las la-search"></i></a>
                                    </div>
                                </form>
                            </div>
                        </li>
                        <li class="nav-item nav-icon dropdown">
                            <a href="#" class="search-toggle dropdown-toggle" id="dropdownMenuButton01"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="ri-question-line"></i>
                            </a>
                            <div class="iq-sub-dropdown dropdown-menu" aria-labelledby="dropdownMenuButton01">
                                <div class="card shadow-none m-0">
                                    <div class="card-body p-0 ">
                                        <div class="p-3">
                                            <a href="#" class="iq-sub-card pt-0"><i
                                                    class="ri-questionnaire-line"></i>Help</a>
                                            <a href="#" class="iq-sub-card"><i class="ri-recycle-line"></i>Training</a>
                                            <a href="#" class="iq-sub-card"><i class="ri-refresh-line"></i>Updates</a>
                                            <a href="#" class="iq-sub-card"><i class="ri-service-line"></i>Terms
                                                and Policy</a>
                                            <a href="#" class="iq-sub-card"><i class="ri-feedback-line"></i>Send
                                                Feedback</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item nav-icon dropdown">
                            <a href="#" class="search-toggle dropdown-toggle" id="dropdownMenuButton02"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="ri-settings-3-line"></i>
                            </a>
                            <div class="iq-sub-dropdown dropdown-menu" aria-labelledby="dropdownMenuButton02">
                                <div class="card shadow-none m-0">
                                    <div class="card-body p-0 ">
                                        <div class="p-3">
                                            <a href="#" class="iq-sub-card pt-0"><i class="ri-settings-3-line"></i>
                                                Settings</a>
                                            <a href="#" class="iq-sub-card"><i class="ri-hard-drive-line"></i>
                                                Get Drive for desktop</a>
                                            <a href="#" class="iq-sub-card"><i class="ri-keyboard-line"></i>
                                                Keyboard Shortcuts</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item nav-icon dropdown caption-content">
                            <a href="#" class="search-toggle dropdown-toggle" id="dropdownMenuButton03"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <div class="caption bg-primary line-height">P</div>
                            </a>
                            <div class="iq-sub-dropdown dropdown-menu" aria-labelledby="dropdownMenuButton03">
                                <div class="card mb-0">
                                    <div class="card-header d-flex justify-content-between align-items-center mb-0">
                                        <div class="header-title">
                                            <h4 class="card-title mb-0">Profile</h4>
                                        </div>
                                        <div class="close-data text-right badge badge-primary cursor-pointer ">
                                            <i class="ri-close-fill"></i>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="profile-header">
                                            <div class="cover-container text-center">
                                                <div class="rounded-circle profile-icon bg-primary mx-auto d-block">
                                                    P
                                                    <a href="#">

                                                    </a>
                                                </div>
                                                <div class="profile-detail mt-3">
                                                    <h5><a
                                                            href="https://templates.iqonic.design/cloudbox/html/app/user-profile-edit.html">Panny
                                                            Marco</a></h5>
                                                    <p>pannymarco@gmail.com</p>
                                                </div>
                                                <a href="auth-sign-in.html" class="btn btn-primary">Sign Out</a>
                                            </div>
                                            <div class="profile-details mt-4 pt-4 border-top">
                                                <div class="media align-items-center mb-3">
                                                    <div class="rounded-circle iq-card-icon-small bg-primary">
                                                        A
                                                    </div>
                                                    <div class="media-body ml-3">
                                                        <div class="media justify-content-between">
                                                            <h6 class="mb-0">Anna Mull</h6>
                                                            <p class="mb-0 font-size-12"><i>Signed Out</i></p>
                                                        </div>
                                                        <p class="mb-0 font-size-12">annamull@gmail.com</p>
                                                    </div>
                                                </div>
                                                <div class="media align-items-center mb-3">
                                                    <div class="rounded-circle iq-card-icon-small bg-success">
                                                        K
                                                    </div>
                                                    <div class="media-body ml-3">
                                                        <div class="media justify-content-between">
                                                            <h6 class="mb-0">King Poilin</h6>
                                                            <p class="mb-0 font-size-12"><i>Signed Out</i></p>
                                                        </div>
                                                        <p class="mb-0 font-size-12">kingpoilin@gmail.com</p>
                                                    </div>
                                                </div>
                                                <div class="media align-items-center">
                                                    <div class="rounded-circle iq-card-icon-small bg-danger">
                                                        D
                                                    </div>
                                                    <div class="media-body ml-3">
                                                        <div class="media justify-content-between">
                                                            <h6 class="mb-0">Devid Worner</h6>
                                                            <p class="mb-0 font-size-12"><i>Signed Out</i></p>
                                                        </div>
                                                        <p class="mb-0 font-size-12">devidworner@gmail.com</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>
</div>
