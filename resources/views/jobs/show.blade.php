<x-layout>
    <x-slot:heading>
        Job Dteils
    </x-slot:heading>

   <strong> {{ $job->title }}:</strong>
    <p>This job pays {{ $job->salary}} per year</p>
    <div class="mx-auto max-w-7xl px-4 py-4 mt-7 sm:px-6 lg:px-8 sm:flex sm:justify-between">
    @can('edit-job', $job)
    <p><x-button href="/jobs/{{ $job->id }}/edit" > Edit Job</x-button></p>
    @endcan
    <a href="{{ route('apply.form', $job->id) }}"
   class="text-blue-600 font-semibold hover:underline">
   Apply Now
</a>

    <p><x-button href="/jobs">Go Back</x-button></p>
    </div>
</x-layout>