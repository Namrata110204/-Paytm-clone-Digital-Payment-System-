<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paytm: Transaction History</title>
    <style>

        body{
            /*background-color: blue;*/
        }

        p{
            color: blue;
            text-align: center;
            font-weight: bolder;
            font-size: 40px;
        }

        .box{
            background-color: #14060632;
            border-radius: 10px;
            padding: 30px;
            margin-right: 50px;
            margin-left: 50px;
            margin-bottom: 30px;
        }
        
        .transactionBox{
            text-align: center;
            color: blue;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .detailsBox {
            display: flex;
            margin-left: 50px;
        }

        .details{
            height: 100%;
            width: 75%;
            font-size: 25px;
        }

        .amount{
            height: 100%;
            width: 25%;
            color: #30a11c;
            font-size: 35px;
            font-weight: bolder;
            text-align: center;
        }

        .deductedAmount {
            height: 100%;
            width: 25%;
            color: red;
            font-size: 35px;
            font-weight: bolder;
            text-align: center;
        }

    </style>
</head>
<body>
    <p>Transaction History<p>

    
    <?php

    session_start();
    include 'connect.php';
    $userid = $_SESSION['USERID'];

    $query1 = "SELECT TransactionID, Amount, Timestamp, TPID FROM transaction WHERE TPID IN (SELECT TPID FROM transactionparticipants WHERE SenderID = '$userid')";
    $query1Results = $conn->query($query1);

    while ($row = $query1Results->fetch_assoc()) {

        $tid = $row["TPID"];
        $transID = $row["TransactionID"];

        $query2 = "SELECT ReceiverAcc FROM transactionparticipants WHERE TPID = $tid";
        $query2Result = $conn->query($query2);
        if ($query2Result && $row2 = $query2Result->fetch_assoc()) {

            $receiverAcc = $row2["ReceiverAcc"];

            $query3 = "SELECT FirstName, LastName FROM user WHERE UserID = (SELECT UserID FROM userupi WHERE AccNo = '$receiverAcc')";
            $query3Result = $conn->query($query3);
            $receiverName = "";
            if ($query3Result && $row3 = $query3Result->fetch_assoc()) {
                $receiverName = $row3["FirstName"] . " " . $row3["LastName"];
            }

            // HTML Output
            echo '<div class="box">';

            echo '<div class="transactionBox">';
            echo 'Transaction ID: ' . htmlspecialchars($transID) . "<br>";
            echo '</div>';

            echo '<div class="detailsBox">';

            echo '<div class="details">';
                echo 'Account: ' . htmlspecialchars($receiverAcc) . "<br>";
                echo 'Name: ' . htmlspecialchars($receiverName) . "<br><br>";
                echo 'Timestamp: ' . htmlspecialchars($row["Timestamp"]) . "<br>";
            echo'</div>';
            
            echo '<div class="deductedAmount">';
                echo '- ' . htmlspecialchars($row["Amount"]) . "<br>";
            echo'</div>'; 

            echo'</div>';
            
            echo '</div>';
        } else {
            echo '<div class="box">';
            echo 'No data found for TPID: ' . htmlspecialchars($tid);
            echo '</div>';
        }


    }
    ?>

    <?php

        //session_start();
        include 'connect.php';
        $userid = $_SESSION['USERID'];

        $query4 = "SELECT TransactionID, Amount, Timestamp, TPID FROM transaction WHERE TPID IN (SELECT TPID FROM transactionparticipants WHERE ReceiverAcc IN (select AccNo from userupi where UserID = '$userid'))";
        $query4Result = $conn->query($query4);

        while($row = $query4Result->fetch_assoc()){

            $tid = $row["TPID"];
            $transactionID = $row["TransactionID"];

            $query5 = "select FirstName, LastName from user where UserID = (select SenderID from transactionparticipants where TPID = $tid)";
            $query5Result = $conn->query($query5);
            $row5 = $query5Result->fetch_assoc();
            $senderName = $row5["FirstName"] . " " . $row5["LastName"];

            //echo $senderName . " ";
            //echo $row["Amount"] . " " . $row["Timestamp"] . " " . $row["TPID"] . "<br>";

            echo '<div class="box">';

            echo '<div class="transactionBox">';
            echo 'Transaction ID: ' . htmlspecialchars($transactionID) . "<br>";
            echo '</div>';

            echo '<div class="detailsBox">';

            echo '<div class="details">';
                //echo 'Account: ' . htmlspecialchars($receiverAcc) . "<br>";
                echo 'Name: ' . htmlspecialchars($senderName) . "<br><br>";
                echo 'Timestamp: ' . htmlspecialchars($row["Timestamp"]) . "<br>";
            echo'</div>';
            
            echo '<div class="amount">';
                echo '+ ' . htmlspecialchars($row["Amount"]) . "<br>";
            echo'</div>'; 

            echo'</div>';
            
            echo '</div>';
        }

    ?>


        
</body>
</html>