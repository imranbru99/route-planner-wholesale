<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RoutePlannerWholesaleRecord;
use App\Models\RoutePlannerWholesaleParty;
use App\Models\RoutePlannerWholesaleCash;
use App\Models\RoutePlannerWholesaleCrew;
use App\Models\RoutePlannerWholesaleSupply;
use App\Models\RoutePlannerWholesaleDiary;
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
                'name' => 'Cleardock Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6600000824',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@route-planner-wholesale.test'],
            [
                'name' => 'Hana Chen Cleardock',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+66000008241',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@route-planner-wholesale.test'],
            [
                'name' => 'Kenji Wong Cleardock',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+66000008242',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cleardock',
            'legal_name' => 'Cleardock Route Planner Wholesale',
            'tagline' => 'Route Planner Wholesale in Bangkok',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Thailand',
            'city' => 'Bangkok',
            'currency' => 'THB',
            'address' => '924 Sukhumvit, Bangkok, Thailand',
            'timezone' => 'Asia/Bangkok',
            'locale' => 'th_TH',
            'company_phone' => '+6600000824',
            'company_email' => 'hello@route-planner-wholesale.test',
            'whatsapp' => '6600000824',
            'service_area' => 'Bangkok, Thailand',
            'tax_name' => 'VAT',
            'tax_rate' => '7',
            'invoice_prefix' => 'CLEA-0824',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RoutePlannerWholesaleRecord::query()->updateOrCreate(
            ['order_no' => 'Route Planner Wholesale record 1 · Hana Chen Cleardock · Cleardock'],
            [
                'order_no' => 'Route Planner Wholesale record 1 · Hana Chen Cleardock · Cleardock',
                'account_name' => 'Hana Chen Cleardock',
                'location_name' => 'Hana Chen Cleardock',
                'quantity_count' => 16,
                'tax_amount' => 1296.00,
                'renewal_on' => '2026-12-15'
            ]
        );
        RoutePlannerWholesaleRecord::query()->updateOrCreate(
            ['order_no' => 'Route Planner Wholesale record 2 · Kenji Wong Cleardock · Cleardock'],
            [
                'order_no' => 'Route Planner Wholesale record 2 · Kenji Wong Cleardock · Cleardock',
                'account_name' => 'Kenji Wong Cleardock',
                'location_name' => 'Kenji Wong Cleardock',
                'quantity_count' => 21,
                'tax_amount' => 1320.00,
                'renewal_on' => '2026-12-16'
            ]
        );
        RoutePlannerWholesaleRecord::query()->updateOrCreate(
            ['order_no' => 'Route Planner Wholesale record 3 · Mei Chen Cleardock · Cleardock'],
            [
                'order_no' => 'Route Planner Wholesale record 3 · Mei Chen Cleardock · Cleardock',
                'account_name' => 'Mei Chen Cleardock',
                'location_name' => 'Mei Chen Cleardock',
                'quantity_count' => 26,
                'tax_amount' => 1344.00,
                'renewal_on' => '2026-12-17'
            ]
        );
        RoutePlannerWholesaleRecord::query()->updateOrCreate(
            ['order_no' => 'Route Planner Wholesale record 4 · Sora Wong Cleardock · Cleardock'],
            [
                'order_no' => 'Route Planner Wholesale record 4 · Sora Wong Cleardock · Cleardock',
                'account_name' => 'Sora Wong Cleardock',
                'location_name' => 'Sora Wong Cleardock',
                'quantity_count' => 31,
                'tax_amount' => 1368.00,
                'renewal_on' => '2026-12-18'
            ]
        );
        RoutePlannerWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Route Planner Wholesale party 1 · Minh Chen Cleardock · Cleardock'],
            [
                'account_name' => 'Route Planner Wholesale party 1 · Minh Chen Cleardock · Cleardock',
                'contact_name' => 'Minh Chen Cleardock',
                'location_name' => 'Minh Chen Cleardock',
                'window_start' => '2026-12-15 08:15:00',
                'window_end' => '2026-12-15 08:15:00',
                'sequence_no' => 16
            ]
        );
        RoutePlannerWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Route Planner Wholesale party 2 · Aya Wong Cleardock · Cleardock'],
            [
                'account_name' => 'Route Planner Wholesale party 2 · Aya Wong Cleardock · Cleardock',
                'contact_name' => 'Aya Wong Cleardock',
                'location_name' => 'Aya Wong Cleardock',
                'window_start' => '2026-12-16 09:15:00',
                'window_end' => '2026-12-16 09:15:00',
                'sequence_no' => 21
            ]
        );
        RoutePlannerWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Route Planner Wholesale party 3 · Wei Chen Cleardock · Cleardock'],
            [
                'account_name' => 'Route Planner Wholesale party 3 · Wei Chen Cleardock · Cleardock',
                'contact_name' => 'Wei Chen Cleardock',
                'location_name' => 'Wei Chen Cleardock',
                'window_start' => '2026-12-17 10:15:00',
                'window_end' => '2026-12-17 10:15:00',
                'sequence_no' => 26
            ]
        );
        RoutePlannerWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Route Planner Wholesale party 4 · Haruto Wong Cleardock · Cleardock'],
            [
                'account_name' => 'Route Planner Wholesale party 4 · Haruto Wong Cleardock · Cleardock',
                'contact_name' => 'Haruto Wong Cleardock',
                'location_name' => 'Haruto Wong Cleardock',
                'window_start' => '2026-12-18 11:15:00',
                'window_end' => '2026-12-18 11:15:00',
                'sequence_no' => 31
            ]
        );
        RoutePlannerWholesaleCash::query()->updateOrCreate(
            ['reference_code' => 'Route Planner Wholesale cash 1 · Linh Chen Cleardock · Cleardock'],
            [
                'reference_code' => 'Route Planner Wholesale cash 1 · Linh Chen Cleardock · Cleardock',
                'chase_on' => '2026-12-15',
                'approved_flag' => true,
                'money_note' => 'Route Planner Wholesale cash 1 · Linh Chen Cleardock · Cleardock is a wholesale row for Cleardock in Bangkok, Thailand. The amount on this row is 1318.00 THB. It belongs on the Money · Cleardock book and is not reused by another application.',
                'issued_on' => '2026-12-15',
                'money_state' => 'draft'
            ]
        );
        RoutePlannerWholesaleCash::query()->updateOrCreate(
            ['reference_code' => 'Route Planner Wholesale cash 2 · Jiwoo Wong Cleardock · Cleardock'],
            [
                'reference_code' => 'Route Planner Wholesale cash 2 · Jiwoo Wong Cleardock · Cleardock',
                'chase_on' => '2026-12-16',
                'approved_flag' => false,
                'money_note' => 'Route Planner Wholesale cash 2 · Jiwoo Wong Cleardock · Cleardock is a wholesale row for Cleardock in Bangkok, Thailand. The amount on this row is 1342.00 THB. It belongs on the Money · Cleardock book and is not reused by another application.',
                'issued_on' => '2026-12-16',
                'money_state' => 'sent'
            ]
        );
        RoutePlannerWholesaleCash::query()->updateOrCreate(
            ['reference_code' => 'Route Planner Wholesale cash 3 · An Chen Cleardock · Cleardock'],
            [
                'reference_code' => 'Route Planner Wholesale cash 3 · An Chen Cleardock · Cleardock',
                'chase_on' => '2026-12-17',
                'approved_flag' => true,
                'money_note' => 'Route Planner Wholesale cash 3 · An Chen Cleardock · Cleardock is a wholesale row for Cleardock in Bangkok, Thailand. The amount on this row is 1366.00 THB. It belongs on the Money · Cleardock book and is not reused by another application.',
                'issued_on' => '2026-12-17',
                'money_state' => 'partial'
            ]
        );
        RoutePlannerWholesaleCash::query()->updateOrCreate(
            ['reference_code' => 'Route Planner Wholesale cash 4 · Riku Wong Cleardock · Cleardock'],
            [
                'reference_code' => 'Route Planner Wholesale cash 4 · Riku Wong Cleardock · Cleardock',
                'chase_on' => '2026-12-18',
                'approved_flag' => false,
                'money_note' => 'Route Planner Wholesale cash 4 · Riku Wong Cleardock · Cleardock is a wholesale row for Cleardock in Bangkok, Thailand. The amount on this row is 1390.00 THB. It belongs on the Money · Cleardock book and is not reused by another application.',
                'issued_on' => '2026-12-18',
                'money_state' => 'paid'
            ]
        );
        RoutePlannerWholesaleCrew::query()->updateOrCreate(
            ['phone_no' => 'Route Planner Wholesale crew 1 · Hana Chen Cleardock · Cleardock'],
            [
                'phone_no' => 'Route Planner Wholesale crew 1 · Hana Chen Cleardock · Cleardock',
                'hired_on' => '2026-12-15',
                'station_name' => 'Hana Chen Cleardock',
                'emergency_name' => 'Hana Chen Cleardock',
                'language_name' => 'Hana Chen Cleardock',
                'hourly_rate' => 1329.00
            ]
        );
        RoutePlannerWholesaleCrew::query()->updateOrCreate(
            ['phone_no' => 'Route Planner Wholesale crew 2 · Kenji Wong Cleardock · Cleardock'],
            [
                'phone_no' => 'Route Planner Wholesale crew 2 · Kenji Wong Cleardock · Cleardock',
                'hired_on' => '2026-12-16',
                'station_name' => 'Kenji Wong Cleardock',
                'emergency_name' => 'Kenji Wong Cleardock',
                'language_name' => 'Kenji Wong Cleardock',
                'hourly_rate' => 1353.00
            ]
        );
        RoutePlannerWholesaleCrew::query()->updateOrCreate(
            ['phone_no' => 'Route Planner Wholesale crew 3 · Mei Chen Cleardock · Cleardock'],
            [
                'phone_no' => 'Route Planner Wholesale crew 3 · Mei Chen Cleardock · Cleardock',
                'hired_on' => '2026-12-17',
                'station_name' => 'Mei Chen Cleardock',
                'emergency_name' => 'Mei Chen Cleardock',
                'language_name' => 'Mei Chen Cleardock',
                'hourly_rate' => 1377.00
            ]
        );
        RoutePlannerWholesaleCrew::query()->updateOrCreate(
            ['phone_no' => 'Route Planner Wholesale crew 4 · Sora Wong Cleardock · Cleardock'],
            [
                'phone_no' => 'Route Planner Wholesale crew 4 · Sora Wong Cleardock · Cleardock',
                'hired_on' => '2026-12-18',
                'station_name' => 'Sora Wong Cleardock',
                'emergency_name' => 'Sora Wong Cleardock',
                'language_name' => 'Sora Wong Cleardock',
                'hourly_rate' => 1401.00
            ]
        );
        RoutePlannerWholesaleSupply::query()->updateOrCreate(
            ['contact_name' => 'Route Planner Wholesale supply 1 · Minh Chen Cleardock · Cleardock'],
            [
                'contact_name' => 'Route Planner Wholesale supply 1 · Minh Chen Cleardock · Cleardock',
                'quality_ok' => true,
                'warehouse_name' => 'Minh Chen Cleardock',
                'pack_qty' => 16,
                'last_cost' => 1340.00,
                'preferred' => true
            ]
        );
        RoutePlannerWholesaleSupply::query()->updateOrCreate(
            ['contact_name' => 'Route Planner Wholesale supply 2 · Aya Wong Cleardock · Cleardock'],
            [
                'contact_name' => 'Route Planner Wholesale supply 2 · Aya Wong Cleardock · Cleardock',
                'quality_ok' => false,
                'warehouse_name' => 'Aya Wong Cleardock',
                'pack_qty' => 21,
                'last_cost' => 1364.00,
                'preferred' => false
            ]
        );
        RoutePlannerWholesaleSupply::query()->updateOrCreate(
            ['contact_name' => 'Route Planner Wholesale supply 3 · Wei Chen Cleardock · Cleardock'],
            [
                'contact_name' => 'Route Planner Wholesale supply 3 · Wei Chen Cleardock · Cleardock',
                'quality_ok' => true,
                'warehouse_name' => 'Wei Chen Cleardock',
                'pack_qty' => 26,
                'last_cost' => 1388.00,
                'preferred' => true
            ]
        );
        RoutePlannerWholesaleSupply::query()->updateOrCreate(
            ['contact_name' => 'Route Planner Wholesale supply 4 · Haruto Wong Cleardock · Cleardock'],
            [
                'contact_name' => 'Route Planner Wholesale supply 4 · Haruto Wong Cleardock · Cleardock',
                'quality_ok' => false,
                'warehouse_name' => 'Haruto Wong Cleardock',
                'pack_qty' => 31,
                'last_cost' => 1412.00,
                'preferred' => false
            ]
        );
        RoutePlannerWholesaleDiary::query()->updateOrCreate(
            ['owner_name' => 'Route Planner Wholesale diary 1 · Linh Chen Cleardock · Cleardock'],
            [
                'owner_name' => 'Route Planner Wholesale diary 1 · Linh Chen Cleardock · Cleardock',
                'follow_up_on' => '2026-12-15',
                'closed_flag' => true,
                'entry_body' => 'Route Planner Wholesale diary 1 · Linh Chen Cleardock · Cleardock is a wholesale row for Cleardock in Bangkok, Thailand. The amount on this row is 1351.00 THB. It belongs on the Diary · Cleardock book and is not reused by another application.',
                'attachment_ref' => 'Bangkok File reference 1',
                'next_step' => 'Bangkok Next step 1'
            ]
        );
        RoutePlannerWholesaleDiary::query()->updateOrCreate(
            ['owner_name' => 'Route Planner Wholesale diary 2 · Jiwoo Wong Cleardock · Cleardock'],
            [
                'owner_name' => 'Route Planner Wholesale diary 2 · Jiwoo Wong Cleardock · Cleardock',
                'follow_up_on' => '2026-12-16',
                'closed_flag' => false,
                'entry_body' => 'Route Planner Wholesale diary 2 · Jiwoo Wong Cleardock · Cleardock is a wholesale row for Cleardock in Bangkok, Thailand. The amount on this row is 1375.00 THB. It belongs on the Diary · Cleardock book and is not reused by another application.',
                'attachment_ref' => 'Bangkok File reference 2',
                'next_step' => 'Bangkok Next step 2'
            ]
        );
        RoutePlannerWholesaleDiary::query()->updateOrCreate(
            ['owner_name' => 'Route Planner Wholesale diary 3 · An Chen Cleardock · Cleardock'],
            [
                'owner_name' => 'Route Planner Wholesale diary 3 · An Chen Cleardock · Cleardock',
                'follow_up_on' => '2026-12-17',
                'closed_flag' => true,
                'entry_body' => 'Route Planner Wholesale diary 3 · An Chen Cleardock · Cleardock is a wholesale row for Cleardock in Bangkok, Thailand. The amount on this row is 1399.00 THB. It belongs on the Diary · Cleardock book and is not reused by another application.',
                'attachment_ref' => 'Bangkok File reference 3',
                'next_step' => 'Bangkok Next step 3'
            ]
        );
        RoutePlannerWholesaleDiary::query()->updateOrCreate(
            ['owner_name' => 'Route Planner Wholesale diary 4 · Riku Wong Cleardock · Cleardock'],
            [
                'owner_name' => 'Route Planner Wholesale diary 4 · Riku Wong Cleardock · Cleardock',
                'follow_up_on' => '2026-12-18',
                'closed_flag' => false,
                'entry_body' => 'Route Planner Wholesale diary 4 · Riku Wong Cleardock · Cleardock is a wholesale row for Cleardock in Bangkok, Thailand. The amount on this row is 1423.00 THB. It belongs on the Diary · Cleardock book and is not reused by another application.',
                'attachment_ref' => 'Bangkok File reference 4',
                'next_step' => 'Bangkok Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'route-planner-wholesale-open'],
            [
                'title' => 'How Cleardock opens Route Planner Wholesale',
                'excerpt' => 'Cleardock in Bangkok: For wholesale in Bangkok, Cleardock uses Route Planner Wholesale instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Cleardock in Bangkok runs Route Planner Wholesale from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'route-planner-wholesale-monday'],
            [
                'title' => 'Route Planner Wholesale Monday checklist',
                'category' => 'wholesale',
                'body' => 'Open Route Planner Wholesale, then Money · Cleardock, then Diary · Cleardock. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
