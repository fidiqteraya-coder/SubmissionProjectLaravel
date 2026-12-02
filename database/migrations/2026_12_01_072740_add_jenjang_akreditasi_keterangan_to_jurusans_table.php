public function up(): void
{
    Schema::table('jurusans', function (Blueprint $table) {
        $table->string('jenjang', 20)->nullable();
        $table->string('akreditasi', 10)->nullable();
        $table->text('keterangan')->nullable();
    });
}

public function down(): void
{
    Schema::table('jurusans', function (Blueprint $table) {
        $table->dropColumn(['jenjang', 'akreditasi', 'keterangan']);
    });
}