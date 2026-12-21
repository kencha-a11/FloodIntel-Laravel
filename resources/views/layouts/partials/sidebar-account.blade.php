<div class="fi-sidebar-account">
    <div class="fi-sidebar-account-user">
        <div class="fi-user-avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>

        <div class="fi-user-details">
            <strong>{{ auth()->user()->name }}</strong>
            <small>{{ $roleLabel }}</small>
        </div>
    </div>

    <form method="POST" action="{{ route('logout') }}" class="fi-sidebar-account-form">
        @csrf

        <button type="submit" class="fi-sidebar-account-logout">
            <span class="fi-sidebar-account-logout-icon">↪</span>
            <span>Sign Out</span>
        </button>
    </form>
</div>
