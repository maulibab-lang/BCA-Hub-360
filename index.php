
<?php
require_once "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>BCA HUB 360 | Complete Student Ecosystem</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Arial, sans-serif;
}

body {
    background: #f8fafc;
    color: #101828;
}

/* HEADER */

header {
    background: #ffffff;
    padding: 18px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 3px 20px rgba(16,24,40,0.06);
    position: sticky;
    top: 0;
    z-index: 100;
}

.logo {
    font-size: 25px;
    font-weight: 800;
    color: #101828;
    letter-spacing: -1px;
}

.logo span {
    color: #14b8a6;
}

nav {
    display: flex;
    align-items: center;
    gap: 28px;
}

nav a {
    color: #344054;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    transition: 0.3s;
}

nav a:hover {
    color: #14b8a6;
}

.nav-btn {
    background: #101828;
    color: white !important;
    padding: 11px 20px;
    border-radius: 7px;
}

.nav-btn:hover {
    background: #14b8a6;
}

/* HERO SECTION */

.hero {
    background: #101828;
    color: white;
    padding: 105px 8%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 40px;
    min-height: 510px;
}

.hero-content {
    max-width: 680px;
}

.tag {
    display: inline-block;
    background: rgba(20,184,166,0.15);
    color: #5eead4;
    padding: 9px 17px;
    border-radius: 30px;
    font-size: 13px;
    margin-bottom: 25px;
}

.hero h1 {
    font-size: clamp(36px, 5vw, 58px);
    line-height: 1.15;
    margin-bottom: 22px;
}

.hero h1 span {
    color: #2dd4bf;
}

.hero p {
    font-size: 17px;
    line-height: 1.9;
    color: #cbd5e1;
    margin-bottom: 30px;
}

.buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
}

.btn {
    display: inline-block;
    padding: 14px 25px;
    border-radius: 7px;
    background: #14b8a6;
    color: #101828;
    font-weight: 700;
    text-decoration: none;
    transition: 0.3s;
}

.btn:hover {
    background: #5eead4;
    transform: translateY(-3px);
}

.btn-outline {
    background: transparent;
    border: 1px solid #64748b;
    color: white;
}

.btn-outline:hover {
    background: white;
    color: #101828;
}

/* HERO DECORATION */

.hero-box {
    background: #1e293b;
    border: 1px solid #334155;
    padding: 32px;
    border-radius: 18px;
    width: 310px;
    flex-shrink: 0;
}

.hero-box h3 {
    color: #5eead4;
    margin-bottom: 22px;
    font-size: 21px;
}

.hero-box p {
    font-size: 15px;
    padding: 13px 0;
    border-bottom: 1px solid #334155;
    margin: 0;
}

/* GENERAL SECTIONS */

.section {
    padding: 80px 7%;
    text-align: center;
}

.section-tag {
    color: #0d9488;
    font-weight: 700;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.section h2 {
    font-size: 34px;
    margin: 13px 0;
}

.section-desc {
    color: #64748b;
    line-height: 1.8;
}

/* FEATURE CARDS */

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 23px;
    margin-top: 42px;
}

.card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 13px;
    padding: 30px 24px;
    text-align: left;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-7px);
    border-color: #14b8a6;
    box-shadow: 0 12px 30px rgba(16,24,40,0.08);
}

.card-icon {
    font-size: 30px;
    margin-bottom: 18px;
    background: #e6fffb;
    width: 58px;
    height: 58px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 12px;
}

.card h3 {
    font-size: 18px;
    margin-bottom: 12px;
}

.card p {
    color: #64748b;
    font-size: 14px;
    line-height: 1.8;
}

/* SEMESTERS */

.semester-section {
    background: #ecfdf9;
}

.semesters {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
    gap: 15px;
    margin-top: 35px;
}

.semester {
    background: white;
    border: 1px solid #ccfbf1;
    padding: 24px 10px;
    border-radius: 10px;
    font-weight: 700;
    color: #0f766e;
    transition: 0.3s;
}

.semester:hover {
    background: #14b8a6;
    color: #101828;
}

/* CTA */

.cta {
    background: #101828;
    color: white;
    padding: 70px 20px;
    text-align: center;
}

.cta h2 {
    font-size: 32px;
    margin-bottom: 15px;
}

.cta p {
    color: #cbd5e1;
    margin-bottom: 25px;
}

/* FOOTER */

footer {
    background: #0b1220;
    color: #94a3b8;
    padding: 30px 7%;
    text-align: center;
    line-height: 2;
}

footer strong {
    color: #5eead4;
}

/* RESPONSIVE */

@media(max-width: 850px) {
    header {
        flex-direction: column;
        gap: 18px;
    }

    nav {
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
    }

    .hero {
        flex-direction: column;
        text-align: center;
    }

    .hero-box {
        width: 100%;
        max-width: 400px;
    }

    .buttons {
        justify-content: center;
    }
}

@media(max-width: 500px) {
    .hero {
        padding: 70px 6%;
    }

    .section {
        padding: 55px 6%;
    }

    .section h2 {
        font-size: 27px;
    }
}
</style>
</head>

<body>

<!-- HEADER -->

<header>

    <div class="logo">
        🎓 BCA <span>HUB 360</span>
    </div>

    <nav>
        <a href="index.php">Home</a>
        <a href="#about">About</a>
        <a href="#features">Features</a>
        <a href="#semesters">Semesters</a>
        <a href="login.php">Login</a>
        <a href="register.php" class="nav-btn">Join Now</a>
    </nav>

</header>

<!-- HERO -->

<section class="hero">

    <div class="hero-content">

        <div class="tag">
            YOUR COMPLETE BCA STUDENT ECOSYSTEM
        </div>

        <h1>
            Everything You Need.<br>
            One <span>Student Platform.</span>
        </h1>

        <p>
            Learn, Practice, Prepare and Grow with BCA HUB 360.
            BCA વિદ્યાર્થીઓ માટે અભ્યાસ, Coding, Practicals,
            Exams અને Career ની તમામ સુવિધાઓ એક જ જગ્યાએ.
        </p>

        <div class="buttons">

            <a href="register.php" class="btn">
                Get Started →
            </a>

            <a href="login.php" class="btn btn-outline">
                Student Login
            </a>

        </div>

    </div>

    <div class="hero-box">

        <h3>Explore Your Journey</h3>

        <p>📚 Semester-wise Study Materials</p>
        <p>💻 Programming & Practicals</p>
        <p>📝 Exam & Viva Preparation</p>
        <p>📊 Student Progress</p>
        <p>🚀 Projects & Career</p>

    </div>

</section>

<!-- ABOUT -->

<section class="section" id="about">

    <div class="section-tag">About Our Platform</div>

    <h2>Welcome to BCA HUB 360</h2>

    <p class="section-desc">
        One platform for learning, practicing and growing.<br>
        અભ્યાસથી લઈને Career સુધીની સંપૂર્ણ Student Journey.
    </p>

</section>

<!-- FEATURES -->

<section class="section" id="features">

    <div class="section-tag">What We Offer</div>

    <h2>Everything For BCA Students</h2>

    <p class="section-desc">
        Smart tools and resources to make your student life easier.
    </p>

    <div class="cards">

        <div class="card">
            <div class="card-icon">📚</div>
            <h3>Study Materials</h3>
            <p>Semester-wise Notes, Syllabus, Books and Learning Resources.</p>
        </div>

        <div class="card">
            <div class="card-icon">💻</div>
            <h3>Programming Practicals</h3>
            <p>C, C++, Java, Python, PHP and SQL Programs with Outputs.</p>
        </div>

        <div class="card">
            <div class="card-icon">📝</div>
            <h3>Exam Preparation</h3>
            <p>Previous Year Papers, Viva Questions, Quizzes and Tests.</p>
        </div>

        <div class="card">
            <div class="card-icon">📊</div>
            <h3>Student Dashboard</h3>
            <p>Track Attendance, Internal Marks and Semester Progress.</p>
        </div>

        <div class="card">
            <div class="card-icon">🚀</div>
            <h3>Project Generator</h3>
            <p>Explore creative BCA Projects and programming ideas.</p>
        </div>

        <div class="card">
            <div class="card-icon">💼</div>
            <h3>Internship & Jobs</h3>
            <p>Explore Internship Opportunities, Skills and Job Resources.</p>
        </div>

    </div>

</section>

<!-- SEMESTERS -->

<section class="section semester-section" id="semesters">

    <div class="section-tag">Academic Learning</div>

    <h2>Explore All 8 Semesters</h2>

    <p class="section-desc">
        Your complete academic journey, semester by semester.
    </p>

    <div class="semesters">

        <?php
        $result = $conn->query(
            "SELECT * FROM semesters WHERE is_active = 1 ORDER BY semester_number ASC"
        );

        if ($result && $result->num_rows > 0):
            while ($sem = $result->fetch_assoc()):
        ?>

            <div class="semester">
                <?php echo htmlspecialchars($sem['title']); ?>
            </div>

        <?php
            endwhile;
        else:
        ?>

            <p>No semesters available.</p>

        <?php endif; ?>

    </div>

</section>

<!-- CTA -->

<section class="cta">

    <h2>Start Your BCA Journey Today</h2>

    <p>
        Learn Today. Build Tomorrow. Lead the Future.
    </p>

    <a href="register.php" class="btn">
        Join BCA HUB 360 →
    </a>

</section>

<!-- FOOTER -->

<footer>

    <p>
        <strong>BCA HUB 360</strong> | Your Complete Student Ecosystem
    </p>

    <p>
        © 2026 BCA HUB 360. All Rights Reserved.
    </p>

    <p>
        Learn • Practice • Build • Grow
    </p>

</footer>

</body>
</html>
