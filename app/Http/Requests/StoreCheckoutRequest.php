<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'recipient_name' => 'required|string|max:100',
            'recipient_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'city'             => 'required|string|max:100',
            'postal_code'     => 'required|string|max:10',
        ];
    }

    public function massages(): array
    {
        return [
            'recipient_name.required' => 'Nama Penerima Wajib di isi',
            'recipient_phone.required' => 'No Whatshapp / No Telepon wajib di isi',
            'shipping_adress.required' => 'Alamat wajib anda isi',
            'city.required' => 'Kota/Kabupaten Wajib di isi',
            'postal_code.required' => 'Kode POS wajib di isi',
        ];
    }

}
