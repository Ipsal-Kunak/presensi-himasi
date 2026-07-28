<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDivisionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $divisionId = $this->route('division')?->id ?? $this->route('division');

        return [
            'name' => ['required', 'string', 'max:255', 'unique:divisions,name,' . $divisionId],
            'description' => ['nullable', 'string'],
        ];
    }
}
