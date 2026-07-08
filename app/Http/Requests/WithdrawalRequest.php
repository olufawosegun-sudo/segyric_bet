<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WithdrawalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $currency = $this->user()->currency ?? 'NGN';
        $limits = config("payments.withdrawal_limits.{$currency}", []);

        return [
            'amount' => [
                'required',
                'integer',
                'min:' . ($limits['min'] ?? 100000),
                'max:' . ($limits['max'] ?? 50000000),
            ],
            'payment_method_id' => [
                'required',
                'integer',
                'exists:payment_methods,id',
            ],
            'two_factor_code' => [
                'required',
                'string',
                'digits:6',
            ],
            'idempotency_key' => [
                'required',
                'string',
                'uuid',
                'max:60',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'two_factor_code.digits' => 'Please enter a valid 6-digit verification code.',
            'payment_method_id.exists' => 'The selected payment method is no longer available.',
        ];
    }
}
