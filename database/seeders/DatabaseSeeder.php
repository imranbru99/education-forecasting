<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\EducationForecastingRecord;
use App\Models\EducationForecastingParty;
use App\Models\EducationForecastingCash;
use App\Models\EducationForecastingCrew;
use App\Models\EducationForecastingSupply;
use App\Models\EducationForecastingDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Sableroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97400000395',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@education-forecasting.test'],
            [
                'name' => 'Omar Mansour Sableroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+974000003951',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@education-forecasting.test'],
            [
                'name' => 'Layla Saleh Sableroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+974000003952',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sableroom',
            'legal_name' => 'Sableroom Education Forecasting',
            'tagline' => 'Education Forecasting in Doha',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Qatar',
            'city' => 'Doha',
            'currency' => 'QAR',
            'address' => '495 Corniche, Doha, Qatar',
            'timezone' => 'Asia/Qatar',
            'locale' => 'ar_QA',
            'company_phone' => '+97400000395',
            'company_email' => 'hello@education-forecasting.test',
            'whatsapp' => '97400000395',
            'service_area' => 'Doha, Qatar',
            'tax_name' => 'VAT',
            'tax_rate' => '0',
            'invoice_prefix' => 'SABL-0395',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                EducationForecastingRecord::query()->updateOrCreate(
            ['student_code' => 'Education Forecasting record 1 · Omar Mansour Sableroom · Sableroom'],
            [
                'student_code' => 'Education Forecasting record 1 · Omar Mansour Sableroom · Sableroom',
                'course_name' => 'Omar Mansour Sableroom',
                'session_on' => '2026-12-18',
                'owner_name' => 'Omar Mansour Sableroom',
                'due_on' => '2026-12-18',
                'sequence_no' => 37
            ]
        );
        EducationForecastingRecord::query()->updateOrCreate(
            ['student_code' => 'Education Forecasting record 2 · Layla Saleh Sableroom · Sableroom'],
            [
                'student_code' => 'Education Forecasting record 2 · Layla Saleh Sableroom · Sableroom',
                'course_name' => 'Layla Saleh Sableroom',
                'session_on' => '2026-12-19',
                'owner_name' => 'Layla Saleh Sableroom',
                'due_on' => '2026-12-19',
                'sequence_no' => 42
            ]
        );
        EducationForecastingRecord::query()->updateOrCreate(
            ['student_code' => 'Education Forecasting record 3 · Hassan Mansour Sableroom · Sableroom'],
            [
                'student_code' => 'Education Forecasting record 3 · Hassan Mansour Sableroom · Sableroom',
                'course_name' => 'Hassan Mansour Sableroom',
                'session_on' => '2026-12-20',
                'owner_name' => 'Hassan Mansour Sableroom',
                'due_on' => '2026-12-20',
                'sequence_no' => 47
            ]
        );
        EducationForecastingRecord::query()->updateOrCreate(
            ['student_code' => 'Education Forecasting record 4 · Yara Saleh Sableroom · Sableroom'],
            [
                'student_code' => 'Education Forecasting record 4 · Yara Saleh Sableroom · Sableroom',
                'course_name' => 'Yara Saleh Sableroom',
                'session_on' => '2026-12-21',
                'owner_name' => 'Yara Saleh Sableroom',
                'due_on' => '2026-12-21',
                'sequence_no' => 52
            ]
        );
        EducationForecastingParty::query()->updateOrCreate(
            ['learner_name' => 'Education Forecasting party 1 · Karim Mansour Sableroom · Sableroom'],
            [
                'learner_name' => 'Education Forecasting party 1 · Karim Mansour Sableroom · Sableroom',
                'guardian_name' => 'Karim Mansour Sableroom',
                'attendance_pct' => 37,
                'learner_note' => 'Education Forecasting party 1 · Karim Mansour Sableroom · Sableroom is a education row for Sableroom in Doha, Qatar. The amount on this row is 2756.00 QAR. It belongs on the Accounts · Education Forecasting book and is not reused by another application.',
                'phone_no' => 'Doha Phone 1',
                'handler_name' => 'Karim Mansour Sableroom'
            ]
        );
        EducationForecastingParty::query()->updateOrCreate(
            ['learner_name' => 'Education Forecasting party 2 · Hiba Saleh Sableroom · Sableroom'],
            [
                'learner_name' => 'Education Forecasting party 2 · Hiba Saleh Sableroom · Sableroom',
                'guardian_name' => 'Hiba Saleh Sableroom',
                'attendance_pct' => 42,
                'learner_note' => 'Education Forecasting party 2 · Hiba Saleh Sableroom · Sableroom is a education row for Sableroom in Doha, Qatar. The amount on this row is 2780.00 QAR. It belongs on the Accounts · Education Forecasting book and is not reused by another application.',
                'phone_no' => 'Doha Phone 2',
                'handler_name' => 'Hiba Saleh Sableroom'
            ]
        );
        EducationForecastingParty::query()->updateOrCreate(
            ['learner_name' => 'Education Forecasting party 3 · Samir Mansour Sableroom · Sableroom'],
            [
                'learner_name' => 'Education Forecasting party 3 · Samir Mansour Sableroom · Sableroom',
                'guardian_name' => 'Samir Mansour Sableroom',
                'attendance_pct' => 47,
                'learner_note' => 'Education Forecasting party 3 · Samir Mansour Sableroom · Sableroom is a education row for Sableroom in Doha, Qatar. The amount on this row is 2804.00 QAR. It belongs on the Accounts · Education Forecasting book and is not reused by another application.',
                'phone_no' => 'Doha Phone 3',
                'handler_name' => 'Samir Mansour Sableroom'
            ]
        );
        EducationForecastingParty::query()->updateOrCreate(
            ['learner_name' => 'Education Forecasting party 4 · Dina Saleh Sableroom · Sableroom'],
            [
                'learner_name' => 'Education Forecasting party 4 · Dina Saleh Sableroom · Sableroom',
                'guardian_name' => 'Dina Saleh Sableroom',
                'attendance_pct' => 52,
                'learner_note' => 'Education Forecasting party 4 · Dina Saleh Sableroom · Sableroom is a education row for Sableroom in Doha, Qatar. The amount on this row is 2828.00 QAR. It belongs on the Accounts · Education Forecasting book and is not reused by another application.',
                'phone_no' => 'Doha Phone 4',
                'handler_name' => 'Dina Saleh Sableroom'
            ]
        );
        EducationForecastingCash::query()->updateOrCreate(
            ['reference_code' => 'Education Forecasting cash 1 · Rashid Mansour Sableroom · Sableroom'],
            [
                'reference_code' => 'Education Forecasting cash 1 · Rashid Mansour Sableroom · Sableroom',
                'chase_on' => '2026-12-18',
                'late_fee' => 2767.00,
                'due_on' => '2026-12-18',
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        EducationForecastingCash::query()->updateOrCreate(
            ['reference_code' => 'Education Forecasting cash 2 · Salma Saleh Sableroom · Sableroom'],
            [
                'reference_code' => 'Education Forecasting cash 2 · Salma Saleh Sableroom · Sableroom',
                'chase_on' => '2026-12-19',
                'late_fee' => 2791.00,
                'due_on' => '2026-12-19',
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        EducationForecastingCash::query()->updateOrCreate(
            ['reference_code' => 'Education Forecasting cash 3 · Farid Mansour Sableroom · Sableroom'],
            [
                'reference_code' => 'Education Forecasting cash 3 · Farid Mansour Sableroom · Sableroom',
                'chase_on' => '2026-12-20',
                'late_fee' => 2815.00,
                'due_on' => '2026-12-20',
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        EducationForecastingCash::query()->updateOrCreate(
            ['reference_code' => 'Education Forecasting cash 4 · Amira Saleh Sableroom · Sableroom'],
            [
                'reference_code' => 'Education Forecasting cash 4 · Amira Saleh Sableroom · Sableroom',
                'chase_on' => '2026-12-21',
                'late_fee' => 2839.00,
                'due_on' => '2026-12-21',
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        EducationForecastingCrew::query()->updateOrCreate(
            ['phone_no' => 'Education Forecasting crew 1 · Omar Mansour Sableroom · Sableroom'],
            [
                'phone_no' => 'Education Forecasting crew 1 · Omar Mansour Sableroom · Sableroom',
                'hired_on' => '2026-12-18',
                'hours_week' => 37,
                'active_crew' => true,
                'skill_name' => 'Omar Mansour Sableroom',
                'review_on' => '2026-12-18'
            ]
        );
        EducationForecastingCrew::query()->updateOrCreate(
            ['phone_no' => 'Education Forecasting crew 2 · Layla Saleh Sableroom · Sableroom'],
            [
                'phone_no' => 'Education Forecasting crew 2 · Layla Saleh Sableroom · Sableroom',
                'hired_on' => '2026-12-19',
                'hours_week' => 42,
                'active_crew' => false,
                'skill_name' => 'Layla Saleh Sableroom',
                'review_on' => '2026-12-19'
            ]
        );
        EducationForecastingCrew::query()->updateOrCreate(
            ['phone_no' => 'Education Forecasting crew 3 · Hassan Mansour Sableroom · Sableroom'],
            [
                'phone_no' => 'Education Forecasting crew 3 · Hassan Mansour Sableroom · Sableroom',
                'hired_on' => '2026-12-20',
                'hours_week' => 47,
                'active_crew' => true,
                'skill_name' => 'Hassan Mansour Sableroom',
                'review_on' => '2026-12-20'
            ]
        );
        EducationForecastingCrew::query()->updateOrCreate(
            ['phone_no' => 'Education Forecasting crew 4 · Yara Saleh Sableroom · Sableroom'],
            [
                'phone_no' => 'Education Forecasting crew 4 · Yara Saleh Sableroom · Sableroom',
                'hired_on' => '2026-12-21',
                'hours_week' => 52,
                'active_crew' => false,
                'skill_name' => 'Yara Saleh Sableroom',
                'review_on' => '2026-12-21'
            ]
        );
        EducationForecastingSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Education Forecasting supply 1 · Karim Mansour Sableroom · Sableroom'],
            [
                'warehouse_name' => 'Education Forecasting supply 1 · Karim Mansour Sableroom · Sableroom',
                'tax_number' => 'Doha Tax number 1',
                'currency_code' => 'Doha Currency 1',
                'last_cost' => 2789.00,
                'lead_days' => 37,
                'preferred' => true
            ]
        );
        EducationForecastingSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Education Forecasting supply 2 · Hiba Saleh Sableroom · Sableroom'],
            [
                'warehouse_name' => 'Education Forecasting supply 2 · Hiba Saleh Sableroom · Sableroom',
                'tax_number' => 'Doha Tax number 2',
                'currency_code' => 'Doha Currency 2',
                'last_cost' => 2813.00,
                'lead_days' => 42,
                'preferred' => false
            ]
        );
        EducationForecastingSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Education Forecasting supply 3 · Samir Mansour Sableroom · Sableroom'],
            [
                'warehouse_name' => 'Education Forecasting supply 3 · Samir Mansour Sableroom · Sableroom',
                'tax_number' => 'Doha Tax number 3',
                'currency_code' => 'Doha Currency 3',
                'last_cost' => 2837.00,
                'lead_days' => 47,
                'preferred' => true
            ]
        );
        EducationForecastingSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Education Forecasting supply 4 · Dina Saleh Sableroom · Sableroom'],
            [
                'warehouse_name' => 'Education Forecasting supply 4 · Dina Saleh Sableroom · Sableroom',
                'tax_number' => 'Doha Tax number 4',
                'currency_code' => 'Doha Currency 4',
                'last_cost' => 2861.00,
                'lead_days' => 52,
                'preferred' => false
            ]
        );
        EducationForecastingDiary::query()->updateOrCreate(
            ['location_name' => 'Education Forecasting diary 1 · Rashid Mansour Sableroom · Sableroom'],
            [
                'location_name' => 'Education Forecasting diary 1 · Rashid Mansour Sableroom · Sableroom',
                'closed_flag' => true,
                'severity' => 'info',
                'witness_name' => 'Rashid Mansour Sableroom',
                'attachment_ref' => 'Doha File reference 1',
                'next_step' => 'Doha Next step 1'
            ]
        );
        EducationForecastingDiary::query()->updateOrCreate(
            ['location_name' => 'Education Forecasting diary 2 · Salma Saleh Sableroom · Sableroom'],
            [
                'location_name' => 'Education Forecasting diary 2 · Salma Saleh Sableroom · Sableroom',
                'closed_flag' => false,
                'severity' => 'watch',
                'witness_name' => 'Salma Saleh Sableroom',
                'attachment_ref' => 'Doha File reference 2',
                'next_step' => 'Doha Next step 2'
            ]
        );
        EducationForecastingDiary::query()->updateOrCreate(
            ['location_name' => 'Education Forecasting diary 3 · Farid Mansour Sableroom · Sableroom'],
            [
                'location_name' => 'Education Forecasting diary 3 · Farid Mansour Sableroom · Sableroom',
                'closed_flag' => true,
                'severity' => 'act',
                'witness_name' => 'Farid Mansour Sableroom',
                'attachment_ref' => 'Doha File reference 3',
                'next_step' => 'Doha Next step 3'
            ]
        );
        EducationForecastingDiary::query()->updateOrCreate(
            ['location_name' => 'Education Forecasting diary 4 · Amira Saleh Sableroom · Sableroom'],
            [
                'location_name' => 'Education Forecasting diary 4 · Amira Saleh Sableroom · Sableroom',
                'closed_flag' => false,
                'severity' => 'stop',
                'witness_name' => 'Amira Saleh Sableroom',
                'attachment_ref' => 'Doha File reference 4',
                'next_step' => 'Doha Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'education-forecasting-open'],
            [
                'title' => 'How Sableroom opens Education Forecasting',
                'excerpt' => 'Sableroom keeps Education Forecasting on one screen so a education team in Doha can see jobs, stock, and cash together.',
                'body' => 'Sableroom in Doha runs Education Forecasting from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'education-forecasting-monday'],
            [
                'title' => 'Education Forecasting Monday checklist',
                'category' => 'education',
                'body' => 'Open Education Forecasting, then Money · Sableroom, then Diary · Sableroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
