<?php
session_start();
require_once 'Demo_DBConnection.php';

// Check if user is logged in and is admin
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("Location: /CommunityHub/Demo_Login.php");
    exit;
}

// Fetch all facilities
$stmt = $conn->prepare("SELECT * FROM facilities ORDER BY building_name, id DESC");
$stmt->execute();
$result = $stmt->get_result();
$facilities = $result->fetch_all(MYSQLI_ASSOC);

// Get unique building names for filter
$buildingStmt = $conn->prepare("SELECT DISTINCT building_name FROM facilities ORDER BY building_name");
$buildingStmt->execute();
$buildingResult = $buildingStmt->get_result();
$buildings = [];
while ($row = $buildingResult->fetch_assoc()) {
    $buildings[] = $row['building_name'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Facilities - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #000;
            color: #fff;
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #333;
        }

        .header h1 {
            font-size: 2rem;
            font-weight: 600;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: #0070f3;
            color: white;
        }

        .btn-primary:hover {
            background: #0051cc;
            transform: translateY(-2px);
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #111;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 20px;
        }

        .stat-card h3 {
            font-size: 0.875rem;
            color: #888;
            margin-bottom: 8px;
        }

        .stat-card p {
            font-size: 2rem;
            font-weight: 600;
            color: #0070f3;
        }

        .filters {
            background: #111;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .filters select,
        .filters input {
            padding: 10px 15px;
            background: #000;
            border: 1px solid #333;
            border-radius: 8px;
            color: #fff;
            font-size: 0.95rem;
        }

        .table-container {
            background: #111;
            border: 1px solid #333;
            border-radius: 12px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #000;
            border-bottom: 1px solid #333;
        }

        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 0.875rem;
            color: #888;
            text-transform: uppercase;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #222;
        }

        tr:hover {
            background: #0a0a0a;
        }

        .facility-image {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
        }

        .features-list {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }

        .feature-tag {
            background: #1a1a1a;
            border: 1px solid #333;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.75rem;
            color: #888;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.875rem;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: #111;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 30px;
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #333;
        }

        .modal-header h2 {
            font-size: 1.5rem;
        }

        .close-btn {
            background: none;
            border: none;
            color: #888;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #888;
            font-size: 0.875rem;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            background: #000;
            border: 1px solid #333;
            border-radius: 8px;
            color: #fff;
            font-size: 0.95rem;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 25px;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .filters {
                flex-direction: column;
                align-items: stretch;
            }

            table {
                font-size: 0.875rem;
            }

            th, td {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="header">
            <h1><i class="fas fa-building"></i> Manage Facilities</h1>
            <button class="btn btn-primary" onclick="openAddModal()">
                <i class="fas fa-plus"></i> Add New Facility
            </button>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Facilities</h3>
                <p><?php echo count($facilities); ?></p>
            </div>
            <div class="stat-card">
                <h3>Buildings</h3>
                <p><?php echo count($buildings); ?></p>
            </div>
        </div>

        <div class="filters">
            <select id="buildingFilter" onchange="filterFacilities()">
                <option value="">All Buildings</option>
                <?php foreach ($buildings as $building): ?>
                    <option value="<?php echo htmlspecialchars($building); ?>">
                        <?php echo htmlspecialchars($building); ?> Building
                    </option>
                <?php endforeach; ?>
            </select>
            <input type="text" id="searchInput" placeholder="Search facilities..." onkeyup="filterFacilities()">
        </div>

        <div class="table-container">
            <table id="facilitiesTable">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Building</th>
                        <th>Facility Name</th>
                        <th>Description</th>
                        <th>Features</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($facilities as $facility): ?>
                        <tr data-building="<?php echo htmlspecialchars($facility['building_name']); ?>">
                            <td>
                                <img src="<?php echo htmlspecialchars($facility['image_path']); ?>" 
                                     alt="<?php echo htmlspecialchars($facility['facility_name']); ?>" 
                                     class="facility-image">
                            </td>
                            <td><?php echo htmlspecialchars($facility['building_name']); ?></td>
                            <td><strong><?php echo htmlspecialchars($facility['facility_name']); ?></strong></td>
                            <td><?php echo htmlspecialchars(substr($facility['description'], 0, 100)) . '...'; ?></td>
                            <td>
                                <div class="features-list">
                                    <?php 
                                    $features = explode(',', $facility['features']);
                                    foreach (array_slice($features, 0, 3) as $feature): 
                                    ?>
                                        <span class="feature-tag"><?php echo htmlspecialchars(trim($feature)); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td>
                                <div class="actions">
                                    <button class="btn btn-sm btn-primary" onclick='editFacility(<?php echo json_encode($facility); ?>)'>
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteFacility(<?php echo $facility['id']; ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div id="facilityModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Add New Facility</h2>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <form id="facilityForm" enctype="multipart/form-data">
                <input type="hidden" id="facilityId" name="id">
                
                <div class="form-group">
                    <label for="buildingName">Building Name *</label>
                    <input type="text" id="buildingName" name="building_name" required>
                </div>

                <div class="form-group">
                    <label for="facilityName">Facility Name *</label>
                    <input type="text" id="facilityName" name="facility_name" required>
                </div>

                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" required></textarea>
                </div>

                <div class="form-group">
                    <label for="imagePath">Image Path *</label>
                    <input type="text" id="imagePath" name="image_path" required placeholder="/CommunityHub/photos/image.jpg">
                </div>

                <div class="form-group">
                    <label for="features">Features (comma-separated) *</label>
                    <input type="text" id="features" name="features" required placeholder="Feature 1,Feature 2,Feature 3">
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Save Facility
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Add New Facility';
            document.getElementById('facilityForm').reset();
            document.getElementById('facilityId').value = '';
            document.getElementById('facilityModal').classList.add('active');
        }

        function editFacility(facility) {
            document.getElementById('modalTitle').textContent = 'Edit Facility';
            document.getElementById('facilityId').value = facility.id;
            document.getElementById('buildingName').value = facility.building_name;
            document.getElementById('facilityName').value = facility.facility_name;
            document.getElementById('description').value = facility.description;
            document.getElementById('imagePath').value = facility.image_path;
            document.getElementById('features').value = facility.features;
            document.getElementById('facilityModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('facilityModal').classList.remove('active');
        }

        function deleteFacility(id) {
            if (confirm('Are you sure you want to delete this facility?')) {
                fetch('facility_actions.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'delete', id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error deleting facility: ' + data.message);
                    }
                });
            }
        }

        document.getElementById('facilityForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const id = document.getElementById('facilityId').value;
            formData.append('action', id ? 'update' : 'add');

            fetch('facility_actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            });
        });

        function filterFacilities() {
            const buildingFilter = document.getElementById('buildingFilter').value.toLowerCase();
            const searchInput = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.querySelectorAll('#facilitiesTable tbody tr');

            rows.forEach(row => {
                const building = row.getAttribute('data-building').toLowerCase();
                const text = row.textContent.toLowerCase();
                const matchesBuilding = !buildingFilter || building === buildingFilter;
                const matchesSearch = !searchInput || text.includes(searchInput);

                row.style.display = matchesBuilding && matchesSearch ? '' : 'none';
            });
        }
    </script>
</body>
</html>
