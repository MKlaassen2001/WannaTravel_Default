<?php
require __DIR__ . '/_header.php';
$controller = new AuthController(new UserRepository(db()));
$controller->logout();
Session::flash('success', 'Je bent uitgelogd.');
redirect('index.php');
