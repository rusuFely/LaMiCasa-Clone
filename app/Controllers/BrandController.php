<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../Services/BrandService.php';

class BrandController extends BaseController
{

    private static function service(PDO $pdo): BrandService
    {
        $brandModel = new Brand($pdo);

        return new BrandService($brandModel);
    }

    // GET - toate brandurile.
    public static function index(PDO $pdo): void
    {
        try {
            $brands = self::service($pdo)->getAllBrands();

            self::jsonResponse([
                'success' => true,
                'brands' => $brands
            ]);
        } catch (Exception $e) {
            error_log($e->getMessage());

            self::jsonResponse([
                'success' => false,
                'message' => 'Failed to load brands.'
            ], 500);
        }
    }

    // Creeaza sau modifica un brand.
    public static function store(PDO $pdo, ?int $id = null): void
    {
        self::requireAdmin($pdo);

        try {
            // Date din formular sau dintr-o cerere JSON.
            $data = !empty($_POST) ? $_POST : self::getRequestData();

            $name = $data['name'] ?? '';
            $slug = $data['slug'] ?? '';
            $logo = $_FILES['logo'] ?? null;
            $removeLogo = ($data['remove_logo'] ?? '0') === '1';

            $service = self::service($pdo);

            if ($id === null) {
                $id = $service->create($name, $slug, $logo);

                self::jsonResponse([
                    'success' => true,
                    'message' => 'Brand created successfully.',
                    'brand_id' => $id
                ], 201);
            }

            $service->update($id, $name, $slug, $logo, $removeLogo);

            self::jsonResponse([
                'success' => true,
                'message' => 'Brand updated successfully.'
            ]);
        } catch (InvalidArgumentException $e) {
            self::jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? null) === 1062) {
                self::jsonResponse([
                    'success' => false,
                    'message' => 'Brand name or slug already exists.'
                ], 409);
            }

            error_log($e->getMessage());

            self::jsonResponse([
                'success' => false,
                'message' => 'Failed to save brand.'
            ], 500);
        } catch (Exception $e) {
            error_log($e->getMessage());

            self::jsonResponse([
                'success' => false,
                'message' => 'Failed to save brand.'
            ], 500);
        }
    }
}
