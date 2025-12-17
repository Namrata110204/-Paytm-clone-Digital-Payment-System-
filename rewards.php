<?php

session_start();
include 'connect.php';
$userid = $_SESSION['USERID'];

$procCall = "CALL p5('$userid', @p)";
$conn->query($procCall);

$query = "select @p as points";
$results = $conn->query($query);
$row = $results->fetch_assoc();
$points = $row["points"];

?>

<!DOCTYPE html>
<html>
<head>
<title>Paytm: Rewards</title>
<link rel="stylesheet" href="styles_paytm.css">
<style>
<title>Rewards Page</title>
h1{color:blue;}
h3{color:red;}

.bodybox {
    position: relative; /* Ensure positioning context */
    height: 650px;
    width: 100%;
    z-index: -1;
}

.bodybox img {
    height: 100%;
    width: 100%;
    object-fit: cover;
}

.box {
    position: absolute; /* Position relative to .bodybox */
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    display: flex;
    background-color: aqua;
    height: 50%;
    width: 50%;
    align-items: center;
    justify-content: center;
    background-color: #00000080;
}


            .box a {
                padding: 15px;
                background-color: white;
                border-radius: 3px;
                text-decoration: none;
                font-size: 40px;
                font-weight: bolder;
                color: blue;
            }

            .modal {
                position: fixed;
                inset: 0;
                background: rgba(
                    254,
                    126,
                    126,
                    0.7
                );
                display: none;
                align-items: center;
                justify-content: center;
            }

            .content {
                position: relative;
                background: white;
                padding: 1em 2em;
                border-radius: 4px;
            }

            .modal:target {
                display: flex;
            }
</style>
</head>
<body>

<div class="navbar"> 
        <div class="left">
            <img src="https://pwebassets.paytm.com/commonwebassets/paytmweb/header/images/logo.svg">
        </div>
        <div class="middle">
            <div class = "dropdown">
                <button class = "dropbtn">Paytm for Consumers</button>
                <div class = "dropdown-content">
                    <a href="pay.php"> Send money</a>
                    <a href="bank_transfer.php"> Bank Transfer</a>
                    <a href="addBank.php"> Add Bank </a>
                    <a href="transactionHistory.php"> Transaction History </a>
                    <a href="rewards.php"> Rewards </a>
                </div>
            </div>
            <div class = "dropdown">
                <button class = "dropbtn"> Company</button>
                <div class = "dropdown-content">
                    <a href="about.php"> About </a>
                    <a href="contact.php"> Contact Us </a>
                </div>
            </div>
            <div class="dropdown">
                <button class=" dropbtn"> FAQs </button> 
                <div class = "dropdown-content">
                    <div class = "dropdown-content">
                        <a href="faq.php"> Frequently Asked Questions </a>
                    </div>
                </div>
            </div>
            
        </div>
        <div class="right">
            <div class = "account">
            <a href="login.php" style="font-size:20px;"> Sign out </a> <span style="color: #00baf2;">..</span>
                <img src = "https://pwebassets.paytm.com/commonwebassets/paytmweb/header/images/loginImg.svg">
            </div>
        </div>
    </div>

<div class="bodybox">
    <img src="https://media.istockphoto.com/id/1223896865/photo/golden-cups-of-winner.jpg?s=612x612&w=0&k=20&c=3aNVsnjPsvykOWPq6WmxR4trukLTHUFElkSI0o6wyXQ=">

</div>
<div class="box">
<a href="#popup-box"
    >Click to view your points!</a
>
</div>
<div id="popup-box" class="modal">
<div class="content">
    <h1 style="color: green; font-size: 40px; text-align: center;">
        You have received <?php 
        if(empty($points)){
            $points = 0;
        }
        echo $points; ?> points
    </h1>
    <p style="font-size: 25px; text-align: center;">Refer to instructions for redeeming your points!</p>
    <a
        href="#"
        style="
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #0bb93675;
            font-size: 30px;
            text-decoration: none;
            z-index: 1;
        "
        >&times;</a
    >
</div>
</div>
</body>
</html>