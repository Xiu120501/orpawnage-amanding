<?php

namespace App\Http\Controllers;

use App\Models\OfficeStaff;
use App\Traits\Auditable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OfficeStaffController extends Controller
{
    use Auditable;

    public function index(Request $request)
    {
        $query = OfficeStaff::query();

        // Tab filter
        $tab = $request->get('tab', 'all');
        if ($tab === 'recent') {
            $query->where('created_at', '>=', now()->subDays(30));
        }

        // Search filter
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%");
            });
        }

        // Sort filter
        $sort = $request->get('sort', 'order');
        switch ($sort) {
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'order':
            default:
                $query->orderBy('order', 'asc');
                break;
        }

        $staff = $query->paginate(12);

        // Append query parameters to pagination links
        $staff->appends($request->except('page'));

        return view('admin.office-staff', compact('staff'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        // Handle image upload or use default
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('staff-images', 'public');
        } else {
            // Copy default image to storage with unique name
            $defaultImage = 'images/profile_pic.png';
            $newFilename = 'staff-' . uniqid() . '.png';
            Storage::disk('public')->put(
                'staff-images/' . $newFilename,
                file_get_contents(public_path($defaultImage))
            );
            $imagePath = 'staff-images/' . $newFilename;
        }

        $staff = OfficeStaff::create([
            'name' => $request->name,
            'position' => $request->position,
            'email' => $request->email,
            'image_path' => $imagePath,
            'order' => OfficeStaff::max('order') + 1,
        ]);

        // Record audit trail
        $this->recordAuditTrail(
            'create_staff',
            "Added new office staff: {$staff->name} ({$staff->position})",
            [
                'staff_id' => $staff->id,
                'staff_name' => $staff->name,
                'position' => $staff->position,
                'email' => $staff->email
            ],
            $request
        );

        return back()->with('success', 'Staff member added successfully!');
    }

    public function update(Request $request, OfficeStaff $staff)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        $data = [
            'name' => $request->name,
            'position' => $request->position,
            'email' => $request->email,
        ];

        if ($request->hasFile('image')) {
            try {
                // Store new image first
                $newPath = $request->file('image')->store('staff-images', 'public');
                $data['image_path'] = $newPath;

                // Then safely delete old image if it exists and isn't a default image
                if ($staff->image_path && !str_contains($staff->image_path, 'profile_pic.png')) {
                    if (Storage::disk('public')->exists($staff->image_path)) {
                        Storage::disk('public')->delete($staff->image_path);
                    } else {
                        // Fallback: try deleting via public path if stored path got prefixed elsewhere
                        $publicPath = public_path('storage/' . ltrim($staff->image_path, '/'));
                        if (is_file($publicPath)) {
                            @unlink($publicPath);
                        }
                    }
                }
            } catch (\Exception $e) {
                return back()->with('error', 'Failed to update image: ' . $e->getMessage());
            }
        } elseif (!$staff->image_path) {
            // Only set default image if no image exists at all
            $defaultImage = 'images/profile_pic.png';
            $newFilename = 'staff-' . uniqid() . '.png';
            Storage::disk('public')->put(
                'staff-images/' . $newFilename,
                file_get_contents(public_path($defaultImage))
            );
            $data['image_path'] = 'staff-images/' . $newFilename;
        }

        $oldData = $staff->toArray();

        $staff->update($data);

        // Record audit trail
        $this->recordAuditTrail(
            'update_staff',
            "Updated office staff: {$staff->name}",
            [
                'staff_id' => $staff->id,
                'staff_name' => $staff->name,
                'old_data' => $oldData,
                'new_data' => $staff->toArray()
            ],
            $request
        );

        return back()->with('success', 'Staff member updated successfully!');
    }

    public function destroy(OfficeStaff $staff)
    {
        $staffName = $staff->name;

        try {
            // Only delete the image if it exists and isn't the default profile image
            if ($staff->image_path && !str_contains($staff->image_path, 'profile_pic.png')) {
                if (Storage::disk('public')->exists($staff->image_path)) {
                    Storage::disk('public')->delete($staff->image_path);
                } else {
                    $publicPath = public_path('storage/' . ltrim($staff->image_path, '/'));
                    if (is_file($publicPath)) {
                        @unlink($publicPath);
                    }
                }
            }

            $staff->delete();

            // Record audit trail
            $this->recordAuditTrail(
                'delete_staff',
                "Deleted office staff: {$staffName}",
                [
                    'staff_id' => $staff->id,
                    'staff_name' => $staffName,
                    'position' => $staff->position
                ],
            );

            return back()->with('success', 'Staff member deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete staff member: ' . $e->getMessage());
        }
    }

    public function updateOrder(Request $request, OfficeStaff $staff)
    {
        $request->validate([
            'order' => 'required|integer',
        ]);

        $oldOrder = $staff->order;
        $staff->update(['order' => $request->order]);

        // Record audit trail
        $this->recordAuditTrail(
            'update_staff_order',
            "Updated staff order for {$staff->name} from {$oldOrder} to {$request->order}",
            [
                'staff_id' => $staff->id,
                'staff_name' => $staff->name,
                'old_order' => $oldOrder,
                'new_order' => $request->order
            ],
            $request
        );

        return response()->json(['success' => true]);
    }
}
