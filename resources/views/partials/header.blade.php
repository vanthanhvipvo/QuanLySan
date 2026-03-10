<header class="site-header">
    <div class="container-fluid d-flex align-items-center justify-content-between position-relative">

        {{-- LEFT: logo above, hotline below --}}
        <div class="header-left d-flex flex-column align-items-start">
            <div class="logo-wrap mb-1">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('img2/logo.png') }}" alt="Logo" class="site-logo">
                </a>
            </div>

            <div class="hotline small">
                Hotline: <strong>{{ setting('hotline') }}</strong>
            </div>
        </div>


        {{-- CENTER: title, centered visually --}}
        <div class="header-center">
            <h1 class="site-title">Hệ thống cho thuê sân Pickleball</h1>
        </div>

        {{-- RIGHT: avatar (only when logged in) or login button --}}
        <div class="header-right d-flex align-items-center justify-content-end">
            @guest
                <a href="{{ route('login') }}" class="btn btn-login">Đăng nhập</a>
            @else
                <div class="dropdown" tabindex="0">
                    @php
                        $avatarSrc = asset('default-avatar.png');
                        if (Auth::user() && Auth::user()->image) {
                            $imgName = Auth::user()->image;
                            if (file_exists(public_path('img/' . $imgName))) {
                                $avatarSrc = asset('img/' . $imgName);
                            } elseif (file_exists(storage_path('app/public/anhdaidien/' . $imgName))) {
                                $avatarSrc = asset('storage/anhdaidien/' . $imgName);
                            }
                        }
                    @endphp
                    <button class="avatar-btn" id="userMenu" type="button" aria-haspopup="true" aria-label="User menu">
                        <img src="{{ $avatarSrc }}" alt="Avatar" class="avatar-img">
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow mt-2" aria-labelledby="userMenu">
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="{{ route('account.index') }}">
                                {{-- user icon --}}
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="#0b7285" stroke-width="1.6" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true" focusable="false">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <span class="ms-2">Tài khoản</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="{{ route('lichsudat') }}">
                                {{-- user icon --}}
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M3 3v5h5"></path>
                                    <path d="M3.05 13a9 9 0 1 0 2.13-5.36"></path>
                                    <path d="M12 7v5l4 2"></path>
                                </svg>
                                <span class="ms-2">Lịch sử đặt</span>
                            </a>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="dropdown-item d-flex align-items-center text-danger" type="submit">
                                    {{-- logout icon --}}
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                        viewBox="0 0 24 24" fill="none" stroke="#d63333" stroke-width="1.6"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                        <polyline points="16 17 21 12 16 7"></polyline>
                                        <line x1="21" y1="12" x2="9" y2="12"></line>
                                    </svg>
                                    <span class="ms-2">Đăng xuất</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endguest
        </div>

    </div>
</header>
