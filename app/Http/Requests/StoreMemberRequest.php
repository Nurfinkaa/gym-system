<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Ubah sesuai policy/role jika ditambahkan nanti (mis. hanya admin & kasir)
        return true;
    }

    public function rules(): array
    {
        return [
            'nama'             => ['required', 'string', 'max:100'],
            'email'            => ['nullable', 'email', 'max:100', 'unique:members,email'],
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

    public function messages(): array
    {
        return [
            'nama.required'   => 'Nama member wajib diisi.',
            'no_hp.required'  => 'Nomor HP wajib diisi.',
            'email.unique'    => 'Email sudah terdaftar untuk member lain.',
            'tanggal_expired.after_or_equal' => 'Tanggal expired tidak boleh sebelum tanggal daftar.',
        ];
    }
}
