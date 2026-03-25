<aside class="sidebar">
    <div class="sidebar-brand">🔥 StreakVibe</div>
    <nav class="sidebar-nav">
        <a href="{{ url('/home') }}" class="sidebar-item {{ $active === 'home' ? 'on' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
            Home
        </a>
        <a href="{{ url('/tasks') }}" class="sidebar-item {{ $active === 'tasks' ? 'on' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            Tasks
        </a>
        <a href="{{ url('/feed') }}" class="sidebar-item {{ $active === 'feed' ? 'on' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Feed
        </a>
        <a href="{{ url('/profile') }}" class="sidebar-item {{ $active === 'profile' ? 'on' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Profile
        </a>
    </nav>
    <div style="padding:0 12px;margin-top:auto">
        <a href="{{ url('/premium') }}" class="sidebar-item" style="background:#0b1a10;color:#4ade80;border:1px solid #1a3a22">
            👑 Go Premium
        </a>
    </div>
</aside>
