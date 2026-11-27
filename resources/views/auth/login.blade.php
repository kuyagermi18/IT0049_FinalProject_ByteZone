
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | BYTEZONE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            background: #080d1b;
            color: #fff;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
            background:
                linear-gradient(115deg, rgba(5,10,24,.94), rgba(8,17,39,.82)),
                url('https://images.unsplash.com/photo-1593640408182-31c70c8268f5?auto=format&fit=crop&w=2000&q=85');
            background-size: cover;
            background-position: center;
        }

        .login-container {
            width: 100%;
            max-width: 1080px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 22px;
            background: rgba(12,19,39,.94);
            box-shadow: 0 30px 90px rgba(0,0,0,.5);
        }

        .login-showcase {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 45px;
            min-height: 620px;
            background:
                linear-gradient(180deg, rgba(7,13,29,.42), rgba(7,13,29,.96)),
                url('https://images.unsplash.com/photo-1546435770-a3e426bf472b?auto=format&fit=crop&w=1400&q=85');
            background-size: cover;
            background-position: center;
        }

        .showcase-brand img {
            width: 100%;
            max-width: 290px;
            height: 135px;
            object-fit: contain;
            object-position: left center;
        }

        .showcase-content {
            position: relative;
            z-index: 1;
        }

        .showcase-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border: 1px solid rgba(76,132,255,.35);
            border-radius: 30px;
            background: rgba(47,100,220,.15);
            color: #a9c2ff;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .showcase-content h1 {
            max-width: 480px;
            margin: 20px 0 15px;
            font-size: clamp(32px, 4vw, 48px);
            line-height: 1.12;
            font-weight: 900;
            letter-spacing: -2px;
        }

        .showcase-content h1 span { color: #5c8cff; }

        .showcase-content p {
            max-width: 410px;
            color: #b9c4dc;
            font-size: 13px;
            line-height: 1.9;
        }

        .showcase-footer {
            color: #8793ad;
            font-size: 10px;
            letter-spacing: 1.5px;
        }

        .login-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px;
            background: #10182d;
        }

        .login-form-wrapper { width: 100%; max-width: 360px; }

        .mobile-brand {
            display: none;
            text-align: center;
            margin-bottom: 30px;
        }

        .mobile-brand img {
            width: 100%;
            max-width: 250px;
            height: 110px;
            object-fit: contain;
        }

        .login-heading { margin-bottom: 32px; }

        .login-heading .eyebrow {
            color: #6e9aff;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .login-heading h2 {
            margin: 12px 0 8px;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .login-heading p {
            color: #8995ad;
            font-size: 12px;
            line-height: 1.7;
        }

        .form-label {
            margin-bottom: 9px;
            color: #dce3f3;
            font-size: 11px;
            font-weight: 700;
        }

        .login-input {
            min-height: 49px;
            padding: 12px 15px;
            border: 1px solid #293550;
            border-radius: 9px;
            background: #151f37;
            color: #fff;
            font-size: 12px;
        }

        .login-input::placeholder { color: #697792; }

        .login-input:focus {
            border-color: #5686ff;
            background: #151f37;
            color: #fff;
            box-shadow: 0 0 0 3px rgba(71,118,255,.13);
        }

        .input-group .login-input { border-right: 0; }

        .password-toggle {
            border: 1px solid #293550;
            border-left: 0;
            border-radius: 0 9px 9px 0;
            background: #151f37;
            color: #8c9ab6;
        }

        .password-toggle:hover {
            background: #1b2947;
            color: #fff;
        }

        .login-button {
            min-height: 49px;
            border: 0;
            border-radius: 9px;
            background: linear-gradient(100deg, #4776ff, #2860e8);
            color: #fff;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .3px;
            box-shadow: 0 8px 22px rgba(50,99,235,.22);
            transition: .2s;
        }

        .login-button:hover {
            background: linear-gradient(100deg, #5c88ff, #3970f5);
            color: #fff;
            transform: translateY(-1px);
        }

        .login-security {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 25px;
            color: #77849e;
            font-size: 10px;
        }

        .login-security i { color: #5e91ff; }

        .login-copyright {
            margin-top: 35px;
            color: #65718a;
            font-size: 10px;
            text-align: center;
        }

        @media (max-width: 850px) {
            .login-container {
                max-width: 520px;
                min-height: auto;
                grid-template-columns: 1fr;
            }

            .login-showcase { display: none; }
            .login-panel { padding: 45px 30px; }
            .mobile-brand { display: block; }
        }

        @media (max-width: 480px) {
            .login-page { padding: 15px; }
            .login-container { border-radius: 16px; }
            .login-panel { padding: 35px 23px; }
        }
    </style>
</head>

<body>
<div class="login-page">
    <div class="login-container">

        <section class="login-showcase">
            <div class="showcase-brand">
                <img src="{{ asset('images/bytezone-logo.png') }}" alt="BYTEZONE Logo">
            </div>

            <div class="showcase-content">
                <div class="showcase-tag">
                    <i class="bi bi-cpu"></i>
                    Computer Shop Management System
                </div>

                <h1>Powering Your Store. <span>One Transaction at a Time.</span></h1>

                <p>
                    Manage your products, customers, staff, inventory, and sales
                    through one centralized point-of-sale platform.
                </p>
            </div>

            <div class="showcase-footer">
                BYTEZONE &copy; {{ date('Y') }} — BUILT FOR BETTER STORE MANAGEMENT
            </div>
        </section>

        <section class="login-panel">
            <div class="login-form-wrapper">

                <div class="mobile-brand">
                    <img src="{{ asset('images/bytezone-logo.png') }}" alt="BYTEZONE Logo">
                </div>

                <div class="login-heading">
                    <div class="eyebrow">Welcome Back</div>
                    <h2>Sign in to BYTEZONE</h2>
                    <p>Enter your staff credentials to access the management system.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger py-2" style="font-size:12px;">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="username" class="form-label">USERNAME</label>
                        <input
                            type="text"
                            name="username"
                            id="username"
                            class="form-control login-input"
                            value="{{ old('username') }}"
                            placeholder="Enter your username"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">PASSWORD</label>

                        <div class="input-group">
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control login-input"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required
                            >

                            <button class="btn password-toggle" type="button" id="togglePassword">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn login-button w-100">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        SIGN IN TO YOUR ACCOUNT
                    </button>
                </form>

                <div class="login-security">
                    <i class="bi bi-shield-lock-fill"></i>
                    Secure staff authentication
                </div>

                <div class="login-copyright">
                    &copy; {{ date('Y') }} BYTEZONE. All rights reserved.
                </div>

            </div>
        </section>

    </div>
</div>

<script>
document.getElementById('togglePassword').addEventListener('click', function () {
    const password = document.getElementById('password');
    const icon = this.querySelector('i');

    if (password.type === 'password') {
        password.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        password.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
});
</script>

</body>
</html>
