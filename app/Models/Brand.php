<?php

class Brand
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Returneaza toate brandurile in ordinea ID-urilor.
    public function findAll(): array
    {
        $stmt = $this->db->query(
            "SELECT * FROM brands ORDER BY id ASC"
        );

        return $stmt->fetchAll();
    }

    // Returneaza un brand dupa ID.
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM brands WHERE id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    // Creeaza un brand.
    public function create(
        string $name,
        string $slug,
        ?string $logo
    ): int {

        $stmt = $this->db->prepare(
            "INSERT INTO brands (name, slug, logo)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([$name, $slug, $logo]);

        return (int) $this->db->lastInsertId();
    }

    // Modifica un brand.
    public function update(
        int $id,
        string $name,
        string $slug,
        ?string $logo
    ): void {

        $stmt = $this->db->prepare(
            "UPDATE brands
             SET name = ?, slug = ?, logo = ?
             WHERE id = ?"
        );

        $stmt->execute([$name, $slug, $logo, $id]);
    }

    // Verifica daca brandul are produse asociate.
    public function hasProducts(int $id): bool
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM products
             WHERE brand_id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetchColumn() > 0;
    }

    // Verifica daca logoul mai este utilizat.
    public function hasLogo(string $logo): bool
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM brands
             WHERE logo = ?"
        );

        $stmt->execute([$logo]);

        return $stmt->fetchColumn() > 0;
    }

    // Sterge un brand.
    public function delete(int $id): void
    {
        $stmt = $this->db->prepare(
            "DELETE FROM brands WHERE id = ?"
        );

        $stmt->execute([$id]);
    }
}
