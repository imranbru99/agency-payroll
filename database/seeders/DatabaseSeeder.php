<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AgencyPayrollRecord;
use App\Models\AgencyPayrollParty;
use App\Models\AgencyPayrollCash;
use App\Models\AgencyPayrollCrew;
use App\Models\AgencyPayrollSupply;
use App\Models\AgencyPayrollDiary;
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
                'name' => 'Summitfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3300000660',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@agency-payroll.test'],
            [
                'name' => 'Elena Horvat Summitfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+33000006601',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@agency-payroll.test'],
            [
                'name' => 'Jonas Silva Summitfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+33000006602',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Summitfield',
            'legal_name' => 'Summitfield Agency Payroll',
            'tagline' => 'Agency Payroll in Paris',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'France',
            'city' => 'Paris',
            'currency' => 'EUR',
            'address' => '760 Rue de Rivoli, Paris, France',
            'timezone' => 'Europe/Paris',
            'locale' => 'fr_FR',
            'company_phone' => '+3300000660',
            'company_email' => 'hello@agency-payroll.test',
            'whatsapp' => '3300000660',
            'service_area' => 'Paris, France',
            'tax_name' => 'TVA',
            'tax_rate' => '20',
            'invoice_prefix' => 'SUMM-0660',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AgencyPayrollRecord::query()->updateOrCreate(
            ['pay_period' => 'Agency Payroll record 1 · Elena Horvat Summitfield · Summitfield'],
            [
                'pay_period' => 'Agency Payroll record 1 · Elena Horvat Summitfield · Summitfield',
                'worker_name' => 'Elena Horvat Summitfield',
                'deduction_amt' => 2980.00,
                'billable' => true,
                'window_start' => '2026-12-13 08:15:00',
                'sequence_no' => 32
            ]
        );
        AgencyPayrollRecord::query()->updateOrCreate(
            ['pay_period' => 'Agency Payroll record 2 · Jonas Silva Summitfield · Summitfield'],
            [
                'pay_period' => 'Agency Payroll record 2 · Jonas Silva Summitfield · Summitfield',
                'worker_name' => 'Jonas Silva Summitfield',
                'deduction_amt' => 3004.00,
                'billable' => false,
                'window_start' => '2026-12-14 09:15:00',
                'sequence_no' => 37
            ]
        );
        AgencyPayrollRecord::query()->updateOrCreate(
            ['pay_period' => 'Agency Payroll record 3 · Ines Horvat Summitfield · Summitfield'],
            [
                'pay_period' => 'Agency Payroll record 3 · Ines Horvat Summitfield · Summitfield',
                'worker_name' => 'Ines Horvat Summitfield',
                'deduction_amt' => 3028.00,
                'billable' => true,
                'window_start' => '2026-12-15 10:15:00',
                'sequence_no' => 42
            ]
        );
        AgencyPayrollRecord::query()->updateOrCreate(
            ['pay_period' => 'Agency Payroll record 4 · Hugo Silva Summitfield · Summitfield'],
            [
                'pay_period' => 'Agency Payroll record 4 · Hugo Silva Summitfield · Summitfield',
                'worker_name' => 'Hugo Silva Summitfield',
                'deduction_amt' => 3052.00,
                'billable' => false,
                'window_start' => '2026-12-16 11:15:00',
                'sequence_no' => 47
            ]
        );
        AgencyPayrollParty::query()->updateOrCreate(
            ['account_name' => 'Agency Payroll party 1 · Greta Horvat Summitfield · Summitfield'],
            [
                'account_name' => 'Agency Payroll party 1 · Greta Horvat Summitfield · Summitfield',
                'contact_name' => 'Greta Horvat Summitfield',
                'owner_name' => 'Greta Horvat Summitfield',
                'priority_band' => 'low',
                'channel_name' => 'Greta Horvat Summitfield',
                'window_start' => '2026-12-13 08:15:00'
            ]
        );
        AgencyPayrollParty::query()->updateOrCreate(
            ['account_name' => 'Agency Payroll party 2 · Luca Silva Summitfield · Summitfield'],
            [
                'account_name' => 'Agency Payroll party 2 · Luca Silva Summitfield · Summitfield',
                'contact_name' => 'Luca Silva Summitfield',
                'owner_name' => 'Luca Silva Summitfield',
                'priority_band' => 'normal',
                'channel_name' => 'Luca Silva Summitfield',
                'window_start' => '2026-12-14 09:15:00'
            ]
        );
        AgencyPayrollParty::query()->updateOrCreate(
            ['account_name' => 'Agency Payroll party 3 · Freya Horvat Summitfield · Summitfield'],
            [
                'account_name' => 'Agency Payroll party 3 · Freya Horvat Summitfield · Summitfield',
                'contact_name' => 'Freya Horvat Summitfield',
                'owner_name' => 'Freya Horvat Summitfield',
                'priority_band' => 'high',
                'channel_name' => 'Freya Horvat Summitfield',
                'window_start' => '2026-12-15 10:15:00'
            ]
        );
        AgencyPayrollParty::query()->updateOrCreate(
            ['account_name' => 'Agency Payroll party 4 · Mateo Silva Summitfield · Summitfield'],
            [
                'account_name' => 'Agency Payroll party 4 · Mateo Silva Summitfield · Summitfield',
                'contact_name' => 'Mateo Silva Summitfield',
                'owner_name' => 'Mateo Silva Summitfield',
                'priority_band' => 'urgent',
                'channel_name' => 'Mateo Silva Summitfield',
                'window_start' => '2026-12-16 11:15:00'
            ]
        );
        AgencyPayrollCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Payroll cash 1 · Clara Horvat Summitfield · Summitfield'],
            [
                'payer_name' => 'Agency Payroll cash 1 · Clara Horvat Summitfield · Summitfield',
                'issued_on' => '2026-12-13',
                'tax_amount' => 3002.00,
                'money_state' => 'draft',
                'reference_code' => 'Paris Reference 1',
                'money_note' => 'Agency Payroll cash 1 · Clara Horvat Summitfield · Summitfield is a professional services row for Summitfield in Paris, France. The amount on this row is 3002.00 EUR. It belongs on the Money · Summitfield book and is not reused by another application.'
            ]
        );
        AgencyPayrollCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Payroll cash 2 · Soren Silva Summitfield · Summitfield'],
            [
                'payer_name' => 'Agency Payroll cash 2 · Soren Silva Summitfield · Summitfield',
                'issued_on' => '2026-12-14',
                'tax_amount' => 3026.00,
                'money_state' => 'sent',
                'reference_code' => 'Paris Reference 2',
                'money_note' => 'Agency Payroll cash 2 · Soren Silva Summitfield · Summitfield is a professional services row for Summitfield in Paris, France. The amount on this row is 3026.00 EUR. It belongs on the Money · Summitfield book and is not reused by another application.'
            ]
        );
        AgencyPayrollCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Payroll cash 3 · Petra Horvat Summitfield · Summitfield'],
            [
                'payer_name' => 'Agency Payroll cash 3 · Petra Horvat Summitfield · Summitfield',
                'issued_on' => '2026-12-15',
                'tax_amount' => 3050.00,
                'money_state' => 'partial',
                'reference_code' => 'Paris Reference 3',
                'money_note' => 'Agency Payroll cash 3 · Petra Horvat Summitfield · Summitfield is a professional services row for Summitfield in Paris, France. The amount on this row is 3050.00 EUR. It belongs on the Money · Summitfield book and is not reused by another application.'
            ]
        );
        AgencyPayrollCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Payroll cash 4 · Nolan Silva Summitfield · Summitfield'],
            [
                'payer_name' => 'Agency Payroll cash 4 · Nolan Silva Summitfield · Summitfield',
                'issued_on' => '2026-12-16',
                'tax_amount' => 3074.00,
                'money_state' => 'paid',
                'reference_code' => 'Paris Reference 4',
                'money_note' => 'Agency Payroll cash 4 · Nolan Silva Summitfield · Summitfield is a professional services row for Summitfield in Paris, France. The amount on this row is 3074.00 EUR. It belongs on the Money · Summitfield book and is not reused by another application.'
            ]
        );
        AgencyPayrollCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Payroll crew 1 · Elena Horvat Summitfield · Summitfield'],
            [
                'role_title' => 'Agency Payroll crew 1 · Elena Horvat Summitfield · Summitfield',
                'shift_name' => 'open',
                'hours_week' => 32,
                'badge_code' => 'Paris Badge 1',
                'crew_note' => 'Agency Payroll crew 1 · Elena Horvat Summitfield · Summitfield is a professional services row for Summitfield in Paris, France. The amount on this row is 3013.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'emergency_name' => 'Elena Horvat Summitfield'
            ]
        );
        AgencyPayrollCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Payroll crew 2 · Jonas Silva Summitfield · Summitfield'],
            [
                'role_title' => 'Agency Payroll crew 2 · Jonas Silva Summitfield · Summitfield',
                'shift_name' => 'mid',
                'hours_week' => 37,
                'badge_code' => 'Paris Badge 2',
                'crew_note' => 'Agency Payroll crew 2 · Jonas Silva Summitfield · Summitfield is a professional services row for Summitfield in Paris, France. The amount on this row is 3037.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'emergency_name' => 'Jonas Silva Summitfield'
            ]
        );
        AgencyPayrollCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Payroll crew 3 · Ines Horvat Summitfield · Summitfield'],
            [
                'role_title' => 'Agency Payroll crew 3 · Ines Horvat Summitfield · Summitfield',
                'shift_name' => 'close',
                'hours_week' => 42,
                'badge_code' => 'Paris Badge 3',
                'crew_note' => 'Agency Payroll crew 3 · Ines Horvat Summitfield · Summitfield is a professional services row for Summitfield in Paris, France. The amount on this row is 3061.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'emergency_name' => 'Ines Horvat Summitfield'
            ]
        );
        AgencyPayrollCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Payroll crew 4 · Hugo Silva Summitfield · Summitfield'],
            [
                'role_title' => 'Agency Payroll crew 4 · Hugo Silva Summitfield · Summitfield',
                'shift_name' => 'night',
                'hours_week' => 47,
                'badge_code' => 'Paris Badge 4',
                'crew_note' => 'Agency Payroll crew 4 · Hugo Silva Summitfield · Summitfield is a professional services row for Summitfield in Paris, France. The amount on this row is 3085.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'emergency_name' => 'Hugo Silva Summitfield'
            ]
        );
        AgencyPayrollSupply::query()->updateOrCreate(
            ['item_name' => 'Agency Payroll supply 1 · Greta Horvat Summitfield · Summitfield'],
            [
                'item_name' => 'Agency Payroll supply 1 · Greta Horvat Summitfield · Summitfield',
                'pack_qty' => 32,
                'last_cost' => 3024.00,
                'lead_days' => 32,
                'next_delivery' => '2026-12-13',
                'contact_name' => 'Greta Horvat Summitfield'
            ]
        );
        AgencyPayrollSupply::query()->updateOrCreate(
            ['item_name' => 'Agency Payroll supply 2 · Luca Silva Summitfield · Summitfield'],
            [
                'item_name' => 'Agency Payroll supply 2 · Luca Silva Summitfield · Summitfield',
                'pack_qty' => 37,
                'last_cost' => 3048.00,
                'lead_days' => 37,
                'next_delivery' => '2026-12-14',
                'contact_name' => 'Luca Silva Summitfield'
            ]
        );
        AgencyPayrollSupply::query()->updateOrCreate(
            ['item_name' => 'Agency Payroll supply 3 · Freya Horvat Summitfield · Summitfield'],
            [
                'item_name' => 'Agency Payroll supply 3 · Freya Horvat Summitfield · Summitfield',
                'pack_qty' => 42,
                'last_cost' => 3072.00,
                'lead_days' => 42,
                'next_delivery' => '2026-12-15',
                'contact_name' => 'Freya Horvat Summitfield'
            ]
        );
        AgencyPayrollSupply::query()->updateOrCreate(
            ['item_name' => 'Agency Payroll supply 4 · Mateo Silva Summitfield · Summitfield'],
            [
                'item_name' => 'Agency Payroll supply 4 · Mateo Silva Summitfield · Summitfield',
                'pack_qty' => 47,
                'last_cost' => 3096.00,
                'lead_days' => 47,
                'next_delivery' => '2026-12-16',
                'contact_name' => 'Mateo Silva Summitfield'
            ]
        );
        AgencyPayrollDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Payroll diary 1 · Clara Horvat Summitfield · Summitfield'],
            [
                'owner_name' => 'Agency Payroll diary 1 · Clara Horvat Summitfield · Summitfield',
                'location_name' => 'Clara Horvat Summitfield',
                'witness_name' => 'Clara Horvat Summitfield',
                'attachment_ref' => 'Paris File reference 1',
                'public_flag' => true,
                'happened_on' => '2026-12-13'
            ]
        );
        AgencyPayrollDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Payroll diary 2 · Soren Silva Summitfield · Summitfield'],
            [
                'owner_name' => 'Agency Payroll diary 2 · Soren Silva Summitfield · Summitfield',
                'location_name' => 'Soren Silva Summitfield',
                'witness_name' => 'Soren Silva Summitfield',
                'attachment_ref' => 'Paris File reference 2',
                'public_flag' => false,
                'happened_on' => '2026-12-14'
            ]
        );
        AgencyPayrollDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Payroll diary 3 · Petra Horvat Summitfield · Summitfield'],
            [
                'owner_name' => 'Agency Payroll diary 3 · Petra Horvat Summitfield · Summitfield',
                'location_name' => 'Petra Horvat Summitfield',
                'witness_name' => 'Petra Horvat Summitfield',
                'attachment_ref' => 'Paris File reference 3',
                'public_flag' => true,
                'happened_on' => '2026-12-15'
            ]
        );
        AgencyPayrollDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Payroll diary 4 · Nolan Silva Summitfield · Summitfield'],
            [
                'owner_name' => 'Agency Payroll diary 4 · Nolan Silva Summitfield · Summitfield',
                'location_name' => 'Nolan Silva Summitfield',
                'witness_name' => 'Nolan Silva Summitfield',
                'attachment_ref' => 'Paris File reference 4',
                'public_flag' => false,
                'happened_on' => '2026-12-16'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'agency-payroll-open'],
            [
                'title' => 'How Summitfield opens Agency Payroll',
                'excerpt' => 'Agency Payroll at Summitfield is how a Paris office opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Summitfield in Paris runs Agency Payroll from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'agency-payroll-monday'],
            [
                'title' => 'Agency Payroll Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Agency Payroll, then Money · Summitfield, then Diary · Summitfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
