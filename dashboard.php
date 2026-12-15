
<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$name = $_SESSION['user_name'] ?? 'Student';
$email = $_SESSION['user_email'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Dashboard | BCA HUB 360</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: #f1f5f9;
    color: #101828;
}

header {
    background: #101828;
    color: white;
    padding: 20px 6%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.logo {
    font-size: 24px;
    font-weight: 800;
}

.logo span {
    color: #2dd4bf;
}

.logout {
    background: #2dd4bf;
    color: #101828;
    padding: 10px 20px;
    border-radius: 7px;
    text-decoration: none;
    font-weight: bold;
}

.container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 20px;
}

.welcome {
    background: linear-gradient(120deg, #101828, #183b56);
    color: white;
    padding: 38px;
    border-radius: 15px;
    margin-bottom: 35px;
}

.welcome h1 {
    font-size: 30px;
    margin-bottom: 10px;
}

.welcome p {
    color: #cbd5e1;
    line-height: 1.7;
}

.section-title {
    margin-bottom: 22px;
    font-size: 24px;
}

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(245px, 1fr));
    gap: 22px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 13px;
    border: 1px solid #e2e8f0;
    transition: 0.3s;
    display: flex;
    flex-direction: column;
}

.card:hover {
    transform: translateY(-5px);
    border-color: #2dd4bf;
    box-shadow: 0 8px 25px #10182812;
}

.card .icon {
    font-size: 34px;
    margin-bottom: 15px;
}

.card h3 {
    margin-bottom: 10px;
    color: #101828;
}

.card p {
    color: #64748b;
    font-size: 14px;
    line-height: 1.7;
    flex-grow: 1;
}

.card-link {
    display: inline-block;
    margin-top: 20px;
    padding: 11px 16px;
    background: #101828;
    color: white;
    text-decoration: none;
    border-radius: 7px;
    text-align: center;
    font-weight: 600;
    transition: 0.3s;
}

.card-link:hover {
    background: #0d9488;
}

.resource-card {
    border-top: 4px solid #0d9488;
}

.resource-list {
    margin-top: 12px;
    padding-left: 20px;
    color: #475569;
    font-size: 14px;
    line-height: 2;
}

footer {
    text-align: center;
    padding: 30px;
    color: #64748b;
    margin-top: 40px;
}

@media(max-width:600px) {
    header {
        padding: 18px;
    }

    .welcome {
        padding: 25px;
    }

    .welcome h1 {
        font-size: 23px;
    }
}
</style>

</head>

<body>

<header>

    <div class="logo">
        🎓 BCA <span>HUB 360</span>
    </div>

    <a href="logout.php" class="logout">Logout</a>

</header>

<div class="container">

    <div class="welcome">

        <h1>
            Welcome, <?php echo htmlspecialchars($name); ?>! 👋
        </h1>

        <p>Your Complete BCA Student Dashboard</p>

        <p style="margin-top:10px;">
            <?php echo htmlspecialchars($email); ?>
        </p>

    </div>

    <h2 class="section-title">Your Learning Space</h2>

    <div class="grid">

        <!-- All Resources -->

        <div class="card resource-card">

            <div class="icon">📚</div>

            <h3>All Resources</h3>

            <p>
                Access all your semester-wise study resources
                in one place.
            </p>

            <ul class="resource-list">
                <li>Previous Year Papers</li>
                <li>Important Exam Notes</li>
                <li>Test Round</li>
            </ul>

            <a href="study_material.php" class="card-link">
                Explore Resources →
            </a>

        </div>

        <!-- Semester Syllabus -->

        <div class="card">

            <div class="icon">📖</div>

            <h3>Semester Syllabus</h3>

            <p>
                Access semester-wise syllabus and subjects.
            </p>

            <a href="study_material.php" class="card-link">
                Explore →
            </a>

        </div>

        <!-- Programming Practicals -->

        <div class="card">

            <div class="icon">💻</div>

            <h3>Programming Practicals</h3>

            <p>
                Learn C, C++, Java, PHP, Python and SQL programs.
            </p>

            <a href="#" class="card-link">
                Coming Soon
            </a>

        </div>

        <!-- Viva Preparation -->

        <div class="card">

            <div class="icon">🎯</div>

            <h3>Viva Preparation</h3>

            <p>
                Practice important viva questions and answers.
            </p>

            <a href="#" class="card-link">
                Coming Soon
            </a>

        </div>

        <!-- Student Progress -->

        <div class="card">

            <div class="icon">📊</div>

            <h3>Student Progress</h3>

            <p>
                Track your academic learning progress.
            </p>

            <a href="#" class="card-link">
                Coming Soon
            </a>

        </div>

        <!-- Project Ideas -->

        <div class="card">

            <div class="icon">🚀</div>

            <h3>Project Ideas</h3>

            <p>
                Explore BCA projects and development ideas.
            </p>

            <a href="#" class="card-link">
                Coming Soon
            </a>

        </div>

        <!-- Internship & Jobs -->

        <div class="card">

            <div class="icon">💼</div>

            <h3>Internship & Jobs</h3>

            <p>
                Explore internship and career opportunities.
            </p>

            <a href="#" class="card-link">
                Coming Soon
            </a>

        </div>

    </div>

</div>

<footer>
    © 2026 BCA HUB 360 | All Rights Reserved
</footer>

</body>
</html>
