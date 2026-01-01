<?php

namespace Modules\Auction\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Modules\Auction\App\Http\Requests\Api\OrganizationAcceptOfferRequest;
use Modules\Auction\App\Http\Requests\Api\OrganizationAuctionStoreRequest;
use Modules\Auction\App\Http\Requests\Api\OrganizationConfirmPaymentRequest;
use Modules\Auction\App\Http\Requests\Api\OrganizationRateAuctionRequest;
use Modules\Auction\App\Services\AuctionService;
use Modules\Auction\App\Http\Requests\Api\OrganizationCancelRequest;

class OrganizationAuctionController extends Controller
{
    public function __construct(public AuctionService $service) {}

    public function index(): \Illuminate\Http\JsonResponse
    {
        $user = auth()->user();
        $sortBy = request('sort_by', 'latest');
        
        $order = match($sortBy) {
            'oldest', 'asc' => 'asc',
            default => 'desc'
        };

        return $this->service->listForOrganization($user, $order);
    }

    public function show($id): \Illuminate\Http\JsonResponse
    {
        $user = auth()->user();

        return $this->service->showForOrganization((int) $id, $user);
    }

    public function store(OrganizationAuctionStoreRequest $request): \Illuminate\Http\JsonResponse
    {
        $user = auth()->user();

        return $this->service->storeForOrganization($user, $request->validated());
    }

    public function acceptOffer(OrganizationAcceptOfferRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        $user = auth()->user();

        return $this->service->acceptOffer($user, (int) $id, $request->validated());
    }

    public function markReceived($id): \Illuminate\Http\JsonResponse
    {
        $user = auth()->user();

        return $this->service->markReceived($user, (int) $id);
    }

    public function confirmPayment(OrganizationConfirmPaymentRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        $user = auth()->user();

        return $this->service->confirmPayment($user, (int) $id, $request->validated());
    }

    public function cancel(OrganizationCancelRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        $user = auth()->user();

        return $this->service->cancelAuction($user, (int) $id, $request->validated());
    }

    public function rate(OrganizationRateAuctionRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        $user = auth()->user();

        return $this->service->rateAuction($user, (int) $id, $request->validated());
    }

    public function downloadInvoice($id): \Illuminate\Http\JsonResponse
    {
        $user = auth()->user();
        return $this->service->downloadInvoice((int) $id, $user);
    }

    // Payment init is handled in service layer when needed.
}
