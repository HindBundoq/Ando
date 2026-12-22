<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    private function me(Request $request): User
    {
        $me = $request->user();
        abort_unless($me->isPersonal() && $me->is_active, 403);
        return $me;
    }

    private function thread(Request $request, User $user)
    {
        $me = $this->me($request);
        abort_unless($user->isPersonal() && $user->is_active && $user->id !== $me->id, 404);
        return DB::table('personal_messages')->where(function ($q) use ($me, $user) {
            $q->where(fn ($pair) => $pair->where('sender_id', $me->id)->where('recipient_id', $user->id))
              ->orWhere(fn ($pair) => $pair->where('sender_id', $user->id)->where('recipient_id', $me->id));
        });
    }

    public function index(Request $request)
    {
        $me = $this->me($request);
        $peers = DB::table('personal_messages')->where('sender_id', $me->id)->orWhere('recipient_id', $me->id)
            ->selectRaw('CASE WHEN sender_id = ? THEN recipient_id ELSE sender_id END AS peer_id, MAX(id) AS latest_id', [$me->id])
            ->groupBy('peer_id');
        $personal = User::query()->joinSub($peers, 'peers', 'users.id', '=', 'peers.peer_id')
            ->join('personal_messages as latest', 'latest.id', '=', 'peers.latest_id')
            ->where('users.role', 'user')->where('users.is_active', true)
            ->selectRaw("'person' as kind, users.id as peer_id, latest.body, latest.created_at, latest.id as latest_id");
        $storePeers = DB::table('store_messages')->where('customer_id', $me->id)
            ->selectRaw('store_id, MAX(id) as latest_id')->groupBy('store_id');
        $storeThreads = \App\Models\Store::query()->joinSub($storePeers, 'peers', 'stores.id', '=', 'peers.store_id')
            ->join('store_messages as latest', 'latest.id', '=', 'peers.latest_id')
            ->where('stores.status', 'approved')->whereHas('owner', fn ($q) => $q->where('is_active', true)->where('role', 'vendor'))
            ->selectRaw("'store' as kind, stores.id as peer_id, latest.body, latest.created_at, latest.id as latest_id");
        $threads = DB::query()->fromSub($personal->toBase()->unionAll($storeThreads->toBase()), 'threads')
            ->orderByDesc('created_at')->orderByDesc('latest_id')->orderBy('kind')->paginate(30);
        $users = User::whereIn('id', $threads->getCollection()->where('kind', 'person')->pluck('peer_id'))->get()->keyBy('id');
        $stores = \App\Models\Store::whereIn('id', $threads->getCollection()->where('kind', 'store')->pluck('peer_id'))->get()->keyBy('id');
        $unread = DB::table('personal_messages')->where('recipient_id', $me->id)->whereNull('read_at')->selectRaw('sender_id, COUNT(*) AS total')->groupBy('sender_id')->pluck('total','sender_id');
        $storeUnread = DB::table('store_messages')->where('customer_id', $me->id)->where('from_store', true)->whereNull('read_at')->selectRaw('store_id, COUNT(*) AS total')->groupBy('store_id')->pluck('total','store_id');
        return view('pages.user.messages', compact('threads', 'users', 'stores', 'unread', 'storeUnread'));
    }

    public function show(Request $request, User $user)
    {
        $this->thread($request, $user);
        return view('pages.user.message-thread', ['peer' => $user]);
    }

    public function poll(Request $request, User $user)
    {
        $query = $this->thread($request, $user);
        $after = $request->validate(['after'=>'nullable|integer|min:0'])['after'] ?? 0;
        $rows = $after ? $query->where('id','>',$after)->orderBy('id')->limit(100)->get() : $query->orderByDesc('id')->limit(100)->get()->reverse()->values();
        DB::table('personal_messages')->where('sender_id',$user->id)->where('recipient_id',$request->user()->id)->whereIn('id',$rows->pluck('id'))->whereNull('read_at')->update(['read_at'=>now()]);
        return response()->json($rows->map(fn ($row) => ['id'=>$row->id,'body'=>$row->body,'mine'=>(int)$row->sender_id === (int)$request->user()->id,'created_at'=>$row->created_at]))->header('Cache-Control','no-store');
    }

    public function store(Request $request, User $user)
    {
        $this->thread($request, $user);
        $data = $request->validate(['body'=>'required|string|max:2000']);
        DB::table('personal_messages')->insert(['sender_id'=>$request->user()->id,'recipient_id'=>$user->id,'body'=>$data['body'],'created_at'=>now(),'updated_at'=>now()]);
        return response()->json(['ok'=>true],201);
    }
}
