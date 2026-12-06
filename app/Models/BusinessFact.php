<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class BusinessFact extends Model {
    protected $fillable = ['business_id','source_id','fact_key','fact_value','status','notes'];
    public function source(){ return $this->belongsTo(Source::class); }
}
