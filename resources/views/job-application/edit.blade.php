<x-app-layout>

<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __(' Edit Applicant Status') }}
        </h2>
    </x-slot>
    <div class="overflow-x-auto p-6">
        <div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md">
       <form action="{{ route('job-application.update',['job_application' => $jobApplication->id,'redirecteToList' => request()->query('redirecteToList')]) }}" method="POST">
        @csrf
        @method('PUT')
         <!-- Company Details-->
          <div class="mb-4 p-6 bg-gray-50 border border-gray-100 rounded-lg shadow-sm">
            <h3 class="text-lg font-bold"> Job Application Details</h3>
            <p class="text-sm mb-4">Enter the job vacancy details</p>
               <div class="mb-4">
                 <label for="title" class="block text-sm font-medium text-gray-700">Applicant Name</label>
                 <span>{{ $jobApplication->user->name }}</span>
               </div>

                <div class="mb-4">
                 <label for="title" class="block text-sm font-medium text-gray-700">Applicant Name</label>
                 <span>{{ $jobApplication->jobVacancy->title }}</span>
               </div>

                <div class="mb-4">
                 <label for="title" class="block text-sm font-medium text-gray-700">Applicant Name</label>
                 <span>{{ $jobApplication->jobVacancy->company->name }}</span>
               </div>

               <div class="mb-4">
                 <label for="title" class="block text-sm font-medium text-gray-700">AI Generated Score</label>
                 <span>{{ $jobApplication->aiGeneratedScore }}</span>
               </div>
                

               <div class="mb-4">
                 <label for="title" class="block text-sm font-medium text-gray-700">AI Generated Feedback</label>
                 <span>{{ $jobApplication->aiGeneratedFeedback }}</span>
               </div>
               

              
               <div class="mb-4">
                 <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                 <select name="status" id="status" class="{{ $errors->has('status') ? 'outline-red-500 outline outline-1 ' : '' }}mt-1 block w-full rounded-md shadow-sm border-gray-300 foucs:border-inding-500 sm:text-sm">
                  
                    <option value="pending" {{ old('status',$jobApplication->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                     <option value="accepted" {{ old('status',$jobApplication->status) == 'accepted' ? 'selected' : ''}}>Accepted</option>
                      <option value="rejected" {{ old('status' ,$jobApplication->status) == 'rejected' ? 'selected' : '' }} >Rejected</option>
                    
                 </select>
                    @error('status')
                     <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
               </div>
               

          
        
         

        </div>
        <div class="flex justify-end space-x">
        <a href="{{ route('job-application.index') }}" 
        class="px-4 py-2 rounded-md text-gray-500 hover:text-gray-700">
        Cancel
        </a>
        <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-md hover:bl-blue-600 foucs:outline-none foucs-ring-2 foucs-offset-2">
            Update Applicant status
        </button>
        </div>
       </form>
       </div>
        
    </div>
</x-app-layout>