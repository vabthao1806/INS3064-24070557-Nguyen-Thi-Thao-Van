<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Contact Manager') ?> — MVC OOP</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="container nav-flex">
            <a class="brand" href="index.php?route=/">Contact Manager (MVC)</a>
            <nav>
                <a href="index.php?route=/">Contacts List</a>
                <a href="index.php?route=/create" class="btn btn-primary">+ Add Contact</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <?php require $viewFile; ?>
    </main>

    <footer class="footer">
        <div class="container">
            <p>INS3064 — Homework 11 (OOP &amp; MVC Refactoring)</p>
        </div>
    </footer>
</body>
</html>