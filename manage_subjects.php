
<?php
session_start();
require_once "db.php";

// Admin access only
if (!isset($_SESSION['user_id']) ||
    ($_SESSION['user_role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = "";
$editData = null;

// Delete subject
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM subjects WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: manage_subjects.php?msg=deleted");
        exit;
    } else {
        $message = "Unable to delete subject.";
    }

    $stmt->close();
}

// Add or Update subject
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = (int)($_POST['id'] ?? 0);
    $semester_id = (int)($_POST['semester_id'] ?? 0);
    $subject_name = trim($_POST['subject_name'] ?? '');
    $subject_code = trim($_POST['subject_code'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($semester_id < 1 || $subject_name === '') {
        $message = "Please enter Subject Name and select Semester.";
    } else {

        if ($id > 0) {

            $stmt = $conn->prepare(
                "UPDATE subjects
                 SET semester_id = ?, subject_name = ?,
                     subject_code = ?, description = ?
                 WHERE id = ?"
            );

            $stmt->bind_param(
                "isssi",
                $semester_id,
                $subject_name,
                $subject_code,
                $description,
                $id
            );

        } else {

            $stmt = $conn->prepare(
                "INSERT INTO subjects
                 (semester_id, subject_name, subject_code, description)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "isss",
                $semester_id,
                $subject_name,
                $subject_code,
                $description
            );
        }

        if ($stmt->execute()) {
            header("Location: manage_subjects.php?msg=saved");
            exit;
        } else {
            $message = "Database Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

// Success messages
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'saved') {
        $message = "Subject saved successfully!";
    } elseif ($_GET['msg'] === 'deleted') {
        $message = "Subject deleted successfully!";
    }
}

// Get subject for editing
if (isset($_GET['edit'])) {

    $id = (int)$_GET['edit'];

    $stmt = $conn->prepare(
        "SELECT * FROM subjects WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editData = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Get semesters
$semesters = $conn->query(
    "SELECT id, title, semester_number
     FROM semesters
     ORDER BY semester_number ASC"
);

// Get all subjects
$subjects = $conn->query(
    "SELECT subjects.*, semesters.title
     FROM subjects
     LEFT JOIN semesters
     ON subjects.semester_id = semesters.id
     ORDER BY semesters.semester_number ASC, subjects.subject_name ASC"
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Subjects | BCA HUB 360</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Arial, sans-serif;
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
}

.logo {
    font-size: 24px;
    font-weight: 800;
}

.logo span {
    color: #2dd4bf;
}

.back {
    color: #2dd4bf;
    text-decoration: none;
    font-weight: bold;
}

.container {
    max-width: 1150px;
    margin: 40px auto;
    padding: 0 20px;
}

h1 {
    margin-bottom: 10px;
}

.subtitle {
    color: #64748b;
    margin-bottom: 25px;
}

.panel {
    background: white;
    padding: 28px;
    border-radius: 14px;
    margin-bottom: 25px;
    border: 1px solid #e2e8f0;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
    margin-top: 20px;
}

label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
}

input, select, textarea {
    width: 100%;
    padding: 13px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 15px;
    outline: none;
}

textarea {
    resize: vertical;
    min-height: 90px;
}

input:focus, select:focus, textarea:focus {
    border-color: #14b8a6;
}

button {
    background: #101828;
    color: white;
    border: none;
    border-radius: 8px;
    padding: 13px 24px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 20px;
}

button:hover {
    background: #0d9488;
}

.cancel {
    margin-left: 12px;
    color: #64748b;
    text-decoration: none;
}

.message {
    background: #ccfbf1;
    color: #115e59;
    padding: 14px;
    border-radius: 8px;
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    min-width: 650px;
}

th, td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}

th {
    background: #f8fafc;
}

.action a {
    text-decoration: none;
    font-weight: bold;
    font-size: 13px;
    margin-right: 10px;
    color: #0d9488;
}

.action .delete {
    color: #dc2626;
}

.table-wrap {
    overflow-x: auto;
}

footer {
    text-align: center;
    padding: 30px;
    color: #64748b;
}

@media(max-width:650px) {
    .form-grid {
        grid-template-columns: 1fr;
    }

    .panel {
        padding: 20px;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">🎓 BCA <span>HUB 360</span></div>
    <a href="admin_dashboard.php" class="back">
        ← Admin Dashboard
    </a>
</header>

<div class="container">

    <h1>Manage Subjects</h1>
    <p class="subtitle">
        Add, edit and manage semester-wise BCA subjects.
    </p>

    <?php if ($message !== ""): ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="panel">

        <h2>
            <?php echo $editData ? "Edit Subject" : "Add New Subject"; ?>
        </h2>

        <form method="POST">

            <input type="hidden" name="id"
                value="<?php echo (int)($editData['id'] ?? 0); ?>">

            <div class="form-grid">

                <div>
                    <label>Select Semester</label>

                    <select name="semester_id" required>
                        <option value="">Choose Semester</option>

                        <?php while ($sem = $semesters->fetch_assoc()): ?>

                            <option value="<?php echo $sem['id']; ?>"
                                <?php
                                if (
                                    (int)($editData['semester_id'] ?? 0)
                                    === (int)$sem['id']
                                ) {
                                    echo "selected";
                                }
                                ?>>
                                <?php echo htmlspecialchars($sem['title']); ?>
                            </option>

                        <?php endwhile; ?>

                    </select>
                </div>

                <div>
                    <label>Subject Name</label>

                    <input type="text"
                        name="subject_name"
                        placeholder="Example: C Programming"
                        value="<?php echo htmlspecialchars($editData['subject_name'] ?? ''); ?>"
                        required>
                </div>

                <div>
                    <label>Subject Code</label>

                    <input type="text"
                        name="subject_code"
                        placeholder="Example: BCA101"
                        value="<?php echo htmlspecialchars($editData['subject_code'] ?? ''); ?>">
                </div>

                <div>
                    <label>Subject Description</label>

                    <textarea name="description"
                        placeholder="Enter subject description"><?php
                        echo htmlspecialchars($editData['description'] ?? '');
                    ?></textarea>
                </div>

            </div>

            <button type="submit">
                <?php echo $editData ? "Update Subject" : "Add Subject"; ?>
            </button>

            <?php if ($editData): ?>
                <a href="manage_subjects.php" class="cancel">
                    Cancel
                </a>
            <?php endif; ?>

        </form>

    </div>

    <div class="panel">

        <h2>All Subjects</h2>

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Semester</th>
                        <th>Subject Name</th>
                        <th>Subject Code</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($subjects && $subjects->num_rows > 0): ?>

                    <?php while ($row = $subjects->fetch_assoc()): ?>

                        <tr>

                            <td><?php echo $row['id']; ?></td>

                            <td>
                                <?php echo htmlspecialchars($row['title'] ?? 'N/A'); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['subject_name']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['subject_code'] ?? ''); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['description'] ?? ''); ?>
                            </td>

                            <td class="action">

                                <a href="manage_subjects.php?edit=<?php echo $row['id']; ?>">
                                    Edit
                                </a>

                                <a class="delete"
                                   href="manage_subjects.php?delete=<?php echo $row['id']; ?>"
                                   onclick="return confirm('Are you sure you want to delete this subject?');">
                                    Delete
                                </a>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6">No subjects found. Add your first subject.</td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<footer>
    © 2026 BCA HUB 360 | All Rights Reserved
</footer>

</body>
</html>
