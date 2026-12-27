<?php

namespace App\Http\Requests;

use App\Enums\ActivityType;
use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreLeadActivityRequest extends FormRequest
{
    public function authorize(): Response
    {
        return Gate::inspect('update', $this->route('lead'));
    }

    public function rules(): array
    {
        return [
            'activity_type' => ['required', Rule::enum(ActivityType::class)],
            'description' => ['required', 'string', 'max:3000'],
            'next_follow_up' => ['nullable', 'date'],
        ];
    }

    public function attributes(): array
    {
        return [
            'activity_type' => 'jenis aktivitas',
            'description' => 'catatan aktivitas',
            'next_follow_up' => 'jadwal follow-up berikutnya',
        ];
    }
}
