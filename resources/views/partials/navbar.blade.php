<nav class="bg-blue-700" aria-label="Main navigation">
	<div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-5 lg:px-8">
		<a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-white">Portfolio<span class="text-blue-200">.</span></a>
		<div class="flex items-center gap-5 text-sm font-medium text-blue-100">
			<a href="{{ route('home') }}" class="transition hover:text-white">Home</a>
			<a href="{{ route('about') }}" class="transition hover:text-white">About</a>
			<a href="{{ route('projects.public.index') }}" class="transition hover:text-white">Projects</a>
			<a href="{{ route('experience') }}" class="transition hover:text-white">Experience</a>
			<a href="{{ route('education') }}" class="transition hover:text-white">Education</a>
			<a href="{{ route('contact') }}" class="transition hover:text-white">Contact</a>
			@auth
				@if (Auth::user()->role === 'admin')
					<a href="{{ route('post.dashboard') }}" class="transition hover:text-white">Admin</a>
				@endif

				<div class="group relative">
					<button type="button" class="text-blue-200 transition hover:text-white">
						{{ Auth::user()->name }}
					</button>

					<div class="invisible absolute right-0 top-full z-10 w-40 pt-2 opacity-0 transition group-hover:visible group-hover:opacity-100">
						<div class="rounded-md bg-white py-2 text-sm text-slate-700 shadow-lg ring-1 ring-black/5">
							<a href="{{ route('profile.saya') }}" class="block px-4 py-2 hover:bg-slate-100">
								Profile Saya
							</a>

							<form method="POST" action="{{ route('logout') }}">
								@csrf
								<button type="submit" class="block w-full px-4 py-2 text-left hover:bg-slate-100">
									Logout
								</button>
							</form>
						</div>
					</div>
				</div>
			@else
				<a href="{{ route('login') }}" class="transition hover:text-white">Login</a>
			@endauth
		</div>
	</div>
</nav>
