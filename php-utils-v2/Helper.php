<?php

namespace Toolkit;

/**
 * Helper Class - Kumpulan fungsi utility untuk PHP (v2.0 - Backward Compatible)
 * 
 * Semua fungsi dari v1.0 tetap tersedia, ditambah dengan fitur-fitur baru
 * 
 * @package Toolkit
 * @version 2.0.0
 */
class Helper
{
    // Semua fungsi dari v1.0 tetap ada di sini
    // Untuk kemudahan, kita bisa extend atau include file v1.0
    
    /**
     * Convert string to URL-friendly slug
     * 
     * @param string $text
     * @param string $separator
     * @return string
     */
    public static function slugify(string $text, string $separator = '-'): string
    {
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9]+/', $separator, $text);
        return trim($text, $separator);
    }

    /**
     * Convert string to camelCase
     * 
     * @param string $text
     * @return string
     */
    public static function camelCase(string $text): string
    {
        $text = str_replace(['-', '_'], ' ', $text);
        $text = ucwords($text);
        $text = str_replace(' ', '', $text);
        return lcfirst($text);
    }

    /**
     * Convert string to snake_case
     * 
     * @param string $text
     * @return string
     */
    public static function snakeCase(string $text): string
    {
        $text = preg_replace('/[A-Z]/', '_$0', $text);
        $text = strtolower($text);
        return ltrim($text, '_');
    }

    /**
     * Truncate string with ellipsis
     * 
     * @param string $text
     * @param int $length
     * @param string $suffix
     * @return string
     */
    public static function truncate(string $text, int $length = 100, string $suffix = '...'): string
    {
        if (mb_strlen($text) <= $length) {
            return $text;
        }
        return mb_substr($text, 0, $length) . $suffix;
    }

    /**
     * Generate random string
     * 
     * @param int $length
     * @param string $chars
     * @return string
     */
    public static function randomString(int $length = 10, string $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'): string
    {
        $result = '';
        $max = strlen($chars) - 1;
        for ($i = 0; $i < $length; $i++) {
            $result .= $chars[random_int(0, $max)];
        }
        return $result;
    }

    /**
     * Split array into chunks
     * 
     * @param array $array
     * @param int $size
     * @return array
     */
    public static function chunkArray(array $array, int $size): array
    {
        return array_chunk($array, $size);
    }

    /**
     * Flatten nested array
     * 
     * @param array $array
     * @return array
     */
    public static function flatten(array $array): array
    {
        $result = [];
        foreach ($array as $item) {
            if (is_array($item)) {
                $result = array_merge($result, self::flatten($item));
            } else {
                $result[] = $item;
            }
        }
        return $result;
    }

    /**
     * Get unique values from array
     * 
     * @param array $array
     * @return array
     */
    public static function unique(array $array): array
    {
        return array_values(array_unique($array));
    }

    /**
     * Group array by key
     * 
     * @param array $array
     * @param string|callable $key
     * @return array
     */
    public static function groupBy(array $array, $key): array
    {
        $result = [];
        foreach ($array as $item) {
            $groupKey = is_callable($key) ? $key($item) : $item[$key];
            $result[$groupKey][] = $item;
        }
        return $result;
    }

    /**
     * Extract values by key from array
     * 
     * @param array $array
     * @param string $key
     * @return array
     */
    public static function pluck(array $array, string $key): array
    {
        return array_column($array, $key);
    }

    /**
     * Format date string
     * 
     * @param string $date
     * @param string $format
     * @return string
     */
    public static function formatDate(string $date, string $format = 'Y-m-d'): string
    {
        return date($format, strtotime($date));
    }

    /**
     * Get human readable time difference
     * 
     * @param string|int $timestamp
     * @return string
     */
    public static function timeAgo($timestamp): string
    {
        $time = is_numeric($timestamp) ? $timestamp : strtotime($timestamp);
        $diff = time() - $time;
        
        if ($diff < 60) {
            return 'baru saja';
        } elseif ($diff < 3600) {
            $minutes = floor($diff / 60);
            return $minutes . ' menit yang lalu';
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . ' jam yang lalu';
        } elseif ($diff < 604800) {
            $days = floor($diff / 86400);
            return $days . ' hari yang lalu';
        } else {
            return self::formatDate(date('Y-m-d', $time), 'd/m/Y');
        }
    }

    /**
     * Check if date is weekend
     * 
     * @param string $date
     * @return bool
     */
    public static function isWeekend(string $date): bool
    {
        $day = date('N', strtotime($date));
        return $day >= 6;
    }

    /**
     * Add days to date
     * 
     * @param string $date
     * @param int $days
     * @return string
     */
    public static function addDays(string $date, int $days): string
    {
        return date('Y-m-d', strtotime($date . " +{$days} days"));
    }

    /**
     * Validate email
     * 
     * @param string $email
     * @return bool
     */
    public static function validateEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Validate phone number (Indonesian format)
     * 
     * @param string $phone
     * @return bool
     */
    public static function validatePhone(string $phone): bool
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        return preg_match('/^(08|62)[0-9]{9,12}$/', $phone);
    }

    /**
     * Validate URL
     * 
     * @param string $url
     * @return bool
     */
    public static function validateURL(string $url): bool
    {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Validate Indonesian NIK
     * 
     * @param string $nik
     * @return bool
     */
    public static function validateNIK(string $nik): bool
    {
        if (!preg_match('/^[0-9]{16}$/', $nik)) {
            return false;
        }
        return true;
    }

    /**
     * Read file safely
     * 
     * @param string $path
     * @return string|false
     */
    public static function readFile(string $path)
    {
        if (!file_exists($path) || !is_readable($path)) {
            return false;
        }
        return file_get_contents($path);
    }

    /**
     * Write file safely
     * 
     * @param string $path
     * @param string $content
     * @return bool
     */
    public static function writeFile(string $path, string $content): bool
    {
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        return file_put_contents($path, $content) !== false;
    }

    /**
     * Get file extension
     * 
     * @param string $filename
     * @return string
     */
    public static function getFileExtension(string $filename): string
    {
        return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    }

    /**
     * Format file size to human readable
     * 
     * @param int $bytes
     * @param int $precision
     * @return string
     */
    public static function formatFileSize(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    /**
     * Generate UUID v4
     * 
     * @return string
     */
    public static function generateUUID(): string
    {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff)
        );
    }

    /**
     * Mask sensitive data
     * 
     * @param string $data
     * @param int $visibleChars
     * @return string
     */
    public static function maskData(string $data, int $visibleChars = 3): string
    {
        $length = strlen($data);
        if ($length <= $visibleChars * 2) {
            return str_repeat('*', $length);
        }
        $start = substr($data, 0, $visibleChars);
        $end = substr($data, -$visibleChars);
        $masked = str_repeat('*', $length - ($visibleChars * 2));
        return $start . $masked . $end;
    }

    /**
     * Sanitize input string
     * 
     * @param string $input
     * @return string
     */
    public static function sanitize(string $input): string
    {
        return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
    }
}

