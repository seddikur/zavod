<?php

declare(strict_types=1);

namespace app\modules\admin\widgets\tabs;

/**
 * Одна вкладка фильтра CRUD-списка.
 */
final readonly class TabItem
{
    public function __construct(
        public string $value,
        public string $label,
        public ?int $count = null,
    ) {
    }

    public function withCount(?int $count): self
    {
        return new self($this->value, $this->label, $count);
    }
}
