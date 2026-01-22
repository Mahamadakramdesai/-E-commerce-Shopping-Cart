# -E-commerce-Shopping-Cart
 E-commerce Shopping Cart


git clone https://github.com/Mahamadakramdesai/-E-commerce-Shopping-Cart.git
cd -E-commerce-Shopping-Cart

composer install
npm install && npm run dev

cp .env.example .env
php artisan key:generate

php artisan migrate --seed
php artisan queue:work
php artisan serve

1️⃣ Authentication Flow

User

Registers / logs in

Developer

Uses Laravel starter kit auth

Every cart & order is linked via user_id

No session/localStorage cart

2️⃣ Product Listing

User

Sees all products with price & stock

Developer

Product model

Controller fetches products

Passed to Vue component via Inertia

Product::select('id','name','price','stock_quantity')->get();

3️⃣ Add to Cart

User

Clicks “Add to Cart”

Developer

API request → CartController@add

Flow:

Get user cart or create one

Check stock

If product exists → increment quantity

Else → create cart item

Cart::firstOrCreate(['user_id' => auth()->id()]);


✅ Cart stored in DB
✅ Always user-specific

4️⃣ Update Cart Quantity

User

Clicks + or -

Developer

Vue → router.post('/cart/update')

Backend:

Increase / decrease quantity

Prevent quantity < 1

Prevent quantity > stock

if ($type === 'increment') {
    $item->increment('quantity');
}

5️⃣ Remove Item from Cart

User

Clicks remove ❌

Developer

CartController@remove

Deletes cart item by ID

Redirects back with success message

$cartItem->delete();

6️⃣ Place Order (Most Important)

User

Clicks “Place Order”

Developer

OrderService@placeOrder

Wrapped in DB transaction

Inside Transaction

Lock products (lockForUpdate)

Validate stock

Create order

Create order items

Decrement stock

Clear cart

DB::transaction(function () {
   // stock check
   // order create
   // stock reduce
});


✅ Prevents race conditions
✅ No overselling

7️⃣ Low Stock Job

User

No UI impact

Developer

After stock decrement:

If stock < 5 → dispatch job

Job sends email to admin

dispatch(new LowStockJob($product));


✅ Async
✅ Queue-based

8️⃣ Daily Sales Report (Cron)

User

No interaction

Developer

Scheduled command runs daily

Fetches today’s orders

Sends summary email

$schedule->command('report:daily-sales')->dailyAt('21:00');

🧠 Mental Model (Easy to Remember)
User → Vue → Controller → Service → DB
                       ↓
                    Jobs / Queue