<x-layout>
    <x-slot:heading>
    Jobs Listings
    </x-slot:heading>
<div class="space-y-3 grid md:grid-cols-2 lg:grid-cols-3 gap-6"> 
@if($jobs->count())
    @foreach ($jobs as $job )
    <div class=" border bg-white p-5 rounded-lg shadow-sm hover:shadow-md transition justify-center">

     <div class="font-bold text-blue-500 bg-green">{{ $job->employer->name }}</div>
    <a href="jobs/{{ $job->id }}" class=" block px-4 py-5 border border-gray-200 rounded-lg bg-yellow-200">
    {{ $job['title'] }} 
    </a> 
    </div>

    @endforeach  

    @else
    <p class="text-center text-gray-500">No jobs found for "{{ request('search') }}"</p>
@endif
</div>
<div class="mt-20 mb-6" >
     {{ $jobs->links() }}
    </div>

</x-layout>