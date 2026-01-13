<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __(' Edit Job Categories') }}
        </h2>
    </x-slot>
<div class="overflow-x-auto p-6">
 <div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md">
       <form action="{{ route('job-categories.update',$category->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700">Category Name</label>
            <input type="text" name="name" id="name"
             class="{{ $errors->has('name') ? 'outline-red-500 outline outline-1 ' : '' }}  mt-1 block w-full rounded-md "
              value="{{ old('name',$category->name) }}">

  @error('name')
  <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
  @enderror
        </div>
        <div class="flex justify-end space-x">
        <a href="{{ route('job-categories.index') }}" 
        class="px-4 py-2 rounded-md text-gray-500 hover:text-gray-700">
        Cancel
        </a>
        <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-md hover:bl-blue-600 foucs:outline-none foucs-ring-2 foucs-offset-2">
            Update Category
        </button>
        </div>
       </form>
       </div>

</div>

</x-app-layout>