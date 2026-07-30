<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_geofence_active' => $this->has('is_geofence_active'),
        ]);
    }

    public function rules(): array
    {
        if ($this->has('is_batch') && $this->input('is_batch') == '1') {
            return [
                'name' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string'],
                'location' => ['required', 'string', 'max:255'],
                'sessions' => ['required', 'array', 'min:1'],
                'sessions.*.suffix' => ['required', 'string', 'max:100'],
                'sessions.*.start_time' => ['required', 'date'],
                'sessions.*.end_time' => ['required', 'date', 'after:sessions.*.start_time'],
                'latitude' => ['nullable', 'numeric', 'between:-90,90'],
                'longitude' => ['nullable', 'numeric', 'between:-180,180'],
                'radius_meters' => ['nullable', 'integer', 'min:10', 'max:50000'],
                'is_geofence_active' => ['nullable', 'boolean'],
            ];
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'start_time' => ['required', 'date'],
            'end_time' => ['required', 'date', 'after:start_time'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'radius_meters' => ['nullable', 'integer', 'min:10', 'max:50000'],
            'is_geofence_active' => ['nullable', 'boolean'],
        ];
    }
}
