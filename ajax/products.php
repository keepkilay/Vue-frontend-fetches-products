<?php

header('Content-Type: application/json; charset=utf-8');

try {
    require_once __DIR__ . '/../BitrixMock/CIBlockElement.php';
    require_once __DIR__ . '/../BitrixMock/CCatalogProduct.php';

    $result = CIBlockElement::GetList(
        array('SORT' => 'ASC'),
        array('ACTIVE' => 'Y'),
        false,
        false,
        array('ID', 'NAME', 'PROPERTY_ARTICLE', 'CATALOG_PRICE_1')
    );

    $products = array();

    while ($element = $result->Fetch()) {
        if (!isset($element['ID'])) {
            throw new RuntimeException('В данных товара отсутствует ID');
        }

        $catalogProduct = CCatalogProduct::GetByID($element['ID']);

        if (!$catalogProduct) {
            throw new RuntimeException('Не удалось получить остаток товара ID=' . $element['ID']);
        }

        $products[] = array(
            'id' => (int)$element['ID'],
            'article' => isset($element['PROPERTY_ARTICLE_VALUE']) ? $element['PROPERTY_ARTICLE_VALUE'] : '',
            'name' => isset($element['NAME']) ? $element['NAME'] : '',
            'price' => isset($element['CATALOG_PRICE_1']) ? (float)$element['CATALOG_PRICE_1'] : 0,
            'quantity' => (int)$catalogProduct['QUANTITY'],
        );
    }

    echo json_encode(array(
        'success' => true,
        'data' => $products,
    ), JSON_UNESCAPED_UNICODE);
} catch (Throwable $exception) {
    http_response_code(500);

    echo json_encode(array(
        'success' => false,
        'message' => 'Ошибка при получении списка товаров',
        'error' => $exception->getMessage(),
    ), JSON_UNESCAPED_UNICODE);
}
