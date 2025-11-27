<?php

namespace Modules\Dashboard\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::query()->with(['subject', 'causer']);

        $text = $request->get('q');
        if ($text) {
            $query->where(function ($q) use ($text) {
                $q->where('description', 'like', "%{$text}%")
                    ->orWhere('log_name', 'like', "%{$text}%")
                    ->orWhere('event', 'like', "%{$text}%")
                    ->orWhere('subject_type', 'like', "%{$text}%")
                    ->orWhere('causer_type', 'like', "%{$text}%");
            });
        }

        $event = $request->get('event');
        if ($event !== null && $event !== '') {
            $query->where('event', $event);
        }

        $from = $request->get('date_from');
        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }

        $to = $request->get('date_to');
        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }

        $perPage = (int) $request->get('per_page', 10);
        $items = $query->latest()->paginate($perPage)->appends($request->query());

        if ($request->ajax()) {
            $html = view('dashboard::activity.partials.table', compact('items'))->render();

            return response()->json(['html' => $html]);
        }

        return view('dashboard::activity.index', compact('items'));
    }
}
