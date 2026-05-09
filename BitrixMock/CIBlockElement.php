<?php

require_once __DIR__ . '/CDBResult.php';

class CIBlockElement
{
    /**
     * Bitrix-compatible signature for CIBlockElement::GetList().
     *
     * @param array $arOrder
     * @param array $arFilter
     * @param bool|array $arGroupBy
     * @param bool|array $arNavStartParams
     * @param array $arSelectFields
     * @return CDBResult
     */
    public static function GetList($arOrder = array(), $arFilter = array(), $arGroupBy = false, $arNavStartParams = false, $arSelectFields = array())
    {
        $items = require __DIR__ . '/data.php';
        $items = self::applyFilter($items, $arFilter);
        $items = self::applyOrder($items, $arOrder);
        $items = self::applySelect($items, $arSelectFields);

        return new CDBResult($items);
    }

    private static function applyFilter($items, $filter)
    {
        if (!is_array($filter) || empty($filter)) {
            return $items;
        }

        return array_values(array_filter($items, function ($item) use ($filter) {
            foreach ($filter as $key => $value) {
                if ($key === 'ACTIVE' && isset($item['ACTIVE']) && $item['ACTIVE'] !== $value) {
                    return false;
                }

                if ($key === 'IBLOCK_ID' && isset($item['IBLOCK_ID']) && (int)$item['IBLOCK_ID'] !== (int)$value) {
                    return false;
                }

                if ($key === 'ID' && isset($item['ID']) && (int)$item['ID'] !== (int)$value) {
                    return false;
                }
            }

            return true;
        }));
    }

    private static function applyOrder($items, $order)
    {
        if (!is_array($order) || empty($order)) {
            return $items;
        }

        foreach (array_reverse($order) as $field => $direction) {
            usort($items, function ($a, $b) use ($field, $direction) {
                $left = isset($a[$field]) ? $a[$field] : null;
                $right = isset($b[$field]) ? $b[$field] : null;

                if ($left == $right) {
                    return 0;
                }

                $result = ($left < $right) ? -1 : 1;

                return strtoupper($direction) === 'DESC' ? -$result : $result;
            });
        }

        return $items;
    }

    private static function applySelect($items, $select)
    {
        if (!is_array($select) || empty($select)) {
            return $items;
        }

        return array_map(function ($item) use ($select) {
            $row = array();

            foreach ($select as $field) {
                if ($field === 'PROPERTY_ARTICLE') {
                    $field = 'PROPERTY_ARTICLE_VALUE';
                }

                if (array_key_exists($field, $item)) {
                    $row[$field] = $item[$field];
                }
            }

            return $row;
        }, $items);
    }
}
