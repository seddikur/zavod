<?php

declare(strict_types=1);

namespace app\services\inventory;

use app\models\inventory\Material;

/**
 * Пересчёт количеств: масса через units.factor, объём — через плотность материала.
 * Журналы и остатки всегда в кг.
 */
final class UnitConverter
{
    private const CONVERT_SCALE = 6;

    /**
     * @throws InventoryException
     */
    public static function toKg(string $quantity, int $unitId, ?Material $material): string
    {
        return self::convert($quantity, $unitId, $material, true);
    }

    /**
     * @throws InventoryException
     */
    public static function fromKg(string $quantityKg, int $unitId, ?Material $material): string
    {
        return self::convert($quantityKg, $unitId, $material, false);
    }

    public static function formatFromKg(string $quantityKg, int $unitId, ?Material $material): string
    {
        try {
            $qty = self::fromKg($quantityKg, $unitId, $material);
        } catch (InventoryException) {
            $qty = $quantityKg;
            $unitId = UnitRegistry::kgId();
        }

        return $qty . ' ' . UnitRegistry::shortName($unitId);
    }

    /**
     * @throws InventoryException
     */
    private static function convert(string $quantity, int $unitId, ?Material $material, bool $toKg): string
    {
        $scale = InventoryScale::scale();
        $negative = bccomp($quantity, '0', self::CONVERT_SCALE) < 0;
        $abs = $negative ? bcmul($quantity, '-1', self::CONVERT_SCALE) : $quantity;

        $unit = UnitRegistry::get($unitId);
        $dimension = (string) ($unit['dimension'] ?? 'mass');

        if ($dimension === 'volume') {
            $litersOrKg = $toKg
                ? self::volumeToKg($abs, $unit, $material)
                : self::kgToVolume($abs, $unit, $material);
        } else {
            $factor = self::massFactorToKg($unit);
            $litersOrKg = $toKg
                ? bcmul($abs, $factor, self::CONVERT_SCALE)
                : bcdiv($abs, $factor, self::CONVERT_SCALE);
        }

        $rounded = bcadd($litersOrKg, '0', $scale);
        if (bccomp($rounded, '0', $scale) === 0 && bccomp($abs, '0', self::CONVERT_SCALE) !== 0) {
            throw new InventoryException('Количество после пересчёта слишком мало для учёта.');
        }

        return $negative ? bcmul($rounded, '-1', $scale) : $rounded;
    }

    /**
     * @param array{id: int, code: string, name: string, short_name: string, base_unit_id: int|null, factor: string, dimension?: string} $unit
     * @throws InventoryException
     */
    private static function volumeToKg(string $quantity, array $unit, ?Material $material): string
    {
        $density = self::requireDensity($material);
        $liters = bcmul($quantity, self::volumeFactorToLiters($unit), self::CONVERT_SCALE);

        return bcmul($liters, $density, self::CONVERT_SCALE);
    }

    /**
     * @param array{id: int, code: string, name: string, short_name: string, base_unit_id: int|null, factor: string, dimension?: string} $unit
     * @throws InventoryException
     */
    private static function kgToVolume(string $quantityKg, array $unit, ?Material $material): string
    {
        $density = self::requireDensity($material);
        $liters = bcdiv($quantityKg, $density, self::CONVERT_SCALE);

        return bcdiv($liters, self::volumeFactorToLiters($unit), self::CONVERT_SCALE);
    }

    /**
     * @param array{id: int, code: string, name: string, short_name: string, base_unit_id: int|null, factor: string, dimension?: string} $unit
     */
    private static function massFactorToKg(array $unit): string
    {
        $factor = (string) $unit['factor'];
        if ($unit['base_unit_id'] === null) {
            return $factor === '' ? '1' : $factor;
        }

        $base = UnitRegistry::get((int) $unit['base_unit_id']);

        return bcmul($factor, self::massFactorToKg($base), self::CONVERT_SCALE);
    }

    /**
     * @param array{id: int, code: string, name: string, short_name: string, base_unit_id: int|null, factor: string, dimension?: string} $unit
     */
    private static function volumeFactorToLiters(array $unit): string
    {
        $factor = (string) $unit['factor'];
        if ($unit['base_unit_id'] === null) {
            return $factor === '' ? '1' : $factor;
        }

        $base = UnitRegistry::get((int) $unit['base_unit_id']);

        return bcmul($factor, self::volumeFactorToLiters($base), self::CONVERT_SCALE);
    }

    /**
     * @throws InventoryException
     */
    private static function requireDensity(?Material $material): string
    {
        if ($material === null) {
            throw new InventoryException('Для пересчёта объёма нужен материал с плотностью.');
        }

        $density = $material->density_kg_per_l;
        if ($density === null || $density === '' || bccomp((string) $density, '0', 4) !== 1) {
            throw new InventoryException(
                'У материала «' . $material->name . '» не задана плотность (кг/л) для пересчёта литров в кг.',
            );
        }

        return (string) $density;
    }
}
