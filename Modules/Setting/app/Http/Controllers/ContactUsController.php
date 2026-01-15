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

        $contactUs = $this->contactUsService->store($data);

        return Responder::success(
            [
                'id' => $contactUs->id,
                'message' => __('Your message has been received. We will get back to you shortly.'),
            ],
            __('apis.success'),
            201
        );
    }
}
