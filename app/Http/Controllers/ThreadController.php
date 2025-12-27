<?php

namespace App\Http\Controllers;
use \SimplePie\SimplePie;
use App\Models\Thread;
use App\Models\Comment;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class ThreadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
    {
        
        $queryInput = $request->input('query');
        $categoryId = $request->input('category_id');
        $order = $request->input('order');
        
        $threadsQuery = Thread::query()->withCount('votes');

        if ($queryInput) {
            $threadsQuery->where(function ($q) use ($queryInput) {
                $q->where('title', 'like', "%$queryInput%")
                  ->orWhere('description', 'like', "%$queryInput%");
            });
        }

        if ($categoryId) {
            $threadsQuery->where('category_id', $categoryId);
        }

        if ($order === 'popular') {
            $threadsQuery->orderBy('votes_count', 'desc');
        } else {
            
            $threadsQuery->orderBy('created_at', 'desc');
        }

        if ($queryInput || $categoryId) {
            $threads = $threadsQuery->latest()->get();
        } else {
            
            $threads = $threadsQuery->latest()->take(10)->get();
        }

        foreach ($threads as $thread) {
            $thread->base64Image = base64_encode($thread->image);
        }

        $articles = Cache::remember('hacker_news_feed', 3600, function () {
            $feedUrl = 'https://feeds.feedburner.com/TheHackersNews';
            $feed = new \SimplePie();
            $feed->set_feed_url($feedUrl);
            
            
            $feed->enable_cache(false); 
            
            
            $feed->set_curl_options([
                CURLOPT_TIMEOUT => 5,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_SSL_VERIFYPEER => false 
            ]);

            $feed->init();
            $feed->handle_content_type();

            $cleanArticles = [];

            
            if (!$feed->error()) {
                
                $items = $feed->get_items(0, 6); 

                foreach ($items as $item) {
                    $imageUrl = null;
                    $enclosures = $item->get_enclosures();
                    
                    if (!empty($enclosures)) {
                        $imageUrl = $enclosures[0]->get_link();
                    }

                    
                    
                    $articleData = new \stdClass();
                    $articleData->title = $item->get_title();
                    $articleData->permalink = $item->get_permalink();
                    $articleData->date = $item->get_date('j F Y'); 
                    $articleData->image_url = $imageUrl;
                    
                    $cleanArticles[] = $articleData;
                }
            }

            return $cleanArticles;
        });

        
        
        $categories = Category::all();

        return view('home', compact('threads', 'articles', 'categories', 'order'));
    }
    

    public function store(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|integer|exists:categories,id',  
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
        ]);
        
        $question = new Thread();
        $question->title = $request->input('title');
        $question->category_id = $request->input('category_id');
        $question->description = $request->input('description');
        $question->user_id = Auth::user()->id;
        $imageData = null;
        if ($request->hasFile('image')) {
            $imageFile = $request->file('image');
            $question->image = file_get_contents($imageFile->getRealPath()); // Mengambil data gambar dalam bentuk binary
        }
        $question->save();
        return redirect('/')->with('success', 'Thread created successfully!');
    }

    public function show($id) {
        $threads = Thread::findOrFail($id);
        $threads->base64Image = base64_encode($threads->image);

        $feedUrl = 'https://feeds.feedburner.com/TheHackersNews';

        // Inisialisasi SimplePie untuk mengambil RSS feed
        $feed = new SimplePie();
        $feed->set_feed_url($feedUrl);
        $feed->enable_cache(false);
        $feed->init();
        $feed->handle_content_type();
        if ($feed->error()) {
            dd($feed->error());
        }
        $articles = $feed->get_items();
        $articles = array_slice($articles, 0);
        foreach ($articles as $article) {
            // Mencari tag <enclosure> untuk gambar
            $enclosures = $article->get_enclosures();
            
            // Jika tag enclosure ditemukan, simpan URL-nya
            if (!empty($enclosures)) {
                // Ambil URL pertama dari enclosure (biasanya adalah gambar)
                $article->image_url = $enclosures[0]->get_link();
            } else {
                // Jika tidak ada enclosure, set image_url ke null
                $article->image_url = null;
            }
        }
        $comments = Comment::where('thread_id', $id)
            ->whereNull('parent_id')
            ->with('replies')
            ->latest()
            ->get();
        return view('threads.show', compact('threads', 'articles','comments'));
    }
    
    public function loadMore(Request $request)
    {
        $offset = $request->query('offset', 0);
        $threads = Thread::latest()->skip($offset)->take(10)->get();
    
        // return response()->json($threads);
        // $threads = Thread::with('user')->offset($offset)->limit(10)->get();

        $threads->transform(function ($thread) {
            return [
                'id' => $thread->id,
                'title' => $thread->title,
                'base64Image' => base64_encode($thread->image), // Sesuaikan dengan kolom kamu
                'voteScore' => max($thread->voteScore() ?? 0, 0),
                'user_username' => $thread->user->username,
                'user_photo' => base64_encode($thread->user->photo),
                'category' => $thread->category->name,
                'date' => $thread->created_at->diffForHumans(),
                'userVote' => $thread->votes()
                    ->where('user_id', Auth::id())
                    ->first()
                    ?->vote ?? 0,
            ];
        });

        return response()->json($threads);

    }
    
    public function create()
    {
        return view('ask_question');
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Thread $thread)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Thread $thread)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Thread $thread)
    {
        //
    }
}
