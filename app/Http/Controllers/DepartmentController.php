<?php

namespace App\Http\Controllers;

use App\Models\Department;

class DepartmentController extends Controller
{
    public function management()
    {
        $department = Department::where('slug', 'department-of-management')->firstOrFail();
        $coursesByCategory = $this->getGroupedCourses($department);

        return view('pages.departments.dept-management', [
            'department'           => $department,
            'undergraduateCourses' => $coursesByCategory->get('undergraduate', collect()),
            'topUpCourses'         => $coursesByCategory->get('top-up', collect()),
            'hndCourses'           => $coursesByCategory->get('hnd', collect()),
            'diplomaCourses'       => $coursesByCategory->get('diplomas', collect()),
        ]);
    }

    public function computing()
    {
        $department = Department::where('slug', 'department-of-computing')->firstOrFail();
        $coursesByCategory = $this->getGroupedCourses($department);

        return view('pages.departments.dept-computing', [
            'department'           => $department,
            'undergraduateCourses' => $coursesByCategory->get('undergraduate', collect()),
            'hndCourses'           => $coursesByCategory->get('hnd', collect()),
            'topUpCourses'         => $coursesByCategory->get('top-up', collect()),
            'foundationCourses'    => $coursesByCategory->get('foundation', collect()),
        ]);
    }

    public function languages()
    {
        $department = Department::where('slug', 'department-of-languages')->firstOrFail();
        $coursesByCategory = $this->getGroupedCourses($department);

        return view('pages.departments.dept-languages', [
            'department'           => $department,
            'undergraduateCourses' => $coursesByCategory->get('undergraduate', collect()),
            'certificationCourses' => $coursesByCategory->get('certifications', collect()),
            'diplomaCourses'       => $coursesByCategory->get('diplomas', collect()),
        ]);
    }

    private function getGroupedCourses(Department $department)
    {
        return $department->courses()
            ->with('category')
            ->where('is_active', true)
            ->orderBy('order')
            ->get()
            ->groupBy(fn ($course) => $course->category->slug);
    }
}