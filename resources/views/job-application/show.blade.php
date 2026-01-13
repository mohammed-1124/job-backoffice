<x-app-layout>

<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{$jobApplication->user->name }} | Applied to {{$jobApplication->jobVacancy->title  }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <x-toast-notification />
        <!-- #Back Button -->
         <button class="mb-6">
            <a href="{{ route('job-application.index') }}" class="bg-gray-200 text-gray-800 hover:bg-gray-300 px-4 py-2 rounded-md">Back</a>

         </button>

           <!-- #company Details -->
            <div class="w-full mx-auto p-6 bg-white rounded-lg shadow">
                <div>
                    <h3 class="text-lg font-bold">Application Details</h3>
                    <p><strong>Applicant:</strong>  {{ $jobApplication->user->name }}</p>
                    <p><strong>Job Vacancy:</strong>  {{ $jobApplication->jobVacancy->title }}</p>
                    <p><strong>Company:</strong>  {{ $jobApplication->jobVacancy->company->name }}</p>
                    <p><strong>Status:</strong> <span class=" @if ($jobApplication->status == 'accepted') text-green-500 @elseif ($jobApplication->status == 'rejected')text-red-500 @else  text-purple-800 @endif ">{{ $jobApplication->status }}</span> </p>
                    <p><strong>Resume:</strong> <a class="text-blue-500 hover:text-blue-700 underline" href="{{ $jobApplication->resume->fileUri}}" target="_blank"> {{ $jobApplication->resume->fileUri }}</a></p>
                </div>

                <!-- #edite and archived buttons-->
                 <div class="flex justify-end space-x-4 mb-6">
                    <a href="{{ route('job-application.edit',['job_application' => $jobApplication->id, 'redirecteToList' => 'false']) }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rou  hover:bg-blue-600 focus:outline-none focus:ring-2"
                    >Edit</a>
                    <form action="{{ route('job-application.destroy',$jobApplication->id) }}" method="POST" class="inline-block">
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
                            <a href="{{ route('job-application.show',['job_application' => $jobApplication->id , 'tab' => 'resume']) }}"
                             class="px-4 py-2 text-gray-800 font-semibold {{ request('tab') == 'jobs'|| request('tab') == '' ? 'border-b-2 border-blue-500' : '' }} ">resume</a>
                        </li>
                        <li>
                            <a href="{{ route('job-application.show',['job_application' => $jobApplication->id , 'tab' => 'AIFeedback']) }}" 
                            class="px-4 py-2 text-gray-800 font-semibold {{ request('tab') == 'AIFeedback'  ? 'border-b-2 border-blue-500' : '' }}">AI Feedback</a>
                        </li>
                    </ul>
                  </div>

                  <!-- #Tab Content -->
                   <div class="">
                     <!-- #resume Tab-->
                     <div id="job" class="{{ request('tab') == 'resume'|| request('tab') == '' ? 'block' : 'hidden' }}">
                      
                      <table class="min-w-full bg-gray-50 rounded-lg shadow">
                        <thead >
                            <tr>
                               <th class="py-2 px-4 text-left bg-gray-100 rounded-tl-lg">Summary</th>
                               <th class="py-2 px-4 text-left bg-gray-100 rounded-tl-lg">Skills</th>
                               <th class="py-2 px-4 text-left bg-gray-100 rounded-tl-lg">Experience</th>
                               <th class="py-2 px-4 text-left bg-gray-100 rounded-tl-lg">Education</th>
                            </tr>
                        </thead>
                        <tbody>
                             <tr>
                            <td class="py-2 px-4">{{ $jobApplication->resume->summary }}</td>
                            <td class="py-2 px-4">{{ $jobApplication->resume->skills }}</td>
                            <td class="py-2 px-4">{{ $jobApplication->resume->experience }}</td>
                            <td class="py-2 px-4">{{ $jobApplication->resume->education }}</td>
                          </tr>
                        </tbody>
                       
                       
                      </table>
                     </div>

                     <!-- #AI Feedback Tab -->
                      <div id="application" class="{{ request('tab') == 'AIFeedback'  ? 'block' : 'hidden' }}">
                       
                         <table class="min-w-full bg-gray-50 rounded-lg shadow">
                        <thead >
                            <tr>
                               <th class="py-2 px-4 text-left bg-gray-100 rounded-tl-lg">AI Score</th>
                               <th class="py-2 px-4 text-left bg-gray-100">Feedback</th>
                              
                            </tr>
                        </thead>
                        <tbody>
                          
                             <tr>
                                <td class="py-2 px-4">{{ $jobApplication->aiGeneratedScore }}</td>
                                <td class="py-2 px-4">{{ $jobApplication->aiGeneratedFeedback }}</td>
                                
 
                             </tr>
                          
                        </tbody>
                         </table>
                      </div>
                   </div>
            </div>
    </div>
</x-app-layout>