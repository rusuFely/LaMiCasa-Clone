<?php

require_once __DIR__ . '/../Models/Brand.php';
require_once __DIR__ . '/../Other/ImageUpload.php';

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

    // Creeaza un brand.
    public function create(
        string $name,
        string $slug,
        ?array $file = null
    ): int {
        $name = trim($name);
        $slug = trim($slug);

        $this->validate($name, $slug);
        $logo = ImageUpload::upload($file, 'brands');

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
        $newLogo = ImageUpload::upload($file, 'brands');
        if ($newLogo !== null) {
            $logo = $newLogo;
        }

        $this->brandModel->update($id, $name, $slug, $logo);
    }
}
