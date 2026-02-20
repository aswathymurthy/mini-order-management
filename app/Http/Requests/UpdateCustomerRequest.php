<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        // Get ID correctly from route model binding
        $customer = $this->route('customer');
        $customerId = is_object($customer) ? $customer->id : $customer;

        return [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:customers,email,' . $customerId,
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        if ($this->expectsJson()) {
            throw new HttpResponseException(
                response()->json([
                    'success' => false,
                    'errors'  => $validator->errors()
                ], 422)
            );
        }
        parent::failedValidation($validator);
    }
}