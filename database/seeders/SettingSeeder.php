<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\Slider;
use App\Models\Sticker;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $contact = Contact::factory()->count(1)->create();

        $slider = Slider::factory()->count(1)->create();

        $sticker = Sticker::factory(1)->count(1)->create();
    }
}
