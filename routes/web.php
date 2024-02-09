<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExpertController;
use App\Http\Controllers\FrontendController;

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\PatientController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// zoom 



Route::get('/dashboard', function () {
    return view('dashboard');
});
Route::get('/Therapists', function () {
    return view('frontend.Therapists'); 
});
Route::get('Therapists', 'App\Http\Controllers\FrontendController@showExpertsList')->name('experts.list');
//total experts count 
Route::get('/dashboard', [ExpertController::class, 'TotalExpert'])->name('dashboard');
// routes/web.php

Route::get('/therapy-sessions', function () {
    return view('therapy_session');
})->name('patient.sessions');

Route::get('/room', function () {
    return view('room');
});


Route::get('/home', function () {return view('home');})->name('home');
Route::get('/faqs', function () {return view('faqs');})->name('faqs');
Route::get('/aboutus', function () {return view('about_us');})->name('aboutus');
// Route::get('/experts/{expert}', [FrontendController::class, 'showExpert'])->name('experts.show');
Route::get('/aboutus', [App\Http\Controllers\ContactController::class, 'showForm']);
Route::post('/aboutus', [App\Http\Controllers\ContactController::class, 'sendEmail'])->name('contactUs.sendEmail');
Route::get('/new-appointment/{expertId}', 'App\Http\Controllers\FrontendController@show')->name('create.appointment');
// search route 



//experts admin view
Route::middleware('auth:admin')->group(function () {

    //Route::get('/new-appointment/{expertId}', 'App\Http\Controllers\FrontendController@show')->name('create.appointment');

    // Routes accessible only to admin users
    Route::resource('Expert','App\Http\Controllers\ExpertController');
    Route::resource('admin','App\Http\Controllers\AdminController');
    Route::get('/patients/bookings','App\Http\Controllers\PatientController@index')->name('patient');
    Route::get('/patients/all','App\Http\Controllers\PatientController@allTimeAppointment')->name('all.bookings');
    // 
    
});
Route::middleware(['auth:expert'])->group(function () {
    // Your expert routes go here
    Route::resource('Appointment','App\Http\Controllers\AppointmentController');
    Route::post('/Appointment/check','App\Http\Controllers\AppointmentController@check')->name('Appointment.check'); 
    Route::post('/Appointment/update','App\Http\Controllers\AppointmentController@updateTime')->name('update'); 
    Route::get('/My-Bookings', [FrontendController::class, 'showExpertAppointments'])
        ->name('patient_booking');
});

// Example for patient routes
Route::middleware(['auth:patient'])->group(function () {
    // Your patient routes go here
    Route::post('/book/appointment', 'App\Http\Controllers\FrontendController@store')->name('booking.appointment'); // we could add middleare to check auth
    
    Route::get('/paypal/success', 'App\Http\Controllers\FrontendController@success')->name('success');
    Route::get('/paypal/cancel', 'App\Http\Controllers\FrontendController@cancel')->name('cancel');
    Route::get('/therapy-sessions', [PatientController::class, 'session'])->name('therapy-sessions.session');
});

//Route::post('/experts', [ExpertController::class, 'store'])->name('Expert.store');

Route::get('/Auth/SignIn', [AuthController::class,'signin'])->name('signin');
Route::Post('/Auth/SignIn', [AuthController::class,'signinPost'])->name('signin.post');
Route::get('/Auth/SignUp', [AuthController::class,'signup'])->name('signup');
Route::Post('/Auth/SignUp', [AuthController::class,'signupPost'])->name('signup.post');
Route::post('/Auth/SignOut', [AuthController::class,'signout'])->name('signout');

// google route
Route::get('/Auth/google', [GoogleAuthController::class,'redirect'])->name('google-auth');
Route::get('/auth/google/call-back', [GoogleAuthController::class,'callbackGoogle']);