    <?php

    use App\Http\Controllers\BukuController;
    use App\Http\Controllers\SellerController;
    use App\Http\Controllers\ProdukController;
    use App\Http\Controllers\Seller\PinjamanController as SellerPinjamanController;
    use App\Http\Controllers\User\PinjamanController as UserPinjamanController;
    use App\Http\Controllers\ProfileController;
    use Illuminate\Support\Facades\Route;
    use Illuminate\Support\Facades\Auth;

    // ==========================
    // Halaman Public
    // ==========================
    Route::get('/', [BukuController::class, 'welcome'])->name('welcome');

    // ==========================
    // Dashboard Redirect
    // ==========================
    Route::middleware(['auth', 'verified'])->get('/dashboard', function () {
        $user = Auth::user();
        if ($user->role === 'seller') {
            return redirect()->route('seller.index');
        } elseif ($user->role === 'user') {
            return redirect()->route('user.dashboard');
        }
        return redirect('/');
    })->name('dashboard');

    // ==========================
    // Profile Routes
    // ==========================
    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    // ==========================
    // SELLER Routes
    // ==========================
    Route::middleware(['auth', 'role:seller'])
        ->prefix('seller')
        ->name('seller.')
        ->group(function () {
            // Dashboard Seller
            Route::get('/', [SellerController::class, 'index'])->name('index');

            // CRUD Buku
            Route::get('buku/create', [SellerController::class, 'createBuku'])->name('buku.create');
            Route::post('buku', [SellerController::class, 'storeBuku'])->name('buku.store');
            Route::get('buku/{id}/edit', [SellerController::class, 'editBuku'])->name('buku.edit');
            Route::put('buku/{id}', [SellerController::class, 'updateBuku'])->name('buku.update');
            Route::delete('buku/{id}', [SellerController::class, 'destroyBuku'])->name('buku.destroy');

            // Produk CRUD
            Route::resource('produk', ProdukController::class);

            // Pinjaman CRUD (untuk seller memproses)
            Route::resource('pinjaman', SellerPinjamanController::class);
        });

    // ==========================
    // USER Routes
    // ==========================

    Route::middleware(['auth', 'role:user'])
        ->prefix('user')
        ->name('user.')
        ->group(function () {
            Route::get('/dashboard', function () {
                return view('user.dashboard');
            })->name('dashboard');

            // Peminjaman Buku
            Route::get('/pinjaman/create/{buku}', [UserPinjamanController::class, 'create'])->name('pinjaman.create');
            Route::post('/pinjaman', [UserPinjamanController::class, 'store'])->name('pinjaman.store');
            Route::get('/pinjaman/success', [UserPinjamanController::class, 'success'])->name('pinjaman.success');

            // ✅ Riwayat Peminjaman (read-only)
            Route::get('/pinjaman', [UserPinjamanController::class, 'index'])->name('pinjaman.index');
            Route::get('/pinjaman/{id}', [UserPinjamanController::class, 'show'])->name('pinjaman.show');
        });




    // ==========================
    // Auth (Login/Register)
    // ==========================
    require __DIR__ . '/auth.php';
