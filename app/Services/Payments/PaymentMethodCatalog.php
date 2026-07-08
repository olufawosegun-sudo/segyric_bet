<?php

declare(strict_types=1);

namespace App\Services\Payments;

use App\Enums\PaymentMethodType;
use Illuminate\Support\Collection;

/**
 * Config-driven catalog of all payment methods.
 *
 * Reads from config('payments.method_catalog') and returns
 * structured, enriched metadata for each method.
 */
class PaymentMethodCatalog
{
    /**
     * Get all catalog entries (unfiltered).
     *
     * @return Collection<string, array>
     */
    public function all(): Collection
    {
        return collect(config('payments.method_catalog', []))
            ->map(fn (array $entry, string $slug) => $this->enrich($slug, $entry))
            ->sortBy('sort');
    }

    /**
     * Get methods filtered by country, currency, and feature flags.
     *
     * @return Collection<string, array>
     */
    public function availableFor(string $country, string $currency): Collection
    {
        return $this->all()
            ->filter(fn (array $m) => $m['enabled'])
            ->filter(fn (array $m) => $this->matchesCountry($m, $country))
            ->filter(fn (array $m) => $this->matchesCurrency($m, $currency))
            ->filter(fn (array $m) => $this->featureFlagEnabled($m['slug']))
            ->values();
    }

    /**
     * Get a single method entry by slug.
     */
    public function find(string $slug): ?array
    {
        $raw = config("payments.method_catalog.{$slug}");

        if (!$raw) {
            return null;
        }

        return $this->enrich($slug, $raw);
    }

    /**
     * Enrich a raw config entry with computed fields.
     */
    private function enrich(string $slug, array $entry): array
    {
        // Compute fallback fee label if not provided directly
        if (!isset($entry['fee_label'])) {
            $fee = $entry['fee'] ?? ['type' => 'flat', 'value' => 0];
            $entry['fee_label'] = $fee['value'] === 0
                ? 'Free'
                : ($fee['type'] === 'percentage'
                    ? number_format($fee['value'] / 100, 1) . '%'
                    : '$' . number_format($fee['value'] / 100, 2));
            $entry['fee_is_free'] = $fee['value'] === 0;
        }

        // Compute fallback speed_color if not provided
        if (!isset($entry['speed_color'])) {
            $entry['speed_color'] = match ($entry['speed'] ?? 'instant') {
                'instant' => '#00FF88',
                'minutes' => '#F59E0B',
                'same_day' => '#3B82F6',
                'days' => '#60A5FA',
                default => '#94A3B8',
            };
        }

        // Ensure all fields exist with defaults
        return array_merge([
            'slug' => $slug,
            'fee_label' => 'Free',
            'fee_is_free' => true,
            'fee_percent' => 0,
            'speed_color' => '#00FF88',
            'currencies_display' => 'Multiple currencies',
            'min_deposit' => 5,
            'max_deposit' => 50000,
            'sort' => 50,
            'badges' => [],
            'device_check' => null,
            'security' => 'Secured',
            'deposit' => true,
            'withdrawal' => true,
            'enabled' => true,
        ], $entry, ['slug' => $slug]);
    }

    private function matchesCountry(array $method, string $country): bool
    {
        $countries = $method['countries'] ?? ['*'];

        return in_array('*', $countries) || in_array(strtoupper($country), $countries);
    }

    private function matchesCurrency(array $method, string $currency): bool
    {
        $currencies = $method['currencies'] ?? ['*'];

        return in_array('*', $currencies) || in_array(strtoupper($currency), $currencies);
    }

    private function featureFlagEnabled(string $slug): bool
    {
        $type = PaymentMethodType::tryFrom($slug);

        if (!$type) {
            return true;
        }

        return $type->isEnabled();
    }
}
