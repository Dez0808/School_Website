<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("Location: /CommunityHub/Demo_Login.php");
    exit;
}

include "Demo_DBConnection.php";

// Fetch all students from register table
$query = "SELECT * FROM register ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management - Admin Panel</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #000000;
            color: #ffffff;
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 40px;
        }

        .header {
            margin-bottom: 40px;
        }

        .header h1 {
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 8px;
            background: linear-gradient(135deg, #3b82f6 0%, #06b6d4 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header p {
            color: #888888;
            font-size: 14px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: #0a0a0a;
            border: 1px solid #1a1a1a;
            border-radius: 12px;
            padding: 24px;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            border-color: #3b82f6;
            transform: translateY(-2px);
        }

        .stat-label {
            color: #888888;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 600;
            color: #3b82f6;
        }

        .table-container {
            background: #0a0a0a;
            border: 1px solid #1a1a1a;
            border-radius: 12px;
            overflow: hidden;
        }

        .table-header {
            padding: 24px;
            border-bottom: 1px solid #1a1a1a;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h2 {
            font-size: 18px;
            font-weight: 600;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            background: #000000;
            border: 1px solid #1a1a1a;
            border-radius: 8px;
            padding: 10px 16px;
            color: #ffffff;
            font-size: 14px;
            width: 300px;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            outline: none;
            border-color: #3b82f6;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #000000;
            border-bottom: 1px solid #1a1a1a;
        }

        th {
            padding: 16px 24px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: #888888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 20px 24px;
            border-bottom: 1px solid #1a1a1a;
            font-size: 14px;
            color: #ffffff;
        }

        tbody tr {
            transition: background 0.2s ease;
        }

        tbody tr:hover {
            background: #0f0f0f;
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-admin {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .badge-student {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }

        .badge-enrolled {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.2);
        }

        .action-btn {
            background: transparent;
            border: 1px solid #1a1a1a;
            color: #ffffff;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            transition: all 0.3s ease;
            margin-right: 8px;
        }

        .action-btn:hover {
            background: #3b82f6;
            border-color: #3b82f6;
        }

        .action-btn.delete {
            border-color: #ef4444;
            color: #ef4444;
        }

        .action-btn.delete:hover {
            background: #ef4444;
            color: #ffffff;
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
            backdrop-filter: blur(4px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: #0a0a0a;
            border: 1px solid #1a1a1a;
            border-radius: 12px;
            padding: 32px;
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            margin-bottom: 24px;
        }

        .modal-header h2 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #ffffff;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #888888;
            font-size: 13px;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            background: #000000;
            border: 1px solid #1a1a1a;
            border-radius: 8px;
            padding: 12px 16px;
            color: #ffffff;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #3b82f6;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 32px;
        }

        .btn {
            flex: 1;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary {
            background: #3b82f6;
            color: #ffffff;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        .btn-secondary {
            background: transparent;
            border: 1px solid #1a1a1a;
            color: #ffffff;
        }

        .btn-secondary:hover {
            background: #1a1a1a;
        }

        .profile-pic {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #1a1a1a;
        }

        .student-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .student-details {
            display: flex;
            flex-direction: column;
        }

        .student-name {
            font-weight: 500;
        }

        .student-email {
            font-size: 12px;
            color: #888888;
        }
    </style>
</head>

<body>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="header">
            <h1>Student Management</h1>
            <p>Manage and view all registered students</p>
        </div>

        <?php
        // Calculate statistics
        $total_students = mysqli_num_rows($result);
        $enrolled_query = "SELECT COUNT(*) as count FROM register WHERE Enrolled = 'Enrolled'";
        $enrolled_result = mysqli_query($conn, $enrolled_query);
        $enrolled_count = mysqli_fetch_assoc($enrolled_result)['count'];

        $admin_query = "SELECT COUNT(*) as count FROM register WHERE role = 'admin'";
        $admin_result = mysqli_query($conn, $admin_query);
        $admin_count = mysqli_fetch_assoc($admin_result)['count'];
        ?>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Students</div>
                <div class="stat-value"><?php echo $total_students; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Enrolled</div>
                <div class="stat-value"><?php echo $enrolled_count; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Administrators</div>
                <div class="stat-value"><?php echo $admin_count; ?></div>
            </div>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h2>All Students</h2>
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Search students..." onkeyup="searchTable()">
                </div>
            </div>

            <table id="studentsTable">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>LRN</th>
                        <th>Grade Level</th>
                        <th>Strand</th>
                        <th>Status</th>
                        <th>Role</th>
                        <th>Contact</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    mysqli_data_seek($result, 0); // Reset result pointer
                    while ($row = mysqli_fetch_assoc($result)) {
                        $full_name = $row['First_Name'] . ' ' . $row['Middle_Name'] . ' ' . $row['Last_Name'];
                        $profile_pic = !empty($row['profile_pic']) ? $row['profile_pic'] : 'default-avatar.png';
                        $role_badge = $row['role'] == 'admin' ? 'badge-admin' : 'badge-student';
                        $role_text = $row['role'] == 'admin' ? 'Admin' : 'Student';

                        echo "<tr>
                            <td>
                                <div class='student-info'>
                                    <img src='/CommunityHub/Logged/uploads/{$profile_pic}' alt='Profile' class='profile-pic'>
                                    <div class='student-details'>
                                        <span class='student-name'>{$full_name}</span>
                                        <span class='student-email'>{$row['Email']}</span>
                                    </div>
                                </div>
                            </td>
                            <td>{$row['LRN']}</td>
                            <td>{$row['Grade_Level']}</td>
                            <td>{$row['Strand']}</td>
                            <td><span class='badge badge-enrolled'>{$row['Enrolled']}</span></td>
                            <td><span class='badge {$role_badge}'>{$role_text}</span></td>
                            <td>{$row['Contact']}</td>
                            <td>
                                <button class='action-btn' onclick='editStudent({$row['id']})'>Edit</button>
                                <button class='action-btn delete' onclick='deleteStudent({$row['id']})'>Delete</button>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Student Information</h2>
                <p style="color: #888888; font-size: 14px;">Update student details below</p>
            </div>
            <form id="editForm" method="POST" action="update_student.php">
                <input type="hidden" name="student_id" id="edit_id">

                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="first_name" id="edit_first_name" required>
                </div>

                <div class="form-group">
                    <label>Middle Name</label>
                    <input type="text" name="middle_name" id="edit_middle_name">
                </div>

                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name" id="edit_last_name" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="edit_email" required>
                </div>

                <div class="form-group">
                    <label>LRN</label>
                    <input type="number" name="lrn" id="edit_lrn" required>
                </div>

                <div class="form-group">
                    <label>Age</label>
                    <input type="number" name="age" id="edit_age" required>
                </div>

                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender" id="edit_gender" required>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Contact</label>
                    <input type="number" name="contact" id="edit_contact" required>
                </div>

                <div class="form-group">
                    <label>Date of Birth</label>
                    <input type="date" name="dob" id="edit_dob" required>
                </div>

                <div class="form-group">
                    <label>Grade Level</label>
                    <select name="grade_level" id="edit_grade_level" required>
                        <option value="Grade 11">Grade 11</option>
                        <option value="Grade 12">Grade 12</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Strand</label>
                    <select name="strand" id="edit_strand" required>
                        <option value="STEM">STEM</option>
                        <option value="HUMSS">HUMSS</option>
                        <option value="ABM">ABM</option>
                        <option value="TVL">TVL</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Enrollment Status</label>
                    <select name="enrolled" id="edit_enrolled" required>
                        <option value="Enrolled">Enrolled</option>
                        <option value="Not Enrolled">Not Enrolled</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <select name="role" id="edit_role">
                        <option value="">Student</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <!-- Added password change fields -->
                <div style="border-top: 1px solid #1a1a1a; margin: 24px 0; padding-top: 24px;">
                    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #ffffff;">Change Password (Optional)</h3>
                    <p style="color: #888888; font-size: 13px; margin-bottom: 16px;">Leave blank to keep current password</p>

                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="new_password" id="edit_new_password" placeholder="Enter new password">
                    </div>

                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <input type="password" name="confirm_password" id="edit_confirm_password" placeholder="Confirm new password">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function searchTable() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toUpperCase();
            const table = document.getElementById('studentsTable');
            const tr = table.getElementsByTagName('tr');

            for (let i = 1; i < tr.length; i++) {
                const td = tr[i].getElementsByTagName('td');
                let found = false;

                for (let j = 0; j < td.length; j++) {
                    if (td[j]) {
                        const txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            found = true;
                            break;
                        }
                    }
                }

                tr[i].style.display = found ? '' : 'none';
            }
        }

        function editStudent(id) {
            // Fetch student data via AJAX
            fetch(`get_student.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit_id').value = data.id;
                    document.getElementById('edit_first_name').value = data.First_Name;
                    document.getElementById('edit_middle_name').value = data.Middle_Name;
                    document.getElementById('edit_last_name').value = data.Last_Name;
                    document.getElementById('edit_email').value = data.Email;
                    document.getElementById('edit_lrn').value = data.LRN;
                    document.getElementById('edit_age').value = data.Age;
                    document.getElementById('edit_gender').value = data.Gender;
                    document.getElementById('edit_contact').value = data.Contact;
                    document.getElementById('edit_dob').value = data.DOB;
                    document.getElementById('edit_grade_level').value = data.Grade_Level;
                    document.getElementById('edit_strand').value = data.Strand;
                    document.getElementById('edit_enrolled').value = data.Enrolled;
                    document.getElementById('edit_role').value = data.role;

                    document.getElementById('editModal').classList.add('active');
                });
        }

        function closeModal() {
            document.getElementById('editModal').classList.remove('active');
        }

        function deleteStudent(id) {
            if (confirm('Are you sure you want to delete this student? This action cannot be undone.')) {
                window.location.href = `delete_student.php?id=${id}`;
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>

</html>

<?php
mysqli_close($conn);
?>