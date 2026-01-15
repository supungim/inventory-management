class Item extends Model
{
    protected $fillable = ['name', 'quantity'];

    public function logs()
    {
        return $this->hasMany(InventoryLog::class);
    }
}
