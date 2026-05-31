<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Rute Publik (Soal 3)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Group Rute Terproteksi Token Sanctum (Soal 4)
Route::middleware('auth:sanctum')->group(function () {
    
    // Skenario C: Ambil data items (Bisa diakses user biasa & admin)
    Route::get('/items', function() {
        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil memuat data items (Akses Diterima)'
        ], 200);
    });

    Route::get('/categories', function() {
        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil memuat data categories (Akses Diterima)'
        ], 200);
    });

    // Skenario D & E: Proteksi rute DELETE hanya untuk Admin (Soal 5)
    Route::delete('/items/{id}', function($id) {
        return response()->json([
            'status' => 'success',
            'message' => "Item dengan ID $id berhasil dihapus oleh Admin."
        ], 200);
    })->middleware('role:admin');

    Route::delete('/categories/{id}', function($id) {
        return response()->json([
            'status' => 'success',
            'message' => "Kategori dengan ID $id berhasil dihapus oleh Admin."
        ], 200);
    })->middleware('role:admin');

});