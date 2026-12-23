<?php

declare(strict_types=1);

namespace app\services\inventory;

use app\models\inventory\Recipe;
use Yii;

/**
 * База расчёта состава рецепта: асфальт — кг партии, бетон — м³ выпуска.
 */
final class RecipeBatchConfig
{
    public static function isConcrete(): bool
    {
        return (Yii::$app->params['inventory']['plantProfile'] ?? 'asphalt') === 'concrete';
    }

    public static function batchKg(): string
    {
        $value = Yii::$app->params['inventory']['recipeComponentBatchKg'] ?? '1000';

        return (string) $value;
    }

    public static function batchM3(): string
    {
        $value = Yii::$app->params['inventory']['recipeComponentBatchM3'] ?? '1';

        return (string) $value;
    }

    public static function batchQuantity(): string
    {
        return self::isConcrete() ? self::batchM3() : self::batchKg();
    }

    public static function kgUnitId(): int
    {
        return UnitRegistry::kgId();
    }

    public static function outputUnitId(): int
    {
        return self::isConcrete() ? UnitRegistry::cubicMeterId() : self::kgUnitId();
    }

    public static function outputUnitShortName(): string
    {
        return UnitRegistry::shortName(self::outputUnitId());
    }

    public static function batchLabel(): string
    {
        $n = rtrim(rtrim(self::batchQuantity(), '0'), '.');

        return $n . ' ' . self::outputUnitShortName();
    }

    public static function batchKgLabel(): string
    {
        return self::batchLabel();
    }

    public static function applyOutputDefaults(Recipe $recipe): void
    {
        $recipe->output_quantity = self::batchQuantity();
        $recipe->output_unit_id = self::outputUnitId();
    }

    /**
     * Для асфальта сумма строк в кг должна совпасть с партией.
     * Для бетона рецепт задаётся на 1 м³, сумма компонентов не равна базе.
     *
     * @param iterable<\app\models\inventory\RecipeItem> $rows
     */
    public static function validateComponentSum(iterable $rows): ?string
    {
        if (self::isConcrete()) {
            return null;
        }

        $sum = '0';
        foreach ($rows as $row) {
            if ($row->material_id === null || $row->quantity === null || $row->quantity === '') {
                continue;
            }
            $sum = bcadd($sum, (string) $row->quantity, InventoryScale::scale());
        }
        $target = self::batchKg();
        if (bccomp($sum, $target, InventoryScale::scale()) !== 0) {
            return 'Сумма материалов по рецепту: ' . $sum . ' кг. Должно быть ровно '
                . self::batchLabel() . ' (см. настройку recipeComponentBatchKg).';
        }

        return null;
    }
}
