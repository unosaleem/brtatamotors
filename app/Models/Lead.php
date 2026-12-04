<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    protected $fillable = [
        'model',
        'selected_offer_id',
        'name',
        'city',
        'mobile',
        'email',
        'vehicle_reg_no',
        'enquiry_type',
        'source',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'status',
        'crm_status',
        'crm_response',
        'crm_synced_at',
        'notes',
    ];

    protected $casts = [
        'crm_synced_at' => 'datetime',
    ];

    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class, 'selected_offer_id');
    }
}
