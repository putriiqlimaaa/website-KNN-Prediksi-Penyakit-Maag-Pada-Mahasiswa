<?php
session_start();
include_once('connection.php');

if (isset($_POST['login'])) {
    $emailInput = trim($_POST['email'] ?? '');
    $passwordInput = $_POST['password'] ?? '';

    if ($emailInput === '' && $passwordInput === '') {
        echo "<script>alert('Please Fill email and Password');</script>";
        exit;
    } elseif ($passwordInput === '') {
        echo "<script>alert('Please Fill Password');</script>";
        exit;
    } elseif ($emailInput === '') {
        echo "<script>alert('Please Fill Email');</script>";
        exit;
    }

    $passwordHash = md5($passwordInput);

    $stmt = mysqli_prepare($conn, "SELECT `name`, `email`, `password` FROM `tbl_akun` WHERE `email` = ? AND `password` = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "ss", $emailInput, $passwordHash);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['name'] = $row['name'];
        $_SESSION['email'] = $row['email'];

        header('Location: admin/index.php');
        exit;
    } else {
        echo "<script>alert('Invalid email or Password');</script>";
        exit;
    }
}
