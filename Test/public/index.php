<?php require __DIR__ . '/_header.php'; ?>

<div class="card">
  <h1>Welkom bij de Travel Tool</h1>
  <p>Demo van een veilige login/registratie module met PHP, PDO, CSRF en sessions.</p>
  <?php if (Session::get('user')): ?>
    <div class="notice success">Je bent ingelogd. Veel plezier!</div>
  <?php else: ?>
    <div class="notice">Log in of maak een account om verder te gaan.</div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
