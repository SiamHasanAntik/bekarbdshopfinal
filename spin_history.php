<?php
session_start();
include 'config.php';
$u_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spin History</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#050a18] text-white p-4">
    <div class="flex items-center gap-4 mb-6">
        <i class="fas fa-chevron-left text-yellow-400" onclick="history.back()"></i>
        <h1 class="text-lg font-black uppercase tracking-widest">Spin Wins</h1>
    </div>

    <div class="grid grid-cols-1 gap-2">
        <?php
        $res = $conn->query("SELECT * FROM spin_history WHERE user_id = '$u_id' ORDER BY id DESC");
        while($row = $res->fetch_assoc()){
            echo '<div class="bg-[#0d1e31] p-3 rounded-xl border-l-4 border-yellow-500 flex justify-between">
                <span class="text-xs font-bold text-gray-300">'.$row['date'].'</span>
                <span class="text-xs font-black text-yellow-400">+ ৳'.$row['amount'].'</span>
            </div>';
        }
        ?>
    </div>
</body>
</html>