@extends('layouts.app')

@section('title', 'Tài khoản của tôi')

@section('content')
    <div class="acc-wrapper">
        <h2 class="acc-title">Tài khoản của {{ Auth::user()->name }}</h2>

        <div class="acc-card">
            <div class="acc-card-body">

                @if (session('success'))
                    <div class="acc-alert-success">{{ session('success') }}</div>
                @endif

                <div class="acc-layout">
                    {{-- AVATAR --}}
                    <div class="acc-avatar-section">
                        <img id="acc-avatar-img"
                            src="{{ Auth::user()->image ? (file_exists(public_path('img/' . Auth::user()->image)) ? asset('img/' . Auth::user()->image) : asset('storage/anhdaidien/' . Auth::user()->image)) : asset('img/anh1.png') }}"
                            class="acc-avatar-img" alt="Avatar">

                        {{-- PICKER --}}
                        <div id="acc-avatar-picker" class="acc-avatar-picker hidden">
                            <div class="acc-avatar-grid">
                                @php
                                    $imgs = glob(public_path('img') . '/*.png');
                                @endphp
                                @foreach ($imgs as $img)
                                    <img src="{{ asset('img/' . basename($img)) }}" data-avatar="{{ basename($img) }}"
                                        class="acc-picker-img">
                                @endforeach
                            </div>

                            <div class="acc-picker-actions">
                                <button type="button" id="acc-picker-cancel">Hủy</button>
                                <button type="button" id="acc-picker-save" disabled>Lưu</button>
                            </div>
                        </div>

                        <div class="acc-btn-group">
                            <button id="acc-btn-edit">Đổi avatar</button>
                            <button id="acc-btn-advanced" class="btn-advanced">Sửa thông tin</button>
                            <button id="acc-btn-save" class="hidden">Lưu</button>
                            <button id="acc-btn-cancel" class="hidden">Hủy</button>
                        </div>
                    </div>

                    {{-- FORM --}}
                    <div class="acc-form-section">
                        <form id="acc-form" method="POST" action="{{ route('account.update') }}">
                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="selected_avatar" id="acc-selected-avatar"> <input type="hidden"
                                name="name" id="hidden-name" value="{{ Auth::user()->name }}">
                            <input type="hidden" name="email" id="hidden-email" value="{{ Auth::user()->email }}">
                            <input type="hidden" name="phone" id="hidden-phone" value="{{ Auth::user()->phone ?? '' }}">

                            <label>Họ tên</label>
                            <input id="acc-name" name="name" value="{{ Auth::user()->name }}" disabled>

                            <label>Điện thoại</label>
                            <input id="acc-phone" name="phone" value="{{ Auth::user()->phone }}" disabled>

                            <!-- Advanced edit fields (hidden until "Sửa tiếp" is clicked) -->
                            <div id="acc-advanced-fields" class="hidden mt-2">
                                <label>Mật khẩu mới (để trống nếu không đổi)</label>
                                <input id="acc-password" name="password" type="password" disabled>

                                <label>Xác nhận mật khẩu</label>
                                <input id="acc-password-confirm" name="password_confirmation" type="password" disabled>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- CSS --}}
    <style>
        .acc-wrapper {
            max-width: 1000px;
            margin: auto;
            padding: 30px
        }

        .acc-title {
            font-size: 26px;
            font-weight: 700
        }

        .acc-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .08)
        }

        .acc-card-body {
            padding: 30px
        }

        .acc-layout {
            display: flex;
            gap: 40px
        }

        .acc-avatar-section {
            width: 280px;
            text-align: center;
            position: relative
        }

        .acc-avatar-img {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            object-fit: cover;
            cursor: pointer;
            border: 4px solid #0d6efd
        }

        .acc-avatar-picker {
            position: absolute;
            top: 180px;
            left: 50%;
            transform: translateX(-50%);
            width: 300px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .15);
            padding: 12px
        }

        .hidden {
            display: none
        }

        .acc-avatar-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px
        }

        .acc-picker-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
            cursor: pointer;
            border: 2px solid transparent
        }

        .acc-picker-img.selected {
            border-color: #0d6efd
        }

        .acc-picker-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 10px
        }

        .acc-picker-actions button {
            padding: 6px 14px;
            border: none;
            border-radius: 6px;
            font-weight: 600
        }

        .acc-btn-group {
            margin-top: 15px;
            display: flex;
            gap: 10px;
            justify-content: center
        }

        .acc-btn-group button {
            padding: 6px 16px;
            border-radius: 6px;
            border: none;
            font-weight: 600
        }

        #acc-btn-edit {
            background: #ffc107
        }

        #acc-btn-save {
            background: #0d6efd;
            color: #fff
        }

        #acc-btn-cancel {
            background: #6c757d;
            color: #fff
        }

        .acc-form-section {
            flex: 1
        }

        .acc-form-section label {
            display: block;
            margin-top: 12px;
            font-weight: 600
        }

        .acc-form-section input {
            width: 100%;
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc
        }
    </style>

    <!-- Toast for AJAX feedback -->
    <div id="acc-toast" class="acc-toast" role="status" aria-live="polite"><span id="acc-toast-msg"></span></div>

    {{-- JS --}}
    <script>
        (() => {
            const avatar = document.getElementById('acc-avatar-img');
            const picker = document.getElementById('acc-avatar-picker');
            const pickerImgs = document.querySelectorAll('.acc-picker-img');
            const savePicker = document.getElementById('acc-picker-save');
            const cancelPicker = document.getElementById('acc-picker-cancel');
            const selectedInput = document.getElementById('acc-selected-avatar');
            const form = document.getElementById('acc-form');

            const btnEdit = document.getElementById('acc-btn-edit');
            const btnAdvanced = document.getElementById('acc-btn-advanced');
            const btnSave = document.getElementById('acc-btn-save');
            const btnCancel = document.getElementById('acc-btn-cancel');

            let isEditing = false;
            let isAdvanced = false;
            let original = {
                name: document.getElementById('hidden-name').value,
                email: document.getElementById('hidden-email').value,
                phone: document.getElementById('hidden-phone').value,
                avatar: avatar.src
            };

            function syncHiddenFields() {
                document.getElementById('hidden-name').value = document.getElementById('acc-name').value;
                // Email is not editable; keep hidden email unchanged
                document.getElementById('hidden-phone').value = document.getElementById('acc-phone').value;
            }

            function showToast(msg, type = 'success') {
                const toast = document.getElementById('acc-toast');
                const msgEl = document.getElementById('acc-toast-msg');
                msgEl.textContent = msg;
                toast.className = 'acc-toast ' + (type === 'success' ? 'success' : 'error');
                toast.style.display = 'block';
                setTimeout(() => {
                    toast.style.display = 'none';
                }, 3000);
            }

            async function ajaxSubmit() {
                try {
                    savePicker.disabled = true;
                    btnSave.classList.add('disabled');

                    const url = form.action;
                    const token = form.querySelector('input[name="_token"]').value;
                    const formData = new FormData(form);

                    const res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': token,
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-HTTP-Method-Override': 'PATCH'
                        },
                        body: formData,
                        credentials: 'same-origin'
                    });

                    const json = await res.json().catch(() => ({}));

                    if (res.ok) {
                        // success
                        showToast(json.message || 'Lưu thành công.', 'success');

                        // update original values
                        original.name = document.getElementById('acc-name').value;
                        original.phone = document.getElementById('acc-phone').value;
                        original.avatar = avatar.src;

                        // hide picker and reset selection
                        picker.classList.add('hidden');
                        pickerImgs.forEach(i => i.classList.remove('selected'));
                        savePicker.disabled = true;

                        // if this was the main save, exit edit mode
                        if (isEditing) {
                            isEditing = false;
                            btnEdit.classList.remove('hidden');
                            btnSave.classList.add('hidden');
                            btnCancel.classList.add('hidden');
                            document.getElementById('acc-name').disabled = true;
                            document.getElementById('acc-phone').disabled = true;
                        }

                        return true;
                    }

                    // handle validation errors or other failures
                    let message = json.message || 'Có lỗi xảy ra.';
                    if (json.errors) {
                        const first = Object.values(json.errors)[0];
                        if (Array.isArray(first)) message = first[0];
                    }
                    showToast(message, 'error');
                    return false;
                } catch (err) {
                    showToast('Lỗi kết nối. Vui lòng thử lại.', 'error');
                    return false;
                } finally {
                    savePicker.disabled = false;
                    btnSave.classList.remove('disabled');
                }
            }

            btnEdit.onclick = () => {
                isEditing = true;
                isAdvanced = false;
                btnEdit.classList.add('hidden');
                btnAdvanced.classList.remove('hidden');
                btnSave.classList.remove('hidden');
                btnCancel.classList.remove('hidden');
                document.getElementById('acc-name').disabled = false;
                document.getElementById('acc-phone').disabled = false;
            };

            // advanced edit: reveal email and password fields and enable them
            btnAdvanced.onclick = () => {
                isEditing = true;
                isAdvanced = true;
                btnEdit.classList.add('hidden');
                btnAdvanced.classList.add('hidden');
                btnSave.classList.remove('hidden');
                btnCancel.classList.remove('hidden');

                // show advanced fields
                document.getElementById('acc-advanced-fields').classList.remove('hidden');
                // enable fields
                document.getElementById('acc-password').disabled = false;
                document.getElementById('acc-password-confirm').disabled = false;
                document.getElementById('acc-name').disabled = false;
                document.getElementById('acc-phone').disabled = false;
            };

            btnCancel.onclick = () => {
                isEditing = false;
                isAdvanced = false;
                // restore originals
                document.getElementById('acc-name').value = original.name;
                document.getElementById('acc-phone').value = original.phone;
                avatar.src = original.avatar;
                selectedInput.value = '';
                // hide picker
                picker.classList.add('hidden');
                // toggle buttons
                btnEdit.classList.remove('hidden');
                btnAdvanced.classList.remove('hidden');
                btnSave.classList.add('hidden');
                btnCancel.classList.add('hidden');
                document.getElementById('acc-name').disabled = true;
                document.getElementById('acc-phone').disabled = true;
                // hide advanced fields and clear password inputs
                document.getElementById('acc-advanced-fields').classList.add('hidden');
                document.getElementById('acc-password').value = '';
                document.getElementById('acc-password-confirm').value = '';
                document.getElementById('acc-password').disabled = true;
                document.getElementById('acc-password-confirm').disabled = true;
                // clear selection UI
                pickerImgs.forEach(i => i.classList.remove('selected'));
                savePicker.disabled = true;
            };

            btnSave.onclick = async () => {
                syncHiddenFields();
                await ajaxSubmit();
            };

            avatar.onclick = () => {
                if (!isEditing) return;
                picker.classList.toggle('hidden');
            };

            pickerImgs.forEach(img => {
                img.onclick = () => {
                    pickerImgs.forEach(i => i.classList.remove('selected'));
                    img.classList.add('selected');
                    selectedInput.value = img.dataset.avatar;
                    avatar.src = img.src;
                    savePicker.disabled = false;
                }
            });

            savePicker.onclick = async () => {
                syncHiddenFields();
                await ajaxSubmit();
            };

            cancelPicker.onclick = () => picker.classList.add('hidden');
        })();
    </script>
@endsection
