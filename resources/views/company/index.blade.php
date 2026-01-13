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
                <a href="{{ route('companies.index') }}" 
                    class="inline-flex items-center px-4 py-2 bg-black text-white rounded-md hover:bl-gray-800 foucs:outline-none foucs-ring-2 foucs-offset-2">
                    Active Categories
                </a> 

         @else
          <!-- Archived-->
        
         <a href="{{ route('companies.index',['archived'=>'true']) }}" 
              class="inline-flex items-center px-4 py-2 bg-black text-white rounded-md hover:bl-gray-800 foucs:outline-none foucs-ring-2 foucs-offset-2">
              Archived Categories
         </a>

         @endif
       
        
        <!-- add job category button-->
   
         <a href="{{ route('companies.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-md hover:bl-blue-600 foucs:outline-none foucs-ring-2 foucs-offset-2">
            Add Company
         </a>
         
    </div>
    <!-- job category table -->
     <table class = "min-w-full divide-y divide-gray-200 rounded-lg shadow mt-4 bg-white">
        <thead>
            <tr>
              <th class="'px-6 py-4  text-sm font-semibold text-gray-600"> Name</th>
              <th class="'px-6 py-4  text-sm font-semibold text-gray-600"> Address</th>
              <th class="'px-6 py-4  text-sm font-semibold text-gray-600"> Industry</th>
              <th class="'px-6 py-4  text-sm font-semibold text-gray-600"> Website</th>
              <th class="'px-6 py-4  text-sm font-semibold text-gray-600"> Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($companies as $company )
            <tr class="border-b">
                <td class="px-6 py-4 text-gray-800">
                    @if (request()->input('archived') == 'true')
                    <span class="text-gray-500 ">{{ $company->name }}</span>

                    @else
                    <a class="text-blue-500 hover:text-blue-700 underline" href="{{ route('companies.show', $company->id) }}">{{ $company->name }}</a></td>
                    @endif
                    
                <td class="px-6 py-4 text-gray-800">{{ $company->address }}</td>
                <td class="px-6 py-4 text-gray-800">{{ $company->industry }}</td>
                <td class="px-6 py-4 text-gray-800">{{ $company->website }}</td>
                <td>
                    <div class="flex space-x-4">
                        @if (request()->input('archived') == 'true')
                       <form action="{{ route('companies.restore',$company->id) }}" method="POST" class="inline-blok">
                        @csrf
                        @method('PUT')
                        <button type="submit " class="text-green-500 hover:text-green-700">Restore</button>
                      </form>
                      @else
                       <!--edit button -->
                    <a href="{{ route('companies.edit',$company->id) }}" class="text-blue-500 hover:text-blue-700">Edit</a>
                      <!--delete button-->
                      <form action="{{ route('companies.destroy',$company->id) }}" method="POST" class="inline-blok">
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
              <td colspan="2" class="px-6 py-4 text-gray-800">No company found</td>
            </tr>
            @endforelse
        </tbody>

     </table>
        <div class="mt-4">
            {{ $companies->Links() }}
        </div>
    </div>
</x-app-layout>
