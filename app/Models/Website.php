<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Website extends Model {
    protected $fillable = ['business_id','slug','theme','is_published','published_at'];
    protected $casts = ['is_published'=>'boolean','published_at'=>'datetime'];
    public function sections(){ return $this->hasMany(WebsiteSection::class); }
    public function business(){ return $this->belongsTo(Business::class); }
}
