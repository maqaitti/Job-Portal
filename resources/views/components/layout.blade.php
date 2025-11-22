<!DOCTYPE html>
<html lang="en" x-data="{ open: false }">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ config('app.name', 'JobBoardWeb') }}</title>
  @vite(['resources/js/app.js', 'resources/css/app.css'])
</head>

<body class="bg-gray-50">

  <div class="min-h-screen flex flex-col">

    <!-- Navigation Bar -->
    <nav class="bg-black">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">

          <!-- Left Navigation Links -->
          <div class="flex space-x-6 text-white">
            <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
            <x-nav-link href="/jobs" :active="request()->is('jobs')">Jobs</x-nav-link>
            <x-nav-link href="/contacts" :active="request()->is('contacts')">Contacts</x-nav-link>
          </div>

          <!-- Right Authentication Links -->
          <div class="flex space-x-4 text-white">
            @guest
              <x-nav-link href="/login" :active="request()->is('login')">Login</x-nav-link>
              <x-nav-link href="/register" :active="request()->is('register')">Register</x-nav-link>
            @endguest

            @auth
              <form method="POST" action="/logout">
                @csrf
                <x-form-button>Logout</x-form-button>
              </form>
            @endauth
          </div>
        </div>
      </div>

      <!-- Mobile Dropdown -->
      <div x-show="open" class="md:hidden bg-black px-4 pb-3">
        <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
        <x-nav-link href="/jobs" :active="request()->is('jobs')">Jobs</x-nav-link>
        <x-nav-link href="/contacts" :active="request()->is('contacts')">Contacts</x-nav-link>
        <x-nav-link href="/login">Login</x-nav-link>
        <x-nav-link href="/register">Register</x-nav-link>
      </div>
    </nav>

    <!-- Page Header -->
    <header class="bg-white shadow">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex justify-between items-center py-2">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900">{{ $heading }}</h1>

        @auth
        <div class="flex gap-4">
          <x-button href="/jobs/create">Create Job</x-button>
          <x-button href="/myJobs">My Jobs</x-button>
        </div>
        @endauth
      </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-2">
        {{ $slot }}
      </div>
    </main>

  </div>

</body>
</html>
