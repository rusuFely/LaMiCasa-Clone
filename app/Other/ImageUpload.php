<?php

// Clasa responsabila de incarcarea imaginilor.
class ImageUpload
{
    public static function upload(
        ?array $file,
        string $folder
    ): ?string {

        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException(
                "Image upload failed."
            );
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            throw new InvalidArgumentException(
                "Image must not exceed 2 MB."
            );
        }

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
            'image/avif' => 'avif',
            'image/bmp' => 'bmp',
            'image/x-ms-bmp' => 'bmp',
            'image/x-icon' => 'ico',
            'image/vnd.microsoft.icon' => 'ico',
            'image/svg+xml' => 'svg'
        ];

        $mimeType = mime_content_type($file['tmp_name']);

        if (!isset($allowedTypes[$mimeType])) {
            throw new InvalidArgumentException(
                "Unsupported or invalid image."
            );
        }

        $fileName = uniqid('image_') . '.' . $allowedTypes[$mimeType];

        $directory = __DIR__ . '/../../public/assets/' . $folder . '/';

        if (!move_uploaded_file(
            $file['tmp_name'],
            $directory . $fileName
        )) {
            throw new RuntimeException(
                "Failed to save image."
            );
        }

        return '/assets/' . $folder . '/' . $fileName;
    }
}
