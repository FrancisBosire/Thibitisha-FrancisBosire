<?php

namespace Database\Seeders;

use App\Models\Degree;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        // $this->call([
        //     RoleSeeder::class,

        // ]);
        Schema::disableForeignKeyConstraints();
        
        $this->call([
            
        RoleSeeder::class,
        UserSeeder::class,
        StatusSeeder::class,
        SpecialitySeeder::class,
        SubSpecialitySeeder::class,
        DegreeSeeder::class,
        InstitutionSeeder::class,
        PractitionerSeeder::class,
        ContactSeeder::class,
        QualificationSeeder::class,
        LicenseSeeder::class,
        PaymentSeeder::class,
        PractitionerDocumentSeeder::class,
        VerificationLogSeeder::class,
        DataSyncLogSeeder::class,
        ]);

           User::factory(100)->create();
        Schema::enableForeignKeyConstraints();

    }

     
}
