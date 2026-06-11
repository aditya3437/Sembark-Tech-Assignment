<x-layouts.app>
    <div class="dashboard-area role-{{ $user->role }}">

        {{-- Page heading changes based on who's logged in --}}
        <h1>{{ $user->isSuperAdmin() ? 'Super Admin' : 'Client Admin' }} Dashboard</h1>

        <div class="shell">

            {{-- Top navigation bar --}}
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

                {{-- Heading changes: super admin invites clients, client admin invites team members --}}
                <h2>Invite New {{ $user->isSuperAdmin() ? 'Client' : 'Team Member' }}</h2>

                <div class="panel">
                    <form method="POST" action="{{ route('invitations.store') }}">
                        @csrf

                        <div class="form-grid">

                            @if ($user->isSuperAdmin())
                                {{-- Super admin fills in a company name, not a personal name --}}
                                <div class="row">
                                    <label>Name</label>
                                    <input name="company_name"
                                           value="{{ old('company_name') }}"
                                           placeholder="Client Name..."
                                           required>
                                    @error('company_name')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- We still need a 'name' field in the request, default it to 'Client Admin' --}}
                                <input type="hidden" name="name" value="{{ old('name', 'Client Admin') }}">

                            @else
                                {{-- Client admin fills in the team member's personal name --}}
                                <div class="row">
                                    <label>Name</label>
                                    <input name="name"
                                           value="{{ old('name') }}"
                                           placeholder="User Name"
                                           required>
                                    @error('name')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endif

                            <div class="row">
                                <label>Email</label>
                                <input name="email"
                                       type="email"
                                       value="{{ old('email') }}"
                                       placeholder="ex. sample@example.com"
                                       required>
                                @error('email')
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Roles are passed in from the controller, already filtered by permission --}}
                            <div class="row">
                                <label>Role</label>
                                <select name="role" required>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role }}" @selected(old('role') === $role)>
                                            {{ ucfirst(str_replace('_', ' ', $role)) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('role')
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <button type="submit">Send Invitation</button>

                    </form>
                </div>

            </div>
        </div>
    </div>
</x-layouts.app>