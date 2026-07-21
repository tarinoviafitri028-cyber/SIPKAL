<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKapalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('kapal');

        return [
            'nama_kapal' => 'required|string|max:100',
            'jenis_kapal' => 'required|string|max:20',
            'callsign' => 'nullable|string|max:20',
            'mmsi' => 'nullable|string|max:20|unique:kapals,mmsi,' . $id,
            'flag' => 'nullable|string|max:10',
            'gt' => 'nullable|numeric|min:0',
            'panjang' => 'nullable|numeric|min:0',
            'lebar' => 'nullable|numeric|min:0',
            'agen' => 'nullable|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_kapal.required' => 'Nama kapal wajib diisi.',
            'jenis_kapal.required' => 'Jenis kapal wajib dipilih.',
            'callsign.unique' => 'Callsign sudah terdaftar.',
            'mmsi.unique' => 'MMSI sudah terdaftar.',
        ];
    }
}
