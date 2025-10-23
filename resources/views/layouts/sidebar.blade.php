<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{route('welcome')}}">
        <div class="sidebar-brand-icon">
            <i class="fas fa-book"></i>
        </div>
        <div class="sidebar-brand-text mx-3">M-TUGAS</div>
    </a>

    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item {{ $menuAdminUser ?? '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    {{-- Menu untuk Admin --}}
    @if (auth()->user()->Jabatan == 'Admin')
        <div class="sidebar-heading">MENU ADMIN</div>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('user') }}">
                <i class="fas fa-user"></i>
                <span>Data User</span>
            </a>
        </li>

        <li class="nav-item {{ $menuAdmin ?? '' }}">
            <a class="nav-link" href="{{ route('tugas') }}">
                <i class="fas fa-tasks"></i>
                <span>Data Tugas</span>
            </a>
        </li>

        <hr class="sidebar-divider d-none d-md-block">
    @else
        <div class="sidebar-heading">MENU KARYAWAN</div>

        <li class="nav-item {{ $menuKaryawanTugas ?? '' }}">
            <a class="nav-link" href="{{ route('tugas') }}">
                <i class="fas fa-tasks"></i>
                <span>Data Tugas</span>
            </a>
        </li>

        <hr class="sidebar-divider d-none d-md-block">
    @endif

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

    <hr class="sidebar-divider">

   

</ul>
<!-- End of Sidebar -->
