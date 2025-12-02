<?php

namespace App\Helpers;

class FileHelper
{
    /**
     * Format file size
     */
    public static function formatSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, 2) . ' ' . $units[$pow];
    }

    /**
     * Get file icon class (FontAwesome or Feather)
     */
    public static function getIcon(string $filename): string
    {
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        switch ($ext) {
            case 'pdf': return 'file-text';
            case 'doc':
            case 'docx': return 'file-text';
            case 'jpg':
            case 'jpeg':
            case 'png':
            case 'gif': return 'image';
            case 'zip':
            case 'rar': return 'archive';
            default: return 'file';
        }
    }
}
