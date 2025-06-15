    <?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration
    {
        public function up()
        {
            Schema::create('child_guardian', function (Blueprint $table) {
                $table->id();
                $table->foreignId('child_id')->constrained('children');
                $table->foreignId('guardian_id')->constrained('guardians');
                $table->string('relationship');
                $table->boolean('is_authorized')->default(true);
                $table->timestamps();

                $table->unique(['child_id', 'guardian_id']);
            });
        }

        public function down()
        {
            Schema::dropIfExists('child_guardian');
        }
    };
