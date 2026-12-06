@extends('layouts.app') @section('title','Add business')
@section('content')
<div class="max-w-3xl"><a href="{{ route('home') }}" class="text-indigo-600">← Dashboard</a><h1 class="text-3xl font-bold mt-4">Tell us about your business</h1><p class="text-slate-500 mt-2 mb-6">Only provide details you know are accurate. Missing information can be added later.</p>
<form method="POST" action="{{ route('businesses.store') }}" class="bg-white border rounded-2xl p-6 grid md:grid-cols-2 gap-4">@csrf
@foreach(['name'=>'Business name','city'=>'City','phone'=>'Phone (optional)','email'=>'Email (optional)','address'=>'Address (optional)','website_url'=>'Official website URL','google_business_url'=>'Google Business listing URL','instagram'=>'Instagram URL','facebook'=>'Facebook URL','linkedin'=>'LinkedIn URL'] as $key=>$label)<label class="text-sm font-medium">{{ $label }}<input name="{{ $key }}" value="{{ old($key) }}" class="mt-1 w-full border rounded-lg p-3" {{ in_array($key,['name','city'])?'required':'' }}></label>@endforeach
<label class="md:col-span-2 text-sm font-medium">Business description / services (optional)<textarea name="description" rows="3" class="mt-1 w-full border rounded-lg p-3">{{ old('description') }}</textarea></label>
<label class="md:col-span-2 text-sm font-medium">Additional owner-provided notes<textarea name="owner_notes" rows="3" class="mt-1 w-full border rounded-lg p-3" placeholder="Paste confirmed services, timings, prices or other details."></textarea></label>
<div class="md:col-span-2"><button class="bg-indigo-600 text-white px-6 py-3 rounded-lg">Create business profile</button></div></form></div>
@endsection
