<?php

namespace App\Http\Controllers;

use App\Models\Thread;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ThreadVoteController extends Controller
{
public function vote(Request $request, Thread $thread)
{
    $request->validate([
        'vote' => 'required|in:1,-1',
    ]);

    $user = Auth::user();

    $existingVote = Vote::where('user_id', $user->id)
                        ->where('thread_id', $thread->id)
                        ->first();

    if ($existingVote) {
        if ($existingVote->vote == $request->vote) {
            $existingVote->delete();
        } else {
            $existingVote->vote = $request->vote;
            if($existingVote->vote < 0){
                $existingVote->vote = 0;
            }
            $existingVote->save();
        }
    } else {
        Vote::create([
            'user_id' => $user->id,
            'thread_id' => $thread->id,
            'vote' => $request->vote,
        ]);
    }
    if (true) {
        // Ambil user pemilik thread
        $threadOwner = $thread->user;

        $totalVotes = Thread::where('user_id', $threadOwner->id)
            ->with('votes')
            ->get()
            ->flatMap->votes
            ->sum('vote');
        if($totalVotes < 0){
            $totalVotes = 0;
        }
        $threadOwner->points = $totalVotes * 10;
        $threadOwner->total_votes = $totalVotes;
        $threadOwner->save();
    }
    $userVote = Vote::where('user_id', $user->id)
        ->where('thread_id', $thread->id)
        ->first();

    $userVoteValue = $existingVote ? $existingVote->vote : 0;
    $score = max($thread->voteScore(), 0);
    return response()->json(['score' => $score, 'userVote' => $userVoteValue]);
}

}

