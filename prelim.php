<?php
session_start();

$cardNumber = "12345";
$pin = "6789";

if (!isset($_SESSION['balance'])) {
    $_SESSION['balance'] = 10000;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['login'])) {
        $inputCard = $_POST['card'];
        $inputPin = $_POST['pin'];

        if ($inputCard === $cardNumber && $inputPin === $pin) {
            $_SESSION['logged_in'] = true;
        } else {
            $message = "Invalid card number or PIN.";
        }
    } elseif (isset($_POST['check_balance'])) {
        $message = "Your current balance is ₱" . number_format($_SESSION['balance'], 2);
    } elseif (isset($_POST['deposit'])) {
        $amount = floatval($_POST['amount']);
        if ($amount > 0) {
            $_SESSION['balance'] += $amount;
            $message = "Deposited ₱" . number_format($amount, 2);
        } else {
            $message = "Enter a valid amount.";
        }
    } elseif (isset($_POST['withdraw'])) {
        $amount = floatval($_POST['amount']);
        if ($amount > 0 && $amount <= $_SESSION['balance']) {
            $_SESSION['balance'] -= $amount;
            $message = "Withdrew ₱" . number_format($amount, 2);
        } else {
            $message = "Insufficient funds or invalid amount.";
        }
    } elseif (isset($_POST['logout'])) {
        session_destroy();
        echo "<script>alert('Thank you for using our ATM.');</script>";
        header("Refresh:0");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>ATM Simulation</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #185088cb;
            font-family: Arial, sans-serif;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            width: 350px;
            text-align: center;
        }
        h1 {
            color: #007BFF;
            margin-bottom: 15px;
        }
        .message {
            margin: 10px 0;
            font-weight: bold;
            color: green;
        }
        input {
            width: 85%;
            padding: 10px;
            margin: 15px 0;
            border: 2px solid #333;
            border-radius: 8px;
            font-size: 16px;
            text-align: center;
        }
        .btn {
            padding: 10px 15px;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            color: white;
            margin: 5px;
        }
        .btn-blue {
            background-color: #007BFF;
        }
        .btn-blue:hover {
            background-color: #08315e79;
        }
        .btn-group {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="card">
        <?php if (!isset($_SESSION['logged_in'])): ?>
            <h1>ATM Machine</h1>
            <h3>Login</h3>
            <?php if ($message): ?><p class="message" style="color:red;"><?= $message ?></p><?php endif; ?>
            <form method="post">
                <input type="text" name="card" placeholder="Card Number" required><br>
                <input type="password" name="pin" placeholder="PIN" required><br>
                <button type="submit" name="login" class="btn btn-blue" style="width:90%;">Login</button>
            </form>
        <?php else: ?>
            <h1>ATM Menu</h1>
            <?php if ($message): ?><p class="message"><?= $message ?></p><?php endif; ?>

            <form method="post">
                <button type="submit" name="check_balance" class="btn btn-blue" style="width:90%;">Check Balance</button>
            </form>

            <form method="post">
                <input type="number" step="0.01" name="amount" placeholder="Enter amount">
                <div class="btn-group">
                    <button type="submit" name="deposit" class="btn btn-blue">Deposit</button>
                    <button type="submit" name="withdraw" class="btn btn-blue">Withdraw</button>
                </div>
            </form>

            <form method="post">
                <button type="submit" name="logout" class="btn btn-blue" style="width:90%;">Exit</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
