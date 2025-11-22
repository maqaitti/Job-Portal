<x-layout>
    <x-slot:heading>
    Create Job
    </x-slot:heading>
    <form method="post" action="/jobs">
        @csrf
  <div class="space-y-12">
    <div class="border-b border-gray-900/10 pb-12">
      <h2 class="text-base/7 font-semibold text-gray-900">Create New Job</h2>
      <p class="mt-1 text-sm/6 text-gray-600">This information will be displayed publicly so be careful what you share.</p>

        <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
         <x-form-field>
          <x-form-label for="title">Title</x-form-label>
         <div class="mt-2">
          <x-form-input name="title" id="title" placeholder="Developer" required />
           <x-form-error name="title"/>
           </div>
         </x-form-field>
          <x-form-field>
          <x-form-label for="salary">Salary</x-form-label>
         <div class="mt-2">
          <x-form-input name="salary" id="Salary" placeholder="70,000ETB" required />
           <x-form-error name="salary"/>
           </div>
         </x-form-field>
        </div>
  <div class="mt-6 flex items-center justify-end gap-x-6">
    <button type="button" class="text-sm/6 font-semibold text-gray-900">Cancel</button>
    <x-form-button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold 
    text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2
     focus-visible:outline-indigo-600">Save</x-form-button>
  </div>
  </div>
  </div>
</form>

</x-layout>