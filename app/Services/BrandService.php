<?php

require_once __DIR__ . '/../Models/Brand.php';

class BrandService
{
    private Brand $brandModel;

    public function __construct(Brand $brandModel)
    {
        $this->brandModel = $brandModel;
    }

    public function getAllBrands(): array
    {
        return $this->brandModel->findAll();
    }

    // Validare comuna pentru creare si editare.
    private function validate(string $name, string $slug): void
    {
        if ($name === '' || $slug === '') {
            throw new InvalidArgumentException(
                "Brand name and slug are required."
            );
        }

        if (mb_strlen($name) > 150 || mb_strlen($slug) > 150) {
            throw new InvalidArgumentException(
                "Brand name or slug is too long."
            );
        }

        if (!preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $slug)) {
            throw new InvalidArgumentException(
                "Invalid brand slug."
            );
        }
    }

    // Incarca imaginea si returneaza calea acesteia.
    private function uploadLogo(?array $file): ?string
    {
        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException(
                "Logo upload failed."
            );
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            throw new InvalidArgumentException(
                "Logo must not exceed 2 MB."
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

        $fileName = uniqid('brand_') . '.' . $allowedTypes[$mimeType];

        $directory = __DIR__ . '/../../public/assets/brands/';

        if (!move_uploaded_file(
            $file['tmp_name'],
            $directory . $fileName
        )) {
            throw new RuntimeException(
                "Failed to save logo."
            );
        }

        return '/assets/brands/' . $fileName;
    }

    // Creeaza un brand.
    public function create(
        string $name,
        string $slug,
        ?array $file = null
    ): int {
        $name = trim($name);
        $slug = trim($slug);

        $this->validate($name, $slug);

        $logo = $this->uploadLogo($file);

        return $this->brandModel->create($name, $slug, $logo);
    }

    // Modifica un brand.
    public function update(
        int $id,
        string $name,
        string $slug,
        ?array $file = null,
        bool $removeLogo = false
    ): void {

        $brand = $this->brandModel->findById($id);

        if (!$brand) {
            throw new InvalidArgumentException(
                "Brand not found."
            );
        }

        $name = trim($name);
        $slug = trim($slug);

        $this->validate($name, $slug);

        // Pastram logoul existent.
        $logo = $brand['logo'];

        // Eliminam logoul daca administratorul a cerut acest lucru.
        if ($removeLogo) {
            $logo = null;
        }

        // Daca a fost incarcat un logo nou, il folosim pe acesta.
        $newLogo = $this->uploadLogo($file);

        if ($newLogo !== null) {
            $logo = $newLogo;
        }

        $this->brandModel->update($id, $name, $slug, $logo);
    }
}
