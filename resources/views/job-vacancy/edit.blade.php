<x-app-layout>

<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __(' Edit Job Vacancy') }}
        </h2>
    </x-slot>
    <div class="overflow-x-auto p-6">
        <div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md">
       <form action="{{ route('job-vacancies.update',['job_vacancy' => $jobVacancy->id,'redirecteToList' => request()->query('redirecteToList')]) }}" method="POST">
        @csrf
        @method('PUT')
         <!-- Company Details-->
          <div class="mb-4 p-6 bg-gray-50 border border-gray-100 rounded-lg shadow-sm">
            <h3 class="text-lg font-bold"> Job Vacancy Details</h3>
            <p class="text-sm mb-4">Enter the job vacancy details</p>
               <div class="mb-4">
                 <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                 <input type="text" name="title" id="title"
                  class="{{ $errors->has('title') ? 'outline-red-500 outline outline-1 ' : '' }}  mt-1 block w-full rounded-md " value="{{ old('title',$jobVacancy->title) }}">

                    @error('title')
                     <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
               </div>
               <div class="mb-4">
                 <label for="location" class="block text-sm font-medium text-gray-700">Location</label>
                 <input type="text" name="location" id="location"
                  class="{{ $errors->has('location') ? 'outline-red-500 outline outline-1 ' : '' }}  mt-1 block w-full rounded-md " value="{{ old('location',$jobVacancy->location) }}">

                    @error('location')
                     <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
               </div>

               <div class="mb-4">
                 <label for="salary" class="block text-sm font-medium text-gray-700">Expected Salary (USD)</label>
                 <input type="number" salary="salary" name="salary" id="salary"
                  class="{{ $errors->has('salary') ? 'outline-red-500 outline outline-1 ' : '' }}  mt-1 block w-full rounded-md " value="{{ old('salary',$jobVacancy->salary) }}">

                    @error('salary')
                     <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
               </div>
               <div class="mb-4">
                 <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                 <select name="type" id="type" class="{{ $errors->has('type') ? 'outline-red-500 outline outline-1 ' : '' }}mt-1 block w-full rounded-md shadow-sm border-gray-300 foucs:border-inding-500 sm:text-sm">
                  
                    <option value="Full-time" {{ old('type',$jobVacancy->type) == 'Full-time' ? 'selected' : '' }}>Full-Time</option>
                     <option value="Contract" {{ old('type',$jobVacancy->type) == 'Contract' ? 'selected' : ''}}>Contract</option>
                      <option value="Remote" {{ old('type' ,$jobVacancy->type) == 'Remote' ? 'selected' : '' }} >Remote</option>
                       <option value="Hybrid" {{ old('type',$jobVacancy->type) == 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                    
                 </select>
                 
                

                    @error('type')
                     <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
               </div>
               

          
         <!-- #Company Select Dropdown -->
          <div class="mb-4">
            <label for="companyId" class="block text-sm font-medium text-gray-700">Company</label>
            <select name="companyId" id="companyId"
               class=" {{ $errors->has('companyId') ? 'outline-red-500 outline outline-1 ' : '' }}mt-1 block w-full rounded-md shadow-sm border-gray-300 foucs:border-indingo foucs:ring-500 sm:text-sm">
                   @foreach ($companies as $company )
                 <option {{ old('companyId',$jobVacancy->companyId ) == $company->id ? 'selected' : '' }} value="{{ $company->id }}">{{ $company->name }}</option>
                   @endforeach
              </select>
               @error('companyId')
                     <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror

          </div>
           <!-- job category select dropdown-->
              <div class="mb-4">
            <label for="jobCategoryId" class="block text-sm font-medium text-gray-700">Job Category</label>
            <select name="jobCategoryId" id="jobCategoryId"
               class="{{ $errors->has('jobCategoryId') ? 'outline-red-500 outline outline-1 ' : '' }}mt-1 block w-full rounded-md shadow-sm border-gray-300 foucs:border-indingo foucs:ring-500 sm:text-sm">
                   @foreach ($jobCategories as $jobCategory )
                 <option {{ old('jobCategoryId',$jobVacancy->jobCategoryId ) == $jobCategory->id ? 'selected' : '' }} value="{{ $jobCategory->id }}">{{ $jobCategory->name }}</option>
                   @endforeach
              </select>
               @error('jobCategoryId')
                     <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror

          </div>
         <!-- #job description -->
          <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700">Job Description</label>
            <textarea rows="4" name="description" id="description" class="{{ $errors->has('description') ? 'outline-red-500 outline outline-1 ' : '' }}mt-1 block w-full rounded-md shadow-sm border-gray-300 foucs:border-indingo foucs:ring-500 sm:text-sm">{{ old('description',$jobVacancy->description) }}</textarea>
             @error('description')
                     <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
          </div>

        </div>
        <div class="flex justify-end space-x">
        <a href="{{ route('job-vacancies.index') }}" 
        class="px-4 py-2 rounded-md text-gray-500 hover:text-gray-700">
        Cancel
        </a>
        <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-md hover:bl-blue-600 foucs:outline-none foucs-ring-2 foucs-offset-2">
            Update Job Vacancy
        </button>
        </div>
       </form>
       </div>
        
    </div>
</x-app-layout>