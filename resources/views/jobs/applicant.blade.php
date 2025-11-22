<x-layout>
  <x-slot:heading>
    Appliction Form
  </x-slot:heading>
<div class="max-w-2xl mx-auto bg-white shadow p-8 rounded mt-10">

    <h1 class="text-2xl font-bold mb-4">Apply for: {{ $job->title }}</h1>

    @if(session('error'))
        <p class="text-red-600 mb-4">{{ session('error') }}</p>
    @endif
    @if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('apply.store', $job->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label class="block font-semibold">Cover Letter</label>
            <textarea name="cover_letter"
                      class="w-full border p-3 rounded"
                      rows="5"
                      required>
            </textarea>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Resume (optional)</label>
            <input type="file" name="resume" class="border p-2 w-full rounded">
        </div>

        <x-form-button class="bg-blue-600 text-white px-4 py-2 rounded">
            Submit Application
        </x-form-button>
    </form>
</div>
</x-layout>
