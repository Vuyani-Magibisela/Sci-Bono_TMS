<?php

namespace App\Models;

/**
 * Resource Model
 *
 * Represents a downloadable resource (PDF, document, video) attached to a course or lesson.
 */
class Resource
{
    public int $id;
    public ?int $course_id;
    public ?int $lesson_id;
    public string $title;
    public string $file_name;
    public string $file_path;
    public string $file_type;
    public int $file_size;
    public int $download_count;
    public string $created_at;
    public ?string $updated_at;

    /**
     * Get public URL for the resource file
     */
    public function getFileUrl(): string
    {
        // Files are stored in storage/uploads/resources/ and symlinked to public/uploads/resources/
        return '/uploads/resources/' . $this->file_name;
    }

    /**
     * Get formatted file size (e.g., "2.5 MB", "150 KB")
     */
    public function getFormattedSize(): string
    {
        $bytes = $this->file_size;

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
     * Get icon class based on file type
     */
    public function getIcon(): string
    {
        $extension = strtolower(pathinfo($this->file_name, PATHINFO_EXTENSION));

        $iconMap = [
            'pdf' => 'file-pdf',
            'doc' => 'file-word',
            'docx' => 'file-word',
            'xls' => 'file-excel',
            'xlsx' => 'file-excel',
            'ppt' => 'file-powerpoint',
            'pptx' => 'file-powerpoint',
            'zip' => 'file-archive',
            'rar' => 'file-archive',
            '7z' => 'file-archive',
            'mp4' => 'file-video',
            'avi' => 'file-video',
            'mov' => 'file-video',
            'mp3' => 'file-audio',
            'wav' => 'file-audio',
            'jpg' => 'file-image',
            'jpeg' => 'file-image',
            'png' => 'file-image',
            'gif' => 'file-image',
            'txt' => 'file-text',
            'csv' => 'file-csv',
        ];

        return $iconMap[$extension] ?? 'file';
    }

    /**
     * Check if resource is an image
     */
    public function isImage(): bool
    {
        $extension = strtolower(pathinfo($this->file_name, PATHINFO_EXTENSION));
        return in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']);
    }

    /**
     * Check if resource is a video
     */
    public function isVideo(): bool
    {
        $extension = strtolower(pathinfo($this->file_name, PATHINFO_EXTENSION));
        return in_array($extension, ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm']);
    }

    /**
     * Check if resource is a document
     */
    public function isDocument(): bool
    {
        $extension = strtolower(pathinfo($this->file_name, PATHINFO_EXTENSION));
        return in_array($extension, ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt']);
    }
}
