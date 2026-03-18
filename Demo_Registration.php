<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="shortcut icon" type="image/x-icon" href="/CommunityHub/photos/Lagro_High_School_logo.png" />
    <title>Student Registration | Lagro High School</title>
    <style>
        :root {
            --primary: #348c51;
            --primary-dark: #123524;
            --secondary: #f8f9fa;
            --accent: #ffc107;
            --text-dark: #212529;
            --text-light: #6c757d;
            --success: #28a745;
            --danger: #dc3545;
            --border-radius: 12px;
            --box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            --transition: all 0.3s ease;
        }

        body {
            background-color: #f0f8ff;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-dark);
        }

        .page-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        .form-container {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            margin-bottom: 30px;
            margin-top: 20px;

        }

        .form-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 25px 40px;
            text-align: center;
            position: relative;
        }

        .form-header h2 {
            margin: 0;
            font-weight: 600;
            font-size: 28px;
        }

        .form-header p {
            margin-top: 10px;
            opacity: 0.9;
            font-size: 16px;
        }

        .form-body {
            padding: 40px;
        }

        .progress-container {
            margin-bottom: 30px;
        }

        .progress-steps {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin-bottom: 30px;
        }

        .progress-steps::before {
            content: '';
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            height: 4px;
            width: 100%;
            background-color: #e9ecef;
            z-index: 0;
        }

        .progress-bar {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            height: 4px;
            background-color: var(--primary);
            z-index: 1;
            transition: width 0.3s ease;
        }

        .step {
            width: 40px;
            height: 40px;
            background-color: white;
            border: 4px solid #e9ecef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: var(--text-light);
            position: relative;
            z-index: 2;
            transition: var(--transition);
        }

        .step.active {
            border-color: var(--primary);
            color: var(--primary);
        }

        .step.completed {
            border-color: var(--primary);
            background-color: var(--primary);
            color: white;
        }

        .step-label {
            position: absolute;
            top: 45px;
            font-size: 14px;
            font-weight: 500;
            color: var(--text-light);
            width: 120px;
            text-align: center;
            left: 50%;
            transform: translateX(-50%);
        }

        .step.active .step-label {
            color: var(--primary);
            font-weight: 600;
        }

        .form-section {
            display: none;
        }

        .form-section.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }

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

        .form-group {
            margin-bottom: 25px;
        }

        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -15px;
        }

        .form-col {
            flex: 1;
            padding: 0 15px;
            min-width: 250px;
        }

        /* Make age input container smaller */
        .form-col.age-col {
            flex: 0 0 375px;
            min-width: 150px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--primary-dark);
        }

        .form-control {
            display: block;
            width: 100%;
            padding: 12px 16px;
            font-size: 16px;
            line-height: 1.5;
            color: var(--text-dark);
            background-color: #fff;
            background-clip: padding-box;
            border: 2px solid #ced4da;
            border-radius: var(--border-radius);
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(52, 140, 81, 0.25);
            outline: 0;
        }

        .form-control::placeholder {
            color: #adb5bd;
        }

        .input-group {
            position: relative;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            left: 16px;
            color: var(--text-light);
        }

        .input-with-icon {
            padding-left: 45px;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            right: 16px;
            color: var(--text-light);
            cursor: pointer;
            z-index: 10;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%236c757d' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px 12px;
            padding-right: 45px;
        }

        .radio-group,
        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 10px;
        }

        .radio-item,
        .checkbox-item {
            position: relative;
            display: flex;
            align-items: center;
        }

        .radio-input,
        .checkbox-input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .radio-label,
        .checkbox-label {
            display: flex;
            align-items: center;
            padding: 10px 20px;
            border: 2px solid #ced4da;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
            font-weight: normal;
        }

        .radio-input:checked+.radio-label,
        .checkbox-input:checked+.checkbox-label {
            border-color: var(--primary);
            background-color: rgba(52, 140, 81, 0.1);
        }

        .radio-label::before,
        .checkbox-label::before {
            content: '';
            display: inline-block;
            width: 20px;
            height: 20px;
            margin-right: 10px;
            border: 2px solid #ced4da;
            border-radius: 50%;
            transition: var(--transition);
        }

        .checkbox-label::before {
            border-radius: 4px;
        }

        .radio-input:checked+.radio-label::before {
            border-color: var(--primary);
            background-color: var(--primary);
            box-shadow: inset 0 0 0 4px white;
        }

        .checkbox-input:checked+.checkbox-label::before {
            border-color: var(--primary);
            background-color: var(--primary);
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='white' viewBox='0 0 16 16'%3E%3Cpath d='M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: center;
        }

        .form-card {
            background-color: #f8f9fa;
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 25px;
            border-left: 4px solid var(--primary);
        }

        .form-card-title {
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--primary-dark);
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
        }

        .btn {
            display: inline-block;
            font-weight: 500;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            user-select: none;
            border: 2px solid transparent;
            padding: 12px 30px;
            font-size: 16px;
            line-height: 1.5;
            border-radius: var(--border-radius);
            transition: var(--transition);
            cursor: pointer;
        }

        .btn-primary {
            color: #fff;
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .btn-secondary {
            color: var(--text-dark);
            background-color: #e9ecef;
            border-color: #e9ecef;
        }

        .btn-secondary:hover {
            background-color: #dee2e6;
            border-color: #dee2e6;
        }

        .btn-outline {
            background-color: transparent;
            border-color: #ced4da;
            color: var(--text-dark);
        }

        .btn-outline:hover {
            background-color: #f8f9fa;
        }

        .alert {
            padding: 16px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: var(--border-radius);
        }

        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }

        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }

        .form-text {
            display: block;
            margin-top: 8px;
            font-size: 14px;
            color: var(--text-light);
        }

        .password-strength {
            height: 5px;
            margin-top: 10px;
            border-radius: 5px;
            background-color: #e9ecef;
            overflow: hidden;
        }

        .password-strength-meter {
            height: 100%;
            width: 0;
            transition: width 0.3s ease;
        }

        .password-strength-text {
            font-size: 14px;
            margin-top: 5px;
            font-weight: 500;
        }

        .weak {
            width: 25%;
            background-color: var(--danger);
        }

        .medium {
            width: 50%;
            background-color: var(--accent);
        }

        .strong {
            width: 75%;
            background-color: #74c69d;
        }

        .very-strong {
            width: 100%;
            background-color: var(--success);
        }

        /* Fix error message display */
        .error-message {
            color: var(--danger);
            font-size: 14px;
            margin-top: 5px;
            display: none;
        }

        .has-error .form-control {
            border-color: var(--danger);
        }

        .has-error .error-message {
            display: block !important;
        }

        .has-error .form-label {
            color: var(--danger);
        }

        .form-summary {
            background-color: #f8f9fa;
            border-radius: var(--border-radius);
            padding: 25px;
            margin-bottom: 30px;
        }

        .summary-item {
            display: flex;
            margin-bottom: 15px;
            border-bottom: 1px solid #e9ecef;
            padding-bottom: 15px;
        }

        .summary-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .summary-label {
            width: 40%;
            font-weight: 500;
            color: var(--text-light);
        }

        .summary-value {
            width: 60%;
            font-weight: 500;
        }

        /* Add modal styles for post-registration dialog */
        .success-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 10000;
            animation: fadeIn 0.3s ease;
        }

        .success-modal {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            max-width: 500px;
            width: 90%;
            overflow: hidden;
            animation: slideUp 0.3s ease;
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 25px;
            text-align: center;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }

        .modal-body {
            padding: 30px 25px;
            text-align: center;
            color: var(--text-dark);
            font-size: 16px;
            line-height: 1.6;
        }

        .modal-footer {
            padding: 20px 25px;
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            border-top: 1px solid #e9ecef;
        }

        .modal-footer .btn {
            flex: 1;
            min-width: 200px;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 600px) {
            .success-modal {
                width: 95%;
            }

            .modal-footer {
                flex-direction: column;
            }

            .modal-footer .btn {
                width: 100%;
                min-width: auto;
            }
        }

        @media (max-width: 992px) {
            .form-body {
                padding: 30px 20px;
            }

            .form-col {
                flex: 100%;
                margin-bottom: 15px;
            }

            .step-label {
                display: none;
            }

            .form-actions {
                flex-direction: column;
                gap: 15px;
            }

            .form-actions .btn {
                width: 100%;
            }
        }

        /* Custom styles for specific elements */
        #extraForm {
            margin-top: 20px;
        }

        #hs,
        #shs,
        #strand {
            display: none;
        }

        #gradeLevel {
            margin-top: 20px;
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.3s, visibility 0.3s;
        }

        .loading-overlay.show {
            visibility: visible;
            opacity: 1;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid rgba(52, 140, 81, 0.2);
            border-radius: 50%;
            border-top-color: var(--primary);
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body>
    <?php include "includes/header.php" ?>

    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
    </div>

    <div class="page-container">
        <div class="form-container">
            <div class="form-header">
                <h2>Student Registration</h2>
                <p>Join the Lagro High School community by completing this registration form</p>
            </div>

            <div class="form-body">
                <?php
                if (isset($_POST["submit"])) {
                    $fname = $_POST["fname"];
                    $mname = $_POST["mname"];
                    $lname = $_POST["lname"];
                    $email = $_POST["email"];
                    $age = $_POST["age"];
                    $lrn = $_POST["lrn"];
                    $gender = $_POST["gender"];
                    $dob = date('Y-m-d', strtotime($_POST["birth"]));
                    $contact = $_POST["contact"];
                    $yesnt = $_POST["yesnt"];
                    $password = $_POST["password"];
                    $cpass = $_POST["passconfirm"];
                    $passhash = password_hash($password, PASSWORD_DEFAULT);
                    $for = $_POST["level"];
                    $level = $_POST["gradeLevel"];
                    $strands = isset($_POST["strand"]) ? $_POST["strand"] : "No Strand";

                    $errors = array();

                    if (empty($fname) or empty($lname) or empty($email) or empty($password) or empty($cpass)) {
                        array_push($errors, "All fields are required");
                    }

                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        array_push($errors, "Email is not valid!");
                    }

                    if (strlen($password) < 8) {
                        array_push($errors, "Password should be at least 8 characters long");
                    }

                    if ($password !== $cpass) {
                        array_push($errors, "Password does not match");
                    }

                    if (empty($gender)) {
                        array_push($errors, "Please select a gender.");
                    }

                    if (empty($yesnt)) {
                        array_push($errors, "Please select if you are enrolled or not.");
                    }

                    if (empty($for)) {
                        array_push($errors, "Select Grade Level.");
                    }

                    require_once "Demo_DBConnection.php";
                    $sql = "SELECT * FROM register WHERE Email = '$email'";
                    $result = mysqli_query($conn, $sql);
                    $rowCount = mysqli_num_rows($result);
                    if ($rowCount > 0) {
                        array_push($errors, "Email already exists!");
                    }

                    if (count($errors) > 0) {
                        foreach ($errors as $error) {
                            echo "<div class='alert alert-danger'><i class='fas fa-exclamation-circle'></i> $error</div>";
                        }
                    } else {
                        $sql = "INSERT INTO register (First_Name, Middle_Name, Last_Name, Email, Password, RevealPass, Age, LRN, Gender, DOB, Contact, Enrolled, Enrolling_For, Grade_Level, Strand) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                        $stmt = mysqli_stmt_init($conn);
                        $prepareStmt = mysqli_stmt_prepare($stmt, $sql);
                        if ($prepareStmt) {
                            mysqli_stmt_bind_param($stmt, "ssssssisssissss", $fname, $mname, $lname, $email, $passhash, $password, $age, $lrn, $gender, $dob, $contact, $yesnt, $for, $level, $strands);
                            mysqli_stmt_execute($stmt);
                            echo "<div class='alert alert-success'><i class='fas fa-check-circle'></i> You've successfully registered!</div>";
                            echo "<div id='successModal' class='success-modal-overlay'>
                                    <div class='success-modal'>
                                        <div class='modal-header'>
                                            <h3>Registration Complete!</h3>
                                        </div>
                                        <div class='modal-body'>
                                            <p>Your account has been successfully created. What would you like to do next?</p>
                                        </div>
                                        <div class='modal-footer'>
                                            <button type='button' class='btn btn-secondary' onclick=\"location.href='Demo_Registration.php'\">
                                                <i class='fas fa-plus-circle'></i> Another Account
                                            </button>
                                            <button type='button' class='btn btn-primary' onclick=\"location.href='Demo_Login.php'\">
                                                <i class='fas fa-sign-in-alt'></i> Go to Login
                                            </button>
                                        </div>
                                    </div>
                                </div>";
                        } else {
                            die("<div class='alert alert-danger'><i class='fas fa-exclamation-triangle'></i> Something went wrong with the database operation.</div>");
                        }
                    }
                }
                ?>

                <div class="progress-container">
                    <div class="progress-steps">
                        <div class="progress-bar" id="progressBar"></div>
                        <div class="step active" id="step1">
                            1
                            <div class="step-label">Personal Info</div>
                        </div>
                        <div class="step" id="step2">
                            2
                            <div class="step-label">Account Details</div>
                        </div>
                        <div class="step" id="step3">
                            3
                            <div class="step-label">Academic Info</div>
                        </div>
                        <div class="step" id="step4">
                            4
                            <div class="step-label">Review & Submit</div>
                        </div>
                    </div>
                </div>

                <form action="Demo_Registration.php" method="post" id="registrationForm">
                    <input type="hidden" name="gender" id="genderHidden">
                    <input type="hidden" name="yesnt" id="yesntHidden">
                    <input type="hidden" name="level" id="levelHidden">
                    <input type="hidden" name="strand" id="hiddenStrand" value="No Strand">

                    <!-- Step 1: Personal Information -->
                    <div class="form-section active" id="section1">
                        <div class="form-card">
                            <div class="form-card-title">Personal Information</div>
                            <p>Please provide your personal details as they appear on official documents.</p>
                        </div>

                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label class="form-label" for="fname">First Name</label>
                                    <div class="input-group">
                                        <i class="fas fa-user input-icon"></i>
                                        <input type="text" name="fname" id="fname" placeholder="Enter your first name" class="form-control input-with-icon">
                                    </div>
                                    <div class="error-message" id="fnameError">Please enter your first name (no numbers allowed)</div>
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label class="form-label" for="mname">Middle Name <small>(optional)</small></label>
                                    <input type="text" name="mname" id="mname" placeholder="Enter your middle name" class="form-control">
                                    <div class="error-message" id="mnameError">Middle name cannot contain numbers</div>
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label class="form-label" for="lname">Last Name</label>
                                    <div class="input-group">
                                        <i class="fas fa-user input-icon"></i>
                                        <input type="text" name="lname" id="lname" placeholder="Enter your last name" class="form-control input-with-icon">
                                    </div>
                                    <div class="error-message" id="lnameError">Please enter your last name (no numbers allowed)</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label class="form-label" for="birth">Date of Birth</label>
                                    <div class="input-group">
                                        <i class="fas fa-birthday-cake input-icon"></i>
                                        <input type="date" name="birth" id="birth" class="form-control input-with-icon">
                                    </div>
                                    <div class="error-message" id="birthError">Please select your date of birth</div>
                                </div>
                            </div>
                            <div class="form-col age-col">
                                <div class="form-group">
                                    <label class="form-label" for="age">Age</label>
                                    <div class="input-group">
                                        <i class="fas fa-calendar-alt input-icon"></i>
                                        <input type="number" name="age" id="age" placeholder="" class="form-control input-with-icon" readonly>
                                    </div>
                                    <div class="error-message" id="ageError">Please enter a valid age</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label class="form-label">Gender</label>
                                    <div class="radio-group">
                                        <div class="radio-item">
                                            <input type="radio" name="gender-radio" id="male" value="Male" class="radio-input">
                                            <label for="male" class="radio-label">Male</label>
                                        </div>
                                        <div class="radio-item">
                                            <input type="radio" name="gender-radio" id="female" value="Female" class="radio-input">
                                            <label for="female" class="radio-label">Female</label>
                                        </div>
                                    </div>
                                    <div class="error-message" id="genderError">Please select your gender</div>
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label class="form-label" for="contact">Contact Number</label>
                                    <div class="input-group">
                                        <i class="fas fa-phone input-icon"></i>
                                        <input type="text" name="contact" id="contact" placeholder="e.g. 09123456789" class="form-control input-with-icon">
                                    </div>
                                    <div class="error-message" id="contactError">Please enter a valid contact number</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary" onclick="window.location.href='Demo_Login.php'">
                                <i class="fas fa-arrow-left"></i> Back to Login
                            </button>
                            <button type="button" class="btn btn-primary" id="nextToStep2">
                                Next <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 2: Account Details -->
                    <div class="form-section" id="section2">
                        <div class="form-card">
                            <div class="form-card-title">Account Details</div>
                            <p>Create your account credentials. Make sure to use a strong password.</p>
                        </div>

                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label class="form-label" for="email">Email Address</label>
                                    <div class="input-group">
                                        <i class="fas fa-envelope input-icon"></i>
                                        <input type="email" name="email" id="email" placeholder="Enter your email address" class="form-control input-with-icon">
                                    </div>
                                    <div class="error-message" id="emailError">Please enter a valid email address</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label class="form-label" for="password">Password</label>
                                    <div class="input-group">
                                        <i class="fas fa-lock input-icon"></i>
                                        <input type="password" name="password" id="password" placeholder="Create a password (min. 8 characters)" class="form-control input-with-icon">
                                        <span class="password-toggle" id="togglePassword">
                                            <i class="fas fa-eye"></i>
                                        </span>
                                    </div>
                                    <div class="password-strength">
                                        <div class="password-strength-meter" id="passwordStrengthMeter"></div>
                                    </div>
                                    <div class="password-strength-text" id="passwordStrengthText"></div>
                                    <div class="error-message" id="passwordError">Password must be at least 8 characters long</div>
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label class="form-label" for="passconfirm">Confirm Password</label>
                                    <div class="input-group">
                                        <i class="fas fa-lock input-icon"></i>
                                        <input type="password" name="passconfirm" id="passconfirm" placeholder="Re-enter your password" class="form-control input-with-icon">
                                        <span class="password-toggle" id="toggleConfirmPassword">
                                            <i class="fas fa-eye"></i>
                                        </span>
                                    </div>
                                    <div class="error-message" id="passconfirmError">Passwords do not match</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-outline" id="backToStep1">
                                <i class="fas fa-arrow-left"></i> Previous
                            </button>
                            <button type="button" class="btn btn-primary" id="nextToStep3">
                                Next <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 3: Academic Information -->
                    <div class="form-section" id="section3">
                        <div class="form-card">
                            <div class="form-card-title">Academic Information</div>
                            <p>Provide details about your academic status and enrollment preferences.</p>
                        </div>

                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label class="form-label" for="lrn">Learner's Reference Number (LRN)</label>
                                    <div class="input-group">
                                        <i class="fas fa-id-card input-icon"></i>
                                        <input type="text" name="lrn" id="lrn" placeholder="Enter your 12-digit LRN" class="form-control input-with-icon" autocomplete="off">
                                    </div>
                                    <div class="form-text">Your 12-digit unique identifier issued by DepEd</div>
                                    <div class="error-message" id="lrnError">Please enter a valid 12-digit LRN</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label class="form-label">Enrollment Status</label>
                                    <div class="radio-group">
                                        <div class="radio-item">
                                            <input type="radio" name="yesnt-radio" id="yes" value="Enrolled" class="radio-input">
                                            <label for="yes" class="radio-label">
                                                <i class="fas fa-user-check"></i> Already Enrolled
                                            </label>
                                        </div>
                                        <div class="radio-item">
                                            <input type="radio" name="yesnt-radio" id="no" value="Enrolling" class="radio-input">
                                            <label for="no" class="radio-label">
                                                <i class="fas fa-user-plus"></i> New Enrollee
                                            </label>
                                        </div>
                                    </div>
                                    <div class="error-message" id="yesntError">Please select your enrollment status</div>
                                </div>
                            </div>
                        </div>

                        <div id="extraForm">
                            <div class="form-row">
                                <div class="form-col">
                                    <div class="form-group">
                                        <label class="form-label" id="enrolling">Enrolling For</label>
                                        <label class="form-label" id="enrolled" style="display: none;">Enrolled For</label>
                                        <div class="radio-group">
                                            <div class="radio-item">
                                                <input type="radio" name="level-radio" id="highschool" value="Highschool" class="radio-input">
                                                <label for="highschool" class="radio-label">
                                                    <i class="fas fa-school"></i> Junior High School
                                                </label>
                                            </div>
                                            <div class="radio-item">
                                                <input type="radio" name="level-radio" id="senior" value="Senior Highschool" class="radio-input">
                                                <label for="senior" class="radio-label">
                                                    <i class="fas fa-graduation-cap"></i> Senior High School
                                                </label>
                                            </div>
                                        </div>
                                        <div class="error-message" id="levelError">Please select your education level</div>
                                    </div>
                                </div>
                            </div>

                            <div id="gradeLevel">
                                <div class="form-row">
                                    <div class="form-col" id="hs">
                                        <div class="form-group">
                                            <label class="form-label" for="hsGrade">Grade Level</label>
                                            <select name="gradeLevel" id="hsGrade" class="form-control">
                                                <option value="">Select grade level</option>
                                                <option value="Grade 7">Grade 7</option>
                                                <option value="Grade 8">Grade 8</option>
                                                <option value="Grade 9">Grade 9</option>
                                                <option value="Grade 10">Grade 10</option>
                                            </select>
                                            <div class="error-message" id="hsError">Please select your grade level</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row" id="shs">
                                    <div class="form-col">
                                        <div class="form-group">
                                            <label class="form-label" for="shsGrade">Grade Level</label>
                                            <select name="gradeLevel" id="shsGrade" class="form-control">
                                                <option value="">Select grade level</option>
                                                <option value="Grade 11">Grade 11</option>
                                                <option value="Grade 12">Grade 12</option>
                                            </select>
                                            <div class="error-message" id="shsError">Please select your grade level</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-col" id="strand">
                                        <div class="form-group">
                                            <label class="form-label" for="strandSelect">Strand</label>
                                            <select name="strand" id="strandSelect" class="form-control">
                                                <option value="">Select strand</option>
                                                <option value="STEM">STEM - Science, Technology, Engineering, and Mathematics</option>
                                                <option value="HUMMS">HUMMS - Humanities and Social Sciences</option>
                                                <option value="ABM">ABM - Accountancy, Business, and Management</option>
                                                <option value="TVL">TVL - Technical-Vocational-Livelihood</option>
                                            </select>
                                            <div class="error-message" id="strandError">Please select your strand</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-outline" id="backToStep2">
                                <i class="fas fa-arrow-left"></i> Previous
                            </button>
                            <button type="button" class="btn btn-primary" id="nextToStep4">
                                Next <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 4: Review & Submit -->
                    <div class="form-section" id="section4">
                        <div class="form-card">
                            <div class="form-card-title">Review Your Information</div>
                            <p>Please review all the information you've provided before submitting your registration.</p>
                        </div>

                        <div class="form-summary" id="formSummary">
                            <!-- This will be filled dynamically by JavaScript -->
                        </div>

                        <div class="form-group">
                            <div class="checkbox-group">
                                <div class="checkbox-item">
                                    <input type="checkbox" id="termsCheck" class="checkbox-input">
                                    <label for="termsCheck" class="checkbox-label">
                                        I confirm that all the information provided is accurate and complete
                                    </label>
                                </div>
                            </div>
                            <div class="error-message" id="termsError">You must confirm that your information is accurate</div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-outline" id="backToStep3">
                                <i class="fas fa-arrow-left"></i> Previous
                            </button>
                            <button type="submit" class="btn btn-primary" name="submit" id="submitBtn">
                                <i class="fas fa-check-circle"></i> Complete Registration
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include "includes/footer.php" ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // DOM Elements
            const form = document.getElementById('registrationForm');
            const sections = document.querySelectorAll('.form-section');
            const progressBar = document.getElementById('progressBar');
            const steps = document.querySelectorAll('.step');
            const loadingOverlay = document.getElementById('loadingOverlay');

            // Navigation buttons
            const nextToStep2 = document.getElementById('nextToStep2');
            const nextToStep3 = document.getElementById('nextToStep3');
            const nextToStep4 = document.getElementById('nextToStep4');
            const backToStep1 = document.getElementById('backToStep1');
            const backToStep2 = document.getElementById('backToStep2');
            const backToStep3 = document.getElementById('backToStep3');
            const submitBtn = document.getElementById('submitBtn');

            // Current step tracker
            let currentStep = 1;

            // Update progress bar
            function updateProgressBar() {
                const progressPercentage = ((currentStep - 1) / (steps.length - 1)) * 100;
                progressBar.style.width = `${progressPercentage}%`;
            }

            // Show specific step
            function showStep(stepNumber) {
                sections.forEach((section, index) => {
                    section.classList.remove('active');
                    if (index === stepNumber - 1) {
                        section.classList.add('active');
                    }
                });

                steps.forEach((step, index) => {
                    step.classList.remove('active', 'completed');
                    if (index + 1 === stepNumber) {
                        step.classList.add('active');
                    } else if (index + 1 < stepNumber) {
                        step.classList.add('completed');
                    }
                });

                currentStep = stepNumber;
                updateProgressBar();
            }

            // Function to show error message
            function showError(formGroup, errorElement) {
                formGroup.classList.add('has-error');
                errorElement.style.display = 'block';
            }

            // Function to hide error message
            function hideError(formGroup, errorElement) {
                formGroup.classList.remove('has-error');
                errorElement.style.display = 'none';
            }

            // Validate form fields
            function validateFields(fieldsToValidate) {
                let isValid = true;

                fieldsToValidate.forEach(field => {
                    const input = document.getElementById(field);
                    if (!input) return;

                    const errorElement = document.getElementById(`${field}Error`);
                    if (!errorElement) return;

                    const formGroup = input.closest('.form-group');
                    if (!formGroup) return;

                    // Skip validation for middle name as it's optional
                    if (field === 'mname') return;

                    // Special validation for radio buttons
                    if (field === 'gender' || field === 'yesnt' || field === 'level') {
                        const radioName = field === 'gender' ? 'gender-radio' : 
                                         field === 'yesnt' ? 'yesnt-radio' : 'level-radio';
                        const radioButtons = document.querySelectorAll(`input[name="${radioName}"]`);
                        let radioSelected = false;

                        radioButtons.forEach(radio => {
                            if (radio.checked) {
                                radioSelected = true;
                                // Update hidden field
                                document.getElementById(`${field}Hidden`).value = radio.value;
                            }
                        });

                        if (!radioSelected) {
                            isValid = false;
                            showError(formGroup, errorElement);
                        } else {
                            hideError(formGroup, errorElement);
                        }
                        return;
                    }

                    // Special validation for select elements
                    if (field === 'hsGrade' || field === 'shsGrade' || field === 'strandSelect') {
                        const container = field === 'hsGrade' ? document.getElementById('hs') :
                                         field === 'shsGrade' ? document.getElementById('shs') :
                                         document.getElementById('strand');
                        
                        // Only validate if the element is visible
                        if (container && container.style.display === 'block') {
                            if (!input.value) {
                                isValid = false;
                                showError(formGroup, errorElement);
                            } else {
                                hideError(formGroup, errorElement);
                                if (field === 'strandSelect') {
                                    document.getElementById('hiddenStrand').value = input.value;
                                }
                            }
                        }
                        return;
                    }

                    // Special validation for terms checkbox
                    if (field === 'termsCheck') {
                        if (!input.checked) {
                            isValid = false;
                            showError(formGroup, errorElement);
                        } else {
                            hideError(formGroup, errorElement);
                        }
                        return;
                    }

                    // Email validation
                    if (field === 'email') {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!input.value || !emailRegex.test(input.value)) {
                            isValid = false;
                            showError(formGroup, errorElement);
                        } else {
                            hideError(formGroup, errorElement);
                        }
                        return;
                    }

                    // Password validation
                    if (field === 'password') {
                        if (!input.value || input.value.length < 8) {
                            isValid = false;
                            showError(formGroup, errorElement);
                        } else {
                            hideError(formGroup, errorElement);
                        }
                        return;
                    }

                    // Password confirmation validation
                    if (field === 'passconfirm') {
                        const password = document.getElementById('password').value;
                        if (!input.value || input.value !== password) {
                            isValid = false;
                            showError(formGroup, errorElement);
                        } else {
                            hideError(formGroup, errorElement);
                        }
                        return;
                    }

                    // Contact number validation
                    if (field === 'contact') {
                        const contactRegex = /^09\d{9}$/;
                        if (!input.value || !contactRegex.test(input.value)) {
                            isValid = false;
                            showError(formGroup, errorElement);
                        } else {
                            hideError(formGroup, errorElement);
                        }
                        return;
                    }

                    // LRN validation
                    if (field === 'lrn') {
                        if (!input.value || input.value.length !== 12 || isNaN(input.value)) {
                            isValid = false;
                            showError(formGroup, errorElement);
                        } else {
                            hideError(formGroup, errorElement);
                        }
                        return;
                    }

                    // Name fields validation (no numbers allowed)
                    if (field === 'fname' || field === 'mname' || field === 'lname') {
                        // Skip empty middle name as it's optional
                        if (field === 'mname' && !input.value) {
                            hideError(formGroup, errorElement);
                            return;
                        }
                        
                        // Check if the name contains numbers
                        if (/\d/.test(input.value)) {
                            errorElement.textContent = `${field === 'fname' ? 'First' : field === 'mname' ? 'Middle' : 'Last'} name cannot contain numbers`;
                            showError(formGroup, errorElement);
                            isValid = false;
                        } else if (!input.value && field !== 'mname') {
                            // Empty validation for required name fields
                            errorElement.textContent = `Please enter your ${field === 'fname' ? 'first' : 'last'} name`;
                            showError(formGroup, errorElement);
                            isValid = false;
                        } else {
                            hideError(formGroup, errorElement);
                        }
                        return;
                    }

                    // General validation for other fields
                    if (!input.value) {
                        isValid = false;
                        showError(formGroup, errorElement);
                    } else {
                        hideError(formGroup, errorElement);
                    }
                });

                return isValid;
            }

            // Password strength meter
            const passwordInput = document.getElementById('password');
            const passwordStrengthMeter = document.getElementById('passwordStrengthMeter');
            const passwordStrengthText = document.getElementById('passwordStrengthText');

            if (passwordInput && passwordStrengthMeter && passwordStrengthText) {
                passwordInput.addEventListener('input', function() {
                    const password = this.value;
                    let strength = 0;
                    let strengthClass = '';
                    let strengthText = '';

                    if (password.length >= 8) strength += 1;
                    if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength += 1;
                    if (password.match(/\d/)) strength += 1;
                    if (password.match(/[^a-zA-Z\d]/)) strength += 1;

                    switch (strength) {
                        case 0:
                            strengthClass = '';
                            strengthText = '';
                            break;
                        case 1:
                            strengthClass = 'weak';
                            strengthText = 'Weak';
                            break;
                        case 2:
                            strengthClass = 'medium';
                            strengthText = 'Medium';
                            break;
                        case 3:
                            strengthClass = 'strong';
                            strengthText = 'Strong';
                            break;
                        case 4:
                            strengthClass = 'very-strong';
                            strengthText = 'Very Strong';
                            break;
                    }

                    passwordStrengthMeter.className = 'password-strength-meter';
                    passwordStrengthMeter.classList.add(strengthClass);
                    passwordStrengthText.textContent = strengthText;
                    passwordStrengthText.className = 'password-strength-text';
                    passwordStrengthText.classList.add(strengthClass);
                });
            }

            // Toggle password visibility
            const togglePassword = document.getElementById('togglePassword');
            const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
            const confirmPasswordInput = document.getElementById('passconfirm');

            if (togglePassword && passwordInput) {
                togglePassword.addEventListener('click', function() {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    this.querySelector('i').classList.toggle('fa-eye');
                    this.querySelector('i').classList.toggle('fa-eye-slash');
                });
            }

            if (toggleConfirmPassword && confirmPasswordInput) {
                toggleConfirmPassword.addEventListener('click', function() {
                    const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    confirmPasswordInput.setAttribute('type', type);
                    this.querySelector('i').classList.toggle('fa-eye');
                    this.querySelector('i').classList.toggle('fa-eye-slash');
                });
            }

            // Function to show/hide elements based on the selected option
            function toggleDisplay(elementsToShow, elementsToHide) {
                elementsToShow.forEach(id => {
                    const element = document.getElementById(id);
                    if (element) {
                        element.style.display = "block";
                    }
                });
                elementsToHide.forEach(id => {
                    const element = document.getElementById(id);
                    if (element) {
                        element.style.display = "none";
                    }
                });
            }

            // Calculate age from date of birth
            const birthInput = document.getElementById('birth');
            const ageInput = document.getElementById('age');

            if (birthInput && ageInput) {
                birthInput.addEventListener('change', function() {
                    if (this.value) {
                        const birthDate = new Date(this.value);
                        const today = new Date();
                        let age = today.getFullYear() - birthDate.getFullYear();
                        const monthDiff = today.getMonth() - birthDate.getMonth();

                        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                            age--;
                        }

                        ageInput.value = age;
                    } else {
                        ageInput.value = '';
                    }
                });
            }

            // Event listener for the "senior" radio button
            const seniorRadio = document.getElementById("senior");
            if (seniorRadio) {
                seniorRadio.addEventListener("click", function() {
                    // Clear previous selections
                    const hsSelect = document.getElementById('hsGrade');
                    const shsSelect = document.getElementById('shsGrade');
                    const strandSelect = document.getElementById('strandSelect');

                    if (hsSelect) hsSelect.value = "";
                    if (shsSelect) shsSelect.value = "";
                    if (strandSelect) strandSelect.value = "";

                    // Show/hide appropriate sections
                    toggleDisplay(["shs", "strand"], ["hs"]);

                    // Update hidden field
                    document.getElementById("levelHidden").value = "Senior Highschool";
                });
            }

            // Event listener for the "highschool" radio button
            const highschoolRadio = document.getElementById("highschool");
            if (highschoolRadio) {
                highschoolRadio.addEventListener("click", function() {
                    // Clear previous selections
                    const hsSelect = document.getElementById('hsGrade');
                    const shsSelect = document.getElementById('shsGrade');
                    const strandSelect = document.getElementById('strandSelect');

                    if (hsSelect) hsSelect.value = "";
                    if (shsSelect) shsSelect.value = "";
                    if (strandSelect) strandSelect.value = "";

                    // Show/hide appropriate sections
                    toggleDisplay(["hs"], ["shs", "strand"]);

                    // Update hidden field
                    document.getElementById("levelHidden").value = "Highschool";
                    document.getElementById("hiddenStrand").value = "No Strand";
                });
            }

            // Event listener for the "no" radio button
            const noRadio = document.getElementById("no");
            if (noRadio) {
                noRadio.addEventListener("click", function() {
                    // Reset education level selection
                    if (highschoolRadio) highschoolRadio.checked = false;
                    if (seniorRadio) seniorRadio.checked = false;

                    // Hide all grade level sections
                    toggleDisplay(["extraForm"], ["hs", "shs", "strand"]);
                    document.getElementById("enrolling").style.display = "block";
                    document.getElementById("enrolled").style.display = "none";

                    // Update hidden field
                    document.getElementById("yesntHidden").value = "Enrolling";
                });
            }

            // Event listener for the "yes" radio button
            const yesRadio = document.getElementById("yes");
            if (yesRadio) {
                yesRadio.addEventListener("click", function() {
                    // Reset education level selection
                    if (highschoolRadio) highschoolRadio.checked = false;
                    if (seniorRadio) seniorRadio.checked = false;

                    // Hide all grade level sections
                    toggleDisplay(["extraForm"], ["hs", "shs", "strand"]);
                    document.getElementById("enrolling").style.display = "none";
                    document.getElementById("enrolled").style.display = "block";

                    // Update hidden field
                    document.getElementById("yesntHidden").value = "Enrolled";
                });
            }

            // Event listeners for gender selection
            const maleRadio = document.getElementById("male");
            if (maleRadio) {
                maleRadio.addEventListener("click", function() {
                    document.getElementById("genderHidden").value = "Male";
                });
            }

            const femaleRadio = document.getElementById("female");
            if (femaleRadio) {
                femaleRadio.addEventListener("click", function() {
                    document.getElementById("genderHidden").value = "Female";
                });
            }

            // Generate summary for review step
            function generateSummary() {
                const formSummary = document.getElementById('formSummary');
                if (!formSummary) return;

                formSummary.innerHTML = '';

                // Personal Information
                const personalInfo = document.createElement('div');
                const fname = document.getElementById('fname') ? document.getElementById('fname').value : '';
                const mname = document.getElementById('mname') ? document.getElementById('mname').value : '';
                const lname = document.getElementById('lname') ? document.getElementById('lname').value : '';
                const age = document.getElementById('age') ? document.getElementById('age').value : '';
                const birth = document.getElementById('birth') ? document.getElementById('birth').value : '';
                const contact = document.getElementById('contact') ? document.getElementById('contact').value : '';
                const gender = document.getElementById('genderHidden').value;

                personalInfo.innerHTML = `
                <h4 class="mb-3">Personal Information</h4>
                <div class="summary-item">
                    <div class="summary-label">Full Name:</div>
                    <div class="summary-value">${fname} ${mname} ${lname}</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Age:</div>
                    <div class="summary-value">${age}</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Date of Birth:</div>
                    <div class="summary-value">${birth}</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Gender:</div>
                    <div class="summary-value">${gender}</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Contact Number:</div>
                    <div class="summary-value">${contact}</div>
                </div>
            `;
                formSummary.appendChild(personalInfo);

                // Account Information
                const accountInfo = document.createElement('div');
                const email = document.getElementById('email') ? document.getElementById('email').value : '';

                accountInfo.innerHTML = `
                <h4 class="mb-3 mt-4">Account Information</h4>
                <div class="summary-item">
                    <div class="summary-label">Email Address:</div>
                    <div class="summary-value">${email}</div>
                </div>
            `;
                formSummary.appendChild(accountInfo);

                // Academic Information
                const academicInfo = document.createElement('div');
                const lrn = document.getElementById('lrn') ? document.getElementById('lrn').value : '';
                const yesnt = document.getElementById('yesntHidden').value;
                const level = document.getElementById('levelHidden').value;

                academicInfo.innerHTML = `
                <h4 class="mb-3 mt-4">Academic Information</h4>
                <div class="summary-item">
                    <div class="summary-label">LRN:</div>
                    <div class="summary-value">${lrn}</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Enrollment Status:</div>
                    <div class="summary-value">${yesnt}</div>
                </div>
            `;

                // Add education level if selected
                if (level) {
                    academicInfo.innerHTML += `
                    <div class="summary-item">
                        <div class="summary-label">Education Level:</div>
                        <div class="summary-value">${level}</div>
                    </div>
                `;

                    // Add grade level and strand if applicable
                    if (level === "Highschool") {
                        const hsGrade = document.getElementById('hsGrade').value;
                        if (hsGrade) {
                            academicInfo.innerHTML += `
                            <div class="summary-item">
                                <div class="summary-label">Grade Level:</div>
                                <div class="summary-value">${hsGrade}</div>
                            </div>
                        `;
                        }
                    } else if (level === "Senior Highschool") {
                        const shsGrade = document.getElementById('shsGrade').value;
                        if (shsGrade) {
                            academicInfo.innerHTML += `
                            <div class="summary-item">
                                <div class="summary-label">Grade Level:</div>
                                <div class="summary-value">${shsGrade}</div>
                            </div>
                        `;
                        }

                        const strand = document.getElementById('strandSelect').value;
                        if (strand) {
                            academicInfo.innerHTML += `
                            <div class="summary-item">
                                <div class="summary-label">Strand:</div>
                                <div class="summary-value">${strand}</div>
                            </div>
                        `;
                        }
                    }
                }

                formSummary.appendChild(academicInfo);
            }

            // Navigation event listeners
            if (nextToStep2) {
                nextToStep2.addEventListener('click', function() {
                    if (validateFields(['fname', 'lname', 'birth', 'contact', 'gender'])) {
                        showStep(2);
                        window.scrollTo(0, 0);
                    }
                });
            }

            if (nextToStep3) {
                nextToStep3.addEventListener('click', function() {
                    if (validateFields(['email', 'password', 'passconfirm'])) {
                        showStep(3);
                        window.scrollTo(0, 0);
                    }
                });
            }

            if (nextToStep4) {
                nextToStep4.addEventListener('click', function() {
                    if (validateFields(['lrn', 'yesnt', 'level'])) {
                        // Check if we need to validate grade level and strand
                        const level = document.getElementById('levelHidden').value;
                        if (level === "Highschool") {
                            if (!validateFields(['hsGrade'])) return;
                        } else if (level === "Senior Highschool") {
                            if (!validateFields(['shsGrade', 'strandSelect'])) return;
                        }

                        generateSummary();
                        showStep(4);
                        window.scrollTo(0, 0);
                    }
                });
            }

            if (backToStep1) {
                backToStep1.addEventListener('click', function() {
                    showStep(1);
                    window.scrollTo(0, 0);
                });
            }

            if (backToStep2) {
                backToStep2.addEventListener('click', function() {
                    showStep(2);
                    window.scrollTo(0, 0);
                });
            }

            if (backToStep3) {
                backToStep3.addEventListener('click', function() {
                    showStep(3);
                    window.scrollTo(0, 0);
                });
            }

            // Form submission
            if (form) {
                form.addEventListener('submit', function(event) {
                    if (!validateFields(['termsCheck'])) {
                        event.preventDefault();
                        return;
                    }

                    // Show loading overlay
                    if (loadingOverlay) {
                        loadingOverlay.classList.add('show');
                    }
                });
            }

            // Real-time validation for name fields
            ['fname', 'mname', 'lname'].forEach(field => {
                const input = document.getElementById(field);
                if (input) {
                    input.addEventListener('input', function() {
                        const errorElement = document.getElementById(`${field}Error`);
                        const formGroup = this.closest('.form-group');
                        
                        // Skip validation for empty middle name as it's optional
                        if (field === 'mname' && !this.value) {
                            hideError(formGroup, errorElement);
                            return;
                        }
                        
                        // Check if the name contains numbers
                        if (/\d/.test(this.value)) {
                            errorElement.textContent = `${field === 'fname' ? 'First' : field === 'mname' ? 'Middle' : 'Last'} name cannot contain numbers`;
                            showError(formGroup, errorElement);
                        } else if (!this.value && field !== 'mname') {
                            // Empty validation for required name fields
                            errorElement.textContent = `Please enter your ${field === 'fname' ? 'first' : 'last'} name`;
                            showError(formGroup, errorElement);
                        } else {
                            hideError(formGroup, errorElement);
                        }
                    });
                }
            });

            // Real-time validation for terms checkbox
            const termsCheck = document.getElementById('termsCheck');
            if (termsCheck) {
                termsCheck.addEventListener('change', function() {
                    const errorElement = document.getElementById('termsError');
                    const formGroup = this.closest('.form-group');
                    
                    if (!this.checked) {
                        showError(formGroup, errorElement);
                    } else {
                        hideError(formGroup, errorElement);
                    }
                });
            }

            // Disable/enable submit button based on terms checkbox
            if (termsCheck && submitBtn) {
                // Initial state - disable button if checkbox is unchecked
                submitBtn.disabled = !termsCheck.checked;
                if (submitBtn.disabled) {
                    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                }
                
                termsCheck.addEventListener('change', function() {
                    const errorElement = document.getElementById('termsError');
                    const formGroup = this.closest('.form-group');
                    
                    if (!this.checked) {
                        showError(formGroup, errorElement);
                        submitBtn.disabled = true;
                        submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    } else {
                        hideError(formGroup, errorElement);
                        submitBtn.disabled = false;
                        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                    }
                });
            }

            // Modify the form submission handler to double-check the terms checkbox
            if (form) {
                form.addEventListener('submit', function(event) {
                    const termsCheck = document.getElementById('termsCheck');
                    if (!termsCheck || !termsCheck.checked) {
                        event.preventDefault();
                        const errorElement = document.getElementById('termsError');
                        const formGroup = termsCheck.closest('.form-group');
                        showError(formGroup, errorElement);
                        return;
                    }

                    // Show loading overlay
                    if (loadingOverlay) {
                        loadingOverlay.classList.add('show');
                    }
                });
            }

            // Initialize the form
            updateProgressBar();
        });
    </script>
</body>

</html>
