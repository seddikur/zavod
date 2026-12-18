<?php

declare(strict_types=1);

/**
 * Фиксированный справочник единиц измерения.
 * Ключи массива совпадают с ID в таблице units (для соблюдения внешних ключей БД).
 */
return [
    1 => [
        'id' => 1,
        'code' => 'kg',
        'name' => 'Килограмм',
        'short_name' => 'кг',
        'base_unit_id' => null,
        'factor' => '1',
    ],
    2 => [
        'id' => 2,
        'code' => 't',
        'name' => 'Тонна',
        'short_name' => 'т',
        'base_unit_id' => 1,
        'factor' => '1000',
    ],
];
