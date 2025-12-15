<?php

namespace Toolkit;

/**
 * Cache Class - Simple Caching Mechanism
 * 
 * @package Toolkit
 * @version 2.0.0
 */
class Cache
{
    private static string $cacheDir = __DIR__ . '/../cache/';

    /**
     * Set cache
     * 
     * @param string $key
     * @param mixed $value
     * @param int $ttl Time to live in seconds
     * @return bool
     */
    public static function set(string $key, $value, int $ttl = 3600): bool
    {
        if (!is_dir(self::$cacheDir)) {
            mkdir(self::$cacheDir, 0755, true);
        }

        $data = [
            'value' => $value,
            'expires' => time() + $ttl
        ];

        $file = self::getCacheFile($key);
        return file_put_contents($file, serialize($data)) !== false;
    }

    /**
     * Get cache
     * 
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get(string $key, $default = null)
    {
        $file = self::getCacheFile($key);

        if (!file_exists($file)) {
            return $default;
        }

        $data = unserialize(file_get_contents($file));

        if ($data === false || $data['expires'] < time()) {
            self::delete($key);
            return $default;
        }

        return $data['value'];
    }

    /**
     * Delete cache
     * 
     * @param string $key
     * @return bool
     */
    public static function delete(string $key): bool
    {
        $file = self::getCacheFile($key);

        if (file_exists($file)) {
            return unlink($file);
        }

        return true;
    }

    /**
     * Clear all cache
     * 
     * @return bool
     */
    public static function clear(): bool
    {
        if (!is_dir(self::$cacheDir)) {
            return true;
        }

        $files = glob(self::$cacheDir . '*');

        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }

        return true;
    }

    /**
     * Check if cache exists and is valid
     * 
     * @param string $key
     * @return bool
     */
    public static function has(string $key): bool
    {
        $file = self::getCacheFile($key);

        if (!file_exists($file)) {
            return false;
        }

        $data = unserialize(file_get_contents($file));

        if ($data === false || $data['expires'] < time()) {
            self::delete($key);
            return false;
        }

        return true;
    }

    /**
     * Get cache file path
     * 
     * @param string $key
     * @return string
     */
    private static function getCacheFile(string $key): string
    {
        return self::$cacheDir . md5($key) . '.cache';
    }

    /**
     * Set cache directory
     * 
     * @param string $dir
     * @return void
     */
    public static function setCacheDir(string $dir): void
    {
        self::$cacheDir = rtrim($dir, '/') . '/';
    }
}

