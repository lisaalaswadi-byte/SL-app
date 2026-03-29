<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\fPro;
use Barryvdh\DomPDF\Facade\Pdf;

//Route::post('/edit',[Project1::class,'editPost']);

//my lovely project which is simeler to word***************************************************************************************

Route::get('/index',[ fPro::class,'home'])->name('index');
Route::get('/pdf',[fPro::class,'pdff'])->name('pdf');
Route::get('/word',[fPro::class,'wordf'])->name('word');
Route::get('/text',[fPro::class,'textf'])->name('text');
Route::get('/regesterAppProject',[fPro::class,'regesterpage'])->name('regesterAppProject');
Route::post('/rederact',[fPro::class,'rederact'])->name('rederact');
Route::post('/dashbored',[fPro::class,'store'])->name('dashbored');
Route::get('/myFiles',[fPro::class,'fileStores'])->name('fileStores');
Route::post('/saveContent',[fPro::class,'saveFiles'])->name('saveContent');
Route::post('/wordStoreFile',[fPro::class,'wordStoreFile'])->name('wordStoreFile');
Route::post('/textStorefile',[fPro::class,'textStorefile'])->name('textStorefile');
Route::get('/pdfFile');
Route::get('/commentes',[fPro::class,'show'])->name('commentes');
Route::post('/commentControl',[fPro::class,'controllCommentes'])->name('commentControl');
/*
Route::get('/welcome',function (){
    return view('welcome');
});*/
?>