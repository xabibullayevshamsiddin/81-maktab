<?php

use App\Http\Controllers\TeacherCourseController;
use App\Http\Controllers\TeacherDashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'active', 'role:teacher'])->group(function () {
    Route::post('course-open/request', [TeacherCourseController::class, 'requestAccess'])->name('teacher.courses.request');
});

Route::middleware(['auth', 'active', 'role:teacher,super_admin,admin'])->group(function () {
    Route::get('teacher-dashboard', [TeacherDashboardController::class, 'index'])->name('teacher.dashboard');
    Route::get('course-open', [TeacherCourseController::class, 'create'])->name('teacher.courses.create');
    Route::post('course-open', [TeacherCourseController::class, 'store'])->name('teacher.courses.store');
    Route::get('course-open/{course}/edit', [TeacherCourseController::class, 'edit'])->name('teacher.courses.edit');
    Route::put('course-open/{course}', [TeacherCourseController::class, 'update'])->name('teacher.courses.update');
    Route::delete('course-open/{course}', [TeacherCourseController::class, 'destroy'])->name('teacher.courses.destroy');
});
