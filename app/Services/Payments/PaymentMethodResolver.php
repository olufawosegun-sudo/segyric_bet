<?php

declare(strict_types=1);

namespace App\Services\Payments;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Intelligently resolves and ranks payment methods for a given user.
 *
 * Ranking algorithm:
 * 1. User's last successful method → boosted to top
 * 2. Apple/Google Pay if device supports → prominent
 * 3. Fastest processing → higher rank
 * 4. Lowest fee → higher rank
 * 5. Country/currency match → filter out unavailable
 */
class PaymentMethodResolver
{
    public function __construct(
        private readonly PaymentMethodCatalog $catalog,
    ) {}

    /**
     * Resolve available payment methods for a user, ranked intelligently.
     *
     * @return array{recommended: array, all: array, device_checks: array}
     */
    public function resolve(User $user, string $device = 'desktop'): array
    {
        $country = $this->normalizeCountry($user->country ?? 'NG');
        $currency = strtoupper($user->currency ?? 'NGN');

        // Get all available methods for this user's country + currency
        $methods = $this->catalog->availableFor($country, $currency);

        // Get user's last successful deposit method
        $lastMethod = $this->lastSuccessfulMethod($user);

        // Score and rank each method
        $scored = $methods->map(function (array $method) use ($lastMethod, $device) {
            $score = 1000 - ($method['sort'] ?? 50);

            // Boost last-used method
            if ($lastMethod && $method['slug'] === $lastMethod) {
                $score += 500;
                $method['badges'] = array_unique(array_merge($method['badges'] ?? [], ['last_used']));
            }

            // Boost free methods
            if ($method['fee_is_free'] ?? false) {
                $score += 50;
            }

            // Boost instant methods
            if (($method['speed'] ?? '') === 'instant') {
                $score += 30;
            }

            // Boost mobile-friendly methods on mobile
            if ($device === 'mobile' && in_array($method['slug'], ['apple_pay', 'google_pay', 'mobile_money', 'ussd'])) {
                $score += 100;
            }

            // Methods with device_check are only potentially available
            // (client will filter based on actual device capabilities)
            $method['_score'] = $score;

            return $method;
        })
            ->sortByDesc('_score')
            ->values();

        // Split into recommended (top 3 without device_check or with popular/recommended badge)
        $recommended = $scored
            ->filter(function (array $m) {
                $badges = $m['badges'] ?? [];
                return in_array('recommended', $badges)
                    || in_array('last_used', $badges)
                    || in_array('fastest', $badges)
                    || in_array('popular', $badges);
            })
            ->take(3)
            ->values()
            ->toArray();

        // Build device check map
        $deviceChecks = $scored
            ->filter(fn (array $m) => !empty($m['device_check']))
            ->mapWithKeys(fn (array $m) => [$m['slug'] => $m['device_check']])
            ->toArray();

        // Clean internal fields
        $all = $scored->map(fn (array $m) => collect($m)->except(['_score'])->toArray())
            ->values()
            ->toArray();

        $recommended = collect($recommended)
            ->map(fn (array $m) => collect($m)->except(['_score'])->toArray())
            ->toArray();

        return [
            'recommended' => $recommended,
            'all' => $all,
            'device_checks' => $deviceChecks,
            'currency' => $currency,
            'country' => $country,
        ];
    }

    /**
     * Get the user's last successful deposit method slug.
     */
    private function lastSuccessfulMethod(User $user): ?string
    {
        $last = DB::table('deposits')
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->orderByDesc('created_at')
            ->value('provider');

        return $last ?: null;
    }

    /**
     * Convert full country name or variant to ISO 3166-1 alpha-2 code.
     */
    private function normalizeCountry(string $input): string
    {
        $input = strtoupper(trim($input));

        // Already an ISO code
        if (strlen($input) <= 3) {
            return $input;
        }

        $map = [
            'NIGERIA' => 'NG', 'GHANA' => 'GH', 'KENYA' => 'KE', 'SOUTH AFRICA' => 'ZA',
            'UNITED KINGDOM' => 'GB', 'GREAT BRITAIN' => 'GB', 'ENGLAND' => 'GB',
            'UNITED STATES' => 'US', 'USA' => 'US', 'UNITED STATES OF AMERICA' => 'US',
            'CANADA' => 'CA', 'AUSTRALIA' => 'AU', 'NEW ZEALAND' => 'NZ',
            'FRANCE' => 'FR', 'GERMANY' => 'DE', 'SPAIN' => 'ES', 'ITALY' => 'IT',
            'NETHERLANDS' => 'NL', 'BELGIUM' => 'BE', 'AUSTRIA' => 'AT',
            'SWITZERLAND' => 'CH', 'SWEDEN' => 'SE', 'NORWAY' => 'NO',
            'DENMARK' => 'DK', 'FINLAND' => 'FI', 'IRELAND' => 'IE',
            'POLAND' => 'PL', 'CZECH REPUBLIC' => 'CZ', 'CZECHIA' => 'CZ',
            'PORTUGAL' => 'PT', 'GREECE' => 'GR', 'ROMANIA' => 'RO',
            'BULGARIA' => 'BG', 'CROATIA' => 'HR', 'HUNGARY' => 'HU',
            'SLOVAKIA' => 'SK', 'SLOVENIA' => 'SI',
            'LITHUANIA' => 'LT', 'LATVIA' => 'LV', 'ESTONIA' => 'EE',
            'UGANDA' => 'UG', 'TANZANIA' => 'TZ', 'RWANDA' => 'RW',
            'CAMEROON' => 'CM', 'SENEGAL' => 'SN', 'ZAMBIA' => 'ZM', 'MALAWI' => 'MW',
            'INDIA' => 'IN', 'SINGAPORE' => 'SG', 'HONG KONG' => 'HK', 'JAPAN' => 'JP',
            'BRAZIL' => 'BR', 'MEXICO' => 'MX',
        ];

        return $map[$input] ?? substr($input, 0, 2);
    }
}
