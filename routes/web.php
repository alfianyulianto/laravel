<?php

use App\Exceptions\ValidationException;
use App\Http\Controllers\CookieController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\HelloController;
use App\Http\Controllers\InputController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\SessionController;
use App\Http\Middleware\ContohMiddleware;
use App\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ay', function () {
    return 'Hello AY Chanel';
});

Route::redirect('/youtube', '/ay');

Route::fallback(function () {
    return '404 AY Chanel';
});

// view
Route::view('hello', 'hello', ['name' => 'Alfian']);

Route::get('/hello-again', function () {
    return view('hello', ['name' => 'Alfian']);
});

Route::get('/hello-world', function () {
    return view('hello.world', ['name' => 'Alfian']);
});

// Route Parameter
Route::get('/products/{id}', function ($productId) {
    return "Products : $productId";
})->name('product.detail');

Route::get('/products/{productId}/items/{itemId}', function ($productId, $itemId) {
    return "Products : $productId, Items : $itemId";
})->name('product.item.detail');

Route::get('/categories/{id}', function (string $catagoryId) {
    return "Categories : $catagoryId";
})->where('id', '[0-9]+')->name('category.detail');

Route::get('/users/{id?}', function (string $userId = '404') {
    return "Users : $userId";
})->name('user.detail');

Route::get('/conflicts/alfian', function () {
    return "Conflicts Alfian Yulianto";
});

Route::get('/conflicts/{name}', function (string $name) {
    return "Conflicts $name";
});

// Named Route
Route::get('/produk/{id}', function ($id) {
    $link = route('product.detail', [
        'id' => $id
    ]);
    return "Link $link";
});

Route::get('/produk-redirect/{id}', function ($id) {
    return redirect()->route('product.detail', [
        'id' => $id
    ]);
});

// Request
Route::get('/controller/hello/request', [HelloController::class, 'request']);


// Controller
Route::get('/controller/hello/{name}', [HelloController::class, 'hello']);

// Request Input
Route::get('/input/hello', [InputController::class, 'hello']);
Route::post('/input/hello', [InputController::class, 'hello']);
Route::post('/input/hello/first', [InputController::class, 'helloFirst']);
Route::post('/input/hello/input', [InputController::class, 'helloInput']);
Route::post('/input/hello/array', [InputController::class, 'helloArray']);

// Request Input Type
Route::post('/input/type', [InputController::class, 'inputType']);

// Request Input Filter
Route::post('/input/filter/only', [InputController::class, 'filterOnly']);
Route::post('/input/filter/except', [InputController::class, 'filterExcept']);
Route::post('/input/filter/merge', [InputController::class, 'filterMerge']);

// File Upload
Route::post('/file/upload', [FileController::class, 'upload'])
    ->withoutMiddleware([VerifyCsrfToken::class]);

// Response
Route::get('/response/hello', [ResponseController::class, 'response']);
Route::get('/response/header', [ResponseController::class, 'header']);
// Route Prefix
Route::prefix('/response/type')->group(function () {
    Route::get('/view', [ResponseController::class, 'responseView']);
    Route::get('/json', [ResponseController::class, 'responseJson']);
    Route::get('/file', [ResponseController::class, 'responseFile']);
    Route::get('/download', [ResponseController::class, 'responseDownload']);
});

// Cookie
// Route Controller
Route::controller(CookieController::class)->group(function () {
    Route::get('/cookie/set', 'createCookie');
    Route::get('/cookie/get', 'getCookie');
    Route::get('/cookie/clear', 'clearCookie');
});

// Redirect
Route::get('/redirect/to', [RedirectController::class, 'redirectTo']);
Route::get('/redirect/from', [RedirectController::class, 'redirectFrom']);
Route::get('/redirect/name', [RedirectController::class, 'redirectName']);
Route::get('/redirect/hello/{name}', [RedirectController::class, 'redirectHello'])
    ->name('redirect-hello');
Route::get('/redirect/action', [RedirectController::class, 'redirectAction']);
Route::get('/redirect/away', [RedirectController::class, 'redirectAway']);

// Middleware
Route::get('/middleware/api', function () {
    return "OK";
})->middleware(['contoh']);
Route::get('/middleware/group', function () {
    return "OK";
})->middleware(['ay-blog']);
// Route Middleware
Route::middleware(['parameter:ay-blog,401'])->group(function () {
    Route::get('/middleware/parameter', function () {
        return "OK";
    });
});

// CSRF
Route::get('/form', [FormController::class, 'form']);
Route::post('/form', [FormController::class, 'submitForm']);

// URL Generation
Route::get('/url/current', function () {
    return URL::full();
});
Route::get('/url/named', function () { // named routes
    return route('redirect-hello', ['name' => 'Alfian']);
});
Route::get('/url/action', function () {
    return action([FormController::class, 'form'], []);
});

// Session
Route::get('/session/create', [SessionController::class, 'createSession']);
Route::get('/session/get', [SessionController::class, 'getSession']);

// Exception
Route::get('/error/sampel', function () {
    throw new Exception('Sample Error');
});
Route::get('/error/report', function () {// manual error report
    report(new Exception('Sample Error')); // mengirimkan ke repotable di function register app\Exception\Handler.php
    return "OK";
});
Route::get('/error/validation', function () {
    throw new ValidationException('Validation Error');
});
