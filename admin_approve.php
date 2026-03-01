<?php
include 'config.php';

if (isset($_GET['approve_id'])) {
    $req_id = $_GET['approve_id'];

    // 1. Prothome request details niye ashi
    $res = $conn->query("SELECT * FROM recharge_requests WHERE id = '$req_id' AND status = 'pending'");
    $data = $res->fetch_assoc();

    if ($data) {
        $amount = $data['amount'];
        $user_id = $data['user_id'];

        // 2. User-er balance update kori
        $update_balance = "UPDATE users SET balance = balance + $amount WHERE user_id = '$user_id'";
        
        if ($conn->query($update_balance)) {
            // 3. Request status 'success' kore dei
            $conn->query("UPDATE recharge_requests SET status = 'success' WHERE id = '$req_id'");
            echo "Successfully Approved!";
        }
    } else {
        echo "Already approved or not found.";
    }
}
?>