<?php

if (session_status() === PHP_SESSION_ACTIVE) {
    $_SESSION = array();
    session_destroy();
    //echo "Session destroyed";
}

session_start();

include 'connect.php';

$login = false;
$showError = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $phoneNo = $_POST['phoneNo'];
    $pin1 = $_POST['pin1'];

    $sql = "SELECT UserID FROM user WHERE PhNo='$phoneNo' AND Pin1='$pin1'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $login = true;

        $row = $result->fetch_assoc();
        $_SESSION['USERID'] = $row["UserID"];
        header("Location: paytm.php");
        exit();
    } else {
        $showError = true;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Paytm</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" >
    <style>
        .error-msg {
            color: red !important;
            font-size: 20px;
        }

    </style>
</head>

<body>
    <div class="wrapper">
        <form action="login.php" method="post">
            <h1>Login</h1>
            <div class="input-box">
                <!--username-->
                <input type="tel" maxlength="10" id="phone" name="phoneNo" placeholder="Phone Number (10 digits)" pattern="[0-9]{10}" required /><br /><br />
                <i class='bx bxs-phone'></i>
            </div>
            <div class="input-box">
                <input type="password" maxlength="6" name="pin1" placeholder="Pin-1 (6 digits)" pattern="[0-9]{6}" required />
                <i class="bx bxs-lock-alt"></i>
            </div>
            <div class="remember-forgot">
                <label> <input type="checkbox" />Remember Me </label>
                <a href="#">Forgot Password</a>
            </div>
            <button type="submit" class="bttn">Login</button>
            <div class="register-link">
                <p>New User? <a href="signup.php">Sign Up</a></p>
                <?php
                if ($login) {
                    echo '<p class="success-msg">Logged in</p>';
                } elseif ($showError) {
                    echo '<p class="error-msg">Invalid Credentials !!!</p>';
                }
                ?>
            </div>
        </form>
    </div>
</body>

</html>