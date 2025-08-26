<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ChatbotService;
use App\Models\ChatMessage;

class ChatController extends Controller
{
    protected $chatbot;

    public function __construct(ChatbotService $chatbot)
    {
        $this->chatbot = $chatbot;
    }

        public function send(Request $request) {
            $message = $request->input('message');
        
            // Save user's message
            $userMsg = ChatMessage::create([
                'user_id' => auth()->id(),
                'sender' => 'user',
                'message' => $message
            ]);
        
            // Get AI reply
            $reply = $this->chatbot->chat($message);
        
            // Save bot's reply
            ChatMessage::create([
                'user_id' => auth()->id(),
                'sender' => 'bot',
                'message' => $reply
            ]);
        
            return response()->json(['reply' => $reply]);
        }

        public function index() {
            $messages = ChatMessage::where('user_id', auth()->id())
                ->orderBy('created_at', 'asc')
                ->get();
        
            return view('pages.chat', compact('messages'));
        }
}
