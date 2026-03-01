<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Referral Report - Bekar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #050a18;
            color: white;
            font-family: 'Segoe UI', sans-serif;
        }
        .main-container {
            background-color: #0f172a;
            border-radius: 24px;
            border: 1px solid #1e293b;
        }
        .stat-card {
            background-color: #161e2e;
            border-radius: 20px;
            border: 1px solid #1e293b;
        }
        .bottom-nav {
            background-color: #0f172a;
            border-top: 1px solid #1e293b;
        }
        .vip-outer {
            background: linear-gradient(180deg, #ffd700, #ff8c00);
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.3);
        }
        /* Custom scrollbar for clean look */
        ::-webkit-scrollbar { width: 0px; }
    </style>
</head>
<body class="pb-32">

    <header class="p-4 flex justify-between items-center bg-[#050a18]">
        <div class="border border-pink-500 p-1 flex items-center justify-center cursor-pointer" onclick="location.href='index.php'">
            <span class="text-[10px] font-bold text-cyan-400 px-1 italic">Bekar</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="bg-[#0f172a] px-3 py-1.5 rounded-lg border border-gray-800 flex items-center gap-1">
                <i class="fa-solid fa-wallet text-green-400 text-[10px]"></i>
                <span class="text-green-400 font-bold text-xs">0.00৳</span>
            </div>
            <div class="bg-cyan-900/30 p-2 rounded-lg border border-cyan-500/20 text-cyan-400 cursor-pointer" onclick="location.href='profile.php'">
                <i class="fas fa-user text-xs"></i>
            </div>
            <div class="bg-red-900/20 p-2 rounded-lg border border-red-500/20 text-red-500 cursor-pointer" onclick="location.href='logout.php'">
                <i class="fas fa-power-off text-xs"></i>
            </div>
        </div>
    </header>

    <main class="px-4 mt-2 space-y-6">
        
        <div class="main-container p-6">
            <div class="flex justify-between items-center mb-6 px-2">
                <h2 class="text-sm font-black uppercase tracking-widest text-white">Referral Report</h2>
                <div class="w-8 h-8 bg-cyan-900/20 border border-cyan-500/20 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-chart-line text-cyan-400 text-xs"></i>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="stat-card p-5">
                    <p class="text-[9px] font-bold text-gray-500 uppercase tracking-widest mb-3">Total Refer</p>
                    <h3 class="text-2xl font-black italic">0</h3>
                </div>
                <div class="stat-card p-5">
                    <p class="text-[9px] font-bold text-cyan-500 uppercase tracking-widest mb-3">Commission</p>
                    <h3 class="text-2xl font-black italic">0.00৳</h3>
                </div>
            </div>
        </div>

        <div>
            <div class="flex justify-between items-center px-2 mb-4">
                <h3 class="text-[10px] font-black uppercase tracking-widest text-gray-400">Team Details</h3>
                <span class="text-[9px] font-bold text-gray-600 uppercase">Sort: Newest</span>
            </div>

            <div class="main-container py-20 flex flex-col items-center justify-center">
                <div class="w-16 h-16 bg-gray-800/20 rounded-full flex items-center justify-center mb-6">
                    <i class="fa-solid fa-users-slash text-gray-700 text-2xl"></i>
                </div>
                <p class="text-[10px] font-black uppercase tracking-widest text-gray-600 mb-4">No Referrals Found</p>
                <a href="refer.php" class="text-cyan-500 text-[10px] font-bold uppercase underline tracking-tighter decoration-2 underline-offset-4">Invite Friends Now</a>
            </div>
        </div>

    </main>

    <div class="text-center mt-10 opacity-30 px-6">
        <p class="text-[7px] font-bold uppercase tracking-tighter">© 2026 INVEST Bekar. ALL RIGHTS RESERVED. DEVELOPED BY SK SHOVON SHEIKH.</p>
        <div class="flex justify-center gap-4 mt-3 text-[8px] font-bold uppercase tracking-widest">
            <span>Privacy Policy</span>
            <span class="text-gray-600">•</span>
            <span>Terms of Service</span>
            <span class="text-gray-600">•</span>
            <span>About Us</span>
        </div>
    </div>

    <nav class="bottom-nav fixed bottom-0 left-0 w-full h-20 flex justify-around items-center px-4 z-50">
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='index.php'">
            <i class="fas fa-house text-lg"></i>
            <p class="text-[9px] font-bold uppercase mt-1">Home</p>
        </div>
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='claim.php'">
            <i class="fas fa-layer-group text-lg"></i>
            <p class="text-[9px] font-bold uppercase mt-1">Claim</p>
        </div>
        
        <div class="relative -top-6 flex flex-col items-center cursor-pointer" onclick="location.href='vip.php'">
            <div class="vip-outer w-14 h-14 rounded-full flex items-center justify-center border-[4px] border-[#050a18]">
                <i class="fas fa-crown text-[#050a18] text-2xl"></i>
            </div>
            <span class="text-yellow-500 text-[9px] font-bold uppercase mt-1">VIP</span>
        </div>

        <div class="text-center text-cyan-400 cursor-pointer" onclick="location.href='refer.php'">
            <div class="relative inline-block">
                <i class="fas fa-circle-info text-lg"></i>
                <div class="absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full border-2 border-[#0f172a]"></div>
            </div>
            <p class="text-[9px] font-bold uppercase mt-1">Refer</p>
        </div>
        
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='menu.php'">
            <i class="fas fa-bars text-lg"></i>
            <p class="text-[9px] font-bold uppercase mt-1">Menu</p>
        </div>
    </nav>

</body>
</html>