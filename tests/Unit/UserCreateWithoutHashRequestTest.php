<?php

namespace Tests\Unit;

use App\Http\Requests\Sosvan\User\UserCreateWithoutHashRequest;
use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
use Illuminate\Validation\Factory;
use PHPUnit\Framework\TestCase;

class UserCreateWithoutHashRequestTest extends TestCase
{
    public function test_validated_data_retains_phone(): void
    {
        $validator = new Factory(new Translator(new ArrayLoader, 'en'));
        $data = ['email' => 'driver@example.test', 'name' => 'Jonas', 'surname' => 'Jonaitis', 'password' => 'existing-hash', 'phone' => '+37061234567'];

        $validated = $validator->make($data, (new UserCreateWithoutHashRequest)->rules())->validated();

        $this->assertSame($data['phone'], $validated['phone'] ?? null);
    }

    public function test_missing_or_invalid_phone_is_rejected(): void
    {
        $validator = new Factory(new Translator(new ArrayLoader, 'en'));
        $data = ['email' => 'driver@example.test', 'name' => 'Jonas', 'surname' => 'Jonaitis', 'password' => 'existing-hash'];
        $rules = (new UserCreateWithoutHashRequest)->rules();

        $this->assertTrue($validator->make($data, $rules)->errors()->has('phone'));

        foreach ([null, '', '   ', ['invalid']] as $phone) {
            $this->assertTrue($validator->make([...$data, 'phone' => $phone], $rules)->errors()->has('phone'));
        }
    }
}
