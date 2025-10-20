<?php
require_once 'config.php';
requireLogin();

$categories = getJokeCategories();
$selectedCategory = $_POST['category'] ?? $_GET['category'] ?? null;
$joke = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['category'])) {
    $joke = getChuckNorrisJoke($selectedCategory);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jokes - Cheer Up Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <h2>  Cheer Up Portal</h2>
            </div>
            <div class="nav-links">
                <a href="index.php" class="nav-link">Home</a>
                <a href="jokes.php" class="nav-link active">Jokes</a>
                <a href="unsad.php" class="nav-link">How to Unsad</a>
                <a href="logout.php" class="nav-link logout">Logout</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="page-header">
            <h1> Chuck Norris Jokes </h1>
            <p>Laughter is the best medicine! PERO KUNG MO KATAWA KA IKAW ISA NABUANG NAKA </p>
        </div>

        <div class="jokes-container">
            <div class="category-buttons">
                <h3>Choose a Category:</h3>
                <div class="button-grid">
                    <form method="POST" action="jokes.php" style="display: inline;">
                        <button type="submit" class="btn-category">Random</button>
                    </form>
                    <?php foreach ($categories as $cat): ?>
                        <a href="jokes.php?category=<?php echo urlencode($cat); ?>" 
                           class="btn-category <?php echo $selectedCategory === $cat ? 'active' : ''; ?>">
                            <?php echo htmlspecialchars(ucfirst($cat)); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php if ($joke): ?>
                <div class="joke-result">
                    <div class="joke-icon">🎭</div>
                    <div class="joke-text">
                        <?php echo htmlspecialchars($joke); ?>
                    </div>
                    <form method="POST" action="jokes.php">
                        <?php if ($selectedCategory): ?>
                            <input type="hidden" name="category" value="<?php echo htmlspecialchars($selectedCategory); ?>">
                        <?php endif; ?>
                        <button type="submit" class="btn-primary"> Another Joke</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="joke-placeholder">
                    <p> category for a joke!</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; Jokes powered by ChuckNorris.io API</p>
    </footer>
</body>
</html>
