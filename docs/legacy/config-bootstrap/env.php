<?php

declare(strict_types=1);

function loadEnv(string $path): array
{
    if (!is_file($path)) {
        return [];
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return [];
    }

    $vars = [];

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '' || $line[0] === '#') {
            continue;
        }

        $position = strpos($line, '=');
        if ($position === false) {
            continue;
        }

        $key = trim(substr($line, 0, $position));
        $value = trim(substr($line, $position + 1));

        $valueLength = strlen($value);
        if ($valueLength >= 2) {
            $firstChar = $value[0];
            $lastChar = $value[$valueLength - 1];

            if (($firstChar === '"' && $lastChar === '"') || ($firstChar === "'" && $lastChar === "'")) {
                $value = substr($value, 1, -1);
            }
        }

        $vars[$key] = $value;
    }

    return $vars;
}

/**
 * @return bool|int|float|string|null
 */
function env(string $key, $default = null)
{
    static $env = null;

    if ($env === null) {
        $root = dirname(__DIR__);
        $env = loadEnv($root . DIRECTORY_SEPARATOR . '.env');
    }

    $value = $env[$key] ?? $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

    if ($value === false || $value === null || $value === '') {
        return $default;
    }

    $lower = strtolower((string) $value);
    if ($lower === 'true') {
        return true;
    }

    if ($lower === 'false') {
        return false;
    }

    if (is_numeric($value)) {
        return strpos((string) $value, '.') !== false ? (float) $value : (int) $value;
    }

    return $value;
}
