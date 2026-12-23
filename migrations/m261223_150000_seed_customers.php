<?php

declare(strict_types=1);

use yii\db\Migration;
use yii\db\Query;

/**
 * Тестовые покупатели бетонного завода.
 */
class m261223_150000_seed_customers extends Migration
{
    /**
     * @return list<array{name: string, inn: string}>
     */
    private function customers(): array
    {
        return [
            ['name' => 'ООО «МонолитСтрой»', 'inn' => '7721453001'],
            ['name' => 'АО «Жилстрой-Инвест»', 'inn' => '7708453002'],
            ['name' => 'ООО «ФундаментПлюс»', 'inn' => '5024453003'],
            ['name' => 'ООО «ПромГражданСтрой»', 'inn' => '5032453004'],
            ['name' => 'ООО «ДорМостСтрой»', 'inn' => '7810453005'],
            ['name' => 'ИП Соколов А.В.', 'inn' => '504712345678'],
        ];
    }

    public function safeUp(): void
    {
        foreach ($this->customers() as $row) {
            $exists = (new Query())
                ->from('{{%customers}}')
                ->where(['inn' => $row['inn']])
                ->exists($this->db);
            if ($exists) {
                continue;
            }

            $this->insert('{{%customers}}', [
                'name' => $row['name'],
                'inn' => $row['inn'],
                'is_active' => 1,
            ]);
        }
    }

    public function safeDown(): void
    {
        $inns = array_map(static fn (array $c): string => $c['inn'], $this->customers());
        $ids = (new Query())
            ->from('{{%customers}}')
            ->select('id')
            ->where(['inn' => $inns])
            ->column($this->db);

        if ($ids === []) {
            return;
        }

        $usedIds = (new Query())
            ->from('{{%production_orders}}')
            ->select('customer_id')
            ->where(['customer_id' => $ids])
            ->column($this->db);

        $deletable = array_values(array_diff($ids, $usedIds));
        if ($deletable !== []) {
            $this->delete('{{%customers}}', ['id' => $deletable]);
        }
    }
}
