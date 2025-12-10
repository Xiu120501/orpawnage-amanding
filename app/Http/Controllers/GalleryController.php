<?php

namespace App\Http\Controllers;

use App\Models\GalleryPost;
use App\Traits\Auditable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class GalleryController extends Controller
{

  use Auditable;

  const MAX_IMAGE_SIZE = 10240; // KB
  const MAX_IMAGE_WIDTH = 800;
  const MAX_IMAGE_HEIGHT = 800;

  /**
   * User-facing gallery page
   */
  public function publicIndex()
  {
    $category = request('category', 'all');
    $direction = request('direction', 'desc');

    $query = GalleryPost::orderBy('created_at', $direction);

    if ($category !== 'all') {
      $query->where('category', $category);
    }

    // Get all gallery posts grouped by month
    $galleryPosts = $query->get()
      ->groupBy(function ($item) {
        return $item->created_at->format('F Y');
      });

    $categories = [
      'adopted' => 'Adopted Pets',
      'surrendered' => 'Surrendered Animals',
      'rescued' => 'Rescued Animals',
      'other' => 'Other Operations'
    ];

    // Get available years for filter (optional)
    $availableYears = GalleryPost::selectRaw('YEAR(created_at) as year')
      ->distinct()
      ->orderBy('year', 'DESC')
      ->pluck('year');

    return view('gallery', compact(
      'galleryPosts',
      'categories',
      'category',
      'direction',
      'availableYears'
    ));
  }

  // admin
  public function index()
  {
    $category = request('category', 'all');
    $direction = request('direction', 'desc');

    $query = GalleryPost::orderBy('created_at', $direction);

    if ($category !== 'all') {
      $query->where('category', $category);
    }

    $galleryPosts = $query->get()
      ->groupBy(function ($item) {
        return $item->created_at->format('F Y');
      });

    $categories = [
      'adopted' => 'Adopted Pets',
      'surrendered' => 'Surrendered Animals',
      'rescued' => 'Rescued Animals',
      'other' => 'Other Operations'
    ];

    // Get available years (optional - can be removed if not needed)
    $availableYears = GalleryPost::selectRaw('YEAR(created_at) as year')
      ->distinct()
      ->orderBy('year', 'DESC')
      ->pluck('year');

    return view('admin.gallery', compact(
      'galleryPosts',
      'categories',
      'category',
      'direction',
      'availableYears'
    ));
  }

  public function store(Request $request)
  {
    $request->validate([
      'images' => 'required|array|max:5',
      'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
      'category' => 'required|in:adopted,surrendered,rescued,other',
    ], [
      'images.required' => 'Please select at least one image.',
      'images.max' => 'You can upload a maximum of 5 images at once.',
      'images.*.image' => 'The file must be an image.',
      'images.*.mimes' => 'The image must be a jpeg, png, jpg, gif, or webp file.',
      'images.*.max' => 'Each image must be smaller than 5MB.',
    ]);

    if ($request->hasFile('images')) {
      $uploadedImages = [];
      $errors = [];

      foreach ($request->file('images') as $index => $image) {
        try {
          if (!$image->isValid()) {
            $errors[] = "File " . ($index + 1) . " is invalid.";
            continue;
          }

          $filename = Str::random(20) . '.webp';
          $storagePath = 'gallery/' . $filename;

          // Optimize and store image
          $this->optimizeAndStoreImage($image, $storagePath);

          // Check file size
          $fileSize = Storage::disk('public')->size($storagePath);
          if ($fileSize > (self::MAX_IMAGE_SIZE * 1024)) {
            Storage::disk('public')->delete($storagePath);
            $errors[] = "File " . ($index + 1) . " is still too large after optimization.";
            continue;
          }

          $uploadedImages[] = $storagePath;
        } catch (\Exception $e) {
          $errors[] = "Failed to process file " . ($index + 1) . ": " . $e->getMessage();
        }
      }

      if (count($uploadedImages) > 0) {
        $nextOrder = (GalleryPost::max('order') ?? 0) + 1;

        // Create gallery post with all images
        $galleryPost = GalleryPost::create([
          'title' => 'Gallery Post - ' . now()->format('M d, Y H:i'),
          'category' => $request->category,
          'images' => json_encode($uploadedImages),
          'order' => $nextOrder,
        ]);

        // Record audit trail
        $this->recordAuditTrail(
          'create_gallery_post',
          "Created gallery post with " . count($uploadedImages) . " images in category: {$request->category}",
          [
            'gallery_post_id' => $galleryPost->id,
            'category' => $request->category,
            'image_count' => count($uploadedImages)
          ],
          $request
        );

        $message = "Gallery post created with " . count($uploadedImages) . " image(s)!";
        if (!empty($errors)) {
          $message .= " However, some files failed: " . implode(', ', $errors);
        }

        return redirect()->route('gallery.index')->with('success', $message);
      } else {
        $errorMessage = 'No images were successfully uploaded.';
        if (!empty($errors)) {
          $errorMessage .= ' Errors: ' . implode(', ', $errors);
        } else {
          $errorMessage .= ' Please check your files and try again.';
        }

        return redirect()->route('gallery.index')->with('error', $errorMessage);
      }
    }

    return redirect()->route('gallery.index')->with('error', 'No images were selected. Please select at least one image.');
  }

  public function update(Request $request, GalleryPost $gallery)
  {
    $oldCategory = $gallery->category;

    $request->validate([
      'category' => 'required|in:adopted,surrendered,rescued,other',
    ]);

    $gallery->update([
      'category' => $request->category,
    ]);

    // Record audit trail
    $this->recordAuditTrail(
      'update_gallery_post',
      "Updated gallery post category from {$oldCategory} to {$request->category}",
      [
        'gallery_post_id' => $gallery->id,
        'old_category' => $oldCategory,
        'new_category' => $request->category
      ],
      $request
    );

    return redirect()->route('gallery.index')->with('success', 'Gallery post updated successfully!');
  }

  public function destroy(GalleryPost $gallery)
  {
    $imageCount = count(json_decode($gallery->images, true));
    $category = $gallery->category;

    // Delete all associated images
    $images = json_decode($gallery->images, true);
    foreach ($images as $imagePath) {
      Storage::disk('public')->delete($imagePath);
    }

    $gallery->delete();

    // Record audit trail
    $this->recordAuditTrail(
      'delete_gallery_post',
      "Deleted gallery post with {$imageCount} images from category: {$category}",
      [
        'gallery_post_id' => $gallery->id,
        'category' => $category,
        'image_count' => $imageCount
      ]
    );

    return redirect()->route('gallery.index')->with('success', 'Gallery post deleted successfully!');
  }

  public function bulkDestroy(Request $request)
  {
    $request->validate([
      'ids' => 'required|array',
      'ids.*' => 'exists:gallery_posts,id'
    ]);

    $posts = GalleryPost::whereIn('id', $request->ids)->get();
    $deletedCount = 0;
    $categories = [];

    foreach ($posts as $post) {
      // Delete all associated images
      $images = json_decode($post->images, true);
      foreach ($images as $imagePath) {
        Storage::disk('public')->delete($imagePath);
      }

      $categories[] = $post->category;
      $post->delete();
      $deletedCount++;
    }

    // Record audit trail for bulk deletion
    $this->recordAuditTrail(
      'bulk_delete_gallery_posts',
      "Bulk deleted {$deletedCount} gallery posts",
      [
        'deleted_count' => $deletedCount,
        'post_ids' => $request->ids,
        'categories' => array_count_values($categories), // Count of posts per category
        'total_images_deleted' => array_sum(array_map(function ($post) {
          return count(json_decode($post->images, true));
        }, $posts->toArray()))
      ],
      $request
    );

    return redirect()->route('gallery.index')->with('success', $deletedCount . ' gallery post(s) deleted successfully!');
  }

  public function removeImage(Request $request, GalleryPost $gallery)
  {
    $request->validate([
      'image_path' => 'required|string'
    ]);

    $imageToRemove = $request->image_path;
    $images = json_decode($gallery->images, true);

    // Verify the image exists in this post
    if (!in_array($imageToRemove, $images)) {
      return redirect()->route('gallery.index')->with('error', 'Image not found in this gallery post.');
    }

    // Remove the image from the array
    $updatedImages = array_filter($images, function ($image) use ($imageToRemove) {
      return $image !== $imageToRemove;
    });

    // Delete the physical file
    Storage::disk('public')->delete($imageToRemove);

    if (count($updatedImages) === 0) {
      // If no images left, delete the entire post
      $gallery->delete();

      // Record audit trail
      $this->recordAuditTrail(
        'delete_gallery_post',
        "Deleted gallery post after removing last image",
        [
          'gallery_post_id' => $gallery->id
        ]
      );

      return redirect()->route('gallery.index')->with('success', 'Image removed and post deleted since no images remain.');
    }

    // Update the post with remaining images
    $gallery->update([
      'images' => json_encode(array_values($updatedImages))
    ]);

    // Record audit trail
    $this->recordAuditTrail(
      'remove_gallery_image',
      "Removed image from gallery post",
      [
        'gallery_post_id' => $gallery->id,
        'remaining_images' => count($updatedImages)
      ],
      $request
    );

    return redirect()->route('gallery.index')->with('success', 'Image removed successfully!');
  }

  /**
   * Get single gallery post for editing
   */
  public function show(GalleryPost $gallery)
  {
    return response()->json([
      'id' => $gallery->id,
      'images' => json_decode($gallery->images, true),
      'category' => $gallery->category,
      'created_at' => $gallery->created_at->format('Y-m-d\TH:i'),
    ]);
  }

  /**
   * Optimize and store uploaded image with reduced file size
   */
  private function optimizeAndStoreImage($imageFile, $storagePath)
  {
    $manager = new ImageManager(new Driver());
    $image = $manager->read($imageFile->getPathname());

    // Optimize image dimensions
    $currentWidth = $image->width();
    $currentHeight = $image->height();

    if ($currentWidth > self::MAX_IMAGE_WIDTH || $currentHeight > self::MAX_IMAGE_HEIGHT) {
      $image->scale(
        width: self::MAX_IMAGE_WIDTH,
        height: self::MAX_IMAGE_HEIGHT
      );
    }

    // Encode as WebP with quality setting for best compression
    $optimizedImage = $image->toWebp(75);

    // Store the optimized image
    Storage::disk('public')->put($storagePath, $optimizedImage);
  }
}
