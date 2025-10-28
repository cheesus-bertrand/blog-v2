<?php
use App\Routes\Route; 

// static
Route::get('/', 'HomeController@index');
Route::get('/home', 'HomeController@index'); 


//----------- Post
// CREATE
Route::get('/post/create', 'PostController@create'); // Shows the empty form (C)
Route::post('/post/store', 'PostController@store'); // Handles POST submission (C)

// UPDATE
Route::get('/post/edit/{id}', 'PostController@edit'); // Shows pre-filled form (U)
Route::post('/post/update/{id}', 'PostController@update'); // Handles POST update (U)

// DELETE
Route::get('/post/delete/{id}', 'PostController@destroy'); // Handles post deletion (D)


//----------- Comment
// CREATE
Route::get('/comment/create/{post_id}', 'CommentController@create'); 
Route::post('/comment/store/{post_id}', 'CommentController@store'); 

// UPDATE
Route::get('/comment/edit/{id}', 'CommentController@edit'); 
Route::post('/comment/update/{id}', 'CommentController@update'); 

// DELETE
Route::get('/comment/delete/{id}', 'CommentController@destroy'); // Handles comment deletion (D)


//----------- Dispatch
Route::dispatch();