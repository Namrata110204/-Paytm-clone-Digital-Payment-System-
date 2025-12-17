<?php

session_start();

include 'connect.php';
$userid = $_SESSION['USERID'];

if (isset($_POST["submit"])) {

  $bankName = $_POST["bankName"];
  $ifscCode = $_POST["ifscCode"];
  $accountNumber = $_POST["accountNumber"];
  $accountType = $_POST["accountType"];
  $balance = $_POST["balance"];

  // $hashedIfscCode = password_hash($ifscCode, PASSWORD_DEFAULT);
  // $first10Digits = substr($accountNumber, 0, 10);
  // $hashedFirst10Digits = password_hash($first10Digits, PASSWORD_DEFAULT);
  // $hashedAccountNumber = $hashedFirst10Digits . substr($accountNumber, -4);

  $sql = "INSERT INTO bankacc (bankname, IFSCcode, AccNo, AccType, balance) VALUES (?, ?, ?, ?, ?)";
  $stmt = mysqli_prepare($conn, $sql);
  mysqli_stmt_bind_param($stmt, "ssisd", $bankName, $ifscCode, $accountNumber, $accountType, $balance);


  if (mysqli_stmt_execute($stmt)) {

    // Call the stored procedure
    $procSql = "CALL p8('$userid', $accountNumber)";
    $conn->query($procSql);
    //$procStmt = mysqli_prepare($conn, $procSql);
    //mysqli_stmt_bind_param($procStmt, "si", $userid, $accountNumber);
    //mysqli_stmt_execute($procStmt);
    //mysqli_stmt_close($procStmt);
    
    //echo ". Bank details inserted successfully.";
    //echo ". Bank details inserted successfully.";
    header("Location: paytm.php");
    exit();
  } else {
    echo "Error: " . mysqli_error($conn);
  }

  mysqli_stmt_close($stmt);
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add Bank - Paytm</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
  <style>
    .container {
      max-width: 400px;
      margin: 50px auto;
      text-align: center;
    }

    .input-container {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
    }

    input[type="text"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 20px;
      /* Increased spacing between input boxes */
      border: 1px solid #ccc;
      border-radius: 5px;
      border-color: blue;
    }

    select {
      width: 100%;
      padding: 10px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 5px;
      border-color: blue;
    }

    .dropdown {
      margin-top: -20px;
    }

    .dropdown i {
      cursor: pointer;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      background-color: #e1eef2;
      min-width: 150px;
      box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.2);
      z-index: 1;
      border-radius: 5px;
    }

    .dropdown-content p {
      color: black;
      padding: 12px 16px;
      text-decoration: none;
      display: block;
    }

    .dropdown-content p:hover {
      background-color: #6fc0db;
      cursor: pointer;
    }

    .show {
      display: block;
    }

    #upper {
      color: blue;
      size: 15px;
    }

    .blue-icon {
      color: blue;
    }

    #ifscCode {
      margin-top: 10px;
      /* Adjusted margin-top value */
    }

    #addBankBtn {
      width: fit-content;
      height: 50px;
      font-size: 25px;
      padding: 10px 20px;
      background-color: #55e2e9;
      color: white;
      border: 2px solid #55e2e9;
      /* Add a solid border matching the background color */
      border-radius: 5px;
      cursor: pointer;
      margin-top: 20px;
      margin-left: auto;
      margin-right: auto;
      display: flex;
      justify-content: center;
      align-items: center;
    }


    #addBankBtn:hover {
      background-color: #6fc0db;
    }
  </style>
</head>

<body>
  <div class="container">
    <h1 id="upper">Add Bank</h1>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
      <div class="input-container">
        <input type="text" id="bankName" name="bankName" placeholder="Enter Bank Name" /><br />
        <div class="dropdown">
          <i class="fas fa-plus blue-icon" onclick="toggleDropdown()"></i>
          <div id="bankDropdown" class="dropdown-content">
            <p onclick="updateTextBox('Axis Bank')">Axis Bank</p>
            <p onclick="updateTextBox('Bank of Baroda')">Bank of Baroda</p>
            <p onclick="updateTextBox('Bank of India')">Bank of India</p>
            <p onclick="updateTextBox('Bank of Maharashtra')">Bank of Maharashtra</p>
            <p onclick="updateTextBox('Canara Bank')">Canara Bank</p>
            <p onclick="updateTextBox('Cosmos Bank')">Cosmos Bank</p>
            <p onclick="updateTextBox('Federal Bank')">Federal Bank</p>
            <p onclick="updateTextBox('HDFC Bank')">HDFC Bank</p>
            <p onclick="updateTextBox('ICICI Bank')">ICICI Bank</p>
            <p onclick="updateTextBox('IndusInd Bank')">IndusInd Bank</p>
            <p onclick="updateTextBox('Kotak Bank')">Kotak Bank</p>
            <p onclick="updateTextBox('State Bank of India')">State Bank of India</p>
            <p onclick="updateTextBox('Yes Bank')">Yes Bank</p>
          </div>
        </div>
        <input type="text" maxlength="11" id="ifscCode" name="ifscCode" placeholder="IFSC Code (11 Characters)" pattern="[A-Za-z]{4}[0][0-9]{6}" required /><br />
        <input type="text" maxlength="14" id="accountNumber" name="accountNumber" placeholder="Account Number (14 digits)" pattern="[0-9]{14}" required /><br />
        <select id="accountType" name="accountType" required>
          <option value="" disabled selected>Select Account Type</option>
          <option value="Saving">Saving</option>
          <option value="Current">Current</option>
        </select><br />
        <input type="text" id="balance" name="balance" placeholder="Balance" required /><br />

        <button type="submit" id="addBankBtn" name="submit">Add Bank</button>
      </div>
    </form>
  </div>

  <script>
    function toggleDropdown() {
      var dropdown = document.getElementById("bankDropdown");
      dropdown.classList.toggle("show");
    }

    function updateTextBox(value) {
      var textBox = document.getElementById("bankName");
      textBox.value = value;
    }

    window.onclick = function(event) {
      if (!event.target.matches(".fas.fa-plus")) {
        var dropdowns = document.getElementsByClassName("dropdown-content");
        for (var i = 0; i < dropdowns.length; i++) {
          var openDropdown = dropdowns[i];
          if (openDropdown.classList.contains("show")) {
            openDropdown.classList.remove("show");
          }
        }
      }
    };
  </script>
</body>

</html>