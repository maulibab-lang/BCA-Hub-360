
<?php
require_once "db.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $semester_id = (int)$_POST['semester_id'];

    if (
        empty($name) || empty($email) ||
        empty($mobile) || empty($password) ||
        empty($semester_id)
    ) {
        $message = "Please fill all fields.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email.";
        $messageType = "error";

    } elseif (!preg_match('/^[0-9]{10,15}$/', $mobile)) {
        $message = "Enter a valid mobile number.";
        $messageType = "error";

    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";
        $messageType = "error";

    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
        $messageType = "error";

    } else {

        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );
        $check->bind_param("s", $email);
        $check->execute();
        $existing = $check->get_result();

        if ($existing->num_rows > 0) {

            $message = "Email already registered. Please Login.";
            $messageType = "error";

        } else {

            $sem = $conn->prepare(
                "SELECT id FROM semesters
                 WHERE id = ? AND is_active = 1"
            );
            $sem->bind_param("i", $semester_id);
            $sem->execute();

            if ($sem->get_result()->num_rows == 0) {

                $message = "Please select a valid semester.";
                $messageType = "error";

            } else {

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $role = "student";

                $stmt = $conn->prepare(
                    "INSERT INTO users
                    (name, email, password, role, mobile, semester_id)
                    VALUES (?, ?, ?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "sssssi",
                    $name,
                    $email,
                    $hashedPassword,
                    $role,
                    $mobile,
                    $semester_id
                );

                if ($stmt->execute()) {
                    $message = "Registration Successful! You can Login now.";
                    $messageType = "success";
                } else {
                    $message = "Registration failed. Please try again.";
                    $messageType = "error";
                }
            }
        }
    }
}

$semesters = $conn->query(
    "SELECT id, title FROM semesters
     WHERE is_active = 1
     ORDER BY semester_number ASC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Registration | BCA HUB 360</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Arial, sans-serif;
}

body {
    background: #f1f5f9;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px 15px;
}

.container {
    width: 100%;
    max-width: 520px;
    background: white;
    border-radius: 18px;
    padding: 38px;
    box-shadow: 0 15px 45px rgba(16,24,40,0.10);
}

.logo {
    text-align: center;
    font-size: 27px;
    font-weight: 800;
    color: #101828;
    margin-bottom: 8px;
}

.logo span {
    color: #14b8a6;
}

.subtitle {
    text-align: center;
    color: #64748b;
    margin-bottom: 28px;
    font-size: 14px;
}

h2 {
    color: #101828;
    text-align: center;
    margin-bottom: 8px;
    font-size: 25px;
}

.form-group {
    margin-bottom: 17px;
}

label {
    display: block;
    margin-bottom: 7px;
    font-size: 14px;
    font-weight: 600;
    color: #344054;
}

input, select {
    width: 100%;
    padding: 13px;
    border: 1px solid #d0d5dd;
    border-radius: 8px;
    font-size: 14px;
    outline: none;
    background: white;
}

input:focus, select:focus {
    border-color: #14b8a6;
    box-shadow: 0 0 0 3px rgba(20,184,166,0.12);
}

button {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 8px;
    background: #101828;
    color: white;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    margin-top: 8px;
    transition: 0.3s;
}

button:hover {
    background: #14b8a6;
    color: #101828;
}

.message {
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 14px;
    text-align: center;
}

.success {
    background: #dcfce7;
    color: #166534;
}

.error {
    background: #fee2e2;
    color: #991b1b;
}

.login {
    text-align: center;
    margin-top: 22px;
    font-size: 14px;
    color: #64748b;
}

.login a, .back a {
    color: #0d9488;
    text-decoration: none;
    font-weight: 700;
}

.back {
    text-align: center;
    margin-top: 20px;
    font-size: 14px;
}

@media(max-width: 480px) {
    .container {
        padding: 25px 20px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="logo">🎓 BCA <span>HUB 360</span></div>

    <p class="subtitle">
        Your Complete BCA Student Ecosystem
    </p>

    <h2>Create Student Account</h2>

    <p class="subtitle">
        Join our learning community today!
    </p>

    <?php if ($message != ""): ?>
        <div class="message <?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <div class="form-group">
            <label>Full Name / પૂરું નામ</label>
            <input type="text" name="name"
            placeholder="Enter your full name"
            maxlength="100" required
            value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label>Email Address / ઈમેઇલ</label>
            <input type="email" name="email"
            placeholder="example@gmail.com"
            maxlength="150" required
            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label>Mobile Number / મોબાઇલ નંબર</label>
            <input type="tel" name="mobile"
            placeholder="Enter mobile number"
            maxlength="15" required
            value="<?php echo htmlspecialchars($_POST['mobile'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label>Current Semester / સેમેસ્ટર</label>

            <select name="semester_id" required>
                <option value="">Select Your Semester</option>

                <?php while ($sem = $semesters->fetch_assoc()): ?>
                    <option value="<?php echo $sem['id']; ?>"
                    <?php
                    if (isset($_POST['semester_id']) &&
                        $_POST['semester_id'] == $sem['id']) {
                        echo "selected";
                    }
                    ?>>
                        <?php echo htmlspecialchars($sem['title']); ?>
                    </option>
                <?php endwhile; ?>

            </select>
        </div>

        <div class="form-group">
            <label>Password / પાસવર્ડ</label>
            <input type="password" name="password"
            placeholder="Minimum 8 characters"
            minlength="8" required>
        </div>

        <div class="form-group">
            <label>Confirm Password / ફરી પાસવર્ડ લખો</label>
            <input type="password" name="confirm_password"
            placeholder="Confirm your password"
            minlength="8" required>
        </div>

        <button type="submit">
            Create My Account →
        </button>

    </form>

    <div class="login">
        Already have an account?
        <a href="login.php">Login Here</a>
    </div>

    <div class="back">
        <a href="index.php">← Back to Homepage</a>
    </div>

</div>

</body>
</html>
