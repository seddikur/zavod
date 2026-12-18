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
     * @return array<int, array{id: int, code: string, name: string, short_name: string, base_unit_id: int|null, factor: string}>
     */
    public static function all(): array
    {
        $units = Yii::$app->params['units'] ?? null;
        if (!is_array($units)) {
            /** @var array<int, array{id: int, code: string, name: string, short_name: string, base_unit_id: int|null, factor: string}> $units */
            $units = require Yii::getAlias('@app/config/units.php');
        }

        return $units;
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
        foreach (self::all() as $id => $unit) {
            if ($unit['code'] === 'kg') {
                return (int) $id;
            }
        }

        $ids = array_keys(self::all());

        return (int) ($ids[0] ?? 1);
    }

    /**
     * Гарантирует наличие фиксированных единиц в таблице units,
     * чтобы внешние ключи БД (materials.unit_id и др.) не падали на пустой базе.
     */
    public static function ensureDbRows(): void
    {
        if (self::$dbSynced) {
            return;
        }

        $units = self::all();
        $ids = array_map('intval', array_keys($units));
        if ($ids === []) {
            self::$dbSynced = true;

            return;
        }

        $db = Yii::$app->db;
        $existing = $db->createCommand(
            'SELECT id FROM {{%units}} WHERE id IN (' . implode(',', $ids) . ')'
        )->queryColumn();
        $existingMap = array_flip(array_map('intval', $existing));

        foreach ($units as $id => $unit) {
            if (isset($existingMap[(int) $id])) {
                continue;
            }
            $db->createCommand()->insert('{{%units}}', [
                'id' => (int) $id,
                'name' => $unit['name'],
                'short_name' => $unit['short_name'],
                'base_unit_id' => $unit['base_unit_id'],
                'factor' => $unit['factor'],
            ])->execute();
        }

        self::$dbSynced = true;
    }
}
