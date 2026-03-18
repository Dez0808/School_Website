<?php
session_start();
require_once 'Demo_DBConnection.php';

// Check if user is logged in and is admin
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("Location: /CommunityHub/Demo_Login.php");
    exit;
}

// Fetch all research papers
$stmt = $conn->prepare("SELECT * FROM research_papers ORDER BY year_uploaded DESC, strand, id DESC");
$stmt->execute();
$result = $stmt->get_result();
$papers = $result->fetch_all(MYSQLI_ASSOC);

// Get statistics
$statsStmt = $conn->prepare("
    SELECT 
        strand,
        COUNT(*) as count,
        MAX(year_uploaded) as latest_year
    FROM research_papers 
    GROUP BY strand
");
$statsStmt->execute();
$statsResult = $statsStmt->get_result();
$stats = $statsResult->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Research Papers - Admin Panel</title>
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

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.875rem;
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
        }

        .stat-card.stem p { color: #3b82f6; }
        .stat-card.humms p { color: #8b5cf6; }
        .stat-card.abm p { color: #10b981; }
        .stat-card.tvl p { color: #f59e0b; }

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

        .strand-badge {
            padding: 6px 12px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }

        .strand-badge.stem { background: rgba(59, 130, 246, 0.2); color: #3b82f6; }
        .strand-badge.humms { background: rgba(139, 92, 246, 0.2); color: #8b5cf6; }
        .strand-badge.abm { background: rgba(16, 185, 129, 0.2); color: #10b981; }
        .strand-badge.tvl { background: rgba(245, 158, 11, 0.2); color: #f59e0b; }

        .actions {
            display: flex;
            gap: 10px;
        }

        .link-preview {
            color: #0070f3;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .link-preview:hover {
            text-decoration: underline;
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
            <h1><i class="fas fa-file-alt"></i> Manage Research Papers</h1>
            <button class="btn btn-primary" onclick="openAddModal()">
                <i class="fas fa-plus"></i> Add Research Paper
            </button>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Papers</h3>
                <p><?php echo count($papers); ?></p>
            </div>
            <?php foreach ($stats as $stat): ?>
                <div class="stat-card <?php echo strtolower($stat['strand']); ?>">
                    <h3><?php echo $stat['strand']; ?></h3>
                    <p><?php echo $stat['count']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="filters">
            <select id="strandFilter" onchange="filterPapers()">
                <option value="">All Strands</option>
                <option value="STEM">STEM</option>
                <option value="HUMMS">HUMMS</option>
                <option value="ABM">ABM</option>
                <option value="TVL">TVL</option>
            </select>
            <select id="yearFilter" onchange="filterPapers()">
                <option value="">All Years</option>
                <?php 
                $years = array_unique(array_column($papers, 'year_uploaded'));
                rsort($years);
                foreach ($years as $year): 
                ?>
                    <option value="<?php echo $year; ?>"><?php echo $year; ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" id="searchInput" placeholder="Search papers..." onkeyup="filterPapers()">
        </div>

        <div class="table-container">
            <table id="papersTable">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Section</th>
                        <th>Strand</th>
                        <th>Year</th>
                        <th>Link</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($papers as $paper): ?>
                        <tr data-strand="<?php echo $paper['strand']; ?>" data-year="<?php echo $paper['year_uploaded']; ?>">
                            <td><strong><?php echo htmlspecialchars($paper['title']); ?></strong></td>
                            <td><?php echo htmlspecialchars($paper['section']); ?></td>
                            <td>
                                <span class="strand-badge <?php echo strtolower($paper['strand']); ?>">
                                    <?php echo $paper['strand']; ?>
                                </span>
                            </td>
                            <td><?php echo $paper['year_uploaded']; ?></td>
                            <td>
                                <a href="<?php echo htmlspecialchars($paper['link']); ?>" target="_blank" class="link-preview">
                                    <i class="fas fa-external-link-alt"></i> View
                                </a>
                            </td>
                            <td>
                                <div class="actions">
                                    <button class="btn btn-sm btn-primary" onclick='editPaper(<?php echo json_encode($paper); ?>)'>
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deletePaper(<?php echo $paper['id']; ?>)">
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
    <div id="paperModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Add Research Paper</h2>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <form id="paperForm">
                <input type="hidden" id="paperId" name="id">
                
                <div class="form-group">
                    <label for="title">Title *</label>
                    <input type="text" id="title" name="title" required>
                </div>

                <div class="form-group">
                    <label for="link">Link *</label>
                    <input type="url" id="link" name="link" required placeholder="https://...">
                </div>

                <div class="form-group">
                    <label for="section">Section/Group *</label>
                    <input type="text" id="section" name="section" required placeholder="Group 1">
                </div>

                <div class="form-group">
                    <label for="strand">Strand *</label>
                    <select id="strand" name="strand" required>
                        <option value="">Select Strand</option>
                        <option value="STEM">STEM</option>
                        <option value="HUMMS">HUMMS</option>
                        <option value="ABM">ABM</option>
                        <option value="TVL">TVL</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="yearUploaded">Year Uploaded *</label>
                    <input type="number" id="yearUploaded" name="year_uploaded" required min="2020" max="2030" value="<?php echo date('Y'); ?>">
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Save Paper
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Add Research Paper';
            document.getElementById('paperForm').reset();
            document.getElementById('paperId').value = '';
            document.getElementById('paperModal').classList.add('active');
        }

        function editPaper(paper) {
            document.getElementById('modalTitle').textContent = 'Edit Research Paper';
            document.getElementById('paperId').value = paper.id;
            document.getElementById('title').value = paper.title;
            document.getElementById('link').value = paper.link;
            document.getElementById('section').value = paper.section;
            document.getElementById('strand').value = paper.strand;
            document.getElementById('yearUploaded').value = paper.year_uploaded;
            document.getElementById('paperModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('paperModal').classList.remove('active');
        }

        function deletePaper(id) {
            if (confirm('Are you sure you want to delete this research paper?')) {
                fetch('research_actions.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'delete', id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error deleting paper: ' + data.message);
                    }
                });
            }
        }

        document.getElementById('paperForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const id = document.getElementById('paperId').value;
            formData.append('action', id ? 'update' : 'add');

            fetch('research_actions.php', {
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

        function filterPapers() {
            const strandFilter = document.getElementById('strandFilter').value;
            const yearFilter = document.getElementById('yearFilter').value;
            const searchInput = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.querySelectorAll('#papersTable tbody tr');

            rows.forEach(row => {
                const strand = row.getAttribute('data-strand');
                const year = row.getAttribute('data-year');
                const text = row.textContent.toLowerCase();
                
                const matchesStrand = !strandFilter || strand === strandFilter;
                const matchesYear = !yearFilter || year === yearFilter;
                const matchesSearch = !searchInput || text.includes(searchInput);

                row.style.display = matchesStrand && matchesYear && matchesSearch ? '' : 'none';
            });
        }
    </script>
</body>
</html>
