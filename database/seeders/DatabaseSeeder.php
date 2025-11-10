<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // $roles = [
        //     'admin',
        //     'customer'
        // ];
        //     // 'accountant',
        //     // 'business-manager',
        //     // 'delivery-man'
        // ];
        // foreach($roles as $role){
        //     Role::create(["name"=>$role]);
        // }



        $permissions = [
            'view users',
            'create users',
            'edit users',
            'delete users',
            'assign roles',
            'view roles',
            'create roles',
            'edit roles',
            'delete roles',
            'view products',
            'create products',
            'edit products',
            'delete products',
            'manage product attributes',
            'manage categories',
            'manage brands',
            'manage tags',
            'manage stock',
            'bulk upload products',
            'view orders',
            'edit orders',
            'update order status',
            'delete orders',
            'generate invoices',
            'manage returns',
            'view customers',
            'edit customers',
            'delete customers',
            'view sales report',
            'view customer report',
            'view product performance',
            'manage banners',
            'manage homepage',
            'manage pages',
            'manage blogs',
            'manage testimonials',
            'manage sliders',
            'view coupons',
            'create coupons',
            'edit coupons',
            'delete coupons',
            'manage site settings',
            'manage payment settings',
            'manage shipping settings',
            'manage tax settings',
            'manage SEO settings',
            'view reviews',
            'approve reviews',
            'delete reviews',
            'view contact messages',
            'reply to messages',
            'delete messages',
        ];

        // 2. Create permissions if they don't exist
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 3. Assign all permissions to Admin role
        $admin = Role::find(1); // assuming ID 1 is Admin
        if ($admin) {
            $admin->syncPermissions(Permission::all());
        } else {
            echo "Admin role not found!";
        }


        // //* Business Manager
        // $busineess = Role::find(4);
        // $busineess->syncPermissions([2,3,4]);
        // //* Delivery Man
        // $delivery = Role::find(5);
        // $delivery->syncPermissions([5,6]);



    }
}
