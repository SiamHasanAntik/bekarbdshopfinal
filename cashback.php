<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cashback Coming Soon - Bekar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #050a18;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        .coming-soon-card {
            background-color: #0f172a;
            width: 90%;
            max-width: 380px;
            border-radius: 45px;
            padding: 40px 30px;
            position: relative;
            border: 1px solid #1e293b;
            box-shadow: 0 0 30px rgba(0, 188, 212, 0.15);
            text-align: center;
        }

        .icon-circle {
            width: 85px;
            height: 85px;
            background-color: #0d1e31;
            border: 1px solid #1e293b;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
        }

        .rocket-icon {
            color: #00bcd4;
            font-size: 32px;
            transform: rotate(-45deg);
        }

        .progress-container {
            width: 100%;
            height: 6px;
            background-color: #1e293b;
            border-radius: 10px;
            margin: 35px 0;
            overflow: hidden;
        }

        .progress-bar {
            width: 65%;
            height: 100%;
            background-color: #008ba3;
            border-radius: 10px;
        }

        /* Close Button Styling */
        .close-x {
            position: absolute;
            top: 25px;
            right: 25px;
            color: #4b5563;
            font-size: 20px;
            cursor: pointer;
            padding: 5px;
            transition: color 0.2s;
        }
        
        .close-x:hover {
            color: #ffffff;
        }

        .btn-home {
            background-color: #008ba3;
            color: white;
            width: 100%;
            padding: 16px;
            border-radius: 18px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 15px;
            box-shadow: 0 4px 15px rgba(0, 139, 163, 0.3);
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-home:active {
            transform: scale(0.96);
        }

        .footer-text {
            color: #334155;
            font-size: 9px;
            font-weight: 700;
            margin-top: 25px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

    <div class="coming-soon-card">
        <div class="close-x" onclick="goToIndex()">
            <i class="fas fa-times"></i>
        </div>

        <div class="icon-circle">
            <i class="fas fa-rocket rocket-icon"></i>
        </div>

        <h2 style="color: #00bcd4; font-size: 28px; font-weight: 900; margin-bottom: 15px; letter-spacing: -0.5px; text-transform: uppercase;">
            Coming Soon
        </h2>

        <p style="color: #94a3b8; font-size: 13px; font-weight: 500; line-height: 1.6; padding: 0 10px;">
            This feature is currently under development. We are working hard to bring it to you as soon as possible!
        </p>

        <div class="progress-container">
            <div class="progress-bar"></div>
        </div>

        <button class="btn-home" onclick="goToIndex()">
            Back to Home
        </button>

        <div class="footer-text">
            BEKAR BD SHOP • <?php echo date("Y"); ?>
        </div>
    </div>

    <script>
        // Redirect function updated to .php
        function goToIndex() {
            window.location.href = "index.php";
        }
    </script>

</body>
</html>