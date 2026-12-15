
<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$allowedTypes = [
    'Previous Year Papers',
    'Important Exam Notes',
    'Test Round'
];

$selectedSemester = isset($_GET['semester_id'])
    ? (int)$_GET['semester_id'] : 0;

$type = $_GET['type'] ?? 'All';

if ($type !== 'All' && !in_array($type, $allowedTypes, true)) {
    $type = 'All';
}

// Get semesters
$semesterQuery = $conn->query(
    "SELECT id, title FROM semesters ORDER BY semester_number ASC"
);

// Get resources
$sql = "SELECT sm.*, s.subject_name, s.subject_code,
               sem.title AS semester_title
        FROM study_materials sm
        JOIN subjects s ON sm.subject_id = s.id
        JOIN semesters sem ON sm.semester_id = sem.id
        WHERE 1=1";

if ($selectedSemester > 0) {
    $sql .= " AND sm.semester_id = ?";
}

if ($type !== 'All') {
    $sql .= " AND sm.material_type = ?";
}

$sql .= " ORDER BY sm.uploaded_at DESC";

$stmt = $conn->prepare($sql);

if ($selectedSemester > 0 && $type !== 'All') {
    $stmt->bind_param("is", $selectedSemester, $type);
} elseif ($selectedSemester > 0) {
    $stmt->bind_param("i", $selectedSemester);
} elseif ($type !== 'All') {
    $stmt->bind_param("s", $type);
}

$stmt->execute();
$materials = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>All Resources | BCA HUB 360</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f3f6fb;
    color: #172554;
}

header {
    background: #101f3c;
    color: white;
    padding: 22px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

header h2 {
    font-size: 24px;
}

header a {
    color: white;
    text-decoration: none;
    background: #0d9488;
    padding: 10px 18px;
    border-radius: 7px;
}

.container {
    width: 88%;
    max-width: 1200px;
    margin: 38px auto;
}

.heading {
    margin-bottom: 25px;
}

.heading h1 {
    font-size: 30px;
    margin-bottom: 8px;
}

.heading p {
    color: #64748b;
}

.filters {
    background: white;
    padding: 22px;
    border-radius: 12px;
    margin-bottom: 28px;
    box-shadow: 0 4px 15px #00000008;
}

form {
    display: flex;
    flex-wrap: wrap;
    align-items: end;
    gap: 15px;
}

.field {
    flex: 1;
    min-width: 200px;
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 8px;
}

select {
    width: 100%;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    background: white;
}

button {
    padding: 12px 22px;
    border: none;
    background: #0d9488;
    color: white;
    border-radius: 7px;
    font-weight: bold;
    cursor: pointer;
}

.resource-card {
    background: white;
    padding: 24px;
    border-radius: 12px;
    margin-bottom: 18px;
    border-left: 5px solid #0d9488;
    box-shadow: 0 4px 15px #00000008;
}

.resource-card h3 {
    color: #101f3c;
    margin: 10px 0;
}

.resource-type {
    display: inline-block;
    background: #ccfbf1;
    color: #0f766e;
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: bold;
}

.details {
    color: #64748b;
    line-height: 1.9;
    margin: 12px 0 18px;
}

.actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.actions a {
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 7px;
    color: white;
    background: #101f3c;
}

.actions .download {
    background: #0d9488;
}

.empty {
    background: white;
    padding: 40px 20px;
    text-align: center;
    border-radius: 12px;
    color: #64748b;
}

footer {
    text-align: center;
    padding: 25px;
    color: #64748b;
    margin-top: 40px;
}

@media(max-width: 600px) {
    .container {
        width: 92%;
    }

    header {
        padding: 20px;
    }
}
</style>
</head>

<body>

<header>
    <h2>BCA HUB 360</h2>
    <a href="dashboard.php">Back to Dashboard</a>
</header>

<div class="container">

    <div class="heading">
        <h1>All Resources</h1>
        <p>Previous Year Papers, Important Exam Notes and Test Round.</p>
    </div>

    <div class="filters">
        <form method="GET">

            <div class="field">
                <label>Select Semester</label>

                <select name="semester_id">
                    <option value="0">All Semesters</option>

                    <?php while ($sem = $semesterQuery->fetch_assoc()) { ?>
                        <option
                            value="<?php echo (int)$sem['id']; ?>"
                            <?php echo $selectedSemester == $sem['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($sem['title']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="field">
                <label>Select Resource Type</label>

                <select name="type">
                    <option value="All">All Resources</option>

                    <?php foreach ($allowedTypes as $resourceType) { ?>
                        <option
                            value="<?php echo htmlspecialchars($resourceType); ?>"
                            <?php echo $type === $resourceType ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($resourceType); ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <button type="submit">Search Resources</button>

        </form>
    </div>

    <?php if ($materials->num_rows > 0) { ?>

        <?php while ($row = $materials->fetch_assoc()) { ?>

            <div class="resource-card">

                <span class="resource-type">
                    <?php echo htmlspecialchars($row['material_type']); ?>
                </span>

                <h3>
                    <?php echo htmlspecialchars($row['title']); ?>
                </h3>

                <div class="details">

                    <strong>Subject:</strong>
                    <?php echo htmlspecialchars($row['subject_name']); ?>

                    <?php if (!empty($row['subject_code'])) { ?>
                        (<?php echo htmlspecialchars($row['subject_code']); ?>)
                    <?php } ?>

                    <br>

                    <strong>Semester:</strong>
                    <?php echo htmlspecialchars($row['semester_title']); ?>

                    <br>

                    <strong>Academic Year:</strong>
                    <?php echo htmlspecialchars($row['academic_year'] ?: 'Not specified'); ?>

                    <br>

                    <strong>Uploaded:</strong>
                    <?php echo date('d M Y', strtotime($row['uploaded_at'])); ?>

                    <?php if (!empty($row['description'])) { ?>
                        <br>
                        <strong>Description:</strong>
                        <?php echo nl2br(htmlspecialchars($row['description'])); ?>
                    <?php } ?>

                </div>

                <div class="actions">

                    <a href="<?php echo htmlspecialchars($row['file_path']); ?>"
                       target="_blank" rel="noopener">
                        View Resource
                    </a>

                    <a class="download"
                       href="<?php echo htmlspecialchars($row['file_path']); ?>"
                       download>
                        Download
                    </a>

                </div>

            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="empty">
            <h3>No Resources Found</h3>
            <p>Currently, no resources are available for this selection.</p>
        </div>

    <?php } ?>

</div>

<footer>
    © 2026 BCA HUB 360 | All Rights Reserved
</footer>

</body>
</html>
