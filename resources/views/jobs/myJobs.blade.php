<x-layout>
    <x-slot:heading>
    My Jobs
    </x-slot:heading>
  <div class="space-y-12">
    <div class="border-b border-gray-900/10 pb-12">
    @if ($jobs->isEmpty())
        <p class="text-gray-600">You haven’t created any jobs yet.</p>
    @else
        <ul class="divide-y divide-gray-200">
            @foreach ($jobs as $job)
                <li class="py-4 flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-semibold">{{ $job->title }}</h2>
                        <p class="text-gray-500">{{ $job->salary }}</p>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('jobs.edit', $job->id) }}" 
                        class="rounded-md text-white-600 hover:underline bg-green-600 px-5">Edit</a>
                        <form method="POST" action="{{ route('jobs.destroy', $job->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-md text-white-600 hover:underline bg-red-600 px-2">Delete</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</div>
</div>
</x-layout>
