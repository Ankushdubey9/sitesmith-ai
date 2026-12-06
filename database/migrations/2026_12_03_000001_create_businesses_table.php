<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('businesses', function(Blueprint $t){
$t->id(); $t->string('name'); $t->string('city'); $t->text('description')->nullable(); $t->string('phone')->nullable(); $t->string('email')->nullable(); $t->text('address')->nullable(); $t->string('website_url')->nullable(); $t->json('social_links')->nullable(); $t->string('google_business_url')->nullable(); $t->text('identity_notes')->nullable(); $t->timestamps();
}); } public function down(): void { Schema::dropIfExists('businesses'); } };
