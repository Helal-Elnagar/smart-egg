<?php

namespace Modules\Dashboard\Database\Seeders;

use Modules\Dashboard\Models\Reason;
use Illuminate\Database\Seeder;
use Modules\Dashboard\Enums\ReasonType;

class ReasonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reasons = [
            // Refund reasons
            [
                'name' => ['ar' => 'المنتج لا يطابق الوصف', 'en' => 'Product does not match description'],
                'type' => ReasonType::REFUND->value,
            ],
            [
                'name' => ['ar' => 'المنتج تالف', 'en' => 'Product is damaged'],
                'type' => ReasonType::REFUND->value,
            ],
            [
                'name' => ['ar' => 'المنتج منتهي الصلاحية', 'en' => 'Product is expired'],
                'type' => ReasonType::REFUND->value,
            ],
            [
                'name' => ['ar' => 'تم استلام منتج خاطئ', 'en' => 'Received wrong product'],
                'type' => ReasonType::REFUND->value,
            ],
            [
                'name' => ['ar' => 'المنتج غير مكتمل', 'en' => 'Product is incomplete'],
                'type' => ReasonType::REFUND->value,
            ],
            
            // Cancel reasons
            [
                'name' => ['ar' => 'غير راض عن الخدمة', 'en' => 'Not satisfied with service'],
                'type' => ReasonType::CANCEL->value,
            ],
            [
                'name' => ['ar' => 'تغيير في الخطط', 'en' => 'Change of plans'],
                'type' => ReasonType::CANCEL->value,
            ],
            [
                'name' => ['ar' => 'وجدت سعر أفضل', 'en' => 'Found better price'],
                'type' => ReasonType::CANCEL->value,
            ],
            [
                'name' => ['ar' => 'لم أعد بحاجة للمنتج', 'en' => 'No longer need the product'],
                'type' => ReasonType::CANCEL->value,
            ],
            [
                'name' => ['ar' => 'طلب مكرر بالخطأ', 'en' => 'Duplicate order by mistake'],
                'type' => ReasonType::CANCEL->value,
            ],
            
            // Problem reasons
            [
                'name' => ['ar' => 'مشكلة في الدفع', 'en' => 'Payment issue'],
                'type' => ReasonType::PROBLEM->value,
            ],
            [
                'name' => ['ar' => 'تأخير في التوصيل', 'en' => 'Delivery delay'],
                'type' => ReasonType::PROBLEM->value,
            ],
            [
                'name' => ['ar' => 'مشكلة في التواصل', 'en' => 'Communication issue'],
                'type' => ReasonType::PROBLEM->value,
            ],
            [
                'name' => ['ar' => 'مشكلة في التغليف', 'en' => 'Packaging issue'],
                'type' => ReasonType::PROBLEM->value,
            ],
            [
                'name' => ['ar' => 'مشكلة تقنية', 'en' => 'Technical issue'],
                'type' => ReasonType::PROBLEM->value,
            ],
        ];

        // Use updateOrCreate to avoid duplicates and allow re-running the seeder
        foreach ($reasons as $reason) {
            Reason::create(
                $reason
            );
        }

        $this->command->info('Created ' . count($reasons) . ' reasons (' . 
            count(array_filter($reasons, fn($r) => $r['type'] === ReasonType::REFUND->value)) . ' refund, ' .
            count(array_filter($reasons, fn($r) => $r['type'] === ReasonType::CANCEL->value)) . ' cancel, ' .
            count(array_filter($reasons, fn($r) => $r['type'] === ReasonType::PROBLEM->value)) . ' problem)');
    }
}
