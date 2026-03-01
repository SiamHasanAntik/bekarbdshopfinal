<?php
session_start();
include 'config.php'; // আপনার ডাটাবেস কানেকশন ফাইল

// লগইন চেক
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

$u_id = $_SESSION['user_id'];

// ইউজারের রিয়েল ডাটা ফেচ করা
$user_query = $conn->query("SELECT balance FROM users WHERE user_id = '$u_id'");
$user_data = $user_query->fetch_assoc();
$current_balance = $user_data['balance'] ?? 0.00;

// রিওয়ার্ড কালেকশন লজিক (যদি বাটন ক্লিক করা হয়)
if (isset($_POST['collect_reward'])) {
    // এখানে আপনার রিওয়ার্ড ক্যালকুলেশন লজিক বসাতে পারেন
    // আপাতত একটি স্যাম্পল হিসেবে আপডেট দেখানো হলো
    $reward_amount = 0.00; // আপনার প্ল্যান অনুযায়ী এখানে ভ্যালু আসবে
    
    if ($reward_amount > 0) {
        $conn->query("UPDATE users SET balance = balance + $reward_amount WHERE user_id = '$u_id'");
        header("Location: claim.php?success=1");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Claim Rewards - Bekar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #050a18; color: white; font-family: 'Segoe UI', sans-serif; }
        .glass-card { 
            background-color: #0f172a; 
            border: 1px solid #1e293b; 
            border-radius: 25px;
            padding: 40px 20px;
        }
        .collect-btn {
            background-color: #1e293b;
            color: #475569;
            width: 100%;
            padding: 15px;
            border-radius: 15px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: not-allowed;
        }
        .bottom-nav { background-color: #0f172a; border-top: 1px solid #1e293b; }
        .vip-btn {
            background: linear-gradient(180deg, #facc15, #eab308);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: -30px;
            border: 4px solid #050a18;
            box-shadow: 0 0 15px rgba(234, 179, 8, 0.4);
        }
    </style>
</head>
<body class="pb-32 px-5">

    <div class="flex justify-between items-center py-5">
        <div class="border-2 border-pink-500 p-1 rounded-sm cursor-pointer" onclick="location.href='index.php'">
            <span class="text-cyan-400 font-bold text-xs">Bekar</span>
        </div>
        <div class="flex items-center gap-3">
             <div class="bg-[#0f172a] px-3 py-1.5 rounded-lg border border-gray-800 text-xs font-bold text-cyan-400 tracking-tighter flex items-center gap-1">
                <i class="fas fa-wallet text-[10px]"></i>
                <span><?php echo number_format($current_balance, 2); ?>৳</span>
             </div>
             
             <div class="bg-cyan-900/30 p-2 rounded-lg text-cyan-400 cursor-pointer border border-cyan-500/20" onclick="location.href='menu.php'">
                <i class="fas fa-user text-xs"></i>
             </div>
             
             <div class="bg-red-900/30 p-2 rounded-lg text-red-500 cursor-pointer border border-red-500/20" onclick="location.href='logout.php'">
                <i class="fas fa-power-off text-xs"></i>
             </div>
        </div>
    </div>

    <div class="glass-card mt-5 text-center">
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Total Daily Reward</p>
        <h1 class="text-5xl font-black mb-10">৳0.00</h1>
        
        <form method="POST">
            <button type="submit" name="collect_reward" class="collect-btn">
                Collect All Rewards
            </button>
        </form>
    </div>

    <div class="mt-10 space-y-10">
        <div>
            <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-4">Active Plans (0)</h3>
            </div>

        <div>
            <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-4">Recent Claims</h3>
            <p class="text-center text-gray-600 font-bold text-xs mt-10">NO HISTORY FOUND</p>
        </div>
    </div>

    <div class="text-center mt-20 opacity-40">
        <p class="text-[8px] font-bold uppercase">© 2026 INVEST Bekar. ALL RIGHTS RESERVED. DEVVELOPED BY SK SHOVON SHEIKH.</p>
        <div class="flex justify-center gap-3 mt-4 text-[9px] font-bold text-gray-500 uppercase">
            <a href="privacy.php">Privacy Policy</a>
            <span>•</span>
            <a href="terms.php">Terms of Service</a>
            <span>•</span>
            <a href="about.php">About Us</a>
        </div>
    </div>

    <nav class="bottom-nav fixed bottom-0 left-0 w-full h-20 flex justify-around items-center px-4 z-50">
        <div class="flex flex-col items-center gap-1 text-gray-500" onclick="location.href='index.php'">
            <i class="fas fa-home text-lg"></i>
            <span class="text-[9px] font-bold uppercase">Home</span>
        </div>
        <div class="flex flex-col items-center gap-1 text-pink-500" onclick="location.href='claim.php'">
            <i class="fas fa-layer-group text-lg"></i>
            <span class="text-[9px] font-bold uppercase">Claim</span>
        </div>
        <div class="flex flex-col items-center">
            <div class="vip-btn" onclick="location.href='vip.php'">
                <i class="fas fa-crown text-gray-900 text-2xl"></i>
            </div>
            <span class="text-yellow-500 text-[9px] font-bold uppercase mt-1">VIP</span>
        </div>
        <div class="flex flex-col items-center gap-1 text-gray-500" onclick="location.href='refer.php'">
            <i class="far fa-question-circle text-lg"></i>
            <span class="text-[9px] font-bold uppercase">Refer</span>
        </div>
        <div class="flex flex-col items-center gap-1 text-gray-500" onclick="location.href='menu.php'">
            <i class="fas fa-bars text-lg"></i>
            <span class="text-[9px] font-bold uppercase">Menu</span>
        </div>
    </nav>

</body>
</html>