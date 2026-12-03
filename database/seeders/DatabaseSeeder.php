<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SupplierManagerManufacturingRecord;
use App\Models\SupplierManagerManufacturingParty;
use App\Models\SupplierManagerManufacturingCash;
use App\Models\SupplierManagerManufacturingCrew;
use App\Models\SupplierManagerManufacturingSupply;
use App\Models\SupplierManagerManufacturingDiary;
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
                'name' => 'Velvethouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+96600000164',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@supplier-manager-manufacturing.test'],
            [
                'name' => 'Omar Hassan Velvethouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+966000001641',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@supplier-manager-manufacturing.test'],
            [
                'name' => 'Layla Aziz Velvethouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+966000001642',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Velvethouse',
            'legal_name' => 'Velvethouse Supplier Manager Manufacturing',
            'tagline' => 'Supplier Manager Manufacturing in Riyadh',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Saudi Arabia',
            'city' => 'Riyadh',
            'currency' => 'SAR',
            'address' => '264 King Fahd Road, Riyadh, Saudi Arabia',
            'timezone' => 'Asia/Riyadh',
            'locale' => 'ar_SA',
            'company_phone' => '+96600000164',
            'company_email' => 'hello@supplier-manager-manufacturing.test',
            'whatsapp' => '96600000164',
            'service_area' => 'Riyadh, Saudi Arabia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'VELV-0164',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SupplierManagerManufacturingRecord::query()->updateOrCreate(
            ['work_order_no' => 'Supplier Manager Manufacturing record 1 · Omar Hassan Velvethouse · Velvethouse'],
            [
                'work_order_no' => 'Supplier Manager Manufacturing record 1 · Omar Hassan Velvethouse · Velvethouse',
                'batch_code' => 'Riyadh Batch 1',
                'qty_good' => 76,
                'unit_cost' => 3156.00,
                'approved_flag' => true,
                'renewal_on' => '2026-12-03'
            ]
        );
        SupplierManagerManufacturingRecord::query()->updateOrCreate(
            ['work_order_no' => 'Supplier Manager Manufacturing record 2 · Layla Aziz Velvethouse · Velvethouse'],
            [
                'work_order_no' => 'Supplier Manager Manufacturing record 2 · Layla Aziz Velvethouse · Velvethouse',
                'batch_code' => 'Riyadh Batch 2',
                'qty_good' => 81,
                'unit_cost' => 3180.00,
                'approved_flag' => false,
                'renewal_on' => '2026-12-04'
            ]
        );
        SupplierManagerManufacturingRecord::query()->updateOrCreate(
            ['work_order_no' => 'Supplier Manager Manufacturing record 3 · Hassan Hassan Velvethouse · Velvethouse'],
            [
                'work_order_no' => 'Supplier Manager Manufacturing record 3 · Hassan Hassan Velvethouse · Velvethouse',
                'batch_code' => 'Riyadh Batch 3',
                'qty_good' => 86,
                'unit_cost' => 3204.00,
                'approved_flag' => true,
                'renewal_on' => '2026-12-05'
            ]
        );
        SupplierManagerManufacturingRecord::query()->updateOrCreate(
            ['work_order_no' => 'Supplier Manager Manufacturing record 4 · Yara Aziz Velvethouse · Velvethouse'],
            [
                'work_order_no' => 'Supplier Manager Manufacturing record 4 · Yara Aziz Velvethouse · Velvethouse',
                'batch_code' => 'Riyadh Batch 4',
                'qty_good' => 91,
                'unit_cost' => 3228.00,
                'approved_flag' => false,
                'renewal_on' => '2026-12-06'
            ]
        );
        SupplierManagerManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Supplier Manager Manufacturing party 1 · Karim Hassan Velvethouse · Velvethouse'],
            [
                'account_name' => 'Supplier Manager Manufacturing party 1 · Karim Hassan Velvethouse · Velvethouse',
                'contact_name' => 'Karim Hassan Velvethouse',
                'city_name' => 'Karim Hassan Velvethouse',
                'credit_ok' => true,
                'channel_name' => 'Karim Hassan Velvethouse',
                'sequence_no' => 76
            ]
        );
        SupplierManagerManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Supplier Manager Manufacturing party 2 · Hiba Aziz Velvethouse · Velvethouse'],
            [
                'account_name' => 'Supplier Manager Manufacturing party 2 · Hiba Aziz Velvethouse · Velvethouse',
                'contact_name' => 'Hiba Aziz Velvethouse',
                'city_name' => 'Hiba Aziz Velvethouse',
                'credit_ok' => false,
                'channel_name' => 'Hiba Aziz Velvethouse',
                'sequence_no' => 81
            ]
        );
        SupplierManagerManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Supplier Manager Manufacturing party 3 · Samir Hassan Velvethouse · Velvethouse'],
            [
                'account_name' => 'Supplier Manager Manufacturing party 3 · Samir Hassan Velvethouse · Velvethouse',
                'contact_name' => 'Samir Hassan Velvethouse',
                'city_name' => 'Samir Hassan Velvethouse',
                'credit_ok' => true,
                'channel_name' => 'Samir Hassan Velvethouse',
                'sequence_no' => 86
            ]
        );
        SupplierManagerManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Supplier Manager Manufacturing party 4 · Dina Aziz Velvethouse · Velvethouse'],
            [
                'account_name' => 'Supplier Manager Manufacturing party 4 · Dina Aziz Velvethouse · Velvethouse',
                'contact_name' => 'Dina Aziz Velvethouse',
                'city_name' => 'Dina Aziz Velvethouse',
                'credit_ok' => false,
                'channel_name' => 'Dina Aziz Velvethouse',
                'sequence_no' => 91
            ]
        );
        SupplierManagerManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Supplier Manager Manufacturing cash 1 · Rashid Hassan Velvethouse · Velvethouse'],
            [
                'payer_name' => 'Supplier Manager Manufacturing cash 1 · Rashid Hassan Velvethouse · Velvethouse',
                'issued_on' => '2026-12-03',
                'due_on' => '2026-12-03',
                'net_amount' => 3178.00,
                'money_state' => 'draft',
                'currency_code' => 'Riyadh Currency 1'
            ]
        );
        SupplierManagerManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Supplier Manager Manufacturing cash 2 · Salma Aziz Velvethouse · Velvethouse'],
            [
                'payer_name' => 'Supplier Manager Manufacturing cash 2 · Salma Aziz Velvethouse · Velvethouse',
                'issued_on' => '2026-12-04',
                'due_on' => '2026-12-04',
                'net_amount' => 3202.00,
                'money_state' => 'sent',
                'currency_code' => 'Riyadh Currency 2'
            ]
        );
        SupplierManagerManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Supplier Manager Manufacturing cash 3 · Farid Hassan Velvethouse · Velvethouse'],
            [
                'payer_name' => 'Supplier Manager Manufacturing cash 3 · Farid Hassan Velvethouse · Velvethouse',
                'issued_on' => '2026-12-05',
                'due_on' => '2026-12-05',
                'net_amount' => 3226.00,
                'money_state' => 'partial',
                'currency_code' => 'Riyadh Currency 3'
            ]
        );
        SupplierManagerManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Supplier Manager Manufacturing cash 4 · Amira Aziz Velvethouse · Velvethouse'],
            [
                'payer_name' => 'Supplier Manager Manufacturing cash 4 · Amira Aziz Velvethouse · Velvethouse',
                'issued_on' => '2026-12-06',
                'due_on' => '2026-12-06',
                'net_amount' => 3250.00,
                'money_state' => 'paid',
                'currency_code' => 'Riyadh Currency 4'
            ]
        );
        SupplierManagerManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Supplier Manager Manufacturing crew 1 · Omar Hassan Velvethouse · Velvethouse'],
            [
                'role_title' => 'Supplier Manager Manufacturing crew 1 · Omar Hassan Velvethouse · Velvethouse',
                'shift_name' => 'open',
                'hourly_rate' => 3189.00,
                'active_crew' => true,
                'crew_note' => 'Supplier Manager Manufacturing crew 1 · Omar Hassan Velvethouse · Velvethouse is a manufacturing row for Velvethouse in Riyadh, Saudi Arabia. The amount on this row is 3189.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.',
                'emergency_name' => 'Omar Hassan Velvethouse'
            ]
        );
        SupplierManagerManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Supplier Manager Manufacturing crew 2 · Layla Aziz Velvethouse · Velvethouse'],
            [
                'role_title' => 'Supplier Manager Manufacturing crew 2 · Layla Aziz Velvethouse · Velvethouse',
                'shift_name' => 'mid',
                'hourly_rate' => 3213.00,
                'active_crew' => false,
                'crew_note' => 'Supplier Manager Manufacturing crew 2 · Layla Aziz Velvethouse · Velvethouse is a manufacturing row for Velvethouse in Riyadh, Saudi Arabia. The amount on this row is 3213.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.',
                'emergency_name' => 'Layla Aziz Velvethouse'
            ]
        );
        SupplierManagerManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Supplier Manager Manufacturing crew 3 · Hassan Hassan Velvethouse · Velvethouse'],
            [
                'role_title' => 'Supplier Manager Manufacturing crew 3 · Hassan Hassan Velvethouse · Velvethouse',
                'shift_name' => 'close',
                'hourly_rate' => 3237.00,
                'active_crew' => true,
                'crew_note' => 'Supplier Manager Manufacturing crew 3 · Hassan Hassan Velvethouse · Velvethouse is a manufacturing row for Velvethouse in Riyadh, Saudi Arabia. The amount on this row is 3237.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.',
                'emergency_name' => 'Hassan Hassan Velvethouse'
            ]
        );
        SupplierManagerManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Supplier Manager Manufacturing crew 4 · Yara Aziz Velvethouse · Velvethouse'],
            [
                'role_title' => 'Supplier Manager Manufacturing crew 4 · Yara Aziz Velvethouse · Velvethouse',
                'shift_name' => 'night',
                'hourly_rate' => 3261.00,
                'active_crew' => false,
                'crew_note' => 'Supplier Manager Manufacturing crew 4 · Yara Aziz Velvethouse · Velvethouse is a manufacturing row for Velvethouse in Riyadh, Saudi Arabia. The amount on this row is 3261.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.',
                'emergency_name' => 'Yara Aziz Velvethouse'
            ]
        );
        SupplierManagerManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Supplier Manager Manufacturing supply 1 · Karim Hassan Velvethouse · Velvethouse'],
            [
                'item_name' => 'Supplier Manager Manufacturing supply 1 · Karim Hassan Velvethouse · Velvethouse',
                'sku_code' => 'Riyadh Supplier SKU 1',
                'last_cost' => 3200.00,
                'next_delivery' => '2026-12-03',
                'quality_ok' => true,
                'supply_note' => 'Supplier Manager Manufacturing supply 1 · Karim Hassan Velvethouse · Velvethouse is a manufacturing row for Velvethouse in Riyadh, Saudi Arabia. The amount on this row is 3200.00 SAR. It belongs on the Suppliers · Supplier Manager Manufacturing book and is not reused by another application.'
            ]
        );
        SupplierManagerManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Supplier Manager Manufacturing supply 2 · Hiba Aziz Velvethouse · Velvethouse'],
            [
                'item_name' => 'Supplier Manager Manufacturing supply 2 · Hiba Aziz Velvethouse · Velvethouse',
                'sku_code' => 'Riyadh Supplier SKU 2',
                'last_cost' => 3224.00,
                'next_delivery' => '2026-12-04',
                'quality_ok' => false,
                'supply_note' => 'Supplier Manager Manufacturing supply 2 · Hiba Aziz Velvethouse · Velvethouse is a manufacturing row for Velvethouse in Riyadh, Saudi Arabia. The amount on this row is 3224.00 SAR. It belongs on the Suppliers · Supplier Manager Manufacturing book and is not reused by another application.'
            ]
        );
        SupplierManagerManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Supplier Manager Manufacturing supply 3 · Samir Hassan Velvethouse · Velvethouse'],
            [
                'item_name' => 'Supplier Manager Manufacturing supply 3 · Samir Hassan Velvethouse · Velvethouse',
                'sku_code' => 'Riyadh Supplier SKU 3',
                'last_cost' => 3248.00,
                'next_delivery' => '2026-12-05',
                'quality_ok' => true,
                'supply_note' => 'Supplier Manager Manufacturing supply 3 · Samir Hassan Velvethouse · Velvethouse is a manufacturing row for Velvethouse in Riyadh, Saudi Arabia. The amount on this row is 3248.00 SAR. It belongs on the Suppliers · Supplier Manager Manufacturing book and is not reused by another application.'
            ]
        );
        SupplierManagerManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Supplier Manager Manufacturing supply 4 · Dina Aziz Velvethouse · Velvethouse'],
            [
                'item_name' => 'Supplier Manager Manufacturing supply 4 · Dina Aziz Velvethouse · Velvethouse',
                'sku_code' => 'Riyadh Supplier SKU 4',
                'last_cost' => 3272.00,
                'next_delivery' => '2026-12-06',
                'quality_ok' => false,
                'supply_note' => 'Supplier Manager Manufacturing supply 4 · Dina Aziz Velvethouse · Velvethouse is a manufacturing row for Velvethouse in Riyadh, Saudi Arabia. The amount on this row is 3272.00 SAR. It belongs on the Suppliers · Supplier Manager Manufacturing book and is not reused by another application.'
            ]
        );
        SupplierManagerManufacturingDiary::query()->updateOrCreate(
            ['witness_name' => 'Supplier Manager Manufacturing diary 1 · Rashid Hassan Velvethouse · Velvethouse'],
            [
                'witness_name' => 'Supplier Manager Manufacturing diary 1 · Rashid Hassan Velvethouse · Velvethouse',
                'cost_impact' => 3211.00,
                'happened_on' => '2026-12-03',
                'happened_at' => '2026-12-03 08:15:00',
                'follow_up_on' => '2026-12-03',
                'entry_body' => 'Supplier Manager Manufacturing diary 1 · Rashid Hassan Velvethouse · Velvethouse is a manufacturing row for Velvethouse in Riyadh, Saudi Arabia. The amount on this row is 3211.00 SAR. It belongs on the Diary · Velvethouse book and is not reused by another application.'
            ]
        );
        SupplierManagerManufacturingDiary::query()->updateOrCreate(
            ['witness_name' => 'Supplier Manager Manufacturing diary 2 · Salma Aziz Velvethouse · Velvethouse'],
            [
                'witness_name' => 'Supplier Manager Manufacturing diary 2 · Salma Aziz Velvethouse · Velvethouse',
                'cost_impact' => 3235.00,
                'happened_on' => '2026-12-04',
                'happened_at' => '2026-12-04 09:15:00',
                'follow_up_on' => '2026-12-04',
                'entry_body' => 'Supplier Manager Manufacturing diary 2 · Salma Aziz Velvethouse · Velvethouse is a manufacturing row for Velvethouse in Riyadh, Saudi Arabia. The amount on this row is 3235.00 SAR. It belongs on the Diary · Velvethouse book and is not reused by another application.'
            ]
        );
        SupplierManagerManufacturingDiary::query()->updateOrCreate(
            ['witness_name' => 'Supplier Manager Manufacturing diary 3 · Farid Hassan Velvethouse · Velvethouse'],
            [
                'witness_name' => 'Supplier Manager Manufacturing diary 3 · Farid Hassan Velvethouse · Velvethouse',
                'cost_impact' => 3259.00,
                'happened_on' => '2026-12-05',
                'happened_at' => '2026-12-05 10:15:00',
                'follow_up_on' => '2026-12-05',
                'entry_body' => 'Supplier Manager Manufacturing diary 3 · Farid Hassan Velvethouse · Velvethouse is a manufacturing row for Velvethouse in Riyadh, Saudi Arabia. The amount on this row is 3259.00 SAR. It belongs on the Diary · Velvethouse book and is not reused by another application.'
            ]
        );
        SupplierManagerManufacturingDiary::query()->updateOrCreate(
            ['witness_name' => 'Supplier Manager Manufacturing diary 4 · Amira Aziz Velvethouse · Velvethouse'],
            [
                'witness_name' => 'Supplier Manager Manufacturing diary 4 · Amira Aziz Velvethouse · Velvethouse',
                'cost_impact' => 3283.00,
                'happened_on' => '2026-12-06',
                'happened_at' => '2026-12-06 11:15:00',
                'follow_up_on' => '2026-12-06',
                'entry_body' => 'Supplier Manager Manufacturing diary 4 · Amira Aziz Velvethouse · Velvethouse is a manufacturing row for Velvethouse in Riyadh, Saudi Arabia. The amount on this row is 3283.00 SAR. It belongs on the Diary · Velvethouse book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'supplier-manager-manufacturing-open'],
            [
                'title' => 'How Velvethouse opens Supplier Manager Manufacturing',
                'excerpt' => 'Supplier Manager Manufacturing at Velvethouse is how a Riyadh plant opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Velvethouse in Riyadh runs Supplier Manager Manufacturing from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'supplier-manager-manufacturing-monday'],
            [
                'title' => 'Supplier Manager Manufacturing Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Supplier Manager Manufacturing, then Money · Velvethouse, then Diary · Velvethouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
