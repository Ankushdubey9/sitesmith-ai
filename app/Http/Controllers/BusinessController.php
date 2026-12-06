<?php
namespace App\Http\Controllers;
use App\Models\Business;
use App\Models\Source;
use App\Services\PdfTextExtractor;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    public function index(){ $businesses=Business::latest()->get(); return view('dashboard.index',compact('businesses')); }
    public function create(){ return view('businesses.create'); }
    public function store(Request $r){
        $data=$r->validate(['name'=>'required|string|max:150','city'=>'required|string|max:120','description'=>'nullable|string|max:3000','phone'=>'nullable|string|max:40','email'=>'nullable|email|max:150','address'=>'nullable|string|max:500','website_url'=>'nullable|url|max:500','google_business_url'=>'nullable|url|max:500','instagram'=>'nullable|url','facebook'=>'nullable|url','linkedin'=>'nullable|url','owner_notes'=>'nullable|string|max:3000']);
        $social=array_filter(['instagram'=>$data['instagram']??null,'facebook'=>$data['facebook']??null,'linkedin'=>$data['linkedin']??null]);
        $business=Business::create(['name'=>$data['name'],'city'=>$data['city'],'description'=>$data['description']??null,'phone'=>$data['phone']??null,'email'=>$data['email']??null,'address'=>$data['address']??null,'website_url'=>$data['website_url']??null,'google_business_url'=>$data['google_business_url']??null,'social_links'=>$social,'identity_notes'=>$data['owner_notes']??null]);
        return redirect()->route('businesses.show',$business)->with('success','Business profile created.');
    }
    public function show(Business $business){ $business->load('sources','facts','website.sections'); return view('businesses.show',compact('business')); }
    public function upload(Request $r, Business $business, PdfTextExtractor $pdf){
        $r->validate(['files'=>'required|array','files.*'=>'file|max:10240|mimes:pdf,jpg,jpeg,png,webp']);
        foreach($r->file('files') as $file){
            $path=$file->store('business-sources');
            $type=$file->getClientOriginalExtension()==='pdf'?'pdf':'image';
            $text=$type==='pdf'?$pdf->extract($file->getRealPath()):null;
            Source::create(['business_id'=>$business->id,'type'=>$type,'file_path'=>$path,'original_name'=>$file->getClientOriginalName(),'extracted_text'=>$text,'status'=>$type==='pdf'?'extracted':'uploaded']);
        }
        return back()->with('success','Files uploaded. PDF text was extracted where possible.');
    }
}
