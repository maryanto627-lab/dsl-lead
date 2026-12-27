<?php

namespace App\Http\Requests;

use App\Enums\LeadSource;
use App\Enums\LeadStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilterLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::enum(LeadStatus::class)],
            'source' => ['nullable', Rule::enum(LeadSource::class)],
            'city' => ['nullable', 'string', 'max:100'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
        ];
    }

    /**
     * Kembalikan filter yang sudah tervalidasi.
     * Sales tidak boleh memfilter berdasarkan user_id milik sales lain.
     */
    public function filters(): array
    {
        $data = $this->validated();

        if (! $this->user()?->isAdmin()) {
            unset($data['user_id']);
        }

        return array_filter($data, fn ($value) => $value !== null && $value !== '');
    }
}
