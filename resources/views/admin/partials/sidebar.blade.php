<!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">SB Admin <sup>2</sup></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Manage
            </div>

            <!-- Students -->
            <li class="nav-item {{ request()->routeIs('admin.students') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.students') }}">
                    <i class="fas fa-users"></i>
                    <span>Students</span></a>
            </li>

            <!-- New Student -->
            <li class="nav-item {{ request()->routeIs('students.create') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('students.create') }}">
                    <i class="fas fa-user-plus"></i>
                    <span>New Student</span></a>
            </li>

            <!-- Reports -->
            <li class="nav-item">
                <a class="nav-link" href="charts.html">
                    <i class="fas fa-file-alt"></i>
                    <span>Reports</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

        </ul>
        <!-- End of Sidebar -->
