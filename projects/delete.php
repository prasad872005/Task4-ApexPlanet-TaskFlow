<?php

require_once "../includes/auth-check.php";
require_once "../config/database.php";

$user_id = $_SESSION["user_id"];

$project_id = intval($_GET["id"] ?? 0);

if ($project_id <= 0) {

    die("Invalid project ID.");
}

$stmt = $conn->prepare(
    "DELETE FROM projects
     WHERE id = ? AND user_id = ?"
);

$stmt->bind_param(
    "ii",
    $project_id,
    $user_id
);

$stmt->execute();

$stmt->close();

header("Location: index.php");
exit;