<?php
// public/_header.php

require_once __DIR__ . '/../src/bootstrap.php';
$user = Session::get('user');
?>

<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Travel Tool • Auth</title>
  <link rel="stylesheet" href="assets/css/styles.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
  <script src="assets/js/app.js" defer></script>
</head>
<body>
<div class="container">
  <nav class="nav">
    <a href="index.php">Home</a>
    <?php if ($user): ?>
      <span>Ingelogd als <?= e($user['name']) ?></span>
      <a href="logout.php">Uitloggen</a>
    <?php else: ?>
      <a href="login.php">Inloggen</a>
      <a href="register.php">Registreren</a>
    <?php endif; ?>
  </nav>
