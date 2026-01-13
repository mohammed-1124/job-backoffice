<x-app-layout>

<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{$jobVacancy->title }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <x-toast-notification />
        <!-- #Back Button -->
         <button class="mb-6">
            <a href="{{ route('job-vacancies.index') }}" class="bg-gray-200 text-gray-800 hover:bg-gray-300 px-4 py-2 rounded-md">Back</a>

         </button>

           <!-- #company Details -->
            <div class="w-full mx-auto p-6 bg-white rounded-lg shadow">
                <div>
                    <h3 class="text-lg font-bold">Job Vacancy Information</h3>
                    <p><strong>Company:</strong>  {{ $jobVacancy->company->name }}</p>
                    <p><strong>Location:</strong>  {{ $jobVacancy->location }}</p>
                    <p><strong>Type:</strong> {{ $jobVacancy->type }}</p>
                    <p><strong>Salary:</strong>$ {{number_format($jobVacancy->salary,2)  }}</p>
                    <p><strong>Description:</strong> {{ $jobVacancy->description }}</p>
                  
                </div>

                <!-- #edite and archived buttons-->
                 <div class="flex justify-end space-x-4 mb-6">
                    <a href="{{ route('job-vacancies.edit',['job_vacancy' => $jobVacancy->id, 'redirecteToList' => 'false']) }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rou  hover:bg-blue-600 focus:outline-none focus:ring-2"
                    >Edit</a>
                    <form action="{{ route('job-vacancies.destroy',$jobVacancy->id) }}" method="POST" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-500 text-white rou  hover:bg-red-600 focus:outline-none focus:ring-2">
                            Archived
                        </button>


                    </form>
  
                 </div>

                 <!-- Tabs navicatin-->
                  <div class="mb-6">
                    <ul class="flex space-x-4">
                       
                        <li>
                            <a href="{{ route('job-vacancies.show',['job_vacancy' => $jobVacancy->id , 'tab' => 'application']) }}" 
                            class="px-4 py-2 text-gray-800 font-semibold {{ request('tab') == 'application' || request('tab') == ''  ? 'border-b-2 border-blue-500' : '' }}">Application</a>
                        </li>
                    </ul>
                  </div>

                  <!-- #Tab Content -->
                   <div>
                    

                     <!-- #Application Tab -->
                      <div id="application" class="{{ request('tab') == 'application' || request('tab') == '' ? 'block' : 'hidden' }}">
                       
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
                            @forelse ($jobVacancy->jobApplications as $applicaton )
                             <tr>
                                <td class="py-2 px-4">{{ $applicaton->user->name }}</td>
                                <td class="py-2 px-4">{{ $applicaton->jobVacancy->title }}</td>
                                <td class="py-2 px-4">{{ $applicaton->status }}</td>
                                <td class="py-2 px-4">
                                <a href="{{ route('job-application.show',$applicaton->id) }}"
                                  class="text-blue-500 hover:text-blue-700 underline">View</a>
                               </td>
 
                             </tr>
                             @empty
                             <tr>
                                <td colspan="4" class="py-2 px-4 text-center">No application yet.</td>
                             </tr>
                                
                            @endforelse
                        </tbody>
                         </table>
                      </div>
                   </div>
            </div>
    </div>
</x-app-layout>