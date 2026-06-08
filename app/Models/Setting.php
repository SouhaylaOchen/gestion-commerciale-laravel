<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'company_name', 'company_slogan',
        'company_email', 'company_phone', 'company_phone2',
        'company_address', 'company_city',
        'company_ice', 'company_rc', 'company_if',
        'company_logo', 'currency',
        'invoice_prefix', 'invoice_footer',
    ];

    // Helper static للحصول على الإعدادات
    public static function get(): self
    {
        return static::firstOrCreate([], [
            'company_name' => 'COGEMOR',
            'currency'     => 'MAD',
            'invoice_prefix' => 'FAC',
        ]);
    }
}