<?php

session_start();
$signedup = false; 
include 'connect.php';

$errorMsg = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstname = isset($_POST["first_name"]) ? $_POST["first_name"] : "";
    $lastname = isset($_POST["last_name"]) ? $_POST["last_name"] : "";
    $phoneNo = isset($_POST["phoneNo"]) ? $_POST["phoneNo"] : "";
    $pin1 = isset($_POST["pin1"]) ? $_POST["pin1"] : "";
    $pin2 = isset($_POST["pin2"]) ? $_POST["pin2"] : "";

    // Check if phone number already exists
    $existSql = "SELECT * FROM `user` WHERE PhNo=?";
    $stmt = mysqli_prepare($conn, $existSql);
    mysqli_stmt_bind_param($stmt, "s", $phoneNo);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $numExistRows = mysqli_stmt_num_rows($stmt);

    if ($numExistRows > 0) {
        $errorMsg = "Phone number already exists!!!"; 
    } else {
        $userID = generateUserID($conn);


        // Hash pin1 and pin2 if needed
        // $hashedPin1 = password_hash($pin1, PASSWORD_DEFAULT);
        // $hashedPin2 = password_hash($pin2, PASSWORD_DEFAULT);

        $sql = "INSERT INTO `user` (`FirstName`, `LastName`, `PhNo`, `Pin1`, `Pin2`, `UserID`) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssssss", $firstname, $lastname, $phoneNo, $pin1, $pin2, $userID);
            $result = mysqli_stmt_execute($stmt);
            if ($result) {
                $_SESSION['USERID'] = $userID;
                $signedup = true; 
            } else {
                echo "Error: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }

    // Redirecting to paytm.php if insertion is successful
    if ($signedup) {
        header("Location: addBank.php");
        exit();
    }
}

function generateUserID($conn)
{
    $exists = true;
    while ($exists) {
        $userID = "UID" . mt_rand(1000000, 9999999);
        $sql = "SELECT userID FROM user WHERE userID = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $userID);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) == 0) {
            $exists = false;
        }
    }
    return $userID;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Paytm</title>
    <link rel="stylesheet" href="style.css" />
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
</head>

<body>
    <div class="wrapper">
        <form action="signup.php" method="post">
        
            <h1>Sign Up</h1>
            <div class="input-box">
                <input type="text" name="first_name" placeholder="First Name" required />
                <i class="bx bxs-user"></i>
            </div>

            <div class="input-box" name="last_name">
                <input type="text" name="last_name" placeholder="Last Name" required />
                <i class="bx bxs-user"></i>
            </div>

            <div class="input-box">
                <input type="tel" id="phone" maxlength="10" name="phoneNo" placeholder="Phone Number (10 digits)" pattern="[0-9]{10}" required /><br /><br />
                <i class='bx bxs-phone'></i>
            </div>

            <div class="input-box">
                <input type="password" maxlength="6" name="pin1" placeholder="Pin-1 (6 digits)" pattern="[0-9]{6}" required />
                <i class="bx bxs-lock-alt"></i>
            </div>

            <div class="input-box">
                <input type="password" maxlength="6" name="pin2" placeholder="Pin-2 (6 digits)" pattern="[0-9]{6}" required />
                <i class="bx bxs-lock-alt"></i>
            </div>

            <button type="submit" class="bttn">Sign Up</button>

            <?php if ($errorMsg !== "") : ?>
                <p class="error_msg"><?php echo $errorMsg; ?></p>
            <?php endif; ?>
        </form>
    </div>
</body>

</html>