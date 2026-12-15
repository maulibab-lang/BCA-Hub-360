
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

// Delete semester
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM semesters WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $message = "Semester deleted successfully.";
    } else {
        $message = "Unable to delete semester. It may be linked to other records.";
    }

    $stmt->close();
}

// Activate / Deactivate
if (isset($_GET['toggle'])) {
    $id = (int) $_GET['toggle'];

    $stmt = $conn->prepare(
        "UPDATE semesters SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_semesters.php");
    exit;
}

// Add or Update
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int) ($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $number = (int) ($_POST['semester_number'] ?? 0);

    if ($title === '' || $number < 1) {
        $message = "Please enter valid semester details.";
    } else {
        if ($id > 0) {
            $stmt = $conn->prepare(
                "UPDATE semesters SET title = ?, semester_number = ? WHERE id = ?"
            );
            $stmt->bind_param("sii", $title, $number, $id);
            $message = "Semester updated successfully.";
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO semesters (title, semester_number, is_active) VALUES (?, ?, 1)"
            );
            $stmt->bind_param("si", $title, $number);
            $message = "New semester added successfully.";
        }

        if (!$stmt->execute()) {
            $message = "Database Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

// Load semester for editing
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $stmt = $conn->prepare("SELECT * FROM semesters WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editData = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Get all semesters
$semesters = $conn->query(
    "SELECT * FROM semesters ORDER BY semester_number ASC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Semesters | BCA HUB 360</title>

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
    max-width: 1100px;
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
}

label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
}

input {
    width: 100%;
    padding: 13px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 15px;
}

button {
    background: #101828;
    color: white;
    border: none;
    border-radius: 8px;
    padding: 13px 22px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 20px;
}

button:hover {
    background: #0d9488;
}

.cancel {
    margin-left: 10px;
    color: #64748b;
    text-decoration: none;
}

.message {
    background: #ccfbf1;
    color: #115e59;
    padding: 13px;
    border-radius: 8px;
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

th, td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}

th {
    background: #f8fafc;
}

.status {
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.active {
    background: #ccfbf1;
    color: #0f766e;
}

.inactive {
    background: #fee2e2;
    color: #991b1b;
}

.action a {
    display: inline-block;
    margin: 3px;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
    color: #0d9488;
}

.action .delete {
    color: #dc2626;
}

@media(max-width:650px) {
    .form-grid {
        grid-template-columns: 1fr;
    }

    .panel {
        overflow-x: auto;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">🎓 BCA <span>HUB 360</span></div>
    <a class="back" href="admin_dashboard.php">← Admin Dashboard</a>
</header>

<div class="container">

    <h1>Manage Semesters</h1>
    <p class="subtitle">Add, edit and manage BCA semesters.</p>

    <?php if ($message !== ""): ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="panel">

        <h2>
            <?php echo $editData ? "Edit Semester" : "Add New Semester"; ?>
        </h2>

        <form method="POST">

            <input type="hidden" name="id"
                value="<?php echo (int)($editData['id'] ?? 0); ?>">

            <div class="form-grid" style="margin-top:20px;">

                <div>
                    <label>Semester Name</label>
                    <input type="text" name="title"
                        placeholder="Example: Semester 1"
                        value="<?php echo htmlspecialchars($editData['title'] ?? ''); ?>"
                        required>
                </div>

                <div>
                    <label>Semester Number</label>
                    <input type="number" name="semester_number"
                        min="1" placeholder="Example: 1"
                        value="<?php echo htmlspecialchars($editData['semester_number'] ?? ''); ?>"
                        required>
                </div>

            </div>

            <button type="submit">
                <?php echo $editData ? "Update Semester" : "Add Semester"; ?>
            </button>

            <?php if ($editData): ?>
                <a class="cancel" href="manage_semesters.php">Cancel</a>
            <?php endif; ?>

        </form>

    </div>

    <div class="panel">

        <h2>All Semesters</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Semester</th>
                    <th>Number</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($semesters && $semesters->num_rows > 0): ?>

                <?php while ($row = $semesters->fetch_assoc()): ?>

                    <tr>
                        <td><?php echo $row['id']; ?></td>

                        <td>
                            <?php echo htmlspecialchars($row['title']); ?>
                        </td>

                        <td><?php echo $row['semester_number']; ?></td>

                        <td>
                            <?php if ($row['is_active'] == 1): ?>
                                <span class="status active">Active</span>
                            <?php else: ?>
                                <span class="status inactive">Inactive</span>
                            <?php endif; ?>
                        </td>

                        <td class="action">
                            <a href="manage_semesters.php?edit=<?php echo $row['id']; ?>">
                                Edit
                            </a>

                            <a href="manage_semesters.php?toggle=<?php echo $row['id']; ?>">
                                Toggle Status
                            </a>

                            <a class="delete"
                               href="manage_semesters.php?delete=<?php echo $row['id']; ?>"
                               onclick="return confirm('Are you sure you want to delete this semester?');">
                                Delete
                            </a>
                        </td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="5">No semesters found.</td>
                </tr>

            <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
