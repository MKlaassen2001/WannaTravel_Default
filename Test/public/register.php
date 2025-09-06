<?php
require __DIR__ . '/_header.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new AuthController(new UserRepository(db()));
    $result = $controller->register($_POST);
    if ($result['ok']) {
        Session::flash('success', 'Account aangemaakt en ingelogd!');
        redirect('index.php');
    } else {
        $errors = $result['errors'];
    }
}
$success = Session::getFlash('success');
?>
<div class="card">
  <h2>Registreren</h2>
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
    <label for="name">Naam</label>
    <input id="name" name="name" required maxlength="100" value="<?= e($_POST['name'] ?? '') ?>">

    <label for="email">E-mail</label>
    <input id="email" type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">

    <label for="password">Wachtwoord</label>
    <input id="password" type="password" name="password" required minlength="8" placeholder="Min. 8 tekens, 1 letter, 1 cijfer">

    <label for="password2">Herhaal wachtwoord</label>
    <input id="password2" type="password" name="password2" required minlength="8">

    <button type="submit">Account aanmaken</button>
  </form>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
