<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGiftPlanRequest;
use App\Models\GiftPlan;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class GiftPlanController extends Controller
{
    public function index(Request $request)
    {
        return view('pages.user.gift-planner', [
            'plans' => GiftPlan::where('user_id', $request->user()->id)->with(['product', 'userOccasion.occasion'])->orderBy('gift_date')->paginate(20),
            'occasions' => $request->user()->userOccasions()->with('occasion')->get()->filter(fn ($occasion) => $occasion->nextDate()),
            'products' => Product::available()->orderBy('name')->limit(100)->get(),
        ]);
    }

    public function store(StoreGiftPlanRequest $request)
    {
        $data = $request->validated();
        if (!empty($data['user_occasion_id'])) {
            $occasion = $request->user()->userOccasions()->with('occasion')->findOrFail($data['user_occasion_id']);
            $date = $occasion->nextDate();
            if (!$date) {
                throw ValidationException::withMessages(['user_occasion_id' => __('Choose an upcoming occasion.')]);
            }
            $data['gift_date'] = $date->toDateString();
        }
        if (!empty($data['product_id'])) {
            $product = Product::available()->find($data['product_id']);
            if (!$product) {
                throw ValidationException::withMessages(['product_id' => __('Product is unavailable.')]);
            }
            $data['cost'] = $product->price;
        }
        $plan = new GiftPlan($data);
        $plan->user_id = $request->user()->id;
        $plan->save();
        return back()->with('success', __('Gift plan saved.'));
    }

    public function update(Request $request, GiftPlan $giftPlan)
    {
        abort_unless((int) $giftPlan->user_id === (int) $request->user()->id, 403);
        $giftPlan->update($request->validate([
            'status' => ['required', Rule::in(GiftPlan::STATUSES)],
            'cost' => ['required', 'numeric', 'decimal:0,3', 'min:0', 'max:9999999'],
        ]));
        return back()->with('success', __('Gift plan saved.'));
    }

    public function destroy(Request $request, GiftPlan $giftPlan)
    {
        abort_unless((int) $giftPlan->user_id === (int) $request->user()->id, 403);
        $giftPlan->delete();
        return back()->with('success', __('Gift plan removed.'));
    }
}
