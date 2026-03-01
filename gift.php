<?php
session_start();
include 'config.php'; // Database Connection

// Login check
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

$u_id = $_SESSION['user_id'];
$message = "";
$msg_type = ""; // Success or Error

// 1. Fetch User Data
$user_query = $conn->query("SELECT balance FROM users WHERE user_id = '$u_id'");
$user_data = $user_query->fetch_assoc();
$current_balance = $user_data['balance'];

// 2. Process Coupon Redemption
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['coupon_code'])) {
    $code = mysqli_real_escape_string($conn, strtoupper(trim($_POST['coupon_code'])));

    // কুপনটি ডাটাবেসে আছে কি না চেক (Table: coupons)
    $coupon_query = $conn->query("SELECT * FROM coupons WHERE code = '$code' AND status = 'Active'");
    
    if ($coupon_query->num_rows > 0) {
        $coupon = $coupon_query->fetch_assoc();
        $reward = $coupon['reward_amount'];
        $coupon_id = $coupon['id'];

        // ইউজার কি এই কুপন আগে ব্যবহার করেছে? (Table: coupon_usage)
        $usage_check = $conn->query("SELECT id FROM coupon_usage WHERE user_id = '$u_id' AND coupon_id = '$coupon_id'");

        if ($usage_check->num_rows > 0) {
            $message = "COUPON ALREADY USED BY YOU!";
            $msg_type = "error";
        } else {
            // লেনদেন শুরু
            $conn->begin_transaction();
            try {
                // ইউজারের ব্যালেন্স বাড়ানো
                $conn->query("UPDATE users SET balance = balance + $reward WHERE user_id = '$u_id'");
                
                // কুপন ব্যবহারের রেকর্ড রাখা
                $conn->query("INSERT INTO coupon_usage (user_id, coupon_id, code_used) VALUES ('$u_id', '$coupon_id', '$code')");
                
                $conn->commit();
                $message = "SUCCESS! ৳$reward ADDED TO WALLET.";
                $msg_type = "success";
                
                // ব্যালেন্স আপডেট করে দেখানো
                $current_balance += $reward;
            } catch (Exception $e) {
                $conn->rollback();
                $message = "SYSTEM ERROR! PLEASE TRY LATER.";
                $msg_type = "error";
            }
        }
    } else {
        $message = "INVALID OR EXPIRED COUPON CODE!";
        $msg_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Claim Gift Bonus - Bekar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #050a18; color: white; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .main-card { background-color: #0f172a; border-radius: 40px; border: 1px solid #1e293b; }
        .icon-box { background-color: #0d1e31; border: 1px solid #1e293b; }
        .input-box { background-color: #070d19; border: 1px solid #1e293b; }
        .redeem-btn { background-color: #10b981; transition: all 0.3s ease; }
        .redeem-btn:active { transform: scale(0.98); opacity: 0.9; }
        .bottom-nav { background-color: #0f172a; border-top: 1px solid #1e293b; }
        .vip-outer { background: linear-gradient(180deg, #ffd700, #ff8c00); box-shadow: 0 0 20px rgba(255, 215, 0, 0.4); }
    </style>
</head>
<body class="pb-32">

    <header class="p-4 flex justify-between items-center bg-[#050a18]">
        <div class="border border-pink-500 p-1 flex items-center justify-center cursor-pointer" onclick="location.href='index.php'">
            <span class="text-[10px] font-bold text-cyan-400 px-1 italic uppercase">Bekar</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="bg-[#0f172a] px-3 py-1.5 rounded-lg border border-gray-800 flex items-center gap-1">
                <i class="fa-solid fa-wallet text-green-400 text-[10px]"></i>
                <span class="text-green-400 font-bold text-xs"><?php echo number_format($current_balance, 2); ?>৳</span>
            </div>
            <div class="bg-cyan-900/30 px-3 py-1.5 rounded-lg border border-cyan-500/20 text-cyan-400 flex items-center gap-1 cursor-pointer" onclick="location.href='profile.php'">
                <i class="fas fa-user text-[10px]"></i>
                <span class="text-[10px] font-bold">Profile</span>
            </div>
            <div class="bg-red-900/20 px-3 py-1.5 rounded-lg border border-red-500/20 text-red-500 flex items-center gap-1 cursor-pointer" onclick="location.href='logout.php'">
                <i class="fas fa-power-off text-[10px]"></i>
                <span class="text-[10px] font-bold">Logout</span>
            </div>
        </div>
    </header>

    <main class="px-6 mt-10">
        <div class="main-card p-10 flex flex-col items-center">
            
            <div class="icon-box w-20 h-20 rounded-3xl flex items-center justify-center mb-8">
                <i class="fa-solid fa-gift text-cyan-400 text-3xl"></i>
            </div>

            <h2 class="text-2xl font-black uppercase tracking-tight text-white mb-2 text-center">Claim Gift Bonus</h2>
            <p class="text-[10px] text-gray-500 font-bold uppercase tracking-wider text-center leading-relaxed px-4 mb-6">
                Enter your secret coupon code to receive instant balance reward.
            </p>

            <?php if($message != ""): ?>
                <div class="w-full p-4 rounded-xl mb-6 text-center text-[10px] font-black uppercase tracking-widest <?php echo $msg_type == 'success' ? 'bg-green-500/10 text-green-400 border border-green-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="w-full flex flex-col items-center">
                <div class="input-box w-full py-5 rounded-2xl mb-5 flex justify-center">
                    <input type="text" name="coupon_code" required placeholder="ENTER CODE" class="bg-transparent text-center w-full outline-none text-sm font-black tracking-[0.3em] placeholder-gray-700 text-cyan-400 uppercase">
                </div>

                <button type="submit" class="redeem-btn w-full py-5 rounded-2xl text-white font-black uppercase text-[11px] tracking-[0.2em] shadow-lg shadow-green-500/10 mb-8">
                    Redeem Code
                </button>
            </form>

            <div class="w-full h-[1px] bg-gray-800/50 mb-8"></div>

            <p class="text-[8px] font-bold text-gray-600 uppercase tracking-tighter">
                * Each coupon code is valid for one-time use only
            </p>
        </div>
    </main>

    <footer class="text-center mt-12 opacity-30 px-6">
        <p class="text-[7px] font-bold uppercase tracking-tighter">© 2026 INVEST Bekar. ALL RIGHTS RESERVED. DEVELOPED BY SK SHOVON SHEIKH.</p>
    </footer>

    <nav class="bottom-nav fixed bottom-0 left-0 w-full h-20 flex justify-around items-center px-4 z-50">
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='index.php'">
            <i class="fas fa-house text-lg"></i>
            <p class="text-[9px] font-bold uppercase mt-1">Home</p>
        </div>
        <div class="text-center text-cyan-400 cursor-pointer" onclick="location.href='claim.php'">
            <i class="fas fa-layer-group text-lg"></i>
            <p class="text-[9px] font-bold uppercase mt-1">Claim</p>
        </div>
        
        <div class="relative -top-6 flex flex-col items-center cursor-pointer" onclick="location.href='vip.php'">
            <div class="vip-outer w-14 h-14 rounded-full flex items-center justify-center border-[4px] border-[#050a18]">
                <i class="fas fa-crown text-[#050a18] text-2xl"></i>
            </div>
            <span class="text-yellow-500 text-[9px] font-bold uppercase mt-1">VIP</span>
        </div>

        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='inter1.php'">
            <i class="fas fa-circle-question text-lg"></i>
            <p class="text-[9px] font-bold uppercase mt-1">Refer</p>
        </div>
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='menu.php'">
            <i class="fas fa-bars text-lg"></i>
            <p class="text-[9px] font-bold uppercase mt-1">Menu</p>
        </div>
    </nav>

</body>
</html>