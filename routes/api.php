use App\Http\Controllers\ProcessController;

Route::post('/process', [ProcessController::class, 'process']);