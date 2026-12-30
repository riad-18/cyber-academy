<header class="nav no-print">
    <a class="brand" href="{{ route('admin.dashboard') }}">
        CYBER ACADEMY <span class="admin-tag">ADMIN</span>
    </a>

    <nav class="nav-links" aria-label="Admin navigation">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.students.index') }}" class="{{ request()->routeIs('admin.students.*') ? 'active' : '' }}">Students</a>
        <a href="{{ route('admin.courses.create') }}" class="{{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">Add Course</a>
        <a href="{{ route('landing.index') }}">View Site</a>
    </nav>

    <form class="nav-logout-form" method="POST" action="{{ route('logout') }}">
        @csrf
        <input type="hidden" name="redirect_to" value="admin">
        <button class="btn btn-ghost" type="submit">Log Out</button>
    </form>
</header>
