<?php

require_once "../includes/auth-check.php";
require_once "../config/database.php";

$user_id = $_SESSION["user_id"];

$task_id = intval($_GET["id"] ?? 0);

if ($task_id <= 0) {

    die("Invalid task ID.");
}

$stmt = $conn->prepare(
    "DELETE FROM tasks
     WHERE id = ? AND user_id = ?"
);

$stmt->bind_param(
    "ii",
    $task_id,
    $user_id
);

$stmt->execute();

$stmt->close();

header("Location: index.php");
exit;