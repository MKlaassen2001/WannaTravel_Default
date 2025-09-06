<?php
// src/Helpers/Csrf.php

declare(strict_types=1);

final class Csrf {
    public static function token(): string {
        $t = bin2hex(random_bytes(32));
        Session::put('_csrf', $t);
        return $t;
    }

    public static function validate(?string $token): bool {
        $sess = Session::get('_csrf');
        $ok = is_string($token) && is_string($sess) && hash_equals($sess, $token);

        //Single-Use token
        Session::forget('_csrf');
        return $ok;
    }

    public static function field(): string {
        return '<input type="hidden" name="_token" value="' . self::token() . '">';
    }
}
?>