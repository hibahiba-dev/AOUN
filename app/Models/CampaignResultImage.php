<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignResultImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_result_id',
        'image_path',
    ];

    public function campaignResult()
    {
        return $this->belongsTo(CampaignResult::class);
    }
}

