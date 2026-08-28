<?php

require_once "../includes/auth-check.php";
require_once "../config/database.php";

$user_id = $_SESSION["user_id"];

$message = "";
$message_type = "";

/*
|--------------------------------------------------------------------------
| Get user's projects
|--------------------------------------------------------------------------
*/

$project_stmt = $conn->prepare(
    "SELECT id, project_name
     FROM projects
     WHERE user_id = ?
     ORDER BY project_name ASC"
);

$project_stmt->bind_param("i", $user_id);
$project_stmt->execute();

$projects = $project_stmt->get_result();

/*
|--------------------------------------------------------------------------
| Create task
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $project_id = intval($_POST["project_id"] ?? 0);
    $task_name = trim($_POST["task_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $priority = $_POST["priority"] ?? "MEDIUM";
    $status = $_POST["status"] ?? "PENDING";
    $due_date = $_POST["due_date"] ?? null;

    if ($project_id <= 0) {

        $message = "Please select a project.";
        $message_type = "danger";

    } elseif ($task_name === "") {

        $message = "Task name is required.";
        $message_type = "danger";

    } elseif (strlen($task_name) < 3) {

        $message = "Task name must contain at least 3 characters.";
        $message_type = "danger";

    } else {

        /*
        | Verify that project belongs to logged-in user
        */

        $check = $conn->prepare(
            "SELECT id
             FROM projects
             WHERE id = ? AND user_id = ?
             LIMIT 1"
        );

        $check->bind_param(
            "ii",
            $project_id,
            $user_id
        );

        $check->execute();

        $check_result = $check->get_result();

        if ($check_result->num_rows !== 1) {

            $message = "Invalid project selected.";
            $message_type = "danger";

        } else {

            $stmt = $conn->prepare(
                "INSERT INTO tasks
                (project_id, user_id, task_name, description, priority, status, due_date)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "iisssss",
                $project_id,
                $user_id,
                $task_name,
                $description,
                $priority,
                $status,
                $due_date
            );

            if ($stmt->execute()) {

                $message = "Task created successfully.";
                $message_type = "success";

            } else {

                $message = "Failed to create task.";
                $message_type = "danger";
            }

            $stmt->close();
        }

        $check->close();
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

    <title>Create Task - TaskFlow</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">

    <div class="container">

        <a
            class="navbar-brand"
            href="../user/dashboard.php"
        >
            TaskFlow
        </a>

        <a
            href="index.php"
            class="btn btn-light btn-sm"
        >
            My Tasks
        </a>

    </div>

</nav>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card shadow">

                <div class="card-body p-4">

                    <h2 class="mb-4">
                        Create New Task
                    </h2>

                    <?php if ($message !== ""): ?>

                        <div
                            class="alert alert-<?php echo $message_type; ?>"
                        >

                            <?php
                            echo htmlspecialchars($message);
                            ?>

                        </div>

                    <?php endif; ?>

                    <?php if ($projects->num_rows === 0): ?>

                        <div class="alert alert-warning">

                            You don't have any projects yet.

                            <br><br>

                            <a
                                href="../projects/create.php"
                                class="btn btn-primary"
                            >
                                Create Project First
                            </a>

                        </div>

                    <?php else: ?>

                        <form method="POST">

                            <div class="mb-3">

                                <label class="form-label">
                                    Project
                                </label>

                                <select
                                    name="project_id"
                                    class="form-select"
                                    required
                                >

                                    <option value="">
                                        Select Project
                                    </option>

                                    <?php while ($project = $projects->fetch_assoc()): ?>

                                        <option
                                            value="<?php echo $project["id"]; ?>"
                                        >

                                            <?php
                                            echo htmlspecialchars(
                                                $project["project_name"]
                                            );
                                            ?>

                                        </option>

                                    <?php endwhile; ?>

                                </select>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Task Name
                                </label>

                                <input
                                    type="text"
                                    name="task_name"
                                    class="form-control"
                                    placeholder="Enter task name"
                                    required
                                >

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Description
                                </label>

                                <textarea
                                    name="description"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Describe the task"
                                ></textarea>

                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Priority
                                    </label>

                                    <select
                                        name="priority"
                                        class="form-select"
                                    >

                                        <option value="LOW">
                                            Low
                                        </option>

                                        <option
                                            value="MEDIUM"
                                            selected
                                        >
                                            Medium
                                        </option>

                                        <option value="HIGH">
                                            High
                                        </option>

                                    </select>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Status
                                    </label>

                                    <select
                                        name="status"
                                        class="form-select"
                                    >

                                        <option value="PENDING">
                                            Pending
                                        </option>

                                        <option value="IN_PROGRESS">
                                            In Progress
                                        </option>

                                        <option value="COMPLETED">
                                            Completed
                                        </option>

                                    </select>

                                </div>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Due Date
                                </label>

                                <input
                                    type="date"
                                    name="due_date"
                                    class="form-control"
                                >

                            </div>

                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                Create Task
                            </button>

                            <a
                                href="index.php"
                                class="btn btn-secondary"
                            >
                                Cancel
                            </a>

                        </form>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>