<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Swipe;
use App\Models\Match;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MatchingController extends Controller
{
    /**
     * Get potential matches for the authenticated user
     */
    public function getPotentialMatches()
    {
        $user = Auth::user();
        
        // Get users that haven't been swiped by current user
        $swipedUserIds = Swipe::where('swiper_id', $user->id)
            ->pluck('swiped_id')
            ->toArray();

        $query = User::where('id', '!=', $user->id)
            ->whereNotIn('id', $swipedUserIds)
            ->where('age', '>=', $user->preferences['min_age'])
            ->where('age', '<=', $user->preferences['max_age']);

        // Filter by gender preference
        if ($user->preferences['gender'] !== 'all') {
            $query->where('gender', $user->preferences['gender']);
        }

        // Filter by distance if both users have coordinates
        if ($user->latitude && $user->longitude) {
            $query->where(function ($q) use ($user) {
                $q->whereNull('latitude')
                  ->orWhereNull('longitude')
                  ->orWhereRaw("
                      (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * 
                      cos(radians(longitude) - radians(?)) + sin(radians(?)) * 
                      sin(radians(latitude)))) <= ?
                  ", [
                      $user->latitude,
                      $user->longitude,
                      $user->latitude,
                      $user->preferences['max_distance']
                  ]);
            });
        }

        $potentialMatches = $query->limit(20)->get();

        return response()->json([
            'success' => true,
            'data' => $potentialMatches
        ]);
    }

    /**
     * Swipe on a user
     */
    public function swipe(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'swiped_id' => 'required|exists:users,id',
            'direction' => 'required|in:left,right'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $swipedId = $request->swiped_id;
        $direction = $request->direction;

        // Check if already swiped
        $existingSwipe = Swipe::where('swiper_id', $user->id)
            ->where('swiped_id', $swipedId)
            ->first();

        if ($existingSwipe) {
            return response()->json([
                'success' => false,
                'message' => 'Already swiped on this user'
            ], 400);
        }

        // Create swipe record
        $swipe = Swipe::create([
            'swiper_id' => $user->id,
            'swiped_id' => $swipedId,
            'direction' => $direction
        ]);

        $isMatch = false;
        $match = null;

        // Check for mutual right swipe (match)
        if ($direction === 'right') {
            $mutualSwipe = Swipe::where('swiper_id', $swipedId)
                ->where('swiped_id', $user->id)
                ->where('direction', 'right')
                ->first();

            if ($mutualSwipe) {
                // Create match
                $user1Id = min($user->id, $swipedId);
                $user2Id = max($user->id, $swipedId);

                $match = Match::firstOrCreate([
                    'user1_id' => $user1Id,
                    'user2_id' => $user2Id
                ]);

                $isMatch = true;

                // Send push notifications to both users
                $this->sendMatchNotification($user->id, $swipedId);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Swipe recorded',
            'isMatch' => $isMatch,
            'match' => $match
        ]);
    }

    /**
     * Get user's matches
     */
    public function getMatches()
    {
        $user = Auth::user();

        $matches = Match::where('user1_id', $user->id)
            ->orWhere('user2_id', $user->id)
            ->with(['user1', 'user2'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($match) use ($user) {
                $otherUser = $match->user1_id === $user->id ? $match->user2 : $match->user1;
                return [
                    'id' => $match->id,
                    'user1_id' => $match->user1_id,
                    'user2_id' => $match->user2_id,
                    'created_at' => $match->created_at,
                    'user' => $otherUser
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $matches
        ]);
    }

    /**
     * Get messages for a match
     */
    public function getMessages($matchId)
    {
        $user = Auth::user();

        // Verify user is part of this match
        $match = Match::where('id', $matchId)
            ->where(function ($query) use ($user) {
                $query->where('user1_id', $user->id)
                      ->orWhere('user2_id', $user->id);
            })
            ->first();

        if (!$match) {
            return response()->json([
                'success' => false,
                'message' => 'Match not found'
            ], 404);
        }

        $messages = Message::where('match_id', $matchId)
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $messages
        ]);
    }

    /**
     * Send a message
     */
    public function sendMessage(Request $request, $matchId)
    {
        $validator = \Validator::make($request->all(), [
            'content' => 'required|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();

        // Verify user is part of this match
        $match = Match::where('id', $matchId)
            ->where(function ($query) use ($user) {
                $query->where('user1_id', $user->id)
                      ->orWhere('user2_id', $user->id);
            })
            ->first();

        if (!$match) {
            return response()->json([
                'success' => false,
                'message' => 'Match not found'
            ], 404);
        }

        $message = Message::create([
            'match_id' => $matchId,
            'sender_id' => $user->id,
            'content' => $request->content
        ]);

        // Send push notification to the other user
        $otherUserId = $match->user1_id === $user->id ? $match->user2_id : $match->user1_id;
        $this->sendMessageNotification($otherUserId, $user->name, $request->content);

        return response()->json([
            'success' => true,
            'message' => 'Message sent',
            'data' => $message
        ]);
    }

    /**
     * Mark messages as read
     */
    public function markMessagesAsRead($matchId)
    {
        $user = Auth::user();

        // Verify user is part of this match
        $match = Match::where('id', $matchId)
            ->where(function ($query) use ($user) {
                $query->where('user1_id', $user->id)
                      ->orWhere('user2_id', $user->id);
            })
            ->first();

        if (!$match) {
            return response()->json([
                'success' => false,
                'message' => 'Match not found'
            ], 404);
        }

        Message::where('match_id', $matchId)
            ->where('sender_id', '!=', $user->id)
            ->update(['read' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Messages marked as read'
        ]);
    }

    /**
     * Get unread message count
     */
    public function getUnreadCount()
    {
        $user = Auth::user();

        $count = Message::whereHas('match', function ($query) use ($user) {
            $query->where('user1_id', $user->id)
                  ->orWhere('user2_id', $user->id);
        })
        ->where('sender_id', '!=', $user->id)
        ->where('read', false)
        ->count();

        return response()->json([
            'success' => true,
            'count' => $count
        ]);
    }

    /**
     * Send match notification
     */
    private function sendMatchNotification($userId1, $userId2)
    {
        // Implement push notification logic here
        // This could use Firebase, Pusher, or other notification services
    }

    /**
     * Send message notification
     */
    private function sendMessageNotification($userId, $senderName, $messageContent)
    {
        // Implement push notification logic here
        // This could use Firebase, Pusher, or other notification services
    }
}
