<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('websites', function(Blueprint $t){ $t->id(); $t->foreignId('business_id')->unique()->constrained()->cascadeOnDelete(); $t->string('slug')->unique(); $t->string('theme')->default('clean'); $t->boolean('is_published')->default(false); $t->timestamp('published_at')->nullable(); $t->timestamps(); }); } public function down(): void { Schema::dropIfExists('websites'); } };
