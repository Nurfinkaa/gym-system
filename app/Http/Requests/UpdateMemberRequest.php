<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $memberId = $this->route('member')->id;

        return [
            'nama'             => ['required', 'string', 'max:100'],
            'email'            => ['nullable', 'email', 'max:100', Rule::unique('members', 'email')->ignore($memberId)],
            'no_hp'            => ['required', 'string', 'max:20'],
            'alamat'           => ['nullable', 'string'],
            'jenis_kelamin'    => ['required', 'in:L,P'],
            'tanggal_lahir'    => ['nullable', 'date', 'before:today'],
            'tanggal_daftar'   => ['required', 'date'],
            'tanggal_expired'  => ['nullable', 'date', 'after_or_equal:tanggal_daftar'],
            'jenis_membership' => ['required', 'in:harian,bulanan,tahunan'],
            'status'           => ['required', 'in:aktif,nonaktif,expired'],
            'foto'             => ['nullable', 'image', 'max:2048'],
        ];
    }
}
