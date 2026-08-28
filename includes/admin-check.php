<?php

require_once "auth-check.php";

if (!isset($_SESSION["role_id"]) || (int)$_SESSION["role_id"] !== 2) {

    header("Location: ../user/dashboard.php");
    exit;
}