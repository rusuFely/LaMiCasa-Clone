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

    // Returneaza toate brandurile.
    public function getAllBrands(): array
    {
        return $this->brandModel->findAll();
    }

    // Returneaza un brand dupa ID.
    public function getById(int $id): array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException(
                "Invalid brand ID."
            );
        }

        $brand = $this->brandModel->findById($id);

        if (!$brand) {
            throw new RuntimeException(
                "Brand not found."
            );
        }

        return $brand;
    }

    // Validare comuna pentru creare si editare.
    private function validate(
        string $name,
        string $slug
    ): void {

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

    // Sterge logoul daca nu mai este utilizat de niciun brand.
    private function deleteUnusedLogo(?string $logo): void
    {
        if (!$logo) {
            return;
        }

        try {

            if (!$this->brandModel->hasLogo($logo)) {
                ImageUpload::delete($logo, 'brands');
            }
        } catch (Exception $e) {
            error_log($e->getMessage());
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

        try {

            return $this->brandModel->create(
                $name,
                $slug,
                $logo
            );
        } catch (Exception $e) {

            // Daca salvarea in baza de date esueaza,
            // stergem imaginea nou incarcata.
            $this->deleteUnusedLogo($logo);

            throw $e;
        }
    }

    // Modifica un brand.
    public function update(
        int $id,
        string $name,
        string $slug,
        ?array $file = null,
        bool $removeLogo = false
    ): void {

        $brand = $this->getById($id);

        $name = trim($name);
        $slug = trim($slug);

        $this->validate($name, $slug);

        // Retinem logoul vechi.
        $oldLogo = $brand['logo'];

        // Initial pastram logoul existent.
        $logo = $oldLogo;

        // Eliminam logoul daca administratorul a cerut acest lucru.
        if ($removeLogo) {
            $logo = null;
        }

        // Verificam daca a fost incarcat un logo nou.
        $newLogo = ImageUpload::upload($file, 'brands');

        if ($newLogo !== null) {
            $logo = $newLogo;
        }

        try {

            // Salvam modificarile in baza de date.
            $this->brandModel->update(
                $id,
                $name,
                $slug,
                $logo
            );
        } catch (Exception $e) {

            // Daca actualizarea esueaza,
            // stergem doar imaginea nou incarcata.
            $this->deleteUnusedLogo($newLogo);

            throw $e;
        }

        // Stergem logoul vechi doar dupa actualizarea
        // cu succes a brandului.
        if ($oldLogo !== $logo) {
            $this->deleteUnusedLogo($oldLogo);
        }
    }

    // Sterge un brand.
    public function delete(int $id): void
    {
        $brand = $this->getById($id);

        // Nu permitem stergerea daca exista produse asociate.
        if ($this->brandModel->hasProducts($id)) {
            throw new InvalidArgumentException(
                "Cannot delete a brand that has associated products."
            );
        }

        // Stergem brandul din baza de date.
        $this->brandModel->delete($id);

        // Stergem logoul daca nu mai este utilizat.
        $this->deleteUnusedLogo($brand['logo']);
    }
}
