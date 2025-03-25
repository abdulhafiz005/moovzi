<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResetBookingStorageServicesSequenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Retrieve the maximum id from the bookings table
        $maxId = DB::table('booking_storage_services')->max('id');

        // Set the sequence to the maximum id + 1
        DB::statement("SELECT setval('booking_storage_services_id_seq', ?, false)", [$maxId + 1]);
    }
}
