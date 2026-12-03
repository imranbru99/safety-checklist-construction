<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SafetyChecklistConstructionRecord;
use App\Models\SafetyChecklistConstructionParty;
use App\Models\SafetyChecklistConstructionCash;
use App\Models\SafetyChecklistConstructionCrew;
use App\Models\SafetyChecklistConstructionSupply;
use App\Models\SafetyChecklistConstructionDiary;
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
                'name' => 'Beaconforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6300000228',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@safety-checklist-construction.test'],
            [
                'name' => 'Hana Kim Beaconforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+63000002281',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@safety-checklist-construction.test'],
            [
                'name' => 'Kenji Park Beaconforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+63000002282',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Beaconforge',
            'legal_name' => 'Beaconforge Safety Checklist Construction',
            'tagline' => 'Safety Checklist Construction in Manila',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Philippines',
            'city' => 'Manila',
            'currency' => 'PHP',
            'address' => '328 Ayala Avenue, Manila, Philippines',
            'timezone' => 'Asia/Manila',
            'locale' => 'en_PH',
            'company_phone' => '+6300000228',
            'company_email' => 'hello@safety-checklist-construction.test',
            'whatsapp' => '6300000228',
            'service_area' => 'Manila, Philippines',
            'tax_name' => 'VAT',
            'tax_rate' => '12',
            'invoice_prefix' => 'BEAC-0228',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SafetyChecklistConstructionRecord::query()->updateOrCreate(
            ['checklist_name' => 'Safety Checklist Construction record 1 · Hana Kim Beaconforge · Beaconforge'],
            [
                'checklist_name' => 'Safety Checklist Construction record 1 · Hana Kim Beaconforge · Beaconforge',
                'site_name' => 'Hana Kim Beaconforge',
                'checked_at' => '2026-12-13 08:15:00',
                'reference_code' => 'Manila Reference 1',
                'due_on' => '2026-12-13',
                'money_amount' => 4372.00
            ]
        );
        SafetyChecklistConstructionRecord::query()->updateOrCreate(
            ['checklist_name' => 'Safety Checklist Construction record 2 · Kenji Park Beaconforge · Beaconforge'],
            [
                'checklist_name' => 'Safety Checklist Construction record 2 · Kenji Park Beaconforge · Beaconforge',
                'site_name' => 'Kenji Park Beaconforge',
                'checked_at' => '2026-12-14 09:15:00',
                'reference_code' => 'Manila Reference 2',
                'due_on' => '2026-12-14',
                'money_amount' => 4396.00
            ]
        );
        SafetyChecklistConstructionRecord::query()->updateOrCreate(
            ['checklist_name' => 'Safety Checklist Construction record 3 · Mei Kim Beaconforge · Beaconforge'],
            [
                'checklist_name' => 'Safety Checklist Construction record 3 · Mei Kim Beaconforge · Beaconforge',
                'site_name' => 'Mei Kim Beaconforge',
                'checked_at' => '2026-12-15 10:15:00',
                'reference_code' => 'Manila Reference 3',
                'due_on' => '2026-12-15',
                'money_amount' => 4420.00
            ]
        );
        SafetyChecklistConstructionRecord::query()->updateOrCreate(
            ['checklist_name' => 'Safety Checklist Construction record 4 · Sora Park Beaconforge · Beaconforge'],
            [
                'checklist_name' => 'Safety Checklist Construction record 4 · Sora Park Beaconforge · Beaconforge',
                'site_name' => 'Sora Park Beaconforge',
                'checked_at' => '2026-12-16 11:15:00',
                'reference_code' => 'Manila Reference 4',
                'due_on' => '2026-12-16',
                'money_amount' => 4444.00
            ]
        );
        SafetyChecklistConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Safety Checklist Construction party 1 · Minh Kim Beaconforge · Beaconforge'],
            [
                'account_name' => 'Safety Checklist Construction party 1 · Minh Kim Beaconforge · Beaconforge',
                'contact_name' => 'Minh Kim Beaconforge',
                'city_name' => 'Minh Kim Beaconforge',
                'location_name' => 'Minh Kim Beaconforge',
                'handler_name' => 'Minh Kim Beaconforge',
                'renewal_on' => '2026-12-13'
            ]
        );
        SafetyChecklistConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Safety Checklist Construction party 2 · Aya Park Beaconforge · Beaconforge'],
            [
                'account_name' => 'Safety Checklist Construction party 2 · Aya Park Beaconforge · Beaconforge',
                'contact_name' => 'Aya Park Beaconforge',
                'city_name' => 'Aya Park Beaconforge',
                'location_name' => 'Aya Park Beaconforge',
                'handler_name' => 'Aya Park Beaconforge',
                'renewal_on' => '2026-12-14'
            ]
        );
        SafetyChecklistConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Safety Checklist Construction party 3 · Wei Kim Beaconforge · Beaconforge'],
            [
                'account_name' => 'Safety Checklist Construction party 3 · Wei Kim Beaconforge · Beaconforge',
                'contact_name' => 'Wei Kim Beaconforge',
                'city_name' => 'Wei Kim Beaconforge',
                'location_name' => 'Wei Kim Beaconforge',
                'handler_name' => 'Wei Kim Beaconforge',
                'renewal_on' => '2026-12-15'
            ]
        );
        SafetyChecklistConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Safety Checklist Construction party 4 · Haruto Park Beaconforge · Beaconforge'],
            [
                'account_name' => 'Safety Checklist Construction party 4 · Haruto Park Beaconforge · Beaconforge',
                'contact_name' => 'Haruto Park Beaconforge',
                'city_name' => 'Haruto Park Beaconforge',
                'location_name' => 'Haruto Park Beaconforge',
                'handler_name' => 'Haruto Park Beaconforge',
                'renewal_on' => '2026-12-16'
            ]
        );
        SafetyChecklistConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Safety Checklist Construction cash 1 · Linh Kim Beaconforge · Beaconforge'],
            [
                'payer_name' => 'Safety Checklist Construction cash 1 · Linh Kim Beaconforge · Beaconforge',
                'due_on' => '2026-12-13',
                'method_name' => 'cash',
                'reference_code' => 'Manila Reference 1',
                'late_fee' => 4394.00,
                'money_note' => 'Safety Checklist Construction cash 1 · Linh Kim Beaconforge · Beaconforge is a construction row for Beaconforge in Manila, Philippines. The amount on this row is 4394.00 PHP. It belongs on the Money · Beaconforge book and is not reused by another application.'
            ]
        );
        SafetyChecklistConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Safety Checklist Construction cash 2 · Jiwoo Park Beaconforge · Beaconforge'],
            [
                'payer_name' => 'Safety Checklist Construction cash 2 · Jiwoo Park Beaconforge · Beaconforge',
                'due_on' => '2026-12-14',
                'method_name' => 'card',
                'reference_code' => 'Manila Reference 2',
                'late_fee' => 4418.00,
                'money_note' => 'Safety Checklist Construction cash 2 · Jiwoo Park Beaconforge · Beaconforge is a construction row for Beaconforge in Manila, Philippines. The amount on this row is 4418.00 PHP. It belongs on the Money · Beaconforge book and is not reused by another application.'
            ]
        );
        SafetyChecklistConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Safety Checklist Construction cash 3 · An Kim Beaconforge · Beaconforge'],
            [
                'payer_name' => 'Safety Checklist Construction cash 3 · An Kim Beaconforge · Beaconforge',
                'due_on' => '2026-12-15',
                'method_name' => 'transfer',
                'reference_code' => 'Manila Reference 3',
                'late_fee' => 4442.00,
                'money_note' => 'Safety Checklist Construction cash 3 · An Kim Beaconforge · Beaconforge is a construction row for Beaconforge in Manila, Philippines. The amount on this row is 4442.00 PHP. It belongs on the Money · Beaconforge book and is not reused by another application.'
            ]
        );
        SafetyChecklistConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Safety Checklist Construction cash 4 · Riku Park Beaconforge · Beaconforge'],
            [
                'payer_name' => 'Safety Checklist Construction cash 4 · Riku Park Beaconforge · Beaconforge',
                'due_on' => '2026-12-16',
                'method_name' => 'credit',
                'reference_code' => 'Manila Reference 4',
                'late_fee' => 4466.00,
                'money_note' => 'Safety Checklist Construction cash 4 · Riku Park Beaconforge · Beaconforge is a construction row for Beaconforge in Manila, Philippines. The amount on this row is 4466.00 PHP. It belongs on the Money · Beaconforge book and is not reused by another application.'
            ]
        );
        SafetyChecklistConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Safety Checklist Construction crew 1 · Hana Kim Beaconforge · Beaconforge'],
            [
                'role_title' => 'Safety Checklist Construction crew 1 · Hana Kim Beaconforge · Beaconforge',
                'phone_no' => 'Manila Phone 1',
                'hired_on' => '2026-12-13',
                'active_crew' => true,
                'station_name' => 'Hana Kim Beaconforge',
                'badge_code' => 'Manila Badge 1'
            ]
        );
        SafetyChecklistConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Safety Checklist Construction crew 2 · Kenji Park Beaconforge · Beaconforge'],
            [
                'role_title' => 'Safety Checklist Construction crew 2 · Kenji Park Beaconforge · Beaconforge',
                'phone_no' => 'Manila Phone 2',
                'hired_on' => '2026-12-14',
                'active_crew' => false,
                'station_name' => 'Kenji Park Beaconforge',
                'badge_code' => 'Manila Badge 2'
            ]
        );
        SafetyChecklistConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Safety Checklist Construction crew 3 · Mei Kim Beaconforge · Beaconforge'],
            [
                'role_title' => 'Safety Checklist Construction crew 3 · Mei Kim Beaconforge · Beaconforge',
                'phone_no' => 'Manila Phone 3',
                'hired_on' => '2026-12-15',
                'active_crew' => true,
                'station_name' => 'Mei Kim Beaconforge',
                'badge_code' => 'Manila Badge 3'
            ]
        );
        SafetyChecklistConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Safety Checklist Construction crew 4 · Sora Park Beaconforge · Beaconforge'],
            [
                'role_title' => 'Safety Checklist Construction crew 4 · Sora Park Beaconforge · Beaconforge',
                'phone_no' => 'Manila Phone 4',
                'hired_on' => '2026-12-16',
                'active_crew' => false,
                'station_name' => 'Sora Park Beaconforge',
                'badge_code' => 'Manila Badge 4'
            ]
        );
        SafetyChecklistConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Safety Checklist Construction supply 1 · Minh Kim Beaconforge · Beaconforge'],
            [
                'item_name' => 'Safety Checklist Construction supply 1 · Minh Kim Beaconforge · Beaconforge',
                'last_cost' => 4416.00,
                'next_delivery' => '2026-12-13',
                'min_order' => 50,
                'contract_until' => '2026-12-13',
                'warehouse_name' => 'Minh Kim Beaconforge'
            ]
        );
        SafetyChecklistConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Safety Checklist Construction supply 2 · Aya Park Beaconforge · Beaconforge'],
            [
                'item_name' => 'Safety Checklist Construction supply 2 · Aya Park Beaconforge · Beaconforge',
                'last_cost' => 4440.00,
                'next_delivery' => '2026-12-14',
                'min_order' => 55,
                'contract_until' => '2026-12-14',
                'warehouse_name' => 'Aya Park Beaconforge'
            ]
        );
        SafetyChecklistConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Safety Checklist Construction supply 3 · Wei Kim Beaconforge · Beaconforge'],
            [
                'item_name' => 'Safety Checklist Construction supply 3 · Wei Kim Beaconforge · Beaconforge',
                'last_cost' => 4464.00,
                'next_delivery' => '2026-12-15',
                'min_order' => 60,
                'contract_until' => '2026-12-15',
                'warehouse_name' => 'Wei Kim Beaconforge'
            ]
        );
        SafetyChecklistConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Safety Checklist Construction supply 4 · Haruto Park Beaconforge · Beaconforge'],
            [
                'item_name' => 'Safety Checklist Construction supply 4 · Haruto Park Beaconforge · Beaconforge',
                'last_cost' => 4488.00,
                'next_delivery' => '2026-12-16',
                'min_order' => 65,
                'contract_until' => '2026-12-16',
                'warehouse_name' => 'Haruto Park Beaconforge'
            ]
        );
        SafetyChecklistConstructionDiary::query()->updateOrCreate(
            ['location_name' => 'Safety Checklist Construction diary 1 · Linh Kim Beaconforge · Beaconforge'],
            [
                'location_name' => 'Safety Checklist Construction diary 1 · Linh Kim Beaconforge · Beaconforge',
                'witness_name' => 'Linh Kim Beaconforge',
                'attachment_ref' => 'Manila File reference 1',
                'cost_impact' => 4427.00,
                'diary_note' => 'Safety Checklist Construction diary 1 · Linh Kim Beaconforge · Beaconforge is a construction row for Beaconforge in Manila, Philippines. The amount on this row is 4427.00 PHP. It belongs on the Diary · Beaconforge book and is not reused by another application.',
                'happened_on' => '2026-12-13'
            ]
        );
        SafetyChecklistConstructionDiary::query()->updateOrCreate(
            ['location_name' => 'Safety Checklist Construction diary 2 · Jiwoo Park Beaconforge · Beaconforge'],
            [
                'location_name' => 'Safety Checklist Construction diary 2 · Jiwoo Park Beaconforge · Beaconforge',
                'witness_name' => 'Jiwoo Park Beaconforge',
                'attachment_ref' => 'Manila File reference 2',
                'cost_impact' => 4451.00,
                'diary_note' => 'Safety Checklist Construction diary 2 · Jiwoo Park Beaconforge · Beaconforge is a construction row for Beaconforge in Manila, Philippines. The amount on this row is 4451.00 PHP. It belongs on the Diary · Beaconforge book and is not reused by another application.',
                'happened_on' => '2026-12-14'
            ]
        );
        SafetyChecklistConstructionDiary::query()->updateOrCreate(
            ['location_name' => 'Safety Checklist Construction diary 3 · An Kim Beaconforge · Beaconforge'],
            [
                'location_name' => 'Safety Checklist Construction diary 3 · An Kim Beaconforge · Beaconforge',
                'witness_name' => 'An Kim Beaconforge',
                'attachment_ref' => 'Manila File reference 3',
                'cost_impact' => 4475.00,
                'diary_note' => 'Safety Checklist Construction diary 3 · An Kim Beaconforge · Beaconforge is a construction row for Beaconforge in Manila, Philippines. The amount on this row is 4475.00 PHP. It belongs on the Diary · Beaconforge book and is not reused by another application.',
                'happened_on' => '2026-12-15'
            ]
        );
        SafetyChecklistConstructionDiary::query()->updateOrCreate(
            ['location_name' => 'Safety Checklist Construction diary 4 · Riku Park Beaconforge · Beaconforge'],
            [
                'location_name' => 'Safety Checklist Construction diary 4 · Riku Park Beaconforge · Beaconforge',
                'witness_name' => 'Riku Park Beaconforge',
                'attachment_ref' => 'Manila File reference 4',
                'cost_impact' => 4499.00,
                'diary_note' => 'Safety Checklist Construction diary 4 · Riku Park Beaconforge · Beaconforge is a construction row for Beaconforge in Manila, Philippines. The amount on this row is 4499.00 PHP. It belongs on the Diary · Beaconforge book and is not reused by another application.',
                'happened_on' => '2026-12-16'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'safety-checklist-construction-open'],
            [
                'title' => 'How Beaconforge opens Safety Checklist Construction',
                'excerpt' => 'Safety Checklist Construction at Beaconforge is how a Manila site opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Beaconforge in Manila runs Safety Checklist Construction from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'safety-checklist-construction-monday'],
            [
                'title' => 'Safety Checklist Construction Monday checklist',
                'category' => 'construction',
                'body' => 'Open Safety Checklist Construction, then Money · Beaconforge, then Diary · Beaconforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
