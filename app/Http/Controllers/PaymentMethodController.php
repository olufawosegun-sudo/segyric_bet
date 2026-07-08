<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Payments\PaymentMethodResolver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function __construct(
        private readonly PaymentMethodResolver $resolver,
    ) {}

    /**
     * GET /api/payment-methods
     *
     * Returns resolved payment methods for the authenticated user,
     * ranked by relevance (last used, speed, fees, device).
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $device = $request->input('device', 'desktop');

        $result = $this->resolver->resolve($user, $device);

        return response()->json($result);
    }
}
