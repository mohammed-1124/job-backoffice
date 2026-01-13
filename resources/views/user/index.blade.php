<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Users') }}{{ request()->input('archived') == 'true' ? '(archived)' : ''}}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6 ">
        <x-toast-notification />
       
       <div class="flex justify-end items-center space-x-4">
          
         @if (request()->input('archived') == 'true')
         <!-- Active-->
                <a href="{{ route('users.index') }}" 
                    class="inline-flex items-center px-4 py-2 bg-black text-white rounded-md hover:bl-gray-800 foucs:outline-none foucs-ring-2 foucs-offset-2">
                    Active Users
                </a> 

         @else
          <!-- Archived-->
        
         <a href="{{ route('users.index',['archived'=>'true']) }}" 
              class="inline-flex items-center px-4 py-2 bg-black text-white rounded-md hover:bl-gray-800 foucs:outline-none foucs-ring-2 foucs-offset-2">
              Archived Users
         </a>

         @endif
       
     
   
    </div>
    <!-- job category table -->
     <table class = "min-w-full divide-y divide-gray-200 rounded-lg shadow mt-4 bg-white">
        <thead>
            <tr>
              <th class="'px-6 py-4  text-sm font-semibold text-gray-600">Name</th>
              <th class="'px-6 py-4  text-sm font-semibold text-gray-600">Email</th>
              <th class="'px-6 py-4  text-sm font-semibold text-gray-600">Role</th>
              <th class="'px-6 py-4  text-sm font-semibold text-gray-600"> Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($users as $user )
            <tr class="border-b">
                <td class="px-6 py-4 text-gray-800">
                  
                    <span class="text-gray-500 ">{{ $user->name }}</span>
                   
                </td>
              
                    
                <td class="px-6 py-4 text-gray-800">{{ $user->email }}</td>
                <td class="px-6 py-4 text-gray-800">{{ $user->role }}</td>
                <td>
                    <div class="flex space-x-4">
                        @if (request()->input('archived') == 'true')
                       <form action="{{ route('users.restore',$user->id) }}" method="POST" class="inline-blok">
                        @csrf
                        @method('PUT')
                        <button type="submit " class="text-green-500 hover:text-green-700">Restore</button>
                      </form>
                      @else
                       <!-- #If Admin do not allow edit or delete -->
                        @if ($user->role != 'admin')
                        
                        
                       <!--edit button -->

                    <a href="{{ route('users.edit',$user->id) }}" class="text-blue-500 hover:text-blue-700">Edit</a>

                      <!--archived button-->
                      <form action="{{ route('users.destroy',$user->id) }}" method="POST" class="inline-blok">
                        @csrf
                        @method('DELETE')
                        <button type="submit " class="text-red-500 hover:text-red-700">Archived</button>
                      </form>
                      @endif
                      @endif
                      </div>
                </td>
            </tr>
            @empty
            <tr>
              <td colspan="2" class="px-6 py-4 text-gray-800">No users found</td>
            </tr>
            @endforelse
        </tbody>

     </table>
        <div class="mt-4">
            {{ $users->Links() }}
        </div>
    </div>
</x-app-layout>
