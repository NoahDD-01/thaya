<?php

namespace Database\Seeders;

use App\Models\AboutUs;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AboutusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AboutUs::create([
            'who_we_are' => 'THAYA is a registered civil engineering company under Directorate of Investment and Company Administration (DICA) since December 2012 as Core business of Civil Engineering, M&E and Information Technology(IT) Company. Our core teams include project managers, engineers and technical personnel who has more than 10 years of oversea experience and technical knowledge.',
            'management' => 'THAYA is driven by experienced persons who have accumulated more than 20 years of experience in Engineering management and technical services. They are involved in Business Development, Procurement, Project Management, and Administration of Company Operation. And they also have oversea project experience in Building Construction, Pumping Station and Waste Water Treatment Plant
            ',
            'philosophy' => 'Success only comes with Commitment, Discipline, Integrity, Innovation, Team Work and Professionalism.',
            'mission' => 'To be the best associate for our clients, providers and workers. To recognize our perspective, we will endeavour for successful development, functional quality, client care and powerful product placement',
            'vision' => 'To be a fully trusted partner, and always deliver beyond expectation.',
            'objective' => 'To provide our clients with “We are fully supported” experience when we are chosen to execute their projects and required services.',
        ]);
    }
}
