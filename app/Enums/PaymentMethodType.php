<?php

declare(strict_types=1);

namespace App\Enums;

enum PaymentMethodType: string
{
    // ─── Core Methods ────────────────────────────────────────
    case Card = 'card';
    case BankTransfer = 'bank_transfer';
    case InstantBankTransfer = 'instant_bank_transfer';
    case USSD = 'ussd';
    case Crypto = 'crypto';

    // ─── Wallet & Digital Methods ────────────────────────────
    case ApplePay = 'apple_pay';
    case GooglePay = 'google_pay';
    case PayPal = 'paypal';
    case Skrill = 'skrill';
    case Neteller = 'neteller';
    case DigitalWallet = 'digital_wallet';

    // ─── Banking Methods ─────────────────────────────────────
    case OpenBanking = 'open_banking';
    case SEPATransfer = 'sepa_transfer';
    case FasterPayments = 'faster_payments';

    // ─── Mobile & Regional Methods ───────────────────────────
    case MobileMoney = 'mobile_money';
    case VirtualCard = 'virtual_card';
    case RegionalProvider = 'regional';

    // ─── Voucher & Prepaid Methods ───────────────────────────
    case Paysafecard = 'paysafecard';
    case Neosurf = 'neosurf';
    case GiftCard = 'gift_card';

    public function label(): string
    {
        return match ($this) {
            self::Card => 'Card',
            self::BankTransfer => 'Bank Transfer',
            self::InstantBankTransfer => 'Instant Bank Transfer',
            self::USSD => 'USSD',
            self::Crypto => 'Cryptocurrency',
            self::ApplePay => 'Apple Pay',
            self::GooglePay => 'Google Pay',
            self::PayPal => 'PayPal',
            self::Skrill => 'Skrill',
            self::Neteller => 'Neteller',
            self::DigitalWallet => 'Digital Wallets',
            self::OpenBanking => 'Open Banking',
            self::SEPATransfer => 'SEPA Bank Transfer',
            self::FasterPayments => 'Faster Payments',
            self::MobileMoney => 'Mobile Money',
            self::VirtualCard => 'Virtual Card',
            self::RegionalProvider => 'Regional Provider',
            self::Paysafecard => 'Paysafecard',
            self::Neosurf => 'Neosurf',
            self::GiftCard => 'Gift Card',
        };
    }

    /**
     * Font Awesome icon class (full fa- prefix).
     */
    public function faIcon(): string
    {
        return match ($this) {
            self::Card => 'fa-credit-card',
            self::BankTransfer, self::InstantBankTransfer => 'fa-building-columns',
            self::USSD => 'fa-hashtag',
            self::Crypto => 'fa-bitcoin-sign',
            self::ApplePay => 'fa-apple',
            self::GooglePay => 'fa-google',
            self::PayPal => 'fa-paypal',
            self::Skrill => 'fa-s',
            self::Neteller => 'fa-n',
            self::DigitalWallet => 'fa-wallet',
            self::OpenBanking => 'fa-lock-open',
            self::SEPATransfer => 'fa-landmark',
            self::FasterPayments => 'fa-bolt',
            self::MobileMoney => 'fa-mobile-screen-button',
            self::VirtualCard => 'fa-id-card',
            self::RegionalProvider => 'fa-globe',
            self::Paysafecard => 'fa-ticket',
            self::Neosurf => 'fa-barcode',
            self::GiftCard => 'fa-gift',
        };
    }

    /**
     * Font Awesome icon prefix (fas, fab).
     */
    public function faPrefix(): string
    {
        return match ($this) {
            self::ApplePay, self::GooglePay, self::PayPal => 'fab',
            default => 'fas',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Card => 'credit-card',
            self::BankTransfer, self::InstantBankTransfer => 'building-columns',
            self::USSD => 'hashtag',
            self::Crypto => 'bitcoin-sign',
            self::ApplePay => 'apple',
            self::GooglePay => 'google',
            self::PayPal => 'paypal',
            self::Skrill, self::Neteller, self::DigitalWallet => 'wallet',
            self::OpenBanking => 'lock-open',
            self::SEPATransfer => 'landmark',
            self::FasterPayments => 'bolt',
            self::MobileMoney => 'mobile-screen',
            self::VirtualCard => 'id-card',
            self::RegionalProvider => 'globe',
            self::Paysafecard => 'ticket',
            self::Neosurf => 'barcode',
            self::GiftCard => 'gift',
        };
    }

    public function featureFlag(): ?string
    {
        return match ($this) {
            self::GiftCard => 'gift_cards',
            self::Crypto => 'crypto',
            self::MobileMoney => 'mobile_money',
            self::InstantBankTransfer, self::OpenBanking => 'open_banking',
            self::Paysafecard => 'paysafecard',
            self::Neosurf => 'neosurf',
            self::SEPATransfer => 'sepa_transfer',
            self::FasterPayments => 'faster_payments',
            self::VirtualCard => 'virtual_card',
            self::DigitalWallet => 'digital_wallet',
            self::RegionalProvider => 'regional',
            default => null,
        };
    }

    public function isEnabled(): bool
    {
        $flag = $this->featureFlag();

        if ($flag === null) {
            return true;
        }

        return (bool) config("payments.feature_flags.{$flag}", false);
    }

    public function supportsDeposit(): bool
    {
        return true;
    }

    public function supportsWithdrawal(): bool
    {
        return match ($this) {
            self::GiftCard,
            self::ApplePay,
            self::GooglePay,
            self::USSD,
            self::Paysafecard,
            self::Neosurf,
            self::VirtualCard => false,
            default => true,
        };
    }

    /**
     * Device-capability check required on the client side.
     */
    public function deviceCheck(): ?string
    {
        return match ($this) {
            self::ApplePay => 'applePay',
            self::GooglePay => 'googlePay',
            default => null,
        };
    }
}
