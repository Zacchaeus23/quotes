<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
  <title><?= $title ?></title>
</head>
<body>
  <header>
    <div class="logo-text">
      <h1>Quotes</h1>
    </div>
    <nav>
      <ul>
        <li><a href="./index.php">Home</a></li>
        <li><a href="./quotes.php">Quotes</a></li>
        <li><a href="./form.php">Add Quotes</a></li>
      </ul>
    </nav>
  </header>
  <main>
    <?= $output ?>
  </main>

  <footer>
    &copy; Quotes 2026
  </footer>
</body>
</html>