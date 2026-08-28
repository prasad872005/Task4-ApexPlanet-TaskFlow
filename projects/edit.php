<?php

require_once "../includes/auth-check.php";
require_once "../config/database.php";

$user_id = $_SESSION["user_id"];

$project_id = intval($_GET["id"] ?? 0);

if ($project_id <= 0) {

    die("Invalid project ID.");
}

$stmt = $conn->prepare(
    "SELECT *
     FROM projects
     WHERE id = ? AND user_id = ?
     LIMIT 1"
);

$stmt->bind_param("ii", $project_id, $user_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {

    die("Project not found or access denied.");
}

$project = $result->fetch_assoc();

$stmt->close();

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $project_name = trim($_POST["project_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $status = $_POST["status"] ?? "PLANNING";
    $start_date = $_POST["start_date"] ?? null;
    $due_date = $_POST["due_date"] ?? null;

    if ($project_name === "") {

        $message = "Project name is required.";

    } else {

        $update = $conn->prepare(
            "UPDATE projects
             SET project_name = ?,
                 description = ?,
                 status = ?,
                 start_date = ?,
                 due_date = ?
             WHERE id = ? AND user_id = ?"
        );

        $update->bind_param(
            "sssssii",
            $project_name,
            $description,
            $status,
            $start_date,
            $due_date,
            $project_id,
            $user_id
        );

        if ($update->execute()) {

            header("Location: index.php");
            exit;

        } else {

            $message = "Failed to update project.";
        }

        $update->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Project - TaskFlow</title>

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
                        Edit Project
                    </h2>

                    <?php if ($message !== ""): ?>

                        <div class="alert alert-danger">

                            <?php echo htmlspecialchars($message); ?>

                        </div>

                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Project Name
                            </label>

                            <input
                                type="text"
                                name="project_name"
                                class="form-control"
                                value="<?php echo htmlspecialchars($project["project_name"]); ?>"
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
                            ><?php echo htmlspecialchars($project["description"]); ?></textarea>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Status
                            </label>

                            <select
                                name="status"
                                class="form-select"
                            >

                                <?php
                                $statuses = [
                                    "PLANNING" => "Planning",
                                    "IN_PROGRESS" => "In Progress",
                                    "COMPLETED" => "Completed",
                                    "ON_HOLD" => "On Hold"
                                ];

                                foreach ($statuses as $value => $label):
                                ?>

                                    <option
                                        value="<?php echo $value; ?>"
                                        <?php echo $project["status"] === $value ? "selected" : ""; ?>
                                    >
                                        <?php echo $label; ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Start Date
                                </label>

                                <input
                                    type="date"
                                    name="start_date"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($project["start_date"] ?? ""); ?>"
                                >

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Due Date
                                </label>

                                <input
                                    type="date"
                                    name="due_date"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($project["due_date"] ?? ""); ?>"
                                >

                            </div>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Update Project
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