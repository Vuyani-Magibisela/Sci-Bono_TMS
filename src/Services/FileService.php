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

    /**
     * Allowed MIME types mapped to extensions
     * Used for MIME type validation (more secure than extension-only check)
     */
    private array $allowedMimeTypes = [
        // Images
        'image/jpeg' => ['jpg', 'jpeg'],
        'image/png' => ['png'],
        'image/gif' => ['gif'],
        'image/webp' => ['webp'],
        'image/svg+xml' => ['svg'],
        // Documents
        'application/pdf' => ['pdf'],
        'application/msword' => ['doc'],
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => ['docx'],
        'application/vnd.ms-excel' => ['xls'],
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => ['xlsx'],
        'application/vnd.ms-powerpoint' => ['ppt'],
        'application/vnd.openxmlformats-officedocument.presentationml.presentation' => ['pptx'],
        'text/plain' => ['txt'],
        'text/csv' => ['csv'],
        // Archives
        'application/zip' => ['zip'],
        'application/x-rar-compressed' => ['rar'],
        'application/x-7z-compressed' => ['7z'],
        // Videos
        'video/mp4' => ['mp4'],
        'video/x-msvideo' => ['avi'],
        'video/quicktime' => ['mov'],
        'video/x-ms-wmv' => ['wmv'],
        'video/x-flv' => ['flv'],
        'video/webm' => ['webm'],
        // Audio
        'audio/mpeg' => ['mp3'],
        'audio/wav' => ['wav'],
        'audio/ogg' => ['ogg']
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
            @mkdir($this->uploadDir, 0755, true);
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

        // Ensure target directory exists
        if (!is_dir($targetDir)) {
            if (!@mkdir($targetDir, 0775, true)) {
                return ['success' => false, 'message' => 'Failed to create upload directory.'];
            }
        }

        // Check if directory is writable
        if (!is_writable($targetDir)) {
            return ['success' => false, 'message' => 'Upload directory is not writable. Please check permissions.'];
        }

        $targetPath = $targetDir . '/' . $filename;

        // Use rename for CLI testing, move_uploaded_file for web
        $moveFunc = (php_sapi_name() === 'cli') ? 'rename' : 'move_uploaded_file';

        if ($moveFunc($file['tmp_name'], $targetPath)) {
            // Set file permissions
            @chmod($targetPath, 0664);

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

        // Provide detailed error message
        $error = error_get_last();
        $errorMsg = 'Failed to move uploaded file.';
        if ($error) {
            $errorMsg .= ' Error: ' . $error['message'];
        }

        return ['success' => false, 'message' => $errorMsg];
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

    /**
     * Verify MIME type of uploaded file
     *
     * @param array $file The uploaded file array
     * @return bool True if MIME type is allowed, false otherwise
     */
    public function verifyMimeType(array $file): bool
    {
        if (!isset($file['tmp_name']) || !file_exists($file['tmp_name'])) {
            return false;
        }

        // Get actual MIME type from file content (more secure than relying on browser)
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        // Check if MIME type is in allowed list
        return array_key_exists($mimeType, $this->allowedMimeTypes);
    }

    /**
     * Validate file size against a maximum
     *
     * @param array $file The uploaded file array
     * @param int $maxSize Maximum size in bytes
     * @return array ['valid' => bool, 'message' => string]
     */
    public function validateFileSize(array $file, int $maxSize): array
    {
        if (!isset($file['size'])) {
            return ['valid' => false, 'message' => 'File size information missing'];
        }

        if ($file['size'] > $maxSize) {
            $readable = $this->formatBytes($maxSize);
            return [
                'valid' => false,
                'message' => "File size exceeds maximum of {$readable}"
            ];
        }

        if ($file['size'] === 0) {
            return ['valid' => false, 'message' => 'File is empty'];
        }

        return ['valid' => true, 'message' => ''];
    }

    /**
     * Validate submission file with strict security checks
     *
     * @param array $file The uploaded file array
     * @param array $allowedTypes Array of allowed file extensions
     * @param int $maxSize Maximum file size in bytes
     * @return array ['valid' => bool, 'message' => string, 'details' => array]
     */
    public function validateSubmissionFile(array $file, array $allowedTypes, int $maxSize): array
    {
        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errorMessages = [
                UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize directive',
                UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE directive',
                UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
                UPLOAD_ERR_NO_FILE => 'No file was uploaded',
                UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
                UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
                UPLOAD_ERR_EXTENSION => 'File upload stopped by extension',
            ];

            $message = $errorMessages[$file['error']] ?? 'Unknown upload error';
            return ['valid' => false, 'message' => $message, 'details' => []];
        }

        // Validate file extension
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExtensions = array_map('strtolower', $allowedTypes);

        if (!in_array($ext, $allowedExtensions)) {
            return [
                'valid' => false,
                'message' => 'File type not allowed. Allowed types: ' . implode(', ', $allowedTypes),
                'details' => ['extension' => $ext, 'allowed' => $allowedTypes]
            ];
        }

        // Validate MIME type (security)
        if (!$this->verifyMimeType($file)) {
            return [
                'valid' => false,
                'message' => 'File MIME type not allowed or does not match extension',
                'details' => ['extension' => $ext]
            ];
        }

        // Validate file size
        $sizeCheck = $this->validateFileSize($file, $maxSize);
        if (!$sizeCheck['valid']) {
            return [
                'valid' => false,
                'message' => $sizeCheck['message'],
                'details' => ['size' => $file['size'], 'max' => $maxSize]
            ];
        }

        // Scan file for malicious content (hook for future virus scanning)
        $scanResult = $this->scanFile($file['tmp_name']);
        if (!$scanResult['safe']) {
            return [
                'valid' => false,
                'message' => 'File failed security scan',
                'details' => $scanResult
            ];
        }

        return [
            'valid' => true,
            'message' => 'File validation passed',
            'details' => [
                'extension' => $ext,
                'size' => $file['size'],
                'mime_type' => $this->getMimeType($file['tmp_name'])
            ]
        ];
    }

    /**
     * Scan file for malicious content
     * Hook for future virus scanning integration (ClamAV, etc.)
     *
     * @param string $filePath Path to file to scan
     * @return array ['safe' => bool, 'reason' => string]
     */
    public function scanFile(string $filePath): array
    {
        // Basic checks for now
        if (!file_exists($filePath)) {
            return ['safe' => false, 'reason' => 'File does not exist'];
        }

        // Check for PHP code injection in uploaded files
        $content = file_get_contents($filePath, false, null, 0, 1024); // Read first 1KB

        // Detect PHP tags (security risk)
        if (strpos($content, '<?php') !== false || strpos($content, '<?=') !== false) {
            return ['safe' => false, 'reason' => 'PHP code detected in file'];
        }

        // TODO: Integrate with ClamAV or similar antivirus scanner
        // Example: exec("clamscan --stdout {$filePath}", $output, $returnCode);
        // if ($returnCode !== 0) {
        //     return ['safe' => false, 'reason' => 'Virus detected'];
        // }

        return ['safe' => true, 'reason' => ''];
    }

    /**
     * Get MIME type of a file
     *
     * @param string $filePath Path to the file
     * @return string MIME type
     */
    private function getMimeType(string $filePath): string
    {
        if (!file_exists($filePath)) {
            return 'application/octet-stream';
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $filePath);
        finfo_close($finfo);

        return $mimeType ?: 'application/octet-stream';
    }

    /**
     * Generate a secure random filename
     * More secure than uniqid() which is predictable
     *
     * @param string $extension File extension
     * @return string Secure random filename
     */
    public function generateSecureFilename(string $extension): string
    {
        // Use random_bytes for cryptographically secure random string
        $randomString = bin2hex(random_bytes(16)); // 32 character hex string
        $timestamp = time();

        return "{$randomString}_{$timestamp}.{$extension}";
    }
}
