@extends('layouts.user')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container-fluid py-4 px-md-5">
    {{-- Header & Tombol Back --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('user.dashboard') }}" class="btn btn-white shadow-sm rounded-circle p-2" title="Kembali">
                <i class="bi bi-arrow-left fs-5 d-flex"></i>
            </a>
            <div>
                <h3 class="fw-bold text-dark mb-0">Pengaturan Profil</h3>
                <p class="text-muted small mb-0">Kelola informasi bisnis dan keamanan akun Anda.</p>
            </div>
        </div>
    </div>
<div class="row justify-content-center">
    {{-- Container diperkecil ke col-lg-7 agar lebih compact --}}
    <div class="col-lg-7 col-md-10">
        <div class="card border-0 shadow-lg" style="border-radius: 24px; overflow: hidden; background: linear-gradient(135deg, #0089a1 0%, #00a189 100%);">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
                    @csrf
                    
                    {{-- Header Profile (Logo & Info Dasar) --}}
                    <div class="d-flex align-items-center gap-4 mb-5">
                        <div class="position-relative">
                           <img src="{{ Auth::user()->logo ? 'https://adm.lokavira.id/public/storage/'.Auth::user()->logo : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->business_name).'&background=fff&color=0089a1' }}" 
                                 id="preview-logo" class="rounded-circle border border-4 border-white shadow-sm object-fit-cover" 
                                 style="width: 90px; height: 90px;">
                            <label for="logo-input" class="position-absolute bottom-0 end-0 bg-white text-dark rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="cursor: pointer; width: 28px; height: 28px;">
                                <i class="bi bi-camera-fill" style="font-size: 14px;"></i>
                            </label>
                            <input type="file" id="logo-input" name="logo" class="d-none" accept="image/*" onchange="previewImage(this)">
                        </div>
                        <div>
                            <h5 class="fw-bolder mb-0 text-white" style="letter-spacing: -0.5px;">{{ Auth::user()->business_name }}</h5>
                            <span class="badge bg-white bg-opacity-25 text-white fw-medium mt-1" style="font-size: 10px; border-radius: 6px;">ID AKUN: #{{ Auth::user()->id }}</span>
                        </div>
                    </div>

                    {{-- Grid Input --}}
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-white opacity-75 text-uppercase" style="font-size: 10px; letter-spacing: 1px;">Nama Bisnis</label>
                            <input type="text" name="business_name" class="form-control form-control-sm border-0" value="{{ $user->business_name }}" style="border-radius: 10px; background-color: rgba(255, 255, 255, 0.9); padding: 10px 15px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-white opacity-75 text-uppercase" style="font-size: 10px; letter-spacing: 1px;">Nama PIC</label>
                            <input type="text" name="representative_name" class="form-control form-control-sm border-0" value="{{ $user->representative_name }}" style="border-radius: 10px; background-color: rgba(255, 255, 255, 0.9); padding: 10px 15px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-white opacity-75 text-uppercase" style="font-size: 10px; letter-spacing: 1px;">Email</label>
                            <input type="email" name="email" class="form-control form-control-sm border-0" value="{{ $user->email }}" style="border-radius: 10px; background-color: rgba(255, 255, 255, 0.9); padding: 10px 15px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-white opacity-75 text-uppercase" style="font-size: 10px; letter-spacing: 1px;">WhatsApp</label>
                            <input type="text" name="phone_number" class="form-control form-control-sm border-0" value="{{ $user->phone_number }}" style="border-radius: 10px; background-color: rgba(255, 255, 255, 0.9); padding: 10px 15px;">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-white opacity-75 text-uppercase" style="font-size: 10px; letter-spacing: 1px;">Alamat</label>
                            <textarea name="address" class="form-control border-0" rows="2" style="border-radius: 10px; background-color: rgba(255, 255, 255, 0.9); padding: 10px 15px; font-size: 14px;">{{ $user->address }}</textarea>
                        </div>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="d-flex align-items-center justify-content-between mt-5 gap-2">
                        <button type="submit" class="btn btn-white fw-bold shadow-sm flex-grow-1" style="border-radius: 12px; padding: 12px; color: #0089a1; background: #fff; border: none;">
                            <i class="bi bi-check2-circle me-1"></i> Simpan
                        </button>
                        <button type="button" class="btn btn-dark fw-bold shadow-sm" style="border-radius: 12px; padding: 12px 20px; background-color: #000; border: none;" data-bs-toggle="modal" data-bs-target="#modalPassword">
                            <i class="bi bi-lock me-1"></i> Ganti Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>

{{-- MODAL GANTI PASSWORD --}}
<div class="modal fade" id="modalPassword" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Keamanan Akun</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('user.password.update') }}" method="POST" id="passwordForm">
                @csrf
                <div class="modal-body px-4 pb-4">
                    <p class="text-muted small mb-4">Pastikan password baru Anda kuat dan sulit ditebak.</p>
                    
                    {{-- Password Saat Ini --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Password Saat Ini</label>
                        <div class="input-group">
                            <input type="password" name="current_password" id="current_password" class="form-control bg-light border-0" required style="border-radius: 10px 0 0 10px;">
                            <button class="btn btn-light border-0" type="button" onclick="togglePassword('current_password', this)" style="border-radius: 0 10px 10px 0;">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Password Baru --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Password Baru</label>
                        <div class="input-group">
                            <input type="password" name="new_password" id="new_password" class="form-control bg-light border-0" required style="border-radius: 10px 0 0 10px;">
                            <button class="btn btn-light border-0" type="button" onclick="togglePassword('new_password', this)" style="border-radius: 0 10px 10px 0;">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Konfirmasi Password Baru --}}
                    <div class="mb-0">
                        <label class="form-label small fw-bold text-muted">Konfirmasi Password Baru</label>
                        <div class="input-group">
                            <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control bg-light border-0" required style="border-radius: 10px 0 0 10px;">
                            <button class="btn btn-light border-0" type="button" onclick="togglePassword('new_password_confirmation', this)" style="border-radius: 0 10px 10px 0;">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal" style="border-radius: 10px;">Batal</button>
                    <button type="submit" class="btn btn-dark fw-bold px-4 shadow-sm" style="border-radius: 10px; background-color: #000; border: none;">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Preview Image Logic
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-logo').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Toggle Password Visibility Logic
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        
        if (input.type === "password") {
            input.type = "text";
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = "password";
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }

    // SweetAlert Handling
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2500,
            borderRadius: '20px'
        });
    @endif

    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: "{{ $errors->first() }}",
            confirmButtonColor: '#000'
        });
    @endif
</script>

<style>
    .btn-white { background: white; border: 1px solid #eee; }
    .btn-white:hover { background: #f8fafc; }
    .form-control:focus {
        background-color: #fff !important;
        border-color: #0089a1 !important;
        box-shadow: 0 0 0 0.25rem rgba(0, 137, 161, 0.1);
    }
    .input-group .form-control:focus + .btn-light {
        background-color: #fff !important;
        border: 1px solid #0089a1 !important;
        border-left: none !important;
    }
    .object-fit-cover { object-fit: cover; }
    .modal-header .btn-close:focus { box-shadow: none; }
</style>
@endsection