<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\GroupGift;
use App\Models\Occasion;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Review;
use App\Models\Store;
use App\Models\User;
use App\Models\WishlistItem;
use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

// Demo accounts and a year of history so every screen and chart has real data. Password for all: "password".
class DemoSeeder extends Seeder
{
    private const STORES = [
        ['Byte Box', 'byte-box', 'Electronics', 'Amman', 'Gadgets that make great gifts, wrapped and ready.', [
            ['Aura Wireless Headphones', 'aura-wireless-headphones', '59.000', 14],
            ['Noir Smart Watch', 'noir-smart-watch', '89.500', 9],
            ['Pebble Bluetooth Speaker', 'pebble-bluetooth-speaker', '27.000', 22],
            ['Instant Film Camera', 'instant-film-camera', '74.000', 6],
            ['Studio Earbuds Case', 'studio-earbuds-case', '12.500', 30],
            ['Fitness Band Lite', 'fitness-band-lite', '34.900', 0],
        ]],
        ['Maison Lina', 'maison-lina', 'Fashion & Accessories', 'Irbid', 'Hand-picked bags, scarves and fine jewellery.', [
            ['Rose Leather Tote', 'rose-leather-tote', '48.000', 8],
            ['Gold Mini Necklace', 'gold-mini-necklace', '65.000', 5],
            ['Classic Aviator Sunglasses', 'classic-aviator-sunglasses', '29.500', 18],
            ['Cashmere Blend Scarf', 'cashmere-blend-scarf', '22.000', 25],
            ['Weekend Crossbody Bag', 'weekend-crossbody-bag', '36.750', 11],
            ['Pearl Drop Earrings', 'pearl-drop-earrings', '31.000', 3],
        ]],
        ['Petal & Glow', 'petal-and-glow', 'Beauty & Self-Care', 'Amman', 'Clean beauty and self-care sets from Jordanian makers.', [
            ['Velvet Rose Perfume', 'velvet-rose-perfume', '42.000', 15],
            ['Glow Skincare Set', 'glow-skincare-set', '38.500', 20],
            ['Matte Lipstick Trio', 'matte-lipstick-trio', '18.000', 40],
            ['Oud and Amber Perfume', 'oud-and-amber-perfume', '55.000', 7],
            ['Calm Night Body Butter', 'calm-night-body-butter', '14.250', 26],
            ['Spa Day Candle', 'spa-day-candle', '11.000', 33],
        ]],
        ['Dar Home Studio', 'dar-home-studio', 'Home & Decor', 'Zarqa', 'Warm, handmade pieces for every kind of home.', [
            ['Linen Table Lamp', 'linen-table-lamp', '44.000', 10],
            ['Olive Tree in Pot', 'olive-tree-in-pot', '25.000', 12],
            ['Hand-Painted Mug Set', 'hand-painted-mug-set', '19.500', 24],
            ['Memory Photo Frame', 'memory-photo-frame', '16.000', 28],
            ['Ceramic Bud Vase', 'ceramic-bud-vase', '13.750', 19],
            ['Cozy Home Gift Box', 'cozy-home-gift-box', '52.000', 9],
        ]],
    ];

    private const PEOPLE = [
        ['Lina', 'Haddad', 'lina', 'Amman', 'Coffee, books and anything rose-gold.'],
        ['Omar', 'Khalil', 'omar', 'Irbid', 'Tech nerd. Will review your gadgets.'],
        ['Sara', 'Nasser', 'sara', 'Amman', 'Skincare first, questions later.'],
        ['Yazan', 'Amin', 'yazan', 'Zarqa', 'Plants, photography and long walks.'],
        ['Rania', 'Saleh', 'rania', 'Aqaba', 'Collecting candles one birthday at a time.'],
        ['Kareem', 'Odeh', 'kareem', 'Madaba', 'Home cook and decor enthusiast.'],
    ];

    public function run(): void
    {
        mt_srand(2026);
        Model::unguard();
        $password = Hash::make('password');

        $this->account('toGift', 'Admin', 'admin', 'admin@wishly.test', 'admin', $password);

        $categories = Category::pluck('id', 'name');
        $occasions = Occasion::all()->keyBy('slug');
        $products = collect();

        foreach (self::STORES as $i => [$name, $slug, $category, $governorate, $about, $items]) {
            $owner = $this->account('Owner', $name, Str::slug($name, '_'), "{$slug}@wishly.test", 'vendor', $password);
            $approvedAt = now()->subMonths(14 - $i);

            $store = Store::create([
                'owner_id' => $owner->id, 'name' => $name, 'slug' => $slug, 'description' => $about,
                'phone' => '+962 6 555 01'.$i.'0', 'governorate' => $governorate, 'address' => "{$governorate} city centre, shop ".($i + 3),
                'status' => 'approved', 'approved_at' => $approvedAt,
                'subscription_ends_at' => $i === 3 ? now()->addDays(2) : now()->addDays(20 + $i * 5),
            ]);

            // Monthly renewals after the trial.
            for ($m = $approvedAt->copy()->addDays(config('wishly.subscription.trial_days')); $m->lt(now()); $m->addMonth()) {
                Payment::create([
                    'user_id' => $owner->id, 'type' => 'subscription', 'store_id' => $store->id,
                    'amount' => config('wishly.subscription.price'), 'status' => 'paid', 'paid_at' => $m->copy(),
                    'stripe_session_id' => 'cs_demo_sub_'.$store->id.'_'.$m->format('Ym'), 'expires_at' => $m->copy()->addMinutes(30), 'created_at' => $m->copy(),
                ]);
            }

            foreach ($items as [$pName, $pSlug, $price, $stock]) {
                $product = Product::create([
                    'store_id' => $store->id, 'category_id' => $categories[$category], 'name' => $pName, 'slug' => $pSlug,
                    'description' => $this->describe($pName, $name), 'price' => $price, 'stock' => $stock,
                    'image_path' => "demo/products/{$pSlug}.svg", 'status' => 'active',
                    'created_at' => now()->subDays(mt_rand(5, 300)),
                ]);
                $product->occasions()->sync($occasions->random(3)->pluck('id'));
                $products->push($product);
            }
        }

        $products->firstWhere('slug', 'pearl-drop-earrings')->forceFill(['status' => 'inactive'])->save();

        // A store waiting for review, so the approval flow can be demoed.
        $pendingOwner = $this->account('Huda', 'Fares', 'sweet_corner', 'sweet-corner@wishly.test', 'vendor', $password);
        Store::create([
            'owner_id' => $pendingOwner->id, 'name' => 'Sweet Corner', 'slug' => 'sweet-corner', 'description' => 'Artisan chocolate boxes and gift hampers.',
            'phone' => '+962 6 555 0990', 'governorate' => 'Balqa', 'address' => 'Salt, Main St', 'status' => 'pending',
        ]);

        $people = collect(self::PEOPLE)->map(fn ($p, $i) => $this->account($p[0], $p[1], $p[2], "{$p[2]}@wishly.test", 'user', $password, [
            'bio' => $p[4], 'phone' => '+962 79 555 10'.$i.'0', 'governorate' => $p[3], 'address' => "{$p[3]}, Street ".($i + 4).', Building '.($i + 10),
            'wishlist_visibility' => $i === 4 ? 'followers' : 'public',
        ]));

        // Everyone follows most of the others.
        foreach ($people as $a) {
            foreach ($people as $b) {
                if ($a->id !== $b->id && mt_rand(1, 10) <= 8) {
                    $a->following()->syncWithoutDetaching([$b->id]);
                }
            }
        }

        // Personal occasions, a few landing in the next weeks.
        $birthday = $occasions['birthday'];
        foreach ($people as $i => $person) {
            $person->userOccasions()->create([
                'occasion_id' => $birthday->id, 'date' => now()->subYears(24 + $i)->addDays(4 + $i * 9)->toDateString(), 'remind_followers' => true,
            ]);
        }
        $people[0]->userOccasions()->create(['occasion_id' => $occasions['graduation']->id, 'date' => now()->addDays(25)->toDateString(), 'remind_followers' => true]);
        $people[5]->userOccasions()->create(['occasion_id' => $occasions['housewarming']->id, 'date' => now()->addDays(40)->toDateString(), 'remind_followers' => false]);

        $listed = $products->where('status', 'active')->where('stock', '>', 0)->values();
        foreach ($people as $person) {
            foreach ($listed->random(5) as $product) {
                WishlistItem::create(['user_id' => $person->id, 'product_id' => $product->id, 'created_at' => now()->subDays(mt_rand(1, 60))]);
            }
        }

        $this->history($people, $listed);
        $this->groupGifts($people);

        // One review held back by the automatic check, for the moderation queue.
        $order = Order::where('status', 'delivered')->whereDoesntHave('reviews')->whereNotNull('sender_id')->first();
        Review::create([
            'order_id' => $order->id, 'user_id' => $order->recipient_id, 'product_id' => $order->product_id, 'rating' => 1,
            'comment' => 'Total scam, call me on 0790000000 for a better deal!!!', 'moderation_status' => 'flagged',
            'ai_flag_reason' => 'Contains a phone number and promotional content.',
        ]);

        Model::reguard();
    }

    // About 140 paid gifts over the last 14 months, weighted towards holidays.
    private function history($people, $products): void
    {
        $peaks = [2 => 2.2, 3 => 2.6, 5 => 1.6, 12 => 2.0];

        for ($i = 0; $i < 140; $i++) {
            do {
                $date = now()->subDays(mt_rand(1, 420))->setTime(mt_rand(9, 22), mt_rand(0, 59));
            } while (mt_rand(1, 100) > 38 * ($peaks[$date->month] ?? 1));

            [$sender, $recipient] = $people->shuffle()->take(2)->values()->all();
            $product = $products->random();
            $age = $date->diffInDays(now());
            $status = match (true) {
                $age > 6 => mt_rand(1, 30) === 1 ? 'cancelled' : 'delivered',
                $age > 4 => 'out_for_delivery',
                $age > 3 => 'ready',
                $age > 1 => 'preparing',
                default => 'paid',
            };

            $order = $this->order($product, $recipient, $date, $status, ['sender_id' => $sender->id]);

            Payment::create([
                'user_id' => $sender->id, 'type' => 'gift', 'order_id' => $order->id,
                'amount' => Money::fromFils($order->totalFils()), 'status' => $status === 'cancelled' ? 'refunded' : 'paid',
                'paid_at' => $date, 'refunded_at' => $status === 'cancelled' ? $date->copy()->addDay() : null,
                'stripe_session_id' => 'cs_demo_gift_'.$order->id, 'expires_at' => $date->copy()->addMinutes(30), 'created_at' => $date,
            ]);

            if ($status === 'delivered' && mt_rand(1, 3) === 1) {
                $this->review($order, $recipient);
            }
        }
    }

    private function groupGifts($people): void
    {
        // Completed last month.
        $item = WishlistItem::where('user_id', $people[1]->id)->first();
        $done = $this->groupGift($item, $people[0], now()->subDays(32), 'completed');
        $this->contribute($done, [$people[0], $people[2], $people[3]], now()->subDays(30));
        $order = $this->order($item->product, $people[1], now()->subDays(28), 'delivered', ['group_gift_id' => $done->id, 'wishlist_item_id' => $item->id]);
        $done->forceFill(['completed_at' => now()->subDays(28)])->save();
        $item->forceFill(['gifted_at' => now()->subDays(28)])->save();
        $this->review($order, $people[1], 'Best surprise ever. Thank you all!');

        // Collecting now, about 60% funded.
        $item = WishlistItem::where('user_id', $people[0]->id)->whereHas('product', fn ($q) => $q->where('price', '>', 30))->first()
            ?? WishlistItem::where('user_id', $people[0]->id)->first();
        $open = $this->groupGift($item, $people[2], now()->subDays(3), 'funding');
        $target = $open->targetFils();
        $paid = [$people[2], $people[3]];
        foreach ($paid as $k => $friend) {
            Payment::create([
                'user_id' => $friend->id, 'type' => 'contribution', 'group_gift_id' => $open->id,
                'amount' => Money::fromFils((int) (round($target * 0.3 / 10) * 10)), 'status' => 'paid',
                'paid_at' => now()->subDays(2 - $k), 'expires_at' => now()->subDays(2 - $k)->addMinutes(30), 'stripe_session_id' => "cs_demo_gg_{$open->id}_{$k}",
            ]);
        }
    }

    private function groupGift(WishlistItem $item, User $creator, Carbon $start, string $status): GroupGift
    {
        return GroupGift::create([
            'wishlist_item_id' => $item->id, 'creator_id' => $creator->id,
            'product_price' => $item->product->price, 'delivery_fee' => config('wishly.delivery_fee'),
            'status' => $status, 'deadline_at' => $start->copy()->addDays(config('wishly.group_gift.deadline_days')), 'created_at' => $start,
        ]);
    }

    private function contribute(GroupGift $groupGift, array $friends, Carbon $date): void
    {
        $target = $groupGift->targetFils();
        $share = intdiv($target, count($friends) * 10) * 10;

        foreach ($friends as $k => $friend) {
            $amount = $k === count($friends) - 1 ? $target - $share * (count($friends) - 1) : $share;
            Payment::create([
                'user_id' => $friend->id, 'type' => 'contribution', 'group_gift_id' => $groupGift->id,
                'amount' => Money::fromFils($amount), 'status' => 'paid', 'paid_at' => $date->copy()->addHours($k * 5),
                'stripe_session_id' => "cs_demo_gg_{$groupGift->id}_{$k}", 'expires_at' => $date->copy()->addMinutes(30),
            ]);
        }
    }

    private function order(Product $product, User $recipient, Carbon $date, string $status, array $source): Order
    {
        return Order::create($source + [
            'recipient_id' => $recipient->id, 'product_id' => $product->id,
            'product_price' => $product->price, 'delivery_fee' => config('wishly.delivery_fee'),
            'gift_message' => collect(['Happy birthday!', 'Congratulations, you deserve it.', 'Thinking of you.', null, 'Enjoy!'])->random(),
            'delivery_phone' => $recipient->phone, 'delivery_governorate' => $recipient->governorate, 'delivery_address' => $recipient->address,
            'status' => $status, 'paid_at' => $date,
            'delivered_at' => $status === 'delivered' ? $date->copy()->addDays(3) : null,
            'cancelled_at' => $status === 'cancelled' ? $date->copy()->addDay() : null,
            'created_at' => $date, 'updated_at' => $date,
        ]);
    }

    private function review(Order $order, User $recipient, ?string $comment = null): void
    {
        $comment ??= collect(['Beautiful quality, exactly as pictured.', 'Arrived quickly and well wrapped.', 'Love it, thank you!', 'Nice gift, packaging could be better.', null])->random();

        Review::create([
            'order_id' => $order->id, 'user_id' => $recipient->id, 'product_id' => $order->product_id,
            'rating' => mt_rand(4, 5), 'comment' => $comment, 'moderation_status' => 'approved',
            'created_at' => $order->delivered_at?->copy()->addDay() ?? now(),
        ]);
    }

    private function account(string $first, string $last, string $username, string $email, string $role, string $password, array $extra = []): User
    {
        return User::create($extra + [
            'first_name' => $first, 'last_name' => $last, 'username' => $username, 'email' => $email,
            'password' => $password, 'role' => $role, 'email_verified_at' => now(), 'created_at' => now()->subMonths(mt_rand(1, 15)),
        ]);
    }

    private function describe(string $product, string $store): string
    {
        return "{$product} from {$store}, chosen because it makes a gift people keep using.\n\nArrives gift-wrapped with a handwritten card carrying your message. Delivered anywhere in Jordan within 2 to 4 working days.";
    }
}
