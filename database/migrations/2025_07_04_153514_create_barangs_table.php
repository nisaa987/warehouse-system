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
            Schema::create('barangs', function (Blueprint $table) {
                $table->id();
                $table->date('tanggal');
                $table->string('nama_barang');
                $table->integer('stok')->default(0);
                $table->string('satuan_barang')->nullable();
                $table->string('foto_barang')->nullable();
                $table->timestamps();
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::dropIfExists('barangs');
        }
    };
