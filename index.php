<?php
require_once 'config.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Cheer Up Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <h2> Cheer Up Portal</h2>
            </div>
            <div class="nav-links">
                <a href="index.php" class="nav-link active">Home</a>
                <a href="jokes.php" class="nav-link">Jokes</a>
                <a href="unsad.php" class="nav-link">How to Unsad</a>
                <a href="logout.php" class="nav-link logout">Logout</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="hero-section">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>! 😊</h1>
            <p class="hero-subtitle">We're here to brighten your day</p>
        </div>

        <div class="dashboard-grid">
            <div class="card card-jokes">
                <div class="card-icon">😂</div>
                <h3>Funny Jokes</h3>
                <p>Laugh out loud with Chuck Norris jokes that will make you smile</p>
                <a href="jokes.php" class="btn-secondary">Get Jokes</a>
            </div>

            <div class="card card-unsad">
                <div class="card-icon">💪</div>
                <h3>How to Unsad</h3>
                <p>Discover tips and techniques to lift your spirits and feel better</p>
                <a href="unsad.php" class="btn-secondary">Learn More</a>
            </div>

            <div class="card card-quote">
                <div class="card-icon">✨</div>
                <h3>Daily Reminder</h3>
                <p>"Every day may not be good, but there's something good in every day."</p>
                <div class="quote-author">- Alice Morse Earle</div>
            </div>
        </div>

        <div class="quick-joke-section">
            <h2>Quick Mood Booster</h2>
            <div class="joke-display" id="quickJoke">
                Click the button below to get an instant joke!
            </div>
            <button onclick="fetchQuickJoke()" class="btn-primary">Get Random Joke</button>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2025 Cheer Up Portal. Made with ❤️ to make you smile.</p>
    </footer>

    <script>
        function fetchQuickJoke() {
            const jokeDisplay = document.getElementById('quickJoke');
            jokeDisplay.innerHTML = '<div class="loading">Loading joke...</div>';
            
            fetch('api_joke.php')
                .then(response => response.json())
                .then(data => {
                    jokeDisplay.innerHTML = data.joke;
                })
                .catch(error => {
                    jokeDisplay.innerHTML = 'Oops! Could not fetch joke. Please try again.';
                });
        }
    </script>
</body>
</html>
