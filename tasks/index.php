<?php

require_once "../includes/auth-check.php";
require_once "../config/database.php";

$user_id = $_SESSION["user_id"];

/*
|--------------------------------------------------------------------------
| Search
|--------------------------------------------------------------------------
*/

$search = trim($_GET["search"] ?? "");

/*
|--------------------------------------------------------------------------
| Status filter
|--------------------------------------------------------------------------
*/

$status_filter = $_GET["status"] ?? "";

/*
|--------------------------------------------------------------------------
| Pagination
|--------------------------------------------------------------------------
*/

$limit = 5;

$page = max(
    1,
    intval($_GET["page"] ?? 1)
);

$offset = ($page - 1) * $limit;

/*
|--------------------------------------------------------------------------
| Build WHERE condition
|--------------------------------------------------------------------------
*/

$where = "WHERE t.user_id = ?";

$params = [$user_id];
$types = "i";

if ($search !== "") {

    $where .= " AND (
        t.task_name LIKE ?
        OR t.description LIKE ?
        OR p.project_name LIKE ?
    )";

    $search_value = "%" . $search . "%";

    $params[] = $search_value;
    $params[] = $search_value;
    $params[] = $search_value;

    $types .= "sss";
}

if ($status_filter !== "") {

    $where .= " AND t.status = ?";

    $params[] = $status_filter;

    $types .= "s";
}

/*
|--------------------------------------------------------------------------
| Count total tasks
|--------------------------------------------------------------------------
*/

$count_sql = "
    SELECT COUNT(*) AS total
    FROM tasks t
    INNER JOIN projects p
        ON t.project_id = p.id
    $where
";

$count_stmt = $conn->prepare($count_sql);

$count_stmt->bind_param(
    $types,
    ...$params
);

$count_stmt->execute();

$count_result = $count_stmt->get_result();

$total_tasks = $count_result->fetch_assoc()["total"];

$count_stmt->close();

$total_pages = max(
    1,
    ceil($total_tasks / $limit)
);

/*
|--------------------------------------------------------------------------
| Fetch tasks
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT
        t.id,
        t.task_name,
        t.description,
        t.priority,
        t.status,
        t.due_date,
        t.created_at,
        p.project_name
    FROM tasks t
    INNER JOIN projects p
        ON t.project_id = p.id
    $where
    ORDER BY t.created_at DESC
    LIMIT ? OFFSET ?
";

$params[] = $limit;
$params[] = $offset;

$types .= "ii";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    $types,
    ...$params
);

$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>My Tasks - TaskFlow</title>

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

        <div>

            <a
                href="../projects/index.php"
                class="btn btn-light btn-sm"
            >
                Projects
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

        <h2>My Tasks</h2>

        <a
            href="create.php"
            class="btn btn-primary"
        >
            + New Task
        </a>

    </div>

    <!-- Search and Filter -->

    <div class="card shadow mb-4">

        <div class="card-body">

            <form method="GET">

                <div class="row">

                    <div class="col-md-6">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search tasks or projects..."
                            value="<?php echo htmlspecialchars($search); ?>"
                        >

                    </div>

                    <div class="col-md-4">

                        <select
                            name="status"
                            class="form-select"
                        >

                            <option value="">
                                All Statuses
                            </option>

                            <option
                                value="PENDING"
                                <?php echo $status_filter === "PENDING" ? "selected" : ""; ?>
                            >
                                Pending
                            </option>

                            <option
                                value="IN_PROGRESS"
                                <?php echo $status_filter === "IN_PROGRESS" ? "selected" : ""; ?>
                            >
                                In Progress
                            </option>

                            <option
                                value="COMPLETED"
                                <?php echo $status_filter === "COMPLETED" ? "selected" : ""; ?>
                            >
                                Completed
                            </option>

                        </select>

                    </div>

                    <div class="col-md-2">

                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                        >
                            Search
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <!-- Tasks -->

    <?php if ($result->num_rows > 0): ?>

        <div class="table-responsive">

            <table class="table table-bordered table-hover bg-white shadow">

                <thead class="table-dark">

                    <tr>

                        <th>Task</th>

                        <th>Project</th>

                        <th>Priority</th>

                        <th>Status</th>

                        <th>Due Date</th>

                        <th>Actions</th>

                    </tr>

                </thead>

                <tbody>

                <?php while ($task = $result->fetch_assoc()): ?>

                    <tr>

                        <td>

                            <strong>

                                <?php
                                echo htmlspecialchars(
                                    $task["task_name"]
                                );
                                ?>

                            </strong>

                            <br>

                            <small class="text-muted">

                                <?php
                                echo htmlspecialchars(
                                    $task["description"]
                                );
                                ?>

                            </small>

                        </td>

                        <td>

                            <?php
                            echo htmlspecialchars(
                                $task["project_name"]
                            );
                            ?>

                        </td>

                        <td>

                            <?php
                            echo htmlspecialchars(
                                $task["priority"]
                            );
                            ?>

                        </td>

                        <td>

                            <?php
                            echo htmlspecialchars(
                                $task["status"]
                            );
                            ?>

                        </td>

                        <td>

                            <?php
                            echo $task["due_date"]
                                ? htmlspecialchars($task["due_date"])
                                : "Not set";
                            ?>

                        </td>

                        <td>

                            <a
                                href="edit.php?id=<?php echo $task["id"]; ?>"
                                class="btn btn-warning btn-sm"
                            >
                                Edit
                            </a>

                            <a
                                href="delete.php?id=<?php echo $task["id"]; ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this task?');"
                            >
                                Delete
                            </a>

                        </td>

                    </tr>

                <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <div class="alert alert-info">

            No tasks found.

        </div>

    <?php endif; ?>

    <!-- Pagination -->

    <?php if ($total_pages > 1): ?>

        <nav>

            <ul class="pagination">

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>

                    <li
                        class="page-item <?php echo $page === $i ? "active" : ""; ?>"
                    >

                        <a
                            class="page-link"
                            href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status_filter); ?>"
                        >

                            <?php echo $i; ?>

                        </a>

                    </li>

                <?php endfor; ?>

            </ul>

        </nav>

    <?php endif; ?>

</div>

</body>

</html>

<?php
$stmt->close();
?>