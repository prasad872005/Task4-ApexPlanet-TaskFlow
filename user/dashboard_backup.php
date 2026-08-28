<?php

require_once "../includes/auth-check.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>TaskFlow - User Dashboard</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">

    <div class="container">

        <a class="navbar-brand" href="dashboard.php">
            TaskFlow
        </a>

        <div class="text-white">

            Welcome,
            <?php echo htmlspecialchars($_SESSION["user_name"]); ?>

            &nbsp; | &nbsp;

            <a
                href="../auth/logout.php"
                class="text-white"
            >
                Logout
            </a>

        </div>

    </div>

</nav>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body">

            <h2>
                Welcome to your Dashboard
            </h2>

            <p class="text-muted">
                You are successfully logged in.
            </p>

            <hr>

            <div class="row">

                <div class="col-md-4">

                    <div class="card bg-primary text-white">

                        <div class="card-body">

                            <h5>Projects</h5>

                            <h2>0</h2>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card bg-success text-white">

                        <div class="card-body">

                            <h5>Completed Tasks</h5>

                            <h2>0</h2>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card bg-warning">

                        <div class="card-body">

                            <h5>Pending Tasks</h5>

                            <h2>0</h2>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>