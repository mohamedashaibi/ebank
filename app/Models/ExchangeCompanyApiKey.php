<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ExchangeCompanyApiKey extends Model
{
    protected $fillable = ['exchange_company_id', 'name', 'key'];

    protected $hidden = ['key'];

    public function exchangeCompany(): BelongsTo
    {
        return $this->belongsTo(ExchangeCompany::class);
    }

    public static function generateKey(): string
    {
        return 'fcms_'.Str::random(48);
    }
}
