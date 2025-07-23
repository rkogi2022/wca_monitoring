<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Evidence Action</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <!-- Custom CSS -->
    <link href="<?php echo URL; ?>css/style.css" rel="stylesheet" />

    <style>
        @font-face {
            font-family: ArchivoBlack;
            src: url("<?php echo URL; ?>/fonts/ArchivoBlack-Regular.ttf");
        }

        .top-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #fff;
            padding: 0 1rem;
            flex-wrap: wrap;
        }

        .navbar-brand img {
            padding: 10px;
            width: 150px;
        }

        .nav-menu {
            display: flex;
            justify-content: center;
            flex: 1;
            gap: 2rem;
            font-family: ArchivoBlack, sans-serif;
        }

        .nav-item {
            position: relative;
        }

        .nav-link {
            font-weight: 700;
            font-size: 18px;
            cursor: pointer;
            color: #20253a;
            text-decoration: none;
            user-select: none;
            padding: 0.5rem 0.8rem;
        }

        .dropdown-toggle::after {
            display: none;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #fff;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            min-width: 180px;
            z-index: 1000;
        }

        .nav-item:hover > .dropdown-menu {
            display: block;
        }

        .dropdown-item {
            padding: 10px 15px;
            font-size: 14px;
            color: #20253a;
            text-decoration: none;
            display: block;
            white-space: nowrap;
        }

        .dropdown-item:hover {
            background-color: #ecfafb;
        }

        /* Nested submenu support */
        .dropdown-submenu {
            position: relative;
        }

        .dropdown-submenu > .dropdown-menu {
            top: 0;
            left: 100%;
            margin-top: -0.1rem;
            display: none;
        }

        .dropdown-submenu:hover > .dropdown-menu {
            display: block;
        }

        .profile-container {
            position: relative;
            display: inline-block;
            margin-left: auto;
        }

        .profile-trigger {
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 400;
            font-size: 16px;
            color: #e600a0;
        }

        #profileCard {
            display: none;
            position: absolute;
            top: 40px;
            right: 0;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 16px;
            padding: 25px;
            width: 380px;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.15);
            z-index: 999;
            font-size: 15px;
            line-height: 1.7;
        }

        .bt-logout {
            background-color: #20253a;
            color: #fff;
            border: none;
            padding: 0.5rem 1rem;
            font-size: 16px;
            border-radius: 5px;
            margin-right: 2rem;
            font-weight: 500;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="top-nav navbar navbar-expand-lg navbar-light bg-white px-3">
    <a href="<?php echo URL; ?>home" class="navbar-brand">
        <img src="<?php echo URL; ?>img/ea_logo.png" alt="logo" />
    </a>

    <div class="nav-menu">
        <div class="nav-item dropdown">
            <span class="nav-link dropdown-toggle">FACILITY REGISTERS</span>
            <div class="dropdown-menu">

                <!-- ANC REGISTERS -->
                <div class="dropdown-submenu">
                    <a class="dropdown-item dropdown-toggle" href="#">ANC REGISTERS</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= URL ?>facilityregisters/ancapril">April</a></li>
                        <li><a class="dropdown-item" href="<?= URL ?>facilityregisters/ancmay">May</a></li>
                        <li><a class="dropdown-item" href="<?= URL ?>facilityregisters/ancjune">June</a></li>
                    </ul>
                </div>

                <!-- HTC REGISTERS -->
                <div class="dropdown-submenu">
                    <a class="dropdown-item dropdown-toggle" href="#">HTC REGISTERS</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= URL ?>facilityregisters/htcapril">April</a></li>
                        <li><a class="dropdown-item" href="<?= URL ?>facilityregisters/htcmay">May</a></li>
                        <li><a class="dropdown-item" href="<?= URL ?>facilityregisters/htcjune">June</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="nav-item">
        <a class="nav-link" href="<?= URL ?>treatmentstatus/syphilistracing">TREATMENT STATUS</a>
        </div>

        <div class="nav-item dropdown">
            <span class="nav-link dropdown-toggle">COMMODITIES</span>
            <div class="dropdown-menu">
                <a class="dropdown-item" href="<?= URL ?>commodities/index">Stock Room</a>
                <a class="dropdown-item" href="<?= URL ?>commodities/labstock">Lab</a>
                <a class="dropdown-item" href="<?= URL ?>commodities/pharmacystock">Pharmacy</a>
                <a class="dropdown-item" href="<?= URL ?>commodities/counsellingstock">Counselling & Testing Room</a>
                <a class="dropdown-item" href="<?= URL ?>commodities/injectionstock">Injection Room</a>
                                <!-- ANC ROOMS -->
                <div class="dropdown-submenu">
                    <a class="dropdown-item dropdown-toggle" href="#">ANC ROOMS</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= URL ?>commodities/ancroom1stock">ANC Room 1</a></li>
                        <li><a class="dropdown-item" href="<?= URL ?>commodities/ancroom2stock">ANC Room 2</a></li>
                        <li><a class="dropdown-item" href="<?= URL ?>commodities/ancroom3stock">ANC Room 3</a></li>
                        <li><a class="dropdown-item" href="<?= URL ?>commodities/ancroom4stock">ANC Room 4</a></li>
                    </ul>
                </div>
                <a class="dropdown-item" href="<?= URL ?>commodities/otherroomstock">Other Rooms</a>
                <a class="dropdown-item" href="<?= URL ?>commodities/inventoryreport">Inventory Manager Report</a>
            </div>
        </div>
    </div>

    <div class="profile-container">
        <?php 
        if (isset($_SESSION['user_email'])) {
            $user_email = $_SESSION['user_email'];
            $user_name = ucwords(str_replace(['.', '_', '-'], ' ', explode('@', $user_email)[0]));
            echo "
                <span id='profileTrigger' class='profile-trigger' onclick='toggleProfileCard()'>
                    <i class='fas fa-user-circle' style='font-size: 22px;'></i>
                    <b>" . htmlspecialchars($user_name) . "</b>
                </span>

                <div id='profileCard'>
                    <p><i class='fas fa-smile text-warning'></i> <strong>Name:</strong> <span id='cardName'></span></p>
                    <p><i class='fas fa-envelope text-danger'></i> <strong>Email:</strong> <span id='cardEmail'></span></p>
                    <div style='text-align: center; margin-top: 20px;'>
                        <a href='" . URL . "login/logout' class='bt-logout'>LOGOUT</a>
                    </div>
                </div>

                <script>
                    function toggleProfileCard() {
                        const card = document.getElementById('profileCard');
                        if (card.style.display === 'none') {
                            fetchUserProfile();
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    }

                    function fetchUserProfile() {
                        fetch('" . URL . "home/getUserProfile')
                        .then(response => response.json())
                        .then(data => {
                            document.getElementById('cardName').innerText = data.name;
                            document.getElementById('cardEmail').innerText = data.email;
                        });
                    }

                    document.addEventListener('click', function(e) {
                        const card = document.getElementById('profileCard');
                        const trigger = document.getElementById('profileTrigger');
                        if (!card.contains(e.target) && !trigger.contains(e.target)) {
                            card.style.display = 'none';
                        }
                    });
                </script>
            ";
        }
        ?>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>      
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>

</body>
</html>
