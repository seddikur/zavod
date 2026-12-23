<?php

declare(strict_types=1);

namespace app\modules\admin\widgets\tabs;

use yii\base\InvalidConfigException;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * Конфигурация вкладок CRUD-списка.
 *
 * Примеры:
 * ```
 * CrudTabs::fromDb('category_id', MaterialCategory::class);
 * CrudTabs::fromArray('status', ['draft' => 'Черновик', 'posted' => 'Проведён']);
 * ```
 */
final class CrudTabs
{
    public function __construct(
        public readonly string $attribute,
        public readonly TabSourceInterface $source,
        public readonly string $allLabel = 'Все',
        public readonly bool $showAll = true,
        public readonly bool $hideAttributeColumnWhenFiltered = true,
        public readonly bool $showCounts = false,
    ) {
        if ($this->attribute === '') {
            throw new InvalidConfigException('Атрибут вкладок не задан.');
        }
    }

    /**
     * Вкладки из таблицы справочника.
     *
     * @param class-string<ActiveRecord> $modelClass
     * @param array<string, int>|string $orderBy
     */
    public static function fromDb(
        string $attribute,
        string $modelClass,
        string $idAttribute = 'id',
        string $labelAttribute = 'name',
        array|string $orderBy = [],
        ?ActiveQuery $query = null,
        string $allLabel = 'Все',
        bool $showAll = true,
        bool $hideAttributeColumnWhenFiltered = true,
        bool $showCounts = false,
    ): self {
        return new self(
            $attribute,
            new ActiveRecordTabSource($modelClass, $idAttribute, $labelAttribute, $orderBy, $query),
            $allLabel,
            $showAll,
            $hideAttributeColumnWhenFiltered,
            $showCounts,
        );
    }

    /**
     * Вкладки из массива value => label (статусы, фиксированные группы).
     *
     * @param array<string|int, string> $items
     */
    public static function fromArray(
        string $attribute,
        array $items,
        string $allLabel = 'Все',
        bool $showAll = true,
        bool $hideAttributeColumnWhenFiltered = true,
        bool $showCounts = false,
    ): self {
        return new self(
            $attribute,
            new ArrayTabSource($items),
            $allLabel,
            $showAll,
            $hideAttributeColumnWhenFiltered,
            $showCounts,
        );
    }

    /**
     * @return list<TabItem>
     */
    public function items(): array
    {
        return $this->source->getItems();
    }
}
