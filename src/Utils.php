<?php
namespace HMS;

class Utils
{
    public static function sanitizeOutput(string $input): string
    {
        return htmlspecialchars($input, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function generateSafeFilename(string $original): string
    {
        $ext = pathinfo($original, PATHINFO_EXTENSION);
        $name = bin2hex(random_bytes(8));
        $ext = $ext ? '.' . preg_replace('/[^a-zA-Z0-9]/', '', $ext) : '';
        return $name . $ext;
    }
}