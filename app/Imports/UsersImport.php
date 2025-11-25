<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UsersImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Clean and validate user_type
        $userType = strtolower(trim($row['user_type'] ?? ''));

        if (! in_array($userType, ['student', 'alumni', 'faculty'])) {
            throw new \Exception("Invalid user_type: {$row['user_type']}. Must be student, alumni, or faculty");
        }

        return new User([
            'name' => $row['name'],
            'email' => $row['email'],
            'password' => Hash::make($row['password']),
            'user_type' => $userType,
            'registration_number' => $this->cleanRegistrationNumber($row['registration_number'] ?? null),
            // ... map all other fields
            'course' => $row['course'] ?? null,
            'year_of_graduation' => $row['year_of_graduation'] ?? null,
            'degree' => $row['degree'] ?? null,
            'department' => $row['department'] ?? null,
            'subjects_taught' => $row['subjects_taught'] ?? null,
            'research_interests' => $row['research_interests'] ?? null,
            'teaching_experience' => $row['teaching_experience'] ?? null,
            'company_name' => $row['company_name'] ?? null,
            'job_title' => $row['job_title'] ?? null,
            'industry_field' => $row['industry_field'] ?? null,
            'years_of_experience' => $row['years_of_experience'] ?? null,
            'skills' => $row['skills'] ?? null,
            'looking_for_internships' => $row['looking_for_internships'] ?? null,
            'open_to_networking' => $row['open_to_networking'] ?? null,
            'open_to_job_referrals' => $row['open_to_job_referrals'] ?? null,
            'willing_to_mentor' => $row['willing_to_mentor'] ?? null,
            'open_to_startups' => $row['open_to_startups'] ?? null,
            'interested_in_webinars' => $row['interested_in_webinars'] ?? null,
            'current_city' => $row['current_city'] ?? null,
            'hobbies' => $row['hobbies'] ?? null,
            'has_social_profiles' => $row['has_social_profiles'] ?? null,
            'has_research_papers' => $row['has_research_papers'] ?? null,
            'has_professional_profiles' => $row['has_professional_profiles'] ?? null,
            'address' => $row['address'] ?? null,
            'phone_number' => $row['phone_number'] ?? null,
            'is_admin' => false, // Default to non-admin
            'banned' => false,   // Default to not banned
        ]);
    }

    protected function cleanRegistrationNumber($value)
    {
        return $value ? preg_replace('/[^A-Za-z0-9\-]/', '', $value) : null;
    }
}
