<?php
/**
 * Minimal .env loader, matching the other BRIX PHP projects: no Composer,
 * no build step. Reads KEY=VALUE lines from .env at the project root.
 */

function env(string $key, $default = null)
{
    static $vars = null;

    if ($vars === null) {
        $vars = [];
        $path = dirname(__DIR__) . '/.env';
        if (is_readable($path)) {
            foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
                    continue;
                }
                [$k, $v] = explode('=', $line, 2);
                $k = trim($k);
                $v = trim($v);
                if (strlen($v) >= 2 && (($v[0] === '"' && $v[-1] === '"') || ($v[0] === "'" && $v[-1] === "'"))) {
                    $v = substr($v, 1, -1);
                }
                $vars[$k] = $v;
            }
        }
    }

    if (array_key_exists($key, $vars) && $vars[$key] !== '') {
        return $vars[$key];
    }
    $server = getenv($key);
    return ($server !== false && $server !== '') ? $server : $default;
}
