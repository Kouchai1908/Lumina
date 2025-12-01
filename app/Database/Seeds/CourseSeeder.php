<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'title' => 'English',
                'description' => 'Unlock global opportunities by mastering the world\'s most spoken language.',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAtoEEMwf2nnHIHIaneNA_5Y3Yq-3XjJOM7JIMO-n0_VWv0es75LKLF6Vqe0ESTHlOuojrfpVbrD4fEymlUz0lh0A_yEvLTjzrw8gbcRiOD-oIlzMuH0uT7zcY4XUeqaxTCdDQSAu6_J9yj6UkCNjYyIYzAXCAWP4Ztp6QRh7QIXHY0l7H9sywUbQordnKt6_h1CbACiPcBN4Dt7Yx5BzFvP7xMZ1WBBYqmn_dFGg04ltV-fezbqOL8-Gd1iPG5isP8aWHK1meKNOw',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Indonesian',
                'description' => 'Immerse yourself in the rich culture of Southeast Asia\'s largest archipelago.',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBv3ii3fZvtFLLjyAGgGgJn4c8hr84V8DL0dqLELkLjBUwHoRVBymR-CVzU-DmnNZTHUry9SFRoEBIZB4Cw433-rNhFSpLrXT3FLZipzipfUPXqvMy-usyFsxA816J-2Q9mVPRJZJPFkI_azH45pNKJnDm3VV6zza8T3-4AnjovGqecwcY7Kz-Z3fs2agUXRdv6rqBUTWt__zeXDaHMCgG-ZI7w2r20t5TgbH5SUTjSaX_pBlgvgicFQKXhv_w5mSXMH-SJs1MFwFo',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Tetun',
                'description' => 'Connect with the heart of Timor-Leste through its national language.',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB2IXTTqmuPoP3O3rKoEMhcWZ3Pf-QpMtEG_xnbkPc_WZlXVynO6tHPQJDM5qLEmkbASWXvS5FQiDai_lNz8e98Koo6bfq5Tuut5cgDxPRnsmUZzwo80B1jJ2_9TM5FJE1-ZyuYtLklpugrvOB_3x4axYOOP81nHSr5wzDnePkNau6_gHT1gpKST0ub0kE-7-E2LliGFn6QJTRkHpo8rTOSVcmgxiyw9FRgaXNFx3G0SdmaNIzx6zKxdAyKL6V4Iby6BxwCJPDBWk4',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Portuguese',
                'description' => 'Explore a language spoken from Brazil to Portugal and beyond.',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAViMcGnbq3YIR5U854gAsV14uK1lY8B3F2aWeAB1FyQ3VcyQqrALIwsi_XUHZIwtGUm_ZEqbOejElZrXm6bxhiQVYSGtaKy7qt_1DgCsvOk0oQXHqktXPQQQ950wlTolquL9QjAf6KJwbLM6dlFjaxO8hT_cMcZRR1LUKuYmVsISe9tKvt1nXm-g5uYTq9rAhhzmUqLjjUaaOGYlDL8Qxq4TNCXgyG-u30KS-04lhJORPOvXVBKnwY963DqRPoyifFOmXxfNOMuUo',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        // Using Query Builder
        $this->db->table('courses')->insertBatch($data);
    }
}
