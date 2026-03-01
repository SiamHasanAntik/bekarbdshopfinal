<?php
// ১. সেশন এবং ডাটাবেস কানেকশন
session_start();
include 'config.php'; 

// ২. লগইন চেক (ইউজার লগইন না থাকলে সাইন-ইন পেজে পাঠাবে)
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

$u_id = $_SESSION['user_id'];

// ৩. ডাটাবেস থেকে ইউজারের বর্তমান ব্যালেন্স আনা
$user_query = $conn->query("SELECT balance FROM users WHERE user_id = '$u_id'");
$user_data = $user_query->fetch_assoc();
$current_balance = $user_data['balance'] ?? 0.00; // যদি ব্যালেন্স না থাকে তবে ০ দেখাবে
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - Bekar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #050a18; color: white; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; }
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
            <div class="bg-[#0f172a] px-3 py-1.5 rounded-lg flex items-center gap-2 border border-gray-800">
                <i class="fas fa-wallet text-cyan-400 text-xs"></i>
                <span class="text-xs font-bold text-cyan-400"><?php echo number_format($current_balance, 2); ?>৳</span>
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
        <div class="icon-box border border-cyan-500/20">
            <i class="fas fa-user-shield text-cyan-400 text-3xl"></i>
        </div>

        <h1 class="text-2xl font-black uppercase tracking-wider mb-5">Privacy Policy</h1>
        
        <p class="text-[13px] text-gray-300 leading-relaxed mb-6">
            আপনার ব্যক্তিগত তথ্যের নিরাপত্তা আমাদের কাছে অত্যন্ত গুরুত্বপূর্ণ। আমরা কীভাবে আপনার তথ্য সংগ্রহ এবং ব্যবহার করি তা নিচে দেওয়া হলো:
        </p>

        <ul class="space-y-4 text-[13px] text-gray-400">
            <li class="flex gap-2">
                <span class="text-cyan-500">•</span>
                <p>আমরা আপনার নাম, ফোন নম্বর এবং ওয়ালেট এড্রেস শুধুমাত্র পেমেন্ট এবং অ্যাকাউন্ট ভেরিফিকেশনের জন্য সংগ্রহ করি।</p>
            </li>
            <li class="flex gap-2">
                <span class="text-cyan-500">•</span>
                <p>আপনার পাসওয়ার্ড আমাদের সার্ভারে এনক্রিপ্টেড অবস্থায় থাকে, যা অন্য কেউ দেখতে পায় না।</p>
            </li>
            <li class="flex gap-2">
                <span class="text-cyan-500">•</span>
                <p>আমরা কখনোই আপনার তথ্য কোনো তৃতীয় পক্ষের কাছে বিক্রি করি না।</p>
            </li>
        </ul>
    </div>

    <div class="text-center mt-20 opacity-60">
        <p class="text-[10px] font-bold uppercase tracking-widest">© 2026 INVEST Bekar. ALL RIGHTS RESERVED.</p>
        <div class="flex justify-center gap-4 mt-4 text-[9px] font-black text-gray-500 uppercase">
            <a href="privacy.php" class="text-cyan-400">Privacy Policy</a>
            <span>•</span>
            <a href="terms.php">Terms of Service</a>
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
            <div class="bg-gradient-to-b from-yellow-400 to-orange-500 w-14 h-14 rounded-full flex items-center justify-center border-[4px] border-[#050a18] shadow-lg">
                <i class="fas fa-crown text-[#050a18] text-2xl"></i>
            </div>
            <span class="text-yellow-500 text-[9px] font-bold mt-1 uppercase">VIP</span>
        </div>
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='refer.php'">
            <i class="fas fa-circle-question text-lg"></i>
            <p class="text-[9px] font-bold mt-1 uppercase">Refer</p>
        </div>
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='menu.php'">
            <i class="fas fa-bars text-lg"></i>
            <p class="text-[9px] font-bold mt-1 uppercase">Menu</p>
        </div>
    </nav>

</body>
</html>