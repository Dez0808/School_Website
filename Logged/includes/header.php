<?php
$is_admin = false;
if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    $is_admin = true;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Lagro High School - Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Base Styles */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f0f2f5;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.8s ease forwards;
            opacity: 0;
        }

        .delay-100 {
            animation-delay: 0.1s;
        }

        .delay-200 {
            animation-delay: 0.2s;
        }

        .delay-300 {
            animation-delay: 0.3s;
        }

        .delay-400 {
            animation-delay: 0.4s;
        }

        .delay-500 {
            animation-delay: 0.5s;
        }

        /* Navigation */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(90deg, rgb(52, 140, 81) 0%, rgb(32, 91, 62) 30%);
            padding: 10px 20px;
            color: white;
            position: sticky;
            top: 0;
            width: 100%;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            z-index: 100;
            transition: all 0.3s ease;
            flex-wrap: wrap;
        }

        .navbar:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        .navbar img {
            max-height: 80px;
            height: auto;
            transition: transform 0.3s ease;
        }

        .navbar img:hover {
            transform: scale(1.05);
        }

        .navbar-links {
            display: flex;
            gap: 20px;
            margin-right: 80px;
            align-items: center;
            height: auto;
            flex-wrap: wrap;
        }

        .navbar-links a,
        .drop {
            color: white;
            text-decoration: none;
            font-size: 15px;
            padding: 10px;
            transition: all 0.3s ease;
        }

        /* Mobile Menu Toggle - improved visibility and positioning */
        .menu-toggle {
            display: none;
            cursor: pointer;
            font-size: 24px;
            color: white;
            background: none;
            border: none;
            padding: 10px;
            z-index: 101;
        }

        /* Dropdown Menu */
        .dropbtn {
            background: none;
            border: none;
            outline: none;
            color: white;
            font-size: 15px;
            cursor: pointer;
            padding: 10px;
            transition: all 0.3s ease;
            width: 100%;
            text-align: left;
        }

        .drop {
            position: relative;
            display: inline-block;
        }

        .dropdown {
            display: none;
            position: absolute;
            background-color: #fff;
            min-width: 180px;
            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
            z-index: 1;
            border-radius: 8px;
            overflow: hidden;
        }

        .dropdown.show {
            display: block;
        }

        /* Desktop hover behavior */
        @media screen and (min-width: 769px) {
            .drop:hover .dropdown {
                display: block;
            }
        }

        .dropdown a {
            color: #333;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            font-size: 14px;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
        }

        .dropdown a:hover {
            background-color: #f5f5f5;
            color: rgb(32, 91, 62);
            border-left: 3px solid rgb(52, 140, 81);
            padding-left: 20px;
        }

        .dropbtn:hover {
            color: #a0e4ff;
            transform: translateY(-2px);
        }

        #home {
            background: none;
            border: none;
            outline: none;
            color: white;
            font-size: 15px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        #home:hover {
            color: #a0e4ff;
            transform: translateY(-2px);
        }

        /* Admin Badge */
        .admin-badge {
            background-color: #ffd700;
            color: #123524;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            margin-left: 5px;
        }

        /* Enhanced Responsive Styles */
        /* Large Desktops */
        @media screen and (min-width: 1200px) {
            .navbar {
                padding: 15px 40px;
            }
            
            .navbar-links {
                gap: 30px;
                margin-right: 100px;
            }
            
            .navbar img {
                max-height: 90px;
            }
            
            .navbar-links a, .dropbtn {
                font-size: 16px;
            }
        }
        
        /* Desktops and Laptops */
        @media screen and (max-width: 1199px) and (min-width: 993px) {
            .navbar {
                padding: 12px 30px;
            }
            
            .navbar-links {
                gap: 25px;
                margin-right: 90px;
            }
        }

        /* Small Desktops and Tablets Landscape */
        @media screen and (max-width: 992px) {
            .navbar-links {
                gap: 15px;
                margin-right: 20px;
            }

            .navbar img {
                max-height: 70px;
            }
            
            .navbar {
                padding: 10px 15px;
            }
        }

        /* Tablets Portrait */
        @media screen and (max-width: 820px) {
            .navbar-links {
                gap: 10px;
                margin-right: 10px;
            }
            
            .navbar-links a, .dropbtn {
                font-size: 14px;
                padding: 8px;
            }
        }

        /* Mobile Devices - improved menu behavior */
        @media screen and (max-width: 768px) {
            .menu-toggle {
                display: block;
            }

            .navbar {
                justify-content: space-between;
                padding: 10px 15px;
            }

            .navbar-links {
                display: none;
                width: 100%;
                flex-direction: column;
                align-items: flex-start;
                margin-top: 15px;
                gap: 0;
                margin-right: 0;
                background: rgba(32, 91, 62, 0.95);
                padding: 10px 0;
                border-radius: 8px;
            }

            .navbar-links.show {
                display: flex;
            }

            .drop {
                width: 100%;
            }

            .dropbtn {
                width: 100%;
                text-align: left;
                padding: 12px 20px;
            }

            .dropdown {
                position: static;
                box-shadow: none;
                border-radius: 0;
                min-width: 100%;
                background-color: rgba(255, 255, 255, 0.1);
                padding-left: 15px;
            }

            .dropdown a {
                color: white;
                padding: 10px 20px;
            }

            .dropdown a:hover {
                background-color: rgba(255, 255, 255, 0.2);
            }

            #home {
                display: block;
                width: 100%;
                padding: 12px 20px;
            }
        }

        /* Small Mobile Devices */
        @media screen and (max-width: 480px) {
            .navbar {
                padding: 8px 10px;
            }

            .navbar img {
                max-height: 55px;
            }
            
            .menu-toggle {
                font-size: 20px;
            }
        }
        
        /* Extra Small Mobile Devices */
        @media screen and (max-width: 360px) {
            .navbar {
                padding: 6px 8px;
            }

            .navbar img {
                max-height: 45px;
            }
            
            .menu-toggle {
                font-size: 18px;
            }
            
            .dropdown a {
                padding: 10px 12px;
                font-size: 13px;
            }
        }
        
        /* Fix for landscape orientation on mobile */
        @media screen and (max-height: 500px) and (orientation: landscape) {
            .navbar {
                padding: 5px 15px;
            }
            
            .navbar img {
                max-height: 50px;
            }
            
            .navbar-links.show {
                max-height: 80vh;
                overflow-y: auto;
            }
        }
        
        /* Fix for notch phones */
        @supports (padding: max(0px)) {
            .navbar {
                padding-left: max(20px, env(safe-area-inset-left));
                padding-right: max(20px, env(safe-area-inset-right));
            }
        }
    </style>
</head>

<body>
    <header id="navhead">
        <nav class="navbar">
            <img src="/CommunityHub/photos/Lagro_High_School_logo.png" alt="Lagro High School Logo" class="animate-fade-in" />
            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="navbar-links" id="navbarLinks">
                <div class="drop animate-fade-in delay-100">
                    <a href="Demo_Index.php" id="home">Home</a>
                </div>

                <div class="drop animate-fade-in delay-200">
                    <button class="dropbtn">About</button>
                    <div class="dropdown">
                        <a href="History.php">History</a>
                        <a href="Vision&Mission.php">Vision and Mission</a>
                        <a href="Hymn.php">Lagro Hymn</a>
                        <a href="facilities.php">Facilities</a>
                    </div>
                </div>

                <div class="drop animate-fade-in delay-300">
                    <button class="dropbtn">Services</button>
                    <div class="dropdown">
                        <a href="profile.php">Profile</a>
                        <a href="group_portal.php">Group Research</a>
                        <?php if ($is_admin): ?>
                            <a href="admin-concerns.php" target="_blank">Manage Concerns <span class="admin-badge">Admin</span></a>
                            <a href="/CommunityHub/Admin/request.php" target="_blank">Admin Panel <span class="admin-badge">Admin</span></a>
                        <?php endif; ?>
                        <a href="Demo_Registrar.php">Request Form</a>
                        <a href="logout.php">Logout</a>
                    </div>
                </div>

                <div class="drop animate-fade-in delay-400">
                    <button class="dropbtn">Contact</button>
                    <div class="dropdown">
                        <a href="">Contact Us</a>
                        <a href="#">Location</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.getElementById('menuToggle');
            const navbarLinks = document.getElementById('navbarLinks');
            const dropButtons = document.querySelectorAll('.dropbtn');

            // Toggle main mobile menu
            menuToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                navbarLinks.classList.toggle('show');
                
                // Change icon
                const icon = this.querySelector('i');
                if (navbarLinks.classList.contains('show')) {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-times');
                } else {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                    // Close all dropdowns when closing main menu
                    document.querySelectorAll('.dropdown').forEach(dropdown => {
                        dropdown.classList.remove('show');
                    });
                }
            });

            // Handle dropdown clicks
            dropButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    // Only handle clicks on mobile
                    if (window.innerWidth <= 768) {
                        e.preventDefault();
                        e.stopPropagation();

                        const dropdown = this.nextElementSibling;
                        const isCurrentlyOpen = dropdown.classList.contains('show');
                        
                        // Close all other dropdowns
                        document.querySelectorAll('.dropdown').forEach(menu => {
                            if (menu !== dropdown) {
                                menu.classList.remove('show');
                            }
                        });
                        
                        // Toggle current dropdown
                        if (isCurrentlyOpen) {
                            dropdown.classList.remove('show');
                        } else {
                            dropdown.classList.add('show');
                        }
                    }
                });
            });

            // Close menu when clicking outside
            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 768) {
                    // If clicking outside the navbar entirely
                    if (!e.target.closest('.navbar')) {
                        navbarLinks.classList.remove('show');
                        const icon = menuToggle.querySelector('i');
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                        
                        // Close all dropdowns
                        document.querySelectorAll('.dropdown').forEach(dropdown => {
                            dropdown.classList.remove('show');
                        });
                    }
                }
            });

            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    // Reset mobile menu on desktop
                    navbarLinks.classList.remove('show');
                    const icon = menuToggle.querySelector('i');
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                    
                    // Close all dropdowns
                    document.querySelectorAll('.dropdown').forEach(dropdown => {
                        dropdown.classList.remove('show');
                    });
                }
            });

            // Handle orientation change
            window.addEventListener('orientationchange', function() {
                setTimeout(function() {
                    if (window.innerWidth > 768) {
                        navbarLinks.classList.remove('show');
                        const icon = menuToggle.querySelector('i');
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                        
                        document.querySelectorAll('.dropdown').forEach(dropdown => {
                            dropdown.classList.remove('show');
                        });
                    }
                }, 100);
            });
        });
    </script>
</body>

</html>
