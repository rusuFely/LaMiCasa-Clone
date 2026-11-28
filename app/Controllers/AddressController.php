<?php

require_once __DIR__ . '/../Models/Address.php';
require_once __DIR__ . '/../Services/AddressService.php';

class AddressController
{
    // Obținerea adresei
    public static function me(PDO $pdo): void
    {
        if (!isset($_SESSION['user_id'])) {
            self::jsonResponse([
                'success' => false,
                'message' => 'Trebuie să vă autentificați.'
            ], 401);
        }

        try {
            $addressModel = new Address($pdo);
            $addressService = new AddressService($addressModel);

            $address = $addressService->getByUserId(
                (int) $_SESSION['user_id']
            );

            self::jsonResponse([
                'success' => true,
                'address' => $address
            ]);
        } catch (PDOException $e) {

            error_log($e->getMessage());

            self::jsonResponse([
                'success' => false,
                'message' => 'Adresa nu a putut fi încărcată.'
            ], 500);
        }
    }

    // Salvarea adresei
    public static function save(PDO $pdo): void
    {
        if (!isset($_SESSION['user_id'])) {
            self::jsonResponse([
                'success' => false,
                'message' => 'Trebuie să vă autentificați.'
            ], 401);
        }

        $data = self::getRequestData();

        $userId = (int) $_SESSION['user_id'];
        $region = trim($data['region'] ?? '');
        $city = trim($data['city'] ?? '');
        $street = trim($data['street'] ?? '');
        $postalCode = trim($data['postal_code'] ?? '');

        try {
            $addressModel = new Address($pdo);
            $addressService = new AddressService($addressModel);

            $addressService->save(
                $userId,
                $region,
                $city,
                $street,
                $postalCode
            );

            self::jsonResponse([
                'success' => true,
                'message' => 'Adresa a fost salvată cu succes.'
            ]);
        } catch (PDOException $e) {

            error_log($e->getMessage());

            self::jsonResponse([
                'success' => false,
                'message' => 'Adresa nu a putut fi salvată.'
            ], 500);
        } catch (Exception $e) {

            self::jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    private static function getRequestData(): array
    {
        $input = file_get_contents('php://input');

        if (!$input) {
            return [];
        }

        $data = json_decode($input, true);

        return is_array($data) ? $data : [];
    }

    private static function jsonResponse(
        array $data,
        int $statusCode = 200
    ): void {

        http_response_code($statusCode);

        header('Content-Type: application/json');

        echo json_encode($data);

        exit;
    }
}
