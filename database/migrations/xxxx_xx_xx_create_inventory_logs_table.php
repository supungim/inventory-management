public function up(): void
{
    Schema::create('inventory_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('item_id')->constrained()->onDelete('cascade');
        $table->enum('change_type', ['add', 'deduct']);
        $table->integer('amount');
        $table->integer('old_quantity');
        $table->integer('new_quantity');
        $table->timestamps();
    });
}
