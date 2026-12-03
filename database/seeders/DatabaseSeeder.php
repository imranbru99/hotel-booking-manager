<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\HotelBookingManagerRecord;
use App\Models\HotelBookingManagerParty;
use App\Models\HotelBookingManagerCash;
use App\Models\HotelBookingManagerCrew;
use App\Models\HotelBookingManagerSupply;
use App\Models\HotelBookingManagerDiary;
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
                'name' => 'Northmill Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6100000551',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@hotel-booking-manager.test'],
            [
                'name' => 'Elena Berg Northmill',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+61000005511',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@hotel-booking-manager.test'],
            [
                'name' => 'Jonas Rossi Northmill',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+61000005512',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Northmill',
            'legal_name' => 'Northmill Hotel Booking Manager',
            'tagline' => 'Hotel Booking Manager in Sydney',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Australia',
            'city' => 'Sydney',
            'currency' => 'AUD',
            'address' => '651 George Street, Sydney, Australia',
            'timezone' => 'Australia/Sydney',
            'locale' => 'en_AU',
            'company_phone' => '+6100000551',
            'company_email' => 'hello@hotel-booking-manager.test',
            'whatsapp' => '6100000551',
            'service_area' => 'Sydney, Australia',
            'tax_name' => 'GST',
            'tax_rate' => '10',
            'invoice_prefix' => 'NORT-0551',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                HotelBookingManagerRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Booking Manager record 1 · Elena Berg Northmill · Northmill'],
            [
                'folio_no' => 'Hotel Booking Manager record 1 · Elena Berg Northmill · Northmill',
                'room_code' => 'Sydney Room 1',
                'checked_in' => true,
                'owner_name' => 'Elena Berg Northmill',
                'quantity_count' => 13,
                'renewal_on' => '2026-12-12'
            ]
        );
        HotelBookingManagerRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Booking Manager record 2 · Jonas Rossi Northmill · Northmill'],
            [
                'folio_no' => 'Hotel Booking Manager record 2 · Jonas Rossi Northmill · Northmill',
                'room_code' => 'Sydney Room 2',
                'checked_in' => false,
                'owner_name' => 'Jonas Rossi Northmill',
                'quantity_count' => 18,
                'renewal_on' => '2026-12-13'
            ]
        );
        HotelBookingManagerRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Booking Manager record 3 · Ines Berg Northmill · Northmill'],
            [
                'folio_no' => 'Hotel Booking Manager record 3 · Ines Berg Northmill · Northmill',
                'room_code' => 'Sydney Room 3',
                'checked_in' => true,
                'owner_name' => 'Ines Berg Northmill',
                'quantity_count' => 23,
                'renewal_on' => '2026-12-14'
            ]
        );
        HotelBookingManagerRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Booking Manager record 4 · Hugo Rossi Northmill · Northmill'],
            [
                'folio_no' => 'Hotel Booking Manager record 4 · Hugo Rossi Northmill · Northmill',
                'room_code' => 'Sydney Room 4',
                'checked_in' => false,
                'owner_name' => 'Hugo Rossi Northmill',
                'quantity_count' => 28,
                'renewal_on' => '2026-12-15'
            ]
        );
        HotelBookingManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Booking Manager party 1 · Greta Berg Northmill · Northmill'],
            [
                'guest_name' => 'Hotel Booking Manager party 1 · Greta Berg Northmill · Northmill',
                'folio_no' => 'Sydney Folio 1',
                'nights' => 13,
                'owner_name' => 'Greta Berg Northmill',
                'priority_band' => 'low',
                'location_name' => 'Greta Berg Northmill'
            ]
        );
        HotelBookingManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Booking Manager party 2 · Luca Rossi Northmill · Northmill'],
            [
                'guest_name' => 'Hotel Booking Manager party 2 · Luca Rossi Northmill · Northmill',
                'folio_no' => 'Sydney Folio 2',
                'nights' => 18,
                'owner_name' => 'Luca Rossi Northmill',
                'priority_band' => 'normal',
                'location_name' => 'Luca Rossi Northmill'
            ]
        );
        HotelBookingManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Booking Manager party 3 · Freya Berg Northmill · Northmill'],
            [
                'guest_name' => 'Hotel Booking Manager party 3 · Freya Berg Northmill · Northmill',
                'folio_no' => 'Sydney Folio 3',
                'nights' => 23,
                'owner_name' => 'Freya Berg Northmill',
                'priority_band' => 'high',
                'location_name' => 'Freya Berg Northmill'
            ]
        );
        HotelBookingManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Booking Manager party 4 · Mateo Rossi Northmill · Northmill'],
            [
                'guest_name' => 'Hotel Booking Manager party 4 · Mateo Rossi Northmill · Northmill',
                'folio_no' => 'Sydney Folio 4',
                'nights' => 28,
                'owner_name' => 'Mateo Rossi Northmill',
                'priority_band' => 'urgent',
                'location_name' => 'Mateo Rossi Northmill'
            ]
        );
        HotelBookingManagerCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Booking Manager cash 1 · Clara Berg Northmill · Northmill'],
            [
                'money_title' => 'Hotel Booking Manager cash 1 · Clara Berg Northmill · Northmill',
                'issued_on' => '2026-12-12',
                'method_name' => 'cash',
                'money_state' => 'draft',
                'receipt_sent' => true,
                'money_note' => 'Hotel Booking Manager cash 1 · Clara Berg Northmill · Northmill is a hospitality row for Northmill in Sydney, Australia. The amount on this row is 931.00 AUD. It belongs on the Money · Northmill book and is not reused by another application.'
            ]
        );
        HotelBookingManagerCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Booking Manager cash 2 · Soren Rossi Northmill · Northmill'],
            [
                'money_title' => 'Hotel Booking Manager cash 2 · Soren Rossi Northmill · Northmill',
                'issued_on' => '2026-12-13',
                'method_name' => 'card',
                'money_state' => 'sent',
                'receipt_sent' => false,
                'money_note' => 'Hotel Booking Manager cash 2 · Soren Rossi Northmill · Northmill is a hospitality row for Northmill in Sydney, Australia. The amount on this row is 955.00 AUD. It belongs on the Money · Northmill book and is not reused by another application.'
            ]
        );
        HotelBookingManagerCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Booking Manager cash 3 · Petra Berg Northmill · Northmill'],
            [
                'money_title' => 'Hotel Booking Manager cash 3 · Petra Berg Northmill · Northmill',
                'issued_on' => '2026-12-14',
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'receipt_sent' => true,
                'money_note' => 'Hotel Booking Manager cash 3 · Petra Berg Northmill · Northmill is a hospitality row for Northmill in Sydney, Australia. The amount on this row is 979.00 AUD. It belongs on the Money · Northmill book and is not reused by another application.'
            ]
        );
        HotelBookingManagerCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Booking Manager cash 4 · Nolan Rossi Northmill · Northmill'],
            [
                'money_title' => 'Hotel Booking Manager cash 4 · Nolan Rossi Northmill · Northmill',
                'issued_on' => '2026-12-15',
                'method_name' => 'credit',
                'money_state' => 'paid',
                'receipt_sent' => false,
                'money_note' => 'Hotel Booking Manager cash 4 · Nolan Rossi Northmill · Northmill is a hospitality row for Northmill in Sydney, Australia. The amount on this row is 1003.00 AUD. It belongs on the Money · Northmill book and is not reused by another application.'
            ]
        );
        HotelBookingManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Booking Manager crew 1 · Elena Berg Northmill · Northmill'],
            [
                'crew_name' => 'Hotel Booking Manager crew 1 · Elena Berg Northmill · Northmill',
                'hourly_rate' => 942.00,
                'phone_no' => 'Sydney Phone 1',
                'hired_on' => '2026-12-12',
                'station_name' => 'Elena Berg Northmill',
                'overtime_ok' => true
            ]
        );
        HotelBookingManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Booking Manager crew 2 · Jonas Rossi Northmill · Northmill'],
            [
                'crew_name' => 'Hotel Booking Manager crew 2 · Jonas Rossi Northmill · Northmill',
                'hourly_rate' => 966.00,
                'phone_no' => 'Sydney Phone 2',
                'hired_on' => '2026-12-13',
                'station_name' => 'Jonas Rossi Northmill',
                'overtime_ok' => false
            ]
        );
        HotelBookingManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Booking Manager crew 3 · Ines Berg Northmill · Northmill'],
            [
                'crew_name' => 'Hotel Booking Manager crew 3 · Ines Berg Northmill · Northmill',
                'hourly_rate' => 990.00,
                'phone_no' => 'Sydney Phone 3',
                'hired_on' => '2026-12-14',
                'station_name' => 'Ines Berg Northmill',
                'overtime_ok' => true
            ]
        );
        HotelBookingManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Booking Manager crew 4 · Hugo Rossi Northmill · Northmill'],
            [
                'crew_name' => 'Hotel Booking Manager crew 4 · Hugo Rossi Northmill · Northmill',
                'hourly_rate' => 1014.00,
                'phone_no' => 'Sydney Phone 4',
                'hired_on' => '2026-12-15',
                'station_name' => 'Hugo Rossi Northmill',
                'overtime_ok' => false
            ]
        );
        HotelBookingManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Booking Manager supply 1 · Greta Berg Northmill · Northmill'],
            [
                'supplier_name' => 'Hotel Booking Manager supply 1 · Greta Berg Northmill · Northmill',
                'pack_qty' => 13,
                'last_cost' => 953.00,
                'contract_until' => '2026-12-12',
                'warehouse_name' => 'Greta Berg Northmill',
                'tax_number' => 'Sydney Tax number 1'
            ]
        );
        HotelBookingManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Booking Manager supply 2 · Luca Rossi Northmill · Northmill'],
            [
                'supplier_name' => 'Hotel Booking Manager supply 2 · Luca Rossi Northmill · Northmill',
                'pack_qty' => 18,
                'last_cost' => 977.00,
                'contract_until' => '2026-12-13',
                'warehouse_name' => 'Luca Rossi Northmill',
                'tax_number' => 'Sydney Tax number 2'
            ]
        );
        HotelBookingManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Booking Manager supply 3 · Freya Berg Northmill · Northmill'],
            [
                'supplier_name' => 'Hotel Booking Manager supply 3 · Freya Berg Northmill · Northmill',
                'pack_qty' => 23,
                'last_cost' => 1001.00,
                'contract_until' => '2026-12-14',
                'warehouse_name' => 'Freya Berg Northmill',
                'tax_number' => 'Sydney Tax number 3'
            ]
        );
        HotelBookingManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Booking Manager supply 4 · Mateo Rossi Northmill · Northmill'],
            [
                'supplier_name' => 'Hotel Booking Manager supply 4 · Mateo Rossi Northmill · Northmill',
                'pack_qty' => 28,
                'last_cost' => 1025.00,
                'contract_until' => '2026-12-15',
                'warehouse_name' => 'Mateo Rossi Northmill',
                'tax_number' => 'Sydney Tax number 4'
            ]
        );
        HotelBookingManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Booking Manager diary 1 · Clara Berg Northmill · Northmill'],
            [
                'entry_title' => 'Hotel Booking Manager diary 1 · Clara Berg Northmill · Northmill',
                'owner_name' => 'Clara Berg Northmill',
                'follow_up_on' => '2026-12-12',
                'cost_impact' => 964.00,
                'public_flag' => true,
                'next_step' => 'Sydney Next step 1'
            ]
        );
        HotelBookingManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Booking Manager diary 2 · Soren Rossi Northmill · Northmill'],
            [
                'entry_title' => 'Hotel Booking Manager diary 2 · Soren Rossi Northmill · Northmill',
                'owner_name' => 'Soren Rossi Northmill',
                'follow_up_on' => '2026-12-13',
                'cost_impact' => 988.00,
                'public_flag' => false,
                'next_step' => 'Sydney Next step 2'
            ]
        );
        HotelBookingManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Booking Manager diary 3 · Petra Berg Northmill · Northmill'],
            [
                'entry_title' => 'Hotel Booking Manager diary 3 · Petra Berg Northmill · Northmill',
                'owner_name' => 'Petra Berg Northmill',
                'follow_up_on' => '2026-12-14',
                'cost_impact' => 1012.00,
                'public_flag' => true,
                'next_step' => 'Sydney Next step 3'
            ]
        );
        HotelBookingManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Booking Manager diary 4 · Nolan Rossi Northmill · Northmill'],
            [
                'entry_title' => 'Hotel Booking Manager diary 4 · Nolan Rossi Northmill · Northmill',
                'owner_name' => 'Nolan Rossi Northmill',
                'follow_up_on' => '2026-12-15',
                'cost_impact' => 1036.00,
                'public_flag' => false,
                'next_step' => 'Sydney Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'hotel-booking-manager-open'],
            [
                'title' => 'How Northmill opens Hotel Booking Manager',
                'excerpt' => 'Northmill\'s Hotel Booking Manager is the hospitality record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Northmill in Sydney runs Hotel Booking Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'hotel-booking-manager-monday'],
            [
                'title' => 'Hotel Booking Manager Monday checklist',
                'category' => 'hospitality',
                'body' => 'Open Hotel Booking Manager, then Money · Northmill, then Diary · Northmill. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
