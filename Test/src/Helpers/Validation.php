<?php
// src/Helpers/Validation.php

declare(strict_types=1);

final class Validation {
    public static function email(string $email): bool {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function notEmpty(string $v): bool { return trim($v) !== ''; }
    public static function minLen(string $v, int $n): bool { return mb_strlen($v) >= $n; }
    public static function maxLen(string $v, int $n): bool { return mb_strlen($v) <= $n; } 
    public static function passwordStrong(string $v): bool {
        //Minimum of 8 characters, 1 letter, 1 number
        return (bool) preg_match('/^(?=.*[A-Za-z])(?=.*\d).{8,}$/', $v);
    }
}
?>