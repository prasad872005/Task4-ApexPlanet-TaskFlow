<?php

require_once "../includes/auth-check.php";
require_once "../config/database.php";

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT id, project_name, description, status, start_date, due_date, created_at
     FROM projects
     WHERE user_id = ?
     ORDER BY created_at DESC"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>My Projects - TaskFlow</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">

    <div class="container">

        <a class="navbar-brand" href="../user/dashboard.php">
            TaskFlow
        </a>

        <div>

            <a
                href="../user/dashboard.php"
                class="btn btn-light btn-sm"
            >
                Dashboard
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

        <h2>My Projects</h2>

        <a
            href="create.php"
            class="btn btn-primary"
        >
            + New Project
        </a>

    </div>

    <?php if ($result->num_rows > 0): ?>

        <div class="row">

            <?php while ($project = $result->fetch_assoc()): ?>

                <div class="col-md-6 col-lg-4 mb-4">

                    <div class="card shadow h-100">

                        <div class="card-body">

                            <h5 class="card-title">

                                <?php
                                echo htmlspecialchars(
                                    $project["project_name"]
                                );
                                ?>

                            </h5>

                            <p class="card-text">

                                <?php
                                echo htmlspecialchars(
                                    $project["description"]
                                );
                                ?>

                            </p>

                            <span class="badge bg-primary">

                                <?php
                                echo htmlspecialchars(
                                    $project["status"]
                                );
                                ?>

                            </span>

                            <hr>

                            <small class="text-muted">

                                Due:
                                <?php
                                echo $project["due_date"]
                                    ? htmlspecialchars($project["due_date"])
                                    : "Not set";
                                ?>

                            </small>

                            <div class="mt-3">

                                <a
                                    href="edit.php?id=<?php echo $project["id"]; ?>"
                                    class="btn btn-warning btn-sm"
                                >
                                    Edit
                                </a>

                                <a
                                    href="delete.php?id=<?php echo $project["id"]; ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this project?');"
                                >
                                    Delete
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endwhile; ?>

        </div>

    <?php else: ?>

        <div class="alert alert-info">

            You haven't created any projects yet.

        </div>

    <?php endif; ?>

</div>

</body>

</html>

<?php
$stmt->close();
?>