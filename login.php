<?php
require_once __DIR__ . "/common/config.php";
if(isset($_SESSION['email'])){
    header('Location:dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="shortcut icon" href="<?= $favicon ?>">
    <link id="bootstrap-css" rel="stylesheet" href="assets/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #0b252f 0%, rgba(13, 181, 200, 1) 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .login-container {
            padding: 2rem;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        h1 {
            color: #0b252f;
            margin-bottom: 1rem;
        }

        .form-label {
            color: #0b252f;
            text-align: left;
        }

        .logo {
            max-width: 230px;
            margin-bottom: 1rem;
        }

        .floating-shape {
            position: absolute;
            width: 100px;
            height: 100px;
            background-color: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            animation: floatingShapes 10s infinite;
        }

        .floating-shape:nth-child(1) {
            top: 10%;
            left: 15%;
            animation-duration: 12s;
            animation-delay: 0s;
        }

        .floating-shape:nth-child(2) {
            top: 50%;
            left: 25%;
            animation-duration: 10s;
            animation-delay: 3s;
        }

        .floating-shape:nth-child(3) {
            top: 30%;
            left: 70%;
            animation-duration: 14s;
            animation-delay: 5s;
        }

        .copyright {

            position: fixed;
            bottom: 20px;
            right: 20px;
            color: white;
        }

        @keyframes floatingShapes {
            0% {
                transform: translateY(0px) translateX(0px);
            }

            50% {
                transform: translateY(-50px) translateX(50px);
            }

            100% {
                transform: translateY(0px) translateX(0px);
            }
        }
    </style>
</head>

<body>
    <div class="floating-shape"></div>
    <div class="floating-shape"></div>
    <div class="floating-shape"></div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="login-container">
                    <?php


                    if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($_SESSION['error']); ?>
                        </div>
                    <?php unset($_SESSION['error']);
                    endif;

                    if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success">
                            <?php echo htmlspecialchars($_SESSION['success']); ?>
                        </div>
                        <?php unset($_SESSION['success']); ?>
                    <?php endif; ?>

                    <div class="row justify-content-center">
                        <img src="<?= $logo ?>" style="mix-blend-mode: darken;" alt="Logo" class="logo">
                    </div>

                    <form action="verifylogin.php" method="POST" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email address</label>
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="Enter email address." required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password"
                                placeholder="Enter password" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="copyright">
        Designed & Developed By:- <a href="https://webquickindia.com/">Webquick India Pvt Ltd </a>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script>
        // Client-side form validation
        (function() {
            'use strict'
            var forms = document.querySelectorAll('.needs-validation');
            Array.prototype.slice.call(forms)
                .forEach(function(form) {
                    form.addEventListener('submit', function(event) {
                        if (!form.checkValidity()) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
        })();
    </script>
</body>

</html>