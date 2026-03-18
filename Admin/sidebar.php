<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        aside {
            height: 100vh;
            width: 240px;
            background-color: #0a0a0a;
            position: fixed;
            left: 0;
            top: 0;
            border-right: 1px solid #1a1a1a;
            padding: 24px 0;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 0 20px 24px 20px;
            border-bottom: 1px solid #1a1a1a;
            margin-bottom: 24px;
        }

        .sidebar-header h2 {
            color: #ffffff;
            font-size: 18px;
            font-weight: 600;
            letter-spacing: -0.02em;
        }

        .sidebar-header p {
            color: #666666;
            font-size: 13px;
            margin-top: 4px;
        }

        aside ul {
            list-style: none;
        }

        aside li {
            margin: 4px 12px;
        }

        aside a {
            color: #888888;
            text-decoration: none;
            font-size: 14px;
            display: flex;
            align-items: center;
            padding: 10px 12px;
            border-radius: 6px;
            transition: all 0.2s ease;
            font-weight: 500;
        }

        aside a:hover {
            background-color: #1a1a1a;
            color: #ffffff;
        }

        aside li.active a {
            background-color: #1a1a1a;
            color: #ffffff;
            border-left: 2px solid #3b82f6;
        }

        .nav-icon {
            width: 18px;
            height: 18px;
            margin-right: 12px;
            opacity: 0.7;
        }

        aside li.active .nav-icon {
            opacity: 1;
        }
    </style>
</head>
<body>
    <aside>
        <div class="sidebar-header">
            <h2>Registrar Admin</h2>
            <p>Document Management</p>
        </div>
        <ul>
            <li id="request">
                <a href="request.php">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Pending Requests
                </a>
            </li>
            <li id="history">
                <a href="history.php">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    History
                </a>
            </li>
            <li id="students">
                <a href="student.php">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    Students
                </a>
            </li>
            <li id="facilities">
                <a href="manage_facilities.php">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    Facilities
                </a>
            </li>
            <li id="research">
                <a href="manage_research.php">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Research Papers
                </a>
            </li>
            <li>
                <a href="earlyRegistration.php">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Early Registration
                </a>
            </li>
        </ul>
    </aside>
</body>
</html>
