<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->string('image')->nullable();
            $table->unsignedBigInteger('likes')->nullable();
            $table->boolean('is_publisher')->default(1);
            $table->timestamps();

            $table->softDeletes();

            //$table->bigInteger('category_id')->nullable();
            //связь 1 ко многим
            $table->foreignId('category_id')->nullable()->constrained('categories');

            $table->index('category_id', 'post_category_idx');

            //связь 1 ко многим
           // $table->foreign('category_id', 'comment_category_fk')->on('categories')->references('id');
            //$table->foreignId('category_id')->constrained('categories', 'id')->onDelete('cascade');
           // $table->foreignId('category_id')->constrained('categories');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
