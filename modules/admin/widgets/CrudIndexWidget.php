<?php

declare(strict_types=1);

namespace app\modules\admin\widgets;

use app\modules\admin\widgets\tabs\CrudTabs;
use app\modules\admin\widgets\tabs\TabItem;
use Yii;
use yii\base\InvalidConfigException;
use yii\base\Model;
use yii\base\Widget;
use yii\data\ActiveDataProvider;
use yii\data\BaseDataProvider;
use yii\db\ActiveQuery;
use yii\helpers\Url;

/**
 * Список CRUD в стиле Clean Card: заголовок, карточка, опциональные вкладки, Pjax и GridView.
 *
 * Вкладки:
 * - из БД: `CrudTabs::fromDb('category_id', MaterialCategory::class)`
 * - из массива: `CrudTabs::fromArray('status', $statusMap)`
 */
class CrudIndexWidget extends Widget
{
    public string $title = '';

    public ?string $subtitle = null;

    public string $pjaxId = '';

    public string $emptyText = 'Записей пока нет';

    public ?Model $searchModel = null;

    public ?BaseDataProvider $dataProvider = null;

    /**
     * @var array<int, mixed>
     */
    public array $gridColumns = [];

    public bool $showCreate = true;

    public string $createLabel = '+ Добавить';

    /**
     * @var array<int|string, mixed>
     */
    public array $createUrl = ['create'];

    /**
     * @var list<string>
     */
    public array $crudActions = ['view', 'update', 'delete'];

    public ?CrudTabs $tabs = null;

    public function init(): void
    {
        parent::init();

        if ($this->title === '') {
            throw new InvalidConfigException('Не задан title для CrudIndexWidget.');
        }
        if ($this->pjaxId === '') {
            throw new InvalidConfigException('Не задан pjaxId для CrudIndexWidget.');
        }
        if (!$this->searchModel instanceof Model) {
            throw new InvalidConfigException('Не задана searchModel для CrudIndexWidget.');
        }
        if (!$this->dataProvider instanceof BaseDataProvider) {
            throw new InvalidConfigException('Не задан dataProvider для CrudIndexWidget.');
        }
        if ($this->tabs !== null && !$this->searchModel->canGetProperty($this->tabs->attribute)) {
            throw new InvalidConfigException(
                'Атрибут вкладок «' . $this->tabs->attribute . '» отсутствует в searchModel.',
            );
        }
    }

    public function run(): string
    {
        return $this->render('crud-index', [
            'widget' => $this,
            'tabItems' => $this->buildTabItems(),
            'currentTab' => $this->currentTabValue(),
            'columns' => $this->prepareColumns(),
        ]);
    }

    /**
     * @return list<TabItem>
     */
    public function buildTabItems(): array
    {
        if ($this->tabs === null) {
            return [];
        }

        $items = $this->tabs->items();
        $counts = $this->tabs->showCounts ? $this->countByTabAttribute() : [];
        $result = [];

        if ($this->tabs->showAll) {
            $total = $this->tabs->showCounts ? array_sum($counts) : null;
            $result[] = new TabItem('', $this->tabs->allLabel, $total);
        }

        foreach ($items as $item) {
            $result[] = $this->tabs->showCounts
                ? $item->withCount($counts[$item->value] ?? 0)
                : $item;
        }

        return $result;
    }

    public function currentTabValue(): ?string
    {
        if ($this->tabs === null || $this->searchModel === null) {
            return null;
        }

        $value = $this->searchModel->{$this->tabs->attribute};
        if ($value === null || $value === '') {
            return null;
        }

        return (string) $value;
    }

    public function isTabActive(?string $value): bool
    {
        $current = $this->currentTabValue();
        if ($value === null || $value === '') {
            return $current === null;
        }

        return $current === $value;
    }

    public function tabUrl(?string $value): string
    {
        $params = Yii::$app->request->getQueryParams();
        $formName = $this->searchModel?->formName() ?? '';
        $search = $params[$formName] ?? [];
        if (!is_array($search)) {
            $search = [];
        }

        if ($this->tabs !== null) {
            if ($value === null || $value === '') {
                unset($search[$this->tabs->attribute]);
            } else {
                $search[$this->tabs->attribute] = $value;
            }
        }

        if ($search === []) {
            unset($params[$formName]);
        } else {
            $params[$formName] = $search;
        }

        unset($params['page']);
        if ($this->dataProvider !== null) {
            $pagination = $this->dataProvider->getPagination();
            if ($pagination !== false) {
                unset($params[$pagination->pageParam]);
            }
        }

        $params[0] = '/' . Yii::$app->controller->getRoute();

        return Url::to($params);
    }

    /**
     * @return list<string>
     */
    public function preservedFilterAttributes(): array
    {
        if ($this->tabs === null || $this->currentTabValue() === null) {
            return [];
        }

        return [$this->tabs->attribute];
    }

    /**
     * @return array<int, mixed>
     */
    private function prepareColumns(): array
    {
        $columns = $this->gridColumns;
        if ($this->crudActions !== []) {
            $columns[] = [
                'class' => CrudActionColumn::class,
                'actions' => $this->crudActions,
            ];
        }

        if ($this->tabs === null) {
            return $columns;
        }

        $hideColumn = $this->tabs->hideAttributeColumnWhenFiltered && $this->currentTabValue() !== null;
        foreach ($columns as $index => $column) {
            $attribute = $this->columnAttribute($column);
            if ($attribute !== $this->tabs->attribute) {
                continue;
            }

            if (is_string($column)) {
                $column = ['attribute' => explode(':', $column)[0]];
            }
            if (!is_array($column)) {
                continue;
            }

            $column['filter'] = false;
            if ($hideColumn) {
                $column['visible'] = false;
            }
            $columns[$index] = $column;
        }

        return $columns;
    }

    private function columnAttribute(mixed $column): ?string
    {
        if (is_string($column)) {
            return explode(':', $column)[0];
        }
        if (is_array($column) && isset($column['attribute']) && is_string($column['attribute'])) {
            return $column['attribute'];
        }

        return null;
    }

    /**
     * @return array<string, int>
     */
    private function countByTabAttribute(): array
    {
        if ($this->tabs === null || !$this->dataProvider instanceof ActiveDataProvider) {
            return [];
        }

        $query = $this->dataProvider->query;
        if (!$query instanceof ActiveQuery) {
            return [];
        }

        /** @var class-string<\yii\db\ActiveRecord> $modelClass */
        $modelClass = $query->modelClass;
        $attribute = $this->tabs->attribute;

        /** @var list<array{tab_value: mixed, tab_count: mixed}> $rows */
        $rows = $modelClass::find()
            ->select(['tab_value' => $attribute, 'tab_count' => 'COUNT(*)'])
            ->groupBy([$attribute])
            ->asArray()
            ->all();

        $counts = [];
        foreach ($rows as $row) {
            if ($row['tab_value'] === null || $row['tab_value'] === '') {
                continue;
            }
            $counts[(string) $row['tab_value']] = (int) $row['tab_count'];
        }

        return $counts;
    }
}
