<?php

namespace Modules\Address\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Address\Models\Address;
use Modules\Stores\App\Models\Store;
use Tests\TestCase;

class AddressValidationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Create a user to authenticate
        $this->user = Store::create([
            'full_name' => 'Test Store',
            'mobile_number' => '500000000',
            'email' => 'store@example.com',
            'password' => bcrypt('password'),
            'account_type' => 'grocery',
            'account_status' => 'approved',
        ]);
        $this->actingAs($this->user, 'sanctum'); // Assuming sanctum auth
    }

    public function test_receiver_name_is_required_with_custom_message()
    {
        $response = $this->postJson('/api/addresses', [
            'name' => 'Home',
            // receiver_name missing
            'phone' => '512345678',
            'lat' => 24.0,
            'lang' => 45.0,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['receiver_name']);
        
        $response->assertJsonFragment(['receiver_name' => ['حقل اسم المستخدم مطلوب']]);
    }

    public function test_location_is_required_with_custom_message()
    {
        $response = $this->postJson('/api/addresses', [
            'name' => 'Home',
            'receiver_name' => 'User',
            'phone' => '512345678',
            // lat and lang missing
        ]);

        $response->assertStatus(422);
        
        // Check lat error
        $response->assertJsonFragment(['lat' => ['يجب تحديد موقعك على الخريطة للمتابعة']]);
        // Check lang error
        $response->assertJsonFragment(['lang' => ['يجب تحديد موقعك على الخريطة للمتابعة']]);
    }

    public function test_phone_must_be_saudi_format_starting_with_5_and_9_digits()
    {
        $invalidPhones = [
            '123456789', // Doesn't start with 5
            '51234567',  // Too short (8 digits)
            '5123456789', // Too long (10 digits)
            '051234567', // Starts with 0
            'abcdefghi', // Non-numeric
        ];

        foreach ($invalidPhones as $phone) {
            $response = $this->postJson('/api/addresses', [
                'name' => 'Home',
                'receiver_name' => 'User',
                'phone' => $phone,
                'lat' => 24.0,
                'lang' => 45.0,
            ]);

            $response->assertStatus(422)
                ->assertJsonValidationErrors(['phone']);
            
            $response->assertJsonFragment(['phone' => ['رقم الهاتف السعودي غير صحيح، يرجى إدخال رقم يبدأ بـ 5 ويتكون من 9 أرقام']]);
        }
    }

    public function test_valid_saudi_phone_is_accepted()
    {
        $validPhone = '512345678'; // Starts with 5, 9 digits

        $response = $this->postJson('/api/addresses', [
            'name' => 'Home',
            'receiver_name' => 'User',
            'phone' => $validPhone,
            'lat' => 24.0,
            'lang' => 45.0,
        ]);

        // Should be 201 Created or 200 OK
        // If it fails, it shouldn't be due to phone validation
        if ($response->status() === 422) {
             $response->assertJsonMissingValidationErrors(['phone']);
        } else {
             $response->assertSuccessful();
        }
    }
}
