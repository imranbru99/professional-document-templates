<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProfessionalDocumentTemplatesRecord;
use App\Models\ProfessionalDocumentTemplatesParty;
use App\Models\ProfessionalDocumentTemplatesCash;
use App\Models\ProfessionalDocumentTemplatesCrew;
use App\Models\ProfessionalDocumentTemplatesSupply;
use App\Models\ProfessionalDocumentTemplatesDiary;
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
                'name' => 'Beaconfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25100000678',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@professional-document-templates.test'],
            [
                'name' => 'Amara Bello Beaconfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+251000006781',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@professional-document-templates.test'],
            [
                'name' => 'Chika Diallo Beaconfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+251000006782',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Beaconfield',
            'legal_name' => 'Beaconfield Professional Document Templates',
            'tagline' => 'Professional Document Templates in Addis Ababa',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ethiopia',
            'city' => 'Addis Ababa',
            'currency' => 'ETB',
            'address' => '778 Bole Road, Addis Ababa, Ethiopia',
            'timezone' => 'Africa/Addis_Ababa',
            'locale' => 'en_ET',
            'company_phone' => '+25100000678',
            'company_email' => 'hello@professional-document-templates.test',
            'whatsapp' => '25100000678',
            'service_area' => 'Addis Ababa, Ethiopia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'BEAC-0678',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProfessionalDocumentTemplatesRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Document Templates record 1 · Amara Bello Beaconfield · Beaconfield'],
            [
                'matter_code' => 'Professional Document Templates record 1 · Amara Bello Beaconfield · Beaconfield',
                'opened_on' => '2026-12-04',
                'hours_logged' => 3322.00,
                'owner_name' => 'Amara Bello Beaconfield',
                'channel_name' => 'Amara Bello Beaconfield',
                'approved_flag' => true
            ]
        );
        ProfessionalDocumentTemplatesRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Document Templates record 2 · Chika Diallo Beaconfield · Beaconfield'],
            [
                'matter_code' => 'Professional Document Templates record 2 · Chika Diallo Beaconfield · Beaconfield',
                'opened_on' => '2026-12-05',
                'hours_logged' => 3346.00,
                'owner_name' => 'Chika Diallo Beaconfield',
                'channel_name' => 'Chika Diallo Beaconfield',
                'approved_flag' => false
            ]
        );
        ProfessionalDocumentTemplatesRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Document Templates record 3 · Kwame Bello Beaconfield · Beaconfield'],
            [
                'matter_code' => 'Professional Document Templates record 3 · Kwame Bello Beaconfield · Beaconfield',
                'opened_on' => '2026-12-06',
                'hours_logged' => 3370.00,
                'owner_name' => 'Kwame Bello Beaconfield',
                'channel_name' => 'Kwame Bello Beaconfield',
                'approved_flag' => true
            ]
        );
        ProfessionalDocumentTemplatesRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Document Templates record 4 · Amina Diallo Beaconfield · Beaconfield'],
            [
                'matter_code' => 'Professional Document Templates record 4 · Amina Diallo Beaconfield · Beaconfield',
                'opened_on' => '2026-12-07',
                'hours_logged' => 3394.00,
                'owner_name' => 'Amina Diallo Beaconfield',
                'channel_name' => 'Amina Diallo Beaconfield',
                'approved_flag' => false
            ]
        );
        ProfessionalDocumentTemplatesParty::query()->updateOrCreate(
            ['account_name' => 'Professional Document Templates party 1 · Jelani Bello Beaconfield · Beaconfield'],
            [
                'account_name' => 'Professional Document Templates party 1 · Jelani Bello Beaconfield · Beaconfield',
                'contact_name' => 'Jelani Bello Beaconfield',
                'owner_name' => 'Jelani Bello Beaconfield',
                'quantity_count' => 50,
                'window_end' => '2026-12-04 08:15:00',
                'source_name' => 'Jelani Bello Beaconfield'
            ]
        );
        ProfessionalDocumentTemplatesParty::query()->updateOrCreate(
            ['account_name' => 'Professional Document Templates party 2 · Zuri Diallo Beaconfield · Beaconfield'],
            [
                'account_name' => 'Professional Document Templates party 2 · Zuri Diallo Beaconfield · Beaconfield',
                'contact_name' => 'Zuri Diallo Beaconfield',
                'owner_name' => 'Zuri Diallo Beaconfield',
                'quantity_count' => 55,
                'window_end' => '2026-12-05 09:15:00',
                'source_name' => 'Zuri Diallo Beaconfield'
            ]
        );
        ProfessionalDocumentTemplatesParty::query()->updateOrCreate(
            ['account_name' => 'Professional Document Templates party 3 · Kofi Bello Beaconfield · Beaconfield'],
            [
                'account_name' => 'Professional Document Templates party 3 · Kofi Bello Beaconfield · Beaconfield',
                'contact_name' => 'Kofi Bello Beaconfield',
                'owner_name' => 'Kofi Bello Beaconfield',
                'quantity_count' => 60,
                'window_end' => '2026-12-06 10:15:00',
                'source_name' => 'Kofi Bello Beaconfield'
            ]
        );
        ProfessionalDocumentTemplatesParty::query()->updateOrCreate(
            ['account_name' => 'Professional Document Templates party 4 · Ayo Diallo Beaconfield · Beaconfield'],
            [
                'account_name' => 'Professional Document Templates party 4 · Ayo Diallo Beaconfield · Beaconfield',
                'contact_name' => 'Ayo Diallo Beaconfield',
                'owner_name' => 'Ayo Diallo Beaconfield',
                'quantity_count' => 65,
                'window_end' => '2026-12-07 11:15:00',
                'source_name' => 'Ayo Diallo Beaconfield'
            ]
        );
        ProfessionalDocumentTemplatesCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Document Templates cash 1 · Imani Bello Beaconfield · Beaconfield'],
            [
                'payer_name' => 'Professional Document Templates cash 1 · Imani Bello Beaconfield · Beaconfield',
                'due_on' => '2026-12-04',
                'net_amount' => 3344.00,
                'paid_amount' => 3344.00,
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        ProfessionalDocumentTemplatesCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Document Templates cash 2 · Thabo Diallo Beaconfield · Beaconfield'],
            [
                'payer_name' => 'Professional Document Templates cash 2 · Thabo Diallo Beaconfield · Beaconfield',
                'due_on' => '2026-12-05',
                'net_amount' => 3368.00,
                'paid_amount' => 3368.00,
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        ProfessionalDocumentTemplatesCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Document Templates cash 3 · Nia Bello Beaconfield · Beaconfield'],
            [
                'payer_name' => 'Professional Document Templates cash 3 · Nia Bello Beaconfield · Beaconfield',
                'due_on' => '2026-12-06',
                'net_amount' => 3392.00,
                'paid_amount' => 3392.00,
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        ProfessionalDocumentTemplatesCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Document Templates cash 4 · Sefu Diallo Beaconfield · Beaconfield'],
            [
                'payer_name' => 'Professional Document Templates cash 4 · Sefu Diallo Beaconfield · Beaconfield',
                'due_on' => '2026-12-07',
                'net_amount' => 3416.00,
                'paid_amount' => 3416.00,
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        ProfessionalDocumentTemplatesCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Document Templates crew 1 · Amara Bello Beaconfield · Beaconfield'],
            [
                'role_title' => 'Professional Document Templates crew 1 · Amara Bello Beaconfield · Beaconfield',
                'hourly_rate' => 3355.00,
                'hired_on' => '2026-12-04',
                'hours_week' => 50,
                'station_name' => 'Amara Bello Beaconfield',
                'badge_code' => 'Addis Ababa Badge 1'
            ]
        );
        ProfessionalDocumentTemplatesCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Document Templates crew 2 · Chika Diallo Beaconfield · Beaconfield'],
            [
                'role_title' => 'Professional Document Templates crew 2 · Chika Diallo Beaconfield · Beaconfield',
                'hourly_rate' => 3379.00,
                'hired_on' => '2026-12-05',
                'hours_week' => 55,
                'station_name' => 'Chika Diallo Beaconfield',
                'badge_code' => 'Addis Ababa Badge 2'
            ]
        );
        ProfessionalDocumentTemplatesCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Document Templates crew 3 · Kwame Bello Beaconfield · Beaconfield'],
            [
                'role_title' => 'Professional Document Templates crew 3 · Kwame Bello Beaconfield · Beaconfield',
                'hourly_rate' => 3403.00,
                'hired_on' => '2026-12-06',
                'hours_week' => 60,
                'station_name' => 'Kwame Bello Beaconfield',
                'badge_code' => 'Addis Ababa Badge 3'
            ]
        );
        ProfessionalDocumentTemplatesCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Document Templates crew 4 · Amina Diallo Beaconfield · Beaconfield'],
            [
                'role_title' => 'Professional Document Templates crew 4 · Amina Diallo Beaconfield · Beaconfield',
                'hourly_rate' => 3427.00,
                'hired_on' => '2026-12-07',
                'hours_week' => 65,
                'station_name' => 'Amina Diallo Beaconfield',
                'badge_code' => 'Addis Ababa Badge 4'
            ]
        );
        ProfessionalDocumentTemplatesSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Document Templates supply 1 · Jelani Bello Beaconfield · Beaconfield'],
            [
                'item_name' => 'Professional Document Templates supply 1 · Jelani Bello Beaconfield · Beaconfield',
                'pack_qty' => 50,
                'next_delivery' => '2026-12-04',
                'preferred' => true,
                'warehouse_name' => 'Jelani Bello Beaconfield',
                'supply_note' => 'Professional Document Templates supply 1 · Jelani Bello Beaconfield · Beaconfield is a professional services row for Beaconfield in Addis Ababa, Ethiopia. The amount on this row is 3366.00 ETB. It belongs on the Suppliers · Professional Document Templates book and is not reused by another application.'
            ]
        );
        ProfessionalDocumentTemplatesSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Document Templates supply 2 · Zuri Diallo Beaconfield · Beaconfield'],
            [
                'item_name' => 'Professional Document Templates supply 2 · Zuri Diallo Beaconfield · Beaconfield',
                'pack_qty' => 55,
                'next_delivery' => '2026-12-05',
                'preferred' => false,
                'warehouse_name' => 'Zuri Diallo Beaconfield',
                'supply_note' => 'Professional Document Templates supply 2 · Zuri Diallo Beaconfield · Beaconfield is a professional services row for Beaconfield in Addis Ababa, Ethiopia. The amount on this row is 3390.00 ETB. It belongs on the Suppliers · Professional Document Templates book and is not reused by another application.'
            ]
        );
        ProfessionalDocumentTemplatesSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Document Templates supply 3 · Kofi Bello Beaconfield · Beaconfield'],
            [
                'item_name' => 'Professional Document Templates supply 3 · Kofi Bello Beaconfield · Beaconfield',
                'pack_qty' => 60,
                'next_delivery' => '2026-12-06',
                'preferred' => true,
                'warehouse_name' => 'Kofi Bello Beaconfield',
                'supply_note' => 'Professional Document Templates supply 3 · Kofi Bello Beaconfield · Beaconfield is a professional services row for Beaconfield in Addis Ababa, Ethiopia. The amount on this row is 3414.00 ETB. It belongs on the Suppliers · Professional Document Templates book and is not reused by another application.'
            ]
        );
        ProfessionalDocumentTemplatesSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Document Templates supply 4 · Ayo Diallo Beaconfield · Beaconfield'],
            [
                'item_name' => 'Professional Document Templates supply 4 · Ayo Diallo Beaconfield · Beaconfield',
                'pack_qty' => 65,
                'next_delivery' => '2026-12-07',
                'preferred' => false,
                'warehouse_name' => 'Ayo Diallo Beaconfield',
                'supply_note' => 'Professional Document Templates supply 4 · Ayo Diallo Beaconfield · Beaconfield is a professional services row for Beaconfield in Addis Ababa, Ethiopia. The amount on this row is 3438.00 ETB. It belongs on the Suppliers · Professional Document Templates book and is not reused by another application.'
            ]
        );
        ProfessionalDocumentTemplatesDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Document Templates diary 1 · Imani Bello Beaconfield · Beaconfield'],
            [
                'owner_name' => 'Professional Document Templates diary 1 · Imani Bello Beaconfield · Beaconfield',
                'severity' => 'info',
                'witness_name' => 'Imani Bello Beaconfield',
                'public_flag' => true,
                'diary_note' => 'Professional Document Templates diary 1 · Imani Bello Beaconfield · Beaconfield is a professional services row for Beaconfield in Addis Ababa, Ethiopia. The amount on this row is 3377.00 ETB. It belongs on the Diary · Beaconfield book and is not reused by another application.',
                'happened_on' => '2026-12-04'
            ]
        );
        ProfessionalDocumentTemplatesDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Document Templates diary 2 · Thabo Diallo Beaconfield · Beaconfield'],
            [
                'owner_name' => 'Professional Document Templates diary 2 · Thabo Diallo Beaconfield · Beaconfield',
                'severity' => 'watch',
                'witness_name' => 'Thabo Diallo Beaconfield',
                'public_flag' => false,
                'diary_note' => 'Professional Document Templates diary 2 · Thabo Diallo Beaconfield · Beaconfield is a professional services row for Beaconfield in Addis Ababa, Ethiopia. The amount on this row is 3401.00 ETB. It belongs on the Diary · Beaconfield book and is not reused by another application.',
                'happened_on' => '2026-12-05'
            ]
        );
        ProfessionalDocumentTemplatesDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Document Templates diary 3 · Nia Bello Beaconfield · Beaconfield'],
            [
                'owner_name' => 'Professional Document Templates diary 3 · Nia Bello Beaconfield · Beaconfield',
                'severity' => 'act',
                'witness_name' => 'Nia Bello Beaconfield',
                'public_flag' => true,
                'diary_note' => 'Professional Document Templates diary 3 · Nia Bello Beaconfield · Beaconfield is a professional services row for Beaconfield in Addis Ababa, Ethiopia. The amount on this row is 3425.00 ETB. It belongs on the Diary · Beaconfield book and is not reused by another application.',
                'happened_on' => '2026-12-06'
            ]
        );
        ProfessionalDocumentTemplatesDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Document Templates diary 4 · Sefu Diallo Beaconfield · Beaconfield'],
            [
                'owner_name' => 'Professional Document Templates diary 4 · Sefu Diallo Beaconfield · Beaconfield',
                'severity' => 'stop',
                'witness_name' => 'Sefu Diallo Beaconfield',
                'public_flag' => false,
                'diary_note' => 'Professional Document Templates diary 4 · Sefu Diallo Beaconfield · Beaconfield is a professional services row for Beaconfield in Addis Ababa, Ethiopia. The amount on this row is 3449.00 ETB. It belongs on the Diary · Beaconfield book and is not reused by another application.',
                'happened_on' => '2026-12-07'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'professional-document-templates-open'],
            [
                'title' => 'How Beaconfield opens Professional Document Templates',
                'excerpt' => 'Addis Ababa is where Beaconfield put Professional Document Templates. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Beaconfield in Addis Ababa runs Professional Document Templates from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'professional-document-templates-monday'],
            [
                'title' => 'Professional Document Templates Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Professional Document Templates, then Money · Beaconfield, then Diary · Beaconfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
