<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitness Tracker</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .welcome-container {
            text-align: center;
            background: white;
            padding: 60px 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 90%;
        }

        .welcome-container h1 {
            color: #333;
            font-size: 2.5em;
            margin-bottom: 20px;
        }

        .welcome-container p {
            color: #666;
            font-size: 1.2em;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .get-started-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 50px;
            font-size: 1.2em;
            border-radius: 50px;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            font-weight: bold;
        }

        .get-started-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .tracker-container {
            display: none;
            width: 100%;
            height: 100vh;
        }

        .tracker-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        .tracker-container.active {
            display: block;
        }

        .welcome-container.hidden {
            display: none;
        }
    </style>
</head>
<body>
    <div class="welcome-container" id="welcomeScreen">
        <h1>Welcome to Fitness Tracker! 💪</h1>
        <p>Track your workouts, monitor your progress, and achieve your fitness goals with our easy-to-use tracker.</p>
        <button class="get-started-btn" onclick="startTracker()">Get Started</button>
    </div>

    <div class="tracker-container" id="trackerScreen">
        <iframe src="https://v0-fitness-tracker-agent-gold.vercel.app/" title="Fitness Tracker"></iframe>
    </div>

    <script>
        function startTracker() {
            document.getElementById('welcomeScreen').classList.add('hidden');
            document.getElementById('trackerScreen').classList.add('active');
        }
    </script>
</body>
</html>
