<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../Services/ProductService.php';

// Controller - gestioneaza cererile HTTP pentru produse.
class ProductController extends BaseController
{
    private static function service(PDO $pdo): ProductService
    {
        $productModel = new Product($pdo);

        return new ProductService($productModel);
    }

    // Obtine datele din formular sau JSON.
    private static function productData(): array
    {
        $data = !empty($_POST)
            ? $_POST
            : self::getRequestData();

        // Verificam formatul categoriilor.
        if (array_key_exists('category_ids', $data)) {

            if (!is_array($data['category_ids'])) {
                throw new InvalidArgumentException(
                    "Categories must be an array."
                );
            }
        }

        // Formularul poate fi trimis fara categorii bifate.
        if (isset($data['categories_submitted'])) {
            $data['category_ids'] = $data['category_ids'] ?? [];
        }

        return $data;
    }

    // GET - toate produsele.
    public static function index(PDO $pdo): void
    {
        try {
            $products = self::service($pdo)->getAllProducts();

            self::jsonResponse([
                'success' => true,
                'products' => $products
            ]);
        } catch (Exception $e) {

            error_log($e->getMessage());

            self::jsonResponse([
                'success' => false,
                'message' => 'Failed to load products.'
            ], 500);
        }
    }

    // GET - un produs dupa ID.
    public static function show(PDO $pdo, int $id): void
    {
        try {
            $product = self::service($pdo)->getById($id);

            self::jsonResponse([
                'success' => true,
                'product' => $product
            ]);
        } catch (Exception $e) {

            self::handleError($e);
        }
    }

    // POST - creare produs.
    public static function store(PDO $pdo): void
    {
        self::requireAdmin($pdo);

        try {
            $data = self::productData();

            $file = $_FILES['image'] ?? null;

            $id = self::service($pdo)->create($data, $file);

            self::jsonResponse([
                'success' => true,
                'message' => 'Product created successfully.',
                'product_id' => $id
            ], 201);
        } catch (Exception $e) {

            self::handleError($e);
        }
    }

    // POST sau PUT - actualizare produs.
    public static function update(PDO $pdo, int $id): void
    {
        self::requireAdmin($pdo);

        try {
            $data = self::productData();

            $file = $_FILES['image'] ?? null;

            self::service($pdo)->update($id, $data, $file);

            self::jsonResponse([
                'success' => true,
                'message' => 'Product updated successfully.'
            ]);
        } catch (Exception $e) {

            self::handleError($e);
        }
    }

    // DELETE - stergere produs.
    public static function destroy(PDO $pdo, int $id): void
    {
        self::requireAdmin($pdo);

        try {
            self::service($pdo)->delete($id);

            self::jsonResponse([
                'success' => true,
                'message' => 'Product deleted successfully.'
            ]);
        } catch (Exception $e) {

            self::handleError($e);
        }
    }

    // Gestioneaza erorile operatiunilor cu produse.
    private static function handleError(Exception $e): void
    {
        if ($e instanceof InvalidArgumentException) {

            self::jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }

        if ($e instanceof PDOException) {

            $errorCode = $e->errorInfo[1] ?? null;

            // Slug sau SKU duplicat.
            if ((int) $errorCode === 1062) {

                self::jsonResponse([
                    'success' => false,
                    'message' => 'Product slug or SKU already exists.'
                ], 409);
            }

            // Produsul este utilizat in alte tabele.
            if ((int) $errorCode === 1451) {

                self::jsonResponse([
                    'success' => false,
                    'message' => 'Product cannot be deleted.'
                ], 409);
            }
        }

        if (
            $e instanceof RuntimeException &&
            $e->getMessage() === 'Product not found.'
        ) {
            self::jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }

        error_log($e->getMessage());

        self::jsonResponse([
            'success' => false,
            'message' => 'Product operation failed.'
        ], 500);
    }
}
