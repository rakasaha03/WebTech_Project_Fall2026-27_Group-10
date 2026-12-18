<?php
// Fallback so validation still works if the mbstring extension is disabled in php.ini
if (!function_exists('mb_strlen')) {
    function mb_strlen(string $str): int
    {
        return (int) preg_match_all('/./us', $str);
    }
}

// Database connection. Change these values to match your own XAMPP settings.
function db(): PDO
{
    return new PDO(
        'mysql:host=localhost;dbname=section_l;charset=utf8mb4',
        'root',
        '',
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
}
