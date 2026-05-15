<?php

namespace App\Http\Controllers\Api\Course;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseRequest;
use App\Http\Requests\CourseUpdateRequest;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    //
    public function index()
    {
        $courses = Course::with("section")->get();
        return CourseResource::collection($courses);
    }

    public function show(Course $course)
    {
        $course->load('section');
        return new CourseResource($course);
    }

    public function store(CourseRequest $request)
    {
        $validate = $request->validated();
        $course = Course::create($validate);
        return new CourseResource($course->load("section"));
    }

    public function update(CourseUpdateRequest $request, Course $course)
    {
        $validate = $request->validated();
        $course->update($validate);
        return new CourseResource($course->load("section"));
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return response()->json([
            'status' => true,
            'message' => 'Course Deleted Successfully'
        ], 200);
    }
}
