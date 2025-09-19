<div class="startbar d-print-none">
    <!--start brand-->
    <div class="brand">
        <a href="" class="logo">
            <span>
                <img src="assets/images/logo-sm.png" alt="logo-small" class="logo-sm">
            </span>
            <span class="">
                <img src="assets/images/logo-light.png" alt="logo-large" class="logo-lg logo-light">
                <img src="assets/images/logo-dark.png" alt="logo-large" class="logo-lg logo-dark">
            </span>
        </a>
    </div>
    <!--end brand-->

    <div class="startbar-menu">
        <div class="startbar-collapse" id="startbarCollapse" data-simplebar>
            <div class="d-flex align-items-start flex-column w-100">
                <!-- Navigation -->
                <ul class="navbar-nav mb-auto w-100">
                    <li class="menu-label mt-2">
                        <span>Main</span>
                    </li>


                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            <i class="las la-home menu-icon"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                 
                    <!-- Material Requisitions -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('requisitions.*') ? '' : 'collapsed' }}"
                            href="#sidebarRequisitions" data-bs-toggle="collapse" role="button"
                            aria-expanded="{{ request()->routeIs('requisitions.*') ? 'true' : 'false' }}"
                            aria-controls="sidebarRequisitions">
                            <i class="las la-tasks menu-icon"></i>
                            <span>Material Requisitions</span>
                        </a>
                        <div class="collapse {{ request()->routeIs('requisitions.*') ? 'show' : '' }}"
                            id="sidebarRequisitions">
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('requisitions.add-new') ? 'active' : '' }}"
                                        href="{{ route('requisitions.add-new') }}">Add New</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('requisitions.index') ? 'active' : '' }}"
                                        href="{{ route('requisitions.index') }}">Saved Requisitions</a>
                                </li>
                            </ul>
                        </div>
                    </li>

                </ul>
                <!--end navbar-nav--->
                <!--<div class="update-msg text-center"> -->
                <!--    <div class="d-flex justify-content-center align-items-center thumb-lg update-icon-box  rounded-circle mx-auto">-->
                <!-- <i class="iconoir-peace-hand h3 align-self-center mb-0 text-primary"></i> -->
                <!--         <img src="assets/images/extra/gold.png" alt="" class="" height="45">-->
                <!--    </div>                   -->
                <!--    <h5 class="mt-3">Today's <span class="text-white">$2450.00</span></h5>-->
                <!--    <p class="mb-3 text-muted">Today's best Investment for you.</p>-->
                <!--    <a href="javascript: void(0);" class="btn text-primary shadow-sm rounded-pill px-3">Invest Now</a>-->
                <!--</div>-->
            </div>
        </div>
        <!--end startbar-collapse-->

    </div>
    <!--end startbar-menu-->
</div>
<!--end startbar-->
<div class="startbar-overlay d-print-none"></div>
<!-- end leftbar-tab-menu-->