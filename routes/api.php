<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\ArtistController;
use App\Http\Controllers\Api\GenreController;
use App\Http\Controllers\Api\AlbumController;
use App\Http\Controllers\Api\SongController;
use App\Http\Controllers\Api\AwardController;
use App\Http\Controllers\Api\ConcertController;

Route::apiResource('artists', ArtistController::class);
Route::apiResource('genres', GenreController::class);
Route::apiResource('albums', AlbumController::class);
Route::apiResource('songs', SongController::class);
Route::apiResource('awards', AwardController::class);
Route::apiResource('concerts', ConcertController::class);