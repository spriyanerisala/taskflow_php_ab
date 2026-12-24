<?php

require_once "includes/auth.php";

if (($_SESSION["role"] ?? "") === "admin") {

    header("Location: admin/dashboard.php");
    exit();

}

if (($_SESSION["role"] ?? "") === "user") {

    header("Location: user/dashboard.php");
    exit();

}

header("Location: login.php");
exit();

?>