<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login E-Learning</title>
    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="<?= base_url('assets/css/sb-admin-2.min.css') ?>" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fc;
        }
        .login-container {
            min-height: 100vh;
        }
        .login-image {
            background: url('/assets/img/silearn.png');
            background-position: center;
            background-size: 410px 234px;
            background-repeat: no-repeat;
            border-radius: .35rem 0 0 .35rem;
        }
        .form-control-icon {
            /* PERBAIKAN 1: Mengurangi lengkungan border */
            border-radius: 0.5rem; 
            padding-left: 2.5rem;
        }
        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }
        .password-peek {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row login-container align-items-center justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-block login-image"></div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4 font-weight-bold">LOGIN SILEARNING</h1>
                                    </div>

                                    <?php if (session()->getFlashdata('error')) : ?>
                                        <div class="alert alert-danger" role="alert">
                                            <?= session()->getFlashdata('error') ?>
                                        </div>
                                    <?php endif; ?>

                                    <form action="<?= site_url('login') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <div class="form-group position-relative">
                                            <i class="fas fa-user input-icon"></i>
                                            <input type="text" class="form-control form-control-icon"
                                                name="username" placeholder="Username" required>
                                        </div>
                                        <div class="form-group position-relative">
                                            <i class="fas fa-lock input-icon"></i>
                                            <input type="password" class="form-control form-control-icon"
                                                name="password" id="password" placeholder="Password" required>
                                            <i class="fas fa-eye password-peek" id="togglePassword"></i>
                                        </div>
                                        <div class="text-left">
                                            <button type="submit" class="btn btn-primary btn-user px-6">
                                                Login
                                            </button>
                                            <button type="submit" class="btn btn-success btn-user px-6">
                                                Register
                                            </button>
                                        </div>
                                    </form>
                                    <hr>
                                    <div class="text-center">
                                        <a class="small" href="#">Lupa Password?</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function (e) {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>