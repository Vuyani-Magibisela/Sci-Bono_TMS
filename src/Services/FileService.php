<?php

namespace App\Services;

/**
 * File Service
 *
 * Handles file uploads and management.
 */
class FileService
{
    private string $uploadDir;
    private array $allowedExtensions = [
        // Images
        'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg',
        // Documents
        'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'csv',
        // Archives
        'zip', 'rar', '7z',
        // Videos
        'mp4', 'avi', 'mov', 'wmv', 'flv', 'webm',
        // Audio
        'mp3', 'wav', 'ogg'
    ];

    private array $maxSizeByType = [
        'image' => 5 * 1024 * 1024,      // 5MB for images
        'video' => 100 * 1024 * 1024,    // 100MB for videos
        'document' => 20 * 1024 * 1024,  // 20MB for documents
        'default' => 10 * 1024 * 1024    // 10MB default
    ];

    public function __construct()
    {
        // Define upload directory relative to public folder
        $this->uploadDir = __DIR__ . '/../../public/uploads/';

        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    /**
     * Upload a file
     *
     * @param array $file $_FILES['key']
     * @param string $subDir Subdirectory within uploads
     * @return array ['success' => bool, 'path' => string, 'filename' => string, 'type' => string, 'size' => int, 'message' => string]
     */
    public function upload(array $file, string $subDir = ''): array
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'File upload error code: ' . $file['error']];
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $this->allowedExtensions)) {
            return ['success' => false, 'message' => 'File type not allowed.'];
        }

        // Determine file type category
        $fileCategory = $this->getFileCategory($ext);
        $maxSize = $this->maxSizeByType[$fileCategory] ?? $this->maxSizeByType['default'];

        if ($file['size'] > $maxSize) {
            $readableSize = $this->formatBytes($maxSize);
            return ['success' => false, 'message' => "File size exceeds limit ($readableSize)."];
        }

        // Generate unique filename
        $filename = uniqid() . '_' . time() . '.' . $ext;
        $targetDir = $this->uploadDir . $subDir;

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $targetPath = $targetDir . '/' . $filename;

        // Use rename for CLI testing, move_uploaded_file for web
        $moveFunc = (php_sapi_name() === 'cli') ? 'rename' : 'move_uploaded_file';

        if ($moveFunc($file['tmp_name'], $targetPath)) {
            // Return public path with additional metadata
            $publicPath = '/uploads/' . ($subDir ? $subDir . '/' : '') . $filename;
            return [
                'success' => true,
                'path' => $publicPath,
                'filename' => $filename,
                'type' => $file['type'] ?? mime_content_type($targetPath),
                'size' => $file['size']
            ];
        }

        return ['success' => false, 'message' => 'Failed to move uploaded file.'];
    }

    /**
     * Get file category based on extension
     */
    private function getFileCategory(string $ext): string
    {
        $categories = [
            'image' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'],
            'video' => ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm'],
            'document' => ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'csv']
        ];

        foreach ($categories as $category => $extensions) {
            if (in_array($ext, $extensions)) {
                return $category;
            }
        }

        return 'default';
    }

    /**
     * Format bytes to human readable
     */
    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    /**
     * Delete a file
     */
    public function delete(string $path): bool
    {
        $fullPath = __DIR__ . '/../../public' . $path;
        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }
        return false;
    }
}
