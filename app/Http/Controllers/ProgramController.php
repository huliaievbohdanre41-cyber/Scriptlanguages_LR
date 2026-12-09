<?php
namespace App\Http\Controllers;
use App\Models\Program;
use Illuminate\Http\Request;
use App\Models\Course;
class ProgramController extends Controller
{
    public function index(Request $request)
    {
        $allowedLocales = ['uk', 'en'];
        $locale = $request->query('lang', 'uk');
        if (!in_array($locale, $allowedLocales, true)) {
            $locale = 'uk';
        }
        $programs = Program::with('translations')
            ->withCount('courses')
            ->orderBy('id')
            ->paginate(6)
            ->withQueryString();
        return view('programs.index', compact('programs', 'locale'));
    }

    public function editCourses(Program $program)
    {
        $program->load('courses', 'translations');
        $courses = Course::orderBy('title')->pluck('title', 'id');
        $selected = $program->courses->pluck('id')->all();
        return view('programs.courses', compact('program', 'courses', 'selected'));
    }
    public function updateCourses(Request $request, Program $program)
    {
        $validated = $request->validate([
            'courses' => ['sometimes', 'array'],
            'courses.*' => ['integer', 'distinct', 'exists:courses,id'],
        ]);
        $program->courses()->sync($validated['courses'] ?? []);
        return redirect()
            ->route('programs.show', $program)
            ->with('status', 'Навчальні курси програми оновлено.');
    }
    public function show(Request $request, Program $program)
    {
        $allowedLocales = ['uk', 'en'];
        $locale = $request->query('lang', 'uk');
        if (!in_array($locale, $allowedLocales, true)) {$locale = 'uk';}
        $program->load('translations');
        return view('programs.show', compact('program', 'locale'));
    }
}
