<?php
namespace Extra\YouTubeVideo\Models;

use Illuminate\Database\Eloquent\Model;

class YouTubeVideo extends Model
{
    protected $table = 'youtube_videos';
    protected $fillable = ['name', 'url'];
}
