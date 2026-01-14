<?php

namespace Modules\Setting\App\Http\Controllers;

use App\Facades\Responder;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Modules\Content\Models\Banner;
use Modules\Content\Models\Faq;
use Modules\Content\Models\Page;
use Modules\Dashboard\Enums\ReasonType;
use Modules\Dashboard\Models\PaymentMethod;
use Modules\Dashboard\Models\Reason;
use Modules\Organiztion\App\Http\Resources\OrganizationResource;
use Modules\Organiztion\App\Models\Organization;
use Modules\Setting\App\Http\Resource\BannerResource;
use Modules\Setting\App\Http\Resource\NotificationsCollection;
use Modules\Setting\App\Http\Resource\PaymentMethodResource;
use Modules\Setting\App\Http\Resource\ReasonResource;
use Modules\Setting\Models\Setting;
use Modules\Stores\App\Http\Resources\StoreResource;
use Modules\Stores\App\Models\Store;

class SettingController extends Controller
{
    public function faq()
    {
        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->get();

        return view('setting::faq', compact('faqs'));
    }

    public function getFaqs()
    {
        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->get();

        // Map translations manually since we are not using a resource class yet or if we want specific structure
        $data = $faqs->map(function ($faq) {
            return [
                'id' => $faq->id,
                'question' => $faq->question, // Translatable field
                'answer' => html_entity_decode(strip_tags($faq->answer)),     // Translatable field
            ];
        });

        return Responder::success($data);
    }

    public function about()
    {
        // dd('Reached SettingController::about');
        return $this->renderPage('about-us', __('About Us'));
    }

    public function refund()
    {
        // Try 'refund-policy' first, then 'refund'
        $page = Page::where('slug', 'refund-policy')->where('is_active', true)->first();
        if (! $page) {
            $page = Page::where('slug', 'refund')->where('is_active', true)->first();
        }

        return $this->renderPageView($page, __('Refund Policy'));
    }

    public function terms()
    {
        return $this->renderPage('terms', __('Terms and Conditions'));
    }

    public function privacy()
    {
        $page = Page::where('slug', 'privacy-policy')->where('is_active', true)->first();
        if (! $page) {
            $page = Page::where('slug', 'privacy')->where('is_active', true)->first();
        }
        if (! $page) {
            $page = Page::where('slug', 'policy')->where('is_active', true)->first();
        }

        return $this->renderPageView($page, __('Privacy Policy'));
    }

    private function renderPage($slug, $defaultTitle)
    {
        $page = Page::where('slug', $slug)->where('is_active', true)->first();

        return $this->renderPageView($page, $defaultTitle);
    }

    private function renderPageView($page, $defaultTitle)
    {
        $title = $defaultTitle;
        $content = __('Content not available.');

        if ($page) {
            $title = $page->getTranslation('title', app()->getLocale());
            $content = $page->getTranslation('content', app()->getLocale());
        }

        return view('setting::page', compact('title', 'content'));
    }

    public function show(string $key)
    {
        $seeting = Setting::where('key', $key)->first();

        if (! $seeting) {
            return Responder::error('Setting not found');
        }

        return Responder::success(['key' => $seeting->key, 'value' => $seeting->value]);
    }

    public function fees()
    {
        $data = [
            'fees_fixed_shipping_fee' => (float) setting('fees_fixed_shipping_fee', 0),
            'fees_purchase_fee' => (float) setting('fees_purchase_fee', 0),
            'fees_financial_operations_fee' => (float) setting('fees_financial_operations_fee', 0),
            'fees_supplier_commission_percent' => (float) setting('fees_supplier_commission_percent', 0),
            'fees_minimum_order' => (float) setting('fees_minimum_order', 0),
            'auction_offer_timeout_hours' => (int) setting('auction_offer_timeout_hours', 24),
            'auction_acceptance_timeout_hours' => (int) setting('auction_acceptance_timeout_hours', 48),
        ];

        return Responder::success($data, __('apis.success'));
    }

    public function getNotifications()
    {
        $notifications = new NotificationsCollection(auth()->user()->notifications()->get());

        return Responder::paginated($notifications);
    }

    public function markNotificationAsRead($notification_id)
    {
        $user = auth()->user();

        if (! $user) {
            return Responder::error(__('User not authenticated'), 401);
        }

        $notification = $user->notifications()->find($notification_id);

        if (! $notification) {
            return Responder::error(__('Item Not Found'));
        }

        $notification->markAsRead();

        return Responder::success([], __('apis.success'));
    }

    public function deleteNotifications()
    {
        auth()->user()->notifications()->delete();

        return Responder::success([], ['message' => __('apis.deleted')]);
    }

    public function deleteNotificationById($notification_id)
    {
        $notification = auth()->user()->notifications()->find($notification_id);

        if (! $notification) {
            return Responder::error([], ['message' => __('Item Not Found')], 404);
        }

        $notification->delete();

        return Responder::success([], ['message' => __('apis.deleted')]);
    }

    public function MarkAsReadNotifications()
    {
        auth()->user()->unreadNotifications->markAsRead();

        return Responder::success([], ['message' => __('apis.success')]);
    }

    public function changeLang(Request $request)
    {
        $user = auth()->user();
        $lang = in_array($request->lang, ['ar', 'en']) ? $request->lang : 'ar';
        $user->update(['lang' => $lang]);
        App::setLocale($lang);

        return Responder::success([], ['message' => __('apis.updated')]);
    }

    public function switchNotificationStatus()
    {
        $user = auth()->user();
        $user->update(['is_notify' => ! $user->is_notify]);

        return Responder::success(['notify' => (bool) $user->refresh()->is_notify], ['message' => __('apis.updated')]);
    }

    public function updateNotify(Request $request)
    {
        $request->validate([
            'is_notify' => 'required|boolean',
        ]);

        $user = auth()->user();
        $user->update(['is_notify' => $request->is_notify]);

        $resource = null;
        if ($user instanceof Store) {
            $resource = new StoreResource($user);
        } elseif ($user instanceof Organization) {
            $resource = new OrganizationResource($user);
        } else {
            return Responder::success(['is_notify' => (bool) $user->is_notify], __('Updated successfully.'));
        }

        return Responder::success($resource, __('Updated successfully.'));
    }

    public function banners()
    {
        $locale = app()->getLocale();
        $imageKey = $locale === 'ar' ? 'image_ar' : 'image_en';

        $banners = Banner::where('is_active', 1)
            ->latest()
            ->get();

        return Responder::success(BannerResource::collection($banners));
    }

    public function deleteAccount()
    {
        $user = auth()->user();

        if (! $user) {
            return Responder::error(__('User not found'));
        }

        $timestamp = now()->timestamp;

        // Rename unique fields to allow reuse
        if (isset($user->email)) {
            $user->email = "deleted_{$timestamp}_".$user->email;
        }

        // Organization and Store use mobile_number
        if (isset($user->mobile_number)) {
            $user->mobile_number = "deleted_{$timestamp}_".$user->mobile_number;
        }

        // Supplier uses phone
        if (isset($user->phone)) {
            $user->phone = "deleted_{$timestamp}_".$user->phone;
        }

        $user->save();
        $user->delete();

        return Responder::success([], __('Account deleted successfully'));
    }

    public function reasons(Request $request)
    {
        $type = $request->query('type');

        if ($type && ! ReasonType::isValid($type)) {
            return Responder::error(__('Invalid reason type'));
        }

        $reasons = Reason::query()
            ->when($type, fn ($q) => $q->where('type', $type))
            ->latest()
            ->get();

        return Responder::success(
            ReasonResource::collection($reasons)
        );
    }

    public function paymentMethods()
    {
        $paymentMethods = PaymentMethodResource::collection(PaymentMethod::where('is_active', 1)->get());

        return Responder::success($paymentMethods);
    }

    /**
     * @OA\Get(
     *      path="/api/settings/contact-info",
     *      operationId="getContactInfo",
     *      tags={"Settings"},
     *      summary="Get contact information",
     *      description="Returns contact information settings",
     *      security={{"bearerAuth":{}}},
     *
     *      @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *
     *          @OA\JsonContent(
     *
     *              @OA\Property(property="status", type="integer", example=200),
     *              @OA\Property(property="message", type="string", example="Success"),
     *              @OA\Property(property="data", type="object",
     *                  @OA\Property(property="phone", type="string", example="+966 50 000 0000"),
     *                  @OA\Property(property="whatsapp", type="string", example="+966 50 000 0000"),
     *                  @OA\Property(property="email", type="string", example="info@example.com"),
     *                  @OA\Property(property="support_email", type="string", example="support@example.com"),
     *                  @OA\Property(property="address", type="string", example="Riyadh, Saudi Arabia"),
     *                  @OA\Property(property="location", type="string", example="https://maps.google.com/?q=..."),
     *                  @OA\Property(property="working_hours", type="string", example="9 AM - 5 PM")
     *              )
     *          )
     *      ),
     *
     *      @OA\Response(
     *          response=401,
     *          description="Unauthenticated",
     *      )
     * )
     */
    public function getContactInfo()
    {
        $keys = [
            'phone',
            'whatsapp',
            'email',
            'support_email',
            'address',
            'location',
            'working_hours',
        ];

        $data = [];
        foreach ($keys as $key) {
            $data[$key] = setting($key, '');
        }

        return Responder::success($data, __('apis.success'));
    }

    /**
     * @OA\Get(
     *      path="/api/settings/social-media",
     *      operationId="getSocialMedia",
     *      tags={"Settings"},
     *      summary="Get social media links",
     *      description="Returns social media links settings",
     *      security={{"bearerAuth":{}}},
     *
     *      @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *
     *          @OA\JsonContent(
     *
     *              @OA\Property(property="status", type="integer", example=200),
     *              @OA\Property(property="message", type="string", example="Success"),
     *              @OA\Property(property="data", type="object",
     *                  @OA\Property(property="facebook", type="string", example="https://facebook.com/..."),
     *                  @OA\Property(property="twitter", type="string", example="https://twitter.com/..."),
     *                  @OA\Property(property="instagram", type="string", example="https://instagram.com/..."),
     *                  @OA\Property(property="linkedin", type="string", example="https://linkedin.com/..."),
     *                  @OA\Property(property="youtube", type="string", example="https://youtube.com/..."),
     *                  @OA\Property(property="tiktok", type="string", example="https://tiktok.com/..."),
     *                  @OA\Property(property="snapchat", type="string", example="https://snapchat.com/..."),
     *                  @OA\Property(property="telegram", type="string", example="https://t.me/...")
     *              )
     *          )
     *      ),
     *
     *      @OA\Response(
     *          response=401,
     *          description="Unauthenticated",
     *      )
     * )
     */
    public function getSocialMedia()
    {
        $keys = [
            'facebook',
            'twitter',
            'instagram',
            'linkedin',
            'youtube',
            'tiktok',
            'snapchat',
            'telegram',
        ];

        $data = [];
        foreach ($keys as $key) {
            $data[$key] = setting($key, '');
        }

        return Responder::success($data, __('apis.success'));
    }
}
