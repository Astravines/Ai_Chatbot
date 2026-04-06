<?php

namespace App\Http\Controllers;

use App\Ai\Agents\StudyAssistant;
use App\Models\agent_conversations;
use App\Models\agent_conversation_messages;
use App\Models\History;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


class ChatController extends Controller
{
    public function index()
    {
        return view('chat.index');
    }

    public function chatList()
    {
        $user = Auth::user();
        $conversations = DB::table('agent_conversations')
            ->where('user_id', $user->id)
            ->orderBy('updated_at', 'desc')
            ->get();
        return response()->json([
            'conversations' => $conversations
        ]);
    }

    public function chatStore(Request $request)
    {
        $user = Auth::user();
        $studyAssistant = new StudyAssistant($user);
        $message = $request->input('message');
        $conversation_id = $request->input('conversation_id');

        try {
            if ($conversation_id) {
                $response = $studyAssistant
                    ->continue($conversation_id, as: $user)
                    ->prompt($message);
            } else {
                $response = $studyAssistant
                    ->forUser($user)
                    ->prompt($message);
            }

            $conversation_id = $response->conversationId;

            History::create([
                'user_id' => Auth::id(),
                'conversation_id' => $response->conversationId,
                'role' => 'user',
                'content' => $message
            ]);

            History::create([
                'user_id' => Auth::id(),
                'conversation_id' => $response->conversationId,
                'role' => 'assistant',
                'content' => $response
            ]);

            return response()->json([
                'answer' => $response,
                'conversation_id' => $conversation_id
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'answer' => ['value' => 'Error: ' . $e->getMessage()]
            ]);
        }
    }

    public function chatDetailPage($id)
    {

        return view('chat.detail', ['conversation_id' => $id]);
    }

    public function chatDetail($id)
    {
        $history = DB::table('agent_conversation_messages')
            ->where('conversation_id', $id)
            ->orderBy('created_at', 'asc')
            ->get();
        return response()->json([
            'history' => $history
        ]);
    }
}
