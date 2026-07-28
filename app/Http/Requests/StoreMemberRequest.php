<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'division_id' => ['required', 'exists:divisions,id'],
            'kode_presensi' => ['nullable', 'string', 'size:3', 'unique:members,kode_presensi'],
            'nim' => ['required', 'string', 'max:50', 'unique:members,nim'],
            'phone' => ['nullable', 'string', 'max:20'],
            'status' => ['required', 'in:aktif,alumni,non-aktif'],
        ];
    }
}
