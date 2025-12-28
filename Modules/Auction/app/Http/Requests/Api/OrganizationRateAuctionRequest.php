<?php

namespace Modules\Auction\App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Auction\Models\AuctionRating;

class OrganizationRateAuctionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Auth handled by middleware
    }

    public function rules(): array
    {
        return [
            'ratings' => ['required', 'array', 'min:1'],
            'ratings.*.type' => [
                'required',
                'string',
                Rule::in([
                    AuctionRating::TYPE_SUPPLIER,
                    AuctionRating::TYPE_SHIPPING_COMPANY,
                    AuctionRating::TYPE_INSURANCE_COMPANY,
                    AuctionRating::TYPE_PLATFORM,
                    AuctionRating::TYPE_CUSTOMER_SERVICE,
                    AuctionRating::TYPE_SERVICES,
                ]),
            ],
            'ratings.*.rating' => ['required', 'integer', 'min:1', 'max:5'],
            'ratings.*.comment' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
