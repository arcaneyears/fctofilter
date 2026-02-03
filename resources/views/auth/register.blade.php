<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .wrap { max-width: 440px; width: 100%; }

        .logo { text-align: center; margin-bottom: 30px; }

        .logo-icon {
            width: 70px; height: 70px;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            display: inline-flex;
            align-items: center; justify-content: center;
            margin-bottom: 16px;
        }
        .logo-icon i { font-size: 2rem; color: white; }
        .logo h1 { color: white; font-size: 1.8rem; font-weight: 700; }
        .logo p { color: rgba(255,255,255,0.7); margin-top: 4px; }

        .card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }

        /* Alert */
        .alert {
            background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b;
            padding: 12px 16px; border-radius: 10px; margin-bottom: 20px;
            font-size: 0.9rem; display: flex; align-items: center; gap: 8px;
        }
        .alert i { flex-shrink: 0; }

        /* Form group */
        .form-group { margin-bottom: 20px; }

        label { display:block; font-weight:600; color:#2d3748; margin-bottom:8px; font-size:0.9rem; }

        .input-wrap { position: relative; }

        .input-icon {
            position: absolute; left: 16px; top: 50%;
            transform: translateY(-50%); color: #a0aec0;
        }

        input {
            width: 100%; padding: 13px 16px 13px 45px;
            border: 2px solid #e2e8f0; border-radius: 10px;
            font-size: 1rem; font-family: inherit;
            background: #f8fafc; transition: all 0.2s;
        }

        input:focus {
            outline: none; border-color: #667eea; background: white;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }

        input.is-invalid { border-color: #ef4444; background: #fef2f2; }

        .field-error {
            color: #ef4444; font-size: 0.82rem; margin-top: 6px;
            display: flex; align-items: center; gap: 5px;
        }

        /* Button */
        .btn-submit {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white; border: none; border-radius: 12px;
            font-size: 1rem; font-weight: 600; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(102,126,234,0.4);
            margin-top: 8px;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102,126,234,0.6);
        }

        /* Footer */
        .card-footer {
            text-align: center; margin-top: 24px;
            padding-top: 20px; border-top: 1px solid #f1f5f9;
        }
        .card-footer p { color: #718096; font-size: 0.9rem; }
        .card-footer a { color: #667eea; text-decoration: none; font-weight: 600; }
        .card-footer a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="logo">
        <div class="logo-icon"><i class="fas fa-user-plus"></i></div>
        <h1>Регистрация</h1>
        <p>Создайте свой аккаунт</p>
    </div>

    <div class="card">
        @if ($errors->any())
            <div class="alert">
                <i class="fas fa-exclamation-circle"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="form-group">
                <label for="name">Имя</label>
                <div class="input-wrap">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" id="name" name="name"
                           value="{{ old('name') }}"
                           placeholder="Ваше имя" required
                           autocomplete="name"
                           class="{{ $errors->has('name') ? 'is-invalid' : '' }}">
                </div>
                @error('name')
                <div class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                @endError
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="your@email.com" required
                           autocomplete="email"
                           class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
                </div>
                @error('email')
                <div class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                @endError
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password">Пароль</label>
                <div class="input-wrap">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" id="password" name="password"
                           placeholder="••••••••" required
                           autocomplete="new-password"
                           class="{{ $errors->has('password') ? 'is-invalid' : '' }}">
                </div>
                @error('password')
                <div class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                @endError
            </div>

            <!-- Password Confirm -->
            <div class="form-group">
                <label for="password_confirmation">Повторите пароль</label>
                <div class="input-wrap">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           placeholder="••••••••" required autocomplete="new-password">
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-user-plus"></i> Зарегистрироваться
            </button>
        </form>

        <div class="card-footer">
            <p>Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p>
        </div>
    </div>
</div>
</body>
</html>
