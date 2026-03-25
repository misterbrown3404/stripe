<div class="nav">
    <a href="{{ url('/home') }}" class="nav-item {{ $active === 'home' ? 'on' : '' }}">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="{{ $active === 'home' ? '#4ade80' : '#333' }}" stroke-width="1.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
        <span class="nav-label">Home</span>
    </a>
    <a href="{{ url('/tasks') }}" class="nav-item {{ $active === 'tasks' ? 'on' : '' }}">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="{{ $active === 'tasks' ? '#4ade80' : '#333' }}" stroke-width="1.5"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
        <span class="nav-label">Tasks</span>
    </a>
    <a href="{{ url('/feed') }}" class="nav-item {{ $active === 'feed' ? 'on' : '' }}">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="{{ $active === 'feed' ? '#4ade80' : '#333' }}" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        <span class="nav-label">Feed</span>
    </a>
    <a href="{{ url('/profile') }}" class="nav-item {{ $active === 'profile' ? 'on' : '' }}">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="{{ $active === 'profile' ? '#4ade80' : '#333' }}" stroke-width="1.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        <span class="nav-label">Profile</span>
    </a>
</div>
