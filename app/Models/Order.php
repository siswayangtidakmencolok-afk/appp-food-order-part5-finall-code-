class Order extends Model
{
    protected $fillable = [
        'customer_name','customer_phone','customer_address','total_price','status'
    ];

    public function items() {
        return $this->hasMany(OrderItem::class);
    }
}
