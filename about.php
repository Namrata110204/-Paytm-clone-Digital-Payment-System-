<?php?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paytm: About us</title>
    <link rel="stylesheet" href="styles_paytm.css">
    <style>
        h1 {color: blue;text-decoration: underline;}
        h2 {color:blue;}
        p  {font-size:20px;}
        ul {font-size: 20px;}
        #college{
            color: blue;
            font-style: italics;
        }
        .box {
            width: 600px; 
            height: 450px; 
            background-color: #fff; 
            border: 1px; 
            padding: 20px; 
        }

        .container {
            position: absolute;
            top: 110px;
            right: 0; 
            padding: 50px;
            border: 1 px solid black;
        }

        .container img {
            max-width: 100%; 
            height: auto; 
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
                    <a href="bank_transfer.html"> Bank Transfer</a>
                    <a href="addBank.php"> Add Bank </a>
                    <a href="transactionHistory.php"> Transaction History </a>
                    <a href="rewards.php"> Rewards </a>
                </div>
            </div>
            <div class = "dropdown">
                <button class = "dropbtn"> Company</button>
                <div class = "dropdown-content">
                    <a href="about.php" target="_blank"> About </a>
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

    <div class = "box">
    <h1>About Us</h1>
    <p size:>Paytm started the Digital Revolution in India.</p>
    <p>And we, students of <span id="college">MKSSS's Cummins College of Engineering</span> have tried to make a paytm clone model for our mini project for Database Management Systems Laboratory.
    This mini project has led to a deeper understanding in not only how to manage databases, but also in frontend development and how financial service companies work!
    </p>
    <p>With innovations to Financial services & products in pipeline, this is an attempt to understand the basics of it and keep up with the fast paced world.</p>

    <h2>What you can do</h2>
    <ul>
    <li>Send money to friends & family</li>
    <li>Book movies</li>
    <li>Book travel tickets</li>
    <li>Pay your bills</li>
    </ul>
    </div>
    <div class = "container">
    <img src = "https://images.hindustantimes.com/img/2023/01/30/550x309/Paytm_se_UPI_image_1675076972682_1675076980656_1675076980656.png" alt="Image">
    </div>
</body>
</html>