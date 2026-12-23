<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnToFaqTable extends Migration
{
    public function up()
    {
        Schema::table('faqs', function (Blueprint $table) {

            $table->text('video_id')->after('answer')->nullable();
        });
    }

    public function down()
    {
        Schema::table('faqs', function (Blueprint $table) {
            $table->dropColumn([
                'video_id',
            ]);

        });
    }
}
