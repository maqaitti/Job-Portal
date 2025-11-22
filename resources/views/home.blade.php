<x-layout>
    <x-slot:heading>
    Home page
    </x-slot:heading>


<section class="bg-blue-600 text-white py-20">
    <div class="max-w-5xl mx-auto text-center px-4">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">
            Find Your Dream Job Today
        </h1>

        <p class="text-lg opacity-90 mb-8">
            Browse thousands of jobs from trusted companies in Ethiopia and beyond.
        </p>

      
        <div class="flex justify-center">
            <form method="GET" action="/jobs" class="flex w-full max-w-xl bg-white rounded-lg overflow-hidden shadow-lg">
                <input 
    type="text"
    name="search"
    placeholder="Search jobs..."
    value="{{ request('search') }}"  
    class="w-full px-4 py-3 text-gray-800 focus:outline-none">

                <button class="px-6 bg-blue-700 text-white font-semibold hover:bg-blue-800">
                    Search
                </button>
            </form>
        </div>
    </div>
</section>


<section class="py-16">
    <div class="max-w-5xl mx-auto px-4">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Latest Jobs</h2>

        @if($jobs->count())
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($jobs as $job)
                    <div class="border bg-white p-5 rounded-lg shadow-sm hover:shadow-md transition">
                        <h3 class="text-lg font-bold">{{ $job->title }}</h3>

                        <p class="text-gray-600 mb-3">
                            {{ $job->salary ?? 'Salary not specified' }}
                        </p>

                        <a href="{{ route('jobs.show', $job->id) }}" class="text-blue-600 hover:underline">
                            View Details →
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-600">No jobs found. Check back soon.</p>
        @endif
    </div>
</section>

<section class="py-20 text-center">
    <h2 class="text-3xl font-bold mb-6 text-gray-800">Start Your Journey</h2>

    <div class="space-x-4">
        <a href="/jobs" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700">
            Browse Jobs
        </a>

        <a href="/post-job" class="border border-blue-600 text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-blue-50">
            Post a Job
        </a>
    </div>
</section>

</x-layout>