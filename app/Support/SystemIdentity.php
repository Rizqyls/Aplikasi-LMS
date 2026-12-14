<?php

namespace App\Support;

class SystemIdentity
{
    public const APP_NAME = 'Sinau UNBUD';
    public const SHORT_NAME = 'SINAU';
    public const INSTITUTION = 'UNBUD';
    public const DESCRIPTION = 'Sistem Informasi Akademik & Pembelajaran Daring';

    public static function name(): string
    {
        return (string) config('app.name', self::APP_NAME);
    }

    public static function pageTitle(?string $title = null): string
    {
        return $title ? "{$title} - " . self::name() : self::name();
    }
}
