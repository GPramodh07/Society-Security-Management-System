<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supervisor Dashboard</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
            background-color: black;
            font-family: Arial, sans-serif;
        }

        header h1 {
            color:  rgba(0, 255, 0, 0.65);
            margin: 40px 0;
            font-size: 36px;
        }

        .container {
            display: flex;
            gap: 40px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .block {
            background-color: #111;
            border: 2px solid rgba(0, 255, 0, 0.65);
            box-shadow: 0 0 20px rgba(0, 255, 0, 0.65);
            border-radius: 10px;
            padding: 40px 60px;
            text-align: center;
            width: 200px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            color: rgba(0, 255, 0, 0.65);
            font-size: 18px;
            text-decoration: none;
        }

        .block:hover {
            transform: scale(1.1);
            box-shadow: 0 0 30px rgba(0, 255, 0, 0.65);
        }
    </style>
</head>
<body>
    <header>
        <h1>Resident Dashboard</h1>
    </header>

    <div class="container">
        <!-- <a href="resident_info.php" class="block">Resident Information</a> -->
        <a href="visitors_info.php" class="block">Visitor Information</a>
        <a href="maintenance_info.php" class="block">Maintenance Information</a>
    </div>
</body>
</html>
