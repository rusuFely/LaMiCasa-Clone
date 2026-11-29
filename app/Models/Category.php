<?php

// Model - operatiunile SQL pentru tabelul categories.
class Category
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Returneaza toate categoriile.
    public function findAll(): array
    {
        $stmt = $this->db->query(
            "SELECT * FROM categories ORDER BY id ASC"
        );

        return $stmt->fetchAll();
    }

    // Returneaza o categorie dupa ID.
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM categories WHERE id = ? LIMIT 1"
        );

        $stmt->execute([$id]);

        $category = $stmt->fetch();

        return $category ?: null;
    }

    // Returneaza subcategoriile unei categorii.
    public function findChildren(int $parentId): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM categories
             WHERE parent_id = ?
             ORDER BY name ASC"
        );

        $stmt->execute([$parentId]);

        return $stmt->fetchAll();
    }

    // Returneaza produsele categoriei si ale subcategoriilor
    // din maximum trei niveluri.
    public function findProducts(int $categoryId): array
    {
        $stmt = $this->db->prepare("
            SELECT DISTINCT products.*
            FROM products, product_categories, categories
            WHERE products.id = product_categories.product_id
            AND product_categories.category_id = categories.id
            AND (
                categories.id = ?
                OR categories.parent_id = ?
                OR categories.parent_id IN (
                    SELECT id FROM categories WHERE parent_id = ?
                )
            )
        ");

        $stmt->execute([
            $categoryId,
            $categoryId,
            $categoryId
        ]);

        return $stmt->fetchAll();
    }

    // Creeaza o categorie.
    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO categories
            (name, slug, parent_id, is_featured)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([
            $data['name'],
            $data['slug'],
            $data['parent_id'],
            $data['is_featured']
        ]);

        return (int) $this->db->lastInsertId();
    }

    // Modifica o categorie.
    public function update(int $id, array $data): void
    {
        $stmt = $this->db->prepare("
            UPDATE categories
            SET name = ?,
                slug = ?,
                parent_id = ?,
                is_featured = ?
            WHERE id = ?
        ");

        $stmt->execute([
            $data['name'],
            $data['slug'],
            $data['parent_id'],
            $data['is_featured'],
            $id
        ]);
    }

    // Verifica daca o categorie are subcategorii.
    public function hasChildren(int $id): bool
    {
        $stmt = $this->db->prepare("
        SELECT COUNT(*)
        FROM categories
        WHERE parent_id = ?
    ");

        $stmt->execute([$id]);

        return $stmt->fetchColumn() > 0;
    }

    // Verifica daca o categorie are produse asociate.
    public function hasProducts(int $id): bool
    {
        $stmt = $this->db->prepare("
        SELECT COUNT(*)
        FROM product_categories
        WHERE category_id = ?
    ");

        $stmt->execute([$id]);

        return $stmt->fetchColumn() > 0;
    }

    // Sterge o categorie.
    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("
        DELETE FROM categories
        WHERE id = ?
    ");

        $stmt->execute([$id]);
    }
}
