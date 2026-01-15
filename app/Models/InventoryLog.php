class InventoryLog extends Model
{
    protected $fillable = [
        'item_id',
        'change_type',
        'amount',
        'old_quantity',
        'new_quantity'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
