
<?php
session_start();
require_once "db.php";

// Only Admin Access
if (
    !isset($_SESSION['user_id']) ||
    ($_SESSION['user_role'] ?? '') !== 'admin'
) {
    header("Location: login.php");
    exit;
}

$adminName = $_SESSION['user_name'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | BCA HUB 360</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #1e293b;
        }

        header {
            background: #101f3c;
            color: white;
            padding: 20px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h2 {
            font-size: 25px;
        }

        header span {
            color: #20c7b5;
        }

        .logout {
            background: #e74c3c;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
        }

        .logout:hover {
            background: #c0392b;
        }

        .container {
            width: 88%;
            max-width: 1200px;
            margin: 35px auto;
        }

        .welcome {
            background: white;
            padding: 28px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .welcome h1 {
            color: #101f3c;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #64748b;
            line-height: 1.6;
        }

        .section-title {
            margin-bottom: 20px;
            color: #101f3c;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
        }

        .card {
            display: block;
            background: white;
            padding: 27px;
            border-radius: 13px;
            text-decoration: none;
            color: #1e293b;
            border: 1px solid #e5eaf2;
            box-shadow: 0 4px 14px rgba(0,0,0,0.04);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-6px);
            border-color: #20c7b5;
            box-shadow: 0 9px 22px rgba(0,0,0,0.09);
        }

        .icon {
            font-size: 38px;
            margin-bottom: 15px;
        }

        .card h3 {
            color: #101f3c;
            margin-bottom: 10px;
        }

        .card p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
            min-height: 45px;
        }

        .badge {
            display: inline-block;
            margin-top: 18px;
            background: #e1f8f5;
            color: #078477;
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
            margin-top: 40px;
        }

        @media(max-width: 600px) {
            header {
                padding: 18px 5%;
            }

            .container {
                width: 92%;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>BCA <span>HUB 360</span> | Admin</h2>

    <a href="logout.php" class="logout">Logout</a>
</header>

<div class="container">

    <div class="welcome">
        <h1>Welcome, <?php echo htmlspecialchars($adminName); ?> 👋</h1>
        <p>
            Admin Dashboard માં તમારું સ્વાગત છે.
            અહીંથી તમે semesters, subjects અને અન્ય
            academic information manage કરી શકો છો.
        </p>
    </div>

    <h2 class="section-title">Admin Controls</h2>

    <div class="cards">

        <a href="manage_semesters.php" class="card">
            <div class="icon">🎓</div>
            <h3>Manage Semesters</h3>
            <p>Add, edit and delete semesters.</p>
            <span class="badge">Manage</span>
        </a>

        <a href="manage_subjects.php" class="card">
            <div class="icon">📚</div>
            <h3>Manage Subjects</h3>
            <p>Control semester-wise subjects and syllabus.</p>
            <span class="badge">Manage</span>
        </a>

        <a href="index.php" class="card">
            <div class="icon">🏠</div>
            <h3>Visit Website</h3>
            <p>Open the BCA HUB 360 homepage.</p>
            <span class="badge">Visit</span>
        </a>

        <a href="dashboard.php" class="card">
            <div class="icon">👨‍🎓</div>
            <h3>Student Dashboard</h3>
            <p>View the student dashboard page.</p>
            <span class="badge">View</span>
        </a>

    </div>

</div>

<footer>
    © 2026 BCA HUB 360 | Admin Panel
</footer>

</body>
</html>
