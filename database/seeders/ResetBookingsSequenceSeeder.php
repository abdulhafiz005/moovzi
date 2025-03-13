<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResetBookingsSequenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Retrieve the maximum id from the bookings table
        $maxId = DB::table('bookings')->max('id');

        // Set the sequence to the maximum id + 1
        DB::statement("SELECT setval('bookings_id_seq', ?, false)", [$maxId + 1]);
    }
}
