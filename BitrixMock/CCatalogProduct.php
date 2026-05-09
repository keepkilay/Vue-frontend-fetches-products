<?php

class CCatalogProduct
{
    public static function GetByID($ID)
    {
        $items = require __DIR__ . '/data.php';

        foreach ($items as $item) {
            if ((int)$item['ID'] === (int)$ID) {
                return array(
                    'ID' => (int)$item['ID'],
                    'QUANTITY' => (float)$item['QUANTITY'],
                    'CATALOG_PRICE_1' => (float)$item['CATALOG_PRICE_1'],
                    'PRICE' => (float)$item['CATALOG_PRICE_1'],
                );
            }
        }

        return false;
    }
}
