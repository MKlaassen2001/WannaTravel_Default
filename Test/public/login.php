<?php
require __DIR__ . '/_header.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new AuthController(new UserRepository(db()));
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $result = $controller->login($_POST, $ip);
    if ($result['ok']) {
        Session::flash('success', 'Succesvol ingelogd!');
        redirect('index.php');
    } else {
        $errors = $result['errors'];
    }
}
$success = Session::getFlash('success');
?>
<div class="card">
  <h2>Inloggen</h2>
  <?php if ($success): ?>
    <div class="notice success"><?= e($success) ?></div>
  <?php endif; ?>
  <?php if (!empty($errors)): ?>
    <div class="notice error">
      <strong>Fouten:</strong>
      <ul>
        <?php foreach ($errors as $msg): ?>
          <li><?= e($msg) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
  <form method="post" data-loading>
    <?= Csrf::field() ?>
    <label for="email">E-mail</label>
    <input id="email" type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">

    <label for="password">Wachtwoord</label>
    <input id="password" type="password" name="password" required>

    <button type="submit">Inloggen</button>
  </form>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
