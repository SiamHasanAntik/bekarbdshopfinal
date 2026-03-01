<?php
session_start();
include 'config.php'; // Database connection

// Login check
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

$u_id = $_SESSION['user_id'];

// 1. Fetch User Data
$user_query = $conn->query("SELECT balance FROM users WHERE user_id = '$u_id'");
$user_data = $user_query->fetch_assoc();
$current_balance = $user_data['balance'];

// 2. Handle Purchase Request (POST)
if (isset($_POST['buy_plan'])) {
    $plan_name = mysqli_real_escape_string($conn, $_POST['plan_name']);
    $price = floatval($_POST['price']);
    $daily_bonus = floatval($_POST['daily_bonus']);
    $duration = 30; // 30 Days

    if ($current_balance >= $price) {
        $conn->begin_transaction();
        try {
            // ব্যালেন্স কমানো
            $conn->query("UPDATE users SET balance = balance - $price WHERE user_id = '$u_id'");
            
            // ইনভেস্টমেন্ট টেবিলে রেকর্ড রাখা (যদি টেবিল না থাকে তবে তৈরি করে নিন)
            $conn->query("INSERT INTO user_plans (user_id, plan_name, price, daily_bonus, remaining_days, status) 
                          VALUES ('$u_id', '$plan_name', '$price', '$daily_bonus', '$duration', 'Active')");

            $conn->commit();
            echo "<script>alert('Purchase Successful!'); window.location.href='plan.php';</script>";
        } catch (Exception $e) {
            $conn->rollback();
            echo "<script>alert('Error occurred. Try again.');</script>";
        }
    } else {
        echo "<script>alert('Insufficient Balance!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Investment Plans - Bekar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #050a18; color: white; font-family: 'Segoe UI', sans-serif; }
        .plan-card { background-color: #0f172a; border-radius: 30px; border: 1px solid #1e293b; overflow: hidden; }
        .vip-badge { background: #1299b8; border-radius: 8px; font-size: 10px; font-weight: 900; padding: 4px 12px; }
        .bottom-nav { background-color: #0f172a; border-top: 1px solid #1e293b; }
        .vip-btn-main { background: linear-gradient(180deg, #ffd700, #ff8c00); box-shadow: 0 0 20px rgba(255, 215, 0, 0.4); }
        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.85); z-index: 100; align-items: center; justify-content: center; padding: 20px; }
        .modal-box { background: #111a2d; width: 100%; max-width: 320px; border-radius: 24px; padding: 30px 20px; border: 1px solid #1e293b; text-align: center; }
        .icon-circle { width: 60px; height: 60px; background: rgba(6, 182, 212, 0.1); border: 1px solid rgba(6, 182, 212, 0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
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

    <div class="text-center mt-6 mb-8">
        <h1 class="text-xl font-black uppercase tracking-tighter">Investment Plans</h1>
        <p class="text-[9px] font-bold text-gray-500 uppercase tracking-widest mt-1">Choose your best option</p>
    </div>

    <main class="px-5 space-y-8">
        <div class="plan-card p-4">
            <div class="relative w-full h-44 rounded-2xl overflow-hidden mb-5">
                <img src="img/stacks-gold-coins-with-growing-plant-it_1150-18456 (1).avif" alt="VIP 1" class="w-full h-full object-cover">
                <div class="absolute top-3 left-3">
                    <span class="vip-badge uppercase">VIP 1</span>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-y-4 px-2 mb-6">
                <div>
                    <h4 class="text-cyan-400 text-lg font-black italic">৳500</h4>
                    <p class="text-[8px] font-bold text-gray-500 uppercase tracking-widest">Price</p>
                </div>
                <div class="text-right">
                    <h4 class="text-green-400 text-lg font-black italic">৳25</h4>
                    <p class="text-[8px] font-bold text-gray-500 uppercase tracking-widest">Daily Bonus</p>
                </div>
                <div>
                    <h4 class="text-yellow-500 text-lg font-black italic">৳750</h4>
                    <p class="text-[8px] font-bold text-gray-500 uppercase tracking-widest">Total Profit</p>
                </div>
                <div class="text-right">
                    <h4 class="text-white text-lg font-black italic">30 Days</h4>
                    <p class="text-[8px] font-bold text-gray-500 uppercase tracking-widest">Validity</p>
                </div>
            </div>
            <button onclick="openConfirmModal('VIP 1', 500, 25, '30 DAYS')" class="w-full bg-[#1bc5e6] hover:bg-[#18b1cf] text-black font-black py-4 rounded-2xl uppercase text-[11px] tracking-[0.2em] shadow-lg shadow-cyan-500/10 active:scale-95 transition-all">
                Buy Plan Now
            </button>
        </div>

        <div class="plan-card p-4">
            <div class="relative w-full h-44 rounded-2xl overflow-hidden mb-5">
                <img src="img/stacks-gold-coins-with-growing-plant-it_1150-18456 (1).avif" alt="VIP 2" class="w-full h-full object-cover">
                <div class="absolute top-3 left-3">
                    <span class="vip-badge uppercase">VIP 2</span>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-y-4 px-2 mb-6">
                <div>
                    <h4 class="text-cyan-400 text-lg font-black italic">৳1,000</h4>
                    <p class="text-[8px] font-bold text-gray-500 uppercase tracking-widest">Price</p>
                </div>
                <div class="text-right">
                    <h4 class="text-green-400 text-lg font-black italic">৳55</h4>
                    <p class="text-[8px] font-bold text-gray-500 uppercase tracking-widest">Daily Bonus</p>
                </div>
                <div>
                    <h4 class="text-yellow-500 text-lg font-black italic">৳1,650</h4>
                    <p class="text-[8px] font-bold text-gray-500 uppercase tracking-widest">Total Profit</p>
                </div>
                <div class="text-right">
                    <h4 class="text-white text-lg font-black italic">30 Days</h4>
                    <p class="text-[8px] font-bold text-gray-500 uppercase tracking-widest">Validity</p>
                </div>
            </div>
            <button onclick="openConfirmModal('VIP 2', 1000, 55, '30 DAYS')" class="w-full bg-[#1bc5e6] hover:bg-[#18b1cf] text-black font-black py-4 rounded-2xl uppercase text-[11px] tracking-[0.2em] shadow-lg shadow-cyan-500/10 active:scale-95 transition-all">
                Buy Plan Now
            </button>
        </div>
    </main>

    <form id="purchaseForm" method="POST" style="display:none;">
        <input type="hidden" name="plan_name" id="form-plan">
        <input type="hidden" name="price" id="form-price">
        <input type="hidden" name="daily_bonus" id="form-daily">
        <input type="hidden" name="buy_plan" value="1">
    </form>

    <div id="confirmModal" class="modal-overlay">
        <div class="modal-box shadow-2xl">
            <div class="icon-circle">
                <i class="fas fa-shopping-basket text-cyan-400 text-2xl"></i>
            </div>
            <h2 class="text-white text-xl font-black mb-6 tracking-tight">Confirm Purchase</h2>
            <div class="space-y-2 mb-8 px-2">
                <div class="flex justify-between text-[10px] font-black uppercase tracking-widest">
                    <span class="text-gray-500">Plan:</span>
                    <span id="modal-plan" class="text-white"></span>
                </div>
                <div class="flex justify-between text-[10px] font-black uppercase tracking-widest">
                    <span class="text-gray-500">Price:</span>
                    <span id="modal-price" class="text-cyan-400"></span>
                </div>
                <div class="flex justify-between text-[10px] font-black uppercase tracking-widest">
                    <span class="text-gray-500">Daily:</span>
                    <span id="modal-daily" class="text-green-400"></span>
                </div>
                <div class="flex justify-between text-[10px] font-black uppercase tracking-widest">
                    <span class="text-gray-500">Duration:</span>
                    <span id="modal-duration" class="text-white"></span>
                </div>
            </div>
            <div class="flex gap-4">
                <button onclick="closeModals()" class="flex-1 bg-[#1e293b] text-gray-400 py-4 rounded-xl font-black uppercase text-[10px] tracking-widest">Cancel</button>
                <button onclick="processPurchase()" class="flex-1 bg-[#0891b2] text-white py-4 rounded-xl font-black uppercase text-[10px] tracking-widest">Confirm</button>
            </div>
        </div>
    </div>

    <div id="errorModal" class="modal-overlay">
        <div class="modal-box max-w-[280px] shadow-2xl">
            <h2 class="text-white text-xl font-black mb-2 tracking-tight">Error</h2>
            <p class="text-gray-400 text-xs font-bold mb-8 uppercase tracking-widest">Insufficient balance!</p>
            <button onclick="closeModals()" class="w-full bg-[#0891b2] text-white py-4 rounded-xl font-black uppercase text-[10px] tracking-widest">Close</button>
        </div>
    </div>

    <footer class="text-center mt-12 opacity-30 px-6">
        <p class="text-[7px] font-bold uppercase tracking-tighter">© 2026 INVEST Bekar. ALL RIGHTS RESERVED. DEVELOPED BY SK SHOVON SHEIKH.</p>
    </footer>

    <nav class="bottom-nav fixed bottom-0 left-0 w-full h-20 flex justify-around items-center px-4 z-50">
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='index.php'">
            <i class="fas fa-house text-lg"></i>
            <p class="text-[9px] font-bold uppercase mt-1">Home</p>
        </div>
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='claim.php'">
            <i class="fas fa-layer-group text-lg"></i>
            <p class="text-[9px] font-bold uppercase mt-1">Claim</p>
        </div>
        <div class="relative -top-6 flex flex-col items-center">
            <div class="vip-btn-main w-14 h-14 rounded-full flex items-center justify-center border-[4px] border-[#050a18] cursor-pointer" onclick="location.href='vip.php'">
                <i class="fas fa-crown text-[#050a18] text-2xl"></i>
            </div>
            <span class="text-yellow-500 text-[9px] font-bold uppercase mt-1">VIP</span>
        </div>
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='refer.php'">
            <i class="fas fa-circle-question text-lg"></i>
            <p class="text-[9px] font-bold uppercase mt-1">Refer</p>
        </div>
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='menu.php'">
            <i class="fas fa-bars text-lg"></i>
            <p class="text-[9px] font-bold uppercase mt-1">Menu</p>
        </div>
    </nav>

    <script>
        let currentPrice = 0;
        let currentPlan = "";
        let currentDaily = 0;
        let userBalance = <?php echo $current_balance; ?>;

        function openConfirmModal(plan, price, daily, duration) {
            currentPrice = parseFloat(price);
            currentPlan = plan;
            currentDaily = daily;
            document.getElementById('modal-plan').innerText = plan;
            document.getElementById('modal-price').innerText = '৳' + price;
            document.getElementById('modal-daily').innerText = '৳' + daily;
            document.getElementById('modal-duration').innerText = duration;
            document.getElementById('confirmModal').style.display = 'flex';
        }

        function closeModals() {
            document.getElementById('confirmModal').style.display = 'none';
            document.getElementById('errorModal').style.display = 'none';
        }

        function processPurchase() {
            if (userBalance < currentPrice) {
                document.getElementById('confirmModal').style.display = 'none';
                document.getElementById('errorModal').style.display = 'flex';
            } else {
                // ফর্ম ফিল করা এবং সাবমিট করা
                document.getElementById('form-plan').value = currentPlan;
                document.getElementById('form-price').value = currentPrice;
                document.getElementById('form-daily').value = currentDaily;
                document.getElementById('purchaseForm').submit();
            }
        }

        window.onclick = function(event) {
            if (event.target.classList.contains('modal-overlay')) {
                closeModals();
            }
        }
    </script>
</body>
</html>