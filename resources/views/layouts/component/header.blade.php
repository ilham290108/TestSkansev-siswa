<header style="height: 70px; border-bottom: 1px solid rgb(57, 57, 57);"
    class="d-flex justify-content-between align-items-center py-3 px-4 bg-white">

    <div class="d-flex align-items-center">
        <h4 style="width: 200px; margin-left: 1px;" class="fw-bolder m-5">TestSkansev</h4>

        <ul class="nav" style="width: 900px;">
            <li class="nav-item">
                <a href="{{ route('home') }}" 
                   class="nav-link nav-menu {{ request()->is('/') ? 'active' : '' }}">Home</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('ujiansaya.index') }}" 
                   class="nav-link nav-menu {{ request()->is('ujiansaya*') ? 'active' : '' }}">Ujian Saya</a>
            </li>
        </ul>

        <div class="d-flex align-items-center">
            <div class="d-flex align-items-center me-5">
                <i class="bi bi-person-circle fs-4 text-secondary" style="cursor: pointer;"></i>
                <i class="bi bi-caret-down-fill fs-6 text-secondary" style="cursor: pointer; margin-left: 10px;"></i>
            </div>
            <i class="bi bi-bell fs-4 text-secondary" style="cursor: pointer;"></i>
        </div>
    </div>
</header>
    