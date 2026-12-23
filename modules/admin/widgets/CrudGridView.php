<?php

declare(strict_types=1);

namespace app\modules\admin\widgets;

use yii\base\Model;
use yii\grid\GridView;
use yii\helpers\Html;

/**
 * GridView админки: сохраняет скрытые фильтры вкладок при поиске по колонкам.
 */
class CrudGridView extends GridView
{
    /**
     * Атрибуты search-модели, которые нужно сохранить при фильтрации таблицы.
     *
     * @var list<string>
     */
    public array $preservedFilterAttributes = [];

    public function init(): void
    {
        parent::init();

        if ($this->preservedFilterAttributes === [] || !$this->filterModel instanceof Model) {
            return;
        }

        $selector = '#' . $this->getId() . ' input[data-cc-preserved-filter]';
        $this->filterSelector = $this->filterSelector
            ? $this->filterSelector . ', ' . $selector
            : $selector;
    }

    /**
     * {@inheritdoc}
     */
    public function renderItems()
    {
        return $this->renderPreservedFilters() . parent::renderItems();
    }

    private function renderPreservedFilters(): string
    {
        if ($this->preservedFilterAttributes === [] || !$this->filterModel instanceof Model) {
            return '';
        }

        $html = '';
        foreach ($this->preservedFilterAttributes as $attribute) {
            $html .= Html::activeHiddenInput($this->filterModel, $attribute, [
                'id' => false,
                'data-cc-preserved-filter' => '1',
            ]);
        }

        return $html;
    }
}
