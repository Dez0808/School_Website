<?php
// Include database connection
include_once "Demo_DBConnection.php";

// Function to get the total number of registered users
function getRegisteredUsersCount($conn)
{
    $sql = "SELECT COUNT(*) as total FROM register"; // Assuming 'register' is your users table
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['total'];
    }
    
    return 0;
}

// Get the initial count
$userCount = getRegisteredUsersCount($conn);

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Counter</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Match the styling from profile.php */
        :root {
            --primary-color: #1e8b4d;
            --primary-dark: #176437;
            --primary-light: #c5e8d3;
            --secondary-color: #4c7f66;
            --accent-color: #3498db;
            --text-color: #333333;
            --text-light: #6c757d;
            --background-color: #f8f9fa;
            --card-bg: #ffffff;
            --border-color: #dee2e6;
            --success-color: #28a745;
            --error-color: #dc3545;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        .counter-container {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            border-radius: 10px;
            box-shadow: var(--shadow);
            padding: 20px;
            text-align: center;
            max-width: 300px;
            margin: 20px auto;
            position: relative;
            overflow: hidden;
        }

        .counter-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            position: relative;
            z-index: 2;
        }

        .counter-value {
            font-size: 48px;
            font-weight: 700;
            margin: 0;
            padding: 10px 0;
            position: relative;
            z-index: 2;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .counter-label {
            font-size: 14px;
            opacity: 0.9;
            margin-top: 5px;
            position: relative;
            z-index: 2;
        }

        .counter-icon {
            position: absolute;
            bottom: -15px;
            right: -15px;
            font-size: 100px;
            opacity: 0.1;
            color: white;
            transform: rotate(-15deg);
            z-index: 1;
        }

        /* Animation for counter updates */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        .counter-update {
            animation: pulse 0.5s ease;
        }

        /* Responsive design */
        @media (max-width: 576px) {
            .counter-container {
                max-width: 250px;
                padding: 15px;
            }
            .counter-value {
                font-size: 36px;
            }
            .counter-icon {
                font-size: 80px;
            }
        }
    </style>
</head>
<body>
    <div class="counter-container" id="userCounter">
        <div class="counter-title">Registered Students</div>
        <div class="counter-value" id="countDisplay"><?php echo number_format($userCount); ?></div>
        <div class="counter-label">Total registrations</div>
        <div class="counter-icon">
            <i class="fas fa-user-graduate"></i>
        </div>
    </div>

    <script>
        // Live counter update functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Function to update the counter
            function updateCounter() {
                fetch('user-counter-ajax.php')
                    .then(response => response.json())
                    .then(data => {
                        const counterElement = document.getElementById('countDisplay');
                        const currentCount = parseInt(counterElement.textContent.replace(/,/g, ''));
                        
                        if (data.count !== currentCount) {
                            // Format the number with commas
                            counterElement.textContent = new Intl.NumberFormat().format(data.count);
                            
                            // Add animation
                            document.getElementById('userCounter').classList.add('counter-update');
                            
                            // Remove animation class after animation completes
                            setTimeout(() => {
                                document.getElementById('userCounter').classList.remove('counter-update');
                            }, 500);
                        }
                    })
                    .catch(error => {
                        console.error('Error updating counter:', error);
                    });
            }
            
            // Update every 5 seconds
            setInterval(updateCounter, 5000);
        });
    </script>
</body>
</html>