<?php
session_start();

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("Location: /CommunityHub/Demo_Login.php");
    exit;
}

$alertMessage = '';
$alertType = '';

if (isset($_POST["registrar"])) {
    $fname = $_POST["fname"];
    $mname = $_POST["mname"];
    $lname = $_POST["lname"];
    $email = $_POST["email"];
    $purpose = isset($_POST["purpose"]) ? $_POST["purpose"] : [];
    $picked = implode(",", $purpose);
    $strands = $_POST["strands"];
    $section = $_POST["section"];
    $adviser = $_POST["adviser"];
    $document = $_POST["document"];
    $certs = $_POST["certs"];

    $errors = array();

    if (empty($fname) || empty($mname) || empty($lname) || empty($email) || empty($picked) || empty($adviser) || empty($strands) || empty($section)) {
        array_push($errors, "All fields are required.");
    }

    if (empty($purpose)) {
        array_push($errors, "Required purpose of request.");
    }

    if (empty($document)) {
        array_push($errors, "Choose a document.");
    }

    // Check file uploads
    $request_letter = '';
    $guardian_id = '';

    // Handle Request Letter upload
    if (isset($_FILES['request_letter']) && $_FILES['request_letter']['error'] === UPLOAD_ERR_OK) {
        $filename = time() . '_' . basename($_FILES['request_letter']['name']);
        $upload_dir = 'uploads/documents/';
        
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        if (move_uploaded_file($_FILES['request_letter']['tmp_name'], $upload_dir . $filename)) {
            $request_letter = $filename;
        } else {
            array_push($errors, "Failed to upload request letter.");
        }
    } else {
        array_push($errors, "Request letter is required.");
    }

    // Handle Guardian ID upload
    if (isset($_FILES['guardian_id']) && $_FILES['guardian_id']['error'] === UPLOAD_ERR_OK) {
        $filename = time() . '_guardian_' . basename($_FILES['guardian_id']['name']);
        $upload_dir = 'uploads/documents/';
        
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        if (move_uploaded_file($_FILES['guardian_id']['tmp_name'], $upload_dir . $filename)) {
            $guardian_id = $filename;
        } else {
            array_push($errors, "Failed to upload guardian ID.");
        }
    } else {
        array_push($errors, "Guardian ID is required.");
    }

    include "Demo_DBConnection.php";

    if (count($errors) > 0) {
        $alertMessage = implode(" ", $errors);
        $alertType = 'error';
    } else {
        $sql = "INSERT INTO registrar (First_name, Middle_Name, Last_Name, Email, Purpose, Strand, Section, Adviser, Document, Certificate, Request_Letter, Guardian_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_stmt_init($conn);

        if (mysqli_stmt_prepare($stmt, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssssssssssss", $fname, $mname, $lname, $email, $picked, $strands, $section, $adviser, $document, $certs, $request_letter, $guardian_id);

            if (mysqli_stmt_execute($stmt)) {
                $alertMessage = "Request Sent Successfully.";
                $alertType = 'success';
            } else {
                $alertMessage = "Error executing query: " . mysqli_error($conn);
                $alertType = 'error';
            }
        } else {
            $alertMessage = "Error preparing statement: " . mysqli_error($conn);
            $alertType = 'error';
        }

        mysqli_stmt_close($stmt);
        mysqli_close($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="/CommunityHub/photos/Lagro_High_School_logo.png">
    <title>Registrar Request Form</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #f0f9f4 0%, #e8f5e9 50%, #f5fdf7 100%);
            min-height: 100vh;
            line-height: 1.6;
        }

        /* Main Container */
        .main-container {
            max-width: 920px;
            margin: 0 auto;
            padding: 60px 24px 80px;
        }

        .form-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .form-header h1 {
            color: #0d3b2e;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .form-header p {
            color: #5a6c64;
            font-size: 17px;
            font-weight: 400;
        }

        /* Improved alert styles with better positioning and animations */
        .alert {
            padding: 18px 24px;
            border-radius: 12px;
            margin-bottom: 32px;
            font-weight: 500;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.4s ease-out;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert::before {
            content: '';
            width: 24px;
            height: 24px;
            flex-shrink: 0;
        }

        .alert-success {
            background: linear-gradient(135deg, #d4f4dd 0%, #c8f0d4 100%);
            color: #0d5c2c;
            border: 1px solid #9ee2b8;
        }

        .alert-success::before {
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%230d5c2c'%3E%3Cpath d='M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z'/%3E%3C/svg%3E") no-repeat center;
            background-size: contain;
        }

        .alert-error {
            background: linear-gradient(135deg, #ffe5e5 0%, #ffd6d6 100%);
            color: #8b1e1e;
            border: 1px solid #ffb3b3;
        }

        .alert-error::before {
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%238b1e1e'%3E%3Cpath d='M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z'/%3E%3C/svg%3E") no-repeat center;
            background-size: contain;
        }

        /* Enhanced form card with better shadows and spacing */
        .form-card {
            background: white;
            border-radius: 20px;
            padding: 48px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04), 0 8px 32px rgba(0, 0, 0, 0.06);
            margin-bottom: 24px;
            border: 1px solid rgba(13, 59, 46, 0.06);
            transition: box-shadow 0.3s ease;
        }

        .form-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06), 0 12px 40px rgba(0, 0, 0, 0.08);
        }

        .section-title {
            color: #0d3b2e;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 2px solid #e8f5e9;
            letter-spacing: -0.3px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
            margin-bottom: 0;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            color: #0d3b2e;
            font-weight: 600;
            margin-bottom: 10px;
            font-size: 15px;
        }

        /* Refined input styles with better focus states */
        .form-control {
            padding: 14px 18px;
            border: 2px solid #d8e8df;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.2s ease;
            background-color: #fafcfb;
            color: #0d3b2e;
            font-family: inherit;
        }

        .form-control:hover {
            border-color: #b8d8c5;
            background-color: #ffffff;
        }

        .form-control:focus {
            outline: none;
            border-color: #2d7a4f;
            background-color: white;
            box-shadow: 0 0 0 4px rgba(45, 122, 79, 0.08);
        }

        select.form-control {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%230d3b2e' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 20px;
            padding-right: 44px;
        }

        /* Modern checkbox and radio styles */
        .checkbox-group,
        .radio-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .checkbox-item,
        .radio-item {
            display: flex;
            align-items: center;
            padding: 16px 18px;
            border: 2px solid #d8e8df;
            border-radius: 12px;
            transition: all 0.2s ease;
            cursor: pointer;
            background-color: #fafcfb;
        }

        .checkbox-item:hover,
        .radio-item:hover {
            border-color: #2d7a4f;
            background-color: #f5fdf7;
            transform: translateX(4px);
        }

        .checkbox-item input:checked + label,
        .radio-item input:checked + label {
            font-weight: 600;
        }

        .checkbox-item:has(input:checked),
        .radio-item:has(input:checked) {
            border-color: #2d7a4f;
            background-color: #e8f5e9;
            box-shadow: 0 2px 8px rgba(45, 122, 79, 0.12);
        }

        .checkbox-item input,
        .radio-item input {
            width: 22px;
            height: 22px;
            margin-right: 14px;
            cursor: pointer;
            accent-color: #2d7a4f;
            flex-shrink: 0;
        }

        .checkbox-item label,
        .radio-item label {
            cursor: pointer;
            margin: 0;
            color: #0d3b2e;
            font-weight: 500;
            font-size: 15px;
        }

        /* Enhanced file upload styling */
        .file-upload {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .file-upload input[type="file"] {
            width: 100%;
            padding: 16px;
            border: 2px dashed #2d7a4f;
            border-radius: 12px;
            cursor: pointer;
            background-color: #f5fdf7;
            transition: all 0.3s ease;
            font-size: 14px;
            color: #0d3b2e;
        }

        .file-upload input[type="file"]:hover {
            background-color: #e8f5e9;
            border-color: #1f5a38;
        }

        .file-upload input[type="file"]::file-selector-button {
            padding: 10px 20px;
            border: none;
            background: #2d7a4f;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            margin-right: 16px;
            transition: all 0.2s ease;
        }

        .file-upload input[type="file"]::file-selector-button:hover {
            background: #1f5a38;
            transform: translateY(-1px);
        }

        /* Modern submit button with better hover effects */
        .submit-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #2d7a4f 0%, #1f5a38 100%);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 16px rgba(45, 122, 79, 0.3);
            letter-spacing: 0.3px;
            margin-top: 16px;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(45, 122, 79, 0.4);
            background: linear-gradient(135deg, #1f5a38 0%, #164429 100%);
        }

        .submit-btn:active {
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(45, 122, 79, 0.3);
        }

        /* Hidden Section */
        .hidden {
            display: none;
        }

        /* Better helper text styling */
        .helper-text {
            color: #5a6c64;
            margin-bottom: 16px;
            font-size: 14px;
            font-weight: 500;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .main-container {
                padding: 40px 20px 60px;
            }

            .form-card {
                padding: 32px 24px;
                border-radius: 16px;
            }

            .form-grid-2 {
                grid-template-columns: 1fr;
            }

            .form-header h1 {
                font-size: 28px;
            }

            .form-header p {
                font-size: 15px;
            }

            .section-title {
                font-size: 20px;
            }
        }

        @media (max-width: 480px) {
            .main-container {
                padding: 32px 16px 48px;
            }

            .form-card {
                padding: 24px 20px;
            }

            .form-header h1 {
                font-size: 24px;
            }

            .submit-btn {
                font-size: 16px;
                padding: 16px;
            }
        }
    </style>
</head>

<body>
    <?php include "includes/header.php"; ?>

    <div class="main-container">
        <div class="form-header">
            <h1>Document Request Form</h1>
            <p>Please fill out all required fields to submit your document request</p>
        </div>

        <?php
        if (!empty($alertMessage)) {
            $alertClass = $alertType === 'success' ? 'alert-success' : 'alert-error';
            echo "<div class='alert $alertClass'>$alertMessage</div>";
        }
        ?>

        <form action="Demo_Registrar.php" method="post" enctype="multipart/form-data">
            <div class="form-card">
                <h2 class="section-title">Student Information</h2>
                <div class="form-grid">
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="fname">First Name *</label>
                            <input type="text" id="fname" name="fname" class="form-control" placeholder="e.g. John" required>
                        </div>
                        <div class="form-group">
                            <label for="mname">Middle Name *</label>
                            <input type="text" id="mname" name="mname" class="form-control" placeholder="e.g. Jane" required>
                        </div>
                    </div>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="lname">Last Name *</label>
                            <input type="text" id="lname" name="lname" class="form-control" placeholder="e.g. Doe" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="e.g. john@gmail.com" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <h2 class="section-title">Class Information</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="strands">Class Strand *</label>
                        <select id="strands" name="strands" class="form-control" required>
                            <option value="">Select Strand</option>
                            <option value="STEM">STEM</option>
                            <option value="HUMMS">HUMMS</option>
                            <option value="ABM">ABM</option>
                            <option value="TVL">TVL</option>
                        </select>
                    </div>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="section">Section *</label>
                            <input type="text" id="section" name="section" class="form-control" placeholder="Enter your section" required>
                        </div>
                        <div class="form-group">
                            <label for="adviser">Adviser Name *</label>
                            <input type="text" id="adviser" name="adviser" class="form-control" placeholder="Enter adviser's name" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <h2 class="section-title">Purpose of Request</h2>
                <p class="helper-text">Select all that apply *</p>
                <div class="checkbox-group">
                    <div class="checkbox-item">
                        <input type="checkbox" id="purpose1" name="purpose[]" value="Enrollment">
                        <label for="purpose1">Enrollment</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" id="purpose2" name="purpose[]" value="Collage/University Admission">
                        <label for="purpose2">College/University Admission</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" id="purpose3" name="purpose[]" value="Transfer">
                        <label for="purpose3">School Transfer</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" id="purpose4" name="purpose[]" value="Academic Purpose">
                        <label for="purpose4">Academic Purpose</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" id="purpose5" name="purpose[]" value="Personal Purpose">
                        <label for="purpose5">Personal Purpose</label>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <h2 class="section-title">Requested Document</h2>
                <p class="helper-text">Choose one document type *</p>
                <div class="radio-group">
                    <div class="radio-item">
                        <input type="radio" id="doc1" name="document" value="Form 137/sf10" class="doc-radio">
                        <label for="doc1">Form 137/SF10</label>
                    </div>
                    <div class="radio-item">
                        <input type="radio" id="doc2" name="document" value="Sf9(Card)" class="doc-radio">
                        <label for="doc2">SF9 (Report Card)</label>
                    </div>
                    <div class="radio-item">
                        <input type="radio" id="doc3" name="document" value="Certification" class="doc-radio">
                        <label for="doc3">Certifications</label>
                    </div>
                    <div class="radio-item">
                        <input type="radio" id="doc4" name="document" value="Reconstructed Diploma" class="doc-radio">
                        <label for="doc4">Reconstructed Diploma</label>
                    </div>
                </div>

                <div id="certification-section" class="hidden" style="margin-top: 24px;">
                    <div class="form-group">
                        <label for="certs">Type of Certification *</label>
                        <select id="certs" name="certs" class="form-control">
                            <option value="">Select Certification Type</option>
                            <option value="Enrollment">Certification of Enrollment</option>
                            <option value="Grades">Certification of Grades</option>
                            <option value="Ranking">Certification of Ranking</option>
                            <option value="GWA">Certification of General Weighted Average</option>
                            <option value="Graduation">Certification of Graduation</option>
                            <option value="MOI">Certification of Medium of Instruction</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <h2 class="section-title">Required Documents</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="request-letter">Request Letter (Photo/Scan) *</label>
                        <div class="file-upload">
                            <input type="file" id="request-letter" name="request_letter" accept="image/*,.pdf">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="guardian-id">Parent/Guardian Valid ID (Photocopy) *</label>
                        <div class="file-upload">
                            <input type="file" id="guardian-id" name="guardian_id" accept="image/*,.pdf">
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" name="registrar" class="submit-btn">Submit Request</button>
        </form>
    </div>

    <?php
    include "includes/footer.php";
    ?>

    <script>
        // Show/hide certification dropdown based on document selection
        const certificationRadio = document.getElementById('doc3');
        const certificationSection = document.getElementById('certification-section');
        const allDocRadios = document.querySelectorAll('.doc-radio');

        function toggleCertificationSection() {
            if (certificationRadio.checked) {
                certificationSection.classList.remove('hidden');
            } else {
                certificationSection.classList.add('hidden');
                document.getElementById('certs').value = '';
            }
        }

        allDocRadios.forEach(radio => {
            radio.addEventListener('change', toggleCertificationSection);
        });

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const checkboxes = document.querySelectorAll('input[name="purpose[]"]');
            const checkedOne = Array.from(checkboxes).some(checkbox => checkbox.checked);

            if (!checkedOne) {
                e.preventDefault();
                alert('Please select at least one purpose for your request.');
                return false;
            }

            const documentRadios = document.querySelectorAll('input[name="document"]');
            const documentSelected = Array.from(documentRadios).some(radio => radio.checked);

            if (!documentSelected) {
                e.preventDefault();
                alert('Please select a document type.');
                return false;
            }

            if (certificationRadio.checked && !document.getElementById('certs').value) {
                e.preventDefault();
                alert('Please select a certification type.');
                return false;
            }
        });
    </script>
</body>

</html>
