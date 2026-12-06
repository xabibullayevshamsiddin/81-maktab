<?php

use App\Http\Controllers\TeacherChatController;
use App\Http\Controllers\TeacherCourseController;
use App\Http\Controllers\TeacherDashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'active', 'role:teacher'])->group(function () {
    Route::post('course-open/request', [TeacherCourseController::class, 'requestAccess'])->name('teacher.courses.request');
});

Route::middleware(['auth', 'active', 'role:teacher,super_admin,admin'])->group(function () {
    Route::get('teacher-dashboard', [TeacherDashboardController::class, 'index'])->name('teacher.dashboard');
    Route::get('teacher-dashboard/chat', [TeacherChatController::class, 'index'])->name('teacher.chat.index');
    Route::get('teacher-dashboard/chat/messages', [TeacherChatController::class, 'messages'])->name('teacher.chat.messages');
    Route::post('teacher-dashboard/chat/messages', [TeacherChatController::class, 'store'])->middleware('throttle:30,1')->name('teacher.chat.store');
    Route::get('teacher-dashboard/chat/messages/{message}/voice', [TeacherChatController::class, 'voice'])->whereNumber('message')->name('teacher.chat.voice');
    Route::delete('teacher-dashboard/chat/messages/{message}', [TeacherChatController::class, 'destroy'])->whereNumber('message')->name('teacher.chat.destroy');
    Route::get('course-open', [TeacherCourseController::class, 'create'])->name('teacher.courses.create');
    Route::post('course-open', [TeacherCourseController::class, 'store'])->name('teacher.courses.store');
    Route::get('course-open/{course}/edit', [TeacherCourseController::class, 'edit'])->name('teacher.courses.edit');
    Route::put('course-open/{course}', [TeacherCourseController::class, 'update'])->name('teacher.courses.update');
    Route::delete('course-open/{course}', [TeacherCourseController::class, 'destroy'])->name('teacher.courses.destroy');
});
