<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="robots" content="noindex, nofollow, noarchive">
    <meta name="googlebot" content="noindex, nofollow">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="icon" type="image/png" href="{{ asset('logolv.png') }}">
    
    <title>Client Dashboard | LokaVira</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    @include('layouts.section') 
</head>
<body>

    @include('layouts.header')

    <main>
        <div class="container-fluid px-md-4">
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- 1. SCRIPT ANTI-INTIP (Mencegah Klik Kanan & Inspect Element) --}}
    <script>
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = function(e) {
            if (e.keyCode == 123 || 
               (e.ctrlKey && e.shiftKey && (e.keyCode == 73 || e.keyCode == 74 || e.keyCode == 67)) || 
               (e.ctrlKey && e.keyCode == 85)) {
                return false;
            }
        };
    </script>

    {{-- 2. Script Navigasi Sidebar --}}
    <script>
        const btnToggle = document.getElementById('sidebarToggle');
        const overlay = document.getElementById('sidebarOverlay');
        const body = document.body;
        const sidebarLinks = document.querySelectorAll('.sidebar-menu a');

        btnToggle.addEventListener('click', function() {
            if (window.innerWidth >= 992) {
                body.classList.toggle('sidebar-closed');
            } else {
                body.classList.toggle('sidebar-open');
                overlay.style.display = body.classList.contains('sidebar-open') ? 'block' : 'none';
            }
        });

        overlay.addEventListener('click', closeSidebarMobile);

        sidebarLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 992) closeSidebarMobile();
            });
        });

        function closeSidebarMobile() {
            body.classList.remove('sidebar-open');
            overlay.style.display = 'none';
        }

        window.addEventListener('resize', function() {
            if (window.innerWidth >= 992) {
                overlay.style.display = 'none';
                body.classList.remove('sidebar-open');
            }
        });
    </script>

    {{-- 3. Script Ganti Password --}}
    <script>
    function showResetPasswordModal() {
        Swal.fire({
            title: 'Ganti Password',
            html: `
                <div class="text-start">
                    <label class="small fw-bold text-muted mb-2">PASSWORD BARU</label>
                    <input type="password" id="new_password" class="form-control mb-2" 
                           style="border-radius: 10px; padding: 12px;" placeholder="Minimal 6 karakter">
                    
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" id="show-pw-check" onchange="togglePwView()">
                        <label class="form-check-label small fw-bold text-muted" for="show-pw-check" style="cursor: pointer;">
                            Tampilkan Password
                        </label>
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Simpan Password',
            confirmButtonColor: '#0089a1',
            cancelButtonText: 'Batal',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                const newPassword = document.getElementById('new_password').value;
                if (!newPassword || newPassword.length < 6) {
                    Swal.showValidationMessage('Password minimal 6 karakter');
                    return false;
                }
                return fetch("{{ route('user.password.update') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ new_password: newPassword })
                })
                .then(response => {
                    if (!response.ok) throw new Error('Terjadi kesalahan server');
                    return response.json();
                })
                .catch(error => {
                    Swal.showValidationMessage(`Gagal: ${error.message}`);
                });
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Password diubah. Sesi akan diakhiri, harap login kembali.',
                    confirmButtonColor: '#0089a1',
                }).then(() => {
                    window.location.href = "{{ route('login') }}";
                });
            }
        });
    }

    function togglePwView() {
        const pwInput = document.getElementById('new_password');
        const check = document.getElementById('show-pw-check');
        if (pwInput) {
            pwInput.type = check.checked ? 'text' : 'password';
        }
    }
    </script>
</body>
</html>