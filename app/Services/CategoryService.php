<?php

require_once __DIR__ . '/../Models/Category.php';

// Service - logica aplicatiei pentru categorii.
class CategoryService
{
    private Category $categoryModel;

    public function __construct(Category $categoryModel)
    {
        $this->categoryModel = $categoryModel;
    }

    // Obtinem toate categoriile.
    public function getAllCategories(): array
    {
        return $this->categoryModel->findAll();
    }

    // Obtinem o categorie dupa ID.
    public function getById(int $id): array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException(
                "Invalid category id."
            );
        }

        $category = $this->categoryModel->findById($id);

        if (!$category) {
            throw new RuntimeException(
                "Category not found."
            );
        }

        return $category;
    }

    // Obtinem subcategoriile unei categorii.
    public function getChildren(int $parentId): array
    {
        $this->getById($parentId);

        return $this->categoryModel->findChildren($parentId);
    }

    // Obtinem produsele unei categorii.
    public function getProducts(int $categoryId): array
    {
        $this->getById($categoryId);

        return $this->categoryModel->findProducts($categoryId);
    }

    // Validarea datelor categoriei.
    private function validate(
        array $data,
        ?int $id = null
    ): array {

        $name = trim($data['name'] ?? '');
        $slug = trim($data['slug'] ?? '');

        if ($name === '' || $slug === '') {
            throw new InvalidArgumentException(
                "Category name and slug are required."
            );
        }

        if (mb_strlen($name) > 150 || mb_strlen($slug) > 150) {
            throw new InvalidArgumentException(
                "Category name or slug is too long."
            );
        }

        if (!preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $slug)) {
            throw new InvalidArgumentException(
                "Invalid category slug."
            );
        }

        $parentId = null;

        if (
            isset($data['parent_id']) &&
            $data['parent_id'] !== ''
        ) {
            $parentId = filter_var(
                $data['parent_id'],
                FILTER_VALIDATE_INT
            );

            if ($parentId === false || $parentId <= 0) {
                throw new InvalidArgumentException(
                    "Invalid parent category."
                );
            }

            // Verificam ierarhia categoriei.
            $currentId = $parentId;
            $visited = [];

            while ($currentId !== null) {

                // Prevenim ierarhiile circulare.
                if (
                    $currentId === $id ||
                    in_array($currentId, $visited, true)
                ) {
                    throw new InvalidArgumentException(
                        "Invalid category hierarchy."
                    );
                }

                $visited[] = $currentId;

                $parent = $this->categoryModel->findById(
                    $currentId
                );

                if (!$parent) {
                    throw new InvalidArgumentException(
                        "Parent category not found."
                    );
                }

                $currentId = $parent['parent_id'] !== null
                    ? (int) $parent['parent_id']
                    : null;
            }
        }

        return [
            'name' => $name,
            'slug' => $slug,
            'parent_id' => $parentId,
            'is_featured' => !empty($data['is_featured']) ? 1 : 0
        ];
    }

    // Creeaza o categorie.
    public function create(array $data): int
    {
        $data = $this->validate($data);

        return $this->categoryModel->create($data);
    }

    // Modifica o categorie.
    public function update(int $id, array $data): void
    {
        $this->getById($id);

        $data = $this->validate($data, $id);

        $this->categoryModel->update($id, $data);
    }

    // Sterge o categorie daca nu are dependente.
    public function delete(int $id): void
    {

        // Verificam daca exista categoria.
        $this->getById($id);

        // Verificam subcategoriile.
        if ($this->categoryModel->hasChildren($id)) {
            throw new InvalidArgumentException(
                "Cannot delete a category that has subcategories."
            );
        }

        // Verificam produsele asociate.
        if ($this->categoryModel->hasProducts($id)) {
            throw new InvalidArgumentException(
                "Cannot delete a category that has associated products."
            );
        }

        $this->categoryModel->delete($id);
    }
}
