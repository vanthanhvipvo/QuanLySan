<footer class="site-footer">
    <div class="footer-container">

        {{-- CỘT 1: LOGO + GIỚI THIỆU --}}
        <div class="footer-col">
            {{-- LOGO --}}
            @if (setting('logo'))
                <img src="{{ asset('storage/settings/' . setting('logo')) }}" class="footer-logo" alt="Logo">
            @endif

            {{-- MÔ TẢ --}}
            <p class="footer-desc">
                <b>Hệ thống cho thuê sân Pickleball uy tín – giá tốt.</b>
            </p>

            {{-- GIỜ MỞ CỬA --}}
            @if (setting('gio_mo_cua'))
                <p class="footer-time">
                    ⏰ Giờ mở cửa:
                    <strong>{{ setting('gio_mo_cua') }}</strong> mỗi ngày
                </p>
            @endif


        </div>


        {{-- CỘT 2: THÔNG TIN LIÊN HỆ --}}
        <div class="footer-col">
            <h4>Liên hệ</h4>

            @if (setting('hotline'))
                <p>📞 <strong>{{ setting('hotline') }}</strong></p>
            @endif

            @if (setting('dia_chi'))
                <p>📍 {{ setting('dia_chi') }}</p>
            @endif
            {{-- GOOGLE MAP --}}
            @if (setting('dia_chi'))
                <div class="footer-map">
                    <iframe src="https://www.google.com/maps?q={{ urlencode(setting('dia_chi')) }}&output=embed"
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            @endif

        </div>

        {{-- CỘT 3: MẠNG XÃ HỘI --}}
        <div class="footer-col">
            <h4>Kết nối</h4>

            @if (setting('facebook'))
                <a href="{{ setting('facebook') }}" target="_blank" class="social-link">
                    🌐 Facebook
                </a>
            @endif

            @if (setting('zalo'))
                <a href="https://zalo.me/{{ preg_replace('/\D/', '', setting('zalo')) }}" target="_blank"
                    class="social-link">
                    💬 Zalo
                </a>
            @endif
        </div>

    </div>

    <div class="footer-bottom">
        © {{ date('Y') }} – Thuê sân Pickleball
    </div>
</footer>
