<?php

namespace App\Http\Controllers;

use App\Enums\LeadStatus;
use App\Http\Requests\FilterLeadRequest;
use App\Http\Requests\StoreLeadRequest;
use App\Http\Requests\UpdateLeadRequest;
use App\Http\Requests\UpdateLeadStatusRequest;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadController extends Controller
{
    public function index(FilterLeadRequest $request): View
    {
        Gate::authorize('viewAny', Lead::class);

        $user = $request->user();
        $filters = $request->filters();

        $leads = Lead::visibleTo($user)
            ->with('user:id,name')
            ->filter($filters)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $cities = Lead::visibleTo($user)
            ->select('city')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        $salesUsers = $user->isAdmin()
            ? User::active()->orderBy('name')->get(['id', 'name', 'city_branch'])
            : collect();

        return view('leads.index', compact('leads', 'filters', 'cities', 'salesUsers'));
    }

    public function create(): View
    {
        Gate::authorize('create', Lead::class);

        $salesUsers = auth()->user()->isAdmin()
            ? User::active()->orderBy('name')->get(['id', 'name', 'city_branch'])
            : collect();

        return view('leads.create', compact('salesUsers'));
    }

    public function store(StoreLeadRequest $request): RedirectResponse
    {
        $user = $request->user();

        $lead = new Lead($request->safe()->except('user_id'));
        $lead->user_id = ($user->isAdmin() && $request->filled('user_id'))
            ? $request->integer('user_id')
            : $user->id;
        $lead->save();

        return redirect()
            ->route('leads.show', $lead)
            ->with('success', "Lead {$lead->company_name} berhasil ditambahkan.");
    }

    public function show(Lead $lead): View
    {
        Gate::authorize('view', $lead);

        $lead->load([
            'user:id,name,city_branch',
            'activities.user:id,name',
        ]);

        return view('leads.show', compact('lead'));
    }

    public function edit(Lead $lead): View
    {
        Gate::authorize('update', $lead);

        $salesUsers = auth()->user()->isAdmin()
            ? User::active()->orderBy('name')->get(['id', 'name', 'city_branch'])
            : collect();

        return view('leads.edit', compact('lead', 'salesUsers'));
    }

    public function update(UpdateLeadRequest $request, Lead $lead): RedirectResponse
    {
        $lead->fill($request->safe()->except('user_id'));

        if ($request->user()->isAdmin() && $request->filled('user_id')) {
            $lead->user_id = $request->integer('user_id');
        }

        $lead->save();

        return redirect()
            ->route('leads.show', $lead)
            ->with('success', "Data lead {$lead->company_name} berhasil diperbarui.");
    }

    public function updateStatus(UpdateLeadStatusRequest $request, Lead $lead): JsonResponse|RedirectResponse
    {
        $newStatus = $request->enum('status', LeadStatus::class);
        $lead->status = $newStatus;
        $lead->save();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Status berhasil diperbarui.',
                'status' => $newStatus->value,
                'label' => $newStatus->label(),
                'badge_classes' => $newStatus->badgeClasses(),
            ]);
        }

        return back()->with('success', "Status lead diubah menjadi {$newStatus->label()}.");
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        Gate::authorize('delete', $lead);

        $company = $lead->company_name;
        $lead->delete();

        return redirect()
            ->route('leads.index')
            ->with('success', "Lead {$company} berhasil dihapus.");
    }

    public function export(FilterLeadRequest $request): StreamedResponse
    {
        Gate::authorize('viewAny', Lead::class);

        $user = $request->user();
        $filters = $request->filters();
        $filename = 'leads-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($user, $filters) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar Excel membaca karakter dengan benar.
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID',
                'Perusahaan',
                'Kontak',
                'Telepon',
                'WhatsApp',
                'Email',
                'Kota',
                'Sumber',
                'Status',
                'Estimasi Nilai (Rp)',
                'Follow-up Berikutnya',
                'PIC Sales',
                'Dibuat Pada',
            ]);

            Lead::visibleTo($user)
                ->with('user:id,name')
                ->filter($filters)
                ->latest()
                ->chunk(200, function ($leads) use ($handle) {
                    foreach ($leads as $lead) {
                        fputcsv($handle, [
                            $lead->id,
                            $this->escapeCsvCell($lead->company_name),
                            $this->escapeCsvCell($lead->contact_person),
                            $this->escapeCsvCell($lead->phone),
                            $this->escapeCsvCell($lead->whatsapp_number ?? ''),
                            $this->escapeCsvCell($lead->email ?? ''),
                            $this->escapeCsvCell($lead->city),
                            $lead->source->label(),
                            $lead->status->label(),
                            number_format((float) $lead->estimated_value, 0, '.', ''),
                            $lead->next_follow_up?->format('Y-m-d H:i') ?? '',
                            $this->escapeCsvCell($lead->user?->name ?? ''),
                            $lead->created_at?->format('Y-m-d H:i') ?? '',
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /** Cegah CSV/Formula Injection di Excel jika teks diawali =, +, -, @, tab, atau CR. */
    private function escapeCsvCell(string $value): string
    {
        if ($value !== '' && preg_match('/^[=+\-@\t\r]/', $value)) {
            return "'".$value;
        }

        return $value;
    }
}
