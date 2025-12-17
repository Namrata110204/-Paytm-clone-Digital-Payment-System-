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

//to display all the users in search box
$query_users = "select FirstName, LastName from user where UserID != '$userid'";
$result_users = $conn->query($query_users);
$app_users = [];

while($row = mysqli_fetch_assoc($result_users)){
    $app_users[] = $row["FirstName"] . " " . $row["LastName"];
}

//post form submission
if($_SERVER['REQUEST_METHOD']=='POST'){

    $emptyErrorMessage = '';

    if (empty($_POST['payee']) || empty($_POST['amount']) || empty($_POST['skills']) || empty($_POST['pin'])) {
        $emptyErrorMessage = 'Please fill in all the required fields.';
    }
    else{

        $pinErrorMessage = '';
        $payeeErrorMessage = '';
        $bankErrorMessage = '';
        $balanceError = '';

        $payee = $_POST["payee"];
        $amount = $_POST["amount"];
        $bank = $_POST["skills"];

        $pin_error = 1;    //there is an error by default
        $payee_error = 1;  //there is an error by default
        $bank_error = 0;   //there is an error

        //pin validation 
        if (isset($_POST['pin']) && is_array($_POST['pin'])) {
            $pinParts = $_POST['pin'];
            $isValid = true;
        
            foreach ($pinParts as $part) {
                if (!preg_match('/^\d$/', $part)) { 
                    $isValid = false;
                    break; 
                }
            }
        
            if ($isValid) {
                $pin = implode('', $pinParts); 
                
                if (ctype_digit($pin) && strlen($pin) === 6) {
                    $pinInt = (int)$pin;
                    
                    $query_pin = "select Pin2 from user where UserID = '$userid'";
                    $pin_result = $conn->query($query_pin);
                    while($row = $pin_result->fetch_assoc()) {
                        $table_pin = $row["Pin2"];
                    }

                    if ($table_pin == $pinInt){
                        $pin_error = 0; //valid pin hence no error
                    }
                    if($table_pin != $pinInt){
                        $pinErrorMessage = 'Incorrect Pin!';
                    }
                }
            } else {
                $pinErrorMessage = "PIN must consist of digits only.";
            }
        } else {
            $pinErrorMessage = "PIN not set properly.";
        }

        //payee validation
        if (isset($_POST['payee'])) {

            //extracting first name and last name from name field
            $payee_name = explode(" ", $payee); //Gauri Kalmath
            $firstname = $payee_name[0];
            $lastname = $payee_name[1];

            $payeeQuery = "select UserID from user where FirstName = '$firstname' and LastName = '$lastname'";
            $payeeResult = $conn->query($payeeQuery);

            if($payeeResult->num_rows>0){
                while($row = $payeeResult->fetch_assoc()){
                    $payeeUserID = $row["UserID"];
                    $payee_error = 0; //no error
                }
            }
            else{
                $payeeErrorMessage = 'User does not exist';
            }
        }

        //retrieving receiver accNo if there's no error in payee
        if($payee_error != 1){
            $receiverAccQuery = "select AccNo, upi_id from userupi where UserID = '$payeeUserID'";
            $receiverAccResults = $conn->query($receiverAccQuery);

            while($row = $receiverAccResults->fetch_assoc()){
                $receiverAcc = $row["AccNo"];
                $ReceiverUPI = $row["upi_id"];
                break;
            }
            //$receiverAcc = (int)$receiverAcc;
        }

        //retrieving sender upi id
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

        if($payee_error != 1 && $pin_error != 1 && $bank_error != 1){
            //echo "Inside final call";

            $procCall = "CALL p10($bank, $amount, @s)";
            $conn->query($procCall);
            $successQuery = "Select @s as success";
            $successResult = $conn->query($successQuery);
            $row = $successResult ->fetch_assoc();
            $success = $row["success"];

            if($success == 0){
                $balanceError = 'Insufficient Balance';
            }
            else{
                
                $procedureCall = "CALL p2('$userid', $receiverAcc, '$SenderUPI', $amount, @tid, @t)";
                $conn->query($procedureCall);

                echo $receiverAcc . " " . $amount;

                $callProc = "CALL p9($receiverAcc, $amount)";
                $results = $conn->query($callProc);

                if ($conn->errno == 0) {
                    $query3 = "SELECT @tid AS TransactionID, @t AS Timestamp";
                    $result3 = $conn->query($query3);
                    if ($row = $result3->fetch_assoc()) {

                        $_SESSION['ReceiverName'] = $payee;
                        $_SESSION['ReceiverUPI'] = $ReceiverUPI;
                        $_SESSION['SenderName'] = $SenderName;
                        $_SESSION['SenderBank'] = $SenderBank;
                        $_SESSION['SenderUPI'] = $SenderUPI;
                        $_SESSION['Amount'] = $amount;
                        $_SESSION['TransactionID'] = $row['TransactionID'];
                        $_SESSION['Timestamp'] = $row['Timestamp'];

                        header('Location: paySlip.php');
                        exit;
                    }
                } else {
                    echo "Error: " . $conn->error;
                }
            }
        
        }
        else {
            echo "Error: " . $conn->error;
        }
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paytm: Send money to anyone securely</title>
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
        <div class="pay_info">
            <div class = "pay_info_ruppee">
                <div class = "ruppee_img"><img src="https://assetscdn1.paytm.com/images/catalog/view/308023/1615956941865.png"></div>
                <p id = "ruppee_font">Send money<br>to Anyone</p>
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

    <!--Actual payment page-->
    <div class = "payment_container">
    <form action="pay.php" method="post">
        <div class="search-container">
            <h1 id="payto_heading">Pay To : <span id="white_space">..</span></h1> 
            <input type="text" id="search-bar" placeholder="Search for a user" name="payee">
            <ul class="search-results" id="search-results"></ul>
        </div>
        <script>

            const users = <?php echo json_encode($app_users); ?>;

            const searchBar = document.getElementById('search-bar');
            const searchResults = document.getElementById('search-results');

            searchBar.addEventListener('input', () => {
                const searchQuery = searchBar.value.toLowerCase();
                const filteredUsers = users.filter(user => user.toLowerCase().includes(searchQuery));
                displayResults(filteredUsers);
            });

            function displayResults(results) {
                searchResults.innerHTML = '';
                results.forEach(result => {
                    const li = document.createElement('li');
                    li.textContent = result;
                    li.addEventListener('click', () => {
                        searchBar.value = result;
                        searchResults.style.display = 'none';
                    });
                    searchResults.appendChild(li);
                });
                searchResults.style.display = results.length ? 'block' : 'none';
            }

            document.addEventListener('click', (e) => {
                if (!searchResults.contains(e.target) && e.target !== searchBar) {
                    searchResults.style.display = 'none';
                }
            });

        </script>
    
        <div class="input-container">
            <h1 id="payto_heading">Enter Amount : <span id="white_space">..</span></h1> 
            <input type="number" id="amount" placeholder="Enter amount" name="amount">
            <span id="error-message" style="color: red; display: none;">Amount cannot exceed 1,00,000</span>
        </div>
        <script src="trial_script.js"></script>
    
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

        <div class="pin-container">
            <h1 id="payto_heading">Enter pin : <span id="white_space">..</span></h1> 
            <input type="password" maxlength="1" name="pin[]" class="pin-input">
            <input type="password" maxlength="1" name="pin[]" class="pin-input">
            <input type="password" maxlength="1" name="pin[]" class="pin-input">
            <input type="password" maxlength="1" name="pin[]" class="pin-input">
            <input type="password" maxlength="1" name="pin[]" class="pin-input">
            <input type="password" maxlength="1" name="pin[]" class="pin-input">
        </div>
        
        <?php if (!empty($emptyErrorMessage)): ?>
                <div style="color: red; font-size: 25px; margin-left: auto; margin-right: auto; margin-bottom: 30px; text-align: center;"><?= htmlspecialchars($emptyErrorMessage) ?></div>
        <?php endif; ?>
        <?php if (!empty($pinErrorMessage)): ?>
                <div style="color: red; font-size: 25px; margin-left: auto; margin-right: auto; margin-bottom: 30px; text-align: center;"><?= htmlspecialchars($pinErrorMessage) ?></div>
        <?php endif; ?>
        <?php if (!empty($payeeErrorMessage)): ?>
                <div style="color: red; font-size: 25px; margin-left: auto; margin-right: auto; margin-bottom: 30px; text-align: center;"><?= htmlspecialchars($payeeErrorMessage) ?></div>
        <?php endif; ?>
        <?php if (!empty($balanceError)): ?>
                <div style="color: red; font-size: 25px; margin-left: auto; margin-right: auto; margin-bottom: 30px; text-align: center;"><?= htmlspecialchars($balanceError) ?></div>
        <?php endif; ?>

        <div class="pay_button"> <button type="submit" id="pay"> <h1 id="Pay" style="color: blue; align: center;">Pay</h1> </button></div>

    </form>
    </div>

</body>
</html>