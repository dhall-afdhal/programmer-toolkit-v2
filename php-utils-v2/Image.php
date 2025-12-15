<?php

namespace Toolkit;

/**
 * Image Class - Image Processing Utilities
 * 
 * @package Toolkit
 * @version 2.0.0
 */
class Image
{
    /**
     * Resize image
     * 
     * @param string $sourcePath
     * @param string $destinationPath
     * @param int $width
     * @param int $height
     * @param bool $maintainAspectRatio
     * @return bool
     */
    public static function resize(
        string $sourcePath,
        string $destinationPath,
        int $width,
        int $height,
        bool $maintainAspectRatio = true
    ): bool {
        if (!file_exists($sourcePath)) {
            return false;
        }

        $imageInfo = getimagesize($sourcePath);
        if ($imageInfo === false) {
            return false;
        }

        $sourceWidth = $imageInfo[0];
        $sourceHeight = $imageInfo[1];
        $mimeType = $imageInfo['mime'];

        // Calculate new dimensions
        if ($maintainAspectRatio) {
            $ratio = min($width / $sourceWidth, $height / $sourceHeight);
            $newWidth = (int)($sourceWidth * $ratio);
            $newHeight = (int)($sourceHeight * $ratio);
        } else {
            $newWidth = $width;
            $newHeight = $height;
        }

        // Create image resource
        $sourceImage = self::createImageResource($sourcePath, $mimeType);
        if ($sourceImage === false) {
            return false;
        }

        // Create new image
        $newImage = imagecreatetruecolor($newWidth, $newHeight);

        // Preserve transparency for PNG and GIF
        if ($mimeType === 'image/png' || $mimeType === 'image/gif') {
            imagealphablending($newImage, false);
            imagesavealpha($newImage, true);
            $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
            imagefilledrectangle($newImage, 0, 0, $newWidth, $newHeight, $transparent);
        }

        // Resize
        imagecopyresampled(
            $newImage,
            $sourceImage,
            0, 0, 0, 0,
            $newWidth, $newHeight,
            $sourceWidth, $sourceHeight
        );

        // Save image
        $result = self::saveImage($newImage, $destinationPath, $mimeType);

        // Clean up
        imagedestroy($sourceImage);
        imagedestroy($newImage);

        return $result;
    }

    /**
     * Compress image
     * 
     * @param string $sourcePath
     * @param string $destinationPath
     * @param int $quality (1-100 for JPEG, 0-9 for PNG)
     * @return bool
     */
    public static function compress(string $sourcePath, string $destinationPath, int $quality = 80): bool
    {
        if (!file_exists($sourcePath)) {
            return false;
        }

        $imageInfo = getimagesize($sourcePath);
        if ($imageInfo === false) {
            return false;
        }

        $mimeType = $imageInfo['mime'];
        $sourceImage = self::createImageResource($sourcePath, $mimeType);

        if ($sourceImage === false) {
            return false;
        }

        // Adjust quality for PNG (0-9, lower is better)
        if ($mimeType === 'image/png') {
            $quality = (int)(9 - ($quality / 100) * 9);
        }

        $result = self::saveImage($sourceImage, $destinationPath, $mimeType, $quality);
        imagedestroy($sourceImage);

        return $result;
    }

    /**
     * Crop image
     * 
     * @param string $sourcePath
     * @param string $destinationPath
     * @param int $x
     * @param int $y
     * @param int $width
     * @param int $height
     * @return bool
     */
    public static function crop(
        string $sourcePath,
        string $destinationPath,
        int $x,
        int $y,
        int $width,
        int $height
    ): bool {
        if (!file_exists($sourcePath)) {
            return false;
        }

        $imageInfo = getimagesize($sourcePath);
        if ($imageInfo === false) {
            return false;
        }

        $mimeType = $imageInfo['mime'];
        $sourceImage = self::createImageResource($sourcePath, $mimeType);

        if ($sourceImage === false) {
            return false;
        }

        $croppedImage = imagecrop($sourceImage, ['x' => $x, 'y' => $y, 'width' => $width, 'height' => $height]);

        if ($croppedImage === false) {
            imagedestroy($sourceImage);
            return false;
        }

        $result = self::saveImage($croppedImage, $destinationPath, $mimeType);
        imagedestroy($sourceImage);
        imagedestroy($croppedImage);

        return $result;
    }

    /**
     * Add watermark to image
     * 
     * @param string $sourcePath
     * @param string $watermarkPath
     * @param string $destinationPath
     * @param string $position (top-left, top-right, bottom-left, bottom-right, center)
     * @param int $opacity
     * @return bool
     */
    public static function watermark(
        string $sourcePath,
        string $watermarkPath,
        string $destinationPath,
        string $position = 'bottom-right',
        int $opacity = 50
    ): bool {
        if (!file_exists($sourcePath) || !file_exists($watermarkPath)) {
            return false;
        }

        $sourceInfo = getimagesize($sourcePath);
        $watermarkInfo = getimagesize($watermarkPath);

        if ($sourceInfo === false || $watermarkInfo === false) {
            return false;
        }

        $sourceImage = self::createImageResource($sourcePath, $sourceInfo['mime']);
        $watermarkImage = self::createImageResource($watermarkPath, $watermarkInfo['mime']);

        if ($sourceImage === false || $watermarkImage === false) {
            return false;
        }

        // Calculate position
        $positions = [
            'top-left' => [10, 10],
            'top-right' => [$sourceInfo[0] - $watermarkInfo[0] - 10, 10],
            'bottom-left' => [10, $sourceInfo[1] - $watermarkInfo[1] - 10],
            'bottom-right' => [$sourceInfo[0] - $watermarkInfo[0] - 10, $sourceInfo[1] - $watermarkInfo[1] - 10],
            'center' => [($sourceInfo[0] - $watermarkInfo[0]) / 2, ($sourceInfo[1] - $watermarkInfo[1]) / 2]
        ];

        $pos = $positions[$position] ?? $positions['bottom-right'];

        // Apply watermark with opacity
        imagecopymerge(
            $sourceImage,
            $watermarkImage,
            $pos[0],
            $pos[1],
            0,
            0,
            $watermarkInfo[0],
            $watermarkInfo[1],
            $opacity
        );

        $result = self::saveImage($sourceImage, $destinationPath, $sourceInfo['mime']);
        imagedestroy($sourceImage);
        imagedestroy($watermarkImage);

        return $result;
    }

    /**
     * Convert image format
     * 
     * @param string $sourcePath
     * @param string $destinationPath
     * @param string $format (jpeg, png, gif, webp)
     * @param int $quality
     * @return bool
     */
    public static function convertFormat(
        string $sourcePath,
        string $destinationPath,
        string $format = 'jpeg',
        int $quality = 80
    ): bool {
        if (!file_exists($sourcePath)) {
            return false;
        }

        $imageInfo = getimagesize($sourcePath);
        if ($imageInfo === false) {
            return false;
        }

        $sourceImage = self::createImageResource($sourcePath, $imageInfo['mime']);
        if ($sourceImage === false) {
            return false;
        }

        $mimeTypes = [
            'jpeg' => 'image/jpeg',
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp'
        ];

        $targetMime = $mimeTypes[strtolower($format)] ?? 'image/jpeg';

        $result = self::saveImage($sourceImage, $destinationPath, $targetMime, $quality);
        imagedestroy($sourceImage);

        return $result;
    }

    /**
     * Create image resource from file
     * 
     * @param string $path
     * @param string $mimeType
     * @return resource|false
     */
    private static function createImageResource(string $path, string $mimeType)
    {
        switch ($mimeType) {
            case 'image/jpeg':
                return imagecreatefromjpeg($path);
            case 'image/png':
                return imagecreatefrompng($path);
            case 'image/gif':
                return imagecreatefromgif($path);
            case 'image/webp':
                return imagecreatefromwebp($path);
            default:
                return false;
        }
    }

    /**
     * Save image to file
     * 
     * @param resource $image
     * @param string $path
     * @param string $mimeType
     * @param int $quality
     * @return bool
     */
    private static function saveImage($image, string $path, string $mimeType, int $quality = 80): bool
    {
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        switch ($mimeType) {
            case 'image/jpeg':
                return imagejpeg($image, $path, $quality);
            case 'image/png':
                return imagepng($image, $path, (int)(9 - ($quality / 100) * 9));
            case 'image/gif':
                return imagegif($image, $path);
            case 'image/webp':
                return imagewebp($image, $path, $quality);
            default:
                return false;
        }
    }
}

