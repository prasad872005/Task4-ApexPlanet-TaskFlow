<?php

require_once "../includes/admin-check.php";
require_once "../config/database.php";

/*
|--------------------------------------------------------------------------
| Basic Statistics
|--------------------------------------------------------------------------
*/

// Total Users
$result = $conn->query(
    "SELECT COUNT(*) AS total FROM users"
);
$total_users = $result->fetch_assoc()["total"];


// Active Users
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM users
     WHERE is_active = 1"
);
$active_users = $result->fetch_assoc()["total"];


// Total Projects
$result = $conn->query(
    "SELECT COUNT(*) AS total FROM projects"
);
$total_projects = $result->fetch_assoc()["total"];


// Total Tasks
$result = $conn->query(
    "SELECT COUNT(*) AS total FROM tasks"
);
$total_tasks = $result->fetch_assoc()["total"];


// Completed Tasks
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM tasks
     WHERE status = 'COMPLETED'"
);
$completed_tasks = $result->fetch_assoc()["total"];


// Pending Tasks
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM tasks
     WHERE status = 'PENDING'"
);
$pending_tasks = $result->fetch_assoc()["total"];


// In Progress Tasks
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM tasks
     WHERE status = 'IN_PROGRESS'"
);
$in_progress_tasks = $result->fetch_assoc()["total"];


/*
|--------------------------------------------------------------------------
| Users Registered Per Day
|--------------------------------------------------------------------------
*/

$user_dates = [];
$user_counts = [];

$result = $conn->query(
    "SELECT
        DATE(created_at) AS date,
        COUNT(*) AS total
     FROM users
     GROUP BY DATE(created_at)
     ORDER BY DATE(created_at)"
);

while ($row = $result->fetch_assoc()) {

    $user_dates[] = $row["date"];
    $user_counts[] = (int)$row["total"];
}


/*
|--------------------------------------------------------------------------
| Projects Created Per Day
|--------------------------------------------------------------------------
*/

$project_dates = [];
$project_counts = [];

$result = $conn->query(
    "SELECT
        DATE(created_at) AS date,
        COUNT(*) AS total
     FROM projects
     GROUP BY DATE(created_at)
     ORDER BY DATE(created_at)"
);

while ($row = $result->fetch_assoc()) {

    $project_dates[] = $row["date"];
    $project_counts[] = (int)$row["total"];
}


/*
|--------------------------------------------------------------------------
| Tasks Created Per Day
|--------------------------------------------------------------------------
*/

$task_dates = [];
$task_counts = [];

$result = $conn->query(
    "SELECT
        DATE(created_at) AS date,
        COUNT(*) AS total
     FROM tasks
     GROUP BY DATE(created_at)
     ORDER BY DATE(created_at)"
);

while ($row = $result->fetch_assoc()) {

    $task_dates[] = $row["date"];
    $task_counts[] = (int)$row["total"];
}


/*
|--------------------------------------------------------------------------
| Completed Tasks Per Day
|--------------------------------------------------------------------------
*/

$completed_dates = [];
$completed_counts = [];

$result = $conn->query(
    "SELECT
        DATE(created_at) AS date,
        COUNT(*) AS total
     FROM tasks
     WHERE status = 'COMPLETED'
     GROUP BY DATE(created_at)
     ORDER BY DATE(created_at)"
);

while ($row = $result->fetch_assoc()) {

    $completed_dates[] = $row["date"];
    $completed_counts[] = (int)$row["total"];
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

    <title>Analytics - TaskFlow</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Chart.js -->

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
                href="dashboard.php"
                class="btn btn-outline-light btn-sm"
            >
                Dashboard
            </a>

            <a
                href="users.php"
                class="btn btn-outline-light btn-sm"
            >
                Users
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


    <div class="mb-4">

        <h2>
            Analytics Dashboard
        </h2>

        <p class="text-muted">
            TaskFlow system performance and activity overview.
        </p>

    </div>


    <!-- STATISTICS -->

    <div class="row g-4 mb-5">


        <div class="col-md-3">

            <div class="card shadow">

                <div class="card-body">

                    <h6 class="text-muted">
                        Total Users
                    </h6>

                    <h2>
                        <?php echo $total_users; ?>
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card shadow">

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


        <div class="col-md-3">

            <div class="card shadow">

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


        <div class="col-md-3">

            <div class="card shadow">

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


    </div>


    <!-- TASK STATUS -->

    <div class="row g-4 mb-5">


        <div class="col-md-4">

            <div class="card shadow">

                <div class="card-body">

                    <h5>
                        Pending Tasks
                    </h5>

                    <h2>
                        <?php echo $pending_tasks; ?>
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="card shadow">

                <div class="card-body">

                    <h5>
                        In Progress
                    </h5>

                    <h2>
                        <?php echo $in_progress_tasks; ?>
                    </h2>

                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="card shadow">

                <div class="card-body">

                    <h5>
                        Completed Tasks
                    </h5>

                    <h2>
                        <?php echo $completed_tasks; ?>
                    </h2>

                </div>

            </div>

        </div>


    </div>


    <!-- USER CHART -->

    <div class="card shadow mb-5">

        <div class="card-body">

            <h4 class="mb-4">
                Users Registered Per Day
            </h4>

            <canvas id="usersChart"></canvas>

        </div>

    </div>


    <!-- PROJECT CHART -->

    <div class="card shadow mb-5">

        <div class="card-body">

            <h4 class="mb-4">
                Projects Created Per Day
            </h4>

            <canvas id="projectsChart"></canvas>

        </div>

    </div>


    <!-- TASK CHART -->

    <div class="card shadow mb-5">

        <div class="card-body">

            <h4 class="mb-4">
                Tasks Created Per Day
            </h4>

            <canvas id="tasksChart"></canvas>

        </div>

    </div>


    <!-- COMPLETED TASK CHART -->

    <div class="card shadow mb-5">

        <div class="card-body">

            <h4 class="mb-4">
                Completed Tasks Per Day
            </h4>

            <canvas id="completedChart"></canvas>

        </div>

    </div>


</div>


<script>

/*
|--------------------------------------------------------------------------
| Users Chart
|--------------------------------------------------------------------------
*/

const userDates =
    <?php echo json_encode($user_dates); ?>;

const userCounts =
    <?php echo json_encode($user_counts); ?>;


new Chart(
    document.getElementById("usersChart"),
    {

        type: "line",

        data: {

            labels: userDates,

            datasets: [

                {

                    label: "Users Registered",

                    data: userCounts,

                    tension: 0.3

                }

            ]

        },

        options: {

            responsive: true,

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {

                        precision: 0

                    }

                }

            }

        }

    }
);


/*
|--------------------------------------------------------------------------
| Projects Chart
|--------------------------------------------------------------------------
*/

const projectDates =
    <?php echo json_encode($project_dates); ?>;

const projectCounts =
    <?php echo json_encode($project_counts); ?>;


new Chart(
    document.getElementById("projectsChart"),
    {

        type: "bar",

        data: {

            labels: projectDates,

            datasets: [

                {

                    label: "Projects Created",

                    data: projectCounts

                }

            ]

        },

        options: {

            responsive: true,

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {

                        precision: 0

                    }

                }

            }

        }

    }
);


/*
|--------------------------------------------------------------------------
| Tasks Chart
|--------------------------------------------------------------------------
*/

const taskDates =
    <?php echo json_encode($task_dates); ?>;

const taskCounts =
    <?php echo json_encode($task_counts); ?>;


new Chart(
    document.getElementById("tasksChart"),
    {

        type: "line",

        data: {

            labels: taskDates,

            datasets: [

                {

                    label: "Tasks Created",

                    data: taskCounts,

                    tension: 0.3

                }

            ]

        },

        options: {

            responsive: true,

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {

                        precision: 0

                    }

                }

            }

        }

    }
);


/*
|--------------------------------------------------------------------------
| Completed Tasks Chart
|--------------------------------------------------------------------------
*/

const completedDates =
    <?php echo json_encode($completed_dates); ?>;

const completedCounts =
    <?php echo json_encode($completed_counts); ?>;


new Chart(
    document.getElementById("completedChart"),
    {

        type: "bar",

        data: {

            labels: completedDates,

            datasets: [

                {

                    label: "Completed Tasks",

                    data: completedCounts

                }

            ]

        },

        options: {

            responsive: true,

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {

                        precision: 0

                    }

                }

            }

        }

    }
);

</script>


</body>

</html>