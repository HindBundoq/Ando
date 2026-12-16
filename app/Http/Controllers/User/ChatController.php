<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\ChatService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function __construct(private ChatService $chat) {}

    public function index(Request $request): View
    {
        return view('pages.user.chat', [
            'messages' => $request->user()->aiMessages()->orderBy('id')->get(),
            'configured' => filled(config('services.anthropic.key')),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['message' => ['required', 'string', 'max:1000']]);

        $this->chat->send($request->user(), $data['message']);

        return redirect()->route('chat.index')->withFragment('latest');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $this->chat->clear($request->user());

        return redirect()->route('chat.index')->with('success', __('Conversation cleared.'));
    }
}
