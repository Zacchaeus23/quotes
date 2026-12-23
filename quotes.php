<?php
try{
  $pdo = new PDO('mysql:host=localhost; dbname=motivation; charset=utf8','root','');
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // The id of the quote currently on screen (0 if this is the first visit)
  $lastId = isset($_GET['last']) ? (int) $_GET['last'] : 0;

  $sql = 'SELECT `id`, `quotetext`, `author` FROM `quotes` WHERE `id` != :last ORDER BY RAND() LIMIT 1';
  $stmt = $pdo->prepare($sql);
  $stmt->bindValue(':last', $lastId, PDO::PARAM_INT);
  $stmt->execute();

  $quote = $stmt->fetch(PDO::FETCH_ASSOC);
  if($quote==False){
    $stmt = $pdo->prepare('SELECT `id`, `quotetext`, `author` FROM `quotes` LIMIT 1')->fetch(PDO::FETCH_ASSOC);
  }

  $title = 'Random Quotes';
  ob_start();
  include __DIR__ .'/./template/quotes.html.php';
  $output = ob_get_clean();
} catch(PDOException $e) {
  $title  = 'Error';
  $output = 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}

include __DIR__ .'/./template/layout.html.php';



