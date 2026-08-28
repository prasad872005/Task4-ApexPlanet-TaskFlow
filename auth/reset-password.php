<?php

date_default_timezone_set("Asia/Kolkata");

session_start();

require_once "../config/database.php";

$message = "";
$message_type = "";

$token = $_GET["token"] ?? "";

if ($token === "") {

    $message = "Invalid or missing password reset token.";
    $message_type = "danger";

} else {

    /*
    |--------------------------------------------------------------------------
    | Check Token
    |--------------------------------------------------------------------------
    */

    $stmt = $conn->prepare(
        "SELECT id, user_id
         FROM password_resets
         WHERE token = ?
AND expires_at > ?
LIMIT 1"
    );

    $current_time = date("Y-m-d H:i:s");

$stmt->bind_param(
    "ss",
    $token,
    $current_time
);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 0) {

        $message = "This reset link is invalid or has expired.";
        $message_type = "danger";

    } else {

        $reset = $result->fetch_assoc();

        /*
        |--------------------------------------------------------------------------
        | Password Update
        |--------------------------------------------------------------------------
        */

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            $password = $_POST["password"] ?? "";
            $confirm_password = $_POST["confirm_password"] ?? "";

            if ($password === "" || $confirm_password === "") {

                $message =
                    "Please enter your new password.";

                $message_type = "danger";

            } elseif (strlen($password) < 6) {

                $message =
                    "Password must contain at least 6 characters.";

                $message_type = "danger";

            } elseif ($password !== $confirm_password) {

                $message =
                    "Passwords do not match.";

                $message_type = "danger";

            } else {

                /*
                |--------------------------------------------------------------------------
                | Hash New Password
                |--------------------------------------------------------------------------
                */

                $hashed_password =
                    password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );


                /*
                |--------------------------------------------------------------------------
                | Update User Password
                |--------------------------------------------------------------------------
                */

                $update = $conn->prepare(
                    "UPDATE users
                     SET password = ?
                     WHERE id = ?"
                );

                $update->bind_param(
                    "si",
                    $hashed_password,
                    $reset["user_id"]
                );

                if ($update->execute()) {

                    /*
                    |--------------------------------------------------------------------------
                    | Delete Used Token
                    |--------------------------------------------------------------------------
                    */

                    $delete = $conn->prepare(
                        "DELETE FROM password_resets
                         WHERE id = ?"
                    );

                    $delete->bind_param(
                        "i",
                        $reset["id"]
                    );

                    $delete->execute();

                    $delete->close();

                    $message =
                        "Password reset successfully! "
                        . "You can now login with your new password.";

                    $message_type = "success";

                } else {

                    $message =
                        "Unable to update password. Please try again.";

                    $message_type = "danger";
                }

                $update->close();
            }
        }
    }

    $stmt->close();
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

    <title>Reset Password - TaskFlow</title>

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
                        Reset Password
                    </h2>


                    <?php if ($message !== ""): ?>

                        <div
                            class="alert alert-<?php echo $message_type; ?>"
                        >

                            <?php echo $message; ?>

                        </div>

                    <?php endif; ?>


                    <?php if (
                        $token !== ""
                        &&
                        isset($result)
                        &&
                        $result->num_rows === 1
                        &&
                        $message_type !== "success"
                    ): ?>

                        <form
                            method="POST"
                            action="?token=<?php echo urlencode($token); ?>"
                        >

                            <div class="mb-3">

                                <label
                                    for="password"
                                    class="form-label"
                                >
                                    New Password
                                </label>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control"
                                    minlength="6"
                                    required
                                >

                            </div>


                            <div class="mb-3">

                                <label
                                    for="confirm_password"
                                    class="form-label"
                                >
                                    Confirm Password
                                </label>

                                <input
                                    type="password"
                                    id="confirm_password"
                                    name="confirm_password"
                                    class="form-control"
                                    minlength="6"
                                    required
                                >

                            </div>


                            <button
                                type="submit"
                                class="btn btn-success w-100"
                            >
                                Reset Password
                            </button>

                        </form>

                    <?php endif; ?>


                    <?php if ($message_type === "success"): ?>

                        <a
                            href="login.php"
                            class="btn btn-primary w-100"
                        >
                            Go to Login
                        </a>

                    <?php endif; ?>


                </div>

            </div>

        </div>

    </div>

</div>


</body>

</html>