@extends('layouts.app')

@section('title', 'Đặt sân')

@section('content')

    <style>
        .booking-container {
            max-width: 700px;
            margin: 0 auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        td {
            height: 35px;
        }


        .booking-title {
            text-align: center;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .booking-sub {
            text-align: center;
            font-size: 18px;
            color: #666;
            margin-bottom: 25px;
        }

        /* Form */
        .booking-container label {
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
        }

        .booking-container select,
        .booking-container input,
        .booking-container textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-bottom: 15px;
            font-size: 16px;
        }

        .price-box {
            padding: 12px;
            border-radius: 10px;
            background: #f1f8ff;
            margin-bottom: 15px;
            font-size: 17px;
            font-weight: 600;
            color: #0c63d4;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: #1f8cff;
            color: white;
            font-size: 18px;
            cursor: pointer;
            transition: 0.25s;
        }

        button:hover {
            background: #0b63c7;
        }
    </style>


    <div class="booking-container">

        <h1 class="booking-title">Đặt Sân Pickleball</h1>
        <p class="booking-sub">Chọn sân – Chọn giờ – Hoàn tất đặt sân dễ dàng</p>
        @if (session('success'))
            <div style="background:#d4edda; color:#155724; padding:12px; border-radius:10px; margin-bottom:15px;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="background:#f8d7da; color:#721c24; padding:12px; border-radius:10px; margin-bottom:15px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('booking.store') }}" method="POST" onsubmit="return validateBooking()">
            @csrf

            @auth
                <input type="hidden" name="ten_khach" value="{{ auth()->user()->name }}">
                <input type="hidden" name="so_dien_thoai" value="{{ auth()->user()->phone }}">
            @endauth

            {{-- CHỌN LOẠI SÂN --}}
            <label>Loại sân</label>
            <select id="courtType" name="idloaisan" required>
                <option value="">-- Chọn loại sân --</option>
                @foreach ($loaiSans as $loaiSan)
                    <option value="{{ $loaiSan->idloaisan }}" data-price="{{ $loaiSan->gia }}"
                        data-sans='@json($loaiSan->sans)'>
                        {{ $loaiSan->ten_san }} ({{ number_format($loaiSan->gia) }}đ/giờ)
                    </option>
                @endforeach
            </select>

            {{-- CHỌN SÂN --}}
            <input type="hidden" name="san_id" id="sanId">

            <div id="sanList" style="margin-bottom:20px;"></div>

            {{-- GIÁ --}}
            <div class="price-box" id="courtPrice">Giá sân: ---</div>

            {{-- NGÀY --}}
            <label>Ngày đặt</label>
            <input type="date" name="ngay_dat" id="bookingDate" required min="{{ date('Y-m-d') }}">

            <div id="timeTable" style="margin-top:20px;overflow-x:auto;"></div>


            {{-- GIỜ --}}

            <label>Giờ bắt đầu</label>
            <input type="time" name="gio_bat_dau" id="startTime">

            <label>Giờ kết thúc</label>
            <input type="time" name="gio_ket_thuc" id="endTime">

            {{-- GHI CHÚ --}}
            <label>Ghi chú</label>
            <textarea name="ghi_chu" rows="3" placeholder="Nhập ghi chú (nếu có)"></textarea>

            {{-- THÀNH TIỀN --}}
            <div class="price-box" id="totalPrice">Thành tiền: ---</div>

            @guest
                <a href="{{ route('login') }}">
                    <button type="button">Đăng nhập để đặt sân</button>
                </a>
            @else
                <button type="submit">Xác nhận đặt sân</button>
            @endguest

        </form>
    </div>






    <script>
        /*
    |--------------------------------------------------------------------------
    | SCRIPT 1
    |--------------------------------------------------------------------------
    | - Xử lý chọn loại sân
    | - Render danh sách sân
    | - Chọn sân
    | - Tính tổng tiền
    |--------------------------------------------------------------------------
    */

        const courtType = document.getElementById('courtType');
        const sanList = document.getElementById('sanList');
        const sanIdInput = document.getElementById('sanId');
        const courtPriceBox = document.getElementById('courtPrice');
        const totalPriceBox = document.getElementById('totalPrice');
        const startTimeInput = document.getElementById('startTime');
        const endTimeInput = document.getElementById('endTime');

        let selectedSanFromList = null;

        // Khi đổi loại sân
        courtType.addEventListener('change', function() {
            let option = this.options[this.selectedIndex];
            let price = option.dataset.price;
            let sans = option.dataset.sans;

            sanList.innerHTML = '';
            resetSelection();

            if (!sans) return;
            sans = JSON.parse(sans);

            courtPriceBox.innerText = `Giá sân: ${Number(price).toLocaleString()}đ / giờ`;

            let html = `
        <h3>Danh sách sân</h3>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:15px;">
    `;

            sans.forEach(san => {
                html += `
            <div onclick="selectSan(${san.id || san.idsan}, this)"
                style="border:2px solid #ddd;border-radius:12px;padding:10px;cursor:pointer;">
                <img src="${san.hinh_anh}"
                    style="width:100%;height:120px;object-fit:cover;border-radius:10px">
                <h4>${san.ten_san}</h4>
            </div>
        `;
            });

            html += '</div>';
            sanList.innerHTML = html;
        });

        // Chọn sân
        function selectSan(id, el) {
            selectedSanFromList = id; // 🔥 lưu sân đã chọn
            sanIdInput.value = id;

            resetSelection();

            document.querySelectorAll('#sanList div[onclick]').forEach(div => {
                div.style.border = '2px solid #ddd';
            });

            el.style.border = '2px solid #1f8cff';

            // 🔒 CHƯA CHỌN SÂN → KHÔNG CHO CHỌN NGÀY
            document.getElementById('bookingDate').disabled = false;
        }

        // Tính tiền
        function calculateTotal() {
            let price = courtType.options[courtType.selectedIndex]?.dataset.price;
            let start = startTimeInput.value;
            let end = endTimeInput.value;

            if (!price || !start || !end) return;

            let diff = (new Date(`2000-01-01 ${end}`) - new Date(`2000-01-01 ${start}`)) / 3600000;
            if (diff <= 0) return;

            totalPriceBox.innerText = `Thành tiền: ${(diff * price).toLocaleString()}đ`;
        }
    </script>


    <script>
        /*
    |--------------------------------------------------------------------------
    | SCRIPT 2
    |--------------------------------------------------------------------------
    | - Load lịch đặt theo ngày
    | - Render bảng giờ (5h–22h)
    | - Click chọn giờ
    | - Chỉ cho phép chọn giờ LIỀN KỀ
    | - Tự fill giờ bắt đầu / kết thúc
    |--------------------------------------------------------------------------
    */

        const OPEN_HOUR = 5;
        const CLOSE_HOUR = 22;

        let selectedSan = null;
        let selectedSlots = [];



        // Render bảng giờ
        function renderTimeTable(sans) {
            if (sans.length === 0) {
                document.getElementById('timeTable').innerHTML = '<p>Không có lịch đặt cho sân này.</p>';
                return;
            }

            let hours = [];
            for (let h = OPEN_HOUR; h < CLOSE_HOUR; h++) hours.push(h);

            let html = `
        <table border="1" style="width:100%;text-align:center">
            <tr>
                <th>Sân / Giờ</th>
                ${hours.map(h => `<th>${h}:00-${h+1}:00</th>`).join('')}
            </tr>
    `;

            sans.forEach(san => {
                html += `<tr><th>${san.ten_san}</th>`;

                hours.forEach(h => {
                    let booked = san.dat_sans.some(d => {
                        let start = parseInt(d.gio_bat_dau.split(':')[0]);
                        let end = parseInt(d.gio_ket_thuc.split(':')[0]);
                        return h >= start && h < end;
                    });

                    html += `
                <td
                    data-hour="${h}"
                    data-san="${san.id || san.idsan}"
                    data-booked="${booked}"
                    onclick="selectSlot(this)"
                    style="
                        background:${booked ? '#ff4d4d' : '#fff'};
                        cursor:${booked ? 'not-allowed' : 'pointer'};
                    ">
                    ${h}:00
                </td>
            `;
                });

                html += '</tr>';
            });

            html += '</table>';
            document.getElementById('timeTable').innerHTML = html;

        }

        // Click chọn giờ
        function selectSlot(cell) {
            if (cell.dataset.booked === "true") return;

            const hour = parseInt(cell.dataset.hour);
            const sanId = cell.dataset.san;

            // chỉ cho chọn 1 sân
            if (!selectedSan) selectedSan = sanId;
            if (selectedSan != sanId) return;

            // Cập nhật input san_id để khớp với sân đang chọn trên lịch
            sanIdInput.value = sanId;

            // Cập nhật highlight cho danh sách sân ở trên
            document.querySelectorAll('#sanList div[onclick]').forEach(div => {
                div.style.border = div.getAttribute('onclick').includes(`selectSan(${sanId},`) ?
                    '2px solid #1f8cff' :
                    '2px solid #ddd';
            });

            // ==========================
            // NẾU CLICK VÀO GIỜ ĐÃ CHỌN
            // ==========================
            if (selectedSlots.includes(hour)) {

                // cắt tất cả giờ >= hour
                selectedSlots = selectedSlots.filter(h => h < hour);

            } else {

                // ==========================
                // NẾU CHƯA CHỌN
                // ==========================
                if (selectedSlots.length === 0) {
                    selectedSlots.push(hour);
                } else {
                    let last = selectedSlots[selectedSlots.length - 1];

                    if (hour === last + 1) {
                        selectedSlots.push(hour);
                    } else {
                        alert("Chỉ được chọn các khung giờ liền kề!");
                        return;
                    }
                }
            }

            redrawTable(); // 🔥 QUAN TRỌNG
            fillTimeInputs();
        }

        // Highlight ô đã chọn
        function redrawTable() {
            document.querySelectorAll('#timeTable td').forEach(td => {

                // ô bị đặt → đỏ
                if (td.dataset.booked === "true") {
                    td.style.background = '#ff4d4d';
                    return;
                }

                // ô được chọn → xanh
                if (
                    td.dataset.san == selectedSan &&
                    selectedSlots.includes(parseInt(td.dataset.hour))
                ) {
                    td.style.background = '#4CAF50';
                } else {
                    // còn lại → trắng
                    td.style.background = '#fff';
                }
            });
        }


        // Fill giờ vào input
        function fillTimeInputs() {
            if (selectedSlots.length === 0) {
                startTimeInput.value = '';
                endTimeInput.value = '';
                calculateTotal();
                return;
            }

            let start = selectedSlots[0];
            let end = selectedSlots[selectedSlots.length - 1] + 1;

            startTimeInput.value = formatHour(start);
            endTimeInput.value = formatHour(end);

            calculateTotal();
        }

        // Reset chọn
        function resetSelection() {
            selectedSlots = [];
            selectedSan = null;

            startTimeInput.value = '';
            endTimeInput.value = '';

            document.querySelectorAll('td').forEach(td => {
                if (td.dataset.booked === "false") td.style.background = '#fff';
            });
        }

        // Format giờ
        function formatHour(h) {
            return (h < 10 ? '0' : '') + h + ':00';
        }

        // Validate submit
        function validateBooking() {
            if (!sanIdInput.value) {
                alert("Vui lòng chọn sân!");
                return false;
            }

            if (!selectedSlots.length) {
                alert("Vui lòng chọn khung giờ!");
                return false;
            }

            return true;
        }
        document.getElementById('bookingDate').addEventListener('change', function() {

            if (!sanIdInput.value) {
                alert('Vui lòng chọn sân trước');
                this.value = '';
                return;
            }

            fetch(`/lich-dat?date=${this.value}&san_id=${sanIdInput.value}`)
                .then(res => res.json())
                .then(renderTimeTable)
                .catch(() => alert('Không load được lịch sân'));
        });
    </script>


@endsection
