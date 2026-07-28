<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $member = $this->route('member');
        $userId = is_object($member) ? $member->user_id : null;
        $memberId = is_object($member) ? $member->id : $member;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $userId],
            'password' => ['nullable', 'string', 'min:8'],
            'division_id' => ['required', 'exists:divisions,id'],
            'kode_presensi' => ['nullable', 'string', 'size:3', 'unique:members,kode_presensi,' . $memberId],
            'nim' => ['required', 'string', 'max:50', 'unique:members,nim,' . $memberId],
            'phone' => ['nullable', 'string', 'max:20'],
            'status' => ['required', 'in:aktif,alumni,non-aktif'],
        ];
    }
}
