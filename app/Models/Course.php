<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
class Course extends Model
{
    protected $fillable = ['code', 'title', 'credits',];
    protected $casts = [ 'credits' => 'integer', ];
    public function programs(): BelongsToMany
    {
        return $this->belongsToMany(Program::class, 'course_program', 'course_id', 'program_id');
    }
}
