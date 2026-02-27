<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BeritaController;


/*
|--------------------------------------------------------------------------
| AUTH VIEW
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

/*
|--------------------------------------------------------------------------
| ADMIN VIEW
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard', [
            'title' => 'Dashboard Admin'
        ]);
    })->name('admin.dashboard');

    Route::get('/umkm', function () {
        return view('admin.umkm.umkm', [
            'title' => 'Data UMKM'
        ]);
    })->name('admin.umkm');
    

    Route::get('/umkm/{id}', function ($id) {
        return view('admin.umkm.detail', compact('id'));
    });
    Route::get('/wisata', function () {
        return view('admin.wisata.wisata', [
            'title' => 'Data Wisata'
        ]);
    })->name('admin.wisata');

        Route::get('/wisata/{id}', function ($id) {
        return view('admin.wisata.detail', compact('id'));
    });


    Route::get('/berita', function () {
        return view('admin.berita.berita', [
            'title' => 'Data Berita'
        ]);
    })->name('admin.berita');

            Route::get('/berita/{id}', function ($id) {
        return view('admin.berita.detail', compact('id'));
    });

    Route::get('/activity-logs', function () {
        return view('admin.activity_logs', [
            'title' => 'Activity Log'
        ]);
    })->name('admin.activity-logs');



        Route::get('/users', function () {
        return view('admin.users.users', [
            'title' => 'Data users'
        ]);
    });




});

/*
|--------------------------------------------------------------------------
| KETUA RT VIEW
|--------------------------------------------------------------------------
*/
Route::prefix('rt')->group(function () {

    Route::get('/dashboard', function () {
        return view('rt.dashboard', [
            'title' => 'Dashboard Ketua RT'
        ]);
    });

    Route::get('/umkm', function () {
        return view('rt.umkm.umkm', [
            'title' => 'UMKM RT'
        ]);
    });

        // Create
    Route::get('/umkm/create', function () {
            return view('rt.umkm.create');
        });

    // Edit
    Route::get('umkm/{id}/edit', function ($id) {
            return view('rt.umkm.edit', compact('id'));
        });


        //WISATA//
    Route::get('/wisata', function () {
        return view('rt.wisata.wisata', [
            'title' => 'Wisata RT'
        ]);
    });
            // Create
    Route::get('/wisata/create', function () {
            return view('rt.wisata.create');
        });

    // Edit
    Route::get('wisata/{id}/edit', function ($id) {
            return view('rt.wisata.edit', compact('id'));
        });

        //BERITA
    Route::get('/berita', function () {
        return view('rt.berita.berita', [
            'title' => 'Berita RT'
        ]);
    });

                // Create
    Route::get('/berita/create', function () {
            return view('rt.berita.create');
        });

            // Edit
    Route::get('berita/{id}/edit', function ($id) {
            return view('rt.berita.edit', compact('id'));
        });

                // Detail berita RT
        Route::get('berita/{id}', function ($id) {
            return view('rt.berita.detail');
        })->name('rt.berita.detail');


        
    Route::get('/activity-logs', function () {
        return view('rt.activity_logs', [
            'title' => 'Activity Log Saya'
        ]);
    });

});
/*
|--------------------------------------------------------------------------
| LANDING PAGE (PUBLIK)
|--------------------------------------------------------------------------
| Halaman yang bisa diakses oleh semua pengunjung
| Tanpa login
*/

Route::get('/branda', function () {
    return view('landing.branda');
})->name('branda');

Route::get('/profile-desa', function () {
    return view('landing.profile-desa');
})->name('profile-desa');

Route::get('/umkm', function () {
    return view('landing.umkm');
})->name('umkm');

Route::get('/wisata-desa', function () {
    return view('landing.wisata');
})->name('wisata');

Route::get('/berita', function () {
    return view('landing.berita');
})->name('berita');

Route::get('/kontak', function () {
    return view('landing.kontak');
})->name('kontak');


    Route::get('/berita/detail/{id}', [BeritaController::class, 'detail'])
        ->name('berita.detail');


Route::get('/berita', [BeritaController::class, 'public'])->name('berita.public');
/*
|--------------------------------------------------------------------------
| DEFAULT REDIRECT
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/login');
});





