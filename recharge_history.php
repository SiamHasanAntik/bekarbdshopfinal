<?php
session_start();
include 'config.php';
if(!isset($_SESSION['user_id'])) { header("Location: signin.php"); exit(); }
$u_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recharge History</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-[#050a18] text-white p-4">
    <div class="flex items-center gap-4 mb-6">
        <i class="fas fa-chevron-left text-cyan-400" onclick="history.back()"></i>
        <h1 class="text-lg font-black uppercase">Recharge History</h1>
    </div>

    <div class="space-y-3">
        <?php
        $res = $conn->query("SELECT * FROM recharge_history WHERE user_id = '$u_id' ORDER BY id DESC");
        if($res->num_rows > 0){
            while($row = $res->fetch_assoc()){
                $status_clr = ($row['status'] == 'Success') ? 'text-green-400' : (($row['status'] == 'Pending') ? 'text-yellow-400' : 'text-red-400');
                echo '<div class="bg-[#0f172a] p-4 rounded-2xl border border-gray-800 flex justify-between items-center">
                    <div>
                        <p class="text-xs font-bold text-gray-400">'.$row['date'].'</p>
                        <p class="text-sm font-black mt-1">Amount: ৳'.$row['amount'].'</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] font-black uppercase '.$status_clr.'">'.$row['status'].'</p>
                    </div>
                </div>';
            }
        } else { echo '<p class="text-center text-gray-500 text-xs mt-10">No history found.</p>'; }
        ?>
    </div>
</body>
</html>