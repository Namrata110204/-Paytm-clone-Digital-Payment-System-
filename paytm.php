<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paytm: Secure & Fast UPI Payments</title>
    <link rel="stylesheet" href="styles_paytm.css">
    <style>

        .pay_image1{
            height: 100%;
            width: 40%;
            margin-right: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .pay_image1 img {
            max-height: 100%; 
            max-width: 100%; 
            object-fit: contain; 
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

    <div class = "pay_ui">
    <div class="pay_image1">
            <img src = "img1.png">
        </div>
        <div class="pay_image1">
            <img src = "https://assetscdn1.paytm.com/images/catalog/view_item/850762/1706796536129.png">
        </div>
    </div>
</body>
</html>