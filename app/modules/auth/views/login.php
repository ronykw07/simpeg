<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Login - <?= e(APP_NAME) ?></title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport">

    <link rel="icon" href="<?= asset('kaiadmin/assets/img/kaiadmin/favicon.ico') ?>" type="image/x-icon">

    <script src="<?= asset('kaiadmin/assets/js/plugin/webfont/webfont.min.js') ?>"></script>
    <script>
        WebFont.load({
            google: { families: ['Public Sans:300,400,500,600,700'] },
            custom: {
                families: [
                    'Font Awesome 5 Solid',
                    'Font Awesome 5 Regular',
                    'Font Awesome 5 Brands',
                    'simple-line-icons'
                ],
                urls: ['<?= asset('kaiadmin/assets/css/fonts.min.css') ?>']
            },
            active: function () {
                sessionStorage.fonts = true;
            }
        });
    </script>

    <link href="<?= asset('kaiadmin/assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= asset('kaiadmin/assets/css/plugins.min.css') ?>" rel="stylesheet">
    <link href="<?= asset('kaiadmin/assets/css/kaiadmin.min.css') ?>" rel="stylesheet">
    <link href="<?= asset('css/custom.css') ?>" rel="stylesheet">

    <style>
        body.login {
            min-height: 100vh;
            background: #f5f7fc;
            font-family: 'Public Sans', sans-serif;
            color: #001f6b;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-sizing: border-box;
            padding: clamp(56px, 10vh, 96px) 16px 24px;
        }

        .login-card {
            width: 100%;
            max-width: 456px;
            border: 0;
            border-radius: 4px;
            background: linear-gradient(180deg, #dfe8fa 0%, #ffffff 43%);
            box-shadow: 0 14px 34px rgba(30, 45, 90, .08);
        }

        .login-card .card-body {
            padding: 20px 28px 20px;
        }

        .login-title {
            font-size: 18px;
            font-weight: 700;
            line-height: 1.45;
            color: #001f6b;
            margin-bottom: 10px;
        }

        .login-subtitle {
            font-size: 14px;
            font-weight: 500;
            line-height: 1.45;
            color: #001f6b;
            max-width: 350px;
            margin-bottom: 26px;
        }

        .login-logo {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            overflow: hidden;
            margin-bottom: 16px;
        }

        .login-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .form-group {
            margin-bottom: 0px !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        .form-group label {
            font-size: 14px;
            font-weight: 700;
            color: #222;
            margin-bottom: 7px;
        }

        .form-control {
            height: 40px;
            border-radius: 4px;
            border: 1px solid #cbd5e1;
            background-color: #eaf2ff;
            font-size: 14px;
            font-weight: 500;
            color: #000;
            padding: 8px 14px;
        }

        .form-control:focus {
            border-color: #2b73e8;
            box-shadow: 0 0 0 .15rem rgba(43, 115, 232, .15);
        }

        .form-control::placeholder {
            color: #6b7895;
            font-weight: 500;
        }

        .password-wrapper {
            display: flex;
        }

        .password-wrapper .form-control {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }

        .password-toggle {
            width: 40px;
            border: 1px solid #cbd5e1;
            border-left: 0;
            background: #edf3fb;
            border-top-right-radius: 4px;
            border-bottom-right-radius: 4px;
            color: #000;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .password-toggle i {
            font-size: 14px;
            color: #000;
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 8px;
            padding-left: 0;
            margin-top: 2px;
            margin-bottom: 12px;
        }

        .form-check-input {
            margin-left: 0 !important;
            margin-top: 0;
            width: 14px;
            height: 14px;
            cursor: pointer;
        }

        .form-check-label {
            font-size: 14px;
            font-weight: 500;
            color: #27324f;
            cursor: pointer;
        }

        .btn-login {
            height: 36px;
            border-radius: 4px;
            background: #1f73e8;
            border-color: #1f73e8;
            font-size: 14px;
            font-weight: 700;
        }

        .btn-login:hover,
        .btn-login:focus {
            background: #185fc5;
            border-color: #185fc5;
        }

        .login-footer {
            margin-top: 48px;
            font-size: 13px;
            font-weight: 500;
            color: #001f6b;
        }

        @media (max-width: 576px) {
            .login-wrapper {
                padding: 32px 14px 16px;
            }

            .login-card {
                max-width: 100%;
            }

            .login-card .card-body {
                padding: 22px 24px 24px;
            }
        }
    </style>
</head>

<body class="login">
<main class="login-wrapper">
    <div class="card login-card">
        <div class="card-body">
            <h1 class="login-title">
                Selamat Datang di Aplikasi Sistem Terpadu Kampus
            </h1>

            <p class="login-subtitle">
                Basis informasi terpadu Kepegawaian, Kemahasiswaan dan Sarana Prasarana
            </p>

            <div class="login-logo">
                <img src="<?= asset('img/logo1.png') ?>" alt="Logo">
            </div>

            <?php require APP_PATH . '/views/partials/alert.php'; ?>

            <form method="post" action="<?= url('/login') ?>">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="email">Username</label>
                    <input
                        class="form-control"
                        id="email"
                        type="email"
                        name="email"
                        required
                        value="admin@example.com"
                        placeholder="Masukan Username"
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="password-wrapper">
                        <input
                            class="form-control"
                            id="password"
                            type="password"
                            name="password"
                            required
                            value="admin123"
                            placeholder="Masukan Password"
                        >

                        <button class="password-toggle" type="button" id="togglePassword" aria-label="Tampilkan password">👁
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-check">
                    
                </div>

                <button class="btn btn-primary btn-login w-100" type="submit">
                    Log In
                </button>
            </form>
        </div>
    </div>

    <div class="login-footer">
        2026 &copy; RKsolusindo
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            const icon = this.querySelector('i');

            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
</script>

<script src="<?= asset('kaiadmin/assets/js/core/jquery-3.7.1.min.js') ?>"></script>
<script src="<?= asset('kaiadmin/assets/js/core/popper.min.js') ?>"></script>
<script src="<?= asset('kaiadmin/assets/js/core/bootstrap.min.js') ?>"></script>
<script src="<?= asset('kaiadmin/assets/js/kaiadmin.min.js') ?>"></script>
</body>
</html>
