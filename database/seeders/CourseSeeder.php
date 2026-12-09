<?php
namespace Database\Seeders;
use App\Models\Course;
use Illuminate\Database\Seeder;
class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['code' => 'CS-101', 'title' => 'Алгоритми та структури даних', 'credits' => 5],
            ['code' => 'EL-204', 'title' => 'Цифрова обробка сигналів', 'credits' => 6],
            ['code' => 'MC-210', 'title' => 'Програмування мікроконтролерів', 'credits' => 5],
            ['code' => 'DB-302', 'title' => 'Реляційні бази даних', 'credits' => 4],
            ['code' => 'WEB-305', 'title' => 'Вебпрограмування та архітектура', 'credits' => 5],
            ['code' => 'NET-310', 'title' => 'Комп’ютерні мережі та телекомунікації', 'credits' => 5],
        ];
        foreach ($courses as $course) {
            Course::updateOrCreate(['code' => $course['code']], $course);
        }
    }
}

