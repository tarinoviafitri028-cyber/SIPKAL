<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePergerakanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kapal_id' => 'required|exists:kapals,id',
            'tk_kapal_id' => 'nullable|exists:kapals,id',
            'status_pergerakan' => 'required|in:IN,OUT,PASS',
            'waktu_kejadian' => 'required|date',
            'pelabuhan_asal' => 'nullable|string|max:100',
            'pelabuhan_tujuan' => 'nullable|string|max:100',
            'operator_vhf' => 'nullable|string|max:10',
            'eta' => 'nullable|date',
            'jumlah_penumpang_dn' => 'nullable|integer|min:0',
            'jumlah_penumpang_ln' => 'nullable|integer|min:0',
            'kendaraan_r2' => 'nullable|integer|min:0',
            'kendaraan_r3' => 'nullable|integer|min:0',
            'kendaraan_r4' => 'nullable|integer|min:0',
            'kendaraan_r6' => 'nullable|integer|min:0',
            'kendaraan_bus' => 'nullable|integer|min:0',
            'keterangan_muatan' => 'nullable|string',
            'muatan' => 'nullable|string|max:200',
        ];
    }

    public function messages(): array
    {
        return [
            'kapal_id.required' => 'Pilih kapal terlebih dahulu.',
            'kapal_id.exists' => 'Kapal tidak ditemukan.',
            'tk_kapal_id.exists' => 'Tongkang tidak ditemukan.',
            'status_pergerakan.required' => 'Status pergerakan wajib dipilih.',
            'waktu_kejadian.required' => 'Waktu kejadian wajib diisi.',
        ];
    }
}
