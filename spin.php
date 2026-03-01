<?php
session_start();
include 'config.php'; // Database connection

// Login Check
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

$u_id = $_SESSION['user_id'];
$spin_cost = 100.00;

// User er current data fetch kora
$query = $conn->query("SELECT balance FROM users WHERE user_id = '$u_id'");
$user_data = $query->fetch_assoc();
$user_balance = $user_data['balance'];

// Spin Result Processing (AJAX request handle kora)
if (isset($_POST['spin_done'])) {
    $win_prize = floatval($_POST['win_amount']); // JS theke asha prize value
    
    // Check balance again for security
    if ($user_balance >= $spin_cost) {
        // Calculation: Purono balance - 100 + Jit-taka
        $new_balance = ($user_balance - $spin_cost) + $win_prize;
        
        $update = $conn->query("UPDATE users SET balance = '$new_balance' WHERE user_id = '$u_id'");
        
        if ($update) {
            echo json_encode(['status' => 'success', 'new_balance' => number_format($new_balance, 2)]);
        }
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lucky Spin - Bekar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #050a18; color: white; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; }
        .glass-card { background: #0f172a; border: 1px solid #1e293b; border-radius: 20px; }
        .vip-btn { background: linear-gradient(180deg, #ffd700, #ff8c00); border: 4px solid #050a18; box-shadow: 0 4px 15px rgba(255, 140, 0, 0.4); }
        .wheel-container { position: relative; width: 340px; height: 340px; margin: 40px auto; }
        #canvas { width: 100%; height: 100%; transition: transform 5s cubic-bezier(0.15, 0, 0.15, 1); }
        .pointer { position: absolute; top: -15px; left: 50%; transform: translateX(-50%); width: 0; height: 0; border-left: 20px solid transparent; border-right: 20px solid transparent; border-top: 35px solid #ff4d4d; z-index: 50; filter: drop-shadow(0 5px 5px rgba(0,0,0,0.5)); }
        .center-dot { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 50px; height: 50px; background: white; border-radius: 50%; border: 5px solid #facc15; box-shadow: 0 0 20px rgba(255,255,255,0.8); z-index: 40; }
        .spin-btn { background: #4b5563; border-radius: 18px; font-weight: 900; transition: 0.3s; }
        .spin-btn:active { transform: scale(0.95); background: #374151; }
        .btn-disabled { opacity: 0.5; cursor: not-allowed; background: #1f2937 !important; }
    </style>
</head>
<body class="pb-32">

    <header class="p-4 flex justify-between items-center bg-[#050a18] border-b border-gray-900">
        <div class="border border-pink-500 p-1 px-2 font-black text-cyan-400 text-[10px] italic cursor-pointer" onclick="location.href='index.php'">Bekar</div>
        <div class="flex gap-2">
            <div class="bg-[#0f172a] px-3 py-1.5 rounded-xl border border-gray-800 flex items-center gap-1">
                <i class="fa-solid fa-wallet text-green-400 text-[10px]"></i>
                <span id="header-balance" class="text-green-400 font-bold text-xs"><?php echo number_format($user_balance, 2); ?>৳</span>
            </div>
            <div class="bg-cyan-900/30 p-2 px-3 rounded-xl border border-cyan-500/20 text-cyan-400 cursor-pointer" onclick="location.href='index.php'"><i class="fas fa-user"></i></div>
            <div class="bg-red-900/20 p-2 px-3 rounded-xl border border-red-500/20 text-red-500 cursor-pointer" onclick="location.href='index.php?logout=true'"><i class="fas fa-power-off"></i></div>
        </div>
    </header>

    <div class="text-center mt-8">
        <h1 class="text-3xl font-black italic tracking-tighter uppercase">Lucky Spin</h1>
        <p class="text-[10px] font-bold text-gray-500 tracking-[0.3em] mt-1 uppercase">Test your luck to win prizes</p>
    </div>

    <div class="wheel-container">
        <div class="pointer"></div>
        <div class="center-dot"></div>
        <canvas id="canvas" width="500" height="500"></canvas>
    </div>

    <div class="px-8 mt-10 space-y-4">
        <button id="spinBtn" onclick="spin()" 
            class="spin-btn w-full py-6 text-white text-sm tracking-widest uppercase <?php echo ($user_balance < $spin_cost) ? 'btn-disabled' : ''; ?>"
            <?php echo ($user_balance < $spin_cost) ? 'disabled' : ''; ?>>
            <?php echo ($user_balance < $spin_cost) ? 'Insufficient Balance' : 'Spin Now (100 ৳)'; ?>
        </button>

        <div class="glass-card p-6 text-center">
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1">Available Balance</p>
            <h2 id="card-balance" class="text-2xl font-black italic">৳<?php echo number_format($user_balance, 2); ?></h2>
        </div>
    </div>

    <nav class="fixed bottom-0 left-0 w-full h-20 bg-[#0f172a] border-t border-gray-800 flex justify-around items-center z-50">
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='index.php'"><i class="fas fa-home text-lg"></i><p class="text-[9px] font-bold mt-1">HOME</p></div>
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='index.php'"><i class="fas fa-layer-group text-lg"></i><p class="text-[9px] font-bold mt-1">CLAIM</p></div>
        <div class="relative -top-6 cursor-pointer" onclick="location.href='vip.php'">
            <div class="vip-btn w-14 h-14 rounded-full flex items-center justify-center">
                <i class="fas fa-crown text-[#050a18] text-2xl"></i>
            </div>
            <p class="text-yellow-500 text-[9px] font-bold text-center mt-1">VIP</p>
        </div>
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='index.php'"><i class="fas fa-circle-question text-lg"></i><p class="text-[9px] font-bold mt-1">REFER</p></div>
        <div class="text-center text-gray-500 cursor-pointer" onclick="location.href='menu.php'"><i class="fas fa-bars text-lg"></i><p class="text-[9px] font-bold mt-1">MENU</p></div>
    </nav>

    <script>
        const canvas = document.getElementById('canvas');
        const ctx = canvas.getContext('2d');
        
        const prizes = ["LAPTOP", "200", "500", "40", "WATCH", "10", "50", "100"];
        const prizeValues = [0, 200, 500, 40, 0, 10, 50, 100]; 
        const colors = ["#115e59", "#991b1b", "#0f172a", "#ca8a04", "#115e59", "#991b1b", "#0f172a", "#115e59"];
        
        function drawWheel() {
            const centerX = canvas.width / 2;
            const centerY = canvas.height / 2;
            const radius = canvas.width / 2;
            const sliceAngle = (2 * Math.PI) / prizes.length;

            ctx.clearRect(0, 0, canvas.width, canvas.height);

            for (let i = 0; i < prizes.length; i++) {
                ctx.beginPath();
                ctx.moveTo(centerX, centerY);
                // Adjusting start angle so the first slice is balanced
                ctx.arc(centerX, centerY, radius, i * sliceAngle, (i + 1) * sliceAngle);
                ctx.fillStyle = colors[i];
                ctx.fill();
                ctx.strokeStyle = "#1e293b";
                ctx.lineWidth = 2;
                ctx.stroke();

                ctx.save();
                ctx.translate(centerX, centerY);
                ctx.rotate(i * sliceAngle + sliceAngle / 2);
                ctx.textAlign = "right";
                ctx.fillStyle = "white";
                ctx.font = "900 24px Arial";
                ctx.fillText(prizes[i], radius - 30, 10);
                ctx.restore();
            }
        }

        let currentRotation = 0;
        let isSpinning = false;
        let userBalance = <?php echo $user_balance; ?>;
        const spinCost = <?php echo $spin_cost; ?>;

        function spin() {
            if (isSpinning) return;
            if (userBalance < spinCost) {
                alert("Insufficient Balance!");
                return;
            }

            isSpinning = true;
            const winIndex = Math.floor(Math.random() * prizes.length);
            const degreePerSlice = 360 / prizes.length;
            
            // MATH FIX: 
            // 1. Point 0 on canvas is at 3 o'clock. Pointer is at 12 o'clock (-90 deg).
            // 2. We calculate rotation to bring the winIndex slice to the top.
            const targetDegree = (winIndex * degreePerSlice) + (degreePerSlice / 2);
            const finalRotation = 1800 + (360 - targetDegree) - 90; 
            
            currentRotation += (finalRotation - (currentRotation % 360)) + 1800;
            
            canvas.style.transform = `rotate(${currentRotation}deg)`;

            setTimeout(() => {
                isSpinning = false;
                const winAmount = prizeValues[winIndex];
                const winName = prizes[winIndex];

                const formData = new FormData();
                formData.append('spin_done', 'true');
                formData.append('win_amount', winAmount);

                fetch('spin.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if(data.status === 'success') {
                        alert(`Congratulations! You won: ${winName}`);
                        document.getElementById('header-balance').innerText = data.new_balance + '৳';
                        document.getElementById('card-balance').innerText = '৳' + data.new_balance;
                        userBalance = parseFloat(data.new_balance.replace(/,/g, ''));
                        
                        if(userBalance < spinCost) {
                            document.getElementById('spinBtn').disabled = true;
                            document.getElementById('spinBtn').classList.add('btn-disabled');
                            document.getElementById('spinBtn').innerText = 'Insufficient Balance';
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    isSpinning = false;
                });
            }, 5000); // 5 seconds matches the CSS transition
        }

        drawWheel();
    </script>
</body>
</html>