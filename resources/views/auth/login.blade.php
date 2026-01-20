<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="icon" href={{asset('images/wellnest-logo-1.png')}} type="image/gif" sizes="20x20">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href={{asset('css/bootstrap.min.css')}}>
    <link href={{asset('css/exhibitor/login.css')}} rel="stylesheet" />
</head>

<body>
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <div>
        <section class="bg">
            <div class="container d-flex flex-column justify-content-center align-items-center min-vh-100">
                <div class="login-box text-center">
                    <div class="logo mb-4">
                        <img src={{asset('images/wellnest-logo-1.png')}} width="50%" alt="Wellnest Festival Logo">
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3 text-start">
                            <label for="activity" class="form-label">Select Active Booth/Activity</label>
                            <select class="form-control" id="activity_id" name="activity_id">
                                <option value="">-Select Activity-</option>
                                @foreach(\App\Models\Activity::all() as $activity)
                                    <option value="{{ $activity->id }}">{{ $activity->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3 text-start">
                            <label for="email" class="form-label">{{ __('Email') }}</label>
                            <input id="email" type="text" class="form-control" type="email" name="email"
                                placeholder="Enter Email" autofocus autocomplete="username">
                        </div>
                        {{-- <div class="mb-3 text-start">
                            <label for="password" class="form-label">{{ __('Password') }}</label>
                            <input id="password" type="password" class="form-control" name="password"
                                placeholder="Enter Password" required>
                        </div> --}}
                        <div class="mb-3 text-start">
                            <label for="password" class="form-label">{{ __('Password') }}</label>
                            <div class="input-group" style="display: flex;">
                                <input id="password"
                                    type="text"
                                    class="form-control"
                                    name="password"
                                    placeholder="Enter Password"
                                    inputmode="text"
                                    autocomplete="current-password"
                                    style="-webkit-text-security: disc; flex: 1;"
                                    required>
                                <span class="my-auto input-group-text bg-transparent password-toggle"
                                    style="display: flex; height: fit-content; padding: 10px 20px; align-items: center; justify-content: center;">
                                    <i class="bi-eye"></i>
                                </span>
                            </div>
                        </div>
                        <div class="btn-container mt-3">
                            <button type="submit" id="btnLogin" class="btn btn-login w-100">{{ __('Login') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <style>
        /* Import Bootstrap Icons */
        @import url("https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css");

        /* Password toggle button styling */
        .password-toggle {
            cursor: pointer;
        }

        /* Only add letter spacing for password dots */
        /* input[style*="-webkit-text-security: disc"] {
            letter-spacing: 1px;
        } */

        /* For non-WebKit browsers */
        @supports not (-webkit-text-security: disc) {
            input[style*="-webkit-text-security: disc"] {
                -moz-text-security: disc;
                text-security: disc;
            }
        }

        /* Mobile-specific adjustments */
        @media (max-width: 768px) {
            .password-toggle {
                min-width: 44px;
                min-height: 44px;
            }
        }
    </style>

    <!-- Optional: Add this if you want the toggle to actually work -->
    <script>
        // Optional minimal JavaScript for toggle functionality
        document.addEventListener('DOMContentLoaded', function () {
            const toggleButton = document.querySelector('.password-toggle');
            const passwordInput = document.getElementById('password');

            if (toggleButton && passwordInput) {
                toggleButton.addEventListener('click', function () {
                    const icon = this.querySelector('i');

                    if (passwordInput.style.webkitTextSecurity === 'disc' ||
                        passwordInput.style.webkitTextSecurity === '') {
                        // Show password
                        passwordInput.style.webkitTextSecurity = 'none';
                        icon.className = 'bi-eye-slash';
                    } else {
                        // Hide password
                        passwordInput.style.webkitTextSecurity = 'disc';
                        icon.className = 'bi-eye';
                    }

                    // Keep focus on input for better UX
                    passwordInput.focus();
                });

                // Toggle on hover (optional)
                toggleButton.addEventListener('mouseenter', function () {
                    if (!passwordInput.matches(':focus')) {
                        passwordInput.style.webkitTextSecurity = 'none';
                        this.querySelector('i').className = 'bi-eye-slash';
                    }
                });

                toggleButton.addEventListener('mouseleave', function () {
                    if (!passwordInput.matches(':focus')) {
                        passwordInput.style.webkitTextSecurity = 'disc';
                        this.querySelector('i').className = 'bi-eye';
                    }
                });
            }
        });
    </script>
    <script>
        document.querySelector('form').addEventListener('submit', function (e) {
            const select = document.getElementById('activity_id');
            const activityId = select.value;
            const activityName = select.options[select.selectedIndex].text;

            // Validasi: Jika activity_id kosong, batalkan submit
            if (!activityId) {
                e.preventDefault(); // Menghentikan form dikirim ke server
                alert('Silakan pilih booth/kegiatan terlebih dahulu!');
                return false;
            }

            // Jika ada, simpan ke Local Storage
            localStorage.setItem('selected_activity_id', activityId);
            localStorage.setItem('selected_activity_name', activityName);
        });
    </script>
</body>

</html>
