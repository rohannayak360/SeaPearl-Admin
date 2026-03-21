<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Session;


Route::get('/captcha', function() {
    // Generate a random 5-character string
    $captcha_text = strtoupper(substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 5));

    // Store in session
    Session::put('captcha', $captcha_text);

    // Create image
    $image = imagecreate(120, 40);
    $bg = imagecolorallocate($image, 255, 255, 255); // white background
    $text_color = imagecolorallocate($image, 15, 138, 99); // green text
    $font_size = 5;

    imagestring($image, $font_size, 15, 10, $captcha_text, $text_color);

    // Output image
    ob_start();
    imagepng($image);
    $image_data = ob_get_clean();
    imagedestroy($image);

    return response($image_data)->header('Content-Type', 'image/png');
});

/*
|--------------------------------------------------------------------------
| Root & Login Routes
|--------------------------------------------------------------------------
*/

// Root URL redirects to login
Route::get('/', [AuthController::class, 'showLoginForm']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/captcha-math', [AuthController::class, 'captchaMath'])->name('captcha.math');

// Logout
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Vendor Settings
|--------------------------------------------------------------------------
*/

Route::get('/settings', [SettingsController::class, 'index'])
    ->middleware('auth')
    ->name('settings.index');
Route::post('/settings', [SettingsController::class, 'store'])
    ->middleware('auth')
    ->name('settings.store');


/*
|--------------------------------------------------------------------------
| Room Routes
|--------------------------------------------------------------------------
*/
/*
|--------------------------------------------------------------------------
| Rooms
|--------------------------------------------------------------------------
*/

Route::prefix('room')->group(function () {

    Route::get('/all-rooms', function () {
        return view('room.all_rooms.roomindex');
    })->name('room.all');

    Route::get('/create', function () {
        // Create Room page (design-only: Blade view, no controller)
        return view('room.create_room.createroomindex');
    })->name('room.create');

    Route::get('/amenities', function () {
        return view('room.amenities.amenitiesindex');
    })->name('room.amenities');

    Route::get('/amenities/create', function () {
        return view('room.amenities.createamenities');
    })->name('room.amenities.create');

    Route::get('/bed-types', function () {
        return view('room.bed_types.bedtypesindex');
    })->name('room.bedtypes');

    Route::get('/bed-types/create', function () {
        return view('room.bed_types.createbed');
    })->name('room.bedtypes.create');

    Route::get('/coupons', function () {
        return view('room.coupons.couponindex');
    })->name('room.coupons');

    Route::get('/coupons/create', function () {
        return view('room.coupons.createcoupon');
    })->name('room.coupons.create');

    Route::get('/categories', function () {
        return view('room.room_category.roomcategoryindex');
    })->name('room.categories');

    Route::get('/categories/create', function () {
        return view('room.room_category.createroomcategory');
    })->name('room.categories.create');


    Route::get('/extra-services', function () {
        return view('room.extra_services.all_extra_servicesindex');
    })->name('room.extraservices');

    Route::get('/extra-services/create', function () {
        return view('room.extra_services.createextraservice');
    })->name('room.extraservices.create');

    // Route::get('/amenities/edit/{id}', function ($id) {

    //     $amenities = [
    //         1=>'King size bed',
    //         2=>'Breakfast',
    //         3=>'24/7 Room service',
    //         4=>'Bathtub',
    //         5=>'Wi Fi',
    //         6=>'Television',
    //         7=>'Coffee and tea',
    //         8=>'Telephone Service',
    //         9=>'Air Condition',
    //         10=>'Personal Locker',
    //         11=>'Minibar',
    //         12=>'Desk'
    //     ];

    //     $amenity = [
    //         'id'=>$id,
    //         'title'=>$amenities[$id] ?? 'Unknown Amenity'
    //     ];

    //     return view('room.amenities.edit', compact('amenity'));

    // })->name('room.amenities.edit');
    Route::get('/amenities/edit/{id}', function ($id) {

        $amenities = [

            1 => ['icon'=>'bi-bed-fill','serial'=>1,'title'=>['en'=>'King size bed','bn'=>'কিং সাইজ বেড','ar'=>'سرير كبير']],
            2 => ['icon'=>'bi-cup-hot','serial'=>2,'title'=>['en'=>'Breakfast','bn'=>'সকালের নাস্তা','ar'=>'إفطار']],
            3 => ['icon'=>'bi-bell','serial'=>3,'title'=>['en'=>'24/7 Room service','bn'=>'২৪/৭ রুম সার্ভিস','ar'=>'خدمة الغرف 24/7']],
            4 => ['icon'=>'bi-droplet','serial'=>4,'title'=>['en'=>'Bathtub','bn'=>'বাথটাব','ar'=>'حوض استحمام']],
            5 => ['icon'=>'bi-wifi','serial'=>5,'title'=>['en'=>'Wi Fi','bn'=>'ওয়াইফাই','ar'=>'واي فاي']],
            6 => ['icon'=>'bi-tv','serial'=>6,'title'=>['en'=>'Television','bn'=>'টেলিভিশন','ar'=>'تلفاز']],
            7 => ['icon'=>'bi-cup-straw','serial'=>7,'title'=>['en'=>'Coffee and tea','bn'=>'কফি এবং চা','ar'=>'قهوة وشاي']],
            8 => ['icon'=>'bi-telephone','serial'=>8,'title'=>['en'=>'Telephone Service','bn'=>'টেলিফোন সেবা','ar'=>'خدمة الهاتف']],
            9 => ['icon'=>'bi-snow','serial'=>9,'title'=>['en'=>'Air Condition','bn'=>'এয়ার কন্ডিশন','ar'=>'تكييف']],
            10 => ['icon'=>'bi-safe','serial'=>10,'title'=>['en'=>'Personal Locker','bn'=>'ব্যক্তিগত লকার','ar'=>'خزنة شخصية']],
            11 => ['icon'=>'bi-cup','serial'=>11,'title'=>['en'=>'Minibar','bn'=>'মিনিবার','ar'=>'ميني بار']],
            12 => ['icon'=>'bi-table','serial'=>12,'title'=>['en'=>'Desk','bn'=>'ডেস্ক','ar'=>'مكتب']],

        ];

        $amenity = $amenities[$id];

        return view('room.amenities.edit', compact('amenity','id'));

    })->name('room.amenities.edit');


    Route::get('/bed-types/edit/{id}', function ($id) {

        $bedtypes = [

            1 => ['icon'=>'bi-bed-fill','serial'=>1,'title'=>['en'=>'Single Bed','bn'=>'সিঙ্গেল বেড','ar'=>'سرير مفرد']],
            2 => ['icon'=>'bi-person','serial'=>2,'title'=>['en'=>'Double Bed','bn'=>'ডাবল বেড','ar'=>'سرير مزدوج']],
            3 => ['icon'=>'bi-people','serial'=>3,'title'=>['en'=>'Triple Bed','bn'=>'ট্রিপল বেড','ar'=>'سرير ثلاثي']],
            4 => ['icon'=>'bi-moon-stars','serial'=>4,'title'=>['en'=>'Queen Bed','bn'=>'কুইন বেড','ar'=>'سرير كوين']],

        ];

        $bed = $bedtypes[$id];

        return view('room.bed_types.editbedtype', compact('bed','id'));

    })->name('room.bedtypes.edit');


    Route::get('/coupons/edit/{id}', function ($id) {

        $coupons = [

            1 => [
                    'name'=>[
                        'en'=>'Winter Offer',
                        'bn'=>'শীতকালীন অফার',
                        'ar'=>'عرض الشتاء'
                        ],
                    'code'=>'WINTER20',
                    'status'=>'expired'
                ],

            2 => [
                    'name'=>[
                        'en'=>'30% Discount',
                        'bn'=>'৩০% ছাড়',
                        'ar'=>'خصم 30%'
                    ],
                    'code'=>'OFFER30',
                    'status'=>'expired'
                ],

            ];

            $coupon = $coupons[$id];

            return view('room.coupons.editcoupon', compact('coupon','id'));

        })->name('room.coupons.edit');


    Route::get('/categories/edit/{id}', function ($id) {

        $categories = [

            1 => [
                    'name'=>[
                        'en'=>'Single',
                        'bn'=>'সিঙ্গেল',
                        'ar'=>'فردي'
                    ],
                    'status'=>1
                ],

            2 => [
                    'name'=>[
                        'en'=>'Double',
                        'bn'=>'ডাবল',
                        'ar'=>'مزدوج'
                    ],
                    'status'=>1
                ],
            ];

            $category = $categories[$id];

                return view('room.room_category.editcategory', compact('category','id'));

        })->name('room.categories.edit');


    Route::get('/extra-services/edit/{id}', function ($id) {

        $service = [

            1=>[
                'name'=>['en'=>'Wellness & Spa','bn'=>'ওয়েলনেস ও স্পা','ar'=>'سبا وعافية'],
                'price'=>'10.00',
                'status'=>1
            ],

            2=>[
                'name'=>['en'=>'Room Clean','bn'=>'রুম পরিষ্কার','ar'=>'تنظيف الغرفة'],
                'price'=>'20.00',
                'status'=>1
            ],

            3=>[
                'name'=>['en'=>'Massage','bn'=>'ম্যাসাজ','ar'=>'تدليك'],
                'price'=>'15.00',
                'status'=>1
            ],

        ][$id];

            return view('room.extra_services.editextraservice', compact('service','id'));

    })->name('room.extraservices.edit');

    Route::get('/room/edit/{id}', function ($id) {

        $rooms = [
            ['id'=>1,'title'=>'Superior Room','cat'=>'Double','price'=>'650'],
            ['id'=>2,'title'=>'Accessible Room','cat'=>'Double','price'=>'550'],
            ['id'=>3,'title'=>'Signature Room','cat'=>'Double','price'=>'1050'],
            ['id'=>4,'title'=>'Sunrise Villa','cat'=>'Double','price'=>'400'],
            ['id'=>5,'title'=>'Sea View','cat'=>'Single','price'=>'300'],
            ['id'=>6,'title'=>'Luxury Villa','cat'=>'Double','price'=>'350'],
            ['id'=>7,'title'=>'Deluxe Rooms','cat'=>'Single','price'=>'250'],
            ['id'=>8,'title'=>'Eco-Friendly','cat'=>'Double','price'=>'250'],
            ['id'=>9,'title'=>'Corporate Center','cat'=>'Single','price'=>'250'],
            ['id'=>10,'title'=>'Party Center','cat'=>'Double','price'=>'250'],
        ];

        $room = collect($rooms)->firstWhere('id',$id);

        return view('room.all_rooms.edit', compact('room'));

    })->name('room.edit');

    });

/*
|--------------------------------------------------------------------------
| Pricing
|--------------------------------------------------------------------------
*/

Route::prefix('pricing')->group(function () {

    Route::get('/rules', function () {
        return view('pricing.rules.index');
    })->name('pricing.rules.index');

    Route::get('/rules/create', function () {
        return view('pricing.rules.create');
    })->name('pricing.rules.create');

    Route::get('/overrides', function () {
        return view('pricing.overrides.index');
    })->name('pricing.overrides.index');

    Route::get('/overrides/create', function () {
        // Pricing Override create page (UI only / no controller)
        return view('pricing.overrides.create');
    })->name('pricing.overrides.create');
});

/*
|--------------------------------------------------------------------------
| Restaurant
|--------------------------------------------------------------------------
*/
Route::prefix('restaurant')->name('restaurant.')->group(function () {

    Route::get('/dashboard', fn() => view('restaurant.resto-dashboard.index'))
        ->name('dashboard');

    Route::get('/analytics', fn() => view('restaurant.analytics.index'))->name('analytics');

    // Inventory landing page (design mode)
    Route::view('/inventory', 'restaurant.inventory.index', ['activeTab' => 'overview'])->name('inventory');

    Route::get('/menu', fn() => view('restaurant.menu.index'))->name('menu');

    Route::view('/orders', 'restaurant.orders.index')->name('orders');

    Route::view('/pos', 'restaurant.pos.index')->name('pos.index');

    Route::get('/qr-generator', fn() => view('restaurant.qr-generator.index'))->name('qr');

    Route::view('/reservations', 'restaurant.reservations.index')->name('reservations');

    Route::get('/settings', fn() => view('restaurant.settings.index'))->name('settings');
    Route::get('/staff', fn() => view('restaurant.staff.index'))->name('staff');
    Route::get('/table', fn() => view('restaurant.table.index'))->name('table');
    Route::get('/waitlist', fn() => view('restaurant.waitlist.index'))->name('waitlist');

});

Route::prefix('admin/inventory')
    ->name('admin.inventory.')
    ->group(function () {
        // Inventory tabs (design mode, same view with activeTab switch)
        Route::get('/', fn() => view('restaurant.inventory.index', ['activeTab' => 'ingredients']))->name('index');
        Route::get('/overview', fn() => view('restaurant.inventory.index', ['activeTab' => 'overview']))->name('overview');
        Route::post('/store', fn() => back()->with('success', 'Demo mode: item not saved.'))->name('store');
        Route::get('/menu-items', fn() => view('restaurant.inventory.index', ['activeTab' => 'menu']))->name('menu');
        Route::get('/ingredients', fn() => view('restaurant.inventory.index', ['activeTab' => 'ingredients']))->name('ingredients');
        Route::get('/movements', fn() => view('restaurant.inventory.index', ['activeTab' => 'movements']))->name('movements');
        Route::get('/orders', fn() => view('restaurant.inventory.index', ['activeTab' => 'orders']))->name('orders');
        Route::get('/waste', fn() => view('restaurant.inventory.index', ['activeTab' => 'waste']))->name('waste');
        Route::get('/alerts', fn() => view('restaurant.inventory.index', ['activeTab' => 'alerts']))->name('alerts');
    });

Route::put('/admin/ingredients/{id}', fn($id) => back()->with('success', "Demo mode: ingredient {$id} not updated."))
    ->name('admin.ingredients.update');

Route::post('/admin/ingredients/{id}/movement', fn($id) => back()->with('success', "Demo mode: movement for ingredient {$id} not saved."))
    ->name('admin.ingredients.movement');

Route::delete('/admin/ingredients/{id}', fn($id) => back()->with('success', "Demo mode: ingredient {$id} not deleted."))
    ->name('admin.ingredients.destroy');

Route::prefix('admin')->group(function () {
    Route::view('/reservations', 'restaurant.reservations.index')->name('admin.reservations.index');
});

Route::view('/admin/orders/export', 'restaurant.orders.index')->name('admin.orders.export');


/*
|--------------------------------------------------------------------------
| Bookings
|--------------------------------------------------------------------------
*/

Route::prefix('booking')->group(function () {

    Route::get('/all-bookings', function () {
        return view('booking.all_booking.bookingindex');
    })->name('booking.all');

    Route::get('/{booking}', function ($booking) {
        $bookings = [
            '590' => [
                'booking_id' => '#000000590',
                'time' => 'Feb 5, 2026 9:28 PM',
                'full_name' => 'q',
                'email' => 'admin@admin.com',
                'phone' => '+91 9876543210',
                'address' => 'Mumbai, India',
                'room' => 'Signature Room',
                'checkin' => 'Feb 5, 2026',
                'checkout' => 'Feb 6, 2026',
                'children' => 2,
                'adults' => 4,
                'rooms' => 4,
                'room_count' => 4,
                'price' => '1,285.00',
                'tax' => '60.00',
                'extra_services' => [],
                'base_rate' => '1,285.00',
                'nights' => 1,
                'room_subtotal' => '1,285.00',
                'extras_total' => '0.00',
                'discount' => '0.00',
                'service_fee' => '40.00',
                'processing_fee' => '20.00',
                'grand_total' => '1,405.00',
                'total_room_cost' => '1,285.00',
                'discount_amount' => '0.00',
                'tax_amount' => '60.00',
                'status' => 'Pending',
                'payment_method' => 'offline',
                'payment_status' => 'Awaiting payment',
                'gateway_type' => 'Offline',
            ],
            '579' => [
                'booking_id' => '#000000579',
                'time' => 'Feb 10, 2026 11:15 AM',
                'full_name' => 'asdasd dasas',
                'email' => 'guest579@example.com',
                'phone' => '+91 9988776655',
                'address' => 'Delhi, India',
                'room' => 'Accessible Room',
                'checkin' => 'Feb 10, 2026',
                'checkout' => 'Feb 12, 2026',
                'children' => 1,
                'adults' => 2,
                'rooms' => 2,
                'room_count' => 2,
                'price' => '1,922.50',
                'tax' => '96.13',
                'extra_services' => [],
                'base_rate' => '961.25',
                'nights' => 2,
                'room_subtotal' => '1,922.50',
                'extras_total' => '0.00',
                'discount' => '0.00',
                'service_fee' => '50.00',
                'processing_fee' => '25.00',
                'grand_total' => '2,093.63',
                'total_room_cost' => '1,922.50',
                'discount_amount' => '0.00',
                'tax_amount' => '96.13',
                'status' => 'Canceled',
                'payment_method' => 'paypal',
                'payment_status' => 'Canceled',
                'gateway_type' => 'Paypal',
            ],
            '578' => [
                'booking_id' => '#000000578',
                'time' => 'Feb 12, 2026 3:40 PM',
                'full_name' => 'AA',
                'email' => 'guest578@example.com',
                'phone' => '+91 9123456780',
                'address' => 'Bengaluru, India',
                'room' => 'Deluxe Rooms',
                'checkin' => 'Feb 12, 2026',
                'checkout' => 'Feb 13, 2026',
                'children' => 0,
                'adults' => 2,
                'rooms' => 1,
                'room_count' => 1,
                'price' => '287.50',
                'tax' => '14.38',
                'extra_services' => [],
                'base_rate' => '287.50',
                'nights' => 1,
                'room_subtotal' => '287.50',
                'extras_total' => '0.00',
                'discount' => '0.00',
                'service_fee' => '20.00',
                'processing_fee' => '10.00',
                'grand_total' => '331.88',
                'total_room_cost' => '287.50',
                'discount_amount' => '0.00',
                'tax_amount' => '14.38',
                'status' => 'Pending',
                'payment_method' => 'stripe',
                'payment_status' => 'Awaiting payment',
                'gateway_type' => 'Stripe',
            ],
            '451' => [
                'booking_id' => '#000000451',
                'time' => 'Feb 28, 2026 9:28 PM',
                'full_name' => 'Sathish Kumar',
                'email' => 'admin@admin.com',
                'phone' => '+91 7000000000',
                'address' => 'Nairobi kenya',
                'room' => 'Sunrise Villa',
                'checkin' => 'Feb 28, 2026',
                'checkout' => 'Mar 1, 2026',
                'children' => 3,
                'adults' => 6,
                'rooms' => 4,
                'room_count' => 4,
                'price' => '460.00',
                'tax' => '60.00',
                'extra_services' => [],
                'base_rate' => '400.00',
                'nights' => 1,
                'room_subtotal' => '400.00',
                'extras_total' => '0.00',
                'discount' => '0.00',
                'service_fee' => '40.00',
                'processing_fee' => '20.00',
                'grand_total' => '460.00',
                'total_room_cost' => '400.00',
                'discount_amount' => '0.00',
                'tax_amount' => '60.00',
                'status' => 'Pending',
                'payment_method' => 'offline',
                'payment_status' => 'Awaiting payment',
                'gateway_type' => 'Offline',
            ],
            '443' => [
                'booking_id' => '#000000443',
                'time' => 'Mar 3, 2026 1:05 PM',
                'full_name' => 'Veniam consequat',
                'email' => 'guest443@example.com',
                'phone' => '+91 9090909090',
                'address' => 'Chennai, India',
                'room' => 'Luxury Villa',
                'checkin' => 'Mar 3, 2026',
                'checkout' => 'Mar 5, 2026',
                'children' => 2,
                'adults' => 2,
                'rooms' => 1,
                'room_count' => 1,
                'price' => '805.00',
                'tax' => '40.25',
                'extra_services' => [],
                'base_rate' => '402.50',
                'nights' => 2,
                'room_subtotal' => '805.00',
                'extras_total' => '0.00',
                'discount' => '0.00',
                'service_fee' => '35.00',
                'processing_fee' => '15.00',
                'grand_total' => '895.25',
                'total_room_cost' => '805.00',
                'discount_amount' => '0.00',
                'tax_amount' => '40.25',
                'status' => 'Pending',
                'payment_method' => 'paypal',
                'payment_status' => 'Awaiting payment',
                'gateway_type' => 'Paypal',
            ],
            '441' => [
                'booking_id' => '#000000441',
                'time' => 'Mar 6, 2026 8:10 AM',
                'full_name' => 'qwewqewesdf',
                'email' => 'guest441@example.com',
                'phone' => '+91 9345678901',
                'address' => 'Kolkata, India',
                'room' => 'Accessible Room',
                'checkin' => 'Mar 6, 2026',
                'checkout' => 'Mar 7, 2026',
                'children' => 1,
                'adults' => 2,
                'rooms' => 1,
                'room_count' => 1,
                'price' => '649.75',
                'tax' => '32.49',
                'extra_services' => [],
                'base_rate' => '649.75',
                'nights' => 1,
                'room_subtotal' => '649.75',
                'extras_total' => '0.00',
                'discount' => '0.00',
                'service_fee' => '25.00',
                'processing_fee' => '10.00',
                'grand_total' => '717.24',
                'total_room_cost' => '649.75',
                'discount_amount' => '0.00',
                'tax_amount' => '32.49',
                'status' => 'Pending',
                'payment_method' => 'offline',
                'payment_status' => 'Awaiting payment',
                'gateway_type' => 'Offline',
            ],
        ];

        abort_unless(isset($bookings[$booking]), 404);

        return view('booking.all_booking.eyes', [
            'booking' => $bookings[$booking],
        ]);
    })->whereNumber('booking')->name('booking.show');

    Route::get('/create', function () {
        return view('booking.create_booking.new_booking');
    })->name('booking.create');

    Route::get('/create/guest-details', function () {
        return view('booking.create_booking.guest-details');
    })->name('booking.create.guest');

    Route::get('/create/payment', function () {
        return view('booking.create_booking.payment');
    })->name('booking.create.payment');

    Route::get('/paid_booking', function () {
        return view('booking.paid_booking.booking');
    })->name('booking.paidbooking');

    Route::get('/paid_booking/{booking}', function ($booking) {
        $bookings = [
            '353' => [
                'booking_id' => '#000000353',
                'time' => 'Jul 1, 2025 6:16 PM',
                'full_name' => 'Aarav',
                'email' => 'aaravmansuriya2511@gmail.com',
                'phone' => '8866086583',
                'address' => 'Aaruni',
                'room' => 'Luxury Villa',
                'checkin' => 'Jul 1, 2025',
                'checkout' => 'Jul 2, 2025',
                'children' => 2,
                'adults' => 4,
                'rooms' => 3,
                'room_count' => 3,
                'price' => '350.00',
                'tax' => '52.50',
                'extra_services' => [],
                'base_rate' => '350.00',
                'nights' => 1,
                'room_subtotal' => '350.00',
                'extras_total' => '0.00',
                'discount' => '0.00',
                'service_fee' => '35.00',
                'processing_fee' => '17.50',
                'grand_total' => '402.50',
                'total_room_cost' => '350.00',
                'discount_amount' => '0.00',
                'tax_amount' => '52.50',
                'status' => 'Confirmed',
                'payment_method' => 'stripe',
                'payment_status' => 'Success',
                'gateway_type' => 'Online',
            ],
        ];

        abort_unless(isset($bookings[$booking]), 404);

        return view('booking.paid_booking.eyes', [
            'booking' => $bookings[$booking],
        ]);
    })->whereNumber('booking')->name('booking.paid.show');

    Route::get('/cancelled_booking', function () {
        return view('booking.cancelled_booking.cancelledindex');
    })->name('booking.cancelledbooking');

    Route::get('/cancelled_booking/{booking}', function ($booking) {
        $bookings = [
            '579' => [
                'booking_id' => '#000000579',
                'time' => 'Jan 29, 2026 6:10 PM',
                'full_name' => 'asdasd dasas',
                'email' => 'mitra.uttam@gmail.com',
                'phone' => '+9836378881',
                'address' => '',
                'room' => 'Accessible Room',
                'checkin' => 'Feb 25, 2026',
                'checkout' => 'Feb 28, 2026',
                'children' => 1,
                'adults' => 1,
                'rooms' => 1,
                'room_count' => 1,
                'price' => '1,650.00',
                'tax' => '247.50',
                'extra_services' => [
                    ['name' => 'Wellness & Spa', 'price' => '10.00 x 1', 'total' => '10.00'],
                    ['name' => 'Massage', 'price' => '15.00 x 1', 'total' => '15.00'],
                ],
                'base_rate' => '550.00',
                'nights' => 3,
                'room_subtotal' => '1,650.00',
                'extras_total' => '25.00',
                'discount' => '0.00',
                'service_fee' => '165.00',
                'processing_fee' => '82.50',
                'grand_total' => '2,172.50',
                'total_room_cost' => '1,650.00',
                'discount_amount' => '0.00',
                'tax_amount' => '247.50',
                'status' => 'Canceled',
                'payment_method' => 'paypal',
                'payment_status' => 'Cancel',
                'gateway_type' => 'Online',
            ],
            '568' => [
                'booking_id' => '#000000568',
                'time' => 'Feb 10, 2026 1:25 PM',
                'full_name' => 'John Doe',
                'email' => 'john.doe@example.com',
                'phone' => '+91 8765432109',
                'address' => 'Goa, India',
                'room' => 'Sunrise Villa',
                'checkin' => 'Mar 2, 2026',
                'checkout' => 'Mar 3, 2026',
                'children' => 0,
                'adults' => 2,
                'rooms' => 1,
                'room_count' => 1,
                'price' => '820.00',
                'tax' => '123.00',
                'extra_services' => [],
                'base_rate' => '820.00',
                'nights' => 1,
                'room_subtotal' => '820.00',
                'extras_total' => '0.00',
                'discount' => '0.00',
                'service_fee' => '82.00',
                'processing_fee' => '41.00',
                'grand_total' => '1,066.00',
                'total_room_cost' => '820.00',
                'discount_amount' => '0.00',
                'tax_amount' => '123.00',
                'status' => 'Canceled',
                'payment_method' => 'stripe',
                'payment_status' => 'Cancel',
                'gateway_type' => 'Online',
            ],
            '551' => [
                'booking_id' => '#000000551',
                'time' => 'Feb 14, 2026 10:05 AM',
                'full_name' => 'Rahul Sharma',
                'email' => 'rahul@example.com',
                'phone' => '+91 9090912345',
                'address' => 'Pune, India',
                'room' => 'Sea View',
                'checkin' => 'Mar 10, 2026',
                'checkout' => 'Mar 11, 2026',
                'children' => 1,
                'adults' => 2,
                'rooms' => 1,
                'room_count' => 1,
                'price' => '640.00',
                'tax' => '96.00',
                'extra_services' => [],
                'base_rate' => '640.00',
                'nights' => 1,
                'room_subtotal' => '640.00',
                'extras_total' => '0.00',
                'discount' => '0.00',
                'service_fee' => '64.00',
                'processing_fee' => '32.00',
                'grand_total' => '832.00',
                'total_room_cost' => '640.00',
                'discount_amount' => '0.00',
                'tax_amount' => '96.00',
                'status' => 'Canceled',
                'payment_method' => 'offline',
                'payment_status' => 'Cancel',
                'gateway_type' => 'Offline',
            ],
        ];

        abort_unless(isset($bookings[$booking]), 404);

        return view('booking.cancelled_booking.eyes', [
            'booking' => $bookings[$booking],
        ]);
    })->whereNumber('booking')->name('booking.cancelled.show');

    Route::get('/booking-details', function () {
        return view('booking.awaiting_booking.awaitingbookingindex');
    })->name('booking.awaitingdetails');

    Route::get('/booking-details/{booking}', function ($booking) {
        $bookings = [
            '590' => [
                'booking_id' => '#000000590',
                'time' => 'Sep 1, 2025 2:15 PM',
                'full_name' => 'q',
                'email' => 'guest590@example.com',
                'phone' => '+91 9876501234',
                'address' => 'Mumbai, India',
                'room' => 'Signature Room',
                'checkin' => 'Sep 1, 2025',
                'checkout' => 'Sep 2, 2025',
                'children' => 1,
                'adults' => 2,
                'rooms' => 1,
                'room_count' => 1,
                'price' => '1,285.00',
                'tax' => '192.75',
                'extra_services' => [],
                'base_rate' => '1,285.00',
                'nights' => 1,
                'room_subtotal' => '1,285.00',
                'extras_total' => '0.00',
                'discount' => '0.00',
                'service_fee' => '128.50',
                'processing_fee' => '64.25',
                'grand_total' => '1,477.75',
                'total_room_cost' => '1,285.00',
                'discount_amount' => '0.00',
                'tax_amount' => '192.75',
                'status' => 'Pending',
                'payment_method' => 'offline',
                'payment_status' => 'Awaiting payment',
                'gateway_type' => 'Offline',
            ],
            '578' => [
                'booking_id' => '#000000578',
                'time' => 'Sep 1, 2025 4:30 PM',
                'full_name' => 'AA',
                'email' => 'guest578@example.com',
                'phone' => '+91 9123456780',
                'address' => 'Bengaluru, India',
                'room' => 'Deluxe Rooms',
                'checkin' => 'Sep 1, 2025',
                'checkout' => 'Sep 2, 2025',
                'children' => 0,
                'adults' => 2,
                'rooms' => 1,
                'room_count' => 1,
                'price' => '287.50',
                'tax' => '43.13',
                'extra_services' => [],
                'base_rate' => '287.50',
                'nights' => 1,
                'room_subtotal' => '287.50',
                'extras_total' => '0.00',
                'discount' => '0.00',
                'service_fee' => '28.75',
                'processing_fee' => '14.38',
                'grand_total' => '330.63',
                'total_room_cost' => '287.50',
                'discount_amount' => '0.00',
                'tax_amount' => '43.13',
                'status' => 'Pending',
                'payment_method' => 'stripe',
                'payment_status' => 'Awaiting payment',
                'gateway_type' => 'Online',
            ],
            '566' => [
                'booking_id' => '#000000566',
                'time' => 'Sep 1, 2025 7:05 PM',
                'full_name' => 'ABCD',
                'email' => 'guest566@example.com',
                'phone' => '+91 9988776655',
                'address' => 'Goa, India',
                'room' => 'Sea View',
                'checkin' => 'Sep 1, 2025',
                'checkout' => 'Sep 2, 2025',
                'children' => 1,
                'adults' => 2,
                'rooms' => 1,
                'room_count' => 1,
                'price' => '718.00',
                'tax' => '107.70',
                'extra_services' => [],
                'base_rate' => '718.00',
                'nights' => 1,
                'room_subtotal' => '718.00',
                'extras_total' => '0.00',
                'discount' => '0.00',
                'service_fee' => '71.80',
                'processing_fee' => '35.90',
                'grand_total' => '825.70',
                'total_room_cost' => '718.00',
                'discount_amount' => '0.00',
                'tax_amount' => '107.70',
                'status' => 'Pending',
                'payment_method' => 'offline',
                'payment_status' => 'Awaiting payment',
                'gateway_type' => 'Offline',
            ],
            '441' => [
                'booking_id' => '#000000441',
                'time' => 'Feb 28, 2026 9:28 PM',
                'full_name' => 'EDUXPRESS TECH',
                'email' => 'admin@admin.com',
                'phone' => '+254700000000',
                'address' => 'Nairobi kenya',
                'room' => 'Sunrise Villa',
                'checkin' => 'Feb 28, 2026',
                'checkout' => 'Mar 1, 2026',
                'children' => 3,
                'adults' => 6,
                'rooms' => 4,
                'room_count' => 4,
                'price' => '400.00',
                'tax' => '60.00',
                'extra_services' => [],
                'base_rate' => '400.00',
                'nights' => 1,
                'room_subtotal' => '400.00',
                'extras_total' => '0.00',
                'discount' => '0.00',
                'service_fee' => '40.00',
                'processing_fee' => '20.00',
                'grand_total' => '460.00',
                'total_room_cost' => '400.00',
                'discount_amount' => '0.00',
                'tax_amount' => '60.00',
                'status' => 'Pending',
                'payment_method' => 'offline',
                'payment_status' => 'Awaiting payment',
                'gateway_type' => 'Offline',
            ],
            '435' => [
                'booking_id' => '#000000435',
                'time' => 'Sep 2, 2025 11:40 AM',
                'full_name' => 'Demo',
                'email' => 'demo@example.com',
                'phone' => '+91 9000011111',
                'address' => 'Delhi, India',
                'room' => 'Deluxe Rooms',
                'checkin' => 'Sep 2, 2025',
                'checkout' => 'Sep 3, 2025',
                'children' => 0,
                'adults' => 2,
                'rooms' => 1,
                'room_count' => 1,
                'price' => '287.50',
                'tax' => '43.13',
                'extra_services' => [],
                'base_rate' => '287.50',
                'nights' => 1,
                'room_subtotal' => '287.50',
                'extras_total' => '0.00',
                'discount' => '0.00',
                'service_fee' => '28.75',
                'processing_fee' => '14.38',
                'grand_total' => '330.63',
                'total_room_cost' => '287.50',
                'discount_amount' => '0.00',
                'tax_amount' => '43.13',
                'status' => 'Pending',
                'payment_method' => 'offline',
                'payment_status' => 'Awaiting payment',
                'gateway_type' => 'Offline',
            ],
        ];

        abort_unless(isset($bookings[$booking]), 404);

        return view('booking.Awaiting_booking.eyes', [
            'booking' => $bookings[$booking],
        ]);
    })->whereNumber('booking')->name('booking.awaiting.show');


});

/*
|--------------------------------------------------------------------------
| Blogs
|--------------------------------------------------------------------------
*/

Route::prefix('blogs')->group(function () {

    // Blogs
    Route::get('/blogs', function () {
        return view('blogs.all_blogs.index');
    })->name('blogs.index');

    Route::get('/preview/{blog}', function ($blog) {
        $posts = [
            '1' => [
                'title' => 'Rejuvenation Secrets from Our Spa',
                'category' => 'Luxury Hotel',
                'status' => 'Active',
                'hero_image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1800&q=80',
                'feature_image' => 'https://images.unsplash.com/photo-1605540436563-5bca919ae766?auto=format&fit=crop&w=1200&q=80',
                'published_at' => 'Oct 10, 2024',
                'author' => 'Mahadi Hasan',
                'author_role' => 'Written by',
                'author_image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80',
                'intro' => 'A calm ritual can transform a hotel stay into a restorative escape, especially when wellness is woven into every corner of the experience.',
                'body_heading' => 'Exploring Spa Offerings',
                'body_paragraphs' => [
                    'A slow morning, warm oils, and thoughtful spa rituals can reset the pace of an entire trip. At SeaPearl, our wellness philosophy is built around spacious treatments, quiet moments, and sensory details that help guests settle into rest from the instant they arrive.',
                    'From herbal compress therapy to guided breathwork and ocean-inspired aromatherapy, each spa experience is designed to soften stress and restore balance. We pair traditional techniques with a contemporary setting so that every visit feels both luxurious and deeply grounding.',
                    'The best spa escapes extend beyond the treatment room. We encourage guests to continue the ritual with calming teas, light meals, and time by the water, creating a full-circle experience that supports rest long after the appointment ends.',
                ],
            ],
            '2' => [
                'title' => 'A Guide to Experiencing Luxury Stays in Patuakhali',
                'category' => 'Resort',
                'status' => 'Active',
                'hero_image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1800&q=80',
                'feature_image' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1200&q=80',
                'published_at' => 'Oct 12, 2024',
                'author' => 'Mahadi Hasan',
                'author_role' => 'Written by',
                'author_image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80',
                'intro' => 'Luxury in Patuakhali is less about excess and more about atmosphere, privacy, and carefully considered hospitality.',
                'body_heading' => 'What Defines a Premium Coastal Stay',
                'body_paragraphs' => [
                    'The finest stays balance architecture, service, and a strong sense of place. In coastal destinations, that often means open views, warm textures, and spaces that let the surrounding landscape lead the mood.',
                    'Guests increasingly look for experiences that feel personal: private dining corners, flexible concierge support, and suites that encourage slow mornings instead of rigid itineraries.',
                    'When these details come together, a stay becomes memorable not because it is loud, but because it feels effortless from start to finish.',
                ],
            ],
            '3' => [
                'title' => 'Sunrise Rituals for an Unforgettable Coastal Morning',
                'category' => 'Travel',
                'status' => 'Active',
                'hero_image' => 'https://images.unsplash.com/photo-1499793983690-e29da59ef1c2?auto=format&fit=crop&w=1800&q=80',
                'feature_image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80',
                'published_at' => 'Oct 18, 2024',
                'author' => 'Mahadi Hasan',
                'author_role' => 'Written by',
                'author_image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80',
                'intro' => 'The first hour of a coastal day can shape the rhythm of everything that follows.',
                'body_heading' => 'Why Morning Matters',
                'body_paragraphs' => [
                    'Before the resort fully wakes, the shoreline offers a quiet luxury that feels intimate and restorative. Soft light, open air, and fewer distractions make sunrise the perfect time to reconnect with your surroundings.',
                    'A simple routine, such as tea on the balcony, a short walk near the water, or a gentle stretch with the sea in view, can create a sense of ease that lasts the whole day.',
                    'These rituals are small, but they carry the essence of why people travel in the first place: to feel present in a place that changes their pace.',
                ],
            ],
            '4' => [
                'title' => 'How Thoughtful Room Design Elevates Every Stay',
                'category' => 'Luxury Hotel',
                'status' => 'Active',
                'hero_image' => 'https://images.unsplash.com/photo-1455587734955-081b22074882?auto=format&fit=crop&w=1800&q=80',
                'feature_image' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1200&q=80',
                'published_at' => 'Oct 21, 2024',
                'author' => 'Mahadi Hasan',
                'author_role' => 'Written by',
                'author_image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80',
                'intro' => 'A memorable room does more than look beautiful. It supports comfort, mood, and ease with every detail.',
                'body_heading' => 'Designing for Comfort',
                'body_paragraphs' => [
                    'Lighting, materials, and layout quietly shape the guest experience. A generous bed, a reading corner, and a calm palette can all contribute to a stronger sense of rest.',
                    'The best room design feels intuitive. Outlets are where you need them, storage is unobtrusive, and every surface supports the flow of a real stay rather than just a staged photo.',
                    'When design decisions are made with hospitality in mind, the room becomes a sanctuary instead of simply a place to sleep.',
                ],
            ],
            '5' => [
                'title' => 'Sea View Dining Moments Worth Slowing Down For',
                'category' => 'Restaurant',
                'status' => 'Active',
                'hero_image' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=1800&q=80',
                'feature_image' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1200&q=80',
                'published_at' => 'Oct 25, 2024',
                'author' => 'Mahadi Hasan',
                'author_role' => 'Written by',
                'author_image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80',
                'intro' => 'Dining by the water is at its best when the setting and the menu feel equally intentional.',
                'body_heading' => 'More Than a Meal',
                'body_paragraphs' => [
                    'A sea-facing table naturally slows conversation and encourages longer, more relaxed meals. The setting itself becomes part of the hospitality.',
                    'Seasonal dishes, fresh ingredients, and a menu paced for sharing create the kind of dining experience guests remember long after checkout.',
                    'When service is warm and unhurried, the result feels less like a restaurant booking and more like a highlight of the journey.',
                ],
            ],
            '6' => [
                'title' => 'Private Villas and the Art of Quiet Luxury',
                'category' => 'Tour Agency',
                'status' => 'Active',
                'hero_image' => 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=1800&q=80',
                'feature_image' => 'https://images.unsplash.com/photo-1499793983690-e29da59ef1c2?auto=format&fit=crop&w=1200&q=80',
                'published_at' => 'Oct 28, 2024',
                'author' => 'Mahadi Hasan',
                'author_role' => 'Written by',
                'author_image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80',
                'intro' => 'Quiet luxury is most powerful when it is felt rather than announced.',
                'body_heading' => 'The Villa Experience',
                'body_paragraphs' => [
                    'Private villas offer a different kind of rhythm. There is more privacy, more room to settle in, and a stronger sense of retreat from everyday noise.',
                    'These spaces shine when service remains attentive but discreet, allowing guests to move through the day at their own pace with support always nearby.',
                    'That balance of freedom and care is what turns a villa stay into a true luxury experience.',
                ],
            ],
            '7' => [
                'title' => 'Weekend Escapes Designed for Better Rest',
                'category' => 'Luxury Hotel',
                'status' => 'Active',
                'hero_image' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1800&q=80',
                'feature_image' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1200&q=80',
                'published_at' => 'Nov 1, 2024',
                'author' => 'Mahadi Hasan',
                'author_role' => 'Written by',
                'author_image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80',
                'intro' => 'The best weekend breaks are designed around rest, not packed schedules.',
                'body_heading' => 'Planning for Ease',
                'body_paragraphs' => [
                    'A short escape works best when travel is simple, the room is restorative, and the itinerary leaves space to do very little without guilt.',
                    'Wellness touches, comfortable bedding, and beautiful surroundings can make even one or two nights feel remarkably restorative.',
                    'When a property is designed for comfort, a weekend becomes enough time to genuinely reset.',
                ],
            ],
        ];

        abort_unless(isset($posts[$blog]), 404);

        $latestPosts = [];
        foreach ($posts as $id => $post) {
            if ($id === (string) $blog) {
                continue;
            }

            $latestPosts[] = [
                'id' => $id,
                'title' => $post['title'],
                'published_at' => $post['published_at'],
            ];

            if (count($latestPosts) === 3) {
                break;
            }
        }

        return view('blogs.all_blogs.eyes', [
            'post' => $posts[$blog],
            'latestPosts' => $latestPosts,
            'categories' => [
                ['name' => 'Luxury Hotel', 'count' => 3],
                ['name' => 'Resort', 'count' => 0],
                ['name' => 'Travel', 'count' => 0],
                ['name' => 'Restaurant', 'count' => 1],
                ['name' => 'Tour Agency', 'count' => 1],
            ],
            'tags' => ['Spa', 'Wellness', 'Luxury', 'Travel', 'Resort', 'Sea View'],
        ]);
    })->whereNumber('blog')->name('blogs.show');

    Route::get('/{blog}/edit', function ($blog) {
        $posts = [
            '1' => [
                'title' => 'Rejuvenation Secrets from Our Spa',
                'category' => 'Luxury Hotel',
                'tags' => 'Spa, Wellness, Luxury Hotel',
                'featured_image' => 'https://images.unsplash.com/photo-1605540436563-5bca919ae766?auto=format&fit=crop&w=1200&q=80',
            ],
            '2' => [
                'title' => 'A Guide to Experiencing Luxury Stays in Patuakhali',
                'category' => 'Resort',
                'tags' => 'Luxury, Resort, Travel',
                'featured_image' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1200&q=80',
            ],
            '3' => [
                'title' => 'Sunrise Rituals for an Unforgettable Coastal Morning',
                'category' => 'Travel',
                'tags' => 'Travel, Morning, Coastal',
                'featured_image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80',
            ],
            '4' => [
                'title' => 'How Thoughtful Room Design Elevates Every Stay',
                'category' => 'Luxury Hotel',
                'tags' => 'Design, Comfort, Luxury',
                'featured_image' => 'https://images.unsplash.com/photo-1455587734955-081b22074882?auto=format&fit=crop&w=1200&q=80',
            ],
            '5' => [
                'title' => 'Sea View Dining Moments Worth Slowing Down For',
                'category' => 'Restaurant',
                'tags' => 'Restaurant, Dining, Sea View',
                'featured_image' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1200&q=80',
            ],
            '6' => [
                'title' => 'Private Villas and the Art of Quiet Luxury',
                'category' => 'Tour Agency',
                'tags' => 'Private Villas, Luxury, Escape',
                'featured_image' => 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=1200&q=80',
            ],
            '7' => [
                'title' => 'Weekend Escapes Designed for Better Rest',
                'category' => 'Luxury Hotel',
                'tags' => 'Weekend, Rest, Wellness',
                'featured_image' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1200&q=80',
            ],
        ];

        abort_unless(isset($posts[$blog]), 404);

        return view('blogs.all_blogs.edit', [
            'blog' => $posts[$blog],
        ]);
    })->whereNumber('blog')->name('blogs.edit');

    Route::get('/create', function () {
        return view('blogs.add_new.index');
    })->name('blogs.create');

    // Categories
    Route::get('/categories', function () {
        return view('blogs.categories.index');
    })->name('blogs.categories.index');

    Route::get('/categories/create', function () {
        return view('blogs.categories.create');
    })->name('blogs.categories.create');

    Route::get('/categories/{id}/edit', function ($id) {
        return view('blogs.categories.edit');
    })->name('blogs.categories.edit');

    // Tags
    Route::get('/tags', function () {
        return view('blogs.tags.index');
    })->name('blogs.tags.index');

    Route::get('/tags/create', function () {
        return view('blogs.tags.create');
    })->name('blogs.tags.create');

    Route::get('/tags/{id}/edit', function ($id) {
        return view('blogs.tags.edit');
    })->name('blogs.tags.edit');

});

/*
|--------------------------------------------------------------------------
| Newsletters
|--------------------------------------------------------------------------
*/

Route::get('/newsletter', function () {
    return view('newsletter.index');
})->name('newsletter.index');

/*
|--------------------------------------------------------------------------
| Comments
|--------------------------------------------------------------------------
*/

Route::prefix('comments')->group(function () {

    Route::get('/', function () {
        return view('comments.index');
    })->name('comments.index');

});

/*
|--------------------------------------------------------------------------
| Support Tickets
|--------------------------------------------------------------------------*/
Route::get('/support-tickets', function () {
    return view('support.index');
})->name('support.index');

Route::get('/support-tickets/{id}', function ($id) {
    return view('support.show');
})->name('support.show');

/*
|--------------------------------------------------------------------------
| Pages
|--------------------------------------------------------------------------
*/

Route::prefix('pages')->group(function () {

    Route::get('/', function () {
        return view('pages.index');
    })->name('pages.index');

    Route::get('/create', function () {
        return view('pages.create');
    })->name('pages.create');

});

/*
|--------------------------------------------------------------------------
/ Media
|--------------------------------------------------------------------------
*/
Route::get('/media', function () {
    return view('media.index');
})->name('media.index');

Route::post('/media/upload', function () {
    return back()->with('success', 'Demo mode: media not uploaded.');
})->name('media.upload');

/*
|--------------------------------------------------------------------------
| Contacts
|--------------------------------------------------------------------------
*/

Route::view('/contacts', 'contacts.index')->name('contacts.index');
Route::view('/contacts/{id}', 'contacts.show')->name('contacts.show');

/*
|--------------------------------------------------------------------------
| Users
|--------------------------------------------------------------------------
*/
// USERS
Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::post('/users/bulk', [UserController::class, 'bulk'])->name('users.bulk');
Route::get('/users/check-email', [UserController::class, 'checkEmail'])->name('users.check_email');
Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

// ROLES
Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
Route::post('/roles/bulk-action', [RoleController::class, 'bulk'])->name('roles.bulk');
Route::get('/roles/bulk-action', function () {
    return redirect()->route('roles.index');
});
// Legacy path fallback (in case old JS still hits /roles/bulk)
Route::post('/roles/bulk', [RoleController::class, 'bulk']);
Route::get('/roles/bulk', function () {
    return redirect()->route('roles.index');
});
Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit')->whereNumber('role');
Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update')->whereNumber('role');
Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy')->whereNumber('role');

/*
|--------------------------------------------------------------------------
| Appearance
|--------------------------------------------------------------------------
*/


Route::prefix('appearance')->group(function () {

    Route::get('/menus', function () {
        return view('appearance.menu.index');
    })->name('appearance.menus');

    Route::get('/customize', function () {
        return view('appearance.customize.index');
    })->name('appearance.customize');

});


/*
|--------------------------------------------------------------------------
| Settings
|--------------------------------------------------------------------------
*/
Route::prefix('settings')->name('settings.')->group(function () {

    Route::get('/email', fn () => view('settings.email.index'))->name('email');
    Route::get('/payment', fn () => view('settings.payment.index'))->name('payment');
    Route::get('/currency', fn () => view('settings.currency.index'))->name('currency');
    Route::get('/page', fn () => view('settings.page.index'))->name('page');
    Route::get('/authentication', fn () => view('settings.authentication.index'))->name('authentication');
    Route::get('/sms-gateway', fn () => view('settings.sms-gateway.index'))->name('sms');
    Route::get('/email-template', fn () => view('settings.email-template.index'))->name('email_template');
    Route::get('/sms-template', fn () => view('settings.sms-template.index'))->name('sms_template');
    Route::get('/language', fn () => view('settings.language.index'))->name('language');
    Route::get('/language/create', fn () => view('settings.language.createlanguage'))->name('language.create');
    Route::get('/translation', fn () => view('settings.translation.index'))->name('translation');
    Route::get('/taxes', fn () => view('settings.taxes.index'))->name('taxes');
    Route::get('/filesystem', fn () => view('settings.filesystem.index'))->name('filesystem');
    Route::get('/social-login', fn () => view('settings.social-login.index'))->name('social_login');
    Route::get('/invoice', fn () => view('settings.invoice.index'))->name('invoice');

});

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/
Route::get('/profile', function () {
    return view('profile.index');
})->name('profile.index');
