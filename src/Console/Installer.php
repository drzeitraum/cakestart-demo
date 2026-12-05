<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     3.0.0
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App\Console;

use Composer\IO\IOInterface;
use Composer\Script\Event;
use RuntimeException;

class Installer
{
    public const WRITABLE_DIRS = [
        'logs',
        'tmp',
        'tmp/cache',
        'tmp/cache/models',
        'tmp/cache/persistent',
        'tmp/cache/views',
        'tmp/sessions',
        'tmp/tests',
    ];

    public static function postInstall(Event $event): void
    {
        $io = $event->getIO();
        $root = dirname(__DIR__, 2);

        static::createAppLocalConfig($root, $io);
        static::createWritableDirectories($root, $io);
    }

    public static function createAppLocalConfig(string $dir, IOInterface $io): void
    {
        $file = $dir . '/config/app_local.php';
        if (file_exists($file) || is_link($file)) {
            return;
        }

        $template = file_get_contents($dir . '/config/app_local.example.php');
        if ($template === false || !str_contains($template, '__SALT__')) {
            throw new RuntimeException('Invalid local configuration template.');
        }

        $contents = str_replace('__SALT__', bin2hex(random_bytes(32)), $template);
        $mask = umask(0077);
        try {
            $handle = fopen($file, 'xb');
        } finally {
            umask($mask);
        }
        if ($handle === false) {
            throw new RuntimeException('Unable to create config/app_local.php.');
        }
        try {
            if (fwrite($handle, $contents) !== strlen($contents)) {
                throw new RuntimeException('Unable to write config/app_local.php.');
            }
        } catch (\Throwable $exception) {
            fclose($handle);
            unlink($file);
            throw $exception;
        }
        fclose($handle);
        $io->write('Created config/app_local.php with a random security salt.');
    }

    public static function createWritableDirectories(string $dir, IOInterface $io): void
    {
        foreach (static::WRITABLE_DIRS as $relativePath) {
            $path = $dir . '/' . $relativePath;
            if (!is_dir($path) && !mkdir($path, 0770, true) && !is_dir($path)) {
                throw new RuntimeException('Unable to create directory: ' . $relativePath);
            }
            if (!is_writable($path)) {
                throw new RuntimeException('Directory must be writable: ' . $relativePath);
            }
        }
    }
}
