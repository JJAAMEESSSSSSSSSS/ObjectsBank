<?php
include 'classes/account.php';
include 'classes/customer.php';

/* STEP 7 & MODIFICATION (a): FOUR ACCOUNTS */
$accounts = [
    new Account("1001-001", "Savings Account", 15000),
    new Account("1001-002", "Emergency Account", -2500),
    new Account("1001-003", "LUHO Account", 10000),
    new Account("1001-004", "Investment Account", 100000)
];

/* STEP 8 */
$customer = new customer("Steven James", "San Diego", $accounts);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Accounts</title>
    <style>
       html, body {
  height: 100%;
  margin: 0;
  padding: 0;
}

body {
  background: #112c44;
  color: #fff; 
  font-family: 'Roboto Condensed', sans-serif;

  display: flex;
  flex-direction: column;
  align-items: center;   /* horizontal center */
}

header {
  height: 96px;
  overflow: hidden;
  width: max-content;
  margin: 0 auto 0 auto;
}

header img {
  height: 50px;
  display: block;
  margin: 25px 0 0 0;
}

h1 {
  display: inline-block;
  font-weight: normal;
  text-transform: uppercase;
  letter-spacing: 0.15em;
  position: relative;
  top: -0.6em;
  font-size: 2.4em;
  padding: 0 0 0 0.5em;
  margin: 0;}

h2 {
  color: #b5b6c1;
  font-weight: normal;
  text-transform: uppercase;
  letter-spacing: 0.1em;
  margin: 0 0 0.7em 0;
  padding: 0;
}

section {
  padding: 1em;
  width: max-content;
  margin: 0 auto 0 auto;
}

table {
  border-collapse: collapse;
  margin: 0 auto;
}


td, th {
  padding: 0.3em 2em 0.3em 0;
}

th:last-child {
  padding: 0;
}

tr:nth-child(2) td {
  padding-top: 0.6em;
}

th {
  text-align: left;
  text-transform: uppercase;
  letter-spacing: 0.2em;
  border-bottom: 1px solid #6f7381;
  font-weight: normal;
  color: #b5b6c1;
}

p {
  margin-bottom: 1.6em;
}

.important {
  color: #ffffff;
}

td.overdrawn {
  color: #fca905;
}
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <!-- MODIFICATION (c): Change logo -->
        <img src="../img/image-removebg-preview (1).png" alt="Bank Logo">
        <!-- STEP 9 -->
        <h1><?php echo $customer->getFullName(); ?> - Account Summary</h1>
    </div>

    <table>
        <tr>
            <th>Account Number</th>
            <th>Account Type</th>
            <th>Balance</th>
        </tr>

        <!-- STEP 10 -->
        <?php foreach ($customer->accounts as $account): ?>
        <tr>
            <!-- STEP 11 -->
            <td><?php echo $account->accountNumber; ?></td>
            <td><?php echo $account->accountType; ?></td>

            <!-- STEP 12–15 -->
            <?php if ($account->balance >= 0): ?>
                <td class="credit">₱<?php echo number_format($account->balance, 2); ?></td>
            <?php else: ?>
                <td class="overdrawn">₱<?php echo number_format($account->balance, 2); ?></td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>

    </table>
</div>

</body>
</html>
