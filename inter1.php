<?php
session_start();
include 'config.php'; // আপনার ডাটাবেস কানেকশন ফাইল

// লগইন চেক - ইউজার লগইন না থাকলে সাইন-ইন পেজে পাঠিয়ে দিবে
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

$u_id = $_SESSION['user_id'];

// ইউজারের ব্যালেন্স এবং নাম ডাটাবেস থেকে নিয়ে আসা
$user_query = $conn->query("SELECT user_id, balance, user_name FROM users WHERE user_id = '$u_id'");
$user_data = $user_query->fetch_assoc();

$current_balance = $user_data['balance'];
$referral_id = $user_data['user_id'];
$user_name = $user_data['user_name'];

// ডাইনামিক রেফারেল লিঙ্ক তৈরি (আপনার ডোমেইন অনুযায়ী অটোমেটিক হবে)
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
$domain = $_SERVER['HTTP_HOST'];
$referral_link = $protocol . "://" . $domain . "/signup.php?ref=" . $referral_id;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Referral - Bekar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #050a18;
            color: white;
            font-family: sans-serif;
        }
        .container-box {
            background-color: #0f172a;
            border-radius: 30px;
            border: 1px solid #1e293b;
        }
        .referral-link-box {
            background-color: #070d19;
            border: 1px solid #1e293b;
        }
        .bottom-nav {
            background-color: #0f172a;
            border-top: 1px solid #1e293b;
        }
        .vip-btn {
            background: linear-gradient(180deg, #ffd700, #ff8c00);
            box-shadow: 0 0 15px rgba(255, 215, 0, 0.4);
        }
    </style>
</head>
<body class="pb-32">

    <header class="p-4 flex justify-between items-center">
        <div class="border border-pink-500 p-1 font-bold text-[10px] text-cyan-400 cursor-pointer" onclick="location.href='index.php'">Bekar</div>
        <div class="flex items-center gap-3">
            <div class="bg-[#0f172a] px-3 py-1 rounded-lg border border-gray-800 text-green-400 font-bold text-xs"><?php echo number_format($current_balance, 2); ?>৳</div>
            <div class="bg-cyan-900/30 p-2 rounded-lg border border-cyan-500/30 text-cyan-400 cursor-pointer" onclick="location.href='profile.php'">
                <i class="fas fa-user text-xs"></i>
            </div>
            <div class="bg-red-900/30 p-2 rounded-lg border border-red-500/30 text-red-500 cursor-pointer" onclick="location.href='logout.php'">
                <i class="fas fa-power-off text-xs"></i>
            </div>
        </div>
    </header>

    <main class="px-4 mt-4">
        
        <div class="container-box p-6 mb-6 flex items-start gap-4">
            <div class="w-12 h-12 bg-cyan-900/20 rounded-2xl flex items-center justify-center border border-cyan-500/20">
                <span class="text-2xl">👋</span>
            </div>
            <div>
                <h2 class="text-xl font-bold">Hello, <?php echo htmlspecialchars($user_name); ?></h2>
                <p class="text-cyan-400 text-xs font-bold uppercase mt-1">Exciting news for you!</p>
                <p class="text-gray-400 text-xs mt-3 leading-relaxed">
                    If someone subscribes using your referral link, you will earn a bonus of 2% of their subscription amount.
                </p>
            </div>
        </div>

        <div class="container-box p-8 text-center">
            <div class="flex justify-center mb-6">
                <div class="w-20 h-20 bg-cyan-900/20 rounded-full flex items-center justify-center border border-cyan-500/20">
                    <i class="fa-solid fa-link text-cyan-400 text-3xl"></i>
                </div>
            </div>

            <h3 class="text-white font-bold mb-6 tracking-wide">Your Referral Link</h3>

            <div class="referral-link-box w-full py-5 px-4 rounded-xl mb-6 truncate">
                <span id="refLink" class="text-cyan-400 text-xs font-medium"><?php echo $referral_link; ?></span>
            </div>

            <button onclick="copyRefLink()" class="w-full bg-cyan-400 hover:bg-cyan-500 text-black font-black py-4 rounded-2xl flex items-center justify-center gap-3 transition-all active:scale-95">
                <i class="fa-solid fa-copy"></i>
                <span class="uppercase text-xs tracking-widest">Copy Link</span>
            </button>
        </div>
    </main>

    <div class="text-center mt-12 opacity-30">
        <p class="text-[7px] font-bold uppercase tracking-tighter">© 2026 INVEST Bekar. ALL RIGHTS RESERVED. DEVELOPED BY SK SHOVON SHEIKH.</p>
    </div>

    <nav class="bottom-nav fixed bottom-0 left-0 w-full h-20 flex justify-around items-center px-4">
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='index.php'">
            <i class="fas fa-house text-lg"></i>
            <p class="text-[8px] font-bold uppercase mt-1">Home</p>
        </div>
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='claim.php'">
            <i class="fas fa-layer-group text-lg"></i>
            <p class="text-[8px] font-bold uppercase mt-1">Claim</p>
        </div>
        
        <div class="relative -top-6 flex flex-col items-center">
            <div class="vip-btn w-14 h-14 rounded-full flex items-center justify-center border-4 border-[#050a18] cursor-pointer" onclick="location.href='vip.php'">
                <i class="fas fa-crown text-black text-2xl"></i>
            </div>
            <span class="text-yellow-500 text-[8px] font-bold uppercase mt-1">VIP</span>
        </div>

        <div class="text-center text-cyan-400 cursor-pointer" onclick="location.href='inter1.php'">
            <i class="fas fa-circle-question text-lg"></i>
            <p class="text-[8px] font-bold uppercase mt-1">Refer</p>
        </div>
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='menu.php'">
            <i class="fas fa-bars text-lg"></i>
            <p class="text-[8px] font-bold uppercase mt-1">Menu</p>
        </div>
    </nav>

    <script>
        function copyRefLink() {
            const linkText = document.getElementById('refLink').innerText;
            // আধুনিক ব্রাউজারের জন্য কপি ফাংশন
            if (navigator.clipboard) {
                navigator.clipboard.writeText(linkText).then(() => {
                    alert("Referral link copied to clipboard!");
                }).catch(err => {
                    fallbackCopy(linkText);
                });
            } else {
                fallbackCopy(linkText);
            }
        }

        // কপি করার বিকল্প পদ্ধতি (যদি উপরেরটি ফেল করে)
        function fallbackCopy(text) {
            const textArea = document.createElement("textarea");
            textArea.value = text;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand("copy");
            document.body.removeChild(textArea);
            alert("Referral link copied!");
        }
    </script>

</body>
</html>

