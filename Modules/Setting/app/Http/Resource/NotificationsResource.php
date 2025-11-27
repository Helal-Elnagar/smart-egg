<?php

namespace Modules\Setting\App\Http\Requests\Resource;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Order\Models\Order;

class NotificationsResource extends JsonResource
{
    public function toArray($request)
    {
        $locale = app()->getLocale(); // this reads Accept-Language correctly

        
        $title = $this->localizedValue('title', $locale);
        $body  = $this->localizedValue('message', $locale);

        $notificationType = $this->data['type'] ?? 'unknown';
        $orderType        = $this->resolveOrderType($this->data);

        return [
            'id'          => $this->id,
            'type'        => $notificationType,
            'type_label'  => __('apis.' . $notificationType),
            'title'       => $title,
            'body'        => $body,
            'is_read'     => $this->read_at !== null,
            'created_at'  => $this->created_at->diffForHumans(),
            'order_id'    => $this->data['order_id'] ?? null,
            'order_type'  => $orderType,
        ];
    }

    private function localizedValue($key, $locale)
    {
        // 1) Case: stored as title_en / title_ar inside data
        if (!empty($this->data[$key . '_' . $locale])) {
            return $this->data[$key . '_' . $locale];
        }

        // 2) Case: stored directly as $this->title_ar / $this->message_ar
        if (!empty($this->{$key . '_' . $locale})) {
            return $this->{$key . '_' . $locale};
        }

        // 3) Case: stored as array ['ar' => ..., 'en' => ...]
        if (!empty($this->data[$key]) && is_array($this->data[$key])) {
            return $this->data[$key][$locale]
                ?? $this->data[$key]['ar']
                ?? reset($this->data[$key]);
        }

        // 4) fallback: return raw value
        return $this->data[$key] ?? $this->{$key} ?? null;
    }

    private function resolveOrderType($data)
    {
        if (!empty($data['order_type'])) {
            return $data['order_type'];
        }

        $type = strtolower($data['type'] ?? '');
        if (str_contains($type, 'refund') || str_contains($type, 'cancel')) {
            return 'refund';
        }

        if (!empty($data['order_id'])) {
            if ($order = Order::find($data['order_id'])) {
                if (!empty($order->refund_number) || (bool)$order->is_refund) {
                    return 'refund';
                }
                return 'normal';
            }
        }

        return null;
    }
}
