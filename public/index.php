<?php

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Controllers/UserController.php';
require_once __DIR__ . '/../app/Controllers/ProductController.php';
require_once __DIR__ . '/../app/Controllers/CategoryController.php';
require_once __DIR__ . '/../app/Controllers/AddressController.php';
require_once __DIR__ . '/../app/Controllers/BrandController.php';
require_once __DIR__ . '/../app/Controllers/CartController.php';
require_once __DIR__ . '/../app/Controllers/OrderController.php';
require_once __DIR__ . '/../app/Controllers/FavoriteController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = preg_replace('#^/index\.php#', '', $uri);
$uri = $uri ?: '/';

$method = $_SERVER['REQUEST_METHOD'];


// ==================== USERS ====================

// POST - inregistrare utilizator
if ($uri === '/users/register' && $method === 'POST') {
    UserController::register($pdo);
    exit;
}

// POST - autentificare utilizator
if ($uri === '/users/login' && $method === 'POST') {
    UserController::login($pdo);
    exit;
}

// GET - datele utilizatorului autentificat
if ($uri === '/users/me' && $method === 'GET') {
    UserController::me($pdo);
    exit;
}

// PUT - actualizarea profilului
if ($uri === '/users/me' && $method === 'PUT') {
    UserController::update($pdo);
    exit;
}

// POST - deconectare utilizator
if ($uri === '/users/logout' && $method === 'POST') {
    UserController::logout();
    exit;
}


// ==================== PRODUCTS ====================

// GET - toate produsele
if ($uri === '/products' && $method === 'GET') {
    ProductController::index($pdo);
    exit;
}

// POST - creare produs (ADMIN)
if ($uri === '/products' && $method === 'POST') {
    ProductController::store($pdo);
    exit;
}

// Rute pentru un produs dupa ID
if (preg_match('#^/products/([0-9]+)$#', $uri, $matches)) {

    $productId = (int) $matches[1];

    // GET - detalii produs
    if ($method === 'GET') {
        ProductController::show($pdo, $productId);
        exit;
    }

    // PUT sau POST - actualizare produs (ADMIN)
    if ($method === 'PUT' || $method === 'POST') {
        ProductController::update($pdo, $productId);
        exit;
    }

    // DELETE - stergere produs (ADMIN)
    if ($method === 'DELETE') {
        ProductController::destroy($pdo, $productId);
        exit;
    }
}


// ==================== CATEGORIES ====================

// GET - toate categoriile
if ($uri === '/categories' && $method === 'GET') {
    CategoryController::index($pdo);
    exit;
}

// POST - creare categorie (ADMIN)
if ($uri === '/categories' && $method === 'POST') {
    CategoryController::store($pdo);
    exit;
}

// Rute pentru o categorie dupa ID
if (preg_match('#^/categories/([0-9]+)$#', $uri, $matches)) {

    $categoryId = (int) $matches[1];

    // GET - detalii categorie
    if ($method === 'GET') {
        CategoryController::show($pdo, $categoryId);
        exit;
    }

    // POST - actualizare categorie (ADMIN)
    if ($method === 'POST') {
        CategoryController::store($pdo, $categoryId);
        exit;
    }

    // DELETE - stergere categorie (ADMIN)
    if ($method === 'DELETE') {
        CategoryController::destroy($pdo, $categoryId);
        exit;
    }
}

// GET - subcategoriile unei categorii
if (
    preg_match('#^/categories/([0-9]+)/children$#', $uri, $matches)
    && $method === 'GET'
) {
    $categoryId = (int) $matches[1];

    CategoryController::children($pdo, $categoryId);
    exit;
}

// GET - produsele categoriei si subcategoriilor sale
if (
    preg_match('#^/categories/([0-9]+)/products$#', $uri, $matches)
    && $method === 'GET'
) {
    $categoryId = (int) $matches[1];

    CategoryController::products($pdo, $categoryId);
    exit;
}


// ==================== ADDRESSES ====================

// GET - adresa utilizatorului autentificat
if ($uri === '/addresses/me' && $method === 'GET') {
    AddressController::me($pdo);
    exit;
}

// POST - salvarea sau actualizarea adresei
if ($uri === '/addresses/me' && $method === 'POST') {
    AddressController::save($pdo);
    exit;
}


// ==================== BRANDS ====================

// GET - toate brandurile
if ($uri === '/brands' && $method === 'GET') {
    BrandController::index($pdo);
    exit;
}

// POST - creare brand (ADMIN)
if ($uri === '/brands' && $method === 'POST') {
    BrandController::store($pdo);
    exit;
}

// Rute pentru un brand dupa ID
if (preg_match('#^/brands/([0-9]+)$#', $uri, $matches)) {

    $brandId = (int) $matches[1];

    // POST - actualizare brand (ADMIN)
    if ($method === 'POST') {
        BrandController::store($pdo, $brandId);
        exit;
    }

    // DELETE - stergere brand (ADMIN)
    if ($method === 'DELETE') {
        BrandController::destroy($pdo, $brandId);
        exit;
    }
}

// ==================== CART ====================

// GET - afisarea cosului
if ($uri === '/cart' && $method === 'GET') {
    CartController::index($pdo);
    exit;
}

// POST - adaugarea unui produs in cos
if ($uri === '/cart' && $method === 'POST') {
    CartController::store($pdo);
    exit;
}

// DELETE - golirea cosului
if ($uri === '/cart' && $method === 'DELETE') {
    CartController::clear($pdo);
    exit;
}

// Rute pentru un produs din cos
if (preg_match('#^/cart/([0-9]+)$#', $uri, $matches)) {

    $productId = (int) $matches[1];

    // PUT - actualizarea cantitatii
    if ($method === 'PUT') {
        CartController::update($pdo, $productId);
        exit;
    }

    // DELETE - eliminarea produsului
    if ($method === 'DELETE') {
        CartController::destroy($pdo, $productId);
        exit;
    }
}

// ORDERS

if ($uri === '/orders' && $method === 'POST') {
    OrderController::store($pdo);
    exit;
}

if ($uri === '/orders/me' && $method === 'GET') {
    OrderController::me($pdo);
    exit;
}

if ($uri === '/orders' && $method === 'GET') {
    OrderController::index($pdo);
    exit;
}

if (
    preg_match('#^/orders/([0-9]+)$#', $uri, $matches)
    && $method === 'PUT'
) {

    OrderController::update($pdo, (int) $matches[1]);
    exit;
}

// FAVORITES

if ($uri === '/favorites' && $method === 'GET') {
    FavoriteController::index($pdo);
    exit;
}

if ($uri === '/favorites' && $method === 'POST') {
    FavoriteController::store($pdo);
    exit;
}

if (
    preg_match('#^/favorites/([0-9]+)$#', $uri, $matches)
    && $method === 'DELETE'
) {

    FavoriteController::destroy($pdo, (int) $matches[1]);
    exit;
}

// ==================== 404 NOT FOUND ====================

// Raspuns pentru rutele inexistente
http_response_code(404);
header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'success' => false,
    'message' => 'Route not found.'
]);
