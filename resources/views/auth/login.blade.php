<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Laundry Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #3B82F6;
            --primary-dark: #2563EB;
            --text-dark: #1F2937;
            --text-light: #6B7280;
            --bg-light: #F9FAFB;
            --border-color: #E5E7EB;
            --card-bg: #FFFFFF;
            --border-radius: 0.5rem;
            --transition: all 0.2s ease-in-out;
        }
        * { font-family: 'Inter', sans-serif; }
        body { background-color: var(--bg-light); }

        .login-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .login-form-side {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 2rem;
        }
        .login-branding-side {
            background: linear-gradient(160deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 3rem;
        }
        .login-branding-side .logo {
            font-size: 5rem;
            margin-bottom: 1.5rem;
            filter: drop-shadow(0 5px 15px rgba(0,0,0,0.2));
        }
        .login-branding-side h1 {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        .login-branding-side p {
            font-size: 1.1rem;
            max-width: 350px;
            opacity: 0.8;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
        }
        .login-header { margin-bottom: 2rem; }
        .login-title { font-size: 2rem; font-weight: 700; color: var(--text-dark); }
        .login-subtitle { color: var(--text-light); font-size: 1rem; }

        .form-label { font-weight: 600; color: var(--text-dark); }
        .form-control {
            border-radius: var(--border-radius);
            border-color: var(--border-color);
            padding: 0.75rem 1rem;
            font-size: 1rem;
        }
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-very-light, #EFF6FF);
        }
        .btn-login {
            background: var(--primary-color);
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: var(--border-radius);
            font-weight: 600;
            font-size: 1rem;
            transition: var(--transition);
            width: 100%;
        }
        .btn-login:hover { background: var(--primary-dark); }
        .alert { border-radius: var(--border-radius); border-width: 0 0 0 4px; }
        .alert-danger { background-color: #FEF2F2; border-color: #EF4444; color: #B91C1C; }

        @media (min-width: 992px) {
            .login-form-side { width: 50%; }
            .login-branding-side { width: 50%; }
        }
        @media (max-width: 991.98px) {
            .login-branding-side { display: none; }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-form-side">
            <div class="login-card">
                <div class="login-header">
                    <h2 class="login-title">Selamat Datang</h2>
                    <p class="login-subtitle">Silakan masuk untuk melanjutkan</p>
                </div>

                @if ($errors->has('loginError'))
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <div>{{ $errors->first('loginError') }}</div>
                    </div>
                @endif

                <form action="{{ url('/login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-login">Login</button>
                </form>
            </div>
        </div>
        <div class="login-branding-side">
            <div class="logo">🧺</div>
            <h1>Laundry Premium</h1>
            <p>Solusi manajemen laundry modern untuk bisnis Anda.</p>
        </div>
    </div>
</body>
</html>