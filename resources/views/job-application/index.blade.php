<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Job Application') }}{{ request()->input('archived') == 'true' ? '(archived)' : ''}}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6 ">
        <x-toast-notification />
       
       <div class="flex justify-end items-center space-x-4">
          
         @if (request()->input('archived') == 'true')
         <!-- Active-->
                <a href="{{ route('job-application.index') }}" 
                    class="inline-flex items-center px-4 py-2 bg-black text-white rounded-md hover:bl-gray-800 foucs:outline-none foucs-ring-2 foucs-offset-2">
                    Active Job Applications
                </a> 

         @else
          <!-- Archived-->
        
         <a href="{{ route('job-application.index',['archived'=>'true']) }}" 
              class="inline-flex items-center px-4 py-2 bg-black text-white rounded-md hover:bl-gray-800 foucs:outline-none foucs-ring-2 foucs-offset-2">
              Archived Job Vacancies
         </a>

         @endif
       
     
   
    </div>
    <!-- job category table -->
     <table class = "min-w-full divide-y divide-gray-200 rounded-lg shadow mt-4 bg-white">
        <thead>
            <tr>
              <th  class="text-left px-6 py-4  text-sm font-semibold text-gray-600"> Application Name</th>
              <th class="text-left px-6 py-4  text-sm font-semibold text-gray-600"> Position (Job Vacancy)</th>
              @if (auth()->user()->role == "admin")
              <th class="text-left px-6 py-4  text-sm font-semibold text-gray-600"> Company</th>
              @endif
              
              <th class="text-left px-6 py-4  text-sm font-semibold text-gray-600"> Status</th>
              <th class=" text-left px-6 py-4  text-sm font-semibold text-gray-600"> Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($jobApplications as $jobApplication )
            <tr class="border-b">
                <td class="px-6 py-4 text-gray-800">
                    @if (request()->input('archived') == 'true')
                    <span class="text-gray-500 ">{{ $jobApplication->user->name }}</span>

                    @else
                    <a class="text-blue-500 hover:text-blue-700 underline" href="{{ route('job-application.show', $jobApplication->id) }}">{{ $jobApplication->user->name }}</a></td>
                    @endif
                    
                <td class="px-6 py-4 text-gray-800">{{ $jobApplication->jobVacancy->title }}</td>
                @if (auth()->user()->role == "admin")
                 <td class="px-6 py-4 text-gray-800">{{ $jobApplication->jobVacancy->company->name }}</td>
                @endif
               
                <td class=" @if ($jobApplication->status == 'accepted') text-green-500 @elseif ($jobApplication->status == 'rejected')text-red-500 @else  text-purple-800 @endif ">{{ $jobApplication->status }}</td>
              
                <td>
                    <div class="flex space-x-4">
                        @if (request()->input('archived') == 'true')
                       <form action="{{ route('job-application.restore',$jobApplication->id) }}" method="POST" class="inline-blok">
                        @csrf
                        @method('PUT')
                        <button type="submit " class="text-green-500 hover:text-green-700">Restore</button>
                      </form>
                      @else
                       <!--edit button -->
                    <a href="{{ route('job-application.edit',$jobApplication->id) }}" class="text-blue-500 hover:text-blue-700">Edit</a>
                      <!--delete button-->
                      <form action="{{ route('job-application.destroy',$jobApplication->id) }}" method="POST" class="inline-blok">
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
              <td colspan="2" class="px-6 py-4 text-gray-800">No job applications found</td>
            </tr>
            @endforelse
        </tbody>

     </table>
        <div class="mt-4">
            {{ $jobApplications->Links() }}
        </div>
    </div>
</x-app-layout>
