<?php

session_start();

require_once "../config/database.php";

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {

        $message = "Please enter email and password.";
        $message_type = "danger";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $message_type = "danger";

    } else {

        $stmt = $conn->prepare(
            "SELECT id, role_id, name, email, password, is_active
             FROM users
             WHERE email = ?
             LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            if (!$user["is_active"]) {

                $message = "Your account has been deactivated.";
                $message_type = "danger";

            } elseif (password_verify($password, $user["password"])) {

                // Regenerate session ID for security
                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["role_id"] = $user["role_id"];
                $_SESSION["user_name"] = $user["name"];
                $_SESSION["user_email"] = $user["email"];

                // Update last login
                $update = $conn->prepare(
                    "UPDATE users
                     SET last_login = NOW()
                     WHERE id = ?"
                );

                $update->bind_param("i", $user["id"]);
                $update->execute();
                $update->close();

                // Redirect based on role
                if ((int)$user["role_id"] === 2) {

                    header("Location: ../admin/dashboard.php");
                    exit;

                } else {

                    header("Location: ../user/dashboard.php");
                    exit;
                }

            } else {

                $message = "Invalid email or password.";
                $message_type = "danger";
            }

        } else {

            $message = "Invalid email or password.";
            $message_type = "danger";
        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>TaskFlow - Login</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body class="bg-light">

<div class="container">

    <div class="row justify-content-center mt-5">

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-body p-4">

                    <h2 class="text-center mb-4">
                        TaskFlow Login
                    </h2>

                    <?php if ($message !== ""): ?>

                        <div class="alert alert-<?php echo $message_type; ?>">

                            <?php echo htmlspecialchars($message); ?>

                        </div>

                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Enter your email"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Enter your password"
                                required
                            >

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                        >
                            Login
                        </button>

                    </form>

                    <div class="text-center mt-3">

                        <a href="forgot-password.php">
                            Forgot Password?
                        </a>

                    </div>

                    <div class="text-center mt-2">

                        Don't have an account?

                        <a href="register.php">
                            Register
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>