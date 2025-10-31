<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AnalyticsController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/analytics/dashboard', [AnalyticsController::class, 'dashboard']);
Route::get('/debug-real-data', function () {
    try {
        $analytics = app(\Spatie\Analytics\Analytics::class);
        $period = \Spatie\Analytics\Period::minutes(30);
        
        $data = $analytics->get($period, ['activeUsers']);
        
        return response()->json([
            'success' => true,
            'real_data' => $data,
            'active_users_count' => $data->sum('activeUsers'),
            'message' => 'Real Google Analytics Data'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'config_property_id' => config('analytics.property_id'),
            'credentials_file' => config('analytics.service_account_credentials_json'),
            'file_exists' => file_exists(config('analytics.service_account_credentials_json'))
        ]);
    }
});
