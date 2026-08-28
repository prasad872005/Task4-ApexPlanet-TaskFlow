<?php

require_once "../includes/admin-check.php";
require_once "../config/database.php";

$message = "";

/*
|--------------------------------------------------------------------------
| Activate / Deactivate User
|--------------------------------------------------------------------------
*/

if (isset($_GET["toggle"])) {

    $user_id = intval($_GET["toggle"]);

    if ($user_id !== (int)$_SESSION["user_id"]) {

        $stmt = $conn->prepare(
            "UPDATE users
             SET is_active =
                 CASE
                    WHEN is_active = 1 THEN 0
                    ELSE 1
                 END
             WHERE id = ?"
        );

        $stmt->bind_param(
            "i",
            $user_id
        );

        $stmt->execute();

        $stmt->close();
    }

    header("Location: users.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| Delete User
|--------------------------------------------------------------------------
*/

if (isset($_GET["delete"])) {

    $user_id = intval($_GET["delete"]);

    if ($user_id !== (int)$_SESSION["user_id"]) {

        $stmt = $conn->prepare(
            "DELETE FROM users
             WHERE id = ?"
        );

        $stmt->bind_param(
            "i",
            $user_id
        );

        $stmt->execute();

        $stmt->close();
    }

    header("Location: users.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| Search
|--------------------------------------------------------------------------
*/

$search = trim(
    $_GET["search"] ?? ""
);

if ($search !== "") {

    $search_value = "%" . $search . "%";

    $stmt = $conn->prepare(
        "SELECT id, name, email, role_id, is_active, created_at
         FROM users
         WHERE name LIKE ?
         OR email LIKE ?
         ORDER BY created_at DESC"
    );

    $stmt->bind_param(
        "ss",
        $search_value,
        $search_value
    );

    $stmt->execute();

    $users = $stmt->get_result();

} else {

    $users = $conn->query(
        "SELECT id, name, email, role_id, is_active, created_at
         FROM users
         ORDER BY created_at DESC"
    );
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

    <title>Manage Users - TaskFlow</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body class="bg-light">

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

        <h2>
            Manage Users
        </h2>

    </div>


    <!-- SEARCH -->

    <div class="card shadow mb-4">

        <div class="card-body">

            <form method="GET">

                <div class="input-group">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by name or email..."
                        value="<?php echo htmlspecialchars($search); ?>"
                    >

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Search
                    </button>

                    <a
                        href="users.php"
                        class="btn btn-secondary"
                    >
                        Reset
                    </a>

                </div>

            </form>

        </div>

    </div>


    <!-- USERS TABLE -->

    <div class="card shadow">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">

                        <tr>

                            <th>ID</th>

                            <th>Name</th>

                            <th>Email</th>

                            <th>Role</th>

                            <th>Status</th>

                            <th>Registered</th>

                            <th>Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php if ($users->num_rows > 0): ?>

                        <?php while ($user = $users->fetch_assoc()): ?>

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

                                    <?php
                                    echo $user["role_id"] == 2
                                        ? "Admin"
                                        : "User";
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

                                <td>

                                    <?php
                                    if (
                                        $user["id"]
                                        !=
                                        $_SESSION["user_id"]
                                    ):
                                    ?>

                                        <a
                                            href="?toggle=<?php echo $user["id"]; ?>"
                                            class="btn btn-warning btn-sm"
                                        >

                                            <?php
                                            echo $user["is_active"]
                                                ? "Deactivate"
                                                : "Activate";
                                            ?>

                                        </a>

                                        <a
                                            href="?delete=<?php echo $user["id"]; ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this user?');"
                                        >
                                            Delete
                                        </a>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            Current Admin
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td
                                colspan="7"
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