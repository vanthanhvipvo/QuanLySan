<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel')</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- CSS --}}
    @vite(['resources/css/style.css', 'resources/css/admin.css'])

    @stack('styles')
</head>

<body class="admin-body">

    {{-- ===== HEADER ===== --}}
    <header class="admin-header">
        <div class="admin-header-left">
            <img src="https://static.vecteezy.com/system/resources/thumbnails/019/194/935/small/global-admin-icon-color-outline-vector.jpg" class="admin-avatar" alt="Admin">
            <span class="admin-name">
                {{ Auth::user()->name ?? 'Admin' }}
            </span>
        </div>

        <div class="admin-header-right">
            <a href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="admin-logout">
                Đăng xuất
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        </div>
    </header>

    {{-- ===== MAIN ===== --}}
    <div class="admin-container">

        {{-- ===== SIDEBAR ===== --}}
        <aside class="admin-sidebar">
            <ul class="admin-menu">
                <li>
                    <a href="{{ route('admin.dashboard') }}"
                        class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.loaisan.index') }}"
                        class="{{ request()->routeIs('admin.loaisan.*') ? 'active' : '' }}">
                        Quản lý loại sân
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.san.index') }}"
                        class="{{ request()->routeIs('admin.san.*') ? 'active' : '' }}">
                        Quản lý sân
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.datsan.index') }}"
                        class="{{ request()->routeIs('admin.dat-san.*') ? 'active' : '' }}">
                        Quản lý đặt sân
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.users.index') }}"
                        class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        Quản lý người dùng
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.news.index') }}"
                        class="{{ request()->routeIs('admin.news.*') ? 'active' : '' }}">
                        Quản lý tin
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.chat.index') }}"
                        class="{{ request()->routeIs('admin.chat.*') ? 'active' : '' }}">
                        Quản Chat
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.settings') }}"
                        class="{{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                        Cài đặt
                    </a>
                </li>
            </ul>
        </aside>

        {{-- ===== CONTENT ===== --}}
        <main class="admin-content">
            @yield('content')
        </main>

    </div>

    {{-- ===== FOOTER ===== --}}
    <footer class="admin-footer">
        © {{ date('Y') }} - Thuê sân Pickleball
    </footer>

    {{-- JS --}}
    @stack('scripts')
</body>

</html>
