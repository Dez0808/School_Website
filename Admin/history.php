<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("Location: /CommunityHub/Demo_Login.php");
    exit;
}
include "Demo_DBConnection.php";

$searchQuery = "";
if (isset($_GET['search'])) {
    $searchQuery = mysqli_real_escape_string($conn, $_GET['search']);
}

$query = "SELECT *, 
          COALESCE(Request_Letter, '') as Request_Letter,
          COALESCE(Guardian_id, '') as Guardian_id
          FROM history WHERE 
          First_Name LIKE '%$searchQuery%' OR 
          Middle_Name LIKE '%$searchQuery%' OR 
          Last_Name LIKE '%$searchQuery%' OR 
          Email LIKE '%$searchQuery%' OR 
          Section LIKE '%$searchQuery%' OR 
          Adviser LIKE '%$searchQuery%' OR 
          Strand LIKE '%$searchQuery%' OR 
          Purpose LIKE '%$searchQuery%' OR 
          Document LIKE '%$searchQuery%' OR 
          Certificate LIKE '%$searchQuery%' OR 
          Status LIKE '%$searchQuery%' 
          ORDER BY id DESC";

$result = mysqli_query($conn, $query);

// Count statistics
$acceptedCount = 0;
$rejectedCount = 0;
mysqli_data_seek($result, 0);
while ($row = mysqli_fetch_assoc($result)) {
    if ($row['Status'] == 'Accepted') $acceptedCount++;
    if ($row['Status'] == 'Rejected') $rejectedCount++;
}
mysqli_data_seek($result, 0);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History - Admin Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #000000;
            color: #ffffff;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            margin-left: 240px;
            overflow-x: hidden;
        }

        .container {
            padding: 32px;
            padding-right: 32px;
            width: calc(100% - 64px);
        }

        header {
            background-color: #0a0a0a;
            border-bottom: 1px solid #1a1a1a;
            padding: 20px 32px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        h1 {
            font-size: 24px;
            font-weight: 600;
            letter-spacing: -0.02em;
        }

        .search-container {
            position: relative;
        }

        .search-input {
            background-color: #1a1a1a;
            border: 1px solid #2a2a2a;
            border-radius: 8px;
            color: #ffffff;
            padding: 10px 16px 10px 40px;
            font-size: 14px;
            width: 300px;
            transition: all 0.2s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: #3b82f6;
            background-color: #0a0a0a;
        }

        .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: #666666;
        }

        .container {
            padding: 32px;
        }

        .stats-bar {
            display: flex;
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background-color: #0a0a0a;
            border: 1px solid #1a1a1a;
            border-radius: 8px;
            padding: 16px 20px;
            flex: 1;
        }

        .stat-label {
            font-size: 12px;
            color: #888888;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 600;
            color: #ffffff;
        }

        .stat-card.accepted .stat-value {
            color: #10b981;
        }

        .stat-card.rejected .stat-value {
            color: #ef4444;
        }

        .table-container {
            background-color: #0a0a0a;
            border: 1px solid #1a1a1a;
            border-radius: 12px;
            overflow-x: auto;
            overflow-y: hidden;
            margin-right: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1400px;
        }

        thead {
            background-color: #0a0a0a;
            border-bottom: 1px solid #1a1a1a;
        }

        th {
            padding: 16px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: #888888;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            white-space: nowrap;
        }

        th:nth-child(1) { min-width: 50px; }
        th:nth-child(2) { min-width: 120px; }
        th:nth-child(3) { min-width: 150px; }
        th:nth-child(4) { min-width: 100px; }
        th:nth-child(5) { min-width: 100px; }
        th:nth-child(6) { min-width: 120px; }
        th:nth-child(7) { min-width: 120px; }
        th:nth-child(8) { min-width: 150px; }
        th:nth-child(9) { min-width: 100px; }
        th:nth-child(10) { min-width: 130px; }
        th:nth-child(11) { min-width: 100px; }

        tbody tr {
            border-bottom: 1px solid #1a1a1a;
            transition: background-color 0.2s ease;
        }

        tbody tr:hover {
            background-color: #0f0f0f;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        td {
            padding: 16px;
            font-size: 14px;
            color: #cccccc;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        td:nth-child(8) { white-space: normal; }
        td:nth-child(9) { white-space: normal; overflow: visible; }
        td:nth-child(11) { white-space: normal; overflow: visible; }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .status-accepted {
            background-color: rgba(16, 185, 129, 0.1);
            color: #10b981;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .status-rejected {
            background-color: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .timestamp {
            color: #666666;
            font-size: 13px;
        }

        .empty-state {
            text-align: center;
            padding: 64px 32px;
            color: #666666;
        }

        .empty-state svg {
            width: 64px;
            height: 64px;
            margin-bottom: 16px;
            opacity: 0.3;
        }

        /* Image viewer styles */
        .image-gallery {
            display: flex;
            gap: 8px;
        }

        .thumbnail {
            width: 40px;
            height: 40px;
            border-radius: 6px;
            cursor: pointer;
            background-color: #1a1a1a;
            border: 1px solid #2a2a2a;
            overflow: hidden;
            transition: all 0.2s ease;
        }

        .thumbnail:hover {
            border-color: #3b82f6;
            transform: scale(1.05);
        }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.95);
            animation: fadeIn 0.3s ease;
        }

        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .modal-content {
            position: relative;
            max-width: 90vw;
            max-height: 90vh;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-content img,
        .modal-content iframe {
            max-width: 100%;
            max-height: 85vh;
            border-radius: 8px;
            object-fit: contain;
        }

        .modal-content iframe {
            width: 90vw;
            height: 85vh;
        }

        .close-btn {
            position: absolute;
            top: -40px;
            right: 0;
            font-size: 36px;
            font-weight: bold;
            color: #ffffff;
            cursor: pointer;
            background: none;
            border: none;
            padding: 0;
            transition: color 0.2s ease;
        }

        .close-btn:hover {
            color: #3b82f6;
        }

        .nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            border: none;
            font-size: 32px;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 4px;
            transition: all 0.2s ease;
            z-index: 10;
        }

        .nav-btn:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .nav-btn.prev {
            left: -60px;
        }

        .nav-btn.next {
            right: -60px;
        }
    </style>
</head>
<body>
    <?php include "sidebar.php"; ?>
    
    <header>
        <div class="header-content">
            <h1>Request History</h1>
            <form method="GET" action="" class="search-container">
                <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" placeholder="Search history..." class="search-input" value="<?php echo htmlspecialchars($searchQuery); ?>">
            </form>
        </div>
    </header>

    <div class="container">
        <div class="stats-bar">
            <div class="stat-card">
                <div class="stat-label">Total Processed</div>
                <div class="stat-value"><?php echo mysqli_num_rows($result); ?></div>
            </div>
            <div class="stat-card accepted">
                <div class="stat-label">Accepted</div>
                <div class="stat-value"><?php echo $acceptedCount; ?></div>
            </div>
            <div class="stat-card rejected">
                <div class="stat-label">Rejected</div>
                <div class="stat-value"><?php echo $rejectedCount; ?></div>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Section</th>
                        <th>Strand</th>
                        <th>Document</th>
                        <th>Certificate</th>
                        <th>Purpose</th>
                        <th>Attachments</th>
                        <th>Processed</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $fullName = $row['First_Name'] . ' ' . $row['Middle_Name'] . ' ' . $row['Last_Name'];
                            $statusClass = $row['Status'] == 'Accepted' ? 'status-accepted' : 'status-rejected';
                            
                            // Check if Request_Letter and Guardian_id exist
                            $request_letter = isset($row['Request_Letter']) ? $row['Request_Letter'] : '';
                            $guardian_id = isset($row['Guardian_id']) ? $row['Guardian_id'] : '';
                    ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($fullName); ?></td>
                            <td><?php echo htmlspecialchars($row['Email']); ?></td>
                            <td><?php echo htmlspecialchars($row['Section']); ?></td>
                            <td><?php echo htmlspecialchars($row['Strand']); ?></td>
                            <td><?php echo htmlspecialchars($row['Document']); ?></td>
                            <td><?php echo htmlspecialchars($row['Certificate']); ?></td>
                            <td><?php echo htmlspecialchars($row['Purpose']); ?></td>
                            <td>
                                <div class="image-gallery">
                                    <?php if (!empty($request_letter)): ?>
                                        <div class="thumbnail" onclick="openModal('../Logged/uploads/documents/<?php echo urlencode($request_letter); ?>')">
                                            <img src="../Logged/uploads/documents/<?php echo urlencode($request_letter); ?>" alt="Request Letter" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2240%22 height=%2240%22 viewBox=%220 0 24 24%22 fill=%22%23666%22%3E%3Cpath d=%22M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z%22/%3E%3C/svg%3E'">
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!empty($guardian_id)): ?>
                                        <div class="thumbnail" onclick="openModal('../Logged/uploads/documents/<?php echo urlencode($guardian_id); ?>')">
                                            <img src="../Logged/uploads/documents/<?php echo urlencode($guardian_id); ?>" alt="Guardian ID" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2240%22 height=%2240%22 viewBox=%220 0 24 24%22 fill=%22%23666%22%3E%3Cpath d=%22M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z%22/%3E%3C/svg%3E'">
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="timestamp"><?php echo htmlspecialchars($row['Added']); ?></td>
                            <td>
                                <span class="status-badge <?php echo $statusClass; ?>">
                                    <?php echo htmlspecialchars($row['Status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="11">
                                <div class="empty-state">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p>No history records found</p>
                                </div>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="modal">
        <div class="modal-content">
            <button class="close-btn" onclick="closeModal()">&times;</button>
            <button class="nav-btn prev" onclick="changeImage(-1)">&#10094;</button>
            <img id="modalImage" src="" alt="Expanded view" style="display: none;">
            <iframe id="modalPDF" src="" style="display: none;"></iframe>
            <button class="nav-btn next" onclick="changeImage(1)">&#10095;</button>
        </div>
    </div>

    <script>
        let currentImages = [];
        let currentIndex = 0;

        function openModal(imagePath) {
            const modal = document.getElementById('imageModal');
            const modalImage = document.getElementById('modalImage');
            const modalPDF = document.getElementById('modalPDF');
            
            // Get all images from the current row
            const row = event.target.closest('tr');
            currentImages = [];
            const thumbnails = row.querySelectorAll('.thumbnail img');
            thumbnails.forEach(img => {
                const src = img.src;
                if (src && !src.includes('data:image')) {
                    currentImages.push(src);
                }
            });
            
            // Find current index
            currentIndex = currentImages.findIndex(img => img === imagePath);
            if (currentIndex === -1) currentIndex = 0;

            // Display image or PDF
            const ext = imagePath.split('.').pop().toLowerCase();
            if (ext === 'pdf') {
                modalImage.style.display = 'none';
                modalPDF.style.display = 'block';
                modalPDF.src = imagePath;
            } else {
                modalImage.style.display = 'block';
                modalPDF.style.display = 'none';
                modalImage.src = imagePath;
            }

            // Show navigation buttons only if multiple images
            document.querySelectorAll('.nav-btn').forEach(btn => {
                btn.style.display = currentImages.length > 1 ? 'block' : 'none';
            });

            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            const modal = document.getElementById('imageModal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        function changeImage(direction) {
            currentIndex += direction;
            if (currentIndex >= currentImages.length) currentIndex = 0;
            if (currentIndex < 0) currentIndex = currentImages.length - 1;

            const modalImage = document.getElementById('modalImage');
            const modalPDF = document.getElementById('modalPDF');
            const imagePath = currentImages[currentIndex];
            const ext = imagePath.split('.').pop().toLowerCase();

            if (ext === 'pdf') {
                modalImage.style.display = 'none';
                modalPDF.style.display = 'block';
                modalPDF.src = imagePath;
            } else {
                modalImage.style.display = 'block';
                modalPDF.style.display = 'none';
                modalImage.src = imagePath;
            }
        }

        // Close modal when clicking outside
        document.getElementById('imageModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            const modal = document.getElementById('imageModal');
            if (modal.classList.contains('active')) {
                if (e.key === 'ArrowLeft') changeImage(-1);
                if (e.key === 'ArrowRight') changeImage(1);
                if (e.key === 'Escape') closeModal();
            }
        });

        // Mark active sidebar item
        document.getElementById('history').classList.add('active');
    </script>
</body>
</html>
