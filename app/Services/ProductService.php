<?php

require_once __DIR__ . '/../Models/Product.php';
require_once __DIR__ . '/../Other/ImageUpload.php';

// Service - logica aplicatiei pentru produse.
class ProductService
{
    private Product $productModel;

    public function __construct(Product $productModel)
    {
        $this->productModel = $productModel;
    }

    // Returneaza toate produsele.
    public function getAllProducts(): array
    {
        return $this->productModel->findAll();
    }

    // Returneaza produsul impreuna cu categoriile sale.
    public function getById(int $id): array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException(
                "Invalid product id."
            );
        }

        $product = $this->productModel->findById($id);

        if (!$product) {
            throw new RuntimeException(
                "Product not found."
            );
        }

        $product['categories'] =
            $this->productModel->getCategories($id);

        return $product;
    }

    // Verifica datele produsului.
    private function validateProduct(array $data): array
    {
        $name = trim((string) ($data['name'] ?? ''));
        $slug = trim((string) ($data['slug'] ?? ''));

        $description = trim((string) ($data['description'] ?? ''));
        $sku = trim((string) ($data['sku'] ?? ''));
        $barcode = trim((string) ($data['barcode'] ?? ''));

        // Validarea denumirii.
        if ($name === '' || mb_strlen($name) > 100) {
            throw new InvalidArgumentException(
                "Product name is required and must not exceed 100 characters."
            );
        }

        // Validarea slug-ului.
        if (
            strlen($slug) > 255 ||
            !preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $slug)
        ) {
            throw new InvalidArgumentException(
                "Invalid product slug."
            );
        }

        // Validarea brandului.
        $brandId = $data['brand_id'] ?? null;

        if ($brandId === '') {
            $brandId = null;
        }

        if ($brandId !== null) {

            if (
                filter_var($brandId, FILTER_VALIDATE_INT) === false ||
                (int) $brandId <= 0 ||
                !$this->productModel->brandExists((int) $brandId)
            ) {
                throw new InvalidArgumentException(
                    "Invalid brand."
                );
            }

            $brandId = (int) $brandId;
        }

        // Validarea pretului.
        $price = $data['price'] ?? null;

        if (
            !is_numeric($price) ||
            (float) $price <= 0 ||
            (float) $price > 99999999.99
        ) {
            throw new InvalidArgumentException(
                "Invalid product price."
            );
        }

        // Validarea pretului redus.
        $salePrice = $data['sale_price'] ?? null;

        if ($salePrice === '') {
            $salePrice = null;
        }

        if (
            $salePrice !== null &&
            (
                !is_numeric($salePrice) ||
                (float) $salePrice <= 0 ||
                (float) $salePrice >= (float) $price
            )
        ) {
            throw new InvalidArgumentException(
                "Sale price must be lower than the product price."
            );
        }

        // Validarea stocului.
        $stock = $data['stock'] ?? 0;

        if (
            filter_var($stock, FILTER_VALIDATE_INT) === false ||
            (int) $stock < 0 ||
            (int) $stock > 2147483647
        ) {
            throw new InvalidArgumentException(
                "Invalid product stock."
            );
        }

        // Validarea codurilor produsului.
        if (mb_strlen($sku) > 100 || mb_strlen($barcode) > 100) {
            throw new InvalidArgumentException(
                "SKU or barcode is too long."
            );
        }

        return [
            'brand_id' => $brandId,
            'slug' => $slug,
            'name' => $name,
            'description' => $description === '' ? null : $description,
            'image_path' => null,
            'price' => round((float) $price, 2),
            'sale_price' => $salePrice === null
                ? null
                : round((float) $salePrice, 2),
            'stock' => (int) $stock,
            'is_recommended' => !empty($data['is_recommended']) ? 1 : 0,
            'sku' => $sku === '' ? null : $sku,
            'barcode' => $barcode === '' ? null : $barcode
        ];
    }

    // Verifica toate categoriile selectate.
    // Adauga automat si categoriile parinte.
    private function validateCategories(array $categoryIds): array
    {
        $result = [];

        foreach ($categoryIds as $categoryId) {

            if (
                filter_var($categoryId, FILTER_VALIDATE_INT) === false ||
                (int) $categoryId <= 0
            ) {
                throw new InvalidArgumentException(
                    "Invalid category id."
                );
            }

            $categoryId = (int) $categoryId;

            // Parcurgem categoria si parintii ei.
            while ($categoryId !== null) {

                // Categoria a fost deja adaugata.
                if (in_array($categoryId, $result, true)) {
                    break;
                }

                $category =
                    $this->productModel->findCategory($categoryId);

                if (!$category) {
                    throw new InvalidArgumentException(
                        "Category not found."
                    );
                }

                $result[] = $categoryId;

                // Trecem la categoria parinte.
                $categoryId = $category['parent_id'] === null
                    ? null
                    : (int) $category['parent_id'];
            }
        }

        return $result;
    }

    // Sterge imaginea daca nu mai este folosita.
    private function deleteUnusedImage(?string $imagePath): void
    {
        if (!$imagePath) {
            return;
        }

        try {
            if (!$this->productModel->hasImage($imagePath)) {
                ImageUpload::delete($imagePath, 'products');
            }
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }

    // Creeaza un produs nou.
    public function create(
        array $data,
        ?array $file = null
    ): int {

        $categoryIds = $this->validateCategories(
            $data['category_ids'] ?? []
        );

        $data = $this->validateProduct($data);

        // Incarcam imaginea.
        $imagePath = ImageUpload::upload($file, 'products');

        $data['image_path'] = $imagePath;

        try {
            // Incepem tranzactia.
            $this->productModel->beginTransaction();

            // Salvam produsul.
            $productId = $this->productModel->create($data);

            // Salvam toate categoriile produsului.
            foreach ($categoryIds as $categoryId) {

                $this->productModel->addCategory(
                    $productId,
                    $categoryId
                );
            }

            // Confirmam modificarile.
            $this->productModel->commit();

            return $productId;
        } catch (Exception $e) {

            // Anulam modificarile.
            $this->productModel->rollback();

            // Stergem imaginea incarcata.
            ImageUpload::delete($imagePath, 'products');

            throw $e;
        }
    }

    // Actualizeaza un produs.
    public function update(
        int $id,
        array $data,
        ?array $file = null
    ): void {

        // Obtinem produsul existent.
        $product = $this->getById($id);

        $oldImage = $product['image_path'];

        // Verificam daca au fost trimise categorii noi.
        $updateCategories = array_key_exists(
            'category_ids',
            $data
        );

        $categoryIds = [];

        if ($updateCategories) {
            $categoryIds = $this->validateCategories(
                $data['category_ids']
            );
        }

        $removeImage = !empty($data['remove_image']);

        $data = $this->validateProduct($data);

        // Pastram imaginea existenta.
        $data['image_path'] = $oldImage;

        // Daca administratorul a cerut eliminarea imaginii.
        if ($removeImage) {
            $data['image_path'] = null;
        }

        // Verificam daca a fost incarcata o imagine noua.
        $newImage = ImageUpload::upload($file, 'products');

        if ($newImage !== null) {
            $data['image_path'] = $newImage;
        }

        try {
            $this->productModel->beginTransaction();

            // Actualizam produsul.
            $this->productModel->update($id, $data);

            if ($updateCategories) {

                // Eliminam asocierile vechi.
                $this->productModel->removeCategories($id);

                // Adaugam categoriile selectate.
                foreach ($categoryIds as $categoryId) {

                    $this->productModel->addCategory(
                        $id,
                        $categoryId
                    );
                }
            }

            $this->productModel->commit();
        } catch (Exception $e) {

            $this->productModel->rollback();

            ImageUpload::delete($newImage, 'products');

            throw $e;
        }

        // Stergem imaginea veche dupa actualizarea cu succes.
        if ($oldImage !== $data['image_path']) {
            $this->deleteUnusedImage($oldImage);
        }
    }

    // Sterge un produs.
    public function delete(int $id): void
    {
        $product = $this->getById($id);

        try {
            $this->productModel->beginTransaction();

            // Stergem legaturile cu categoriile.
            $this->productModel->removeCategories($id);

            // Stergem produsul.
            $this->productModel->delete($id);

            $this->productModel->commit();
        } catch (Exception $e) {

            $this->productModel->rollback();

            throw $e;
        }

        // Stergem imaginea produsului.
        $this->deleteUnusedImage($product['image_path']);
    }
}
