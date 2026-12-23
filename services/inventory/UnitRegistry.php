<?php

declare(strict_types=1);

namespace app\services\inventory;

use Yii;

/**
 * Справочник единиц измерения из config/units.php.
 */
final class UnitRegistry
{
    private static bool $dbSynced = false;

    /**
     * @return array<int, array{id: int, code: string, name: string, short_name: string, base_unit_id: int|null, factor: string, dimension?: string}>
     */
    public static function all(): array
    {
        $units = Yii::$app->params['units'] ?? null;
        if (!is_array($units)) {
            /** @var array<int, array{id: int, code: string, name: string, short_name: string, base_unit_id: int|null, factor: string, dimension?: string}> $units */
            $units = require Yii::getAlias('@app/config/units.php');
        }

        return $units;
    }

    /**
     * @return array{id: int, code: string, name: string, short_name: string, base_unit_id: int|null, factor: string, dimension?: string}
     * @throws InventoryException
     */
    public static function get(int $id): array
    {
        $units = self::all();
        if (!isset($units[$id])) {
            throw new InventoryException('Неизвестная единица измерения #' . $id);
        }

        return $units[$id];
    }

    /**
     * Список для выпадающих списков: [id => short_name].
     *
     * @return array<int, string>
     */
    public static function dropdownList(): array
    {
        $result = [];
        foreach (self::all() as $id => $unit) {
            $result[(int) $id] = (string) $unit['short_name'];
        }

        return $result;
    }

    public static function shortName(int $id): string
    {
        $units = self::all();

        return isset($units[$id]) ? (string) $units[$id]['short_name'] : (string) $id;
    }

    public static function kgId(): int
    {
        return self::idByCode('kg');
    }

    public static function literId(): int
    {
        return self::idByCode('l');
    }

    public static function cubicMeterId(): int
    {
        return self::idByCode('m3');
    }

    public static function idByCode(string $code): int
    {
        foreach (self::all() as $id => $unit) {
            if ($unit['code'] === $code) {
                return (int) $id;
            }
        }

        $ids = array_keys(self::all());

        return (int) ($ids[0] ?? 1);
    }

    public static function isVolume(int $unitId): bool
    {
        $units = self::all();

        return isset($units[$unitId]) && (($units[$unitId]['dimension'] ?? 'mass') === 'volume');
    }

    /**
     * Синхронизирует фиксированные единицы с таблицей units,
     * чтобы внешние ключи БД (materials.unit_id и др.) совпадали со справочником.
     */
    public static function ensureDbRows(): void
    {
        if (self::$dbSynced) {
            return;
        }

        $units = self::all();
        if ($units === []) {
            self::$dbSynced = true;

            return;
        }

        $db = Yii::$app->db;
        foreach ($units as $id => $unit) {
            $exists = $db->createCommand(
                'SELECT id FROM {{%units}} WHERE id = :id',
                [':id' => (int) $id],
            )->queryScalar();

            $row = [
                'name' => $unit['name'],
                'short_name' => $unit['short_name'],
                'base_unit_id' => $unit['base_unit_id'],
                'factor' => $unit['factor'],
            ];

            if ($exists === false) {
                $db->createCommand()->insert('{{%units}}', ['id' => (int) $id] + $row)->execute();
            } else {
                $db->createCommand()->update('{{%units}}', $row, ['id' => (int) $id])->execute();
            }
        }

        self::$dbSynced = true;
    }
}
