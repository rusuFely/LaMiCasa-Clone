<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../Services/CategoryService.php';

// Controller - gestioneaza cererile HTTP pentru categorii.
class CategoryController extends BaseController
{

    // Initializam serviciul pentru categorii.
    private static function service(PDO $pdo): CategoryService
    {
        return new CategoryService(new Category($pdo));
    }

    // GET - toate categoriile.
    public static function index(PDO $pdo): void
    {
        try {
            $categories = self::service($pdo)->getAllCategories();

            self::jsonResponse([
                'success' => true,
                'categories' => $categories
            ]);
        } catch (Exception $e) {
            error_log($e->getMessage());

            self::jsonResponse([
                'success' => false,
                'message' => 'Failed to load categories.'
            ], 500);
        }
    }

    // GET - o categorie dupa ID.
    public static function show(PDO $pdo, int $id): void
    {
        try {
            $category = self::service($pdo)->getById($id);

            self::jsonResponse([
                'success' => true,
                'category' => $category
            ]);
        } catch (InvalidArgumentException $e) {
            self::jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        } catch (PDOException $e) {
            error_log($e->getMessage());

            self::jsonResponse([
                'success' => false,
                'message' => 'Failed to load category.'
            ], 500);
        } catch (RuntimeException $e) {
            self::jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }
    }

    // GET - subcategoriile unei categorii.
    public static function children(
        PDO $pdo,
        int $parentId
    ): void {
        try {
            $categories = self::service($pdo)->getChildren(
                $parentId
            );

            self::jsonResponse([
                'success' => true,
                'categories' => $categories
            ]);
        } catch (InvalidArgumentException $e) {
            self::jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        } catch (PDOException $e) {
            error_log($e->getMessage());

            self::jsonResponse([
                'success' => false,
                'message' => 'Failed to load subcategories.'
            ], 500);
        } catch (RuntimeException $e) {
            self::jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }
    }

    // GET - produsele unei categorii.
    public static function products(
        PDO $pdo,
        int $categoryId
    ): void {
        try {
            $products = self::service($pdo)->getProducts(
                $categoryId
            );

            self::jsonResponse([
                'success' => true,
                'products' => $products
            ]);
        } catch (InvalidArgumentException $e) {
            self::jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        } catch (PDOException $e) {
            error_log($e->getMessage());

            self::jsonResponse([
                'success' => false,
                'message' => 'Failed to load products.'
            ], 500);
        } catch (RuntimeException $e) {
            self::jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }
    }

    // POST - creare sau actualizare categorie (ADMIN).
    public static function store(
        PDO $pdo,
        ?int $id = null
    ): void {

        self::requireAdmin($pdo);

        try {
            $data = self::getRequestData();
            $service = self::service($pdo);

            // Crearea categoriei.
            if ($id === null) {
                $id = $service->create($data);

                self::jsonResponse([
                    'success' => true,
                    'message' => 'Category created successfully.',
                    'category_id' => $id
                ], 201);
            }

            // Actualizarea categoriei.
            $service->update($id, $data);

            self::jsonResponse([
                'success' => true,
                'message' => 'Category updated successfully.'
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
                    'message' => 'Category slug already exists.'
                ], 409);
            }

            error_log($e->getMessage());

            self::jsonResponse([
                'success' => false,
                'message' => 'Failed to save category.'
            ], 500);
        } catch (RuntimeException $e) {
            self::jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        } catch (Exception $e) {
            error_log($e->getMessage());

            self::jsonResponse([
                'success' => false,
                'message' => 'Failed to save category.'
            ], 500);
        }
    }

    // DELETE - stergere categorie (ADMIN).
    public static function destroy(PDO $pdo, int $id): void
    {

        self::requireAdmin($pdo);

        try {

            self::service($pdo)->delete($id);

            self::jsonResponse([
                'success' => true,
                'message' => 'Category deleted successfully.'
            ]);
        } catch (InvalidArgumentException $e) {

            self::jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        } catch (PDOException $e) {

            error_log($e->getMessage());

            self::jsonResponse([
                'success' => false,
                'message' => 'Failed to delete category.'
            ], 500);
        } catch (RuntimeException $e) {

            self::jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        } catch (Exception $e) {

            error_log($e->getMessage());

            self::jsonResponse([
                'success' => false,
                'message' => 'Failed to delete category.'
            ], 500);
        }
    }
}
