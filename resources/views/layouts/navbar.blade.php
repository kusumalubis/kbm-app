<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
            <i class="bx bx-menu bx-sm"></i>
        </a>
    </div>

    <!-- Mobile Brand Header (Visible only on mobile/tablet) -->
    <div class="d-flex align-items-center d-xl-none me-auto">
        <a href="{{ url('/') }}" class="d-flex align-items-center text-decoration-none">
            <img src="{{ asset('assets/img/logo-kbm-sm.png?v=2') }}" alt="Logo KBM Sarsel" style="height: 32px; width: 32px; object-fit: contain;" class="me-2">
        </a>
    </div>

    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
        <ul class="navbar-nav flex-row align-items-center ms-auto">
            @auth
                @php
                    $user = auth()->user();
                    $activeRole = $user->getActiveRole();
                    $roleIcon = match($activeRole) {
                        'guru'     => 'bx-chalkboard',
                        'pengurus' => 'bx-briefcase',
                        'wali'     => 'bx-home-heart',
                        'admin'    => 'bx-shield-quarter',
                        default    => 'bx-grid-alt',
                    };
                @endphp

                <!-- Tombol / Dropdown Pergantian Role (Jika memiliki > 1 role atau Admin) -->
                @if($user->canSwitchRole())
                <li class="nav-item dropdown me-2 me-sm-3">
                    <button class="btn btn-sm btn-outline-warning dropdown-toggle d-flex align-items-center shadow-none py-1 px-2"
                            type="button"
                            id="roleSwitchDropdown"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            title="Klik untuk beralih mode tampilan peran">
                        <strong class="text-warning text-truncate d-inline-block align-middle" style="max-width: 115px;">{{ $user->getActiveRoleLabel() }}</strong>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-1" aria-labelledby="roleSwitchDropdown" style="min-width: 230px;">
                        <li>
                            <h6 class="dropdown-header text-uppercase text-secondary fw-bold pb-1 mb-0" style="font-size: 0.75rem;">
                                <i class="bx bx-refresh me-1"></i> Beralih Tampilan Peran
                            </h6>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        @foreach($user->getSwitchableRoles() as $rKey => $rLabel)
                        <li>
                            <form method="POST" action="{{ route('role.switch') }}" class="m-0 p-0">
                                @csrf
                                <input type="hidden" name="role" value="{{ $rKey }}">
                                <button type="submit" class="dropdown-item d-flex align-items-center justify-content-between py-2 {{ $activeRole === $rKey ? 'active bg-label-warning text-warning fw-bold' : '' }}">
                                    <span class="d-flex align-items-center">
                                        {{ $rLabel }}
                                    </span>
                                    @if($activeRole === $rKey)
                                        <i class="bx bx-check fs-4 text-warning ms-2"></i>
                                    @endif
                                </button>
                            </form>
                        </li>
                        @endforeach
                    </ul>
                </li>
                @else
                <!-- Jika hanya memiliki 1 role, tampilkan badge statis Warm Sand -->
                <li class="nav-item me-2 me-sm-3 d-none d-sm-block">
                    <span class="badge bg-label-warning d-inline-flex align-items-center py-1 px-2">
                        <i class="bx {{ $roleIcon }} me-1"></i> {{ $user->getActiveRoleLabel() }}
                    </span>
                </li>
                @endif

                <!-- Avatar User Profile Dropdown -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                        <div class="avatar avatar-online">
                            <span class="avatar-initial rounded-circle bg-label-primary">
                                {{ strtoupper(substr($user->nama ?? 'U', 0, 2)) }}
                            </span>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width: 220px;">
                        <li>
                            <div class="dropdown-item py-2">
                                <h6 class="mb-1 text-dark">{{ $user->nama_gelar ?? $user->nama }}</h6>
                                <div class="d-flex flex-wrap gap-1 mt-1">
                                    @foreach($user->getRoleNames() as $rn)
                                        <span class="badge {{ $rn === 'admin' ? 'bg-danger' : ($rn === 'pengurus' ? 'bg-info' : ($rn === 'guru' ? 'bg-primary' : 'bg-success')) }} text-uppercase" style="font-size: 0.65rem;">
                                            {{ $rn }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </li>
                        <li><div class="dropdown-divider my-1"></div></li>
                        <li>
                            <a class="dropdown-item py-2 {{ request()->is('profile*') ? 'active bg-label-primary text-primary fw-bold' : '' }}" href="{{ route('profile.edit') }}">
                                <i class="bx bx-user me-2 text-primary"></i> Profil & Akun Saya
                            </a>
                        </li>
                        <li><div class="dropdown-divider my-1"></div></li>
                        <li>
                            <form method="POST" action="/logout">
                                @csrf
                                <button type="submit" class="dropdown-item border-0 bg-transparent text-danger">
                                    <i class="bx bx-power-off me-2"></i> Keluar (Log Out)
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            @endauth
        </ul>
    </div>
</nav>
