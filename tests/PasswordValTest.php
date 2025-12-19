<?php

namespace Mrmzn\Lb9;

class PasswordValidTest extends PasswordVal
{
    public static function passwordProvider(): array
    {
        return [
            ['Password1', true],
            ['Test1234', true],
            ['MyPass123', true],
            ['VALID123password', true],
            ['A1bcdefg', true],
            ['Ab1', false],
            ['', false],
            ['password1', false],
            ['Abcdefgh', false],
            ['Pass word1', false],
        ];
    }
}