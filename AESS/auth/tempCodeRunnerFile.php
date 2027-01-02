<?php
session_start();

require_once "../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {

        $error = "Please enter your username and password.";

    } else {

        try {
            $stmt = $conn->prepare("
                SELECT admin_id, username, password_hash
                FROM admins
                WHERE username = ?
                LIMIT 1
            ");

            $stmt->execute([$username]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($admin && password_verify($password, $admin["password_hash"])) {

                session_regenerate_id(true);

                $_SESSION["admin_id"] = $admin["admin_id"];
                $_SESSION["admin_username"] = $admin["username"];

                header("Location: ../admin/dashboard.php");
                exit;

            } else {

                $error = "Invalid username or password.";

            }

        } catch (PDOException $e) {

            $error = "Unable to process login. Please try again.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NGO Admin Login - AESS</title>

    <link rel="stylesheet" href="../assets/adminlogin.css">
</head>

<body>

    <div class="login-container">

        <header class="top-header">

            <div class="system-name">
                AUTISM EARLY SCREENING<br>
                SUPPORT SYSTEM
            </div>

            <a href="../index.php" class="back-button">
                ← Back
            </a>

        </header>


        <main class="login-content">

            <div class="login-card">

                <h1>Admin Login</h1>

                <p class="subtitle">
                    NGO Administrator
                </p>

                <?php if ($error !== ""): ?>
                    <div class="error-message">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>


                <form method="POST" action="admin-login.php">

                    <div class="form-group">

                        <label for="username">Username</label>

                        <div class="input-wrapper">

                            <span class="input-icon">♙</span>

                            <input
                                type="text"
                                id="username"
                                name="username"
                                placeholder="Username"
                                value="<?= htmlspecialchars($_POST["username"] ?? "") ?>"
                                required
                                autocomplete="username"
                            >

                        </div>

                    </div>


                    <div class="form-group">

                        <label for="password">Password</label>

                        <div class="input-wrapper">

                            <span class="input-icon">♙</span>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Password"
                                required
                                autocomplete="current-password"
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                onclick="togglePassword()"
                                aria-label="Show or hide password"
                            >
                                ◉
                            </button>

                        </div>

                    </div>


                    <div class="forgot-password">
                        <a href="#" onclick="return false;">
                            Forgot password?
                        </a>
                    </div>


                    <button type="submit" class="login-button">
                        Sign In
                    </button>

                </form>

            </div>

        </main>

    </div>


    <script>
        function togglePassword() {

            const passwordInput = document.getElementById("password");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
            } else {
                passwordInput.type = "password";
            }

        }
    </script>

</body>
</html>