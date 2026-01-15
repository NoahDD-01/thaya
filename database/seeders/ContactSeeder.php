<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Contact::create([
            'address' => 'Thudhamma Road, Yangon, Myanmar',
            'phone' =>  '09 518 6262',
            'email' => 'info@thayaengrg.com',
            'gmail' => 'thayaengrg@gmail.com'
        ]);
    }
}
