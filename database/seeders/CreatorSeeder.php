<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class CreatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $creator = User::firstOrNew([
            'email' => 'creator@flipplay.com',
        ]);

        $creator->name = 'Creator FlipPlay';

        if (!$creator->exists) {
            $creator->password = Hash::make('Creator123!');
        }

        $creator->role = 'creator';

        $creator->save();
    }
}
