<?php
session_start();
include 'config.php'; // Database connection file

// Login check
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

$u_id = $_SESSION['user_id'];

// 1. Fetch User Balance and Hashed Password
$user_query = $conn->query("SELECT balance, password FROM users WHERE user_id = '$u_id'");
$user_data = $user_query->fetch_assoc();
$current_balance = $user_data['balance'];
$db_password_hash = $user_data['password']; // Database-er encrypted password

// Bank Info check
$bank_query = $conn->query("SELECT * FROM user_bank_cards WHERE user_id = '$u_id' LIMIT 1");
$bank_card = $bank_query->fetch_assoc();
$has_bank_card = ($bank_query->num_rows > 0);

// 2. Handle Save Bank Card
if (isset($_POST['save_bank'])) {
    $method = mysqli_real_escape_string($conn, $_POST['method']);
    $holder_name = mysqli_real_escape_string($conn, $_POST['holder_name']);
    $acc_number = mysqli_real_escape_string($conn, $_POST['acc_number']);

    if (!$has_bank_card) {
        $sql = "INSERT INTO user_bank_cards (user_id, method, holder_name, account_number) VALUES ('$u_id', '$method', '$holder_name', '$acc_number')";
        if($conn->query($sql)) {
            header("Location: wid1.php");
            exit();
        }
    }
}

// 3. Handle Withdraw Request (Updated with Password Hash Support)
if (isset($_POST['confirm_withdrawal_btn'])) {
    $amount = floatval($_POST['withdraw_amount']);
    $input_pass = $_POST['account_password']; 

    // IMPORTANT: Encrypted password check korar jonno password_verify() use kora hoyeche
    if (password_verify($input_pass, $db_password_hash)) {
        if ($amount >= 100) {
            if ($amount <= $current_balance) {
                
                $conn->begin_transaction();

                try {
                    // Update Main Balance
                    $update_bal = $conn->query("UPDATE users SET balance = balance - $amount WHERE user_id = '$u_id'");
                    
                    // Insert into Withdrawals Table
                    $method = $bank_card['method'];
                    $acc_no = $bank_card['account_number'];
                    $insert_wid = $conn->query("INSERT INTO withdrawals (user_id, amount, method, account_number, status) VALUES ('$u_id', '$amount', '$method', '$acc_no', 'Pending')");

                    if ($update_bal && $insert_wid) {
                        $conn->commit();
                        echo "<script>alert('Withdrawal Request Sent Successfully!'); window.location.href='wid1.php';</script>";
                    } else {
                        throw new Exception("SQL Error");
                    }
                } catch (Exception $e) {
                    $conn->rollback();
                    echo "<script>alert('Database Error! Please contact support.');</script>";
                }
            } else {
                echo "<script>alert('Insufficient Balance!');</script>";
            }
        } else {
            echo "<script>alert('Minimum withdrawal is 100 BDT');</script>";
        }
    } else {
        echo "<script>alert('Incorrect Password! Please try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Withdraw Funds - Bekar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #060b18; color: white; font-family: sans-serif; }
        .glass-card { background: #111a2d; border: 1px solid #1e293b; border-radius: 24px; }
        .method-box { background: #0c1425; border: 1px solid #1e293b; border-radius: 15px; cursor: pointer; transition: 0.3s; }
        .method-box.active { border-color: #0891b2; background: #0891b21a; }
        .input-box { background: #0c1425; border: 1px solid #1e293b; border-radius: 12px; padding: 15px; width: 100%; color: white; outline: none; }
        #account-required-modal { display: <?php echo $has_bank_card ? 'none' : 'flex'; ?>; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 100; align-items: center; justify-content: center; }
    </style>
</head>
<body class="pb-24">

    <div id="account-required-modal">
        <div class="bg-[#111a2d] w-11/12 max-w-sm rounded-[30px] p-8 text-center border border-gray-800">
            <div class="w-16 h-16 bg-red-500/10 border border-red-500/50 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-university text-red-500 text-2xl"></i>
            </div>
            <h2 class="text-xl font-black uppercase mb-3">Account Required</h2>
            <p class="text-gray-400 text-xs leading-relaxed mb-8 uppercase tracking-wider">Please link your bank account or payment method before withdrawing funds.</p>
            <button onclick="showAddCard()" class="w-full bg-orange-600 text-white py-4 rounded-2xl font-black uppercase">Add Bank Card</button>
        </div>
    </div>

    <header class="p-4 flex justify-between items-center border-b border-gray-900">
        <div class="border border-pink-500 p-1 px-2 text-cyan-400 font-black text-xs italic cursor-pointer" onclick="location.href='index.php'">Bekar</div>
        <div class="flex gap-2">
            <div class="bg-[#111a2d] px-3 py-1 rounded-lg border border-gray-800 text-emerald-400 font-bold text-xs"><?php echo number_format($current_balance, 2); ?>৳</div>
            <div class="bg-cyan-900/20 p-2 rounded-lg text-cyan-400"><i class="fas fa-user"></i></div>
        </div>
    </header>

    <div class="p-6">
        <div class="flex items-center gap-4 mb-8">
            <button onclick="history.back()" class="bg-[#111a2d] w-10 h-10 rounded-full flex items-center justify-center border border-gray-800"><i class="fas fa-arrow-left"></i></button>
            <h1 class="text-2xl font-black uppercase italic">Withdraw Funds</h1>
        </div>

        <?php if (!$has_bank_card): ?>
        <div id="add-card-ui" class="glass-card p-6">
            <p class="text-center text-[10px] text-gray-500 mb-6 uppercase tracking-widest">Provide accurate info, it cannot be changed later.</p>
            <form method="POST">
                <input type="hidden" name="method" id="selected-method" value="Bkash">
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="method-box p-4 text-center active" onclick="setMethod('Bkash', this)">
                        <img src="https://admin.save71.com/images/payment_bkash.png" class="h-6 mx-auto mb-2"><p class="text-[10px] font-bold uppercase">BKASH</p>
                    </div>
                    <div class="method-box p-4 text-center" onclick="setMethod('Nagad', this)">
                        <img src="https://admin.save71.com/images/payment_nagad.png" class="h-6 mx-auto mb-2"><p class="text-[10px] font-bold uppercase">NAGAD</p>
                    </div>
                    <div class="method-box p-4 text-center" onclick="setMethod('Rocket', this)">
                        <img src="https://admin.save71.com/images/payment_rocket.png" class="h-6 mx-auto mb-2"><p class="text-[10px] font-bold uppercase">ROCKET</p>
                    </div>
                    <div class="method-box p-4 text-center" onclick="setMethod('Upay', this)">
                        <img src="https://admin.save71.com/images/payment_upay.png" class="h-6 mx-auto mb-2"><p class="text-[10px] font-bold uppercase">UPAY</p>
                    </div>
                </div>
                <input type="text" name="holder_name" placeholder="ACCOUNT HOLDER NAME" class="input-box mb-4 text-center font-bold uppercase" required>
                <input type="number" name="acc_number" placeholder="ACCOUNT NUMBER" class="input-box mb-8 text-center font-bold" required>
                <button type="submit" name="save_bank" class="w-full bg-[#00bcd4] text-white py-4 rounded-2xl font-black uppercase shadow-lg shadow-cyan-500/20">Save Bank Card</button>
            </form>
        </div>

        <?php else: ?>
        <div class="glass-card p-4 flex items-center justify-between mb-8 border-dashed border-cyan-500/50">
            <div class="flex items-center gap-3">
                <div class="bg-white p-2 rounded-lg">
                    <img src="https://admin.save71.com/images/payment_<?php echo strtolower($bank_card['method']); ?>.png" class="h-6">
                </div>
                <div>
                    <p class="text-[10px] text-cyan-400 font-bold uppercase">Connected Account</p>
                    <p class="font-black tracking-widest"><?php echo $bank_card['account_number']; ?></p>
                </div>
            </div>
            <span class="bg-emerald-500/10 text-emerald-500 text-[8px] font-black px-2 py-1 rounded border border-emerald-500/20">VERIFIED</span>
        </div>

        <div class="text-center mb-8">
            <p class="text-xs font-bold text-gray-500 uppercase tracking-widest">Available Balance</p>
            <h2 class="text-4xl font-black italic">৳<?php echo number_format($current_balance, 2); ?></h2>
        </div>

        <form method="POST">
            <div class="mb-6">
                <label class="text-[10px] font-black text-gray-500 uppercase tracking-widest block mb-2 text-center">Withdraw Amount (Min ৳100)</label>
                <input type="number" name="withdraw_amount" class="input-box text-center text-2xl font-black" placeholder="0.00" min="100" required>
            </div>
            <div class="mb-8">
                <label class="text-[10px] font-black text-gray-500 uppercase tracking-widest block mb-2 text-center">Account Password</label>
                <input type="password" name="account_password" placeholder="••••••••" class="input-box text-center text-xl tracking-[0.5em]" required>
            </div>
            <button type="submit" name="confirm_withdrawal_btn" class="w-full bg-[#00bcd4] text-white py-5 rounded-2xl font-black uppercase shadow-xl">Confirm Withdrawal</button>
        </form>
        <?php endif; ?>
    </div>

    <script>
        function showAddCard() { document.getElementById('account-required-modal').style.display = 'none'; }
        function setMethod(name, el) {
            document.getElementById('selected-method').value = name;
            document.querySelectorAll('.method-box').forEach(box => box.classList.remove('active'));
            el.classList.add('active');
        }
    </script>
</body>
</html>