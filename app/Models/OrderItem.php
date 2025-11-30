class OrderItem extends Model
{
    protected $fillable = ['order_id','menu_id','nama','harga','qty'];

    public function order() {
        return $this->belongsTo(Order::class);
    }
}
