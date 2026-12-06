<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Business extends Model {
    protected $fillable = ['name','city','description','phone','email','address','website_url','social_links','google_business_url','identity_notes'];
    protected $casts = ['social_links' => 'array'];
    public function sources(): HasMany { return $this->hasMany(Source::class); }
    public function facts(): HasMany { return $this->hasMany(BusinessFact::class); }
    public function website() { return $this->hasOne(Website::class); }
}
