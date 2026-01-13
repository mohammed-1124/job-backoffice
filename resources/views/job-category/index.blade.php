<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Job Categories') }}{{ request()->input('archived') == 'true' ? '(archived)' : ''}}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6 ">
        <x-toast-notification />
       
       <div class="flex justify-end items-center space-x-4">
          
         @if (request()->input('archived') == 'true')
         <!-- Active-->
                <a href="{{ route('job-categories.index') }}" 
                    class="inline-flex items-center px-4 py-2 bg-black text-white rounded-md hover:bl-gray-800 foucs:outline-none foucs-ring-2 foucs-offset-2">
                    Active Categories
                </a> 

         @else
          <!-- Archived-->
        
         <a href="{{ route('job-categories.index',['archived'=>'true']) }}" 
              class="inline-flex items-center px-4 py-2 bg-black text-white rounded-md hover:bl-gray-800 foucs:outline-none foucs-ring-2 foucs-offset-2">
              Archived Categories
         </a>

         @endif
       
        
        <!-- add job category button-->
   
         <a href="{{ route('job-categories.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-md hover:bl-blue-600 foucs:outline-none foucs-ring-2 foucs-offset-2">
            Add Job Category
         </a>
         
    </div>
    <!-- job category table -->
     <table class = "min-w-full divide-y divide-gray-200 rounded-lg shadow mt-4 bg-white">
        <thead>
            <tr>
              <th class="'px-6 py-3 text-left text-sm font-semibold text-gray-600">Category Name</th>
              <th class="'px-6 py-3 text-left text-sm font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($categories as $category )
            <tr class="border-b">
                <td class="px-6 py-4 text-gray-800">{{ $category->name }}</td>
                <td>
                    <div class="flex space-x-4">
                        @if (request()->input('archived') == 'true')
                       <form action="{{ route('job-categories.restore',$category->id) }}" method="POST" class="inline-blok">
                        @csrf
                        @method('PUT')
                        <button type="submit " class="text-green-500 hover:text-green-700">Restore</button>
                      </form>
                      @else
                       <!--edit button -->
                    <a href="{{ route('job-categories.edit',$category->id) }}" class="text-blue-500 hover:text-blue-700">Edit</a>
                      <!--delete button-->
                      <form action="{{ route('job-categories.destroy',$category->id) }}" method="POST" class="inline-blok">
                        @csrf
                        @method('DELETE')
                        <button type="submit " class="text-red-500 hover:text-red-700">Archived</button>
                      </form>
                      @endif
                      </div>
                </td>
            </tr>
            @empty
            <tr>
              <td colspan="2" class="px-6 py-4 text-gray-800">No category found</td>
            </tr>
            @endforelse
        </tbody>

     </table>
        <div class="mt-4">
            {{ $categories->Links() }}
        </div>
    </div>
</x-app-layout>
