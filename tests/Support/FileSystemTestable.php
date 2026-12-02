<?php declare(strict_types=1);

namespace Tests\Support;

use STDW\Support\FileSystem;

final class FileSystemTestable extends FileSystem
{
    public static bool $failCopy = false;
    public static bool $failFinfoOpen = false;
    public static bool $failFinfoRead = false;
    public static bool $failMimeContentType = false;


    protected static function copyFile(string $source, string $destination): bool
    {
        return static::$failCopy ? false : parent::copyFile($source, $destination);
    }

    protected static function openFinfo(): \finfo|false
    {
        return static::$failFinfoOpen ? false : parent::openFinfo();
    }

    protected static function readFinfo(\finfo $finfo, string $file): string|false
    {
        return static::$failFinfoRead ? false : parent::readFinfo($finfo, $file);
    }

    protected static function detectMimeContentType(string $file): string|false
    {
        return static::$failMimeContentType ? false : parent::detectMimeContentType($file);
    }
}
