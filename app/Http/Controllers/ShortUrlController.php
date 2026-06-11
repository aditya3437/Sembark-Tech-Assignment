<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ShortUrlController extends Controller
{
    public function index(Request $request): View
    {
        $user  = $request->user();
        $period = $this->validatedPeriod($request);
        $query = $this->visibleShortUrlsQuery($user, $period);

        return view('dashboard', [
            'clients' => Company::withCount('users')
                ->withCount('shortUrls')
                ->withSum('shortUrls', 'visits')
                ->get(),

            'shortUrls' => $query->get(),
            'selectedPeriod' => $period,

            'teamMembers' => $user->company_id
                ? User::where('company_id', $user->company_id)
                    ->withCount('shortUrls')
                    ->withSum('shortUrls', 'visits')
                    ->get()
                : collect(),

            'user' => $user,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->canCreateShortUrls() && $user->company_id, 403);

        $validated = $request->validate([
            'original_url' => ['required', 'url', 'max:2048'],
        ]);

        ShortUrl::create([
            'company_id'   => $user->company_id,
            'user_id'      => $user->id,
            'code'         => $this->uniqueCode(),
            'original_url' => $validated['original_url'],
        ]);

        return back()->with('status', 'Short URL created.');
    }

    public function download(Request $request): StreamedResponse
    {
        $user = $request->user();
        $period = $this->validatedPeriod($request);
        $fileName = 'short-urls-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($user, $period) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Short URL',
                'Long URL',
                'Hits',
                $user->isSuperAdmin() ? 'Client' : 'User',
                'Created On',
            ]);

            $this->visibleShortUrlsQuery($user, $period)
                ->chunk(100, function ($shortUrls) use ($handle, $user) {
                    foreach ($shortUrls as $shortUrl) {
                        fputcsv($handle, [
                            route('short-urls.redirect', $shortUrl->code),
                            $shortUrl->original_url,
                            $shortUrl->visits,
                            $user->isSuperAdmin()
                                ? optional($shortUrl->company)->name
                                : optional($shortUrl->user)->name,
                            $shortUrl->created_at->format('Y-m-d H:i:s'),
                        ]);
                    }
                });

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function redirect(string $code): RedirectResponse
    {
        $shortUrl = ShortUrl::where('code', $code)->firstOrFail();

        $shortUrl->increment('visits');

        return redirect()->away($shortUrl->original_url);
    }

    private function uniqueCode(): string
    {
        do {
            $code = Str::lower(Str::random(7));
        } while (ShortUrl::where('code', $code)->exists());

        return $code;
    }

    private function visibleShortUrlsQuery(User $user, string $period = 'all'): Builder
    {
        $query = ShortUrl::query()->with(['company', 'user'])->latest();

        if ($user->isAdmin()) {
            $query->where('company_id', $user->company_id);
        }

        if ($user->isMember()) {
            $query->where('user_id', $user->id);
        }

        return $this->applyPeriodFilter($query, $period);
    }

    private function applyPeriodFilter(Builder $query, string $period): Builder
    {
        return match ($period) {
            'today' => $query->whereDate('created_at', today()),
            'last_week' => $query->whereBetween('created_at', [
                now()->subWeek()->startOfWeek(),
                now()->subWeek()->endOfWeek(),
            ]),
            'this_month' => $query->whereBetween('created_at', [
                now()->startOfMonth(),
                now()->endOfMonth(),
            ]),
            'last_month' => $query->whereBetween('created_at', [
                now()->subMonthNoOverflow()->startOfMonth(),
                now()->subMonthNoOverflow()->endOfMonth(),
            ]),
            default => $query,
        };
    }

    private function validatedPeriod(Request $request): string
    {
        $period = $request->query('period', 'all');

        return in_array($period, ['all', 'today', 'last_week', 'this_month', 'last_month'], true)
            ? $period
            : 'all';
    }
}
