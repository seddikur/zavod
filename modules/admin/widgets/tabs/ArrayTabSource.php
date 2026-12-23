<?php

declare(strict_types=1);

namespace app\modules\admin\widgets\tabs;

/**
 * Вкладки из ассоциативного массива value => label.
 */
final class ArrayTabSource implements TabSourceInterface
{
    /**
     * @param array<string|int, string> $items
     */
    public function __construct(
        private readonly array $items,
    ) {
    }

    /**
     * {@inheritdoc}
     */
    public function getItems(): array
    {
        $tabs = [];
        foreach ($this->items as $value => $label) {
            $tabs[] = new TabItem((string) $value, $label);
        }

        return $tabs;
    }
}
