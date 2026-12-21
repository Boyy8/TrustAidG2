<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class Module2Seeder extends Seeder
{
    /**
     * Seed Module 2 roles and sample student/advisor data without overwriting teammate records.
     */
    public function run(): void
    {
        DB::table('roles')->insertOrIgnore([
            ['roleId' => 5, 'roleName' => 'PETAKOM Advisor'],
        ]);

        DB::table('users')->insertOrIgnore([
            [
                'userId' => 6,
                'roleId' => 5,
                'userName' => 'PETAKOM Advisor',
                'fullName' => 'Dr. Siti Advisor',
                'userPassword' => Hash::make('password123'),
                'userEmail' => 'advisor@umpsa.edu.my',
                'userPhoneNumber' => '0198877665',
                'matricNo' => null,
                'cgpa' => null,
                'isActive' => true,
            ],
            [
                'userId' => 7,
                'roleId' => 1,
                'userName' => 'CB22001',
                'fullName' => 'Ali bin Abu',
                'userPassword' => Hash::make('password123'),
                'userEmail' => 'cb22001@student.umpsa.edu.my',
                'userPhoneNumber' => '0112233445',
                'matricNo' => 'CB22001',
                'cgpa' => 3.55,
                'isActive' => false,
            ],
            [
                'userId' => 8,
                'roleId' => 1,
                'userName' => 'CB22002',
                'fullName' => 'Siti Aminah',
                'userPassword' => Hash::make('password123'),
                'userEmail' => 'cb22002@student.umpsa.edu.my',
                'userPhoneNumber' => '0112233446',
                'matricNo' => 'CB22002',
                'cgpa' => 2.10,
                'isActive' => false,
            ],
            [
                'userId' => 9,
                'roleId' => 1,
                'userName' => 'CB22003',
                'fullName' => 'Chong Wei',
                'userPassword' => Hash::make('password123'),
                'userEmail' => 'cb22003@student.umpsa.edu.my',
                'userPhoneNumber' => '0112233447',
                'matricNo' => 'CB22003',
                'cgpa' => null,
                'isActive' => false,
            ],
        ]);

        DB::table('financials')->insertOrIgnore([
            [
                'financialId' => 3,
                'userId' => 7,
                'familyIncome' => 3200.00,
                'financialAid' => 'Zakat',
                'zakatStatus' => true,
                'scholarshipStatus' => false,
                'ptptnStatus' => true,
            ],
            [
                'financialId' => 4,
                'userId' => 8,
                'familyIncome' => 6500.00,
                'financialAid' => 'Scholarship',
                'zakatStatus' => false,
                'scholarshipStatus' => true,
                'ptptnStatus' => false,
            ],
            [
                'financialId' => 5,
                'userId' => 9,
                'familyIncome' => null,
                'financialAid' => 'None',
                'zakatStatus' => false,
                'scholarshipStatus' => false,
                'ptptnStatus' => false,
            ],
        ]);
    }
}
