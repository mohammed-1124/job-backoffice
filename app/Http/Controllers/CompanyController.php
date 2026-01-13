<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompanyCreateRequest;
use App\Http\Requests\CompanyUpdateRequest;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CompanyController extends Controller
{

    public $industyies =['Technology','Finance','Healthcare','Education','Manufacturing','Retail','Other'];
     /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //Active
        $query = Company::latest();
 
           //Archived
        if($request->input('archived')== true){
           $query->onlyTrashed();
        }

        $companies = $query->paginate( 10)->onEachSide(1);
        return view('company.index', compact('companies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $industyies = $this->industyies;
        return view('company.create',compact('industyies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CompanyCreateRequest $request)
    {
        //
        $validated = $request->validated();
        $owner= User::create([
            'name'=> $validated['owner_name'],
            'email' => $validated['owner_email'],
            'password' => Hash::make($validated['owner_password']) ,
            'role' => 'company-owner'
        ]);

        if(!$owner)
            {
            return redirect()->route('companies.create')->with('error', 'Failed to create owner');
             }
        Company::create([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'industry' => $validated['industry'],
            'website' => $validated['website'],
            'ownerId' => $owner->id,
        ]);

        return redirect()->route('companies.index')->with('success','job category created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(?string $id = null)
    {
        //
        if($id)
            {
              $company = Company::findOrFail($id);
             }
             else
                {
                $company = Company::where('ownerId',auth()->user()->id)->first();
             }
        return view('company.show', compact('company'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(?string $id = null)
    { 
        if($id)
        {
             $company = Company::findOrFail($id);
        }
        else
        {
           $company = Company::where('ownerId',auth()->user()->id)->first(); 
        }
       
        $industyies = $this->industyies;
        return view('company.edit',compact('company','industyies'));
    }

    /*
      Update the specified resource in storage.
     */
    public function update(CompanyUpdateRequest $request, ?string $id = null)
    {
        //
        $validated = $request->validated();
        if($id){
           $company = Company::findOrFail($id); 
        }
        else
            {
             $company = Company::where('ownerId',auth()->user()->id)->first(); 
               }
       
        $company->update([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'industry' => $validated['industry'],
            'website' => $validated['website'],
        ]);

        $ownerData = [];
        $ownerData['name'] = $validated['owner_name'];
        if($validated['owner_password']){
            $ownerData['password'] = Hash::make($validated['owner_password']);

        }

        $company->user->update($ownerData);

        if(auth()->user()->role == 'company-owner')
        {
             return redirect()->route('my-company.show')->with('success','job category update successfully');
             
        
        }

        if($request->query('redirecteToList') == 'false'){
          
               return redirect()->route('companies.show',$id)->with('success','job category update successfully');
        }
          return redirect()->route('companies.index')->with('success','job category update successfully');
             
        
         
      
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $category = Company::findOrFail($id);
        $category->delete();
         return redirect()->route('companies.index')->with('success','job category Archived successfully');


    }

    public function restore(string $id)
    {
       $category = Company::withTrashed()->findOrFail($id);
       $category->restore();
       return redirect()->route('companies.index',['archived' => 'true'])->with('success','job category restored successfully');
       
    }
}
