<?php
// ১. সেশন এবং ডাটাবেস কানেকশন
session_start();
include 'config.php'; 

// ২. লগইন চেক
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

$u_id = $_SESSION['user_id'];

// ৩. ডাটাবেস থেকে রিয়েল ব্যালেন্স সংগ্রহ
$user_query = $conn->query("SELECT balance FROM users WHERE user_id = '$u_id'");
$user_data = ($user_query) ? $user_query->fetch_assoc() : null;
$current_balance = $user_data['balance'] ?? 0.00;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions - Bekar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #050a18; color: white; font-family: 'Segoe UI', sans-serif; }
        .glass-card { 
            background-color: #0f172a; 
            border: 1px solid #1e293b; 
            border-radius: 40px;
            padding: 40px 30px;
        }
        .icon-box {
            background-color: #111a2d;
            border-radius: 20px;
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
        }
        .bottom-nav { background-color: #0f172a; border-top: 1px solid #1e293b; }
    </style>
</head>
<body class="pb-32 px-5">

    <div class="flex justify-between items-center py-5">
        <div class="border-2 border-pink-500 p-1 rounded-sm cursor-pointer" onclick="location.href='index.php'">
            <span class="text-cyan-400 font-bold text-xs uppercase">Bekar</span>
        </div>
        <div class="flex items-center gap-3">
             <div class="bg-[#0f172a] px-3 py-1.5 rounded-lg border border-gray-800 text-xs font-bold text-cyan-400 tracking-tighter">
                <?php echo number_format($current_balance, 2); ?>৳
             </div>
             
             <div class="bg-cyan-900/30 p-2 rounded-lg text-cyan-400 cursor-pointer" onclick="location.href='menu.php'">
                <i class="fas fa-user text-xs"></i>
             </div>
             
             <div class="bg-red-900/30 p-2 rounded-lg text-red-500 cursor-pointer" onclick="location.href='logout.php'">
                <i class="fas fa-power-off text-xs"></i>
             </div>
        </div>
    </div>

    <div class="glass-card mt-10 shadow-2xl">
        <div class="icon-box border border-yellow-500/20">
            <i class="fas fa-file-lines text-yellow-500 text-3xl"></i>
        </div>

        <h1 class="text-2xl font-black uppercase tracking-wider mb-8">Terms & Conditions</h1>
        
        <div class="space-y-8">
            <div class="text-[13px] leading-relaxed">
                <h3 class="font-bold text-white mb-2">১. একাউন্ট নিয়মাবলী:</h3>
                <p class="text-gray-400">একজন ইউজার শুধুমাত্র একটি একাউন্ট ব্যবহার করতে পারবেন। মাল্টিপল একাউন্ট ধরা পড়লে একাউন্ট ব্যান করা হবে।</p>
            </div>

            <div class="text-[13px] leading-relaxed">
                <h3 class="font-bold text-white mb-2">২. ইনভেস্টমেন্ট রিস্ক:</h3>
                <p class="text-gray-400">যেকোনো বিনিয়োগে লাভ এবং লস হতে পারে। বিনিয়োগ করার আগে অবশ্যই নিজ দায়িত্বে বুঝে শুনে বিনিয়োগ করবেন।</p>
            </div>

            <div class="text-[13px] leading-relaxed">
                <h3 class="font-bold text-white mb-2">৩. উইথড্র সিস্টেম:</h3>
                <p class="text-gray-400">পেমেন্ট রিকোয়েস্ট করার ২৪-৪৮ ঘণ্টার মধ্যে আপনার ওয়ালেটে টাকা পৌঁছে যাবে। তবে টেকনিক্যাল কারণে দেরি হতে পারে।</p>
            </div>
        </div>
    </div>

    <div class="text-center mt-20 opacity-40">
        <p class="text-[10px] font-bold uppercase tracking-widest">© 2026 INVEST Bekar. ALL RIGHTS RESERVED.</p>
        <div class="flex justify-center gap-4 mt-4 text-[9px] font-black text-gray-500 uppercase">
            <a href="privacy.php">Privacy Policy</a>
            <span>•</span>
            <a href="terms.php" class="text-cyan-400">Terms of Service</a>
            <span>•</span>
            <a href="about.php">About Us</a>
        </div>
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
            <div class="bg-gradient-to-b from-yellow-400 to-orange-500 w-14 h-14 rounded-full flex items-center justify-center border-[4px] border-[#050a18]">
                <i class="fas fa-crown text-[#050a18] text-2xl"></i>
            </div>
            <span class="text-yellow-500 text-[9px] font-bold mt-1 uppercase">VIP</span>
        </div>
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='inter1.php'">
            <i class="fas fa-circle-notch text-lg"></i>
            <p class="text-[9px] font-bold mt-1 uppercase">Refer</p>
        </div>
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='menu.php'">
            <i class="fas fa-bars text-lg"></i>
            <p class="text-[9px] font-bold mt-1 uppercase">Menu</p>
        </div>
    </nav>

</body>
</html>