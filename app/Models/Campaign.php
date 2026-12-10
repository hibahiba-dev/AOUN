<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'association_id',
        'title',
        'description',
        'target_amount',
        'start_date',
        'end_date',
        'image',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'target_amount' => 'decimal:2',
    ];

    public function association()
    {
        return $this->belongsTo(Association::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

   public function result()
    {
        return $this->hasOne(CampaignResult::class);
    }
}
