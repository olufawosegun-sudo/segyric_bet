<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\PaymentMethodType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DepositRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Policy handles authorization
    }

    public function rules(): array
    {
        $currency = $this->user()->currency ?? 'NGN';
        $limits = config("payments.deposit_limits.{$currency}", []);

        return [
            'amount' => [
                'required',
                'integer',
                'min:' . ($limits['min'] ?? 10000),
                'max:' . ($limits['max'] ?? 100000000),
            ],
            'method' => [
                'required',
                'string',
                Rule::in(array_column(PaymentMethodType::cases(), 'value')),
            ],
            'idempotency_key' => [
                'required',
                'string',
                'uuid',
                'max:60',
            ],
            'payment_method_id' => [
                'nullable',
                'integer',
                'exists:payment_methods,id',
            ],
            'promo_code' => [
                'nullable',
                'string',
                'max:30',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'amount.min' => 'The minimum deposit amount has not been met.',
            'amount.max' => 'The maximum deposit amount has been exceeded.',
            'method.in' => 'Please select a valid payment method.',
            'idempotency_key.uuid' => 'Invalid request. Please refresh and try again.',
        ];
    }
}
