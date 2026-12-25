<?php

namespace Tests\Feature;

use App\Models\Occasion;
use App\Models\User;
use App\Notifications\OccasionReminder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class MyOccasionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_picker_includes_active_public_and_personal_occasions(): void
    {
        $this->withoutVite();
        $user = User::factory()->create();
        $personal = $this->occasion('Birthday', 'birthday', true);
        $public = $this->occasion('Ramadan', 'ramadan', false);
        $inactive = $this->occasion('Inactive', 'inactive', false, false);

        $this->actingAs($user)->withSession(['locale' => 'ar'])->get(route('user-occasions.index'))
            ->assertOk()
            ->assertViewHas('types', fn ($types) => $types->pluck('id')->sort()->values()->all() === [$personal->id, $public->id])
            ->assertSee('data-picker-search', false)
            ->assertSee('رمضان')
            ->assertSee('عيد الميلاد')
            ->assertSee('المناسبات العامة');

        $this->post(route('user-occasions.store'), [
            'occasion_id' => $public->id,
            'date' => '2027-03-10',
            'remind_followers' => 1,
        ])->assertSessionHasNoErrors()->assertRedirect();

        $saved = $user->userOccasions()->firstOrFail();
        $this->assertEquals($public->id, $saved->occasion_id);
        $this->assertSame('2027-03-10', $saved->date->toDateString());
        $this->assertTrue($saved->remind_followers);

        $this->post(route('user-occasions.store'), [
            'occasion_id' => $inactive->id,
            'date' => '2027-03-10',
        ])->assertSessionHasErrors('occasion_id');
        $this->assertSame(1, $user->userOccasions()->count());
    }

    public function test_reminders_are_only_sent_to_opted_in_followers_three_days_before(): void
    {
        config(['wishly.occasion_reminder_days_before' => 3]);
        $this->travelTo(Carbon::parse('2027-03-06 09:00:00'));
        $owner = User::factory()->create();
        $follower = User::factory()->create(['occasion_reminders' => true]);
        $optedOut = User::factory()->create(['occasion_reminders' => false]);
        $nonFollower = User::factory()->create(['occasion_reminders' => true]);
        $owner->followers()->attach([$follower->id, $optedOut->id]);
        $occasion = $this->occasion('Ramadan', 'ramadan', false);
        $owner->userOccasions()->create([
    'occasion_id' => $occasion->id,
    'date' => '2027-03-10',
    'remind_followers' => true,
    'reminder_days' => 3,
    'visibility' => 'followers',
]);

        $this->artisan('occasions:remind')->assertSuccessful();
        $this->assertSame(0, $follower->notifications()->count());

        $this->travelTo(Carbon::parse('2027-03-07 09:00:00'));
        $this->artisan('occasions:remind')->assertSuccessful();
        $this->assertSame(1, $follower->notifications()->where('type', OccasionReminder::class)->count());
        $this->assertSame(0, $optedOut->notifications()->count());
        $this->assertSame(0, $nonFollower->notifications()->count());
        $this->assertSame(0, $owner->notifications()->count());

        $this->artisan('occasions:remind')->assertSuccessful();
        $this->assertSame(1, $follower->notifications()->count());
        $this->travelBack();
    }

    private function occasion(string $name, string $slug, bool $personal, bool $active = true): Occasion
{
    return Occasion::create([
        'name' => $name,
        'slug' => $slug,
        'is_personal' => $personal,
        'is_active' => $active,
        'is_recurring' => false,
        'date' => $personal ? null : '2027-03-10',
    ]);
}
}
