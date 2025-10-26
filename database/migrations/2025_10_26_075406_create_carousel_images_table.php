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
            Schema::create('carousel_images', function (Blueprint $table) {
                $table->id();
                $table->string('path'); // สำหรับเก็บที่อยู่ของไฟล์รูปภาพ
                $table->string('caption')->nullable(); // สำหรับเก็บคำบรรยาย (อนุญาตให้เป็นค่าว่างได้)
                $table->timestamps();
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::dropIfExists('carousel_images');
        }
    };
    
