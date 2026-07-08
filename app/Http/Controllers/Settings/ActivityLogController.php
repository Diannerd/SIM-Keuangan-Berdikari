<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = Activity::with('causer')
            ->when($request->q, function($q) use ($request) {
                $q->where('description', 'like', "%{$request->q}%");
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('settings.activity-log.index', compact('logs'));
    }
}
