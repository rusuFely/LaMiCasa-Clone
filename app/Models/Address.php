<?php

class Address
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Obținerea adresei și a numelui utilizatorului
    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT addresses.*, users.name
            FROM addresses
            JOIN users ON addresses.user_id = users.id
            WHERE addresses.user_id = ?"
        );

        $stmt->execute([$userId]);

        $address = $stmt->fetch();

        return $address ?: null;
    }

    // Adăugarea sau actualizarea adresei
    public function save(
        int $userId,
        string $region,
        string $city,
        string $street,
        string $postalCode
    ): void {

        if ($this->findByUserId($userId)) {

            $stmt = $this->db->prepare(
                "UPDATE addresses
                SET region = ?, city = ?, street = ?, postal_code = ?
                WHERE user_id = ?"
            );

            $stmt->execute([
                $region,
                $city,
                $street,
                $postalCode,
                $userId
            ]);
        } else {

            $stmt = $this->db->prepare(
                "INSERT INTO addresses
                (region, city, street, postal_code, user_id)
                VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->execute([
                $region,
                $city,
                $street,
                $postalCode,
                $userId
            ]);
        }
    }
}
