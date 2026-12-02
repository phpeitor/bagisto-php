<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Peru's 25 departments as country states, so addresses and checkout show a closed
 * list (it used to be free text: "Lima", "LIMA", "SJL", "chiclayo"...).
 *
 * Like the other countries in Bagisto, code = name. "Lima" stays the same value
 * customers already typed. Provinces and districts live in public/ux/ubigeo-pe.json
 * (loaded by public/ux/ubigeo-pe.js) and are saved as "District, Province" in city.
 */
return new class extends Migration
{
    protected array $departments = [
        'Amazonas', 'Áncash', 'Apurímac', 'Arequipa', 'Ayacucho', 'Cajamarca', 'Callao',
        'Cusco', 'Huancavelica', 'Huánuco', 'Ica', 'Junín', 'La Libertad', 'Lambayeque',
        'Lima', 'Loreto', 'Madre de Dios', 'Moquegua', 'Pasco', 'Piura', 'Puno',
        'San Martín', 'Tacna', 'Tumbes', 'Ucayali',
    ];

    public function up(): void
    {
        $countryId = DB::table('countries')->where('code', 'PE')->value('id');

        if (! $countryId) {
            return;
        }

        foreach ($this->departments as $name) {
            DB::table('country_states')->updateOrInsert(
                ['country_code' => 'PE', 'code' => $name],
                ['country_id' => $countryId, 'default_name' => $name]
            );
        }
    }

    public function down(): void
    {
        DB::table('country_states')
            ->where('country_code', 'PE')
            ->whereIn('code', $this->departments)
            ->delete();
    }
};
