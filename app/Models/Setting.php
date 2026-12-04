<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'meta_title',
        'meta_description',
        'meta_keywords',
        'phone',
        'whatsapp_number',
        'email',
        'address',
        'showroom_address',
        'service_address',
        'working_hours',
        'service_hours',
        'gtm_id',
        'facebook_url',
        'instagram_url',
        'linkedin_url',
        'crm_make',
    ];

    /**
     * Singleton instance helper with BR Tata Motors defaults.
     */
    public static function current(): self
    {
        return static::firstOrCreate([], [
            'meta_title' => 'BR Tata Motors | Think Tata Motors Think BR - Best Deals in Lucknow',
            'meta_description' => 'Explore Tata Motors SUVs, sedans, hatchbacks & EVs at BR Tata Motors Lucknow. Book test drives, request on-road quotes, and book authorized Tata service.',
            'meta_keywords' => 'BR Tata Motors, Tata Motors Lucknow, Tata Punch, Tata Nexon, Tata Tiago, Tata Altroz, Tata Harrier, Tata Safari, Tata Curvv, Tata Service Lucknow',
            'phone' => '+91 82380 80088',
            'whatsapp_number' => '919236359524',
            'email' => 'marketing@beeaar.com',
            'address' => 'BR Tata Motors means fixed right, priced right and right on time! Authorized Tata Motors Sales & Service Dealership in Lucknow.',
            'showroom_address' => 'UGF & FF, Crescent Mall & Heights, Golfcity Park, Sushant Golf City, Lucknow 226002',
            'service_address' => 'Near Ravindralay, Opposite Railway Station, Cash and Pay Colony, Charbagh, Lucknow, Uttar Pradesh 226004',
            'working_hours' => 'Mon – Sun · 10:00 AM – 7:00 PM',
            'service_hours' => 'Mon – Sun · 9:30 AM – 6:30 PM',
            'gtm_id' => 'GTM-54DCHZKW',
            'facebook_url' => 'https://www.facebook.com/brtatamotors',
            'instagram_url' => 'https://www.instagram.com/brtatamotors',
            'linkedin_url' => 'https://www.linkedin.com/company/brtatamotors',
            'crm_make' => 'TATA',
        ]);
    }

    public function getCleanPhoneAttribute(): string
    {
        $phone = preg_replace('/[^0-9+]/', '', $this->phone ?? '');

        return $phone ?: '+918238080088';
    }

    public function getCleanWhatsappAttribute(): string
    {
        $wa = preg_replace('/[^0-9]/', '', $this->whatsapp_number ?? '');

        return $wa ?: '919236359524';
    }
}
