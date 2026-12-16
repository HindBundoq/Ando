<?php

namespace Tests\Feature;

use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MerchantOnboardingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_landing_is_public_and_defaults_to_arabic(): void
    {
        $this->get('/sell')->assertOk()->assertSee('dir="rtl"', false)
            ->assertSee('وسّع أعمالك وكن جزءاً من لحظاتهم الجميلة.');
        $this->get('/sell?lang=en')->assertOk()->assertSee('dir="ltr"', false)
            ->assertSee('Grow your business and be part of their special moments.');
        $this->get('/sell/apply')->assertRedirect(route('login'));
    }

    public function test_existing_personal_account_submits_only_one_application_and_keeps_its_role(): void
    {
        $user = User::factory()->create();
        $data = [
            'store_name' => 'متجر الورد',
            'phone' => '+962 790000000',
            'governorate' => 'Amman',
            'address' => 'Amman',
            'owner_id' => 999,
            'status' => 'approved',
        ];

        $this->actingAs($user)->post('/sell/apply', $data)
            ->assertRedirect(route('vendor.application', ['lang' => 'ar']));
        $this->assertDatabaseHas('stores', ['owner_id' => $user->id, 'status' => 'pending']);
        $this->assertSame('user', $user->fresh()->role);
        $this->assertDatabaseCount('users', 1);
        $this->actingAs($user)->post('/sell/apply', $data);
        $this->assertDatabaseCount('stores', 1);
        $this->get('/sell/apply')->assertOk()->assertSee('طلبك بانتظار الموافقة');
        $this->get('/vendor')->assertForbidden();
        $this->get('/wishlist')->assertOk();
    }

    public function test_only_approved_personal_owner_can_open_store_dashboard(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/sell/apply', [
            'store_name' => 'Flowers', 'phone' => '0790000000',
            'governorate' => 'Amman', 'address' => 'Amman',
        ]);
        $store = Store::where('owner_id', $user->id)->firstOrFail();
        $store->forceFill(['status' => 'approved', 'subscription_ends_at' => now()->addMonth()])->save();

        $this->get('/vendor')->assertOk();
        $this->get('/wishlist')->assertOk();
        $this->get('/admin')->assertForbidden();

        $store->forceFill(['status' => 'suspended'])->save();
        $this->get('/vendor')->assertForbidden();
        $this->get('/sell/apply')->assertOk()->assertSee('تم إيقاف المتجر');
    }

    public function test_unverified_personal_owner_can_apply_but_must_verify_before_dashboard(): void
    {
        \Illuminate\Support\Facades\Notification::fake();
        $user = User::factory()->unverified()->create();
        $this->actingAs($user)->post('/sell/apply', [
            'store_name' => 'Flowers', 'phone' => '0790000000',
            'governorate' => 'Amman', 'address' => 'Amman',
        ])->assertRedirect(route('vendor.application', ['lang' => 'ar']));
        $store = Store::where('owner_id', $user->id)->firstOrFail();
        $store->forceFill(['status' => 'approved', 'subscription_ends_at' => now()->addMonth()])->save();
        $this->get('/vendor')->assertRedirect(route('verification.notice'));
        $this->get('/verify-email')->assertOk();
        $this->post(route('verification.send'))->assertSessionHas('status', 'verification-link-sent');
        \Illuminate\Support\Facades\Notification::assertSentTo($user, \Illuminate\Auth\Notifications\VerifyEmail::class);
        $this->get('/wishlist')->assertOk();
    }

    public function test_admin_cannot_apply_and_rejected_owner_can_resubmit(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get('/sell/apply')->assertForbidden();
        $user = User::factory()->create();
        $data = ['store_name' => 'Flowers', 'phone' => '0790000000', 'governorate' => 'Amman', 'address' => 'Amman'];
        $this->actingAs($user)->post('/sell/apply', $data);
        $store = Store::where('owner_id', $user->id)->firstOrFail();
        $store->forceFill(['status' => 'rejected', 'rejection_reason' => 'Update address'])->save();
        $this->get('/sell/apply?edit=1')->assertOk();
        $this->post('/sell/apply', array_merge($data, ['address' => 'New address']));
        $this->assertDatabaseHas('stores', ['id' => $store->id, 'status' => 'pending', 'rejection_reason' => null, 'address' => 'New address']);
    }
}
