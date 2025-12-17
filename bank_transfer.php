<?php 

 session_start();
 include 'connect.php';
 
 //before form submission
 $userid = $_SESSION['USERID'];

 //to select bank accounts of user
 $select_str = "";
 $sql = "SELECT AccNo FROM userupi where UserID = '$userid'";
 $result = $conn->query($sql);
while ($row = mysqli_fetch_row($result)) 
{
$select_str .= "<OPTION VALUE=\"$row[0]\" >$row[0]\n"; 
} 
$options = explode("\n", $select_str);

$accountNumberError = '';
$IFSCerror = '';
$emptyError = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if(empty($_POST['amount']) || empty($_POST['skills']) || empty($_POST['receiver-account-number']) || empty($_POST['receiver-ifsc-code']) || empty($_POST['bank-name']) || empty($_POST['branch'])){
        $emptyError = 'All fields are required';
    }
    else{
        $accountNumber = $_POST['receiver-account-number'] ?? '';

        if (empty($accountNumber)) {
            $accountNumberError = 'Account number is required';
        }
        if (!ctype_digit($accountNumber)) {
            $accountNumberError = 'Account number must contain only digits';
        }
        if (strlen($accountNumber) > 14) {
            $accountNumberError = 'Account number must not exceed 14 digits';
        }

        $accountNumber = (int)$accountNumber;

        $IFSC = $_POST['receiver-ifsc-code'] ?? '';
        if (empty($IFSC)) {
            $IFSCerror = 'IFSC code is required';
        } 
        if (!ctype_alnum($IFSC)) {
            $IFSCError = 'IFSC code must be alphanumeric';
        } 
        if (strlen($IFSC) > 11) {
            $IFSCerror = 'IFSC code must not exceed 11 characters';
        }

        $bank = $_POST["skills"];
        $amount = $_POST['amount'];

        $upiQuery = "select upi_id from userupi where UserID = '$userid' and AccNo = '$bank'";
        $upiResults = $conn->query($upiQuery);
        $row = $upiResults->fetch_assoc();
        $SenderUPI = $row["upi_id"];

        $bankQuery = "select bankname from bankacc where AccNo = $bank";
        $bankResults = $conn->query($bankQuery);
        $row = $bankResults->fetch_assoc();
        $SenderBank = $row["bankname"];

        $nameQuery = "select FirstName, LastName from user where UserID = '$userid'";
        $nameResults = $conn->query($nameQuery);
        $row = $nameResults->fetch_assoc();
        $SenderName = $row["FirstName"] . " " . $row["LastName"];

        
        if(empty($IFSCerror) && empty($accountNumberError)){

            $procedureCall = "CALL p2('$userid', $accountNumber, '$SenderUPI', $amount, @tid, @t)";
            $conn->query($procedureCall);

            if ($conn->errno == 0) {
                $query3 = "SELECT @tid AS TransactionID, @t AS Timestamp";
                $result3 = $conn->query($query3);
                if ($row = $result3->fetch_assoc()) {

                    $_SESSION['ReceiverAcc'] = $accountNumber;
                    $_SESSION['SenderName'] = $SenderName;
                    $_SESSION['SenderBank'] = $SenderBank;
                    $_SESSION['SenderUPI'] = $SenderUPI;
                    $_SESSION['Amount'] = $amount;
                    $_SESSION['TransactionID'] = $row['TransactionID'];
                    $_SESSION['Timestamp'] = $row['Timestamp'];
                    header('Location: bankPaySlip.php');
                    exit;
                }
            } else {
                echo "Error: " . $conn->error;
            }
        }
    }

    
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paytm: Bank to Bank Transfer</title>
    <link rel="stylesheet" href="styles_paytm.css">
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

    <!--<p>This is payments page</p>-->
    <!--The below section is for images and text-->
    <div class = "pay_ui">
        <div class="pay_info">
            <div class = "pay_info_ruppee">
                <div class = "ruppee_img"><img src="https://assetscdn1.paytm.com/images/catalog/view/308023/1615956941865.png"></div>
                <p id = "ruppee_font">Bank to Bank<br>Transfer</p>
            </div>
            <div class = "pay_info_text">
                <h1 id = "info_font">The Most Reliable<br>
                UPI Payment App in<br>the Country</h1>
                <h2 id="extra_font">With the Paytm App, Transfer Funds or Pay anyone without<br>
                    a worry in the world. It is convenient with built-in safety<br>
                    features & easy access to your account balance & payment<br>history.</h2>
            </div>
        </div>
        <div class="pay_image">
            <img src = "https://assetscdn1.paytm.com/images/catalog/view_item/763078/1617607417699.png">
        </div>
    </div>

    <div class="bank_container">
    <form action="bank_transfer.php" method="post">
    <div class="dropdown_bank">
        
        <h1 id="payto_heading">Payment Method : <span id="white_space">..</span></h1> 
        <input type="text" class="dropbtn_bank" id="selected-account" readonly="readonly" onclick=toggleDropdown() value="Select Bank Account">
        <div class="dropdown-content_bank" id="bank-accounts">
        <SELECT NAME="skills" SIZE=10 ID ="skills"> 
            <?php 
            $options = explode("\n", $select_str);
            foreach ($options as $option) {
                if (!empty($option)) {
                        echo "<option>$option</option>";
                    }
            } ?>
        </SELECT>
        </div>

        </div>
        <script src="trial_bank.js"></script>
        <script>
            const dropdown = document.getElementById("skills");
            const selectedAccount = document.getElementById("selected-account");

            dropdown.addEventListener("change", function() {
                const selectedOption = dropdown.options[dropdown.selectedIndex].text;
                selectedAccount.value = selectedOption;
            });
        </script>

        <div class="receiver_acc">
            <h1 id="payto_heading">Account Number : <span id="white_space">..</span></h1>
            <input type="text" id="receiver-account-number" placeholder="Enter account number" name="receiver-account-number">
        </div>

        <div class="receiver_IFSC">
            <h1 id="payto_heading">IFSC Code : <span id="white_space">..</span></h1> 
            <input type="text" id="receiver-ifsc-code" placeholder="Enter IFSC code" name="receiver-ifsc-code">
        </div>

        <div class="receiver_bank">
            <h1 id="payto_heading">Bank Name : <span id="white_space">..</span></h1> 
            <input type="text" id="bank-name" name="bank-name" placeholder="Enter bank name">
        </div>

        <div class="receiver_branch">
            <h1 id="payto_heading">Branch : <span id="white_space">..</span></h1>
            <input type="text" id="branch" name="branch" placeholder="Enter branch">
        </div>

        <div class="input-container">
            <h1 id="payto_heading">Enter Amount : <span id="white_space">..</span></h1> 
            <input type="number" id="amount" placeholder="Enter amount" name="amount">
            <span id="error-message" style="color: red; display: none;">Amount cannot exceed 1,00,000</span>
        </div>
        <script src="trial_script.js"></script>

        <?php if (!empty($accountNumberError)): ?>
            <div style="color: red; font-size: 25px; margin-left: auto; margin-right: auto; margin-bottom: 30px; text-align: center;">
                <?php echo $accountNumberError; ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($IFSCerror)): ?>
            <div style="color: red; font-size: 25px; margin-left: auto; margin-right: auto; margin-bottom: 30px; text-align: center;">
                <?php echo $IFSCerror; ?>
            </div>
        <?php endif; ?>

        <div class="pay_button"> <button type="submit" id="pay"> <h1 id="Pay">Pay</h1> </button></div>
    </form>
    </div>
</body>
</html>