<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    use HasFactory;

    protected $table = 'pengaturan';

    protected $fillable = [
        'kunci',
        'nilai',
    ];

    public static function getVal(string $key, string $default = ''): string
    {
        $item = self::where('kunci', $key)->first();
        return $item ? ($item->nilai ?? $default) : $default;
    }

    public static function setVal(string $key, ?string $value): void
    {
        self::updateOrCreate(
            ['kunci' => $key],
            ['nilai' => $value]
        );
    }
}
