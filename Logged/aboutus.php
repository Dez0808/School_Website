<?php

session_start();

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("Location: /CommunityHub/Demo_Login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="/CommunityHub/photos/Lagro_High_School_logo.png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Cormorant+Garamond:wght@500;600;700&display=swap" rel="stylesheet">
    <title>About Us | Lagro High School</title>
    <style>
        :root {
            --primary-color: rgb(32, 91, 62);
            --primary-dark: rgb(24, 68, 47);
            --primary-light: rgba(32, 91, 62, 0.1);
            --secondary-color: rgb(52, 140, 81);
            --secondary-light: rgba(52, 140, 81, 0.15);
            --accent-color: #D4AF37;
            --accent-light: rgba(212, 175, 55, 0.15);
            --text-color: #2d3436;
            --text-light: #636e72;
            --white: #ffffff;
            --off-white: #f8f9fa;
            --gray-light: #f1f2f6;
            --box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: var(--text-color);
            background-color: var(--off-white);
            overflow-x: hidden;
        }

        /* Hero Section */
        .hero {
            position: relative;
            height: 60vh;
            background: linear-gradient(to right, rgba(24, 81, 53, 0.9), rgba(14, 53, 32, 0.85)), url('/CommunityHub/photos/lagrobg4.jpg');
            background-size: cover;
            background-position: center;
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 0 20px;
            margin-bottom: 130px;
        }

        .hero-content {
            max-width: 900px;
            z-index: 1;
        }

        .hero-subtitle {
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: 300;
            font-size: 1rem;
            margin-bottom: 20px;
            opacity: 0;
            animation: fadeInUp 1s forwards 0.3s;
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 25px;
            line-height: 1.2;
            opacity: 0;
            animation: fadeInUp 1s forwards;
        }

        .hero-description {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto;
            opacity: 0;
            animation: fadeInUp 1s forwards 0.6s;
        }

        /* Main Content */
        .page-container {
            max-width: 1100px;
            margin: -100px auto 80px;
            padding: 0 20px;
            position: relative;
        }

        .team-intro {
            background-color: var(--white);
            border-radius: 15px;
            padding: 40px;
            margin-bottom: 60px;
            box-shadow: var(--box-shadow);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .team-intro::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 8px;
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
        }

        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            color: var(--primary-dark);
            margin-bottom: 20px;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: var(--accent-color);
            border-radius: 5px;
        }

        .section-description {
            font-size: 1.1rem;
            color: var(--text-light);
            max-width: 800px;
            margin: 0 auto 20px;
        }

        .highlighted-text {
            color: var(--primary-color);
            font-weight: 600;
        }

        /* Team Grid */
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 30px;
        }

        .team-member {
            background-color: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            transform: translateY(30px);
            opacity: 0;
            position: relative;
        }

        .team-member.appear {
            transform: translateY(0);
            opacity: 1;
        }

        .member-image-container {
            position: relative;
            height: 280px;
            overflow: hidden;
        }

        .member-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .team-member:hover .member-image {
            transform: scale(1.1);
        }

        .member-role-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: var(--accent-color);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            z-index: 2;
        }

        .member-info {
            padding: 25px;
            text-align: center;
        }

        .member-name {
            font-size: 1.4rem;
            color: var(--primary-dark);
            margin-bottom: 5px;
            font-weight: 600;
        }

        .member-divider {
            width: 50px;
            height: 3px;
            background-color: var(--accent-color);
            margin: 0 auto 15px;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .animate-fadeInUp {
            opacity: 0;
            animation: fadeInUp 1s forwards;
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

        /* Responsive Adjustments */
        @media (max-width: 992px) {
            .hero {
                height: 50vh;
            }

            .hero-title {
                font-size: 3.5rem;
            }

            .team-intro {
                padding: 30px;
            }

            .team-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.8rem;
            }

            .hero-description {
                font-size: 1.1rem;
            }

            .page-container {
                margin-top: -70px;
            }

            .section-title {
                font-size: 2.2rem;
            }

            .team-grid {
                grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
                gap: 20px;
            }
        }

        @media (max-width: 576px) {
            .hero {
                height: 45vh;
                margin-bottom: 100px;
            }

            .hero-title {
                font-size: 2.2rem;
            }

            .hero-subtitle {
                font-size: 0.9rem;
            }

            .hero-description {
                font-size: 1rem;
            }

            .page-container {
                margin-top: -60px;
                padding: 0 15px;
            }

            .team-intro {
                padding: 25px;
            }

            .section-title {
                font-size: 2rem;
            }

            .team-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <?php include "includes/header.php" ?>
    <?php include "includes/loading.php" ?>

    <div class="hero">
        <div class="hero-content">
            <h3 class="hero-subtitle">Meet Our Members</h3>
            <h1 class="hero-title">The Bright Minds Behind This Project</h1>
            <p class="hero-description">Dedicated students working together to create innovative solutions for our school community.</p>
        </div>
    </div>

    <div class="page-container">
    <!-- 
        <div class="team-intro animate-fadeInUp">
            <h2 class="section-title">About Our Team</h2>
            <p class="section-description">We are a group of <span class="highlighted-text">passionate students</span> from Lagro High School who collaborated to build this community platform. Our diverse skills and shared commitment to excellence have driven us to create something meaningful for our school.</p>
            <p class="section-description">Together, we've combined our expertise in design, development, and content creation to build a resource that connects and supports our entire school community.</p>
        </div>
-->
        <!-- Group Research Members Grid -->
        <div class="team-grid">
            <!-- Group Research Member 1 -->
            <div class="team-member">
                <div class="member-image-container">
                    <img src="Members/Danne.jpg" alt="Team Member" class="member-image">
                    <div class="member-role-badge">Research Leader</div>
                </div>
                <div class="member-info">
                    <h3 class="member-name">Danne Earll Gabbriel A. Baluya</h3>
                    <div class="member-divider"></div>
                </div>
            </div>

            <!-- Group Research Member 2 -->
            <div class="team-member">
                <div class="member-image-container">
                    <img src="Members/Jc.jpg" alt="Team Member" class="member-image">
                    <div class="member-role-badge">Leader's Assistant</div>
                </div>
                <div class="member-info">
                    <h3 class="member-name">John Christian B. Perez</h3>
                    <div class="member-divider"></div>
                </div>
            </div>

            <!-- Group Research Member 3 -->
            <div class="team-member">
                <div class="member-image-container">
                    <img src="Members/Dez.jpg" alt="Team Member" class="member-image">
                    <div class="member-role-badge">Main Programmer</div>
                </div>
                <div class="member-info">
                    <h3 class="member-name">Dezcartes Rey F. Bermudez</h3>
                    <div class="member-divider"></div>
                </div>
            </div>

            <!-- Group Research Member 4 -->
            <div class="team-member">
                <div class="member-image-container">
                    <img src="Members/J.jpg" alt="Team Member" class="member-image">
                    <div class="member-role-badge">Programmer/Researcher</div>
                </div>
                <div class="member-info">
                    <h3 class="member-name">Justine John L. Albania</h3>
                    <div class="member-divider"></div>
                </div>
            </div>

            <!-- Group Research Member 5 -->
            <div class="team-member">
                <div class="member-image-container">
                    <img src="Members/Johan.jpg" alt="Team Member" class="member-image">
                    <div class="member-role-badge">Programmer/Researcher</div>
                </div>
                <div class="member-info">
                    <h3 class="member-name">Johan Alexis D. Hipol</h3>
                    <div class="member-divider"></div>
                </div>
            </div>

            <!-- Group Research Member 6 -->
            <div class="team-member">
                <div class="member-image-container">
                    <img src="Members/Jm2.jpg" alt="Team Member" class="member-image">
                    <div class="member-role-badge">Researcher</div>
                </div>
                <div class="member-info">
                    <h3 class="member-name">Jose Mari C. Tecson</h3>
                    <div class="member-divider"></div>
                </div>
            </div>

            <!-- Group Research Member 7 -->
            <div class="team-member">
                <div class="member-image-container">
                    <img src="Members/Shin2.jpg" alt="Team Member" class="member-image">
                    <div class="member-role-badge">Researcher</div>
                </div>
                <div class="member-info">
                    <h3 class="member-name">Kieran Shin N. Junsay</h3>
                    <div class="member-divider"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const teamMembers = document.querySelectorAll('.team-member');

            // Animation on scroll
            function animateOnScroll() {
                const triggerBottom = window.innerHeight * 0.8;

                teamMembers.forEach((member, index) => {
                    const memberTop = member.getBoundingClientRect().top;

                    if (memberTop < triggerBottom) {
                        setTimeout(() => {
                            member.classList.add('appear');
                        }, index * 100); // Staggered animation
                    }
                });
            }

            // Initial check and scroll event listener
            animateOnScroll();
            window.addEventListener('scroll', animateOnScroll);
        });
    </script>

    <?php include "includes/footer.php" ?>
</body>

</html>