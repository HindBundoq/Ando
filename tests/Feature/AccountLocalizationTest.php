<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountLocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_home_and_empty_wishlist_use_the_selected_language(): void
    {
        $this->withoutVite();
        $user = User::factory()->create(['first_name' => 'Omar']);

        $this->actingAs($user)->withSession(['locale' => 'ar']);
        $this->get(route('home'))->assertOk()
            ->assertSee('<html lang="ar" dir="rtl">', false)
            ->assertSee('المناسبات خلال 60 يوماً')
            ->assertSee('تابع أصدقاءك لتكتشف أمنياتهم')
            ->assertSee('data-nav-hero', false)
            ->assertSee('home-personal-activity', false)
            ->assertSee('نشاطي')
            ->assertDontSee('Follow friends to see their wishes');
        $this->get(route('wishlist.index'))->assertOk()
            ->assertSee('قائمة أمنياتك فارغة')
            ->assertSee('account-wishlist__controls', false)
            ->assertDontSee('Your wishlist is empty');

        $this->post(route('locale.update'), ['locale' => 'en'])->assertRedirect();
        $this->get(route('home'))->assertOk()
            ->assertSee('<html lang="en" dir="ltr">', false)
            ->assertSee('Next 60 days')
            ->assertSee('Follow friends to see their wishes');
        $this->get(route('wishlist.index'))->assertOk()
            ->assertSee('Your wishlist is empty')
            ->assertDontSee('قائمة أمنياتك فارغة');
    }

    public function test_saved_gifts_and_actions_are_translated_without_renaming_database_records(): void
    {
        $this->withoutVite();
        $user = $this->person();
        $product = $this->product(['name' => 'Aura Wireless Headphones']);
        $user->wishlistItems()->create(['product_id' => $product->id]);

        $this->actingAs($user)->withSession(['locale' => 'ar'])
            ->get(route('wishlist.index'))->assertOk()
            ->assertSee('سماعات أورا اللاسلكية')
            ->assertSee('إزالة')
            ->assertSee('المتابعون فقط');
        $this->withSession(['locale' => 'en'])->get(route('wishlist.index'))->assertOk()
            ->assertSee('Aura Wireless Headphones')
            ->assertSee('Remove')
            ->assertSee('Followers only');

        $this->assertSame('Aura Wireless Headphones', $product->fresh()->name);
    }

    public function test_profile_and_settings_localize_form_labels(): void
    {
        $this->withoutVite();
        $user = $this->person();

        $this->actingAs($user)->withSession(['locale' => 'ar'])
            ->get(route('profiles.show', $user))->assertOk()->assertSee('تعديل الملف الشخصي');
        $this->get(route('profile.edit'))->assertOk()
            ->assertSee('تفاصيل التوصيل')
            ->assertSee('حفظ الإعدادات');
        $this->withSession(['locale' => 'en'])->get(route('profile.edit'))->assertOk()
            ->assertSee('Delivery details')
            ->assertSee('Save settings');
    }
}
