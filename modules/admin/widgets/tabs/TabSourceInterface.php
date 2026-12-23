<?php

declare(strict_types=1);

namespace app\modules\admin\widgets\tabs;

/**
 * Источник вкладок: справочник из БД или заранее заданный массив.
 */
interface TabSourceInterface
{
    /**
     * @return list<TabItem>
     */
    public function getItems(): array;
}
