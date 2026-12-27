<?php

namespace App\Http\Controllers;

use App\Enums\LeadStatus;
use App\Http\Requests\FilterLeadRequest;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(FilterLeadRequest $request): View
    {
        $user = $request->user();
        $filters = $request->filters();

        $baseQuery = Lead::visibleTo($user)->filter($filters);

        $totalLeads = (clone $baseQuery)->count();
        $pipelineValue = (float) (clone $baseQuery)->activePipeline()->sum('estimated_value');
        $wonCount = (clone $baseQuery)->where('status', LeadStatus::Won)->count();
        $wonValue = (float) (clone $baseQuery)->where('status', LeadStatus::Won)->sum('estimated_value');
        $conversionRate = $totalLeads > 0 ? round(($wonCount / $totalLeads) * 100, 1) : 0.0;

        $statusAggregates = (clone $baseQuery)
            ->selectRaw('status, COUNT(*) as total, COALESCE(SUM(estimated_value), 0) as total_value')
            ->groupBy('status')
            ->get()
            ->keyBy(fn ($row) => $row->status instanceof LeadStatus ? $row->status->value : (string) $row->status);

        $pipelineBreakdown = collect(LeadStatus::cases())->map(function (LeadStatus $status) use ($statusAggregates, $totalLeads) {
            $row = $statusAggregates->get($status->value);
            $count = (int) ($row->total ?? 0);

            return [
                'status' => $status,
                'count' => $count,
                'value' => (float) ($row->total_value ?? 0),
                'percent' => $totalLeads > 0 ? round(($count / $totalLeads) * 100, 1) : 0,
            ];
        });

        $followUpsToday = (clone $baseQuery)
            ->with('user:id,name')
            ->followUpToday()
            ->orderBy('next_follow_up')
            ->limit(15)
            ->get();

        $overdueFollowUps = (clone $baseQuery)
            ->with('user:id,name')
            ->overdueFollowUp()
            ->orderBy('next_follow_up')
            ->limit(10)
            ->get();

        $cities = Lead::visibleTo($user)
            ->select('city')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        $salesUsers = $user->isAdmin()
            ? User::active()->orderBy('name')->get(['id', 'name', 'city_branch'])
            : collect();

        return view('dashboard', compact(
            'filters',
            'totalLeads',
            'pipelineValue',
            'wonCount',
            'wonValue',
            'conversionRate',
            'pipelineBreakdown',
            'followUpsToday',
            'overdueFollowUps',
            'cities',
            'salesUsers',
        ));
    }
}
