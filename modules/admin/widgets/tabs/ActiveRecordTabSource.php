<?php

declare(strict_types=1);

namespace app\modules\admin\widgets\tabs;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * Вкладки из ActiveRecord-справочника.
 */
final class ActiveRecordTabSource implements TabSourceInterface
{
    /**
     * @param class-string<ActiveRecord> $modelClass
     * @param array<string, int>|string $orderBy
     */
    public function __construct(
        private readonly string $modelClass,
        private readonly string $idAttribute = 'id',
        private readonly string $labelAttribute = 'name',
        private readonly array|string $orderBy = [],
        private readonly ?ActiveQuery $query = null,
    ) {
    }

    /**
     * {@inheritdoc}
     */
    public function getItems(): array
    {
        $query = $this->query ?? $this->modelClass::find();
        $orderBy = $this->orderBy !== [] ? $this->orderBy : [$this->labelAttribute => SORT_ASC];

        /** @var list<array<string, mixed>> $rows */
        $rows = $query
            ->select([$this->idAttribute, $this->labelAttribute])
            ->orderBy($orderBy)
            ->asArray()
            ->all();

        $tabs = [];
        foreach ($rows as $row) {
            $tabs[] = new TabItem(
                (string) $row[$this->idAttribute],
                (string) $row[$this->labelAttribute],
            );
        }

        return $tabs;
    }
}
