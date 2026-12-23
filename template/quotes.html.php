<?php if($quote): ?>
  <blockquote>
    <p><?= htmlspecialchars($quote['quotetext'], ENT_QUOTES, 'UTF-8') ?></p>
    <footer>&mdash; <?= htmlspecialchars($quote['author'], ENT_QUOTES, 'UTF-8') ?></footer>
  </blockquote>
  <p><a href="quotes.php?last=<?= (int) $quote['id'] ?>">Next quote &rarr;</a></p>
<?php else: ?>
  <p>No quotes yet.</p>
<?php endif; ?>