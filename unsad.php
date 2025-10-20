<?php
require_once 'config.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>How to Unsad - Cheer Up Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <h2> Cheer Up Portal</h2>
            </div>
            <div class="nav-links">
                <a href="index.php" class="nav-link">Home</a>
                <a href="jokes.php" class="nav-link">Jokes</a>
                <a href="unsad.php" class="nav-link active">How to Unsad</a>
                <a href="logout.php" class="nav-link logout">Logout</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="page-header">
            <h1> How to Unsad Yourself</h1>
            <p>Simple steps to brighten your day</p>
        </div>

        <div class="unsad-container">
            <div class="tip-card">
                <div class="tip-number">1</div>
                <h3>Take a Deep Breath</h3>
                <p>Close your eyes and take 5 deep breaths. Inhale for 4 counts, hold for 4, exhale for 4. This activates your body's relaxation response.</p>
            </div>

            <div class="tip-card">
                <div class="tip-number">2</div>
                <h3>Move Your Body</h3>
                <p>Even a 5-minute walk or some stretching can boost your mood. Physical activity releases endorphins, your brain's feel-good chemicals.</p>
            </div>

            <div class="tip-card">
                <div class="tip-number">3</div>
                <h3>Connect with Someone</h3>
                <p>Reach out to a friend or family member. A quick text, call, or hug can make a huge difference in how you feel.</p>
            </div>

            <div class="tip-card">
                <div class="tip-number">4</div>
                <h3>Practice Gratitude</h3>
                <p>Write down 3 things you're grateful for today. They can be small things like your morning coffee or a sunny day.</p>
            </div>

            <div class="tip-card">
                <div class="tip-number">5</div>
                <h3>Laugh It Out</h3>
                <p>Watch a funny video, read jokes, or think of a happy memory. Laughter truly is one of the best medicines!</p>
            </div>

            <div class="tip-card">
                <div class="tip-number">6</div>
                <h3>Do Something Creative</h3>
                <p>Draw, write, sing, dance, or cook. Creative activities help you express emotions and can be incredibly therapeutic.</p>
            </div>

            <div class="tip-card">
                <div class="tip-number">7</div>
                <h3>Get Some Sunlight</h3>
                <p>Spend 10-15 minutes in natural sunlight. Sunlight helps your body produce vitamin D and serotonin, which boost mood.</p>
            </div>

            <div class="tip-card">
                <div class="tip-number">8</div>
                <h3>Treat Yourself</h3>
                <p>Do something nice for yourself. Take a warm bath, enjoy your favorite snack, or watch your favorite show guilt-free.</p>
            </div>
        </div>

        <div class="encouragement-section">
            <h2>Remember...</h2>
            <div class="encouragement-box">
                <p>It's okay to feel sad sometimes. You're human, and all feelings are valid.</p>
                <p>What matters is that you're taking steps to feel better, and that's something to be proud of!</p>
                <p class="encouragement-highlight">You've got this! 💙</p>
            </div>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2025 Cheer Up Portal. Remember: This too shall pass. ✨</p>
    </footer>
</body>
</html>
