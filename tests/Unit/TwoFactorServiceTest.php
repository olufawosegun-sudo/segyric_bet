<?php

namespace Tests\Unit;

use App\Models\User;
use App\Services\Security\TwoFactorService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class TwoFactorServiceTest extends TestCase
{
    use DatabaseTransactions;

    private TwoFactorService $twoFactorService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->twoFactorService = app(TwoFactorService::class);
    }

    /**
     * Test local/testing environment bypass code.
     */
    public function test_dev_bypass_code_succeeds(): void
    {
        $user = User::factory()->create();
        $this->assertTrue($this->twoFactorService->verify($user, '000000'));
    }

    /**
     * Test verifying invalid code returns false.
     */
    public function test_invalid_code_fails(): void
    {
        $user = User::factory()->create();
        $this->assertFalse($this->twoFactorService->verify($user, '123456'));
    }

    /**
     * Test native TOTP verification logic.
     */
    public function test_totp_verification_succeeds_with_valid_code(): void
    {
        $secret = 'JBSWY3DPEHPK3PXP'; // Base32 encoded secret: "Hello!"
        $user = User::factory()->create([
            'two_factor_secret' => $secret,
        ]);

        // Generate current TOTP code using the secret keys
        $code = $this->generateTotpCode($secret);

        // Verify the code is valid
        $this->assertTrue($this->twoFactorService->verify($user, $code));
    }

    /**
     * Helper method to generate valid TOTP code for testing.
     */
    private function generateTotpCode(string $secret): string
    {
        $secret = str_replace(' ', '', strtoupper($secret));
        $base32chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $base32charsFlipped = array_flip(str_split($base32chars));
        
        $secret = str_replace('=', '', $secret);
        $binaryString = "";
        foreach (str_split($secret) as $c) {
            $binaryString .= str_pad(decbin($base32charsFlipped[$c]), 5, '0', STR_PAD_LEFT);
        }
        $eightBits = str_split($binaryString, 8);
        $binaryKey = "";
        foreach ($eightBits as $bin) {
            if (strlen($bin) === 8) {
                $binaryKey .= chr(bindec($bin));
            }
        }

        $timeCounter = floor(time() / 30);
        $timeBinary = pack('N*', 0) . pack('N*', $timeCounter);
        $hash = hash_hmac('sha1', $timeBinary, $binaryKey, true);
        $offset = ord($hash[19]) & 0xf;
        $otp = (
            ((ord($hash[$offset]) & 0x7f) << 24) |
            ((ord($hash[$offset + 1]) & 0xff) << 16) |
            ((ord($hash[$offset + 2]) & 0xff) << 8) |
            (ord($hash[$offset + 3]) & 0xff)
        ) % pow(10, 6);
        
        return str_pad((string)$otp, 6, '0', STR_PAD_LEFT);
    }
}
