<?php

namespace App\Http\Requests;

use App\Enums\LeadSource;
use App\Enums\LeadStatus;
use App\Models\Lead;
use App\Support\PhoneNumber;
use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreLeadRequest extends FormRequest
{
    public function authorize(): Response
    {
        return Gate::inspect('create', Lead::class);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'phone' => PhoneNumber::clean($this->input('phone')),
            'company_name' => is_string($this->company_name) ? trim($this->company_name) : $this->company_name,
            'contact_person' => is_string($this->contact_person) ? trim($this->contact_person) : $this->contact_person,
            'city' => is_string($this->city) ? trim($this->city) : $this->city,
            'email' => is_string($this->email) ? trim($this->email) : $this->email,
        ]);
    }

    public function rules(): array
    {
        $rules = [
            'company_name' => ['required', 'string', 'max:255'],
            'contact_person' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9]{8,20}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'source' => ['required', Rule::enum(LeadSource::class)],
            'status' => ['required', Rule::enum(LeadStatus::class)],
            'estimated_value' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],
            'next_follow_up' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ];

        if ($this->user()->isAdmin()) {
            $rules['user_id'] = ['nullable', 'integer', 'exists:users,id'];
        }

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'company_name' => 'nama perusahaan',
            'contact_person' => 'nama kontak',
            'phone' => 'nomor HP',
            'email' => 'email',
            'city' => 'kota',
            'source' => 'sumber lead',
            'status' => 'status',
            'estimated_value' => 'estimasi nilai',
            'next_follow_up' => 'jadwal follow-up',
            'notes' => 'catatan',
            'user_id' => 'PIC sales',
        ];
    }
}
