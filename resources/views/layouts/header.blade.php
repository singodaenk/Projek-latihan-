<nav style="text-align: center; background: #34495e; padding: 10px 0;">
    <ul style="list-style: none; padding: 0; margin: 0;">
        <li style="display: inline-block; margin: 0 15px;" class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
            <a href="{{ route('beranda') }}" style="color: white; text-decoration: none; padding: 8px 0; display: block;">Beranda</a>
        </li>
        <li style="display: inline-block; margin: 0 15px;" class="{{ request()->routeIs('datadiri') ? 'active' : '' }}">
            <a href="{{ route('datadiri') }}" style="color: white; text-decoration: none; padding: 8px 0; display: block;">Data Diri</a>
        </li>
        <li style="display: inline-block; margin: 0 15px;" class="{{ request()->routeIs('aktivitas') || str_starts_with(request()->route()->getName(), 'aktivitas.') ? 'active' : '' }}">
            <a href="{{ route('aktivitas') }}" style="color: white; text-decoration: none; padding: 8px 0; display: block;">Aktivitas</a>
        </li>
        <li style="display: inline-block; margin: 0 15px;" class="{{ request()->routeIs('kontak') ? 'active' : '' }}">
            <a href="{{ route('kontak') }}" style="color: white; text-decoration: none; padding: 8px 0; display: block;">Kontak</a>
        </li>
        
        {{-- Menu Login/Logout --}}
        @auth
            {{-- Jika sudah login --}}
            <li style="display: inline-block; margin: 0 15px;">
                <a href="{{ route('admin.dashboard') }}" style="color: white; text-decoration: none; padding: 8px 0; display: block;">Dashboard</a>
            </li>
            <li style="display: inline-block; margin: 0 15px;">
                <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" style="background: none; border: none; color: white; cursor: pointer; padding: 8px 0;">Logout ({{ Auth::user()->name }})</button>
                </form>
            </li>
        @else
            {{-- Jika belum login --}}
            <li style="display: inline-block; margin: 0 15px;">
                <a href="{{ route('admin.login') }}" style="color: white; text-decoration: none; padding: 8px 0; display: block;">Admin Login</a>
            </li>
        @endauth
    </ul>
</nav>
<style>
    .active {
        border-bottom: 3px solid #3498db; 
    }
</style>