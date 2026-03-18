<?php
session_start();

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("Location: /CommunityHub/Demo_Login.php");
    exit;
}

// Database connection
$conn = new mysqli("localhost", "root", "", "school_website");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all facilities grouped by building
$sql = "SELECT * FROM facilities ORDER BY building_name, facility_name";
$result = $conn->query($sql);

$facilities_by_building = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $building = $row['building_name'];
        if (!isset($facilities_by_building[$building])) {
            $facilities_by_building[$building] = [];
        }
        $facilities_by_building[$building][] = $row;
    }
}

// Get unique building names for navigation
$buildings = array_keys($facilities_by_building);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Facilities | Lagro High School</title>
    <link rel="shortcut icon" type="image/x-icon" href="/CommunityHub/photos/Lagro_High_School_logo.png" />
    <style>
        :root {
            --primary: #185135;
            --primary-light: #2a7d4f;
            --primary-dark: #0e3520;
            --accent: #ffcd3c;
            --text-dark: #333;
            --text-light: #777;
            --white: #fff;
            --bg-light: #f8f9fa;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .banner {
            background: linear-gradient(to right, rgba(24, 81, 53, 0.9), rgba(14, 53, 32, 0.85)), url('/CommunityHub/photos/lagrobg4.jpg');
            background-size: cover;
            background-position: center;
            color: var(--white);
            text-align: center;
            padding: 60px 20px;
            margin-bottom: 50px;
            position: relative;
            overflow: hidden;
        }

        .banner::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 100px;
            background: linear-gradient(to bottom left, transparent 49%, var(--bg-light) 50%);
        }

        .banner-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: 0 auto;
        }

        .banner h1 {
            font-size: 3rem;
            margin-bottom: 15px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            animation: fadeInDown 1s ease;
        }

        .banner p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 30px;
            animation: fadeInUp 1s ease;
        }

        .facilities-nav {
            background-color: var(--white);
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 40px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            position: relative;
            z-index: 2;
        }

        .facility-btn {
            background: none;
            border: 2px solid transparent;
            border-radius: 30px;
            padding: 10px 20px;
            font-size: 1rem;
            font-weight: 500;
            color: var(--text-dark);
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .facility-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            height: 100%;
            background-color: rgba(24, 81, 53, 0.1);
            transition: width 0.3s ease;
            z-index: -1;
        }

        .facility-btn:hover::before {
            width: 100%;
        }

        .facility-btn.active {
            background-color: var(--primary);
            color: var(--white);
            border-color: var(--primary);
        }

        .facilities-grid {
            position: relative;
        }

        .facility-section {
            display: none;
            animation: fadeIn 0.8s ease;
        }

        .facility-section.active {
            display: block;
        }

        .facility-header {
            margin-bottom: 30px;
            position: relative;
            padding-bottom: 15px;
        }

        .facility-header h2 {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 10px;
            display: inline-block;
            position: relative;
        }

        .facility-header h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 50px;
            height: 3px;
            background-color: var(--accent);
        }

        .facility-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .facility-item {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            background-color: var(--white);
            transition: var(--transition);
            transform: translateY(20px);
            opacity: 0;
            animation: fadeInUp 0.6s ease forwards;
        }

        .facility-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .facility-item:nth-child(1) {
            animation-delay: 0.1s;
        }

        .facility-item:nth-child(2) {
            animation-delay: 0.2s;
        }

        .facility-item:nth-child(3) {
            animation-delay: 0.3s;
        }

        .facility-item:nth-child(4) {
            animation-delay: 0.4s;
        }

        .facility-image {
            height: 200px;
            overflow: hidden;
            position: relative;
        }

        .facility-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .facility-item:hover .facility-image img {
            transform: scale(1.1);
        }

        .facility-content {
            padding: 20px;
        }

        .facility-title {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: var(--primary-dark);
        }

        .facility-desc {
            color: var(--text-light);
            font-size: 0.95rem;
            margin-bottom: 15px;
        }

        .facility-features {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .feature-tag {
            background-color: rgba(24, 81, 53, 0.1);
            color: var(--primary);
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-light);
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        .cta-banner {
            background: linear-gradient(45deg, var(--primary), var(--primary-light));
            color: var(--white);
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            margin: 50px 0;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }

        .cta-banner h3 {
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .cta-banner p {
            max-width: 700px;
            margin: 0 auto 20px;
            opacity: 0.9;
        }

        .cta-btn {
            display: inline-block;
            background-color: var(--white);
            color: var(--primary);
            padding: 12px 25px;
            border-radius: 30px;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            border: 2px solid var(--white);
        }

        .cta-btn:hover {
            background-color: transparent;
            color: var(--white);
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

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

        /* Media Queries */
        @media (max-width: 992px) {
            .facility-gallery {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .banner h1 {
                font-size: 2.2rem;
            }

            .banner p {
                font-size: 1rem;
            }

            .facility-gallery {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .facility-btn {
                font-size: 0.9rem;
                padding: 8px 15px;
            }
        }
    </style>
</head>

<body>
    <?php include "includes/header.php" ?>

    <div class="banner">
        <div class="banner-content">
            <h1>Our Campus Facilities</h1>
            <p>Explore the modern facilities that enhance the educational experience at Lagro High School, designed to nurture academic excellence and personal growth.</p>
        </div>
    </div>

    <div class="container">
        <?php if (!empty($buildings)): ?>
            <div class="facilities-nav">
                <?php foreach ($buildings as $index => $building): ?>
                    <button class="facility-btn <?php echo $index === 0 ? 'active' : ''; ?>" 
                            data-target="<?php echo strtolower(str_replace(' ', '-', $building)); ?>">
                        <?php echo htmlspecialchars($building); ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="facilities-grid">
                <?php foreach ($facilities_by_building as $building => $facilities): ?>
                    <div class="facility-section <?php echo $building === $buildings[0] ? 'active' : ''; ?>" 
                         id="<?php echo strtolower(str_replace(' ', '-', $building)); ?>-section">
                        <div class="facility-header">
                            <h2><?php echo htmlspecialchars($building); ?> Facilities</h2>
                        </div>

                        <div class="facility-gallery">
                            <?php foreach ($facilities as $facility): ?>
                                <div class="facility-item">
                                    <div class="facility-image">
                                        <img src="<?php echo htmlspecialchars($facility['image_path']); ?>" 
                                             alt="<?php echo htmlspecialchars($facility['facility_name']); ?>">
                                    </div>
                                    <div class="facility-content">
                                        <h3 class="facility-title"><?php echo htmlspecialchars($facility['facility_name']); ?></h3>
                                        <p class="facility-desc"><?php echo htmlspecialchars($facility['description']); ?></p>
                                        <?php if (!empty($facility['features'])): ?>
                                            <div class="facility-features">
                                                <?php 
                                                $features = explode(',', $facility['features']);
                                                foreach ($features as $feature): 
                                                ?>
                                                    <span class="feature-tag"><?php echo htmlspecialchars(trim($feature)); ?></span>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-building"></i>
                <h3>No Facilities Available</h3>
                <p>Facility information will be added soon.</p>
            </div>
        <?php endif; ?>

        <div class="cta-banner">
            <h3>Experience Our Facilities in Person</h3>
            <p>We invite you to visit our campus and see our world-class facilities firsthand. Schedule a campus tour to learn more about how our facilities enhance the educational experience at Lagro High School.</p>
            <a href="contact.php" class="cta-btn">Schedule a Visit</a>
        </div>
    </div>

    <?php include "index.php" ?>
    <?php include "includes/footer.php" ?>
    <?php include "includes/scroll-up.php" ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Facility navigation
            const facilityButtons = document.querySelectorAll('.facility-btn');
            const facilitySections = document.querySelectorAll('.facility-section');

            facilityButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const target = this.getAttribute('data-target');

                    // Update active button
                    facilityButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');

                    // Update active section
                    facilitySections.forEach(section => section.classList.remove('active'));
                    document.getElementById(target + '-section').classList.add('active');

                    // Animate the new section content
                    animateFacilityItems();
                });
            });

            // Initial animation of visible facility items
            function animateFacilityItems() {
                const activeSection = document.querySelector('.facility-section.active');
                const facilityItems = activeSection.querySelectorAll('.facility-item');

                facilityItems.forEach((item, index) => {
                    setTimeout(() => {
                        item.style.animation = 'fadeInUp 0.6s ease forwards';
                    }, 100 * index);
                });
            }

            // Run initial animation
            animateFacilityItems();
        });
    </script>
</body>

</html>

<?php
$conn->close();
?>
