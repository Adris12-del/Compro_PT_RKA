<?php

namespace App\Helpers;

class StringHelper
{
    public static function maskName($name)
    {
        if (!$name)
            return 'Anonim';
        $length = mb_strlen($name);

        // Jika nama terlalu pendek, tampilkan saja "*"
        if ($length <= 2) {
            return mb_substr($name, 0, 1) . str_repeat('*', $length - 1);
        }

        // Ambil huruf pertama & terakhir, tengah disensor
        $first = mb_substr($name, 0, 1);
        $last = mb_substr($name, -1, 1);
        $stars = str_repeat('*', $length - 2);

        return $first . $stars . $last;
    }

    public static function maskEmail($email)
    {
        if (!$email)
            return '-';
        [$user, $domain] = explode('@', $email);

        $maskedUser = substr($user, 0, 1) . str_repeat('*', max(strlen($user) - 2, 1)) . substr($user, -1);

        return $maskedUser . '@' . $domain;
    }
}
