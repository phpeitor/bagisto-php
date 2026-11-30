<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ComplaintBookEntry extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'correlative',
        'type',
        'document_type',
        'document_number',
        'last_name',
        'first_name',
        'address',
        'phone',
        'email',
        'good_type',
        'good_description',
        'claimed_amount',
        'detail',
        'request',
        'status',
        'admin_notes',
        'attended_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'attended_at' => 'datetime',
    ];

    /**
     * Creates a complaint with the next correlative of the current year, e.g. "0001-2026".
     *
     * The year's counter row is locked (SELECT ... FOR UPDATE) for the whole
     * transaction, so concurrent submissions get consecutive numbers and a
     * deleted complaint never makes a number be handed out twice.
     */
    public static function createWithCorrelative(array $data): self
    {
        return DB::transaction(function () use ($data) {
            $year = now()->year;

            DB::table('complaint_book_sequences')->insertOrIgnore([
                'year'        => $year,
                'last_number' => 0,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            $lastNumber = DB::table('complaint_book_sequences')
                ->where('year', $year)
                ->lockForUpdate()
                ->value('last_number');

            $number = $lastNumber + 1;

            DB::table('complaint_book_sequences')
                ->where('year', $year)
                ->update([
                    'last_number' => $number,
                    'updated_at'  => now(),
                ]);

            return static::create(array_merge($data, [
                'correlative' => sprintf('%04d-%d', $number, $year),
            ]));
        });
    }
}
