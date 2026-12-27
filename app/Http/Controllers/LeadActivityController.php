<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeadActivityRequest;
use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class LeadActivityController extends Controller
{
    public function store(StoreLeadActivityRequest $request, Lead $lead): RedirectResponse
    {
        DB::transaction(function () use ($request, $lead) {
            $lead->activities()->create([
                'user_id' => $request->user()->id,
                'activity_type' => $request->input('activity_type'),
                'description' => $request->input('description'),
            ]);

            if ($request->filled('next_follow_up')) {
                $lead->next_follow_up = $request->date('next_follow_up');
                $lead->save();
            }
        });

        return back()->with('success', 'Aktivitas follow-up berhasil dicatat.');
    }
}
