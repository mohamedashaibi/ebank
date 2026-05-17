<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bank extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'cbl_key', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function exchangeCompanies(): HasMany
    {
        return $this->hasMany(ExchangeCompany::class, 'bank_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'bank_id');
    }
}
