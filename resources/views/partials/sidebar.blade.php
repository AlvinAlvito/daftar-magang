<nav>
    <div class="logo-name">
        <div class="logo-image">
            <img src="/images/logo.png" alt="">
        </div>
        <span class="logo_name">
            @if (session('role'))
                {{ ucfirst(session('role')) }}
            @else
                Dashboard
            @endif
        </span>
    </div>

    <div class="menu-items">
        <ul class="nav-links">

            {{-- ================= ADMIN ================= --}}
            @if (session('is_admin'))
                <li>
                    <a href="{{ route('admin.index') }}" class="{{ Request::is('admin') ? 'active' : '' }}">
                        <i class="uil uil-estate"></i>
                        <span class="link-name">Beranda</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.feedback.index') }}"
                        class="{{ Request::is('admin/feedback') ? 'active' : '' }}">
                        <i class="uil uil-comments"></i>
                        <span class="link-name">Kelola Feedback</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.index') }}#pendaftar"
                        class="{{ Request::is('admin/pendaftar') ? 'active' : '' }}">
                        <i class="uil uil-users-alt"></i>
                        <span class="link-name">Data Pendaftar</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.index') }}#profil"
                        class="{{ Request::is('admin/profil') ? 'active' : '' }}">
                        <i class="uil uil-user"></i>
                        <span class="link-name">Profil Admin</span>
                    </a>
                </li>
            @endif


            {{-- ================= USER ================= --}}
            @if (session('is_user'))
                <li>
                    <a href="{{ route('user.index') }}" class="{{ Request::is('user') ? 'active' : '' }}">
                        <i class="uil uil-estate"></i>
                        <span class="link-name">Dashboard</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('user.apply.form') }}" class="{{ Request::is('user/apply') ? 'active' : '' }}">
                        <i class="uil uil-file-plus-alt"></i>
                        <span class="link-name">Pengajuan </span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('user.feedback.form') }}"
                        class="{{ Request::is('user/feedback') ? 'active' : '' }}">
                        <i class="uil uil-comment-lines"></i>
                        <span class="link-name">Feedback</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('user.profile') }}" class="{{ Request::is('user/profile') ? 'active' : '' }}">
                        <i class="uil uil-user"></i>
                        <span class="link-name">Profil</span>
                    </a>
                </li>
            @endif


            {{-- ================= Tamu (belum login) ================= --}}
            @if (!session('is_admin') && !session('is_user'))
                <li>
                    <a href="{{ route('index') }}" class="{{ Request::is('/') ? 'active' : '' }}">
                        <i class="uil uil-home-alt"></i>
                        <span class="link-name">Beranda</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('login') }}" class="{{ Request::is('login') ? 'active' : '' }}">
                        <i class="uil uil-signin"></i>
                        <span class="link-name">Login</span>
                    </a>
                </li>
            @endif

        </ul>

        {{-- ================= FOOTER (Logout & Mode) ================= --}}
        <ul class="logout-mode">
            @if (session('is_admin') || session('is_user'))
                <li>
                    <a href="{{ route('logout') }}">
                        <i class="uil uil-signout"></i>
                        <span class="link-name">Logout</span>
                    </a>
                </li>
            @endif

            <li class="mode">
                <a href="#">
                    <i class="uil uil-moon"></i>
                    <span class="link-name">Dark Mode</span>
                </a>
                <div class="mode-toggle">
                    <span class="switch"></span>
                </div>
            </li>
        </ul>
    </div>
</nav>
