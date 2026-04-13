<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $default_username = "Souraj";
    $default_password = "admin@1234";

    if ($username === $default_username && $password === $default_password) {

        $_SESSION['admin'] = $username;

        header("Location: dashboard.php");
        exit();

    } else {
        echo "Invalid Username or Password";
    }
}

?>