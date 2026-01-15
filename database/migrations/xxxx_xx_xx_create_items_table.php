public function up(): void
{
    Schema::create('items', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->integer('quantity')->default(0);
        $table->timestamps();
    });
}
