<nav class="w-64 bg-white border-r border-gray-200 min-h-screen p-4">
    <div class="space-y-1">
        <a href="{{ route('dashboard') }}"
            class="block px-3 py-2 rounded text-sm {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
            Dashboard
        </a>
    </div>
    <div class="mt-4 text-xs font-semibold text-gray-400 uppercase tracking-wider px-3">Management</div>
    <div class="mt-2 space-y-1">
        <a href="{{ route('admin.users.index') }}"
            class="block px-3 py-2 rounded text-sm {{ request()->routeIs('admin.users.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">Users</a>
        <a href="{{ route('admin.categories.index') }}"
            class="block px-3 py-2 rounded text-sm {{ request()->routeIs('admin.categories.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">Categories</a>
        <a href="{{ route('admin.houses.index') }}"
            class="block px-3 py-2 rounded text-sm {{ request()->routeIs('admin.houses.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">Houses</a>
        <a href="{{ route('admin.rooms.index') }}"
            class="block px-3 py-2 rounded text-sm {{ request()->routeIs('admin.rooms.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">Rooms</a>
    </div>
    <div class="mt-4 text-xs font-semibold text-gray-400 uppercase tracking-wider px-3">Requests &amp; Complaints</div>
    <div class="mt-2 space-y-1">
        <a href="{{ route('admin.requests.index') }}"
            class="block px-3 py-2 rounded text-sm {{ request()->routeIs('admin.requests.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">Accommodation
            Requests</a>
        <a href="{{ route('admin.complaints.index') }}"
            class="block px-3 py-2 rounded text-sm {{ request()->routeIs('admin.complaints.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">Complaints</a>
    </div>
    <div class="mt-4 text-xs font-semibold text-gray-400 uppercase tracking-wider px-3">Reports</div>
    <div class="mt-2 space-y-1">
        <a href="{{ route('admin.reports.index') }}"
            class="block px-3 py-2 rounded text-sm {{ request()->routeIs('admin.reports.*') ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">Reports</a>
    </div>
</nav>