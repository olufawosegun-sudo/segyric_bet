<?php

declare(strict_types=1);

namespace App\Services\Payments;

use App\Contracts\PaymentProviderInterface;
use App\Enums\PaymentMethodType;
use InvalidArgumentException;
use RuntimeException;

/**
 * Resolves the correct payment provider for a given method type and region.
 *
 * Configured entirely via config/payments.php.
 * Adding a provider = config change only.
 */
class PaymentProviderRegistry
{
    /** @var array<string, PaymentProviderInterface> */
    private array $instances = [];

    /**
     * Resolve the best provider for the given method type and region.
     */
    public function resolve(PaymentMethodType $type, ?string $region = null): PaymentProviderInterface
    {
        $providers = config('payments.providers', []);

        foreach ($providers as $key => $config) {
            // Skip disabled providers
            if (isset($config['enabled']) && !$config['enabled']) {
                continue;
            }

            // Check if this provider supports the method type
            $supports = $config['supports'] ?? [];
            if (!in_array('*', $supports) && !in_array($type->value, $supports)) {
                continue;
            }

            // Check region support
            $regions = $config['regions'] ?? [];
            if (!in_array('*', $regions) && $region && !in_array($region, $regions)) {
                continue;
            }

            return $this->instantiate($key, $config);
        }

        throw new InvalidArgumentException(
            "No payment provider found for method [{$type->value}]"
            . ($region ? " in region [{$region}]" : '')
        );
    }

    /**
     * Resolve a provider by its config key name.
     */
    public function resolveByName(string $name): PaymentProviderInterface
    {
        $config = config("payments.providers.{$name}");

        if (!$config) {
            throw new InvalidArgumentException("Payment provider [{$name}] is not configured.");
        }

        return $this->instantiate($name, $config);
    }

    /**
     * Get all available providers for a region.
     *
     * @return array<string, PaymentProviderInterface>
     */
    public function availableForRegion(?string $region = null): array
    {
        $providers = config('payments.providers', []);
        $available = [];

        foreach ($providers as $key => $config) {
            if (isset($config['enabled']) && !$config['enabled']) {
                continue;
            }

            $regions = $config['regions'] ?? [];
            if (!in_array('*', $regions) && $region && !in_array($region, $regions)) {
                continue;
            }

            $available[$key] = $this->instantiate($key, $config);
        }

        return $available;
    }

    /**
     * Check health of all providers.
     *
     * @return array<string, bool>
     */
    public function healthCheckAll(): array
    {
        $results = [];
        foreach (config('payments.providers', []) as $key => $config) {
            try {
                $provider = $this->instantiate($key, $config);
                $results[$key] = $provider->healthCheck();
            } catch (\Throwable) {
                $results[$key] = false;
            }
        }
        return $results;
    }

    private function instantiate(string $key, array $config): PaymentProviderInterface
    {
        if (isset($this->instances[$key])) {
            return $this->instances[$key];
        }

        $class = $config['class'] ?? null;

        if (!$class || !class_exists($class)) {
            throw new RuntimeException("Provider class [{$class}] for [{$key}] does not exist.");
        }

        $instance = app($class);

        if (!$instance instanceof PaymentProviderInterface) {
            throw new RuntimeException("[{$class}] must implement PaymentProviderInterface.");
        }

        $this->instances[$key] = $instance;

        return $instance;
    }
}
