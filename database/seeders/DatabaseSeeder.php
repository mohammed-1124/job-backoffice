<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\JobApplication;
use App\Models\JobCategory;
use App\Models\JobVacancy;
use App\Models\Resume;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate([
         'email' => 'admin@admin.com',
        ],
        [
         'name' => 'Admin',
         'password' => Hash::make('12345678'),
         'role' => 'admin',
         'email_verified_at'=> now(),
        ]);
        

        //seed data to test with
        $jobData =json_decode(file_get_contents(database_path('data/004 job-data.json')),true);
        $Applications =json_decode(file_get_contents(database_path('data/004 job-applications.json')),true);


        //create job category
        foreach($jobData['jobCategories'] as $category){
            JobCategory::firstOrCreate([
                'name' => $category,
            ]);
        }
        foreach($jobData['companies'] as $company){
            $companyOwner = User::firstOrCreate([
                'email' =>fake()->unique()->safeEmail(),
            ],
            [
                'name' => fake()->name(),
                'password' => Hash::make('12345678'),
                'role' => 'company-owner',
                'email_verified_at' => now(),
            ]);
            Company::firstOrCreate(
           [
                'name' => $company['name'],
            ],
            [
                'address' => $company['address'],
                'industry' => $company['industry'],
                'website' =>$company['website'],
                'ownerId' => $companyOwner->id,
            ]
            );
        }

        foreach($jobData['jobVacancies'] as $job){
            $company = Company::where('name',$job['company'])->firstOrFail();

            $category = JobCategory::where('name',$job['category'])->firstOrFail();

            JobVacancy::firstOrCreate([
                'title' => $job['title'],
                'companyId' =>$company->id,
            ],[
                'description' => $job['description'],
                'location' => $job['location'],
                'type' => $job['type'],
                'salary' => $job['salary'],
                'jobCategoryId' => $category->id,
            ]);
        }

      foreach($Applications['jobApplications'] as $application){
            $jobVacancy = JobVacancy::inRandomOrder()->first();

            $applicat = User::firstOrCreate([
                'email' =>fake()->unique()->safeEmail(),
            ],
            [
                'name' => fake()->name(),
                'password' => Hash::make('12345678'),
                'role' => 'job-seeker',
                'email_verified_at' => now(),
            ]);

            $resume = Resume::create([
                
                'filename' => $application['resume']['filename'],
                'fileUri' => $application['resume']['fileUri'],
                'contactDetails' => $application['resume']['contactDetails'],
                'summary' => $application['resume']['summary'],
                'skills' => $application['resume']['skills'],
                'experience' => $application['resume']['experience'],
                'education' => $application['resume']['education'],
                'userId' => $applicat->id,

            ]);

            JobApplication::create([
                
                'status' => $application['status'],
                'aiGeneratedScore' =>$application['aiGeneratedScore'],
                  'aiGeneratedFeedback' =>$application['aiGeneratedFeedback'],
                  'jobVacancyId' => $jobVacancy->id,
                'userId' => $applicat->id,
                'resumeId' => $resume->id,

            ]);
        }

    }
}
