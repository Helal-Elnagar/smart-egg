<?php

namespace App\Traits;

use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

trait LogsLocalizedActivity
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('system')
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(function (string $eventName) {
                return $this->buildDescription($eventName, null);
            });
    }

    public function tapActivity(Activity $activity, string $eventName): void
    {
        $activity->description = $this->buildDescription($eventName, $activity);

        $changes = $activity->properties?->toArray() ?? [];
        $activity->properties = array_merge($changes, [
            'model' => class_basename($this),
            'id' => $this->getKey(),
        ]);
    }

    protected function buildDescription(string $eventName, ?Activity $activity): string
    {
        $causer = auth('dashboard')->user();
        $actor = $causer?->name ?: 'المدير';
        $modelName = $this->localizedModelName();
        $id = $this->getKey();

        // Detect status changes
        $isStatusChange = false;
        $newStatusLabel = null;
        if ($activity && $eventName === 'updated') {
            $props = $activity->properties?->toArray() ?? [];
            $new = $props['attributes'] ?? [];
            $old = $props['old'] ?? [];
            if (array_key_exists('is_active', $new) && array_key_exists('is_active', $old) && $new['is_active'] !== $old['is_active']) {
                $isStatusChange = true;
                $newStatusLabel = ((int) $new['is_active'] === 1) ? 'نشط' : 'غير نشط';
            }
        }

        return match ($eventName) {
            'created' => "قام المدير {$actor} بإنشاء {$modelName} جديد (#{$id})",
            'updated' => $isStatusChange
                ? "قام المدير {$actor} بتغيير حالة {$modelName} (#{$id}) إلى {$newStatusLabel}"
                : "قام المدير {$actor} بتحديث {$modelName} (#{$id})",
            'deleted' => "قام المدير {$actor} بحذف {$modelName} (#{$id})",
            default => "قام المدير {$actor} بتنفيذ حدث {$eventName} على {$modelName} (#{$id})",
        };
    }

    protected function localizedModelName(): string
    {
        $base = class_basename($this);
        // Try translation key dashboard::models.{model}
        $key = 'dashboard::models.'.Str::snake($base);
        $translated = trans($key);
        if ($translated && $translated !== $key) {
            return $translated;
        }

        return $base;
    }
}
