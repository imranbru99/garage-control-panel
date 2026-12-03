<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\GarageControlPanelRecord;
use App\Models\GarageControlPanelParty;
use App\Models\GarageControlPanelCash;
use App\Models\GarageControlPanelCrew;
use App\Models\GarageControlPanelSupply;
use App\Models\GarageControlPanelDiary;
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
                'name' => 'Fieldbarn Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4700000758',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@garage-control-panel.test'],
            [
                'name' => 'Elena Lind Fieldbarn',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+47000007581',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@garage-control-panel.test'],
            [
                'name' => 'Jonas Keller Fieldbarn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+47000007582',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fieldbarn',
            'legal_name' => 'Fieldbarn Garage Control Panel',
            'tagline' => 'Garage Control Panel in Oslo',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Norway',
            'city' => 'Oslo',
            'currency' => 'NOK',
            'address' => '858 Karl Johans gate, Oslo, Norway',
            'timezone' => 'Europe/Oslo',
            'locale' => 'nb_NO',
            'company_phone' => '+4700000758',
            'company_email' => 'hello@garage-control-panel.test',
            'whatsapp' => '4700000758',
            'service_area' => 'Oslo, Norway',
            'tax_name' => 'MVA',
            'tax_rate' => '25',
            'invoice_prefix' => 'FIEL-0758',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                GarageControlPanelRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Control Panel record 1 · Elena Lind Fieldbarn · Fieldbarn'],
            [
                'job_card' => 'Garage Control Panel record 1 · Elena Lind Fieldbarn · Fieldbarn',
                'plate_no' => 'Oslo Plate 1',
                'due_on' => '2026-12-03',
                'quantity_count' => 40,
                'window_start' => '2026-12-03 08:15:00',
                'external_ref' => 'Oslo External reference 1'
            ]
        );
        GarageControlPanelRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Control Panel record 2 · Jonas Keller Fieldbarn · Fieldbarn'],
            [
                'job_card' => 'Garage Control Panel record 2 · Jonas Keller Fieldbarn · Fieldbarn',
                'plate_no' => 'Oslo Plate 2',
                'due_on' => '2026-12-04',
                'quantity_count' => 45,
                'window_start' => '2026-12-04 09:15:00',
                'external_ref' => 'Oslo External reference 2'
            ]
        );
        GarageControlPanelRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Control Panel record 3 · Ines Lind Fieldbarn · Fieldbarn'],
            [
                'job_card' => 'Garage Control Panel record 3 · Ines Lind Fieldbarn · Fieldbarn',
                'plate_no' => 'Oslo Plate 3',
                'due_on' => '2026-12-05',
                'quantity_count' => 50,
                'window_start' => '2026-12-05 10:15:00',
                'external_ref' => 'Oslo External reference 3'
            ]
        );
        GarageControlPanelRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Control Panel record 4 · Hugo Keller Fieldbarn · Fieldbarn'],
            [
                'job_card' => 'Garage Control Panel record 4 · Hugo Keller Fieldbarn · Fieldbarn',
                'plate_no' => 'Oslo Plate 4',
                'due_on' => '2026-12-06',
                'quantity_count' => 55,
                'window_start' => '2026-12-06 11:15:00',
                'external_ref' => 'Oslo External reference 4'
            ]
        );
        GarageControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Garage Control Panel party 1 · Greta Lind Fieldbarn · Fieldbarn'],
            [
                'account_name' => 'Garage Control Panel party 1 · Greta Lind Fieldbarn · Fieldbarn',
                'contact_name' => 'Greta Lind Fieldbarn',
                'due_on' => '2026-12-03',
                'handler_name' => 'Greta Lind Fieldbarn',
                'external_ref' => 'Oslo External reference 1',
                'condition_note' => 'Garage Control Panel party 1 · Greta Lind Fieldbarn · Fieldbarn is a automotive row for Fieldbarn in Oslo, Norway. The amount on this row is 53.00 NOK. It belongs on the Accounts · Garage Control Panel book and is not reused by another application.'
            ]
        );
        GarageControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Garage Control Panel party 2 · Luca Keller Fieldbarn · Fieldbarn'],
            [
                'account_name' => 'Garage Control Panel party 2 · Luca Keller Fieldbarn · Fieldbarn',
                'contact_name' => 'Luca Keller Fieldbarn',
                'due_on' => '2026-12-04',
                'handler_name' => 'Luca Keller Fieldbarn',
                'external_ref' => 'Oslo External reference 2',
                'condition_note' => 'Garage Control Panel party 2 · Luca Keller Fieldbarn · Fieldbarn is a automotive row for Fieldbarn in Oslo, Norway. The amount on this row is 77.00 NOK. It belongs on the Accounts · Garage Control Panel book and is not reused by another application.'
            ]
        );
        GarageControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Garage Control Panel party 3 · Freya Lind Fieldbarn · Fieldbarn'],
            [
                'account_name' => 'Garage Control Panel party 3 · Freya Lind Fieldbarn · Fieldbarn',
                'contact_name' => 'Freya Lind Fieldbarn',
                'due_on' => '2026-12-05',
                'handler_name' => 'Freya Lind Fieldbarn',
                'external_ref' => 'Oslo External reference 3',
                'condition_note' => 'Garage Control Panel party 3 · Freya Lind Fieldbarn · Fieldbarn is a automotive row for Fieldbarn in Oslo, Norway. The amount on this row is 101.00 NOK. It belongs on the Accounts · Garage Control Panel book and is not reused by another application.'
            ]
        );
        GarageControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Garage Control Panel party 4 · Mateo Keller Fieldbarn · Fieldbarn'],
            [
                'account_name' => 'Garage Control Panel party 4 · Mateo Keller Fieldbarn · Fieldbarn',
                'contact_name' => 'Mateo Keller Fieldbarn',
                'due_on' => '2026-12-06',
                'handler_name' => 'Mateo Keller Fieldbarn',
                'external_ref' => 'Oslo External reference 4',
                'condition_note' => 'Garage Control Panel party 4 · Mateo Keller Fieldbarn · Fieldbarn is a automotive row for Fieldbarn in Oslo, Norway. The amount on this row is 125.00 NOK. It belongs on the Accounts · Garage Control Panel book and is not reused by another application.'
            ]
        );
        GarageControlPanelCash::query()->updateOrCreate(
            ['currency_code' => 'Garage Control Panel cash 1 · Clara Lind Fieldbarn · Fieldbarn'],
            [
                'currency_code' => 'Garage Control Panel cash 1 · Clara Lind Fieldbarn · Fieldbarn',
                'approved_flag' => true,
                'issued_on' => '2026-12-03',
                'due_on' => '2026-12-03',
                'net_amount' => 64.00,
                'money_state' => 'draft'
            ]
        );
        GarageControlPanelCash::query()->updateOrCreate(
            ['currency_code' => 'Garage Control Panel cash 2 · Soren Keller Fieldbarn · Fieldbarn'],
            [
                'currency_code' => 'Garage Control Panel cash 2 · Soren Keller Fieldbarn · Fieldbarn',
                'approved_flag' => false,
                'issued_on' => '2026-12-04',
                'due_on' => '2026-12-04',
                'net_amount' => 88.00,
                'money_state' => 'sent'
            ]
        );
        GarageControlPanelCash::query()->updateOrCreate(
            ['currency_code' => 'Garage Control Panel cash 3 · Petra Lind Fieldbarn · Fieldbarn'],
            [
                'currency_code' => 'Garage Control Panel cash 3 · Petra Lind Fieldbarn · Fieldbarn',
                'approved_flag' => true,
                'issued_on' => '2026-12-05',
                'due_on' => '2026-12-05',
                'net_amount' => 112.00,
                'money_state' => 'partial'
            ]
        );
        GarageControlPanelCash::query()->updateOrCreate(
            ['currency_code' => 'Garage Control Panel cash 4 · Nolan Keller Fieldbarn · Fieldbarn'],
            [
                'currency_code' => 'Garage Control Panel cash 4 · Nolan Keller Fieldbarn · Fieldbarn',
                'approved_flag' => false,
                'issued_on' => '2026-12-06',
                'due_on' => '2026-12-06',
                'net_amount' => 136.00,
                'money_state' => 'paid'
            ]
        );
        GarageControlPanelCrew::query()->updateOrCreate(
            ['station_name' => 'Garage Control Panel crew 1 · Elena Lind Fieldbarn · Fieldbarn'],
            [
                'station_name' => 'Garage Control Panel crew 1 · Elena Lind Fieldbarn · Fieldbarn',
                'emergency_name' => 'Elena Lind Fieldbarn',
                'language_name' => 'Elena Lind Fieldbarn',
                'shift_name' => 'open',
                'hourly_rate' => 75.00,
                'hired_on' => '2026-12-03'
            ]
        );
        GarageControlPanelCrew::query()->updateOrCreate(
            ['station_name' => 'Garage Control Panel crew 2 · Jonas Keller Fieldbarn · Fieldbarn'],
            [
                'station_name' => 'Garage Control Panel crew 2 · Jonas Keller Fieldbarn · Fieldbarn',
                'emergency_name' => 'Jonas Keller Fieldbarn',
                'language_name' => 'Jonas Keller Fieldbarn',
                'shift_name' => 'mid',
                'hourly_rate' => 99.00,
                'hired_on' => '2026-12-04'
            ]
        );
        GarageControlPanelCrew::query()->updateOrCreate(
            ['station_name' => 'Garage Control Panel crew 3 · Ines Lind Fieldbarn · Fieldbarn'],
            [
                'station_name' => 'Garage Control Panel crew 3 · Ines Lind Fieldbarn · Fieldbarn',
                'emergency_name' => 'Ines Lind Fieldbarn',
                'language_name' => 'Ines Lind Fieldbarn',
                'shift_name' => 'close',
                'hourly_rate' => 123.00,
                'hired_on' => '2026-12-05'
            ]
        );
        GarageControlPanelCrew::query()->updateOrCreate(
            ['station_name' => 'Garage Control Panel crew 4 · Hugo Keller Fieldbarn · Fieldbarn'],
            [
                'station_name' => 'Garage Control Panel crew 4 · Hugo Keller Fieldbarn · Fieldbarn',
                'emergency_name' => 'Hugo Keller Fieldbarn',
                'language_name' => 'Hugo Keller Fieldbarn',
                'shift_name' => 'night',
                'hourly_rate' => 147.00,
                'hired_on' => '2026-12-06'
            ]
        );
        GarageControlPanelSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Control Panel supply 1 · Greta Lind Fieldbarn · Fieldbarn'],
            [
                'sku_code' => 'Garage Control Panel supply 1 · Greta Lind Fieldbarn · Fieldbarn',
                'pack_qty' => 40,
                'preferred' => true,
                'contact_name' => 'Greta Lind Fieldbarn',
                'quality_ok' => true,
                'warehouse_name' => 'Greta Lind Fieldbarn'
            ]
        );
        GarageControlPanelSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Control Panel supply 2 · Luca Keller Fieldbarn · Fieldbarn'],
            [
                'sku_code' => 'Garage Control Panel supply 2 · Luca Keller Fieldbarn · Fieldbarn',
                'pack_qty' => 45,
                'preferred' => false,
                'contact_name' => 'Luca Keller Fieldbarn',
                'quality_ok' => false,
                'warehouse_name' => 'Luca Keller Fieldbarn'
            ]
        );
        GarageControlPanelSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Control Panel supply 3 · Freya Lind Fieldbarn · Fieldbarn'],
            [
                'sku_code' => 'Garage Control Panel supply 3 · Freya Lind Fieldbarn · Fieldbarn',
                'pack_qty' => 50,
                'preferred' => true,
                'contact_name' => 'Freya Lind Fieldbarn',
                'quality_ok' => true,
                'warehouse_name' => 'Freya Lind Fieldbarn'
            ]
        );
        GarageControlPanelSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Control Panel supply 4 · Mateo Keller Fieldbarn · Fieldbarn'],
            [
                'sku_code' => 'Garage Control Panel supply 4 · Mateo Keller Fieldbarn · Fieldbarn',
                'pack_qty' => 55,
                'preferred' => false,
                'contact_name' => 'Mateo Keller Fieldbarn',
                'quality_ok' => false,
                'warehouse_name' => 'Mateo Keller Fieldbarn'
            ]
        );
        GarageControlPanelDiary::query()->updateOrCreate(
            ['location_name' => 'Garage Control Panel diary 1 · Clara Lind Fieldbarn · Fieldbarn'],
            [
                'location_name' => 'Garage Control Panel diary 1 · Clara Lind Fieldbarn · Fieldbarn',
                'follow_up_on' => '2026-12-03',
                'closed_flag' => true,
                'witness_name' => 'Clara Lind Fieldbarn',
                'minutes_spent' => 40,
                'happened_at' => '2026-12-03 08:15:00'
            ]
        );
        GarageControlPanelDiary::query()->updateOrCreate(
            ['location_name' => 'Garage Control Panel diary 2 · Soren Keller Fieldbarn · Fieldbarn'],
            [
                'location_name' => 'Garage Control Panel diary 2 · Soren Keller Fieldbarn · Fieldbarn',
                'follow_up_on' => '2026-12-04',
                'closed_flag' => false,
                'witness_name' => 'Soren Keller Fieldbarn',
                'minutes_spent' => 45,
                'happened_at' => '2026-12-04 09:15:00'
            ]
        );
        GarageControlPanelDiary::query()->updateOrCreate(
            ['location_name' => 'Garage Control Panel diary 3 · Petra Lind Fieldbarn · Fieldbarn'],
            [
                'location_name' => 'Garage Control Panel diary 3 · Petra Lind Fieldbarn · Fieldbarn',
                'follow_up_on' => '2026-12-05',
                'closed_flag' => true,
                'witness_name' => 'Petra Lind Fieldbarn',
                'minutes_spent' => 50,
                'happened_at' => '2026-12-05 10:15:00'
            ]
        );
        GarageControlPanelDiary::query()->updateOrCreate(
            ['location_name' => 'Garage Control Panel diary 4 · Nolan Keller Fieldbarn · Fieldbarn'],
            [
                'location_name' => 'Garage Control Panel diary 4 · Nolan Keller Fieldbarn · Fieldbarn',
                'follow_up_on' => '2026-12-06',
                'closed_flag' => false,
                'witness_name' => 'Nolan Keller Fieldbarn',
                'minutes_spent' => 55,
                'happened_at' => '2026-12-06 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'garage-control-panel-open'],
            [
                'title' => 'How Fieldbarn opens Garage Control Panel',
                'excerpt' => 'Oslo is where Fieldbarn put Garage Control Panel. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Fieldbarn in Oslo runs Garage Control Panel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'garage-control-panel-monday'],
            [
                'title' => 'Garage Control Panel Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Garage Control Panel, then Money · Fieldbarn, then Diary · Fieldbarn. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
