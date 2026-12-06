<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class WebsiteSection extends Model {
    protected $fillable = ['website_id','section_key','title','content','sort_order','is_visible'];
    protected $casts = ['is_visible'=>'boolean'];
    public function website(){ return $this->belongsTo(Website::class); }
}
