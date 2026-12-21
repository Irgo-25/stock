<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $permissions = ['lihat dashboard', 'lihat user', 'lihat permission', 'lihat satuan', 'lihat barang', 'lihat barang masuk', 'lihat barang keluar', 'akses stock opname', 'lihat laporan', 'tambah barang', 'tambah barnag masuk', 'tambah barang keluar', 'ubah barang', 'ubah barang masuk', 'ubah barang keluar', 'akses laporan'];
    $roles = ['Administrator', 'Supervisor', 'Staff'];

    foreach ($permissions as $permission) {
      Permission::create([
        'name' => $permission,
        'guard_name' => 'web'
      ]);
    }
    foreach ($roles as $role) {
      Role::create([
        'name' => $role
      ]);
    }
    $role = Role::findByName('Administrator')->syncPermissions(Permission::all());
    $admin = User::create([
      'name' => 'admin',
      'email' => 'admin@ncf.co.id',
      'password' => bcrypt('admin'),
    ]);

    $admin->assignRole('Administrator');
  }
}
