@php
if(auth()->user()->role == 'admin'){
 $formAction = route('companies.update',['company' => $company->id , 'redirecteToList' => request('redirecteToList')]);
}
elseif (auth()->user()->role == 'company-owner')
{
$formAction = route('my-company.update');

}
@endphp


<x-app-layout>

<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __(' Edit Company') . ' - ' .$company->name}}
        </h2>
    </x-slot>
    <div class="overflow-x-auto p-6">
        <div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md">
       <form action="{{ $formAction }}" method="POST">
        @csrf
        @method('PUT')
         <!-- Company Details-->
          <div class="mb-4 p-6 bg-gray-50 border border-gray-100 rounded-lg shadow-sm">
            <h3 class="text-lg font-bold"> Company Details</h3>
            <p class="text-sm mb-4">Enter the company details</p>
               <div class="mb-4">
                 <label for="name" class="block text-sm font-medium text-gray-700">Company Name</label>
                 <input type="text" name="name" id="name"
                  class="{{ $errors->has('name') ? 'outline-red-500 outline outline-1 ' : '' }}  mt-1 block w-full rounded-md " value="{{ old('name',$company->name) }}">

                    @error('name')
                     <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
               </div>
               <div class="mb-4">
                 <label for="address" class="block text-sm font-medium text-gray-700">Adress</label>
                 <input type="text" name="address" id="address"
                  class="{{ $errors->has('address') ? 'outline-red-500 outline outline-1 ' : '' }}  mt-1 block w-full rounded-md " value="{{ old('address',$company->address) }}">

                    @error('address')
                     <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
               </div>
               <div class="mb-4">
                 <label for="industry" class="block text-sm font-medium text-gray-700">Industry</label>
                 <select name="industry" id="industry" class="mt-1 block w-full rounded-md shadow-sm border-gray-300 foucs:border-inding-500 sm:text-sm"
                 value="{{ old('industry',$company->industry) }}"
                 >
                    @foreach ($industyies as $industry )
                    <option value="{{ $industry }}">{{ $industry }}</option>
                    
                    @endforeach
                 </select>
                 
                 

                    @error('industry')
                     <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
               </div>
               <div class="mb-4">
                 <label for="website" class="block text-sm font-medium text-gray-700">Website (optional)</label>
                 <input type="url" website="website" name="website" id="website"
                  class="{{ $errors->has('website') ? 'outline-red-500 outline outline-1 ' : '' }}  mt-1 block w-full rounded-md " value="{{ old('websit',$company->website) }}">

                    @error('website')
                     <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
               </div>

          </div>
         <!-- #Company Owner -->
          <div class="mb-4 p-6 bg-gray-50 border border-gray-100 rounded-lg shadow-sm">
             <h3 class="text-lg font-bold"> Company Owner</h3>
              <p class="text-sm mb-4">Enter the company owner</p>
               <div class="mb-4">
                 <label for="owner_name" class="block text-sm font-medium text-gray-700">Owner Name</label>
                 <input type="text" name="owner_name" id="owner_name"
                  class="{{ $errors->has('owner_name') ? 'outline-red-500 outline outline-1 ' : '' }}  mt-1 block w-full rounded-md " value="{{ old('owner_name',$company->user->name) }}">

                    @error('owner_name')
                     <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
               </div>

                <!-- #Owner email (read-only cannot be changed)-->

                <div class="mb-4">
                 <label for="owner_email" class="block text-sm font-medium text-gray-700">Owner Email </label>
                 <input disabled type="email" name="owner_email" id="owner_email"
                  class="{{ $errors->has('owner_email') ? 'outline-red-500 outline outline-1 ' : '' }}  mt-1 block w-full rounded-md bg-gray-100" value="{{ old('owner_email',$company->user->email) }}">

                    @error('owner_email')
                     <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
               </div>
                <!-- #Owner password (can update owner password)-->
                  
                  <div class="mb-4">
                 <label for="owner_name" class="block text-sm font-medium text-gray-700">
                    change Owner Password (leave blank to keep the same)</label>


            <div class="relative" x-data="{ show: false }">
                <x-text-input id="owner_password" class="block mt-1 w-full pr-10" x-bind:type="show ? 'text' : 'password'"
                    name="owner_password"  autocomplete="current-password" />

                <!-- Eye Icon for Show/Hide Password -->
                <button type="button" class="absolute inset-y-0 right-2 flex items-center text-gray-500"
                    @click="show = !show">
                    <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.478 0-8.268-2.943-9.542-7z" />
                    </svg>

                    <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.875 18.825a9.56 9.56 0 01-1.875.175c-4.478 0-8.268-2.943-9.542-7 1.002-3.364 3.843-6 7.542-7.575M15 12a3 3 0 00-6 0 3 3 0 006 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18" />
                    </svg>
                </button>
            </div>

               </div>
               

               </div>
        
        <div class="flex justify-end space-x">
          @if (auth()->user()->role == 'company-owner')
           <a href="{{ route('my-company.show') }}" 
           class="px-4 py-2 rounded-md text-gray-500 hover:text-gray-700">
           Cancel
           </a>
          @endif

          @if (auth()->user()->role == 'admin')
           <a href="{{ route('companies.index') }}" 
           class="px-4 py-2 rounded-md text-gray-500 hover:text-gray-700">
           Cancel
           </a>
          @endif
       
        <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-md hover:bl-blue-600 foucs:outline-none foucs-ring-2 foucs-offset-2">
            Update Company
        </button>
        </div>
       </form>
       </div>
        
    </div>
</x-app-layout>