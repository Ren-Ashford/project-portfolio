<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = \Spatie\Permission\Models\Role::create(['name' => 'admin']);
        $guruRole = \Spatie\Permission\Models\Role::create(['name' => 'guru']);
        $pimpinanRole = \Spatie\Permission\Models\Role::create(['name' => 'pimpinan']);

        $admin = \App\Models\User::create([
            'name' => 'Administrator',
            'email' => 'admin@sija.smkn1kalikajar.sch.id',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole($adminRole);

        $guru = \App\Models\User::create([
            'name' => 'Guru SIJA',
            'email' => 'guru@sija.smkn1kalikajar.sch.id',
            'password' => bcrypt('password'),
        ]);
        $guru->assignRole($guruRole);

        $pimpinan = \App\Models\User::create([
            'name' => 'Kepala Sekolah',
            'email' => 'pimpinan@sija.smkn1kalikajar.sch.id',
            'password' => bcrypt('password'),
        ]);
        $pimpinan->assignRole($pimpinanRole);
    }
}
