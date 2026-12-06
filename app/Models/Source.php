<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Source extends Model {
    protected $fillable = ['business_id','type','url','file_path','original_name','extracted_text','status','error_message','metadata'];
    protected $casts = ['metadata'=>'array'];
    public function business(){ return $this->belongsTo(Business::class); }
}
