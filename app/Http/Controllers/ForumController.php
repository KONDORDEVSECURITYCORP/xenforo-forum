<?php

namespace App\Http\Controllers;

use App\Models\Node;
use App\Models\Forum;
use App\Models\Thread;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForumController extends Controller
{
    /**
     * Display the forum home page with categories and forums
     */
    public function index()
    {
        $nodes = Node::with(['children' => function($query) {
            $query->visible()->orderBy('display_order');
        }, 'children.forum', 'children.forum.lastPostUser'])
            ->rootNodes()
            ->visible()
            ->orderBy('display_order')
            ->get();

        $stats = [
            'threads' => Thread::visible()->count(),
            'posts' => Post::visible()->count(),
            'users' => User::count(),
            'latest_user' => User::orderBy('register_date', 'desc')->first(),
        ];

        $onlineUsers = User::where('last_activity', '>', time() - 900)->get();

        return view('forum.index', compact('nodes', 'stats', 'onlineUsers'));
    }

    /**
     * Display a specific forum with its threads
     */
    public function showForum($nodeId, $slug = null)
    {
        $node = Node::with('forum')->findOrFail($nodeId);
        
        if (!$node->isForum()) {
            abort(404);
        }

        $forum = $node->forum;

        // Get sticky threads
        $stickyThreads = Thread::with(['user', 'lastPostUser'])
            ->where('node_id', $nodeId)
            ->visible()
            ->sticky()
            ->orderBy('last_post_date', 'desc')
            ->get();

        // Get regular threads with pagination
        $threads = Thread::with(['user', 'lastPostUser', 'prefix'])
            ->where('node_id', $nodeId)
            ->visible()
            ->notSticky()
            ->orderBy('last_post_date', 'desc')
            ->paginate(20);

        // Get subforums
        $subforums = Node::with('forum')
            ->where('parent_node_id', $nodeId)
            ->where('node_type_id', 'Forum')
            ->visible()
            ->orderBy('display_order')
            ->get();

        // Breadcrumbs
        $breadcrumbs = $this->getBreadcrumbs($node);

        return view('forum.show', compact('node', 'forum', 'stickyThreads', 'threads', 'subforums', 'breadcrumbs'));
    }

    /**
     * Display a specific thread with its posts
     */
    public function showThread($threadId, $slug = null)
    {
        $thread = Thread::with(['user', 'node', 'forum', 'prefix'])
            ->visible()
            ->findOrFail($threadId);

        // Increment view count
        $thread->increment('view_count');

        // Get posts with pagination
        $posts = Post::with(['user', 'user.profile', 'user.userGroup', 'reactions', 'reactions.user', 'attachments'])
            ->where('thread_id', $threadId)
            ->visible()
            ->orderBy('post_date', 'asc')
            ->paginate(15);

        // Breadcrumbs
        $breadcrumbs = $this->getBreadcrumbs($thread->node);
        $breadcrumbs[] = ['title' => $thread->title, 'url' => null];

        return view('forum.thread', compact('thread', 'posts', 'breadcrumbs'));
    }

    /**
     * Show form to create a new thread
     */
    public function createThread($nodeId)
    {
        $node = Node::with('forum')->findOrFail($nodeId);
        
        if (!$node->isForum() || !$node->forum->allow_posting) {
            abort(403, 'Posting is not allowed in this forum');
        }

        $breadcrumbs = $this->getBreadcrumbs($node);
        $breadcrumbs[] = ['title' => 'Create Thread', 'url' => null];

        return view('forum.create-thread', compact('node', 'breadcrumbs'));
    }

    /**
     * Store a new thread
     */
    public function storeThread(Request $request, $nodeId)
    {
        $request->validate([
            'title' => 'required|string|max:150',
            'message' => 'required|string|min:10',
        ]);

        $node = Node::with('forum')->findOrFail($nodeId);
        
        if (!$node->isForum() || !$node->forum->allow_posting) {
            abort(403);
        }

        $user = Auth::user();
        $now = time();

        // Create thread
        $thread = Thread::create([
            'node_id' => $nodeId,
            'title' => $request->title,
            'user_id' => $user->user_id,
            'username' => $user->username,
            'post_date' => $now,
            'last_post_date' => $now,
            'last_post_user_id' => $user->user_id,
            'last_post_username' => $user->username,
            'discussion_state' => 'visible',
            'discussion_open' => 1,
            'tags' => '',
            'custom_fields' => '',
            'type_data' => '',
        ]);

        // Create first post
        $post = Post::create([
            'thread_id' => $thread->thread_id,
            'user_id' => $user->user_id,
            'username' => $user->username,
            'post_date' => $now,
            'message' => $request->message,
            'message_state' => 'visible',
            'position' => 0,
            'type_data' => '',
        ]);

        // Update thread with first post
        $thread->update([
            'first_post_id' => $post->post_id,
            'last_post_id' => $post->post_id,
        ]);

        // Update forum stats
        $node->forum->increment('discussion_count');
        $node->forum->increment('message_count');
        $node->forum->update([
            'last_post_id' => $post->post_id,
            'last_post_date' => $now,
            'last_post_user_id' => $user->user_id,
            'last_post_username' => $user->username,
            'last_thread_id' => $thread->thread_id,
            'last_thread_title' => $thread->title,
        ]);

        // Update user message count
        $user->increment('message_count');

        return redirect()->route('thread.show', [$thread->thread_id, \Str::slug($thread->title)])
            ->with('success', 'Thread created successfully!');
    }

    /**
     * Store a reply to a thread
     */
    public function storeReply(Request $request, $threadId)
    {
        $request->validate([
            'message' => 'required|string|min:5',
        ]);

        $thread = Thread::with('forum')->visible()->findOrFail($threadId);
        
        if (!$thread->isOpen()) {
            abort(403, 'This thread is closed');
        }

        $user = Auth::user();
        $now = time();

        // Create post
        $post = Post::create([
            'thread_id' => $threadId,
            'user_id' => $user->user_id,
            'username' => $user->username,
            'post_date' => $now,
            'message' => $request->message,
            'message_state' => 'visible',
            'position' => $thread->reply_count + 1,
            'type_data' => '',
        ]);

        // Update thread
        $thread->increment('reply_count');
        $thread->update([
            'last_post_date' => $now,
            'last_post_id' => $post->post_id,
            'last_post_user_id' => $user->user_id,
            'last_post_username' => $user->username,
        ]);

        // Update forum
        $thread->forum->increment('message_count');
        $thread->forum->update([
            'last_post_id' => $post->post_id,
            'last_post_date' => $now,
            'last_post_user_id' => $user->user_id,
            'last_post_username' => $user->username,
            'last_thread_id' => $thread->thread_id,
            'last_thread_title' => $thread->title,
        ]);

        // Update user message count
        $user->increment('message_count');

        return redirect()->route('thread.show', [$threadId, \Str::slug($thread->title)])
            ->with('success', 'Reply posted successfully!');
    }

    /**
     * Get breadcrumbs for a node
     */
    private function getBreadcrumbs($node)
    {
        $breadcrumbs = [];
        $current = $node;
        
        while ($current) {
            array_unshift($breadcrumbs, [
                'title' => $current->title,
                'url' => $current->isForum() 
                    ? route('forum.show', [$current->node_id, \Str::slug($current->title)])
                    : null
            ]);
            $current = $current->parent;
        }
        
        return $breadcrumbs;
    }

    /**
     * Search forums
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        $type = $request->get('type', 'all');
        $author = $request->get('author');
        $newerThan = $request->get('newer_than');
        $sort = $request->get('sort', 'relevance');
        
        if (!$query) {
            return view('forum.search', ['results' => null]);
        }
        
        if (strlen($query) < 3) {
            return view('forum.search', ['results' => null])
                ->with('error', 'Search query must be at least 3 characters');
        }

        $results = collect();

        // Search threads
        if ($type === 'all' || $type === 'threads') {
            $threadQuery = Thread::with(['user', 'node', 'forum'])
                ->visible()
                ->where('title', 'LIKE', "%{$query}%");
            
            if ($author) {
                $threadQuery->where('username', 'LIKE', "%{$author}%");
            }
            if ($newerThan) {
                $threadQuery->where('post_date', '>', time() - ($newerThan * 86400));
            }
            
            $threads = $threadQuery->orderBy($sort === 'date' ? 'post_date' : 'last_post_date', 'desc')
                ->limit(50)
                ->get();
            $results = $results->merge($threads);
        }

        // Search posts
        if ($type === 'all' || $type === 'posts') {
            $postQuery = Post::with(['user', 'thread', 'thread.node'])
                ->visible()
                ->where('message', 'LIKE', "%{$query}%");
            
            if ($author) {
                $postQuery->where('username', 'LIKE', "%{$author}%");
            }
            if ($newerThan) {
                $postQuery->where('post_date', '>', time() - ($newerThan * 86400));
            }
            
            $posts = $postQuery->orderBy('post_date', 'desc')
                ->limit(50)
                ->get();
            $results = $results->merge($posts);
        }

        // Search members
        if ($type === 'all' || $type === 'members') {
            $memberQuery = User::where('user_state', 'valid')
                ->where(function($q) use ($query) {
                    $q->where('username', 'LIKE', "%{$query}%")
                      ->orWhere('email', 'LIKE', "%{$query}%");
                });
            
            if ($newerThan) {
                $memberQuery->where('register_date', '>', time() - ($newerThan * 86400));
            }
            
            $members = $memberQuery->orderBy('username')
                ->limit(50)
                ->get();
            $results = $results->merge($members);
        }

        // Paginate results
        $page = $request->get('page', 1);
        $perPage = 20;
        $results = new \Illuminate\Pagination\LengthAwarePaginator(
            $results->forPage($page, $perPage),
            $results->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('forum.search', compact('results'));
    }

    /**
     * What's New - Recent threads
     */
    public function whatsNew()
    {
        $threads = Thread::with(['user', 'node', 'forum', 'lastPostUser'])
            ->visible()
            ->orderBy('last_post_date', 'desc')
            ->paginate(25);

        return view('forum.whats-new', compact('threads'));
    }

    /**
     * Members list
     */
    public function members(Request $request)
    {
        $sort = $request->get('sort', 'username');
        $order = $request->get('order', 'asc');

        $users = User::with(['userGroup', 'profile'])
            ->where('user_state', 'valid')
            ->orderBy($sort, $order)
            ->paginate(30);

        return view('forum.members', compact('users', 'sort', 'order'));
    }
}
