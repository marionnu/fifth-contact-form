<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\ContactController;
use Illuminate\Http\Request;
use App\Models\Contact;

Route::get('/register', fn()=>view('auth.register'))->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
Route::get('/login', fn () => view('auth.login'))->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.auth');
Route::get('/logout', function (){
    Auth::logout();
    return redirect('/login');
});
Route::middleware('auth')->get('/admin', function (Request $request) {
    $contacts = Contact::latest()->paginate(7);
    return view('auth.admin', [
        'contacts' => $contacts,
        'filters'  => $request->all(),
    ]);
})->name('admin.home');
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminContactController::class,'index'])->name('home');
    Route::get('/export', [AdminContactController::class,'export'])->name('export');
    Route::delete('/{contact}', [AdminContactController::class,'destroy'])->name('destroy');
});
Route::get('/', [ContactController::class, 'index'])->name('contacts.index');
Route::post('/contacts/confirm', [ContactController::class, 'confirm'])->name('contacts.confirm');
Route::post('/contacts', [ContactController::class, 'store'])->name('contacts.store');
Route::get('/thanks', fn()=>view('thanks'))->name('thanks');
Route::post('/contacts/back', [ContactController::class, 'back'])->name('contacts.back');
