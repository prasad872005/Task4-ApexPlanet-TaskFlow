<?php

require_once "../includes/admin-check.php";
require_once "../config/database.php";

/*
|--------------------------------------------------------------------------
| Dashboard Statistics
|--------------------------------------------------------------------------
*/

// Total users
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM users"
);

$total_users = $result->fetch_assoc()["total"];

// Active users
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM users
     WHERE is_active = 1"
);

$active_users = $result->fetch_assoc()["total"];

// Total projects
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM projects"
);

$total_projects = $result->fetch_assoc()["total"];


// Total tasks
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM tasks"
);

$total_tasks = $result->fetch_assoc()["total"];


// Completed tasks
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM tasks
     WHERE status = 'COMPLETED'"
);

$completed_tasks = $result->fetch_assoc()["total"];


// Pending tasks
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM tasks
     WHERE status = 'PENDING'"
);

$pending_tasks = $result->fetch_assoc()["total"];


/*
|--------------------------------------------------------------------------
| Recent Users
|--------------------------------------------------------------------------
*/

$recent_users = $conn->query(
    "SELECT id, name, email, is_active, created_at
     FROM users
     ORDER BY created_at DESC
     LIMIT 5"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Admin Dashboard - TaskFlow</title>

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
            class="navbar-brand"
            href="dashboard.php"
        >
            TaskFlow Admin
        </a>

        <div>

            <a
                href="users.php"
                class="btn btn-outline-light btn-sm"
            >
                Users
            </a>

            <a
    href="analytics.php"
    class="btn btn-outline-light btn-sm" 
>
    Analytics
</a> 
            
            <a
                href="../auth/logout.php"
                class="btn btn-danger btn-sm"
            >
                Logout
            </a>

        </div>

    </div>

</nav>


<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2>
                Admin Dashboard
            </h2>

            <p class="text-muted mb-0">

                Welcome,
                <?php
                echo htmlspecialchars(
                    $_SESSION["user_name"]
                );
                ?>

            </p>

        </div>

    </div>


    <!-- STATISTICS -->

    <div class="row g-4 mb-4">

        <!-- USERS -->

        <div class="col-md-4">

            <div class="card shadow h-100">

                <div class="card-body">

                    <h6 class="text-muted">
                        Total Users
                    </h6>

                    <h2>
                        <?php echo $total_users; ?>
                    </h2>

                    <a
                        href="users.php"
                        class="btn btn-primary btn-sm"
                    >
                        Manage Users
                    </a>

                </div>

            </div>

        </div>


        <!-- ACTIVE USERS -->

        <div class="col-md-4">

            <div class="card shadow h-100">

                <div class="card-body">

                    <h6 class="text-muted">
                        Active Users
                    </h6>

                    <h2>
                        <?php echo $active_users; ?>
                    </h2>

                </div>

            </div>

        </div>


        <!-- PROJECTS -->

        <div class="col-md-4">

            <div class="card shadow h-100">

                <div class="card-body">

                    <h6 class="text-muted">
                        Total Projects
                    </h6>

                    <h2>
                        <?php echo $total_projects; ?>
                    </h2>

                </div>

            </div>

        </div>


        <!-- TASKS -->

        <div class="col-md-4">

            <div class="card shadow h-100">

                <div class="card-body">

                    <h6 class="text-muted">
                        Total Tasks
                    </h6>

                    <h2>
                        <?php echo $total_tasks; ?>
                    </h2>

                </div>

            </div>

        </div>


        <!-- COMPLETED -->

        <div class="col-md-4">

            <div class="card shadow h-100">

                <div class="card-body">

                    <h6 class="text-muted">
                        Completed Tasks
                    </h6>

                    <h2>
                        <?php echo $completed_tasks; ?>
                    </h2>

                </div>

            </div>

        </div>


        <!-- PENDING -->

        <div class="col-md-4">

            <div class="card shadow h-100">

                <div class="card-body">

                    <h6 class="text-muted">
                        Pending Tasks
                    </h6>

                    <h2>
                        <?php echo $pending_tasks; ?>
                    </h2>

                </div>

            </div>

        </div>

    </div>


    <!-- RECENT USERS -->

    <div class="card shadow">

        <div class="card-body">

            <div class="d-flex justify-content-between">

                <h4>
                    Recent Users
                </h4>

                <a
                    href="users.php"
                    class="btn btn-primary btn-sm"
                >
                    View All
                </a>

            </div>

            <div class="table-responsive mt-3">

                <table class="table table-bordered">

                    <thead class="table-dark">

                        <tr>

                            <th>ID</th>

                            <th>Name</th>

                            <th>Email</th>

                            <th>Status</th>

                            <th>Registered</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php if ($recent_users->num_rows > 0): ?>

                        <?php while ($user = $recent_users->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <?php echo $user["id"]; ?>
                                </td>

                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $user["name"]
                                    );
                                    ?>

                                </td>

                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $user["email"]
                                    );
                                    ?>

                                </td>

                                <td>

                                    <?php if ($user["is_active"]): ?>

                                        <span class="badge bg-success">
                                            Active
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-danger">
                                            Inactive
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $user["created_at"]
                                    );
                                    ?>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td
                                colspan="5"
                                class="text-center"
                            >
                                No users found.
                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>

</html>