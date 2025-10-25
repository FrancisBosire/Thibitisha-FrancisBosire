<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        Role::truncate();//clears the table before seeding
        
        //admin
        $admin=new Role();//model(mvc)
        $admin->name='admin';
        $admin->description='System Administrator ';
        $admin->save();
        //staff
        $staff=new Role();//model(mvc)
        $staff->name='staff';
        $staff->description='KMPDC Staff Member';
        $staff->save();

        //guest
        $guest=new Role();
        $guest->name='guest';
        $guest->description='Unauthenticated User';
        $guest->save();
    }
}
