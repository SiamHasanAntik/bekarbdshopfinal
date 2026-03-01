<?php
// Session start
session_start();
include 'config.php'; // ডাটাবেস কানেকশন ফাইল

// লগইন চেক
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

$u_id = $_SESSION['user_id'];

/**
 * ডাটাবেস থেকে ইউজারের বিস্তারিত তথ্য সংগ্রহ
 */

// ১. ইউজার টেবিল থেকে মূল তথ্য
$user_query = $conn->query("SELECT * FROM users WHERE user_id = '$u_id'");
$user_data = ($user_query) ? $user_query->fetch_assoc() : null;

$user_display_name = $user_data['user_name'] ?? "User"; 
$user_uid = $user_data['user_id'] ?? $u_id;
$current_balance = $user_data['balance'] ?? 0;
$withdraw_account = (!empty($user_data['withdraw_num'])) ? $user_data['withdraw_num'] : "Not Set";
$withdraw_method = (!empty($user_data['withdraw_method'])) ? $user_data['withdraw_method'] : "Bkash";

// ২. টোটাল রিচার্জ হিসাব
$total_recharge = 0;
$recharge_q = $conn->query("SELECT SUM(amount) as total FROM recharge_history WHERE user_id = '$u_id' AND status = 'Success'");
if ($recharge_q) {
    $recharge_data = $recharge_q->fetch_assoc();
    $total_recharge = $recharge_data['total'] ?? 0;
}

// ৩. টোটাল উইথড্র হিসাব
$total_withdraw = 0;
$withdraw_q = $conn->query("SELECT SUM(amount) as total FROM withdraw_history WHERE user_id = '$u_id' AND status = 'Success'");
if ($withdraw_q) {
    $withdraw_data = $withdraw_q->fetch_assoc();
    $total_withdraw = $withdraw_data['total'] ?? 0;
}

// ৪. রেফার সংখ্যা হিসাব
$total_refers = 0;
$refer_q = $conn->query("SELECT COUNT(user_id) as total FROM users WHERE ref_by = '$u_id'");
if ($refer_q) {
    $refer_data = $refer_q->fetch_assoc();
    $total_refers = $refer_data['total'] ?? 0;
}

// ৫. মাই অর্ডার (এক্টিভ প্ল্যান)
$total_orders = 0;
$order_q = $conn->query("SELECT COUNT(id) as total FROM user_plans WHERE user_id = '$u_id' AND status = 'Active'");
if ($order_q) {
    $order_data = $order_q->fetch_assoc();
    $total_orders = $order_data['total'] ?? 0;
}

// ৬. মাই বোনাস (কুপন বোনাস)
$total_bonus = 0;
$bonus_q = $conn->query("SELECT SUM(coupons.reward_amount) as total FROM coupon_usage 
                         JOIN coupons ON coupon_usage.coupon_id = coupons.id 
                         WHERE coupon_usage.user_id = '$u_id'");
if ($bonus_q) {
    $bonus_data = $bonus_q->fetch_assoc();
    $total_bonus = $bonus_data['total'] ?? 0;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Bekar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { 
            background-color: #050a18; 
            color: white; 
            font-family: 'Segoe UI', sans-serif; 
            overflow-x: hidden;
        }
        .glass-card { 
            background-color: #0f172a; 
            border: 1px solid #1e293b; 
            border-radius: 30px;
        }
        .stat-box { 
            background-color: #0d1e31; 
            border: 1px solid #1e293b; 
            border-radius: 12px; 
            padding: 12px 8px;
        }
        .service-item { 
            background-color: #0f172a; 
            border: 1px solid #1e293b; 
            border-radius: 12px; 
            transition: all 0.2s ease;
        }
        .service-item:active { 
            transform: scale(0.97); 
            background-color: #1e293b; 
        }
        .vip-btn-main { 
            background: linear-gradient(180deg, #ffd700, #ff8c00); 
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.3); 
        }
        .bottom-nav { 
            background-color: #0f172a; 
            border-top: 1px solid #1e293b; 
        }
        .copy-btn-ui { 
            background: #164e63; 
            font-size: 9px; 
            padding: 4px 14px; 
            border-radius: 6px; 
            font-weight: 900;
        }
    </style>
</head>
<body class="pb-32 px-4">

    <div class="glass-card mt-6 p-6 flex flex-col items-center shadow-2xl">
        <div class="w-20 h-20 rounded-2xl border-2 border-cyan-500/20 overflow-hidden mb-3 bg-[#111a2d] flex items-center justify-center">
            <svg class="w-12 h-12 text-cyan-500/40" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
            </svg>
        </div>
        
        <h2 class="text-lg font-black uppercase tracking-wide text-white">
            <?php echo htmlspecialchars($user_display_name); ?>
        </h2>
        
        <p class="text-[11px] text-cyan-500 font-bold mb-3 tracking-widest">UID: <?php echo $user_uid; ?></p>
        
        <button class="copy-btn-ui uppercase text-cyan-300 active:opacity-50" onclick="copyToClipboard('<?php echo $user_uid; ?>')">
            COPY UID
        </button>
    </div>

    <div class="flex gap-3 mt-4">
        <button class="flex-1 bg-orange-600 py-3.5 rounded-xl font-black text-[10px] uppercase flex items-center justify-center gap-2">
            <i class="fas fa-credit-card"></i> Bank Card
        </button>
        <button class="flex-1 bg-emerald-600 py-3.5 rounded-xl font-black text-[10px] uppercase flex items-center justify-center gap-2">
            <i class="fas fa-download"></i> Download App
        </button>
    </div>

    <div class="mt-4 border-2 border-dashed border-cyan-500/40 rounded-2xl p-3.5 flex items-center justify-between bg-cyan-950/10">
        <div class="flex items-center gap-3">
            <div class="bg-white p-1 rounded-lg w-10 h-10 flex items-center justify-center">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/8b/Bkash_logo.png/1200px-Bkash_logo.png" class="w-8" alt="bkash">
            </div>
            <div>
                <p class="text-[8px] font-black text-cyan-400 uppercase tracking-wider">Withdraw Account Connected</p>
                <p class="text-xs font-black italic tracking-tight"><?php echo $withdraw_account; ?> (<?php echo $withdraw_method; ?>)</p>
            </div>
        </div>
        <i class="fas fa-check-circle <?php echo ($withdraw_account != 'Not Set') ? 'text-emerald-500' : 'text-gray-600'; ?> text-lg"></i>
    </div>

    <div class="grid grid-cols-3 gap-3 mt-4">
        <div class="stat-box text-center">
            <p class="text-[8px] text-gray-500 font-bold uppercase mb-1">Balance</p>
            <p class="text-[11px] font-black"><?php echo number_format($current_balance, 2); ?>৳</p>
        </div>
        <div class="stat-box text-center">
            <p class="text-[8px] text-gray-500 font-bold uppercase mb-1">Recharge</p>
            <p class="text-[11px] font-black"><?php echo number_format($total_recharge, 2); ?>৳</p>
        </div>
        <div class="stat-box text-center">
            <p class="text-[8px] text-gray-500 font-bold uppercase mb-1">Withdraw</p>
            <p class="text-[11px] font-black"><?php echo number_format($total_withdraw, 2); ?>৳</p>
        </div>
        <div class="stat-box text-center">
            <p class="text-[8px] text-gray-500 font-bold uppercase mb-1">My Refer</p>
            <p class="text-[11px] font-black"><?php echo $total_refers; ?></p>
        </div>
        <div class="stat-box text-center">
            <p class="text-[8px] text-gray-500 font-bold uppercase mb-1">My Orders</p>
            <p class="text-[11px] font-black"><?php echo $total_orders; ?></p>
        </div>
        <div class="stat-box text-center border border-cyan-500/20">
            <p class="text-[8px] text-cyan-500 font-bold uppercase mb-1">My Bonus</p>
            <p class="text-[11px] font-black text-cyan-400"><?php echo number_format($total_bonus, 2); ?>৳</p>
        </div>
    </div>

    <div class="flex gap-3 mt-4">
        <button onclick="location.href='recharge.php'" class="flex-1 bg-cyan-600 py-4 rounded-2xl font-black text-xs uppercase shadow-lg shadow-cyan-600/30">Recharge</button>
        <button onclick="location.href='withdraw.php'" class="flex-1 bg-[#1e293b] py-4 rounded-2xl font-black text-xs uppercase border border-gray-700">Withdrawal</button>
    </div>

    <p class="text-[10px] font-black text-gray-600 uppercase mt-8 mb-4 tracking-[0.2em]">Platform Services</p>
    
    <div class="space-y-3">
        <?php
        $menus = [
            ['icon' => 'fa-wallet text-cyan-400', 'label' => 'Recharge History', 'url' => 'recharge_history.php'],
            ['icon' => 'fa-receipt text-red-400', 'label' => 'Withdraw History', 'url' => 'withdraw_history.php'],
            ['icon' => 'fa-spinner text-yellow-400', 'label' => 'Spin History', 'url' => 'spin_history.php'],
            ['icon' => 'fa-user-plus text-orange-400', 'label' => 'Invite Friends', 'url' => 'inter1.php'],
            ['icon' => 'fa-users text-blue-400', 'label' => 'Refer Program', 'url' => 'inter1.php'],
            ['icon' => 'fa-user-shield text-emerald-400', 'label' => 'Privacy Policy', 'url' => 'privacy.php'],
            // --- ADDED HERE: Terms & Condition ---
            ['icon' => 'fa-file-contract text-yellow-500', 'label' => 'Terms & Conditions', 'url' => 'terms.php'],
            ['icon' => 'fa-headset text-pink-400', 'label' => 'Customer Support', 'url' => 'support.php'],
            // --- ADDED HERE: Logout Button ---
            ['icon' => 'fa-right-from-bracket text-red-600', 'label' => 'Logout Account', 'url' => 'logout.php'],
        ];

        foreach ($menus as $m) {
            echo '<div class="service-item p-4 flex items-center justify-between cursor-pointer" onclick="location.href=\''.$m['url'].'\'">
                    <div class="flex items-center gap-4">
                        <div class="w-5 flex justify-center"><i class="fas '.$m['icon'].' text-sm"></i></div>
                        <span class="text-[11px] font-black uppercase tracking-wide">'.$m['label'].'</span>
                    </div>
                    <i class="fas fa-chevron-right text-[10px] text-gray-700"></i>
                  </div>';
        }
        ?>
    </div>

    <nav class="bottom-nav fixed bottom-0 left-0 w-full h-20 flex justify-around items-center px-4 z-50">
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='index.php'">
            <i class="fas fa-house text-lg"></i>
            <p class="text-[9px] font-bold mt-1 uppercase">Home</p>
        </div>
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='claim.php'">
            <i class="fas fa-layer-group text-lg"></i>
            <p class="text-[9px] font-bold mt-1 uppercase">Claim</p>
        </div>
        <div class="relative -top-6 flex flex-col items-center" onclick="location.href='plan.php'">
            <div class="vip-btn-main w-14 h-14 rounded-full flex items-center justify-center border-[4px] border-[#050a18]">
                <i class="fas fa-crown text-[#050a18] text-2xl"></i>
            </div>
            <span class="text-yellow-500 text-[9px] font-bold mt-1 uppercase">VIP</span>
        </div>
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='inter1.php'">
            <i class="fas fa-circle-notch text-lg"></i>
            <p class="text-[9px] font-bold mt-1 uppercase">Refer</p>
        </div>
        <div class="text-center text-cyan-400">
            <i class="fas fa-bars text-lg"></i>
            <p class="text-[9px] font-bold mt-1 uppercase">Menu</p>
        </div>
    </nav>

    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                alert("UID Copied: " + text);
            });
        }
    </script>
</body>
</html>