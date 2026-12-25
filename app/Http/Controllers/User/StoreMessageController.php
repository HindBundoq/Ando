<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StoreMessageController extends Controller
{
    private function thread(Request $request, Store $store)
    {
        $user = $request->user();
        abort_unless($user->isPersonal() && $user->is_active, 403);
        abort_unless($store->isApproved() && $store->owner?->is_active && $store->owner->isVendor(), 404);
        return DB::table('store_messages')->where('store_id', $store->id)->where('customer_id', $user->id);
    }
    public function show(Request $request, Store $store)
    {
        $this->thread($request, $store);
        return view('pages.user.message-thread', compact('store'));
    }
    public function poll(Request $request, Store $store)
    {
        $query = $this->thread($request, $store);
        $after = $request->validate(['after'=>'nullable|integer|min:0'])['after'] ?? 0;
        $rows = $after ? $query->where('id','>',$after)->orderBy('id')->limit(100)->get() : $query->orderByDesc('id')->limit(100)->get()->reverse()->values();
        $this->thread($request,$store)->where('from_store',true)->whereIn('id',$rows->pluck('id'))->whereNull('read_at')->update(['read_at'=>now()]);
        return response()->json($rows->map(fn($row)=>['id'=>$row->id,'body'=>$row->body,'mine'=>!$row->from_store,'created_at'=>$row->created_at]))->header('Cache-Control','no-store');
    }
    public function send(Request $request, Store $store)
    {
        $this->thread($request,$store);
        $data = $request->validate(['body'=>'required|string|max:2000']);
        DB::table('store_messages')->insert(['store_id'=>$store->id,'customer_id'=>$request->user()->id,'from_store'=>false,'body'=>$data['body'],'created_at'=>now(),'updated_at'=>now()]);
        return response()->json(['ok'=>true],201);
    }
}
