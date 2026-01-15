use App\Models\Item;
use App\Models\InventoryLog;
use Illuminate\Http\Request;

public function addStock(Request $request)
{
    $request->validate([
        'items' => 'required|array',
        'items.*.id' => 'required|exists:items,id',
        'items.*.qty' => 'required|integer|min:1',
    ]);

    foreach ($request->items as $i) {
        $item = Item::find($i['id']);
        $old = $item->quantity;

        $item->quantity += $i['qty'];
        $item->save();

        InventoryLog::create([
            'item_id' => $item->id,
            'change_type' => 'add',
            'amount' => $i['qty'],
            'old_quantity' => $old,
            'new_quantity' => $item->quantity
        ]);
    }

    return response()->json(['message' => 'Stock added successfully']);
}
