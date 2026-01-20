<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="icon" href={{asset('images/wellnest-logo-1.png')}} type="image/gif" sizes="20x20">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href={{asset('css/bootstrap.min.css')}} >
    <link href={{asset('css/exhibitor/login.css')}} rel="stylesheet" />
</head>
<body>
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <div >
        <section class="bg">
            <div class="container d-flex flex-column justify-content-center align-items-center min-vh-100">
                <div class="login-box text-center">
                    <div class="logo mb-4">
                        <img src={{asset('images/wellnest-logo-1.png')}} width="50%" alt="Wellnest Festival Logo">
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                            <div class="mb-3 text-start">
                                <label for="activity" class="form-label">Select Active Booth/Activity:</label>
                                <select class="form-control" id="activity_id" name="activity_id">
                                    <option value="">-- Select Activity --</option>
                                    @foreach(\App\Models\Activity::all() as $activity)
                                        <option value="{{ $activity->id }}">{{ $activity->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        <div class="mb-3 text-start">
                            <label for="email" class="form-label">{{ __('Email') }}</label>
                            <input id="email" type="text" class="form-control" type="email" name="email" placeholder="Enter Email" autofocus autocomplete="username">
                        </div>

                        <div class="mb-3 text-start">
                            <label for="password" class="form-label">{{ __('Password') }}</label>
                            <input id="password" type="password" class="form-control" name="password" placeholder="Enter Password" required>
                        </div>

                        <div class="btn-container mt-3">
                            <button type="submit" id="btnLogin" class="btn btn-login w-100">{{ __('Login') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.querySelector('form').addEventListener('submit', function(e) {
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


