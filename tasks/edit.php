<?php

require_once "../includes/auth-check.php";
require_once "../config/database.php";

$user_id = $_SESSION["user_id"];

$task_id = intval($_GET["id"] ?? 0);

if ($task_id <= 0) {

    die("Invalid task ID.");
}

/*
|--------------------------------------------------------------------------
| Get task
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare(
    "SELECT *
     FROM tasks
     WHERE id = ? AND user_id = ?
     LIMIT 1"
);

$stmt->bind_param(
    "ii",
    $task_id,
    $user_id
);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {

    die("Task not found or access denied.");
}

$task = $result->fetch_assoc();

$stmt->close();

/*
|--------------------------------------------------------------------------
| Get user's projects
|--------------------------------------------------------------------------
*/

$project_stmt = $conn->prepare(
    "SELECT id, project_name
     FROM projects
     WHERE user_id = ?
     ORDER BY project_name"
);

$project_stmt->bind_param(
    "i",
    $user_id
);

$project_stmt->execute();

$projects = $project_stmt->get_result();

$message = "";

/*
|--------------------------------------------------------------------------
| Update task
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $project_id = intval($_POST["project_id"] ?? 0);
    $task_name = trim($_POST["task_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $priority = $_POST["priority"] ?? "MEDIUM";
    $status = $_POST["status"] ?? "PENDING";
    $due_date = $_POST["due_date"] ?? null;

    if ($project_id <= 0 || $task_name === "") {

        $message = "Please fill all required fields.";

    } else {

        /*
        | Verify project belongs to user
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

        } else {

            $update = $conn->prepare(
                "UPDATE tasks
                 SET project_id = ?,
                     task_name = ?,
                     description = ?,
                     priority = ?,
                     status = ?,
                     due_date = ?
                 WHERE id = ? AND user_id = ?"
            );

            $update->bind_param(
                "isssssii",
                $project_id,
                $task_name,
                $description,
                $priority,
                $status,
                $due_date,
                $task_id,
                $user_id
            );

            if ($update->execute()) {

                header("Location: index.php");
                exit;

            } else {

                $message = "Failed to update task.";
            }

            $update->close();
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

    <title>Edit Task - TaskFlow</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card shadow">

                <div class="card-body p-4">

                    <h2 class="mb-4">
                        Edit Task
                    </h2>

                    <?php if ($message !== ""): ?>

                        <div class="alert alert-danger">

                            <?php echo htmlspecialchars($message); ?>

                        </div>

                    <?php endif; ?>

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

                                <?php while ($project = $projects->fetch_assoc()): ?>

                                    <option
                                        value="<?php echo $project["id"]; ?>"
                                        <?php echo $project["id"] == $task["project_id"] ? "selected" : ""; ?>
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
                                value="<?php echo htmlspecialchars($task["task_name"]); ?>"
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
                            ><?php echo htmlspecialchars($task["description"]); ?></textarea>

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

                                    <?php
                                    $priorities = [
                                        "LOW" => "Low",
                                        "MEDIUM" => "Medium",
                                        "HIGH" => "High"
                                    ];

                                    foreach ($priorities as $value => $label):
                                    ?>

                                        <option
                                            value="<?php echo $value; ?>"
                                            <?php echo $task["priority"] === $value ? "selected" : ""; ?>
                                        >

                                            <?php echo $label; ?>

                                        </option>

                                    <?php endforeach; ?>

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

                                    <?php
                                    $statuses = [
                                        "PENDING" => "Pending",
                                        "IN_PROGRESS" => "In Progress",
                                        "COMPLETED" => "Completed"
                                    ];

                                    foreach ($statuses as $value => $label):
                                    ?>

                                        <option
                                            value="<?php echo $value; ?>"
                                            <?php echo $task["status"] === $value ? "selected" : ""; ?>
                                        >

                                            <?php echo $label; ?>

                                        </option>

                                    <?php endforeach; ?>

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
                                value="<?php echo htmlspecialchars($task["due_date"] ?? ""); ?>"
                            >

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Update Task
                        </button>

                        <a
                            href="index.php"
                            class="btn btn-secondary"
                        >
                            Cancel
                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>