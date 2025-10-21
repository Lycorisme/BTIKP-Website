<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Page extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'content',
        'last_updated_by',
    ];

    /**
     * Boot the model and attach event listeners.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($page) {
            if (Auth::check()) {
                $page->last_updated_by = Auth::id();
            }
        });

        static::updating(function ($page) {
            if (Auth::check()) {
                $page->last_updated_by = Auth::id();
            }
        });
    }
}
