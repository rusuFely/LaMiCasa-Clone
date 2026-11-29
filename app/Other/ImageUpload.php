<?php

// Clasa responsabila de incarcarea si stergerea imaginilor.
class ImageUpload
{
    // Incarca o imagine.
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

    // Sterge o imagine din folderul indicat.
    public static function delete(
        ?string $imagePath,
        string $folder
    ): void {

        // Daca nu exista imagine, nu avem ce sterge.
        if (!$imagePath) {
            return;
        }

        // Verificam daca imaginea apartine folderului permis.
        $fileName = basename($imagePath);

        $expectedPath = '/assets/' . $folder . '/' . $fileName;

        if ($imagePath !== $expectedPath) {
            return;
        }

        // Construim calea fizica spre imagine.
        $filePath = __DIR__ . '/../../public' . $imagePath;

        // Stergem imaginea daca exista.
        if (is_file($filePath) && !is_link($filePath)) {

            if (!unlink($filePath)) {
                error_log("Failed to delete image: " . $imagePath);
            }
        }
    }
}
