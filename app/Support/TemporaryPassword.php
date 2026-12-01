<?php

namespace App\Support;

class TemporaryPassword
{
    public const PREFIX = 'DMA';

    private const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    private const LENGTH = 8;

    public static function generate(): string
    {
        $max = strlen(self::ALPHABET) - 1; 
        $random = '';

        for ($i = 0; $i < self::LENGTH; $i++) {
            $random .= self::ALPHABET[random_int(0, $max)];
        }

        return self::PREFIX . $random;
    }
}