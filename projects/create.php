<?php

require_once "../includes/auth-check.php";
require_once "../config/database.php";

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $project_name = trim($_POST["project_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $status = $_POST["status"] ?? "PLANNING";
    $start_date = $_POST["start_date"] ?? null;
    $due_date = $_POST["due_date"] ?? null;

    if ($project_name === "") {

        $message = "Project name is required.";
        $message_type = "danger";

    } elseif (strlen($project_name) < 3) {

        $message = "Project name must contain at least 3 characters.";
        $message_type = "danger";

    } else {

        $user_id = $_SESSION["user_id"];

        $stmt = $conn->prepare(
            "INSERT INTO projects
            (user_id, project_name, description, status, start_date, due_date)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "isssss",
            $user_id,
            $project_name,
            $description,
            $status,
            $start_date,
            $due_date
        );

        if ($stmt->execute()) {

            $message = "Project created successfully.";
            $message_type = "success";

        } else {

            $message = "Failed to create project.";
            $message_type = "danger";
        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Create Project - TaskFlow</title>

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
                        Create New Project
                    </h2>

                    <?php if ($message !== ""): ?>

                        <div class="alert alert-<?php echo $message_type; ?>">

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
                                placeholder="Enter project name"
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
                                placeholder="Describe your project"
                            ></textarea>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Status
                            </label>

                            <select
                                name="status"
                                class="form-select"
                            >

                                <option value="PLANNING">
                                    Planning
                                </option>

                                <option value="IN_PROGRESS">
                                    In Progress
                                </option>

                                <option value="COMPLETED">
                                    Completed
                                </option>

                                <option value="ON_HOLD">
                                    On Hold
                                </option>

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
                                >

                            </div>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Create Project
                        </button>

                        <a
                            href="index.php"
                            class="btn btn-secondary"
                        >
                            Back
                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>