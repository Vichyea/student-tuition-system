@php
    $isAdmin = $portal === 'admin';

    // [label, icon, url, active pattern]. url = null means "coming soon".
    $items = $isAdmin
        ? [
            ['Overview', 'house-door', '/admin', 'admin'],
            ['Student Management', 'people', '/admin/students', 'admin/students*'],
            ['Semester Management', 'calendar3', null, null],
            ['Academic Results', 'file-earmark-text', '/admin/results', 'admin/results*'],
            ['Tuition Fee Management', 'credit-card', '/admin/fees', 'admin/fees*'],
            ['Eligibility Management', 'shield-check', '/admin/eligibility', 'admin/eligibility*'],
            ['Payment Management', 'receipt', null, null],
            ['Registration Management', 'clipboard-check', null, null],
            ['Reports', 'bar-chart-line', null, null],
            ['Dynamic Pages', 'window-stack', '/admin/pages', 'admin/pages*'],
        ]
        : [
            ['Overview', 'house-door', '/student', 'student'],
            ['My Academic Results', 'file-earmark-text', '/student/results', 'student/results*'],
            ['My Tuition Fees', 'credit-card', '/student/fees', 'student/fees*'],
            ['My Payment History', 'receipt', null, null],
            ['Next Semester Registration', 'clipboard-check', '/student/registration', 'student/registration*'],
        ];

    $user = auth()->user();
    $initials = collect(explode(' ', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<aside class="portal-sidebar">
    <div>
        <div class="portal-brand">
            <img src="{{ asset('images/logo.png') }}" alt="RUPP">
        </div>

        <div class="nav-group-label">Main menu</div>
        <nav class="portal-nav">
            @foreach ($items as $item)
                @php [$label, $icon, $url, $pattern] = $item; @endphp
                @if ($url === null)
                    <span class="portal-nav-item disabled">
                        <i class="bi bi-{{ $icon }}"></i>{{ $label }}<span class="soon-tag">Soon</span>
                    </span>
                @else
                    <a href="{{ url($url) }}" class="portal-nav-item {{ request()->is($pattern) ? 'active' : '' }}">
                        <i class="bi bi-{{ $icon }}"></i>{{ $label }}
                    </a>
                @endif
            @endforeach
        </nav>
    </div>

    <div class="portal-account">
        <span class="portal-nav-item disabled">
            <i class="bi bi-gear"></i>Settings<span class="soon-tag">Soon</span>
        </span>

        <div class="nav-group-label">Account</div>
        <div class="account-row">
            <span class="avatar">{{ $initials }}</span>
            <div class="account-meta">
                <strong>{{ $user->name }}</strong>
                <span>{{ $isAdmin ? 'Administrator' : 'Student' }}</span>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="portal-nav-item">
                <i class="bi bi-box-arrow-right"></i>Log out
            </button>
        </form>
    </div>
</aside>
