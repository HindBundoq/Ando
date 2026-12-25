<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\AI\GiftCatalog;
use App\Services\ChatService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    public function __construct(private ChatService $chat, private GiftCatalog $catalog) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $thread = $this->thread($request);
        $messages = $user->aiMessages()->where('thread_key', $thread)->orderByDesc('id')->paginate(60)->withQueryString();
        $ids = $messages->getCollection()->flatMap(fn ($message) => $message->product_ids ?? [])->unique()->all();

        return view('pages.user.chat', [
            'messages' => $messages,
            'thread' => $thread,
            'newThread' => (string) Str::uuid(),
            'threads' => $user->aiMessages()->where('role', 'user')->oldest('id')->get(['thread_key', 'content', 'thread_title'])->unique('thread_key')->reverse()->values(),
            'orderedMessages' => $messages->getCollection()->reverse()->values(),
            'products' => $this->catalog->availableByIds($ids),
            'wishedIds' => $user->wishlistItems()->active()->pluck('product_id')->all(),
            'configured' => $this->chat->isConfigured(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'message' => ['required_without:image', 'nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=4096,max_height=4096'],
            'personalize' => ['sometimes', 'boolean'],
            'budget' => ['nullable', 'numeric', 'min:0', 'max:100000', 'decimal:0,3'],
        ]);

        $this->chat->send($request->user(), $data['message'] ?? __('Find gifts similar to this image.'), isset($data['budget']) ? (string) $data['budget'] : null, $this->thread($request), $request->file('image'), $request->boolean('personalize'));

        return redirect()->route('chat.index', ['thread' => $this->thread($request)])->with('assistant_animate', true)->withFragment('latest');
    }

    private function thread(Request $request): ?string
    {
        $value = $request->input('thread');
        abort_unless($value === null || (is_string($value) && Str::isUuid($value)), 404);

        return $value;
    }

    public function rename(Request $request): RedirectResponse
    {
        $data = $request->validate(['title' => ['required', 'string', 'max:80']]);
        $thread = $this->thread($request);
        $messages = $request->user()->aiMessages()->where('thread_key', $thread);
        abort_unless($messages->exists(), 404);
        $messages->update(['thread_title' => $data['title']]);

        return redirect()->route('chat.index', ['thread' => $thread]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $this->chat->clear($request->user(), $this->thread($request));

        return redirect()->route('chat.index')->with('success', __('Conversation cleared.'));
    }
}
