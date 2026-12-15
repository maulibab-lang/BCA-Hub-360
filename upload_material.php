
<?php
session_start();
require_once "db.php";

// Admin Login Check
if (!isset($_SESSION['user_id']) ||
    ($_SESSION['user_role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = "";
$messageType = "";

// Create upload folder if it does not exist
$uploadDir = "uploads/materials/";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Get semesters
$semesters = $conn->query(
    "SELECT id, title FROM semesters ORDER BY semester_number ASC"
);

// Get subjects
$subjects = $conn->query(
    "SELECT s.id, s.semester_id, s.subject_name, s.subject_code,
            sem.title AS semester_title
     FROM subjects s
     JOIN semesters sem ON s.semester_id = sem.id
     ORDER BY sem.semester_number ASC, s.subject_name ASC"
);

// Handle Upload
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST['save_material'])) {

    $semester_id = (int)($_POST['semester_id'] ?? 0);
    $subject_id = (int)($_POST['subject_id'] ?? 0);

    $material_type = trim($_POST['material_type'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $academic_year = trim($_POST['academic_year'] ?? '');

    $allowedTypes = [
        'Previous Year Papers',
        'Important Exam Notes',
        'Test Round'
    ];

    if (
        $semester_id <= 0 ||
        $subject_id <= 0 ||
        !in_array($material_type, $allowedTypes, true) ||
        $title === ''
    ) {
        $message = "Please fill all required details correctly.";
        $messageType = "error";

    } elseif (
        !isset($_FILES['material_file']) ||
        $_FILES['material_file']['error'] !== UPLOAD_ERR_OK
    ) {
        $message = "Please select a valid file to upload.";
        $messageType = "error";

    } elseif ($_FILES['material_file']['size'] > 10 * 1024 * 1024) {
        $message = "File size must be less than 10 MB.";
        $messageType = "error";

    } else {

        // Check subject belongs to selected semester
        $check = $conn->prepare(
            "SELECT id FROM subjects
             WHERE id = ? AND semester_id = ?"
        );

        $check->bind_param("ii", $subject_id, $semester_id);
        $check->execute();
        $subjectResult = $check->get_result();

        if ($subjectResult->num_rows === 0) {
            $message = "Selected subject does not belong to this semester.";
            $messageType = "error";

        } else {

            $originalName = $_FILES['material_file']['name'];
            $extension = strtolower(
                pathinfo($originalName, PATHINFO_EXTENSION)
            );

            $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];

            if (!in_array($extension, $allowedExtensions, true)) {
                $message = "Only PDF, JPG, JPEG and PNG files are allowed.";
                $messageType = "error";

            } else {

                // Verify actual file type
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mimeType = $finfo->file(
                    $_FILES['material_file']['tmp_name']
                );

                $allowedMimeTypes = [
                    'pdf'  => ['application/pdf'],
                    'jpg'  => ['image/jpeg'],
                    'jpeg' => ['image/jpeg'],
                    'png'  => ['image/png']
                ];

                if (!in_array(
                    $mimeType,
                    $allowedMimeTypes[$extension],
                    true
                )) {
                    $message = "Invalid file format.";
                    $messageType = "error";

                } else {

                    // Generate unique filename
                    $newFileName = uniqid('material_', true) . '.' . $extension;
                    $destination = $uploadDir . $newFileName;

                    if (move_uploaded_file(
                        $_FILES['material_file']['tmp_name'],
                        $destination
                    )) {

                        // Save material details in database
                        $stmt = $conn->prepare(
                            "INSERT INTO study_materials
                            (semester_id, subject_id, material_type,
                             title, description, file_path, academic_year)
                            VALUES (?, ?, ?, ?, ?, ?, ?)"
                        );

                        $stmt->bind_param(
                            "iisssss",
                            $semester_id,
                            $subject_id,
                            $material_type,
                            $title,
                            $description,
                            $destination,
                            $academic_year
                        );

                        if ($stmt->execute()) {
                            $message = "Material uploaded successfully!";
                            $messageType = "success";
                        } else {
                            // Remove file if database save fails
                            if (file_exists($destination)) {
                                unlink($destination);
                            }

                            $message = "Database Error: " . $stmt->error;
                            $messageType = "error";
                        }

                    } else {
                        $message = "File upload failed. Please try again.";
                        $messageType = "error";
                    }
                }
            }
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Upload Resources | BCA HUB 360</title>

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
    background: #0d9488;
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 7px;
}

.container {
    max-width: 750px;
    width: 92%;
    margin: 40px auto;
}

.form-card {
    background: white;
    padding: 32px;
    border-radius: 14px;
    box-shadow: 0 5px 25px #0000000d;
}

.form-card h1 {
    margin-bottom: 10px;
    color: #101f3c;
}

.subtitle {
    color: #64748b;
    margin-bottom: 25px;
    line-height: 1.5;
}

.form-group {
    margin-bottom: 20px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

input, select, textarea {
    width: 100%;
    padding: 13px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    font-size: 15px;
    outline: none;
    background: white;
}

input:focus, select:focus, textarea:focus {
    border-color: #0d9488;
}

textarea {
    resize: vertical;
    min-height: 100px;
}

input[type="file"] {
    background: #f8fafc;
}

button {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 8px;
    background: #0d9488;
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #0f766e;
}

.message {
    padding: 14px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: bold;
}

.success {
    background: #dcfce7;
    color: #166534;
}

.error {
    background: #fee2e2;
    color: #991b1b;
}

.note {
    margin-top: 12px;
    color: #64748b;
    font-size: 13px;
}

footer {
    text-align: center;
    padding: 25px;
    color: #64748b;
}

@media(max-width: 600px) {
    .form-card {
        padding: 22px;
    }
}
</style>
</head>

<body>

<header>
    <h2>BCA HUB 360</h2>
    <a href="admin_dashboard.php">Back to Dashboard</a>
</header>

<div class="container">

    <div class="form-card">

        <h1>Upload Resources</h1>

        <p class="subtitle">
            Upload Previous Year Papers, Important Exam Notes
            and Test Round resources for BCA students.
        </p>

        <?php if ($message !== "") { ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="form-group">
                <label>Select Semester *</label>

                <select name="semester_id" id="semester_id" required>
                    <option value="">Select Semester</option>

                    <?php
                    $semesters->data_seek(0);
                    while ($sem = $semesters->fetch_assoc()) {
                    ?>
                        <option value="<?php echo (int)$sem['id']; ?>">
                            <?php echo htmlspecialchars($sem['title']); ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <div class="form-group">
                <label>Select Subject *</label>

                <select name="subject_id" id="subject_id" required>
                    <option value="">First Select Semester</option>

                    <?php
                    $subjects->data_seek(0);
                    while ($sub = $subjects->fetch_assoc()) {
                    ?>
                        <option
                            value="<?php echo (int)$sub['id']; ?>"
                            data-semester="<?php echo (int)$sub['semester_id']; ?>"
                        >
                            <?php
                            echo htmlspecialchars(
                                $sub['subject_name'] .
                                (!empty($sub['subject_code'])
                                    ? ' (' . $sub['subject_code'] . ')'
                                    : '')
                            );
                            ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <div class="form-group">
                <label>Resource Type *</label>

                <select name="material_type" required>
                    <option value="">Select Resource Type</option>
                    <option value="Previous Year Papers">
                        Previous Year Papers
                    </option>
                    <option value="Important Exam Notes">
                        Important Exam Notes
                    </option>
                    <option value="Test Round">
                        Test Round
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Resource Title *</label>

                <input type="text"
                       name="title"
                       placeholder="Enter Resource Title"
                       maxlength="200"
                       required>
            </div>

            <div class="form-group">
                <label>Description</label>

                <textarea name="description"
                          placeholder="Enter resource description"></textarea>
            </div>

            <div class="form-group">
                <label>Academic Year</label>

                <input type="text"
                       name="academic_year"
                       placeholder="Example: 2025-2026"
                       maxlength="20">
            </div>

            <div class="form-group">
                <label>Upload File *</label>

                <input type="file"
                       name="material_file"
                       accept=".pdf,.jpg,.jpeg,.png"
                       required>

                <p class="note">
                    Allowed formats: PDF, JPG, JPEG, PNG.
                    Maximum file size: 10 MB.
                </p>
            </div>

            <button type="submit" name="save_material">
                Upload Resource
            </button>

        </form>

    </div>

</div>

<footer>
    © 2026 BCA HUB 360 | All Rights Reserved
</footer>

<script>
const semesterSelect = document.getElementById("semester_id");
const subjectSelect = document.getElementById("subject_id");

const allSubjects = Array.from(subjectSelect.options).slice(1);

semesterSelect.addEventListener("change", function () {

    const selectedSemester = this.value;

    subjectSelect.innerHTML =
        '<option value="">Select Subject</option>';

    allSubjects.forEach(function(option) {

        if (option.dataset.semester === selectedSemester) {
            subjectSelect.appendChild(option.cloneNode(true));
        }

    });

});
</script>

</body>
</html>
