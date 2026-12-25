<?php

namespace App\Http\Controllers;

use App\Http\Requests\PasswordUpdateRequest;
use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Requests\RatingRequest;
use App\Http\Requests\ReviewRequest;
use App\Models\Review;
use App\Models\Title;
use App\Services\AccountActions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AccountController
{
    public function continue(): View
    {
        return view('account.continue');
    }

    public function forgetProgress(Request $request, Title $title): RedirectResponse
    {
        app(AccountActions::class)->forgetProgress($title);

        return redirect()->route('account.continue')->with('status', 'Прогресс удалён.');
    }

    public function favorites(): View
    {
        return view('account.favorites');
    }

    public function forgetFavorite(Request $request, Title $title): RedirectResponse
    {
        $request->user()->favorites()->where('title_id', $title->id)->delete();

        return redirect()->route('account.favorites')->with('status', 'Произведение удалено из избранного.');
    }

    public function ratings(): View
    {
        return view('account.ratings');
    }

    public function updateRating(RatingRequest $request, Title $title): RedirectResponse
    {
        $rating = $request->user()->ratings()->where('title_id', $title->id)->firstOrFail();
        $rating->update($request->validated());

        return redirect()->route('account.ratings')->with('status', 'Оценка сохранена.');
    }

    public function forgetRating(Request $request, Title $title): RedirectResponse
    {
        $request->user()->ratings()->where('title_id', $title->id)->delete();

        return redirect()->route('account.ratings')->with('status', 'Оценка удалена.');
    }

    public function reviews(): View
    {
        return view('account.reviews');
    }

    public function editReview(Request $request, Review $review): View
    {
        abort_unless($review->user_id === $request->user()->id, 403);
        $review->load('title');

        return view('account.review-edit', [
            'review' => $review,
        ]);
    }

    public function updateReview(ReviewRequest $request, Review $review): RedirectResponse
    {
        abort_unless($review->user_id === $request->user()->id, 403);
        $review->update(['body' => trim($request->validated('body'))]);

        return redirect()->route('account.reviews')->with('status', 'Комментарий сохранён.');
    }

    public function destroyReview(Request $request, Review $review): RedirectResponse
    {
        abort_unless($review->user_id === $request->user()->id, 403);
        $review->delete();

        return redirect()->route('account.reviews')->with('status', 'Комментарий удалён.');
    }

    public function settings(): View
    {
        return view('account.settings');
    }

    public function updateProfile(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $oldAvatar = $user->avatar_path;
        $newAvatar = null;
        if ($request->hasFile('avatar')) {
            $newAvatar = $request->file('avatar')->store('avatars', 'public');
            if (! $newAvatar) {
                throw ValidationException::withMessages(['avatar' => 'Не удалось сохранить аватар. Повторите попытку.'])->errorBag('profile');
            }
        }
        $user->name = $request->filled('name') ? trim($request->validated('name')) : null;
        if ($user->email !== $request->validated('email')) {
            $user->email_verified_at = null;
        }
        $user->email = $request->validated('email');
        $user->avatar_path = $newAvatar ?: ($request->boolean('remove_avatar') ? null : $oldAvatar);
        try {
            $user->save();
        } catch (\Throwable $exception) {
            if ($newAvatar) {
                Storage::disk('public')->delete($newAvatar);
            }
            throw $exception;
        }
        if ($oldAvatar && $oldAvatar !== $user->avatar_path) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return redirect()->route('account.settings')->with('status', 'Профиль обновлён.');
    }

    public function updatePassword(PasswordUpdateRequest $request): RedirectResponse
    {
        $request->user()->update([
            'password' => $request->validated('password'),
            'remember_token' => Str::random(60),
        ]);
        if (config('session.driver') === 'database') {
            DB::connection(config('session.connection'))->table(config('session.table', 'sessions'))
                ->where('user_id', $request->user()->id)
                ->where('id', '!=', $request->session()->getId())->delete();
        }
        $request->session()->regenerate();

        return redirect()->route('account.settings')->with('status', 'Пароль изменён.');
    }
}
