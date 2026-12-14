<?php

namespace App\Http\Controllers;

use App\Models\CourseCategory;
use App\Models\Department;

class CourseCategoryController extends Controller
{
    /**
     * Step 1: Show only departments that currently have at least one active course in this category.
     */
    public function departments(CourseCategory $category)
    {
        $departments = Department::whereHas('courses', function ($query) use ($category) {
            $query->where('category_id', $category->id)
                  ->where('is_active', true);
        })
        ->withCount(['courses' => function ($query) use ($category) {
            $query->where('category_id', $category->id)
                  ->where('is_active', true);
        }])
        ->get();

        return view('categories.departments', compact('category', 'departments'));
    }

    /**
     * Step 2: Show only active courses belonging to both this category and this department.
     */
    public function courses(CourseCategory $category, Department $department)
    {
        $courses = $department->courses()
            ->where('category_id', $category->id)
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        if ($courses->isEmpty()) {
            return redirect()->route('categories.departments', $category->slug);
        }

        return view('categories.courses', compact('category', 'department', 'courses'));
    }
}