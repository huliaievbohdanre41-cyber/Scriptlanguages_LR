<?php
namespace App\Queries;
use App\Models\Program;
use Illuminate\Database\Eloquent\Builder;
class ProgramAdminFilter
{
    private const SORTABLE = [
        'code'        => 'programs.code',
        'credits'     => 'programs.credits',
        'courseTitle' => 'courses.title',
        'id'          => 'programs.id',
    ];
    public function apply(array $input, string $locale = 'uk'): Builder
    {
        $query = Program::query()
            ->with(['translations', 'courses'])
            ->leftJoin('course_program', 'programs.id', '=', 'course_program.program_id')
            ->leftJoin('courses', 'course_program.course_id', '=', 'courses.id')
            ->select('programs.*')
            ->distinct();
        $query->when(
            $input['search'] ?? null,
            function (Builder $q, string $value) use ($locale) {
                $q->where(function (Builder $sub) use ($value, $locale) {
                    $sub->where('programs.code', 'like', "%{$value}%")
                        ->orWhereHas('translations', function (Builder $tr) use ($value, $locale) {
                            $tr->where('locale', $locale)
                                ->where('title', 'like', "%{$value}%");
                        })
                        ->orWhereHas('courses', function (Builder $course) use ($value) {
                            $course->where('title', 'like', "%{$value}%");
                        });
                });
            }
        );
        $query->when(
            $input['course_id'] ?? null,
            fn (Builder $q, $courseId) => $q->whereHas(
                'courses',
                fn (Builder $course) => $course->whereKey($courseId)
            )
        );
        return $this->sort($query, $input['sort'] ?? null);
    }
    private function sort(Builder $query, ?string $sort): Builder
    {
        $desc = str_starts_with($sort ?? '', '-');
        $field = $desc ? substr($sort, 1) : $sort;
        if (!isset(self::SORTABLE[$field])) {
            return $query
                ->orderBy('programs.id', 'asc');
        }
        return $query
            ->orderBy(self::SORTABLE[$field], $desc ? 'desc' : 'asc')
            ->orderBy('programs.id', 'asc');
    }
}
