class OrderController extends Controller
{
    public function index() {
        $orders = Order::latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function show($id) {
        $order = Order::with('items')->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    public function orderNow($id)
{
    $menu = Menu::findOrFail($id);

    // buat order
    $order = Order::create([
        'customer_name' => 'Guest',
        'customer_phone' => '-',
        'customer_address' => '-',
        'total_price' => $menu->harga,
        'status' => 'pending',
    ]);

    // buat item order
    OrderItem::create([
        'order_id' => $order->id,
        'menu_id' => $menu->id,
        'nama' => $menu->nama,
        'harga' => $menu->harga,
        'qty' => 1,
    ]);

    return redirect()->route('orders.show', $order->id)
        ->with('success', 'Pesanan berhasil dibuat!');

    public function store(Request $request)
{
    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return redirect()->back()->with('error', 'Keranjang kosong!');
    }

    // Hitung total harga
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['qty'];
    }

    // Buat order
    $order = Order::create([
        'customer_name' => 'Guest',
        'customer_phone' => '-',
        'customer_address' => '-',
        'total_price' => $total,
        'status' => 'pending',
    ]);

    // Simpan semua item dalam order_items
    foreach ($cart as $menuId => $item) {
        \App\Models\OrderItem::create([
            'order_id' => $order->id,
            'menu_id' => $menuId,
            'nama' => $item['name'],
            'harga' => $item['price'],
            'qty' => $item['qty'],
        ]);
    }

    // kosongkan keranjang
    session()->forget('cart');

    return redirect()->route('orders.show', $order->id)
                     ->with('success', 'Pesanan berhasil dibuat!');
}

