<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the TrustAid database according to SDD Section 2.2 Data Dictionary.
     */
    public function run(): void
    {
        // 1. Roles (Section 2.2.6)
        DB::table('roles')->insertOrIgnore([
            ['roleId' => 1, 'roleName' => 'Student'],
            ['roleId' => 2, 'roleName' => 'PETAKOM Mart'],
            ['roleId' => 3, 'roleName' => 'TD HEPA'],
            ['roleId' => 4, 'roleName' => 'Admin'],
        ]);

        // 2. Users (Section 2.2.2)
        DB::table('users')->insertOrIgnore([
            [
                'userId' => 1,
                'roleId' => 1,
                'userName' => 'Ahmad Tan',
                'userPassword' => Hash::make('password123'),
                'userEmail' => 'ahmad@umpsa.edu.my',
                'userPhoneNumber' => '0123456789',
            ],
            [
                'userId' => 2,
                'roleId' => 1,
                'userName' => 'Nur Aisyah',
                'userPassword' => Hash::make('password123'),
                'userEmail' => 'aisyah@umpsa.edu.my',
                'userPhoneNumber' => '0139876543',
            ],
            [
                'userId' => 3,
                'roleId' => 2,
                'userName' => 'PETAKOM Mart Staff',
                'userPassword' => Hash::make('password123'),
                'userEmail' => 'mart@umpsa.edu.my',
                'userPhoneNumber' => '0191122334',
            ],
            [
                'userId' => 4,
                'roleId' => 3,
                'userName' => 'TD HEPA Officer',
                'userPassword' => Hash::make('password123'),
                'userEmail' => 'tdhepa@umpsa.edu.my',
                'userPhoneNumber' => '0194455667',
            ],
            [
                'userId' => 5,
                'roleId' => 4,
                'userName' => 'FK Faculty Admin',
                'userPassword' => Hash::make('password123'),
                'userEmail' => 'admin.fk@umpsa.edu.my',
                'userPhoneNumber' => '0197788990',
            ],
        ]);

        // 3. Products (Section 2.2.5)
        DB::table('products')->insertOrIgnore([
            ['productId' => 1, 'productName' => 'Food Pack'],
            ['productId' => 2, 'productName' => 'Daily Necessity'],
            ['productId' => 3, 'productName' => 'Stationery'],
            ['productId' => 4, 'productName' => 'Others'],
        ]);

        // 4. Financials (Section 2.2.7)
        DB::table('financials')->insertOrIgnore([
            ['financialId' => 1, 'userId' => 1, 'familyIncome' => 2400.00, 'financialAid' => 'B40 Welfare'],
            ['financialId' => 2, 'userId' => 2, 'familyIncome' => 2800.00, 'financialAid' => 'B40 Welfare'],
        ]);

        // 5. Eligibilities (Section 2.2.8)
        DB::table('eligibilities')->insertOrIgnore([
            [
                'eligibilityId' => 1,
                'userId' => 1,
                'financialId' => 1,
                'eligibilityStatus' => 'Approved',
                'verifiedBy' => 5,
                'verificationDate' => Carbon::now()->subDays(7),
                'justification' => 'Verified B40 FK student',
                'notificationStatus' => 'Sent',
                'notificationDate' => Carbon::now()->subDays(7),
            ],
            [
                'eligibilityId' => 2,
                'userId' => 2,
                'financialId' => 2,
                'eligibilityStatus' => 'Approved',
                'verifiedBy' => 5,
                'verificationDate' => Carbon::now()->subDays(6),
                'justification' => 'Verified B40 FK student',
                'notificationStatus' => 'Sent',
                'notificationDate' => Carbon::now()->subDays(6),
            ],
        ]);

        // 6. Tokens (Section 2.2.1)
        DB::table('tokens')->insertOrIgnore([
            [
                'tokenId' => 1001,
                'userId' => 1,
                'tokenValue' => 50.00,
                'tokenBalance' => 50.00,
                'tokenStatus' => 'Active',
                'allocatedItem' => 'Food Pack & Daily Necessity',
                'creationDate' => Carbon::now()->subDays(3),
                'expiryDate' => Carbon::now()->addDays(30),
            ],
            [
                'tokenId' => 1002,
                'userId' => 2,
                'tokenValue' => 50.00,
                'tokenBalance' => 50.00,
                'tokenStatus' => 'Active',
                'allocatedItem' => 'All Approved Items',
                'creationDate' => Carbon::now()->subDays(2),
                'expiryDate' => Carbon::now()->addDays(5), // Expiring soon for Report #6
            ],
        ]);

        $this->call(Module2Seeder::class);
    }
}