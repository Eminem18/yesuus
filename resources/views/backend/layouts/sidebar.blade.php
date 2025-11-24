<!-- Sidebar Menu -->
<aside class="app-menubar" id="appMenubar">
    <div class="app-navbar-brand">
        <a class="navbar-brand-logo" href="javascript:void(0);">
            <img src="{{URL::asset('public/frontend/assets/images/logo/logo.png')}}" alt="YESUUS Admin Dashboard Logo" class="board"/>
        </a>
        <a class="navbar-brand-mini visible-light" href="javascript:void(0);">
            <img
                src="{{URL::asset('public/frontend/assets/images/logo/yesuus_text.png')}}"
                alt="YESUUS Admin Dashboard Logo" class="ayan"
            />
        </a>
        <a class="navbar-brand-mini visible-dark" href="javascript:void(0);">
            <img
                src="{{URL::asset('public/frontend/assets/images/logo-text-white.svg')}}"
                alt="YESUUS Admin Dashboard Logo"
            />
        </a>
    </div>
    <nav class="app-navbar" data-simplebar>
    <ul class="menubar">

        <!-- Dashboard -->
        <li class="menu-item menu-arrow">
            <a class="menu-link" href="<?php echo url('/dashboard'); ?>" role="button">
                <i class="fi fi-rr-apps"></i>
                <span class="menu-label">Dashboard</span>
            </a>
        </li>

        <!-- Employee with Submenu -->
        <li class="menu-item menu-arrow">
            <a class="menu-link" href="javascript:void(0);" role="button">
                <i class="fi fi-rr-users"></i>
                <span class="menu-label">Employee</span>
            </a>

            <!-- Submenu Start -->
            <ul class="submenu">
               <li class="menu-item">
            <a class="menu-link" href="<?php echo url('/designation'); ?>">
              <i class="fi fi-rr-comment"></i>
              <span class="menu-label">Designation</span>
            </a>
          </li>  
          <li class="menu-item">
            <a class="menu-link" href="<?php echo url('/depertment'); ?>">
              <i class="fi fi-rr-calendar"></i>
              <span class="menu-label">Department</span>
            </a>
          </li>
            </ul>
            <!-- Submenu End -->
        </li>

    </ul>
</nav>

</aside>
<!-- Sidebar Menu -->

<!-- Sidebar right -->
<!-- <div class="app-sidebar-end">
    <ul class="sidebar-list">
        <li>
            <a href="task-management.html">
                <div
                    class="avatar avatar-sm bg-warning shadow-sharp-warning rounded-circle text-white mx-auto mb-2"
                >
                    <i class="fi fi-rr-to-do"></i>
                </div>
                <span class="text-dark">Task</span>
            </a>
        </li>
        <li>
            <a href="pages/faq.html">
                <div
                    class="avatar avatar-sm bg-secondary shadow-sharp-secondary rounded-circle text-white mx-auto mb-2"
                >
                    <i class="fi fi-rr-interrogation"></i>
                </div>
                <span class="text-dark">Help</span>
            </a>
        </li>
        <li>
            <a href="calendar.html">
                <div
                    class="avatar avatar-sm bg-info shadow-sharp-info rounded-circle text-white mx-auto mb-2"
                >
                    <i class="fi fi-rr-calendar"></i>
                </div>
                <span class="text-dark">Event</span>
            </a>
        </li>
        <li>
            <a href="settings.html">
                <div
                    class="avatar avatar-sm bg-gray shadow-sharp-gray rounded-circle text-white mx-auto mb-2"
                >
                    <i class="fi fi-rr-settings"></i>
                </div>
                <span class="text-dark">Settings</span>
            </a>
        </li>
    </ul>
</div> -->
<!-- end Sidebar right -->
