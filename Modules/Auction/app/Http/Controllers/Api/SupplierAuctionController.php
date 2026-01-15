<?php

namespace Modules\Auction\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Modules\Auction\App\Http\Requests\Api\SupplierSubmitOfferRequest;
use Modules\Auction\App\Services\AuctionService;

class SupplierAuctionController extends Controller
{
    public function __construct(public AuctionService $service) {}

    public function index(): \Illuminate\Http\JsonResponse
    {
        return $this->service->listForSuppliers();
    }

    public function show($id): \Illuminate\Http\JsonResponse
    {
        return $this->service->showForSupplier((int) $id);
    }

    public function submitOffer(SupplierSubmitOfferRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        $supplier = auth()->user();

        return $this->service->submitOffer($supplier, (int) $id, $request->validated());
    }

    public function markPaidAndProcessing($id): \Illuminate\Http\JsonResponse
    {
        $supplier = auth()->user();

        return $this->service->markPaidAndProcessing($supplier, (int) $id);
    }

    public function approveCancellation($id): \Illuminate\Http\JsonResponse
    {
        $supplier = auth()->user();

        return $this->service->approveCancellationRequest($supplier, (int) $id);
    }

    public function rejectCancellation($id): \Illuminate\Http\JsonResponse
    {
        $supplier = auth()->user();

        return $this->service->rejectCancellationRequest($supplier, (int) $id);
    }
}
