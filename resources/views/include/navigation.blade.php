<aside class="left-sidebar">
    <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center justify-between navbar-brand">
                <img src="{{ asset('assets/images/logos/seodashlogo.png') }}" alt="" />
                <h3 class="mt-lg-3 p-3">HospitalHub</h3>
            </div>
            <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                <i class="ti ti-x fs-8"></i>
            </div>
        </div>
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
            <ul id="sidebarnav">
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
                    <span class="hide-menu">List</span>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link {{ Request::is('patient*') || Request::is('patients*') ? 'active' : '' }}"" href="{{ route('patient.index') }}" aria-expanded="false">
                        <span>
                            <iconify-icon icon="solar:users-group-rounded-line-duotone" class="fs-6"></iconify-icon>
                        </span>
                        <span class="hide-menu">Patient List</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link {{ Request::is('hospital*') || Request::is('hospitals*') ? 'active' : '' }}" href="{{ route('hospital.index') }}" aria-expanded="false">
                        <span>
                            <iconify-icon icon="solar:hospital-outline" class="fs-6"></iconify-icon>
                        </span>
                        <span class="hide-menu">Hospital List</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
