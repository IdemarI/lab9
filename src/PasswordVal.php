<?php

namespace Mrmzn\Lb9;

class PasswordVal
{
    public static function validate(string $password): bool
    {
        if (strlen($password) < 8) {
            return false;
        }
        if (!preg_match('/[A-Z]/', $password)) {
            return false;
        }
        if (!preg_match('/\d/', $password)) {
            return false;
        }
        if (preg_match('/\s/', $password)) {
            return false;
        }

        return true;
    }
}