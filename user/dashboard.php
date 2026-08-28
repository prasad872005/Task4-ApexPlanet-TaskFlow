<?php

session_start();

require_once "../config/database.php";
require_once "../includes/auth-check.php";

$user_id = $_SESSION["user_id"] ?? 0;

/*
|--------------------------------------------------------------------------
| Get User Name
|--------------------------------------------------------------------------
*/

$user_name = "User";

$stmt = $conn->prepare(
    "SELECT name FROM users WHERE id = ? LIMIT 1"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 1) {

    $user = $result->fetch_assoc();

    $user_name = $user["name"];
}

$stmt->close();


/*
|--------------------------------------------------------------------------
| Total Projects
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM projects
     WHERE user_id = ?"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$total_projects =
    $result->fetch_assoc()["total"];

$stmt->close();


/*
|--------------------------------------------------------------------------
| Completed Tasks
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM tasks
     WHERE user_id = ?
     AND status = 'COMPLETED'"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$completed_tasks =
    $result->fetch_assoc()["total"];

$stmt->close();


/*
|--------------------------------------------------------------------------
| Pending Tasks
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM tasks
     WHERE user_id = ?
     AND status = 'PENDING'"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$pending_tasks =
    $result->fetch_assoc()["total"];

$stmt->close();

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>TaskFlow Dashboard</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body class="bg-light">


<!-- NAVBAR -->

<nav class="navbar navbar-dark bg-dark">

    <div class="container">

        <a
            href="dashboard.php"
            class="navbar-brand"
        >
            TaskFlow
        </a>

        <div class="text-white">

            Welcome,
            <strong>
                <?php echo htmlspecialchars($user_name); ?>
            </strong>

            <span class="mx-2">|</span>

            <a
                href="../auth/logout.php"
                class="btn btn-danger btn-sm"
            >
                Logout
            </a>

        </div>

    </div>

</nav>


<!-- MAIN -->

<div class="container mt-5">


    <div class="mb-4">

        <h2>
            Welcome to your Dashboard
        </h2>

        <p class="text-muted">
            Manage your projects and tasks from one place.
        </p>

    </div>


    <!-- QUICK ACTIONS -->

    <div class="row g-3 mb-4">

        <div class="col-md-3">

            <a
                href="../projects/create.php"
                class="btn btn-primary w-100 py-3"
            >
                + Create Project
            </a>

        </div>


        <div class="col-md-3">

            <a
                href="../projects/index.php"
                class="btn btn-outline-primary w-100 py-3"
            >
                📁 My Projects
            </a>

        </div>


        <div class="col-md-3">

            <a
                href="../tasks/create.php"
                class="btn btn-success w-100 py-3"
            >
                + Create Task
            </a>

        </div>


        <div class="col-md-3">

            <a
                href="../tasks/index.php"
                class="btn btn-outline-success w-100 py-3"
            >
                ✓ My Tasks
            </a>

        </div>

    </div>


    <!-- STATISTICS -->

    <div class="row g-4">


        <!-- PROJECTS -->

        <div class="col-md-4">

            <div class="card shadow-sm">

                <div class="card-body">

                    <h5 class="card-title">
                        Projects
                    </h5>

                    <h2>
                        <?php echo $total_projects; ?>
                    </h2>

                    <a
                        href="../projects/index.php"
                        class="btn btn-primary btn-sm"
                    >
                        View Projects
                    </a>

                </div>

            </div>

        </div>


        <!-- COMPLETED TASKS -->

        <div class="col-md-4">

            <div class="card shadow-sm">

                <div class="card-body">

                    <h5 class="card-title">
                        Completed Tasks
                    </h5>

                    <h2>
                        <?php echo $completed_tasks; ?>
                    </h2>

                    <a
                        href="../tasks/index.php"
                        class="btn btn-success btn-sm"
                    >
                        View Tasks
                    </a>

                </div>

            </div>

        </div>


        <!-- PENDING TASKS -->

        <div class="col-md-4">

            <div class="card shadow-sm">

                <div class="card-body">

                    <h5 class="card-title">
                        Pending Tasks
                    </h5>

                    <h2>
                        <?php echo $pending_tasks; ?>
                    </h2>

                    <a
                        href="../tasks/index.php"
                        class="btn btn-warning btn-sm"
                    >
                        View Tasks
                    </a>

                </div>

            </div>

        </div>


    </div>


    <!-- MANAGEMENT SECTION -->

    <div class="row mt-5 g-4">


        <div class="col-md-6">

            <div class="card shadow-sm">

                <div class="card-body">

                    <h4>
                        Project Management
                    </h4>

                    <p class="text-muted">
                        Create and manage your projects.
                    </p>

                    <a
                        href="../projects/create.php"
                        class="btn btn-primary"
                    >
                        Create Project
                    </a>

                    <a
                        href="../projects/index.php"
                        class="btn btn-outline-primary"
                    >
                        View Projects
                    </a>

                </div>

            </div>

        </div>


        <div class="col-md-6">

            <div class="card shadow-sm">

                <div class="card-body">

                    <h4>
                        Task Management
                    </h4>

                    <p class="text-muted">
                        Create, update and track your tasks.
                    </p>

                    <a
                        href="../tasks/create.php"
                        class="btn btn-success"
                    >
                        Create Task
                    </a>

                    <a
                        href="../tasks/index.php"
                        class="btn btn-outline-success"
                    >
                        View Tasks
                    </a>

                </div>

            </div>

        </div>


    </div>


</div>


</body>

</html>