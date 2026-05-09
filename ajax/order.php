<?php

header('Content-Type: application/json; charset=utf-8');

try {
    require_once __DIR__ . '/../BitrixMock/CCatalogProduct.php';

    $rawBody = file_get_contents('php://input');
    $request = json_decode($rawBody, true);

    if (!is_array($request)) {
        throw new RuntimeException('Некорректный JSON-запрос');
    }

    $productId = isset($request['productId']) ? (int)$request['productId'] : 0;
    $quantity = isset($request['quantity']) ? (int)$request['quantity'] : 0;

    if ($productId <= 0) {
        throw new RuntimeException('Не выбран товар');
    }

    if ($quantity <= 0) {
        throw new RuntimeException('Количество должно быть больше нуля');
    }

    $product = CCatalogProduct::GetByID($productId);

    if (!$product) {
        throw new RuntimeException('Товар не найден');
    }

    if ($quantity > (int)$product['QUANTITY']) {
        throw new RuntimeException('Недостаточно товара на складе');
    }

    echo json_encode(array(
        'success' => true,
        'message' => 'Заказ успешно оформлен',
        'data' => array(
            'productId' => $productId,
            'quantity' => $quantity,
        ),
    ), JSON_UNESCAPED_UNICODE);
} catch (Throwable $exception) {
    http_response_code(400);

    echo json_encode(array(
        'success' => false,
        'message' => $exception->getMessage(),
    ), JSON_UNESCAPED_UNICODE);
}
