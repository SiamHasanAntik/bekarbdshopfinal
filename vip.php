<?php
session_start();
include 'config.php'; // আপনার ডাটাবেস কানেকশন ফাইল

// লগইন চেক
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

$u_id = $_SESSION['user_id'];

// ইউজারের রিয়েল ডাটা ফেচ করা (নাম, ব্যালেন্স, আইডি)
// আপনার ডাটাবেস ইমেজ অনুযায়ী কলামগুলো ব্যবহার করা হয়েছে
$user_query = $conn->prepare("SELECT user_name, user_id, balance FROM users WHERE user_id = ?");
$user_query->bind_param("s", $u_id);
$user_query->execute();
$user_data = $user_query->get_result()->fetch_assoc();

$real_name = $user_data['user_name'] ?? "User Name";
$display_id = $user_data['user_id'] ?? "0";
$current_balance = $user_data['balance'] ?? 0.00;

// রেফারেল সংখ্যা গণনার স্যাম্পল লজিক (যদি আলাদা টেবিল থাকে)
$refer_count = 0; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VIP Levels - Bekar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #050a18; color: white; font-family: 'Segoe UI', sans-serif; }
        .glass-card { 
            background: linear-gradient(145deg, #0f172a, #111a2d);
            border: 1px solid #1e293b; 
            border-radius: 25px;
        }
        .vip-badge {
            background: #111a2d;
            border: 1px solid #1e293b;
            border-radius: 20px;
            padding: 15px;
        }
        .level-tag {
            background: #10b981;
            color: #064e3b;
            font-size: 10px;
            font-weight: 900;
            padding: 2px 12px;
            border-radius: 50px;
            text-transform: uppercase;
        }
        .invite-btn {
            background: #10b981;
            color: #064e3b;
            font-weight: 900;
            text-transform: uppercase;
            font-size: 11px;
            transition: 0.3s;
        }
        .invite-btn:active { transform: scale(0.98); }
        .bottom-nav { background-color: #0f172a; border-top: 1px solid #1e293b; }
        .main-vip-btn {
            background: linear-gradient(180deg, #facc15, #eab308);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: -30px;
            border: 4px solid #050a18;
            box-shadow: 0 0 20px rgba(234, 179, 8, 0.4);
        }
    </style>
</head>
<body class="pb-32 px-5">

    <div class="flex justify-between items-center py-5">
        <div class="border-2 border-pink-500 p-1 rounded-sm cursor-pointer" onclick="location.href='index.php'">
            <span class="text-cyan-400 font-bold text-[10px] uppercase">Bekar</span>
        </div>
        <div class="flex items-center gap-2">
             <div class="bg-[#0f172a] px-3 py-1.5 rounded-xl border border-gray-800 text-[11px] font-bold text-cyan-400 flex items-center gap-1">
                <i class="fas fa-wallet text-green-400"></i>
                <span><?php echo number_format($current_balance, 2); ?>৳</span>
             </div>
             <div class="bg-cyan-900/30 p-2 rounded-xl text-cyan-400 cursor-pointer border border-cyan-500/20" onclick="location.href='menu.php'">
                <i class="fas fa-user text-xs"></i>
             </div>
             <div class="bg-red-900/30 p-2 rounded-xl text-red-500 cursor-pointer border border-red-500/20" onclick="location.href='logout.php'">
                <i class="fas fa-power-off text-xs"></i>
             </div>
        </div>
    </div>

    <div class="glass-card p-8 mt-4 text-center relative overflow-hidden">
        <div class="absolute top-2 right-4 opacity-10 text-5xl font-black italic">VIP</div>
        <div class="flex justify-center mb-4">
            <div class="bg-yellow-500/10 p-4 rounded-full border border-yellow-500/20">
                <i class="fas fa-crown text-yellow-500 text-3xl"></i>
            </div>
        </div>
        <h2 class="text-xl font-black uppercase tracking-widest text-white italic mb-4">
            <?php echo htmlspecialchars($real_name); ?>
        </h2>
        
        <div class="flex justify-center gap-4">
            <div class="bg-[#050a18] border border-gray-800 rounded-xl px-5 py-2">
                <p class="text-[8px] text-gray-500 font-bold uppercase">Total Refer</p>
                <p class="text-green-400 font-black text-sm"><?php echo $refer_count; ?></p>
            </div>
            <div class="bg-[#050a18] border border-gray-800 rounded-xl px-5 py-2">
                <p class="text-[8px] text-gray-500 font-bold uppercase">User ID</p>
                <p class="text-white font-black text-sm"><?php echo $display_id; ?></p>
            </div>
        </div>
    </div>

    <div class="mt-8 space-y-5">
        <?php 
        // লেভেল ডাটা অ্যারে
        $levels = [
            ['lv' => 1, 'target' => 3, 'bonus' => 200],
            ['lv' => 2, 'target' => 6, 'bonus' => 400],
            ['lv' => 3, 'target' => 9, 'bonus' => 600],
            ['lv' => 4, 'target' => 12, 'bonus' => 800],
        ];

        foreach ($levels as $level): 
        ?>
        <div class="vip-badge">
            <div class="flex justify-between items-center mb-4">
                <span class="level-tag">Level <?php echo $level['lv']; ?></span>
                <span class="text-[10px] font-bold text-gray-500">0 / <?php echo $level['target']; ?></span>
            </div>
            
            <div class="bg-[#050a18] p-4 rounded-xl border border-gray-900 mb-4">
                <p class="text-[10px] text-gray-400 leading-relaxed">
                    এই রিওয়ার্ড পেতে আপনার রেফারেলকে কমপক্ষে <span class="text-green-400 font-bold">৳১,০০০</span> এর প্ল্যান কিনতে হবে। সফল হলে আপনি পাবেন <span class="text-yellow-500 font-bold">৳<?php echo $level['bonus']; ?></span> বোনাস।
                </p>
            </div>

            <button onclick="location.href='refer.php'" class="invite-btn w-full py-3 rounded-xl flex items-center justify-center gap-2">
                <i class="fas fa-users"></i>
                Invite Friends
            </button>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="text-center mt-12 opacity-40">
        <p class="text-[8px] font-bold uppercase">© 2026 INVEST Bekar. ALL RIGHTS RESERVED.</p>
        <div class="flex justify-center gap-3 mt-3 text-[9px] font-bold text-gray-500 uppercase">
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
        <div class="flex flex-col items-center gap-1 text-gray-500" onclick="location.href='claim.php'">
            <i class="fas fa-layer-group text-lg"></i>
            <span class="text-[9px] font-bold uppercase">Claim</span>
        </div>
        <div class="flex flex-col items-center">
            <div class="main-vip-btn" onclick="location.href='vip.php'">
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