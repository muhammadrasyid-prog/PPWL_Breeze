<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin | Portfolio')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-950">
    <div class="flex min-h-screen">
        <aside class="hidden w-64 shrink-0 bg-slate-950 text-white md:block">
            <div class="border-b border-slate-800 px-6 py-6">
                <a href="{{ route('post.dashboard') }}" class="text-xl font-bold">
                    Portfolio<span class="text-blue-400">.</span>
                </a>
                <p class="mt-1 text-xs uppercase tracking-wide text-slate-400">Admin Panel</p>
            </div>

            <nav class="space-y-1 px-3 py-5" aria-label="Admin navigation">
                <a href="{{ route('post.dashboard') }}"
                    class="{{ request()->routeIs('post.dashboard') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} block rounded-lg px-3 py-2 text-sm font-medium">
                    Dashboard
                </a>
                <a href="{{ route('post.status') }}"
                    class="{{ request()->routeIs('post.status*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} block rounded-lg px-3 py-2 text-sm font-medium">
                    Status
                </a>
                <a href="{{ route('post.projects.index') }}"
                    class="{{ request()->routeIs('post.projects.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} block rounded-lg px-3 py-2 text-sm font-medium">
                    Projects
                </a>
                <a href="{{ route('post.categories.index') }}"
                    class="{{ request()->routeIs('post.categories.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} block rounded-lg px-3 py-2 text-sm font-medium">
                    Categories
                </a>
                <a href="{{ route('post.technologies.index') }}"
                    class="{{ request()->routeIs('post.technologies.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} block rounded-lg px-3 py-2 text-sm font-medium">
                    Technologies
                </a>
                <a href="{{ route('post.skills.index') }}"
                    class="{{ request()->routeIs('post.skills.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} block rounded-lg px-3 py-2 text-sm font-medium">
                    Skills
                </a>
                <a href="{{ route('post.experiences.index') }}"
                    class="{{ request()->routeIs('post.experiences.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} block rounded-lg px-3 py-2 text-sm font-medium">
                    Experiences
                </a>
                <a href="{{ route('post.educations.index') }}"
                    class="{{ request()->routeIs('post.educations.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} block rounded-lg px-3 py-2 text-sm font-medium">
                    Educations
                </a>
                <a href="{{ route('post.posts.index') }}"
                    class="{{ request()->routeIs('post.posts.index', 'post.posts.create', 'post.posts.show', 'post.posts.edit') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} block rounded-lg px-3 py-2 text-sm font-medium">
                    Posts
                </a>
                <a href="{{ route('post.posts.trash') }}"
                    class="{{ request()->routeIs('post.posts.trash') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} block rounded-lg px-3 py-2 text-sm font-medium">
                    Trash
                </a>
                <a href="{{ route('post.contacts.index') }}"
                    class="{{ request()->routeIs('post.contacts.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} block rounded-lg px-3 py-2 text-sm font-medium">
                    Contacts
                </a>
            </nav>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="border-b border-slate-200 bg-white">
                <div class="flex items-center justify-between px-6 py-4 lg:px-8">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-blue-700">Admin</p>
                        @php
                            $defaultPageHeading = request()->routeIs('post.posts.trash')
                                ? 'Trash'
                                : (request()->routeIs('post.posts.*')
                                    ? 'Posts'
                                    : (request()->routeIs('post.projects.*') ? 'Projects' : 'Dashboard'));
                        @endphp
                        <h1 class="text-lg font-semibold text-slate-950">@yield('page-heading', $defaultPageHeading)</h1>
                    </div>
                    <div class="flex items-center gap-4 text-sm">
                        <span class="text-slate-600">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="font-medium text-slate-500 hover:text-blue-700">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-6 py-8 lg:px-8">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
