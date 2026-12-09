<?php

namespace Tests\Unit;

use Illuminate\Hashing\BcryptHasher;
use PHPUnit\Framework\TestCase;

class SosvanPasswordHashCompatibilityTest extends TestCase
{
    public function test_accepts_sosvan_hashes_and_existing_legacy_passwords(): void
    {
        $config = require __DIR__.'/../../config/hashing.php';
        $hasher = new BcryptHasher($config['bcrypt']);

        foreach ([10, 12] as $cost) {
            $hash = password_hash('test-password', PASSWORD_BCRYPT, ['cost' => $cost]);
            $this->assertTrue($hasher->verifyConfiguration($hash));
            $this->assertTrue($hasher->check('test-password', $hash));
            $this->assertFalse($hasher->check('wrong-password', $hash));
        }

        $this->assertFalse($hasher->verifyConfiguration('plaintext'));
        $this->assertFalse($hasher->verifyConfiguration(password_hash('test-password', PASSWORD_BCRYPT, ['cost' => 13])));
    }
}
