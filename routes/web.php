<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ForumAnswerController;
use App\Http\Controllers\ForumQuestionController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RaitingController;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

//home
Route::get('/', [PagesController::class, 'home'])->name('home');

//courses
Route::get('/catalog', [CourseController::class, 'index'])->name('courses_index');
Route::get('/course/{id}', [CourseController::class, 'show'])->name('courses_show');

//forum
Route::get('/forum', [ForumQuestionController::class, 'index'])->name('forum.index');
Route::get('/forum/question/{id}', [ForumQuestionController::class, 'show'])->name('forum.show');

//posts
Route::get('/news', [PostController::class, 'index'])->name('posts_index');
Route::get('/news/{id}', [PostController::class, 'show'])->name('posts_show');

//autoreg
Route::get('/register', [UserController::class, 'register'])->name('register');
Route::post('/register', [UserController::class, 'reg'])->name('reg');
Route::get('/login', [UserController::class, 'login'])->name('login');
Route::post('/login', [UserController::class, 'log'])->name('log');

//role order
Route::post('/role/order', [UserController::class, 'roleOrder'])->name('role.order');

Route::middleware('auth')->group(function () {
    //courses
    Route::post('/courses/order/{id}', [OrderController::class, 'createOrder'])->name('order.create');
    Route::get('/courses/mine', [CourseController::class, 'mine'])->name('courses.mine');
    Route::get('/courses/learn/{id}', [CourseController::class, 'learn'])->name('courses.learn');
    Route::get('/courses/raiting/{id}', [RaitingController::class, 'create'])->name('raiting.create');
    Route::post('/courses/raiting/store/{id}', [RaitingController::class, 'store'])->name('raiting.store');
    Route::post('/lessons/{lesson}/complete', [LessonController::class, 'complete'])->name('lessons.complete');
    //profile
    Route::get('/profile', [UserController::class, 'showProfile'])->name('profile');
    Route::get('/profile/edit', [UserController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile/update', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::post('/exit', [UserController::class, 'exit'])->name('exit');
    //forum
    Route::get('/question/forum/create', [ForumQuestionController::class, 'create'])->name('forum.create');
    Route::post('/question/forum/store', [ForumQuestionController::class, 'store'])->name('forum.store');
    Route::get('/answer/forum/create/{id}', [ForumAnswerController::class, 'create'])->name('answer.create');
    Route::post('/answer/forum/store/{id}', [ForumAnswerController::class, 'store'])->name('answer.store');

});

Route::middleware('admin')->prefix('admin')->group(function () {
    // admin pages
    Route::get('/admin/courses', [UserController::class, 'showAdmin'])->name('admin');
    Route::get('/admin/users', [UserController::class, 'showUsers'])->name('admin.users');
    Route::get('/admin/workers', [UserController::class, 'showWorkers'])->name('admin.workers');
    Route::get('/admin/posts', [PostController::class, 'showPosts'])->name('admin.posts');
    Route::get('/admin/ratings', [RaitingController::class, 'index'])->name('admin.ratings');
    Route::post('/admin/ratings/up/{id}', [RaitingController::class, 'up'])->name('rating.up');
    Route::post('/admin/ratings/down/{id}', [RaitingController::class, 'down'])->name('rating.down');
    //posts
    Route::resource('posts', PostController::class);
    Route::get('/posts/delete/{id}', [PostController::class, 'delete'])->name('posts.delete');
    //users
    Route::get('/admin/user/edit/{id}', [UserController::class, 'editRole'])->name('admin.users.edit');
    Route::put('/admin/user/update/{id}', [UserController::class, 'updateRole'])->name('admin.users.update');
    Route::get('/admin/user/delete/{id}', [UserController::class, 'deleteUser'])->name('admin.users.delete');
    Route::delete('/admin/user/destroy/{id}', [UserController::class, 'destroyUser'])->name('admin.users.destroy');
    //categories
    Route::resource('categories', CategoryController::class);
    Route::get('/categories/delete/{id}', [CategoryController::class, 'delete'])->name('categories.delete');
    //courses
    Route::resource('courses', CourseController::class);
    Route::get('/courses/delete/{id}', [CourseController::class, 'delete'])->name('courses.delete');
    //lessons
    Route::get('/lessons/index/{id}', [LessonController::class, 'index'])->name('lessons.index');
    Route::get('/lessons/create/{id}', [LessonController::class, 'create'])->name('lessons.create');
    Route::post('/lessons/store/{id}', [LessonController::class, 'store'])->name('lessons.store');
    Route::get('/lessons/edit/{id}', [LessonController::class, 'edit'])->name('lessons.edit');
    Route::put('/lessons/update/{id}', [LessonController::class, 'update'])->name('lessons.update');
    Route::get('/lessons/delete/{id}', [LessonController::class, 'delete'])->name('lessons.delete');
    Route::delete('/lessons/destroy/{id}', [LessonController::class, 'destroy'])->name('lessons.destroy');
    Route::put('/lessons/{lesson}/move-up', [LessonController::class, 'moveUp'])->name('lessons.move-up');
    Route::put('/lessons/{lesson}/move-down', [LessonController::class, 'moveDown'])->name('lessons.move-down');
    //orders
    Route::get('/admin/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/admin/orders/edit/{id}', [OrderController::class, 'editOrder'])->name('orders.edit');
    Route::put('/admin/orders/update/{id}', [OrderController::class, 'updateOrder'])->name('orders.update');
    //topics
    Route::resource('topics', TopicController::class);
    Route::get('/topics/delete/{id}', [TopicController::class, 'delete'])->name('topics.delete');
    //forum
});
