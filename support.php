<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Support - Bekar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #050a18;
            color: white;
            font-family: 'Segoe UI', sans-serif;
        }
        .glass-card {
            background-color: #0f172a;
            border: 1px solid #1e293b;
            border-radius: 24px;
            transition: all 0.3s ease;
        }
        .glass-card:active {
            transform: scale(0.98);
            background-color: #162035;
        }
        .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        .bottom-nav {
            background-color: #0f172a;
            border-top: 1px solid #1e293b;
        }
        .vip-btn-outer {
            background: linear-gradient(180deg, #ffd700, #ff8c00);
            box-shadow: 0 0 15px rgba(255, 215, 0, 0.3);
        }
    </style>
</head>
<body class="pb-32">

    <header class="p-4 flex justify-between items-center bg-[#050a18] border-b border-gray-900/50">
        <div class="border border-pink-500 p-1 px-2 font-black text-cyan-400 text-[10px] italic cursor-pointer" onclick="location.href='index.php'">
            Bekar
        </div>
        <div class="flex gap-2">
            <div class="bg-[#0f172a] px-3 py-1.5 rounded-xl border border-gray-800 flex items-center gap-1">
                <i class="fa-solid fa-wallet text-green-400 text-[10px]"></i>
                <span class="text-green-400 font-bold text-xs">0.00৳</span>
            </div>
            <div class="bg-cyan-900/30 p-2 px-3 rounded-xl border border-cyan-500/20 text-cyan-400 cursor-pointer" onclick="location.href='profile.php'">
                <i class="fas fa-user text-xs"></i>
            </div>
            <div class="bg-red-900/20 p-2 px-3 rounded-xl border border-red-500/20 text-red-500 cursor-pointer" onclick="location.href='logout.php'">
                <i class="fas fa-power-off text-xs"></i>
            </div>
        </div>
    </header>

    <main class="px-6 mt-8">
        <div class="flex justify-center mb-6">
            <div class="w-24 h-24 bg-[#0d1e31] border border-cyan-900/30 rounded-3xl flex items-center justify-center shadow-lg shadow-cyan-500/5">
                <i class="fa-solid fa-headset text-cyan-400 text-4xl"></i>
            </div>
        </div>

        <div class="text-center mb-10">
            <h1 class="text-2xl font-black uppercase tracking-tight">Customer Support</h1>
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mt-1">We are here to help you 24/7</p>
        </div>

        <div class="space-y-4">
            <div class="glass-card p-4 flex items-center justify-between cursor-pointer" onclick="window.open('https://t.me/yourchannel', '_blank')">
                <div class="flex items-center gap-4">
                    <div class="icon-box bg-cyan-900/20 border border-cyan-500/20 text-cyan-400">
                        <i class="fa-brands fa-telegram"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black uppercase tracking-wide">Telegram Channel</h3>
                        <p class="text-[9px] font-bold text-gray-500 uppercase">Join for latest updates</p>
                    </div>
                </div>
                <i class="fas fa-chevron-right text-gray-700 text-xs"></i>
            </div>

            <div class="glass-card p-4 flex items-center justify-between cursor-pointer" onclick="window.open('https://wa.me/yournumber', '_blank')">
                <div class="flex items-center gap-4">
                    <div class="icon-box bg-green-900/10 border border-green-500/10 text-green-500">
                        <i class="fa-brands fa-whatsapp"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black uppercase tracking-wide">WhatsApp Support</h3>
                        <p class="text-[9px] font-bold text-gray-500 uppercase">Chat with our agent</p>
                    </div>
                </div>
                <i class="fas fa-chevron-right text-gray-700 text-xs"></i>
            </div>

            <div class="glass-card p-4 flex items-center justify-between cursor-pointer" onclick="location.href='mailto:support@Bekar.com'">
                <div class="flex items-center gap-4">
                    <div class="icon-box bg-red-900/10 border border-red-500/10 text-red-500">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black uppercase tracking-wide">Official Email</h3>
                        <p class="text-[9px] font-bold text-gray-500 uppercase">Send us your queries</p>
                    </div>
                </div>
                <i class="fas fa-chevron-right text-gray-700 text-xs"></i>
            </div>
        </div>

        <div class="mt-12 p-6 rounded-3xl border border-dashed border-gray-800 bg-[#0f172a]/30 text-center">
            <p class="text-[11px] text-gray-400 leading-relaxed font-medium">
                আমাদের সাপোর্ট টিম সাধারণত ১-২ ঘণ্টার মধ্যে উত্তর দিয়ে থাকে। জরুরি প্রয়োজনে আমাদের টেলিগ্রাম গ্রুপে যুক্ত হন।
            </p>
        </div>
    </main>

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
            <div class="vip-btn-outer w-14 h-14 rounded-full flex items-center justify-center border-[4px] border-[#050a18]">
                <i class="fas fa-crown text-[#050a18] text-2xl"></i>
            </div>
            <span class="text-yellow-500 text-[9px] font-bold uppercase mt-1">VIP</span>
        </div>
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='refer.php'">
            <i class="fas fa-circle-info text-lg"></i>
            <p class="text-[9px] font-bold uppercase mt-1">Refer</p>
        </div>
        <div class="text-center text-cyan-400 cursor-pointer" onclick="location.href='support.php'">
            <i class="fas fa-bars text-lg"></i>
            <p class="text-[9px] font-bold uppercase mt-1">Menu</p>
        </div>
    </nav>

</body>
</html>