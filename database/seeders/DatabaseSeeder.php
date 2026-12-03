<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\EnergyConsumptionTrackerRecord;
use App\Models\EnergyConsumptionTrackerParty;
use App\Models\EnergyConsumptionTrackerCash;
use App\Models\EnergyConsumptionTrackerCrew;
use App\Models\EnergyConsumptionTrackerSupply;
use App\Models\EnergyConsumptionTrackerDiary;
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
                'name' => 'Brightforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4700000206',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@energy-consumption-tracker.test'],
            [
                'name' => 'Elena Rossi Brightforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+47000002061',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@energy-consumption-tracker.test'],
            [
                'name' => 'Jonas Berg Brightforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+47000002062',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brightforge',
            'legal_name' => 'Brightforge Energy Consumption Tracker',
            'tagline' => 'Energy Consumption Tracker in Oslo',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Norway',
            'city' => 'Oslo',
            'currency' => 'NOK',
            'address' => '306 Karl Johans gate, Oslo, Norway',
            'timezone' => 'Europe/Oslo',
            'locale' => 'nb_NO',
            'company_phone' => '+4700000206',
            'company_email' => 'hello@energy-consumption-tracker.test',
            'whatsapp' => '4700000206',
            'service_area' => 'Oslo, Norway',
            'tax_name' => 'MVA',
            'tax_rate' => '25',
            'invoice_prefix' => 'BRIG-0206',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                EnergyConsumptionTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Energy Consumption Tracker record 1 · Elena Rossi Brightforge · Brightforge'],
            [
                'work_order_no' => 'Energy Consumption Tracker record 1 · Elena Rossi Brightforge · Brightforge',
                'batch_code' => 'Oslo Batch 1',
                'qty_good' => 28,
                'owner_name' => 'Elena Rossi Brightforge',
                'tax_amount' => 3954.00,
                'source_name' => 'Elena Rossi Brightforge'
            ]
        );
        EnergyConsumptionTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Energy Consumption Tracker record 2 · Jonas Berg Brightforge · Brightforge'],
            [
                'work_order_no' => 'Energy Consumption Tracker record 2 · Jonas Berg Brightforge · Brightforge',
                'batch_code' => 'Oslo Batch 2',
                'qty_good' => 33,
                'owner_name' => 'Jonas Berg Brightforge',
                'tax_amount' => 3978.00,
                'source_name' => 'Jonas Berg Brightforge'
            ]
        );
        EnergyConsumptionTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Energy Consumption Tracker record 3 · Ines Rossi Brightforge · Brightforge'],
            [
                'work_order_no' => 'Energy Consumption Tracker record 3 · Ines Rossi Brightforge · Brightforge',
                'batch_code' => 'Oslo Batch 3',
                'qty_good' => 38,
                'owner_name' => 'Ines Rossi Brightforge',
                'tax_amount' => 4002.00,
                'source_name' => 'Ines Rossi Brightforge'
            ]
        );
        EnergyConsumptionTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Energy Consumption Tracker record 4 · Hugo Berg Brightforge · Brightforge'],
            [
                'work_order_no' => 'Energy Consumption Tracker record 4 · Hugo Berg Brightforge · Brightforge',
                'batch_code' => 'Oslo Batch 4',
                'qty_good' => 43,
                'owner_name' => 'Hugo Berg Brightforge',
                'tax_amount' => 4026.00,
                'source_name' => 'Hugo Berg Brightforge'
            ]
        );
        EnergyConsumptionTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Energy Consumption Tracker party 1 · Greta Rossi Brightforge · Brightforge'],
            [
                'account_name' => 'Energy Consumption Tracker party 1 · Greta Rossi Brightforge · Brightforge',
                'contact_name' => 'Greta Rossi Brightforge',
                'city_name' => 'Greta Rossi Brightforge',
                'opened_on' => '2026-12-18',
                'tax_amount' => 3965.00,
                'balance_due' => 3965.00
            ]
        );
        EnergyConsumptionTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Energy Consumption Tracker party 2 · Luca Berg Brightforge · Brightforge'],
            [
                'account_name' => 'Energy Consumption Tracker party 2 · Luca Berg Brightforge · Brightforge',
                'contact_name' => 'Luca Berg Brightforge',
                'city_name' => 'Luca Berg Brightforge',
                'opened_on' => '2026-12-19',
                'tax_amount' => 3989.00,
                'balance_due' => 3989.00
            ]
        );
        EnergyConsumptionTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Energy Consumption Tracker party 3 · Freya Rossi Brightforge · Brightforge'],
            [
                'account_name' => 'Energy Consumption Tracker party 3 · Freya Rossi Brightforge · Brightforge',
                'contact_name' => 'Freya Rossi Brightforge',
                'city_name' => 'Freya Rossi Brightforge',
                'opened_on' => '2026-12-20',
                'tax_amount' => 4013.00,
                'balance_due' => 4013.00
            ]
        );
        EnergyConsumptionTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Energy Consumption Tracker party 4 · Mateo Berg Brightforge · Brightforge'],
            [
                'account_name' => 'Energy Consumption Tracker party 4 · Mateo Berg Brightforge · Brightforge',
                'contact_name' => 'Mateo Berg Brightforge',
                'city_name' => 'Mateo Berg Brightforge',
                'opened_on' => '2026-12-21',
                'tax_amount' => 4037.00,
                'balance_due' => 4037.00
            ]
        );
        EnergyConsumptionTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Energy Consumption Tracker cash 1 · Clara Rossi Brightforge · Brightforge'],
            [
                'payer_name' => 'Energy Consumption Tracker cash 1 · Clara Rossi Brightforge · Brightforge',
                'due_on' => '2026-12-18',
                'net_amount' => 3976.00,
                'tax_amount' => 3976.00,
                'reference_code' => 'Oslo Reference 1',
                'money_note' => 'Energy Consumption Tracker cash 1 · Clara Rossi Brightforge · Brightforge is a manufacturing row for Brightforge in Oslo, Norway. The amount on this row is 3976.00 NOK. It belongs on the Money · Brightforge book and is not reused by another application.'
            ]
        );
        EnergyConsumptionTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Energy Consumption Tracker cash 2 · Soren Berg Brightforge · Brightforge'],
            [
                'payer_name' => 'Energy Consumption Tracker cash 2 · Soren Berg Brightforge · Brightforge',
                'due_on' => '2026-12-19',
                'net_amount' => 4000.00,
                'tax_amount' => 4000.00,
                'reference_code' => 'Oslo Reference 2',
                'money_note' => 'Energy Consumption Tracker cash 2 · Soren Berg Brightforge · Brightforge is a manufacturing row for Brightforge in Oslo, Norway. The amount on this row is 4000.00 NOK. It belongs on the Money · Brightforge book and is not reused by another application.'
            ]
        );
        EnergyConsumptionTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Energy Consumption Tracker cash 3 · Petra Rossi Brightforge · Brightforge'],
            [
                'payer_name' => 'Energy Consumption Tracker cash 3 · Petra Rossi Brightforge · Brightforge',
                'due_on' => '2026-12-20',
                'net_amount' => 4024.00,
                'tax_amount' => 4024.00,
                'reference_code' => 'Oslo Reference 3',
                'money_note' => 'Energy Consumption Tracker cash 3 · Petra Rossi Brightforge · Brightforge is a manufacturing row for Brightforge in Oslo, Norway. The amount on this row is 4024.00 NOK. It belongs on the Money · Brightforge book and is not reused by another application.'
            ]
        );
        EnergyConsumptionTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Energy Consumption Tracker cash 4 · Nolan Berg Brightforge · Brightforge'],
            [
                'payer_name' => 'Energy Consumption Tracker cash 4 · Nolan Berg Brightforge · Brightforge',
                'due_on' => '2026-12-21',
                'net_amount' => 4048.00,
                'tax_amount' => 4048.00,
                'reference_code' => 'Oslo Reference 4',
                'money_note' => 'Energy Consumption Tracker cash 4 · Nolan Berg Brightforge · Brightforge is a manufacturing row for Brightforge in Oslo, Norway. The amount on this row is 4048.00 NOK. It belongs on the Money · Brightforge book and is not reused by another application.'
            ]
        );
        EnergyConsumptionTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Energy Consumption Tracker crew 1 · Elena Rossi Brightforge · Brightforge'],
            [
                'role_title' => 'Energy Consumption Tracker crew 1 · Elena Rossi Brightforge · Brightforge',
                'hourly_rate' => 3987.00,
                'phone_no' => 'Oslo Phone 1',
                'overtime_ok' => true,
                'emergency_name' => 'Elena Rossi Brightforge',
                'language_name' => 'Elena Rossi Brightforge'
            ]
        );
        EnergyConsumptionTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Energy Consumption Tracker crew 2 · Jonas Berg Brightforge · Brightforge'],
            [
                'role_title' => 'Energy Consumption Tracker crew 2 · Jonas Berg Brightforge · Brightforge',
                'hourly_rate' => 4011.00,
                'phone_no' => 'Oslo Phone 2',
                'overtime_ok' => false,
                'emergency_name' => 'Jonas Berg Brightforge',
                'language_name' => 'Jonas Berg Brightforge'
            ]
        );
        EnergyConsumptionTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Energy Consumption Tracker crew 3 · Ines Rossi Brightforge · Brightforge'],
            [
                'role_title' => 'Energy Consumption Tracker crew 3 · Ines Rossi Brightforge · Brightforge',
                'hourly_rate' => 4035.00,
                'phone_no' => 'Oslo Phone 3',
                'overtime_ok' => true,
                'emergency_name' => 'Ines Rossi Brightforge',
                'language_name' => 'Ines Rossi Brightforge'
            ]
        );
        EnergyConsumptionTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Energy Consumption Tracker crew 4 · Hugo Berg Brightforge · Brightforge'],
            [
                'role_title' => 'Energy Consumption Tracker crew 4 · Hugo Berg Brightforge · Brightforge',
                'hourly_rate' => 4059.00,
                'phone_no' => 'Oslo Phone 4',
                'overtime_ok' => false,
                'emergency_name' => 'Hugo Berg Brightforge',
                'language_name' => 'Hugo Berg Brightforge'
            ]
        );
        EnergyConsumptionTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Energy Consumption Tracker supply 1 · Greta Rossi Brightforge · Brightforge'],
            [
                'item_name' => 'Energy Consumption Tracker supply 1 · Greta Rossi Brightforge · Brightforge',
                'pack_qty' => 28,
                'next_delivery' => '2026-12-18',
                'preferred' => true,
                'contact_name' => 'Greta Rossi Brightforge',
                'currency_code' => 'Oslo Currency 1'
            ]
        );
        EnergyConsumptionTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Energy Consumption Tracker supply 2 · Luca Berg Brightforge · Brightforge'],
            [
                'item_name' => 'Energy Consumption Tracker supply 2 · Luca Berg Brightforge · Brightforge',
                'pack_qty' => 33,
                'next_delivery' => '2026-12-19',
                'preferred' => false,
                'contact_name' => 'Luca Berg Brightforge',
                'currency_code' => 'Oslo Currency 2'
            ]
        );
        EnergyConsumptionTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Energy Consumption Tracker supply 3 · Freya Rossi Brightforge · Brightforge'],
            [
                'item_name' => 'Energy Consumption Tracker supply 3 · Freya Rossi Brightforge · Brightforge',
                'pack_qty' => 38,
                'next_delivery' => '2026-12-20',
                'preferred' => true,
                'contact_name' => 'Freya Rossi Brightforge',
                'currency_code' => 'Oslo Currency 3'
            ]
        );
        EnergyConsumptionTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Energy Consumption Tracker supply 4 · Mateo Berg Brightforge · Brightforge'],
            [
                'item_name' => 'Energy Consumption Tracker supply 4 · Mateo Berg Brightforge · Brightforge',
                'pack_qty' => 43,
                'next_delivery' => '2026-12-21',
                'preferred' => false,
                'contact_name' => 'Mateo Berg Brightforge',
                'currency_code' => 'Oslo Currency 4'
            ]
        );
        EnergyConsumptionTrackerDiary::query()->updateOrCreate(
            ['owner_name' => 'Energy Consumption Tracker diary 1 · Clara Rossi Brightforge · Brightforge'],
            [
                'owner_name' => 'Energy Consumption Tracker diary 1 · Clara Rossi Brightforge · Brightforge',
                'entry_body' => 'Energy Consumption Tracker diary 1 · Clara Rossi Brightforge · Brightforge is a manufacturing row for Brightforge in Oslo, Norway. The amount on this row is 4009.00 NOK. It belongs on the Diary · Brightforge book and is not reused by another application.',
                'cost_impact' => 4009.00,
                'public_flag' => true,
                'diary_note' => 'Energy Consumption Tracker diary 1 · Clara Rossi Brightforge · Brightforge is a manufacturing row for Brightforge in Oslo, Norway. The amount on this row is 4009.00 NOK. It belongs on the Diary · Brightforge book and is not reused by another application.',
                'happened_on' => '2026-12-18'
            ]
        );
        EnergyConsumptionTrackerDiary::query()->updateOrCreate(
            ['owner_name' => 'Energy Consumption Tracker diary 2 · Soren Berg Brightforge · Brightforge'],
            [
                'owner_name' => 'Energy Consumption Tracker diary 2 · Soren Berg Brightforge · Brightforge',
                'entry_body' => 'Energy Consumption Tracker diary 2 · Soren Berg Brightforge · Brightforge is a manufacturing row for Brightforge in Oslo, Norway. The amount on this row is 4033.00 NOK. It belongs on the Diary · Brightforge book and is not reused by another application.',
                'cost_impact' => 4033.00,
                'public_flag' => false,
                'diary_note' => 'Energy Consumption Tracker diary 2 · Soren Berg Brightforge · Brightforge is a manufacturing row for Brightforge in Oslo, Norway. The amount on this row is 4033.00 NOK. It belongs on the Diary · Brightforge book and is not reused by another application.',
                'happened_on' => '2026-12-19'
            ]
        );
        EnergyConsumptionTrackerDiary::query()->updateOrCreate(
            ['owner_name' => 'Energy Consumption Tracker diary 3 · Petra Rossi Brightforge · Brightforge'],
            [
                'owner_name' => 'Energy Consumption Tracker diary 3 · Petra Rossi Brightforge · Brightforge',
                'entry_body' => 'Energy Consumption Tracker diary 3 · Petra Rossi Brightforge · Brightforge is a manufacturing row for Brightforge in Oslo, Norway. The amount on this row is 4057.00 NOK. It belongs on the Diary · Brightforge book and is not reused by another application.',
                'cost_impact' => 4057.00,
                'public_flag' => true,
                'diary_note' => 'Energy Consumption Tracker diary 3 · Petra Rossi Brightforge · Brightforge is a manufacturing row for Brightforge in Oslo, Norway. The amount on this row is 4057.00 NOK. It belongs on the Diary · Brightforge book and is not reused by another application.',
                'happened_on' => '2026-12-20'
            ]
        );
        EnergyConsumptionTrackerDiary::query()->updateOrCreate(
            ['owner_name' => 'Energy Consumption Tracker diary 4 · Nolan Berg Brightforge · Brightforge'],
            [
                'owner_name' => 'Energy Consumption Tracker diary 4 · Nolan Berg Brightforge · Brightforge',
                'entry_body' => 'Energy Consumption Tracker diary 4 · Nolan Berg Brightforge · Brightforge is a manufacturing row for Brightforge in Oslo, Norway. The amount on this row is 4081.00 NOK. It belongs on the Diary · Brightforge book and is not reused by another application.',
                'cost_impact' => 4081.00,
                'public_flag' => false,
                'diary_note' => 'Energy Consumption Tracker diary 4 · Nolan Berg Brightforge · Brightforge is a manufacturing row for Brightforge in Oslo, Norway. The amount on this row is 4081.00 NOK. It belongs on the Diary · Brightforge book and is not reused by another application.',
                'happened_on' => '2026-12-21'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'energy-consumption-tracker-open'],
            [
                'title' => 'How Brightforge opens Energy Consumption Tracker',
                'excerpt' => 'Oslo is where Brightforge put Energy Consumption Tracker. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Brightforge in Oslo runs Energy Consumption Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'energy-consumption-tracker-monday'],
            [
                'title' => 'Energy Consumption Tracker Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Energy Consumption Tracker, then Money · Brightforge, then Diary · Brightforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
