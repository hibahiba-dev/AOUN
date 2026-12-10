<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id',
        'result_description',
        'collected_amount',
        'evidence_file',
        'published_at',
    ];

    protected $casts = [
        'collected_amount' => 'decimal:2',
        'published_at' => 'date',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function images()
    {
        return $this->hasMany(CampaignResultImage::class);
    }
}
