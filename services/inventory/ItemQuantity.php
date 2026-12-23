<?php

declare(strict_types=1);

namespace app\services\inventory;

use app\models\inventory\Material;
use yii\db\ActiveRecord;

/**
 * Количество строки документа: в форме — единица ввода, в БД — кг.
 */
final class ItemQuantity
{
    /**
     * @throws InventoryException
     */
    public static function convertToKg(ActiveRecord $item): void
    {
        $material = self::materialOf($item);
        if (empty($item->unit_id) && $material !== null) {
            $item->unit_id = (int) $material->unit_id;
        }
        if (empty($item->unit_id)) {
            $item->unit_id = UnitRegistry::kgId();
        }

        $item->quantity = UnitConverter::toKg(
            (string) $item->quantity,
            (int) $item->unit_id,
            $material,
        );
    }

    /**
     * @throws InventoryException
     */
    public static function presentFromKg(ActiveRecord $item): void
    {
        $material = self::materialOf($item);
        if (empty($item->unit_id) && $material !== null) {
            $item->unit_id = (int) $material->unit_id;
        }
        if (empty($item->unit_id) || $item->quantity === null || $item->quantity === '') {
            return;
        }

        $item->quantity = UnitConverter::fromKg(
            (string) $item->quantity,
            (int) $item->unit_id,
            $material,
        );
    }

    /**
     * @param iterable<ActiveRecord> $items
     * @throws InventoryException
     */
    public static function convertAllToKg(iterable $items): void
    {
        foreach ($items as $item) {
            if ($item->material_id === null || $item->quantity === null || $item->quantity === '') {
                continue;
            }
            self::convertToKg($item);
        }
    }

    /**
     * @param iterable<ActiveRecord> $items
     */
    public static function presentAllFromKg(iterable $items): void
    {
        foreach ($items as $item) {
            self::presentFromKg($item);
        }
    }

    private static function materialOf(ActiveRecord $item): ?Material
    {
        if (empty($item->material_id)) {
            return null;
        }

        return Material::findOne((int) $item->material_id);
    }
}
