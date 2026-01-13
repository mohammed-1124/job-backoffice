<x-app-layout>

<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{$company->name }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <x-toast-notification />
        @if (auth()->user()->role == 'admin')
          <!-- #Back Button -->
         <button class="mb-6">
            <a href="{{ route('companies.index') }}" class="bg-gray-200 text-gray-800 hover:bg-gray-300 px-4 py-2 rounded-md">Back</a>

         </button>
        
        @endif
      

           <!-- #company Details -->
            <div class="w-full mx-auto p-6 bg-white rounded-lg shadow">
                <div>
                    <h3 class="text-lg font-bold">Company Information</h3>
                    <p><strong>Owner:</strong>  {{ $company->user->name }}</p>
                    <p><strong>Owner:</strong>  {{ $company->user->email }}</p>
                    <p><strong>Address:</strong>  {{ $company->address }}</p>
                    <p><strong>Industry:</strong> {{ $company->industry }}</p>
                    <p><strong>Website:</strong> <a class="text-blue-500 hover:text-blue-700 underline" href="{{ $company->website }}" target="_blank"> {{ $company->website }}</a></p>
                </div>

                <!-- #edite and archived buttons-->
                 <div class="flex justify-end space-x-4 mb-6">
                  @if (auth()->user()->role == 'company-owner')
                  <a href="{{ route('my-company.edit') }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rou  hover:bg-blue-600 focus:outline-none focus:ring-2"
                    >Edit</a>
                    @else
                    <a href="{{ route('companies.edit',['company' => $company->id, 'redirecteToList' => 'false']) }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rou  hover:bg-blue-600 focus:outline-none focus:ring-2"
                    >Edit</a>
                  @endif
                    
                    @if (auth()->user()->role == 'admin')
                    
                     <form action="{{ route('companies.destroy',$company->id) }}" mettod="POST" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-500 text-white rou  hover:bg-red-600 focus:outline-none focus:ring-2">
                            Archived
                        </button>


                    </form>
                    @endif
                   
  
                 </div>

                 <!-- Tabs navicatin-->
                  @if (auth()->user()->role == 'admin')
                  
                 
                  <div class="mb-6">
                    <ul class="flex space-x-4">
                        <li>
                            <a href="{{ route('companies.show',['company' => $company->id , 'tab' => 'jobs']) }}"
                             class="px-4 py-2 text-gray-800 font-semibold {{ request('tab') == 'jobs'|| request('tab') == '' ? 'border-b-2 border-blue-500' : '' }} ">Jobs</a>
                        </li>
                        <li>
                            <a href="{{ route('companies.show',['company' => $company->id , 'tab' => 'application']) }}" 
                            class="px-4 py-2 text-gray-800 font-semibold {{ request('tab') == 'application'  ? 'border-b-2 border-blue-500' : '' }}">Application</a>
                        </li>
                    </ul>
                  </div>

                  <!-- #Tab Content -->
                   <div class="">
                     <!-- #Job Tab-->
                     <div id="job" class="{{ request('tab') == 'jobs'|| request('tab') == '' ? 'block' : 'hidden' }}">
                      
                      <table class="min-w-full bg-gray-50 rounded-lg shadow">
                        <thead >
                            <tr>
                               <th class="py-2 px-4 text-left bg-gray-100 rounded-tl-lg">Title</th>
                               <th class="py-2 px-4 text-left bg-gray-100">Type</th>
                               <th class="py-2 px-4 text-left bg-gray-100">Location</th>
                               <th class="py-2 px-4 text-left bg-gray-100 rounded-tl-lg">Actions</th>
                            </tr>
                        </thead>
                        @foreach ($company->jobVacancies as $job)
                          <tr>
                            <td class="py-2 px-4">{{ $job->title }}</td>
                             <td class="py-2 px-4">{{ $job->type }}</td>
                              <td class="py-2 px-4">{{ $job->location }}</td>
                               <td class="py-2 px-4">
                                <a href="{{ route('job-vacancies.show',$job->id) }}"
                                 class="text-blue-500 hover:text-blue-700 underline">View</a>
                               </td>
                          </tr>
                        @endforeach
                      </table>
                     </div>

                     <!-- #Application Tab -->
                      <div id="application" class="{{ request('tab') == 'application'  ? 'block' : 'hidden' }}">
                       
                         <table class="min-w-full bg-gray-50 rounded-lg shadow">
                        <thead >
                            <tr>
                               <th class="py-2 px-4 text-left bg-gray-100 rounded-tl-lg">Applicant Name</th>
                               <th class="py-2 px-4 text-left bg-gray-100">Job Title</th>
                               <th class="py-2 px-4 text-left bg-gray-100">Status</th>
                               <th class="py-2 px-4 text-left bg-gray-100 rounded-tl-lg">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($company->jobApplications as $applicaton )
                             <tr>
                                <td class="py-2 px-4">{{ $applicaton->user->name }}</td>
                                <td class="py-2 px-4">{{ $applicaton->jobVacancy->title }}</td>
                                <td class="py-2 px-4">{{ $applicaton->status }}</td>
                                <td class="py-2 px-4">
                                  <a href="{{ route('job-application.show',$applicaton->id) }}"
                                  class="text-blue-500 hover:text-blue-700 underline">View</a>
                               </td>
 
                             </tr>
                                
                            @endforeach
                        </tbody>
                         </table>
                      </div>
                   </div>
                   @endif
            </div>
    </div>
</x-app-layout>