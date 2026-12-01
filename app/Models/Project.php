<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'short_description',
        'description',
        'status',
        'project_date',
        'is_featured',
        'project_url',
        'repository_url',
        'image',
        'thumbnail',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function technologies()
    {
        return $this->belongsToMany(Technology::class);
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class);
    }

    public function images()
    {
        return $this->hasMany(ProjectImage::class);
    }

    protected static function booted(): void
    {
        static::creating(function (Project $project): void {
            $project->slug = static::uniqueSlug($project->title);
        });

        static::updating(function (Project $project): void {
            if ($project->isDirty('title')) {
                $project->slug = static::uniqueSlug($project->title, $project->id);
            }
        });
    }

    private static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'project';
        $slug = $baseSlug;
        $suffix = 2;

        while (static::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn($query) => $query->where('id', '<>', $ignoreId))
                ->exists()) {
            $slug = $baseSlug . '-' . $suffix;
            $suffix++;
        }

        return $slug;
    }
}
