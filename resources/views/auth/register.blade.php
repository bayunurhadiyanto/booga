<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    
    <style>
        body {
            background: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .card {
            width: 400px;
            max-width: 100%;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .logo {
            text-align: center;
            margin-bottom: 25px;
        }
        .logo img {
            height: 60px;
            max-width: 100%;
        }
        .input-box {
            margin-bottom: 20px;
        }
        .input-box label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        .input-box input {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
        }
        .icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #777;
        }
        .password-container {
            position: relative;
        }
        .show-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #777;
            cursor: pointer;
            padding: 5px;
        }
        .register-btn {
            width: 100%;
            padding: 14px;
            background: black;
            color: white;
            border: none;
            border-radius: 15px;
            font-weight: bold;
            font-size: 16px;
            margin-top: 10px;
            cursor: pointer;
            transition: transform 0.3s;
        }
        .register-btn:hover {
            transform: translateY(-3px);
        }
        .login {
            text-align: center;
            margin-top: 20px;
        }
        .login a {
            color: black;
            font-weight: bold;
            text-decoration: none;
        }
        
        /* Responsive styles */
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            .card {
                padding: 25px 20px;
                width: 100%;
            }
            .logo img {
                height: 50px;
            }
            .input-box input {
                padding: 12px 12px 12px 40px;
                font-size: 15px;
            }
            .icon {
                left: 12px;
            }
            .show-password {
                right: 12px;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            .card {
                padding: 20px 15px;
                border-radius: 12px;
            }
            .logo img {
                height: 45px;
            }
            .logo {
                margin-bottom: 20px;
            }
            .input-box {
                margin-bottom: 15px;
            }
            .input-box input {
                padding: 10px 10px 10px 40px;
                font-size: 14px;
            }
            .icon {
                left: 10px;
                font-size: 14px;
            }
            .register-btn {
                padding: 12px;
                font-size: 15px;
            }
            .login {
                font-size: 14px;
            }
        }
        
        @media (max-width: 360px) {
            .card {
                padding: 15px 12px;
            }
            .logo img {
                height: 40px;
            }
            .input-box input {
                padding: 8px 8px 8px 35px;
            }
            .icon {
                left: 8px;
                font-size: 13px;
            }
        }
    </style>
</head>

<body>
<div class="card">
    <div class="logo">
        <img src="{{ asset('images/logo.png') }}" alt="Logo">
    </div>

    @if ($errors->any())
        <div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:5px;margin-bottom:15px;">
            <ul style="margin:0;padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:10px;border-radius:5px;margin-bottom:15px;">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('register.post') }}">
        @csrf

        <div class="input-box">
            <label>Name</label>
            <div style="position:relative;">
                <i class="fas fa-user icon"></i>
                <input type="text" name="name" placeholder="Enter your name"
                       value="{{ old('name') }}" required>
            </div>
        </div>

        <div class="input-box">
            <label>Email</label>
            <div style="position:relative;">
                <i class="fas fa-envelope icon"></i>
                <input type="email" name="email" placeholder="Enter your email"
                       value="{{ old('email') }}" required>
            </div>
        </div>

        <div class="input-box">
            <label>Password</label>
            <div class="password-container">
                <i class="fas fa-lock icon"></i>
                <input type="password" id="password" name="password"
                       placeholder="Enter your password" required>
                <button type="button" class="show-password" onclick="togglePassword('password', this)">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        <div class="input-box">
            <label>Confirm Password</label>
            <div class="password-container">
                <i class="fas fa-lock icon"></i>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       placeholder="Re-enter your password" required>
                <button type="button" class="show-password" onclick="togglePassword('password_confirmation', this)">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        <button class="register-btn">
            REGISTER
        </button>

        <div class="login">
            Already have an account?
            <a href="{{ route('login') }}">Login here</a>
        </div>
    </form>
</div>

<script>
    function togglePassword(id, btn) {
        const input = document.getElementById(id);
        const icon = btn.querySelector('i');
        const show = input.type === 'password';

        input.type = show ? 'text' : 'password';
        icon.classList.toggle('fa-eye', !show);
        icon.classList.toggle('fa-eye-slash', show);
    }

    setTimeout(() => {
        document.querySelectorAll(
            '[style*="background:#f8d7da"],[style*="background:#d4edda"]'
        ).forEach(el => el.style.display = 'none');
    }, 5000);
</script>
</body>
</html>