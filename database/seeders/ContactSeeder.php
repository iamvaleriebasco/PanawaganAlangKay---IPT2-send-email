<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;

class ContactSeeder extends Seeder
{
    public function run()
    {
        $contacts = [
            [
                'name' => 'Valerie Basco',
                'email' => 'iamvalerieagno655@gmailcom',
                'phone' => '09123456789',
            ],
            [
                'name' => 'Valerie Basco',
                'email' => 'iamvalerieagno655@gmailcom',
                'phone' => '09123456789',
            ],
            [
                'name' => 'Valerie Basco',
                'email' => 'iamvalerieagno655@gmailcom',
                'phone' => '09123456789',
            ],

        ];

        foreach ($contacts as $contact) {
            DB::table('contacts')->insert($contact);
        }
    }
}
