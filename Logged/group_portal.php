<?php
session_start();

require_once __DIR__ . '/Demo_DBConnection.php';

// Check if user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("Location: /CommunityHub/Demo_Login.php");
    exit;
}

$is_admin = false;
if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    $is_admin = true;
}
$userId = $_SESSION["id"] ?? 0;
$username = $_SESSION["username"] ?? 'User';
$profilePic = '';

try {
    $stmt = $db->prepare("SELECT First_Name, Last_Name, profile_pic, role FROM register WHERE id = :id");
    $stmt->bindParam(':id', $userId);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        $username = $user['First_Name'] . ' ' . $user['Last_Name'];
        $is_admin = ($user['role'] ?? '') === 'admin';
        $profilePic = $user['profile_pic'];
    }
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
}

// Fetch research papers from database
$conn = new mysqli("localhost", "root", "", "school_website");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get all research papers ordered by year and strand
$sql = "SELECT * FROM research_papers ORDER BY year_uploaded DESC, strand, title";
$result = $conn->query($sql);

$research_by_year_strand = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $year = $row['year_uploaded'];
        $strand = $row['strand'];
        
        if (!isset($research_by_year_strand[$year])) {
            $research_by_year_strand[$year] = [];
        }
        if (!isset($research_by_year_strand[$year][$strand])) {
            $research_by_year_strand[$year][$strand] = [];
        }
        $research_by_year_strand[$year][$strand][] = $row;
    }
}

$strands = ['STEM', 'HUMMS', 'ABM', 'TVL'];
$strand_colors = [
    'STEM' => '#0984e3',
    'HUMMS' => '#6c5ce7',
    'ABM' => '#00b894',
    'TVL' => '#fdcb6e'
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="/CommunityHub/photos/Lagro_High_School_logo.png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Cormorant+Garamond:wght@500;600;700&display=swap" rel="stylesheet">
    <title>Research Papers | Lagro High School</title>
    <style>
        :root {
            --primary-color: #348c51;
            --primary-dark: #123524;
            --primary-light: rgba(52, 140, 81, 0.1);
            --secondary-color: #4c7f66;
            --text-color: #2d3436;
            --text-light: #636e72;
            --white: #ffffff;
            --off-white: #f8f9fa;
            --gray-light: #f1f2f6;
            --box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            --border-radius: 12px;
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

        .hero-section {
            position: relative;
            height: 50vh;
            background: linear-gradient(rgba(18, 53, 36, 0.8), rgba(18, 53, 36, 0.8)),
                url('/CommunityHub/photos/lagrobg4.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            margin-bottom: 40px;
        }

        .hero-content {
            max-width: 800px;
            padding: 0 20px;
            animation: fadeUp 1.2s ease-out;
            z-index: 1;
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .user-info-card {
            max-width: 1200px;
            margin: -60px auto 40px;
            padding: 0 20px;
            position: relative;
        }

        .user-info-content {
            background-color: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 25px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .user-details {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: 600;
            overflow: hidden;
            border: 3px solid var(--white);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            flex-shrink: 0;
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .user-text h3 {
            font-size: 1.2rem;
            color: var(--primary-dark);
            margin-bottom: 5px;
        }

        .user-text p {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px 80px;
        }

        .year-section {
            margin-bottom: 60px;
        }

        .year-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid var(--primary-color);
        }

        .year-header h2 {
            font-size: 2rem;
            color: var(--primary-dark);
            font-weight: 700;
        }

        .year-badge {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .strand-section {
            margin-bottom: 40px;
        }

        .strand-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .strand-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .strand-name {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--text-color);
        }

        .research-list {
            display: grid;
            gap: 15px;
        }

        .research-item {
            background-color: var(--white);
            border-radius: var(--border-radius);
            padding: 20px 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
            border-left: 4px solid transparent;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .research-item:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .research-content {
            flex: 1;
        }

        .research-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--primary-dark);
            margin-bottom: 8px;
        }

        .research-meta {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .meta-item i {
            font-size: 0.85rem;
        }

        .research-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: var(--transition);
            white-space: nowrap;
        }

        .research-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 140, 81, 0.3);
        }

        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: var(--text-light);
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        /* Animations */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.2rem;
            }

            .user-info-content {
                flex-direction: column;
                text-align: center;
            }

            .user-details {
                flex-direction: column;
            }

            .research-item {
                flex-direction: column;
                align-items: flex-start;
            }

            .research-link {
                width: 100%;
                justify-content: center;
            }

            .year-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>
    <?php include "includes/header.php" ?>

    <section class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">Research Papers Archive</h1>
            <p class="hero-subtitle">Explore academic research from our students across all strands</p>
        </div>
    </section>

    <div class="user-info-card">
        <div class="user-info-content">
            <div class="user-details">
                <div class="user-avatar">
                    <?php if (!empty($profilePic)): ?>
                        <img src="./uploads/<?php echo htmlspecialchars($profilePic); ?>" alt="Profile Picture" onerror="this.style.display='none'; this.parentElement.innerHTML='<?php echo strtoupper(substr($username, 0, 1)); ?>';">
                    <?php else: ?>
                        <?php echo strtoupper(substr($username, 0, 1)); ?>
                    <?php endif; ?>
                </div>
                <div class="user-text">
                    <h3>Welcome, <?php echo htmlspecialchars($username); ?>!</h3>
                    <p>Browse research papers by year and academic strand</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <?php if (!empty($research_by_year_strand)): ?>
            <?php foreach ($research_by_year_strand as $year => $strands_data): ?>
                <div class="year-section">
                    <div class="year-header">
                        <h2>Academic Year <?php echo htmlspecialchars($year); ?></h2>
                        <span class="year-badge">
                            <?php 
                            $total = 0;
                            foreach ($strands_data as $papers) {
                                $total += count($papers);
                            }
                            echo $total . ' ' . ($total === 1 ? 'Paper' : 'Papers');
                            ?>
                        </span>
                    </div>

                    <?php foreach ($strands as $strand): ?>
                        <?php if (isset($strands_data[$strand]) && !empty($strands_data[$strand])): ?>
                            <div class="strand-section">
                                <div class="strand-header">
                                    <div class="strand-icon" style="background-color: <?php echo $strand_colors[$strand]; ?>">
                                        <?php echo $strand; ?>
                                    </div>
                                    <span class="strand-name"><?php echo $strand; ?> Research Papers</span>
                                </div>

                                <div class="research-list">
                                    <?php foreach ($strands_data[$strand] as $paper): ?>
                                        <div class="research-item" style="border-left-color: <?php echo $strand_colors[$strand]; ?>">
                                            <div class="research-content">
                                                <h3 class="research-title"><?php echo htmlspecialchars($paper['title']); ?></h3>
                                                <div class="research-meta">
                                                    <span class="meta-item">
                                                        <i class="fas fa-users"></i>
                                                        <?php echo htmlspecialchars($paper['section']); ?>
                                                    </span>
                                                    <span class="meta-item">
                                                        <i class="fas fa-calendar"></i>
                                                        <?php echo date('F j, Y', strtotime($paper['date_added'])); ?>
                                                    </span>
                                                </div>
                                            </div>
                                            <a href="<?php echo htmlspecialchars($paper['link']); ?>" 
                                               class="research-link" 
                                               target="_blank" 
                                               rel="noopener noreferrer">
                                                <i class="fas fa-external-link-alt"></i>
                                                View Paper
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-file-alt"></i>
                <h3>No Research Papers Available</h3>
                <p>Research papers will be added soon. Check back later!</p>
            </div>
        <?php endif; ?>
    </div>

    <?php include "index.php" ?>
    <?php include "includes/footer.php" ?>
    <?php include "includes/scroll-up.php" ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const researchItems = document.querySelectorAll('.research-item');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateX(0)';
                        }, index * 50);
                    }
                });
            }, {
                threshold: 0.1
            });

            researchItems.forEach(item => {
                item.style.opacity = '0';
                item.style.transform = 'translateX(-20px)';
                item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(item);
            });
        });
    </script>
</body>

</html>

<?php
$conn->close();
?>
