<?php
namespace App\Http\Controllers;
use App\Models\Business;
use App\Models\Website;
use App\Models\WebsiteSection;
use App\Services\SourceCollector;
use App\Services\GeminiWebsiteGenerator;
use Illuminate\Http\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Str;

class WebsiteController extends Controller
{
    public function generate(Business $business, SourceCollector $collector, GeminiWebsiteGenerator $ai){
        set_time_limit(180);
        $evidence=$collector->collect($business);
        $owner=['name'=>$business->name,'city'=>$business->city,'description'=>$business->description,'phone'=>$business->phone,'email'=>$business->email,'address'=>$business->address,'owner_notes'=>$business->identity_notes];
        try {
            $result = $ai->generate($owner, $evidence);
        } catch (RequestException $e) {
            if ($e->response->status() === 429) {
                return back()->with('warning', 'AI quota exceeded. Your business information is saved. Please try AI generation later.');
            }
            return back()->with('warning', 'AI service is temporarily unavailable. Please try again later.');
        }
        $website=Website::firstOrCreate(['business_id'=>$business->id],['slug'=>Str::slug($business->name).'-'.$business->id]);
        foreach(($result['sections']??[]) as $i=>$s){
            if(empty($s['key'])) continue;
            WebsiteSection::updateOrCreate(['website_id'=>$website->id,'section_key'=>$s['key']],['title'=>$s['title']??ucfirst($s['key']),'content'=>$s['content']??'','sort_order'=>$i]);
        }
        foreach(($result['questions']??[]) as $q) $business->facts()->create(['fact_key'=>'owner_question','fact_value'=>$q,'status'=>'needs_confirmation']);
        foreach(($result['conflicts']??[]) as $c) $business->facts()->create(['fact_key'=>$c['fact']??'conflict','fact_value'=>json_encode($c['values']??[]),'status'=>'conflict','notes'=>'Resolve with business owner before publishing.']);
        return redirect()->route('websites.edit',$business)->with('success','Website draft generated. Review all content before publishing.');
    }
    public function edit(Business $business){ $website=$business->website()->with('sections')->firstOrFail(); return view('websites.editor',compact('business','website')); }
    public function updateSection(Request $r, WebsiteSection $section){
        $data=$r->validate(['title'=>'required|string|max:150','content'=>'nullable|string|max:12000']);
        $section->update($data); return back()->with('success','Section saved.');
    }
    public function regenerateSection(WebsiteSection $section, SourceCollector $collector, GeminiWebsiteGenerator $ai){
        set_time_limit(180);
        $website=$section->website; $business=$website->business;
        $evidence=$collector->collect($business);
        try {
            $result = $ai->regenerate(
                ['name'=>$business->name,'city'=>$business->city,'description'=>$business->description,'phone'=>$business->phone,'email'=>$business->email,'address'=>$business->address],
                $evidence,
                $section->section_key,
                $section->content
            );
        } catch (RequestException $e) {
            if ($e->response->status() === 429) {
                return back()->with('warning', 'AI quota exceeded. You can still edit and save this section manually.');
            }
            return back()->with('warning', 'AI service is temporarily unavailable. Please try again later.');
        }
        $new=collect($result['sections']??[])->firstWhere('key',$section->section_key);
        if($new) $section->update(['title'=>$new['title']??$section->title,'content'=>$new['content']??$section->content]);
        return back()->with('success','Section regeneration completed. Verify the result.');
    }
    public function confirmFact(\App\Models\BusinessFact $fact){
        $fact->update(['status'=>'confirmed']);
        return back()->with('success','This item was marked as reviewed by the owner.');
    }
    public function publish(Business $business){
        $website=$business->website()->with('sections')->firstOrFail();
        if($business->facts()->whereIn('status',['conflict','needs_confirmation'])->exists()) return back()->with('warning','Resolve pending questions and conflicts before publishing. Review the business details and mark confirmed facts manually before enabling publication.');
        $website->update(['is_published'=>true,'published_at'=>now()]);
        return back()->with('success','Website published: '.route('websites.public',$website->slug));
    }
    public function publicShow(string $slug){
        $website=Website::where('slug',$slug)->where('is_published',true)->with('business','sections')->firstOrFail();
        return view('websites.public',compact('website'));
    }
}
