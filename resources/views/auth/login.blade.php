<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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
                        <img src={{asset('images/wellnest-logo-1.png')}} width="75%" alt="halal_expo_logo">
                    </div>
                    
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
        
                        <div class="mb-3 text-start">
                            <label for="email" class="form-label">{{ __('EMAIL') }}</label>
                            <input id="email" type="text" class="form-control" type="email" name="email" placeholder="Enter Email" autofocus autocomplete="username">
                        </div>
        
                        <div class="mb-3 text-start">
                            <label for="password" class="form-label">{{ __('PASSWORD') }}</label>
                            <input id="password" type="password" class="form-control" name="password" placeholder="Enter Password" required>
                        </div>
        
                        <div class="btn-container mt-3">
                            <button type="submit" class="btn btn-login w-100">{{ __('LOGIN') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
</body>
</html>

    
