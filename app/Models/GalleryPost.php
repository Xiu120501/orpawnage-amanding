<?php
// [file name]: app/Models/GalleryPost.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryPost extends Model
{
  use HasFactory;

  protected $table = 'gallery_posts';

  protected $fillable = [
    'title',
    'category',
    'images',
    'order',
  ];

  protected $casts = [
    'images' => 'array',
  ];

  /**
   * Get the category name in a readable format
   */
  public function getCategoryNameAttribute()
  {
    $categories = [
      'adopted' => 'Adopted Pets',
      'surrendered' => 'Surrendered Animals',
      'rescued' => 'Rescued Animals',
      'other' => 'Other Operations'
    ];

    return $categories[$this->category] ?? 'Unknown Category';
  }

  /**
   * Get the first image for preview purposes
   */
  public function getFirstImageAttribute()
  {
    $images = $this->images ?? [];
    return !empty($images) ? $images[0] : null;
  }

  /**
   * Get the image count for this post
   */
  public function getImageCountAttribute()
  {
    return count($this->images ?? []);
  }

  /**
   * Scope for filtering by category
   */
  public function scopeByCategory($query, $category)
  {
    if ($category && $category !== 'all') {
      return $query->where('category', $category);
    }
    return $query;
  }

  /**
   * Scope for ordering
   */
  public function scopeOrdered($query)
  {
    return $query->orderBy('order')->orderBy('created_at', 'desc');
  }
}
