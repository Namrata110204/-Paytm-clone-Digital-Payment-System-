<?php
session_start();

// Retrieve the variables from URL parameters
if (isset($_SESSION['ReceiverName'], $_SESSION['ReceiverUPI'], $_SESSION['SenderName'], $_SESSION['SenderBank'], $_SESSION['SenderUPI'], $_SESSION['Amount'], $_SESSION['TransactionID'], $_SESSION['Timestamp'])) {
    
  $ReceiverName = $_SESSION['ReceiverName'];
  $ReceiverUPI = $_SESSION['ReceiverUPI'];
  $SenderName = $_SESSION['SenderName'];
  $SenderBank = $_SESSION['SenderBank'];
  $SenderUPI = $_SESSION['SenderUPI'];
  $Amount = $_SESSION['Amount'];
  $TransactionID = $_SESSION['TransactionID'];
  $Timestamp = $_SESSION['Timestamp'];
  
} else {
  echo "Required parameters are missing.";
}

unset($_SESSION['ReceiverName']);
unset($_SESSION['ReceiverUPI']);
unset($_SESSION['SenderName']);
unset($_SESSION['SenderBank']);
unset($_SESSION['SenderUPI']);
unset($_SESSION['Amount']);
unset($_SESSION['TransactionID']);
unset($_SESSION['Timestamp']);
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pay Slip - Paytm</title>
    <style>
      body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f2f2f2;
      }
      .container {
        max-width: 600px;
        margin: 50px auto;
        background-color: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      }
      h1 {
        text-align: center;
        color: #007bff;
      }
      .details {
        margin-top: 20px;
      }
      .details p {
        margin: 5px 0;
      }
      .details p strong {
        font-weight: bold;
      }

      #amt {
        background-color: #007bff;
        color: white;
        text-align: center;
        padding: 10px;
        border-radius: 5px;
        font-size: 20px;

        margin: 0 auto; 
        display: inline-block; 
      }

      .amt_class{
        text-align: center;
        justify-items: center;
      }

      .home{
        display: flex;
        margin-top: 30px;
        justify-content: center;
        align-items: center;
      }

      #home_button{
        background-color: #007bff;
        color: white;
        text-align: center;
        padding: 10px;
        border-radius: 5px;
        font-size: 20px;
      }
      
    </style>
  </head>
  <body>
    <div class="container">
      <h1>Pay Slip</h1>
      <div class="details">
        <div class="amt_class">
          <p>
            <span id="amt"><strong>Amount :</strong> <?php echo $Amount; ?></span>
          </p>
        </div>
        
        <p><strong>Transaction ID:</strong> <?php echo $TransactionID; ?></p>
        <p><strong>Timestamp:</strong> <?php echo $Timestamp; ?></p>
        <h2>From :</h2>
        <p><strong>Sender Name:</strong> <?php echo $SenderName; ?></p>
        <p><strong>Sender Bank:</strong> <?php echo $SenderBank; ?></p>
        <p><strong>Sender UPI:</strong> <?php echo $SenderUPI; ?></p>
        <h2>To :</h2>
        <p><strong>Receiver Name:</strong> <?php echo $ReceiverName; ?></p>
        <p><strong>Receiver UPI:</strong> <?php echo $ReceiverUPI; ?></p>
      </div>
      <div class="home">
        <form action="paytm.php">
            <button type="submit" id="home_button"> Home </button>
        </form>
      </div>
    </div>
  </body>
</html>