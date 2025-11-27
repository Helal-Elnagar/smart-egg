<?php

namespace Modules\Setting\App\Http\Controllers;

use App\Facades\Responder;
use App\Http\Controllers\Controller;
use Modules\Setting\App\Http\Requests\ContactUs\StoreRequest;
use Modules\Setting\Services\ContactUsService;

class ContactUsController extends Controller
{
    protected $contactUsService;

    public function __construct(ContactUsService $contactUsService)
    {
        $this->contactUsService = $contactUsService;
    }

    public function store(StoreRequest $request)
    {
        $data = $request->validated();

        $this->contactUsService->store($data);

        return Responder::success('Your message has been received. We will get back to you shortly.');
    }
}
