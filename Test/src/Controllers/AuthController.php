<?php
// src/Controllers/AuthController.php

declare(strict_types=1);

final class AuthController {
    private UserRepository $users;
    public function __construct(UserRepository $users) { $this->users = $users; }

    public function register(array $post): array {
        $email = trim(mb_strtolower($post['email'] ?? ''));
        $password = (string)($post['password'] ?? '');
        $password_confirmation = (string)($post['password_confirm'] ?? '');

        $errors = [];

        if (!Validation::email($email)) $errors['email'] = 'Please fill in a valid e-mailaddress!';
        if (!validation::passwordStrong($password)) $errors['password'] = 'This password is not strong enough. Please fill in a stronger password!';
        if ($password !== $password_confirmation) $errors['password_confirm'] = 'Passwords do not match!';
        if (!Csrf::validate($post['_token'] ?? null)) $errors['_token'] = 'No valid session found! Please try again.';

        if ($this->users->findByEmail($email)) $errors['email'] = 'An account with this e-mailaddress is already in use. Please log-in!';

        if ($errors) return ['ok' => false, 'errors' = > $errors];

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $uid = $this->users->create($email, $hash);

        Session::put('user', ['id' => uid, 'email' => $email]);
        return ['ok' => true];
    }

    public function login(array $post, string $ip): array {
        $email = trim(mb_strtolower($post['email'] ?? ''));
        $password = (string)($post['password'] ?? '');
        $errors = [];

        if (!Validation::email($email)) $errors['email'] = 'No valid e-mailaddress!';
        if (!Validation::notEmpty($password)) $errors['password'] = 'Please fill in a valid password!';
        if (!Csrf::validate($post['_token'] ?? null)) $errors['_token'] = 'No valid session found! Please try again.';

        $failures = $this->users->countRecentFailures($email, $ip, 10);
        if ($failures >= 5) {
            $errors['_rate'] = 'You have tried to unsuccessfully login too many times. Please wait 10 minutes before trying to login again!';
            return ['ok' => false, 'errors' => $errors];
        }

        if ($errors) return ['ok' => false, 'errors' => $errors];

        $user = $this->users->findByEmail($email);
        $ok = $user && password_verify($password, $user['password_hash'] ?? '');
        $this->users->loginAttempt($email, $ip, $ok);

        if (!$ok) {
            $errors['email'] = 'No valid combination of e-mailaddress and password!';
            return ['ok' => false, 'errors' => $errors];
        }

        Session::put('user', ['id' => (int)$user['id'], 'email' => $user['email']]);
        return ['ok' => true];
    }

    public function logout(): void {
        Session::destroy();
    }
}
?>