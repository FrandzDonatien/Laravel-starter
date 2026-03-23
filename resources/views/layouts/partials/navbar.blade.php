<nav class="bg-white shadow-sm border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            {{-- Logo --}}
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="text-xl font-bold text-indigo-600">
                    {{ config('app.name') }}
                </a>

                {{-- Nav Links --}}
                <div class="hidden sm:ml-8 sm:flex sm:space-x-4">
                    <a href="{{ route('dashboard') }}"
                       class="@if(request()->routeIs('dashboard')) text-indigo-600 border-b-2 border-indigo-600 @else text-gray-500 hover:text-gray-900 @endif px-3 py-2 text-sm font-medium">
                        Tableau de bord
                    </a>
                </div>
            </div>

            {{-- User Menu --}}
            @auth
            <div class="flex items-center gap-3" x-data="{ open: false }">
                <span class="hidden sm:block text-sm text-gray-500">
                    {{ auth()->user()->name }}
                </span>

                <div class="relative">
                    <button @click="open = !open" class="flex items-center gap-2 focus:outline-none">
                        <img src="{{ auth()->user()->avatar_url }}"
                             alt="{{ auth()->user()->name }}"
                             class="w-8 h-8 rounded-full ring-2 ring-indigo-200">
                    </button>

                    <div x-show="open" @click.outside="open = false"
                         class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-100 py-1 z-50">
                        <div class="px-4 py-2 border-b border-gray-100">
                            <p class="text-sm font-medium text-gray-900">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                bg-indigo-100 text-indigo-700 mt-1">
                                {{ auth()->user()->role ?? 'Rôle inconnu' }}
                            </span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endauth
        </div>
    </div>
</nav>
