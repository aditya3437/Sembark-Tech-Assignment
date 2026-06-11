<x-layouts.app>
    <div class="dashboard-area role-{{ $user->role }}">

        {{--
            Heading logic:
            - Super Admin → "Super Admin Dashboard"
            - Client Admin → "Client Admin Dashboard"
            - Client Member → "Client Member Dashboard"
        --}}
        <h1>
            {{ $user->isSuperAdmin() ? 'Super Admin' : 'Client ' . ($user->isAdmin() ? 'Admin' : 'Member') }} Dashboard
        </h1>

        <div class="shell">

            {{-- Top nav: logo, current page label, logout button --}}
            <div class="nav">
                <span class="logo">&gt;URL&lt;</span>
                <strong>Dashboard</strong>

                <span class="logout">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Logout -&gt;</button>
                    </form>
                </span>
            </div>

            <div class="content">

                {{-- Only users with URL creation permission see this form --}}
                @if ($user->canCreateShortUrls())
                    <h2>Generate Short URL</h2>

                    <div class="panel">
                        <form method="POST" action="{{ route('short-urls.store') }}">
                            @csrf

                            <div class="row">
                                <label>Long URL</label>
                                <input name="original_url"
                                       type="url"
                                       placeholder="original_url"
                                       required>
                                @error('original_url')
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit">Generate</button>
                        </form>
                    </div>
                @endif


                {{-- ─── SUPER ADMIN: Clients table ─────────────────────────────────── --}}
                @if ($user->isSuperAdmin())
                    <div class="toolbar">
                        <h2>Clients</h2>
                        <a class="button" href="{{ route('invitations.create') }}">Invite</a>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th>Client Name</th>
                                <th>Users</th>
                                <th>Total Generated URLs</th>
                                <th>Total URL Hits</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($clients as $client)
                                <tr>
                                    <td>{{ $client->name }}</td>
                                    <td>{{ $client->users_count }}</td>
                                    <td>{{ $client->short_urls_count }}</td>

                                    {{-- visits can be null if no URLs exist yet, fall back to 0 --}}
                                    <td>{{ $client->short_urls_sum_visits ?? 0 }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">No clients yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{-- TODO: replace both sides with real pagination totals --}}
                    <p class="muted">Showing {{ $clients->count() }} of total {{ $clients->count() }}</p>
                @endif


                {{-- ─── ALL ROLES: Short URLs table ────────────────────────────────── --}}
                <div class="toolbar">
                    <h2>Generated Short URLs</h2>

                    <form class="filters" method="GET" action="{{ route('dashboard') }}">
                        <select name="period" onchange="this.form.submit()">
                            <option value="all" @selected($selectedPeriod === 'all')>All Time</option>
                            <option value="this_month" @selected($selectedPeriod === 'this_month')>This Month</option>
                            <option value="last_month" @selected($selectedPeriod === 'last_month')>Last Month</option>
                            <option value="last_week" @selected($selectedPeriod === 'last_week')>Last Week</option>
                            <option value="today" @selected($selectedPeriod === 'today')>Today</option>
                        </select>

                        <button type="submit">Filter</button>
                        <a class="button" href="{{ route('short-urls.download', ['period' => $selectedPeriod]) }}">Download</a>
                    </form>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Short URL</th>
                            <th>Long URL</th>
                            <th>Hits</th>

                            {{--
                                Members only see their own URLs so an owner column
                                would always say their own name — skip it for them
                            --}}
                            @if (! $user->isMember())
                                <th>{{ $user->isSuperAdmin() ? 'Client' : 'User' }}</th>
                            @endif

                            <th>Created On</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($shortUrls as $shortUrl)
                            <tr>
                                <td>
                                    <a href="{{ route('short-urls.redirect', $shortUrl->code) }}">
                                        {{ url('/s/' . $shortUrl->code) }}
                                    </a>
                                </td>

                                {{-- Truncate long URLs so the table doesn't blow out --}}
                                <td>{{ Str::limit($shortUrl->original_url, 34) }}</td>
                                <td>{{ $shortUrl->visits }}</td>

                                @if (! $user->isMember())
                                    {{-- Super admin sees which client owns the URL; admin sees which user --}}
                                    <td>
                                        {{ $user->isSuperAdmin()
                                            ? $shortUrl->company->name
                                            : $shortUrl->user->name }}
                                    </td>
                                @endif

                                <td>{{ $shortUrl->created_at->format('d M y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">No short URLs yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- TODO: replace with real paginator (LengthAwarePaginator links) --}}
                <p class="muted">
                    Showing {{ $shortUrls->count() }} of total {{ $shortUrls->count() }}
                    <button type="button">&lt;- Prev</button>
                    <button type="button">Next -&gt;</button>
                </p>


                {{-- ─── CLIENT ADMIN: Team members table ───────────────────────────── --}}
                @if ($user->isAdmin())
                    <div class="toolbar">
                        <h2>Team Members</h2>
                        <a class="button" href="{{ route('invitations.create') }}">Invite</a>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Total Generated URLs</th>
                                <th>Total URL Hits</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($teamMembers as $member)
                                <tr>
                                    <td>{{ $member->name }}</td>
                                    <td>{{ $member->email }}</td>

                                    {{-- Roles are stored as snake_case in DB, display as readable words --}}
                                    <td>{{ str_replace('_', ' ', $member->role) }}</td>

                                    <td>{{ $member->short_urls_count }}</td>
                                    <td>{{ $member->short_urls_sum_visits ?? 0 }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">No team members yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{-- TODO: replace with real pagination totals --}}
                    <p class="muted">Showing {{ $teamMembers->count() }} of total {{ $teamMembers->count() }}</p>
                @endif

            </div>{{-- .content --}}
        </div>{{-- .shell --}}
    </div>{{-- .dashboard-area --}}
</x-layouts.app>
