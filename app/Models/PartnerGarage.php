<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PartnerGarage extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'owner_name',
        'phone',
        'address',
        'latitude',
        'longitude',
        'status',
        'image',
    ];

    public function getImageUrlAttribute()
    {
        return $this->image ? Storage::url($this->image) : null;
    }

    protected static function booted(): void
    {
        static::creating(function (self $record) {
            $record->slug = Str::slug($record->name) . '-' . Str::random(4);
        });
    }
}
