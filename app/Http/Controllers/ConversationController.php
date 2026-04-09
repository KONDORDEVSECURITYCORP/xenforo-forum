<?php

namespace App\Http\Controllers;

use App\Models\ConversationMaster;
use App\Models\ConversationMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ConversationController extends Controller
{
    /**
     * List user's conversations
     */
    public function index()
    {
        $conversations = Auth::user()->conversations()
            ->with(['starter', 'lastMessage'])
            ->orderBy('last_message_date', 'desc')
            ->paginate(20);

        return view('conversations.index', compact('conversations'));
    }

    /**
     * Show create conversation form
     */
    public function create()
    {
        return view('conversations.create');
    }

    /**
     * Store new conversation
     */
    public function store(Request $request)
    {
        $request->validate([
            'recipients' => 'required|string',
            'title' => 'required|string|max:150',
            'message' => 'required|string|min:5',
        ]);

        $user = Auth::user();
        $now = time();

        // Parse recipients
        $recipientNames = array_map('trim', explode(',', $request->recipients));
        $recipients = User::whereIn('username', $recipientNames)
            ->where('user_id', '!=', $user->user_id)
            ->get();

        if ($recipients->isEmpty()) {
            return back()->withErrors(['recipients' => 'No valid recipients found'])->withInput();
        }

        DB::transaction(function () use ($user, $request, $recipients, $now) {
            // Create conversation
            $conversation = ConversationMaster::create([
                'title' => $request->title,
                'user_id' => $user->user_id,
                'username' => $user->username,
                'start_date' => $now,
                'last_message_date' => $now,
                'recipient_count' => $recipients->count() + 1,
                'recipients' => '',
            ]);

            // Create first message
            $message = ConversationMessage::create([
                'conversation_id' => $conversation->conversation_id,
                'message_date' => $now,
                'user_id' => $user->user_id,
                'username' => $user->username,
                'message' => $request->message,
            ]);

            // Update conversation
            $conversation->update([
                'first_message_id' => $message->message_id,
                'last_message_id' => $message->message_id,
                'last_message_user_id' => $user->user_id,
                'last_message_username' => $user->username,
            ]);

            // Add recipients
            $conversation->recipients()->attach($user->user_id, [
                'recipient_state' => 'active',
                'last_read_date' => $now,
            ]);

            foreach ($recipients as $recipient) {
                $conversation->recipients()->attach($recipient->user_id, [
                    'recipient_state' => 'active',
                    'last_read_date' => 0,
                ]);
                $recipient->increment('conversations_unread');
            }
        });

        return redirect()->route('conversations.index')
            ->with('success', 'Conversation started successfully!');
    }

    /**
     * Show conversation
     */
    public function show($id)
    {
        $conversation = ConversationMaster::with(['starter', 'recipients'])
            ->findOrFail($id);

        // Check if user is participant
        if (!$conversation->recipients->contains('user_id', Auth::id())) {
            abort(403);
        }

        $messages = $conversation->messages()
            ->with('user')
            ->orderBy('message_date', 'asc')
            ->paginate(20);

        // Mark as read
        DB::table('xf_conversation_recipient')
            ->where('conversation_id', $id)
            ->where('user_id', Auth::id())
            ->update(['last_read_date' => time()]);

        return view('conversations.show', compact('conversation', 'messages'));
    }

    /**
     * Reply to conversation
     */
    public function reply(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|min:5',
        ]);

        $conversation = ConversationMaster::findOrFail($id);
        
        if (!$conversation->recipients->contains('user_id', Auth::id())) {
            abort(403);
        }

        $user = Auth::user();
        $now = time();

        $message = ConversationMessage::create([
            'conversation_id' => $id,
            'message_date' => $now,
            'user_id' => $user->user_id,
            'username' => $user->username,
            'message' => $request->message,
        ]);

        $conversation->increment('reply_count');
        $conversation->update([
            'last_message_date' => $now,
            'last_message_id' => $message->message_id,
            'last_message_user_id' => $user->user_id,
            'last_message_username' => $user->username,
        ]);

        return back()->with('success', 'Reply sent!');
    }
}
