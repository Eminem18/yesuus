<header class="app-header">
    <div class="app-header-inner">
    <button class="app-toggler" type="button" aria-label="app toggler">
        <span></span>
        <span></span>
        <span></span>
    </button>
   
    <div class="app-header-end">
        <div class="px-lg-3 px-2 ps-0 d-flex align-items-center">
            <div class="dropdown">
                <button class="btn btn-icon btn-action-gray rounded-circle waves-effect waves-light position-relative" id="ld-theme" type="button" data-bs-auto-close="outside" aria-expanded="false" data-bs-toggle="dropdown">
                    <i class="fi fi-rr-brightness scale-1x theme-icon-active"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <button type="button" class="dropdown-item d-flex gap-2 align-items-center" data-bs-theme-value="light" aria-pressed="false">
                        <i class="fi fi-rr-brightness scale-1x" data-theme="light"></i> Light
                        </button>
                    </li>
                    <li>
                        <button type="button" class="dropdown-item d-flex gap-2 align-items-center" data-bs-theme-value="dark" aria-pressed="false">
                        <i class="fi fi-rr-moon scale-1x" data-theme="dark"></i> Dark
                        </button>
                    </li>
                    <li>
                        <button type="button" class="dropdown-item d-flex gap-2 align-items-center" data-bs-theme-value="auto" aria-pressed="true">
                        <i class="fi fi-br-circle-half-stroke scale-1x" data-theme="auto"></i> Auto
                        </button>
                    </li>
                </ul>
            </div>
        </div>
        <div class="vr my-3"></div>
        <div class="vr my-3"></div>
        <div class="dropdown text-end ms-sm-3 ms-2 ms-lg-4">
            <a href="javascript:void(0);" class="d-flex align-items-center py-2" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="true">
                <div class="text-end me-2 d-none d-lg-inline-block">
                    <div class="fw-bold text-dark">Admin</div>
                    <!-- <small class="text-body d-block lh-sm">
                        <i class="fi fi-rr-angle-down text-3xs me-1"></i> Manager
                    </small> -->
                </div>
                <div class="avatar avatar-sm rounded-circle avatar-status-success">
                    <img src="{{URL::asset('public/frontend/assets/images/logo/logo.png')}}" alt="">
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end w-225px mt-1">
                <li class="d-flex align-items-center p-2">
                    <div class="avatar avatar-sm rounded-circle">
                        <img src="{{URL::asset('public/frontend/assets/images/avatar/avatar1.webp')}}" alt="">
                    </div>
                    <div class="ms-2">
                        <div class="fw-bold text-dark">Admin </div>
                        <small class="text-body d-block lh-sm"></small>
                    </div>
                </li>
                <li>
                    <div class="dropdown-divider my-1"></div>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="javascript:void(0);">
                        <i class="fi fi-rr-user scale-1x"></i> View Profile
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="javascript:void(0);">
                        <i class="fi fi-rr-note scale-1x"></i> My Task
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="javascript:void(0);">
                        <i class="fi fi-rr-settings scale-1x"></i> Account Settings
                    </a>
                </li>
                <li>
                    <div class="dropdown-divider my-1"></div>
                </li>
                <li>
                    <a href="{{ route('logout') }}" class="dropdown-item d-flex align-items-center gap-2 text-danger">
                       <i class="fi fi-sr-exit scale-1x"></i> Logout
                    </a>
                </li>
            </ul>
            </div>
        </div>
    </div>
</header>

<div class="modal fade" id="searchResultsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header py-1 px-3">
                <form class="d-flex align-items-center position-relative w-100" action="#">
                    <button type="button" class="btn btn-sm border-0 position-absolute start-0 p-0 text-sm ">
                        <i class="fi fi-rr-search"></i>
                    </button>
                    <input type="text" class="form-control form-control-lg ps-4 border-0 shadow-none" id="searchInput" placeholder="Search anything's">
                </form>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-2" style="height: 300px;" data-simplebar>
                <div id="recentlyResults">
                    <span class="text-uppercase text-2xs fw-semibold text-muted d-block mb-2">Recently Searched:</span>
                    <ul class="list-inline search-list">
                        <li>
                            <a class="search-item" href="javascript:void(0);">
                            <i class="fi fi-rr-apps"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a class="search-item" href="javascript:void(0);">
                            <i class="fi fi-rr-comment"></i> Chat
                            </a>
                        </li>
                        <li>
                            <a class="search-item" href="javascript:void(0);">
                            <i class="fi fi-rr-calendar"></i> Calendar
                            </a>
                        </li>
                        <li>
                            <a class="search-item" href="javascript:void(0);">
                            <i class="fi fi-rr-chart-pie-alt"></i> Apexchart
                            </a>
                        </li>
                        <li>
                            <a class="search-item" href="javascript:void(0);">
                            <i class="fi fi-rr-file"></i> Pricing
                            </a>
                        </li>
                        <li>
                            <a class="search-item" href="javascript:void(0);">
                            <i class="fi fi-rr-envelope"></i> Email
                            </a>
                        </li>
                    </ul>
                </div>
                <div id="searchContainer"></div>
            </div>
        </div>
    </div>
</div>
