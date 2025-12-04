<?php

namespace Modules\QrVerification\database\seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\QrVerification\Models\QrVerification;

class QrVerificationDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Disable foreign key checks!
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        /*
         * QrVerifications Seed
         * ------------------
         */

        // DB::table('qrverifications')->truncate();
        // echo "Truncate: qrverifications \n";

        QrVerification::factory()->count(20)->create();
        $rows = QrVerification::all();
        echo " Insert: qrverifications \n\n";

        // Enable foreign key checks!
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
