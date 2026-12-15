
<?php
session_start();
require_once "db.php";

$message = "";

if (isset($_SESSION['user_id'])) {

    if ($_SESSION['user_role'] === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: dashboard.php");
    }

    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {

        $message = "Please enter Email and Password.";

    } else {

        $stmt = $conn->prepare(
            "SELECT id, name, email, password, role
             FROM users WHERE email = ? LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {

            if (password_verify($password, $user['password'])) {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: dashboard.php");
                }

                exit;

            } else {
                $message = "Invalid Email or Password.";
            }

        } else {
            $message = "Invalid Email or Password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | BCA HUB 360</title>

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
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.container {
    width: 100%;
    max-width: 440px;
    background: white;
    padding: 40px;
    border-radius: 18px;
    box-shadow: 0 15px 45px #10182815;
}

.logo {
    text-align: center;
    font-size: 27px;
    font-weight: 800;
    color: #101828;
    margin-bottom: 10px;
}

.logo span {
    color: #14b8a6;
}

.subtitle {
    text-align: center;
    color: #64748b;
    font-size: 14px;
    margin-bottom: 28px;
}

h2 {
    text-align: center;
    margin-bottom: 10px;
    color: #101828;
}

.form-group {
    margin-bottom: 20px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    font-weight: 600;
    color: #344054;
}

input {
    width: 100%;
    padding: 14px;
    border: 1px solid #d0d5dd;
    border-radius: 8px;
    outline: none;
    font-size: 14px;
}

input:focus {
    border-color: #14b8a6;
    box-shadow: 0 0 0 3px #14b8a620;
}

button {
    width: 100%;
    padding: 14px;
    background: #101828;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #14b8a6;
    color: #101828;
}

.message {
    padding: 12px;
    background: #fee2e2;
    color: #991b1b;
    border-radius: 8px;
    text-align: center;
    margin-bottom: 20px;
    font-size: 14px;
}

.links {
    text-align: center;
    margin-top: 22px;
    color: #64748b;
    font-size: 14px;
    line-height: 2.5;
}

a {
    color: #0d9488;
    text-decoration: none;
    font-weight: 700;
}
</style>
</head>

<body>

<div class="container">

    <div class="logo">🎓 BCA <span>HUB 360</span></div>

    <p class="subtitle">
        Your Complete BCA Student Ecosystem
    </p>

    <h2>Welcome Back!</h2>

    <p class="subtitle">Login to Your Account</p>

    <?php if ($message != ""): ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>Email Address</label>
            <input
                type="email"
                name="email"
                placeholder="Enter your email"
                required
                value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
            >
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Enter your password"
                required
            >
        </div>

        <button type="submit">
            Login to Account →
        </button>

    </form>

    <div class="links">
        Don't have an account?
        <a href="register.php">Register Now</a>

        <br>

        <a href="index.php">← Back to Homepage</a>
    </div>

</div>

</body>
</html>
