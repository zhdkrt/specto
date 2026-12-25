<?php

namespace App\Services;

use App\Models\Review;
use App\Models\Title;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AccountActions
{
    public function user(): User
    {
        $user = auth()->user();
        abort_unless($user && $user->role === User::ROLE_USER && ! $user->is_blocked, 403);

        return $user;
    }

    public function favorite(Title $title): bool
    {
        abort_unless($title->is_published, 404);
        $user = $this->user();
        $exists = $user->favorites()->where('title_id', $title->id)->exists();
        if ($exists) {
            $user->favorites()->where('title_id', $title->id)->delete();
        } else {
            $user->favorites()->firstOrCreate(['title_id' => $title->id]);
        }

        app(TitleInteractions::class)->forget($title->id);

        return ! $exists;
    }

    public function opinion(Title $title, array $data): void
    {
        abort_unless($title->is_published, 404);
        $user = $this->user();
        DB::transaction(function () use ($user, $title, $data) {
            if (isset($data['score'])) {
                $user->ratings()->updateOrCreate(['title_id' => $title->id], ['score' => $data['score']]);
            }
            if (filled($data['body'] ?? null)) {
                $user->reviews()->updateOrCreate(['title_id' => $title->id], ['body' => trim($data['body'])]);
            }
        });
    }

    public function review(int $id): Review
    {
        return $this->user()->reviews()->findOrFail($id);
    }

    public function forgetProgress(Title $title): void
    {
        $ids = $title->episodes()->whereNotNull('video_id')->pluck('episodes.video_id');
        if ($title->video_id) {
            $ids->push($title->video_id);
        }
        $this->user()->watchProgress()->whereIn('video_id', $ids)->delete();
        app(ContinueWatching::class)->forget($this->user());
    }
}
