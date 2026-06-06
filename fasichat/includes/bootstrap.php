<?php
/**
 * Autoload + bootstrap commun à toutes les pages.
 */
declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $base = dirname(__DIR__);
    $candidates = [
        $base . '/config/' . $class . '.php',
        $base . '/classes/' . $class . '.php',
        $base . '/classes/Users/' . $class . '.php',
        $base . '/classes/Messages/' . $class . '.php',
        $base . '/classes/Files/' . $class . '.php',
        $base . '/classes/Interfaces/' . $class . '.php',
    ];
    foreach ($candidates as $f) {
        if (is_file($f)) { require_once $f; return; }
    }
});

Session::start();

function e(?string $s): string {
    return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
