<?php

declare(strict_types=1);

/**
 * Фиксированный справочник единиц измерения.
 * Ключи массива совпадают с ID в таблице units (для соблюдения внешних ключей БД).
 *
 * Масса: кг — база, тонна приводится коэффициентом factor.
 * Объём: л — база объёма, м³ приводится к литрам. В килограммы объём переводится
 * только через плотность материала (UnitConverter), а не через units.factor.
 */
return [
    1 => [
        'id' => 1,
        'code' => 'kg',
        'name' => 'Килограмм',
        'short_name' => 'кг',
        'base_unit_id' => null,
        'factor' => '1',
        'dimension' => 'mass',
    ],
    2 => [
        'id' => 2,
        'code' => 't',
        'name' => 'Тонна',
        'short_name' => 'т',
        'base_unit_id' => 1,
        'factor' => '1000',
        'dimension' => 'mass',
    ],
    3 => [
        'id' => 3,
        'code' => 'l',
        'name' => 'Литр',
        'short_name' => 'л',
        'base_unit_id' => null,
        'factor' => '1',
        'dimension' => 'volume',
    ],
    4 => [
        'id' => 4,
        'code' => 'm3',
        'name' => 'Кубический метр',
        'short_name' => 'м³',
        'base_unit_id' => 3,
        'factor' => '1000',
        'dimension' => 'volume',
    ],
];
