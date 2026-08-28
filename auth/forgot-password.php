<?php

date_default_timezone_set("Asia/Kolkata");

session_start();

require_once "../config/database.php";

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");

    if ($email === "") {

        $message = "Please enter your email address.";
        $message_type = "danger";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $message_type = "danger";

    } else {

        /*
        |--------------------------------------------------------------------------
        | Find User
        |--------------------------------------------------------------------------
        */

        $stmt = $conn->prepare(
            "SELECT id, name
             FROM users
             WHERE email = ?
             LIMIT 1"
        );

        $stmt->bind_param("s", $email);

        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            /*
            |--------------------------------------------------------------------------
            | Generate Reset Token
            |--------------------------------------------------------------------------
            */

            $token = bin2hex(random_bytes(32));

            $expires_at = date(
    "Y-m-d H:i:s",
    strtotime("+1 hour")
);

            /*
            |--------------------------------------------------------------------------
            | Remove Existing Tokens
            |--------------------------------------------------------------------------
            */

            $delete = $conn->prepare(
                "DELETE FROM password_resets
                 WHERE user_id = ?"
            );

            $delete->bind_param(
                "i",
                $user["id"]
            );

            $delete->execute();

            $delete->close();

            /*
            |--------------------------------------------------------------------------
            | Save New Token
            |--------------------------------------------------------------------------
            */

            $insert = $conn->prepare(
                "INSERT INTO password_resets
                (user_id, token, expires_at)
                VALUES (?, ?, ?)"
            );

            $insert->bind_param(
                "iss",
                $user["id"],
                $token,
                $expires_at
            );

            $insert->execute();

            $insert->close();


            /*
            |--------------------------------------------------------------------------
            | Development Reset Link
            |--------------------------------------------------------------------------
            |
            | For this internship project we display the link directly.
            | In production this link would normally be sent by email.
            |
            */

            $reset_link =
                "http://localhost:8000/auth/reset-password.php?token="
                . urlencode($token);

            $message =
                "Reset link generated successfully:<br><br>"
                . "<a href='" . htmlspecialchars($reset_link) . "'>"
                . htmlspecialchars($reset_link)
                . "</a>";

            $message_type = "success";

        } else {

            /*
            |--------------------------------------------------------------------------
            | Security-friendly response
            |--------------------------------------------------------------------------
            */

            $message =
                "If an account with that email exists, "
                . "a password reset link has been generated.";

            $message_type = "success";
        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Forgot Password - TaskFlow</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body class="bg-light">


<div class="container">

    <div
        class="row justify-content-center align-items-center"
        style="min-height: 100vh;"
    >

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-body p-4">

                    <h2 class="text-center mb-3">
                        Forgot Password
                    </h2>

                    <p class="text-muted text-center">

                        Enter your registered email address
                        to reset your password.

                    </p>


                    <?php if ($message !== ""): ?>

                        <div
                            class="alert alert-<?php echo $message_type; ?>"
                        >

                            <?php echo $message; ?>

                        </div>

                    <?php endif; ?>


                    <form
                        method="POST"
                        action=""
                    >

                        <div class="mb-3">

                            <label
                                for="email"
                                class="form-label"
                            >
                                Email Address
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                placeholder="Enter your email"
                                required
                            >

                        </div>


                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                        >
                            Generate Reset Link
                        </button>

                    </form>


                    <div class="text-center mt-3">

                        <a href="login.php">
                            Back to Login
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


</body>

</html>