<?php

namespace Modules\GateWays\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\GateWays\Gateways\MyFatoorahGateway;
use Modules\GateWays\Gateways\PaymobGateway;
use Modules\GateWays\Services\GatewayManager;

class GateWaysController extends Controller
{
    public function __construct(private GatewayManager $manager) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $gateway = $this->manager->default();
        $driver = $gateway instanceof PaymobGateway ? 'paymob' : ($gateway instanceof MyFatoorahGateway ? 'myfatoorah' : 'paymob');
        $payRoute = $driver === 'myfatoorah' ? 'gateways.myfatoorah.pay' : 'gateways.paymob.pay';
        $diagnosticsRoute = $driver === 'myfatoorah' ? 'gateways.myfatoorah.diagnostics' : 'gateways.paymob.diagnostics';
        $currency = $driver === 'myfatoorah' ? 'SAR' : 'EGP';
        $title = $driver === 'myfatoorah' ? 'Test MyFatoorah Payment' : 'Test Paymob Payment';

        return view('gateways::index', compact('driver', 'payRoute', 'diagnosticsRoute', 'currency', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('gateways::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('gateways::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('gateways::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}
}
