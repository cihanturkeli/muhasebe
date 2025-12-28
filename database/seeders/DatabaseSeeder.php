<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Create first company
        $company = \App\Models\Company::create([
            'name' => 'Techno PC',
            'email' => 'info@technopc.de',
            'tax_number' => 'DE123456789',
            'phone' => '+49 123 456789',
            'address' => 'Berlin, Deutschland',
            'enabled' => true,
        ]);

        // Create admin user
        $user = \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@technopc.de',
            'password' => bcrypt('password'),
            'locale' => 'de-DE',
            'enabled' => true,
        ]);

        // Attach user to company
        $user->companies()->attach($company->id);

        // Create admin role and permissions
        $role = \Spatie\Permission\Models\Role::create(['name' => 'admin']);
        $user->assignRole('admin');

        // Create default currency
        \App\Models\Currency::create([
            'company_id' => $company->id,
            'name' => 'Euro',
            'code' => 'EUR',
            'rate' => 1.00000000,
            'symbol' => '€',
            'symbol_first' => false,
            'decimal_mark' => ',',
            'thousands_separator' => '.',
            'enabled' => true,
        ]);

        // Create default tax
        \App\Models\Tax::create([
            'company_id' => $company->id,
            'name' => 'MwSt. 19%',
            'rate' => 19.0000,
            'type' => 'normal',
            'enabled' => true,
        ]);

        // Create default categories
        \App\Models\Category::create([
            'company_id' => $company->id,
            'name' => 'Allgemein',
            'type' => 'income',
            'color' => '#22c55e',
            'enabled' => true,
        ]);

        \App\Models\Category::create([
            'company_id' => $company->id,
            'name' => 'Allgemein',
            'type' => 'expense',
            'color' => '#ef4444',
            'enabled' => true,
        ]);

        // Create default customer groups
        \App\Models\CustomerGroup::create([
            'company_id' => $company->id,
            'name' => 'Verkaufpreise',
            'code' => 'verkauf',
            'description' => 'Standard Verkaufspreise',
            'enabled' => true,
        ]);

        \App\Models\CustomerGroup::create([
            'company_id' => $company->id,
            'name' => 'Ebay Preise',
            'code' => 'ebay',
            'description' => 'Preise für Ebay Verkäufe',
            'enabled' => true,
        ]);

        \App\Models\CustomerGroup::create([
            'company_id' => $company->id,
            'name' => 'Amazon Preise',
            'code' => 'amazon',
            'description' => 'Preise für Amazon Verkäufe',
            'enabled' => true,
        ]);

        $this->command->info('✅ Initial data seeded successfully!');
        $this->command->info('📧 Email: admin@technopc.de');
        $this->command->info('🔑 Password: password');
    }
}
