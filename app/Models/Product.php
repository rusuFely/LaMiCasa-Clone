<?php

// Model - operatiunile SQL pentru produse.
class Product
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Returneaza toate produsele.
    public function findAll(): array
    {
        $stmt = $this->db->query(
            "SELECT * FROM products ORDER BY id DESC"
        );

        return $stmt->fetchAll();
    }

    // Returneaza un produs dupa ID, impreuna cu brandul.
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT products.*,
                brands.name AS brand_name,
                brands.slug AS brand_slug
         FROM products
         LEFT JOIN brands
            ON products.brand_id = brands.id
         WHERE products.id = ?
         LIMIT 1"
        );

        $stmt->execute([$id]);

        $product = $stmt->fetch();

        return $product ?: null;
    }
    // Creeaza un produs nou.
    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO products
                (brand_id, slug, name, description, image_path,
                 price, sale_price, stock, is_recommended, sku, barcode)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $data['brand_id'],
            $data['slug'],
            $data['name'],
            $data['description'],
            $data['image_path'],
            $data['price'],
            $data['sale_price'],
            $data['stock'],
            $data['is_recommended'],
            $data['sku'],
            $data['barcode']
        ]);

        return (int) $this->db->lastInsertId();
    }

    // Actualizeaza un produs.
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE products SET
                brand_id = ?,
                slug = ?,
                name = ?,
                description = ?,
                image_path = ?,
                price = ?,
                sale_price = ?,
                stock = ?,
                is_recommended = ?,
                sku = ?,
                barcode = ?
             WHERE id = ?"
        );

        return $stmt->execute([
            $data['brand_id'],
            $data['slug'],
            $data['name'],
            $data['description'],
            $data['image_path'],
            $data['price'],
            $data['sale_price'],
            $data['stock'],
            $data['is_recommended'],
            $data['sku'],
            $data['barcode'],
            $id
        ]);
    }

    // Sterge un produs.
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM products WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }

    // Returneaza categoriile asociate unui produs.
    public function getCategories(int $productId): array
    {
        $stmt = $this->db->prepare(
            "SELECT categories.*
             FROM categories
             INNER JOIN product_categories
                ON categories.id = product_categories.category_id
             WHERE product_categories.product_id = ?"
        );

        $stmt->execute([$productId]);

        return $stmt->fetchAll();
    }

    // Returneaza o categorie dupa ID.
    public function findCategory(int $categoryId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM categories WHERE id = ?"
        );

        $stmt->execute([$categoryId]);

        $category = $stmt->fetch();

        return $category ?: null;
    }

    // Verifica daca brandul exista.
    public function brandExists(int $brandId): bool
    {
        $stmt = $this->db->prepare(
            "SELECT id FROM brands WHERE id = ?"
        );

        $stmt->execute([$brandId]);

        return (bool) $stmt->fetch();
    }

    // Asociaza produsul cu o categorie.
    public function addCategory(
        int $productId,
        int $categoryId
    ): void {

        $stmt = $this->db->prepare(
            "INSERT INTO product_categories
                (product_id, category_id)
             VALUES (?, ?)"
        );

        $stmt->execute([$productId, $categoryId]);
    }

    // Sterge asocierile produsului cu categoriile.
    public function removeCategories(int $productId): void
    {
        $stmt = $this->db->prepare(
            "DELETE FROM product_categories
             WHERE product_id = ?"
        );

        $stmt->execute([$productId]);
    }

    // Verifica daca imaginea mai este utilizata.
    public function hasImage(string $imagePath): bool
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM products
             WHERE image_path = ?"
        );

        $stmt->execute([$imagePath]);

        return (int) $stmt->fetchColumn() > 0;
    }

    // Incepem tranzactia.
    public function beginTransaction(): void
    {
        $this->db->beginTransaction();
    }

    // Confirmam modificarile.
    public function commit(): void
    {
        $this->db->commit();
    }

    // Anulam modificarile daca apare o eroare.
    public function rollback(): void
    {
        if ($this->db->inTransaction()) {
            $this->db->rollBack();
        }
    }
}
