<?php
require_once(__DIR__ . '/config.php');

if (!isset($_SESSION["email"]) || empty($_SESSION['email'])) {
    header('Location:login.php');
    exit;
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin</title>
    <link rel="shortcut icon" href="<?= $favicon ?>">
    <link id="bootstrap-css" rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/typography.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/style-rtl.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pikaday/css/pikaday.css">
    <script src="https://cdn.jsdelivr.net/npm/pikaday/pikaday.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        #loading {
            background: #089bab url(<?= $logo ?>) no-repeat scroll center center;
            animation: zoomInOut 4s ease-in-out infinite;

        }

        .content-page {
            margin-left: 260px;
            overflow: hidden;
            padding: 120px 15px 0;
            min-height: 100vh;
            -webkit-transition: all 0.3s ease-out 0s;
            -moz-transition: all 0.3s ease-out 0s;
            -ms-transition: all 0.3s ease-out 0s;
            -o-transition: all 0.3s ease-out 0s;
            transition: all 0.3s ease-out 0s;
            background: #eff7f8;
            border-radius: 0px;
        }

        .iq-top-navbar {
            padding: 0;
            min-height: 73px;
            position: fixed;
            top: 0;
            left: auto;
            right: 0;
            width: calc(100% - 261px);
            display: inline-block;
            z-index: 99;
            background: #ffffff;
            margin: 0px;
            -webkit-box-shadow: 0px 0px 25px 0px rgba(45, 69, 95, 0.1);
            -moz-box-shadow: 0px 0px 25px 0px rgba(45, 69, 95, 0.1);
            box-shadow: 0px 0px 25px 0px rgba(45, 69, 95, 0.1);
            transition: all 0.45s ease 0s;
            border-radius: 0px !important;
            -webkit-border-radius: 25px;
        }

        .iq-sidebar .iq-sidebar-logo {
            float: none;
            width: 100%;
            background: #ffffff;
            padding-bottom: 14px;
        }

        .iq-sidebar-menu .iq-menu>li {
            margin-bottom: 0;
            background: transparent;
            border-radius: 10px;
            box-shadow: none;
            -webkit-transition: all .5s ease-out 0s;
            -moz-transition: all .5s ease-out 0s;
            -ms-transition: all .5s ease-out 0s;
            -o-transition: all .5s ease-out 0s;
            transition: all .5s ease-out;
        }

        a.bg-primary.iq-sign-btn {
            padding: 6px 10px;
            border-radius: 4px;
            color: white;
            font-weight: bolder;
        }


        @keyframes zoomInOut {
            0% {
                background-size: 150px;
            }

            50% {
                background-size: 170px;
            }

            100% {
                background-size: 150px;
            }
        }
    </style>
</head>

<body>
    <div id="loading">
        <div id="loading-center">
        </div>
    </div>
    <div class="wrapper">
        <div class="iq-sidebar">
            <div class="iq-sidebar-logo d-flex justify-content-center">
                <a href="<?= ADMIN ?>">
                    <img src="<?= $logo ?>" class="img-fluid" alt="">
                </a>

            </div>
            <div id="sidebar-scrollbar">
                <?php
                require_once __DIR__ . "/side_bar.php";
                ?>

            </div>
        </div>
        <div id="content-page" class="content-page">
            <div class="iq-top-navbar header-top-sticky">
                <div class="iq-navbar-custom">

                    <nav class="navbar navbar-expand-lg navbar-light p-0">
                        <div class="iq-search-bar">
                            <form action="#" class="searchbox">
                                <input type="text" class="text search-input" placeholder="Type here to search...">
                                <a class="search-link" href="#"><i class="ri-search-line"></i></a>
                            </form>
                        </div>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            href="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                            aria-label="Toggle navigation">
                            <i class="ri-menu-3-line"></i>
                        </button>
                        <div class="iq-menu-bt align-self-center">
                            <div class="wrapper-menu">
                                <div class="main-circle"><i class="ri-more-fill"></i></div>
                                <div class="hover-circle"><i class="ri-more-2-fill"></i></div>
                            </div>
                        </div>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav ms-auto navbar-list align-items-center">

                            </ul>
                        </div>
                        <ul class="navbar-list">
                            <li>
                                <a href="#" class="search-toggle iq-waves-effect d-flex align-items-center">
                                    <img src="assets/images/user/1.jpg"
                                        class="img-fluid rounded" alt="user">
                                    <div class="caption">
                                        <h6 class="mb-0 line-height"><?= $_SESSION['name'] ?></h6>
                                        <span style="font-size:12px;color:black">Online</span>
                                    </div>
                                </a>
                                <div class="iq-sub-dropdown iq-user-dropdown">
                                    <div class="iq-card shadow-none m-0">
                                        <div class="iq-card-body p-0 ">
                                            <div class="bg-primary p-3">
                                                <h5 class="mb-0 text-white line-height">Hello
                                                    <?= $_SESSION['name'] ?></h5>
                                                <span class="text-white font-size-12">Available</span>
                                            </div>


                                            <div class="d-inline-block w-100 text-center p-3">
                                                <form id="logout-form" action="logout.php" method="POST"
                                                    style="display: none;">
                                                </form>

                                                <a class="bg-primary iq-sign-btn" href="javascript:void(0);"
                                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                                    role="button">Sign out<i class="ri-login-box-line ms-2"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </nav>

                </div>
            </div>
            <!-- Content here  -->