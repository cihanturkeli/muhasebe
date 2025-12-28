<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Countries table
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 2)->unique(); // ISO 2-letter code
            $table->string('code_3', 3)->unique(); // ISO 3-letter code
            $table->boolean('is_eu')->default(false);
            $table->timestamps();
        });

        // States/Bundesländer table
        Schema::create('states', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('code')->nullable(); // State code
            $table->timestamps();
        });

        // Cities table
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('state_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('zip_code')->nullable();
            $table->timestamps();

            $table->index(['state_id', 'zip_code']);
        });

        // Insert EU countries (your main markets)
        DB::table('countries')->insert([
            ['name' => 'Deutschland', 'code' => 'DE', 'code_3' => 'DEU', 'is_eu' => true],
            ['name' => 'Österreich', 'code' => 'AT', 'code_3' => 'AUT', 'is_eu' => true],
            ['name' => 'Frankreich', 'code' => 'FR', 'code_3' => 'FRA', 'is_eu' => true],
            ['name' => 'Italien', 'code' => 'IT', 'code_3' => 'ITA', 'is_eu' => true],
            ['name' => 'Spanien', 'code' => 'ES', 'code_3' => 'ESP', 'is_eu' => true],
            ['name' => 'Niederlande', 'code' => 'NL', 'code_3' => 'NLD', 'is_eu' => true],
            ['name' => 'Belgien', 'code' => 'BE', 'code_3' => 'BEL', 'is_eu' => true],
            ['name' => 'Polen', 'code' => 'PL', 'code_3' => 'POL', 'is_eu' => true],
            ['name' => 'Tschechien', 'code' => 'CZ', 'code_3' => 'CZE', 'is_eu' => true],
            ['name' => 'Schweiz', 'code' => 'CH', 'code_3' => 'CHE', 'is_eu' => false],
            ['name' => 'Türkei', 'code' => 'TR', 'code_3' => 'TUR', 'is_eu' => false],
        ]);

        // Insert German Bundesländer
        $germanyId = DB::table('countries')->where('code', 'DE')->value('id');
        if ($germanyId) {
            DB::table('states')->insert([
                ['country_id' => $germanyId, 'name' => 'Baden-Württemberg', 'code' => 'BW'],
                ['country_id' => $germanyId, 'name' => 'Bayern', 'code' => 'BY'],
                ['country_id' => $germanyId, 'name' => 'Berlin', 'code' => 'BE'],
                ['country_id' => $germanyId, 'name' => 'Brandenburg', 'code' => 'BB'],
                ['country_id' => $germanyId, 'name' => 'Bremen', 'code' => 'HB'],
                ['country_id' => $germanyId, 'name' => 'Hamburg', 'code' => 'HH'],
                ['country_id' => $germanyId, 'name' => 'Hessen', 'code' => 'HE'],
                ['country_id' => $germanyId, 'name' => 'Mecklenburg-Vorpommern', 'code' => 'MV'],
                ['country_id' => $germanyId, 'name' => 'Niedersachsen', 'code' => 'NI'],
                ['country_id' => $germanyId, 'name' => 'Nordrhein-Westfalen', 'code' => 'NW'],
                ['country_id' => $germanyId, 'name' => 'Rheinland-Pfalz', 'code' => 'RP'],
                ['country_id' => $germanyId, 'name' => 'Saarland', 'code' => 'SL'],
                ['country_id' => $germanyId, 'name' => 'Sachsen', 'code' => 'SN'],
                ['country_id' => $germanyId, 'name' => 'Sachsen-Anhalt', 'code' => 'ST'],
                ['country_id' => $germanyId, 'name' => 'Schleswig-Holstein', 'code' => 'SH'],
                ['country_id' => $germanyId, 'name' => 'Thüringen', 'code' => 'TH'],
            ]);
        }

        // Insert Austrian Bundesländer
        $austriaId = DB::table('countries')->where('code', 'AT')->value('id');
        if ($austriaId) {
            DB::table('states')->insert([
                ['country_id' => $austriaId, 'name' => 'Wien', 'code' => 'W'],
                ['country_id' => $austriaId, 'name' => 'Niederösterreich', 'code' => 'NO'],
                ['country_id' => $austriaId, 'name' => 'Oberösterreich', 'code' => 'OO'],
                ['country_id' => $austriaId, 'name' => 'Steiermark', 'code' => 'ST'],
                ['country_id' => $austriaId, 'name' => 'Tirol', 'code' => 'T'],
                ['country_id' => $austriaId, 'name' => 'Salzburg', 'code' => 'S'],
                ['country_id' => $austriaId, 'name' => 'Kärnten', 'code' => 'K'],
                ['country_id' => $austriaId, 'name' => 'Vorarlberg', 'code' => 'V'],
                ['country_id' => $austriaId, 'name' => 'Burgenland', 'code' => 'B'],
            ]);
        }

        // Insert major German cities (sample data)
        $badenWuerttembergId = DB::table('states')->where('name', 'Baden-Württemberg')->value('id');
        if ($badenWuerttembergId) {
            DB::table('cities')->insert([
                ['state_id' => $badenWuerttembergId, 'name' => 'Stuttgart', 'zip_code' => '70173'],
                ['state_id' => $badenWuerttembergId, 'name' => 'Mannheim', 'zip_code' => '68159'],
                ['state_id' => $badenWuerttembergId, 'name' => 'Karlsruhe', 'zip_code' => '76133'],
                ['state_id' => $badenWuerttembergId, 'name' => 'Freiburg', 'zip_code' => '79098'],
                ['state_id' => $badenWuerttembergId, 'name' => 'Heidelberg', 'zip_code' => '69115'],
            ]);
        }

        $bayernId = DB::table('states')->where('name', 'Bayern')->value('id');
        if ($bayernId) {
            DB::table('cities')->insert([
                ['state_id' => $bayernId, 'name' => 'München', 'zip_code' => '80331'],
                ['state_id' => $bayernId, 'name' => 'Nürnberg', 'zip_code' => '90402'],
                ['state_id' => $bayernId, 'name' => 'Augsburg', 'zip_code' => '86150'],
                ['state_id' => $bayernId, 'name' => 'Regensburg', 'zip_code' => '93047'],
                ['state_id' => $bayernId, 'name' => 'Würzburg', 'zip_code' => '97070'],
            ]);
        }

        $berlinId = DB::table('states')->where('name', 'Berlin')->value('id');
        if ($berlinId) {
            DB::table('cities')->insert([
                ['state_id' => $berlinId, 'name' => 'Berlin', 'zip_code' => '10115'],
            ]);
        }

        $hamburgId = DB::table('states')->where('name', 'Hamburg')->value('id');
        if ($hamburgId) {
            DB::table('cities')->insert([
                ['state_id' => $hamburgId, 'name' => 'Hamburg', 'zip_code' => '20095'],
            ]);
        }

        $nrwId = DB::table('states')->where('name', 'Nordrhein-Westfalen')->value('id');
        if ($nrwId) {
            DB::table('cities')->insert([
                ['state_id' => $nrwId, 'name' => 'Köln', 'zip_code' => '50667'],
                ['state_id' => $nrwId, 'name' => 'Düsseldorf', 'zip_code' => '40210'],
                ['state_id' => $nrwId, 'name' => 'Dortmund', 'zip_code' => '44135'],
                ['state_id' => $nrwId, 'name' => 'Essen', 'zip_code' => '45127'],
                ['state_id' => $nrwId, 'name' => 'Duisburg', 'zip_code' => '47051'],
                ['state_id' => $nrwId, 'name' => 'Bochum', 'zip_code' => '44787'],
                ['state_id' => $nrwId, 'name' => 'Wuppertal', 'zip_code' => '42103'],
                ['state_id' => $nrwId, 'name' => 'Bielefeld', 'zip_code' => '33602'],
                ['state_id' => $nrwId, 'name' => 'Bonn', 'zip_code' => '53111'],
                ['state_id' => $nrwId, 'name' => 'Münster', 'zip_code' => '48143'],
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cities');
        Schema::dropIfExists('states');
        Schema::dropIfExists('countries');
    }
};
