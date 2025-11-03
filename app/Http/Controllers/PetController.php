<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use App\Models\User;
use App\Notifications\NewPetAdded;
use App\Traits\Auditable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class PetController extends Controller
{
    use Auditable;

    const MAX_IMAGE_SIZE = 200; // KB
    const MAX_IMAGE_WIDTH = 800;
    const MAX_IMAGE_HEIGHT = 800;

    public function create()
    {
        $query = Pet::whereNull('archived_at')
            ->whereNotIn('id', function ($subQuery) {
                $subQuery->select('pet_id')
                    ->from('adoption_applications')
                    ->whereIn('status', ['to be scheduled', 'adoption on-going', 'picked up']);
            });

        // Search functionality
        if (request()->filled('search')) {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->where('pet_number', 'LIKE', "%{$search}%")
                    ->orWhere('pet_name', 'LIKE', "%{$search}%")
                    ->orWhere('breed', 'LIKE', "%{$search}%");
            });
        }

        // Apply filters
        if (request()->filled('species')) {
            $query->where('species', request('species'));
        }

        if (request()->filled('sex')) {
            $query->where('sex', request('sex'));
        }

        if (request()->filled('reproductive_status')) {
            $query->where('reproductive_status', request('reproductive_status'));
        }

        if (request()->filled('color')) {
            $query->where('color', request('color'));
        }

        if (request()->filled('source')) {
            $query->where('source', request('source'));
        }

        // Adoption Status Filter
        if (request()->filled('adoption_status')) {
            $status = request('adoption_status');
            if ($status === 'available') {
                $query->where(function ($q) {
                    $q->whereDoesntHave('adoptionApplication')
                        ->orWhereHas('adoptionApplication', function ($q) {
                            $q->whereIn('status', ['to be confirmed', 'confirmed', 'to be scheduled', 'rejected']);
                        });
                });
            } elseif ($status === 'in_process') {
                $query->whereHas('adoptionApplication', function ($q) {
                    $q->whereIn('status', ['to be confirmed', 'confirmed', 'to be scheduled']);
                });
            }
        }

        // Apply sorting (default to newest arrivals)
        if (request()->filled('sort_by')) {
            switch (request('sort_by')) {
                case 'latest':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'oldest':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'youngest':
                    $query->orderByRaw("
                        CASE
                            WHEN age_unit = 'years' THEN age * 12 * 4
                            WHEN age_unit = 'months' THEN age * 4
                            WHEN age_unit = 'weeks' THEN age
                            ELSE 0
                        END ASC
                    ");
                    break;
                case 'oldest_age':
                    $query->orderByRaw("
                        CASE
                            WHEN age_unit = 'years' THEN age * 12 * 4
                            WHEN age_unit = 'months' THEN age * 4
                            WHEN age_unit = 'weeks' THEN age
                            ELSE 0
                        END DESC
                    ");
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $perPage = request()->get('per_page', 8);
        $pets = $query->paginate($perPage)->appends(request()->query());

        return view('admin.pets', compact('pets'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pet_number' => ['required', 'integer', 'min:1', 'max:100'],
            'pet_name' => ['nullable', 'string'],
            'species' => ['required', Rule::in(['feline', 'canine'])],
            'breed' => ['nullable', 'string', 'max:255'],
            'age' => ['required', 'numeric', 'min:0.1', 'max:100', 'regex:/^\d+(\.\d{1,2})?$/'],
            'age_unit' => ['required', Rule::in(['months', 'years', 'weeks'])],
            'sex' => ['required', Rule::in(['male', 'female'])],
            'reproductive_status' => ['required', Rule::in(['intact', 'neutered', 'unknown'])],
            'color' => ['required', Rule::in([
                'black',
                'white',
                'gray',
                'brown',
                'orange',
                'brindle',
                'calico',
                'tabby',
                'bi-color',
                'tri-color',
                'others'
            ])],
            'source' => ['required', Rule::in(['surrendered', 'rescued', 'other'])],
            'image' => ['required', 'file', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
        ], [
            'age.regex' => 'Age must be a valid number with up to 2 decimal places.',
            'age.numeric' => 'Age must be a valid number.',
            'age.min' => 'Age must be at least 0.1.',
            'age.max' => 'Age cannot be more than 100.',
            'image.max' => 'Image must be smaller than 5MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('modal_open', 'add');
        }

        $validated = $validator->validated();

        // Set default pet name if empty
        $validated['pet_name'] = trim($validated['pet_name'] ?? '') !== ''
            ? $validated['pet_name']
            : 'N/A';

        // Normalize common variations
        if (in_array(strtolower($validated['pet_name']), ['n/a', 'na'])) {
            $validated['pet_name'] = 'N/A';
        }

        // Handle breed - set to null if empty
        $validated['breed'] = !empty(trim($validated['breed'] ?? ''))
            ? trim($validated['breed'])
            : null;

        // Optimize and upload image
        if ($request->hasFile('image')) {
            try {
                $timestamp = now()->format('YmdHis');
                $filename = "pet{$validated['pet_number']}_{$timestamp}.webp";
                $storagePath = 'pet-images/' . $filename;

                // Optimize and store image
                $this->optimizeAndStoreImage($request->file('image'), $storagePath);

                // Check file size
                $fileSize = Storage::disk('public')->size($storagePath);
                if ($fileSize > (self::MAX_IMAGE_SIZE * 1024)) {
                    Storage::disk('public')->delete($storagePath);
                    return redirect()->back()
                        ->withErrors(['image' => 'Image is still too large after optimization. Please use a smaller image.'])
                        ->withInput()
                        ->with('modal_open', 'add');
                }

                $validated['image_path'] = $storagePath;
            } catch (\Exception $e) {
                return redirect()->back()
                    ->withErrors(['image' => 'Failed to process image: ' . $e->getMessage()])
                    ->withInput()
                    ->with('modal_open', 'add');
            }
        }

        unset($validated['image']);

        $pet = Pet::create($validated);

        // Record audit trail
        $this->recordAuditTrail(
            'create_pet',
            "Added new pet #{$pet->pet_number} ({$pet->pet_name})",
            [
                'pet_id' => $pet->id,
                'pet_number' => $pet->pet_number,
                'pet_name' => $pet->pet_name,
                'species' => $pet->species
            ],
            $request
        );

        // Notify users (non-admins)
        User::whereNotNull('email_verified_at')
            ->whereNotNull('email')
            ->chunk(100, function ($users) use ($pet) {
                Notification::send($users, new NewPetAdded($pet));
            });

        return redirect()->back()->with([
            'add_success' => '<a class="text-blue-500" target="_blank" href="/services/' . $pet->slug . '/adoption-form">#' . $pet->pet_number . '</a>',
            'modal_open' => null,
        ]);
    }

    public function update(Request $request, Pet $pet)
    {
        $oldData = $pet->toArray();

        $validator = Validator::make($request->all(), [
            'pet_number' => ['required', 'integer', 'min:1', 'max:100'],
            'pet_name' => ['nullable', 'string'],
            'species' => ['required', Rule::in(['feline', 'canine'])],
            'breed' => ['nullable', 'string', 'max:255'],
            'age' => ['required', 'numeric', 'min:0.1', 'max:100', 'regex:/^\d+(\.\d{1,2})?$/'],
            'age_unit' => ['required', Rule::in(['months', 'years', 'weeks'])],
            'sex' => ['required', Rule::in(['male', 'female'])],
            'reproductive_status' => ['required', Rule::in(['intact', 'neutered', 'unknown'])],
            'color' => ['required', Rule::in([
                'black',
                'white',
                'gray',
                'brown',
                'orange',
                'brindle',
                'calico',
                'tabby',
                'bi-color',
                'tri-color',
                'others'
            ])],
            'source' => ['required', Rule::in(['surrendered', 'rescued', 'other'])],
            'image' => ['nullable', 'file', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
        ], [
            'age.regex' => 'Age must be a valid number with up to 2 decimal places.',
            'age.numeric' => 'Age must be a valid number.',
            'age.min' => 'Age must be at least 0.1.',
            'age.max' => 'Age cannot be more than 100.',
            'image.max' => 'Image must be smaller than 5MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator, 'edit_pet')
                ->withInput()
                ->with([
                    'modal_open' => 'edit',
                    'edit_pet_id' => $pet->id
                ]);
        }

        $validated = $validator->validated();

        // Set default pet name if empty
        $validated['pet_name'] = trim($validated['pet_name'] ?? '') !== ''
            ? $validated['pet_name']
            : 'N/A';

        // Normalize "n/a" or similar entries
        if (in_array(strtolower($validated['pet_name']), ['n/a', 'na'])) {
            $validated['pet_name'] = 'N/A';
        }

        // Handle breed - set to null if empty
        $validated['breed'] = !empty(trim($validated['breed'] ?? ''))
            ? trim($validated['breed'])
            : null;

        // Handle image upload with optimization
        if ($request->hasFile('image')) {
            try {
                // Delete old image
                if ($pet->image_path && Storage::disk('public')->exists($pet->image_path)) {
                    Storage::disk('public')->delete($pet->image_path);
                }

                $timestamp = now()->format('YmdHis');
                $filename = "pet{$validated['pet_number']}_{$timestamp}.webp";
                $storagePath = 'pet-images/' . $filename;

                // Optimize and store image
                $this->optimizeAndStoreImage($request->file('image'), $storagePath);

                // Check file size
                $fileSize = Storage::disk('public')->size($storagePath);
                if ($fileSize > (self::MAX_IMAGE_SIZE * 1024)) {
                    Storage::disk('public')->delete($storagePath);
                    return redirect()->back()
                        ->withErrors(['image' => 'Image is still too large after optimization. Please use a smaller image.'], 'edit_pet')
                        ->withInput()
                        ->with([
                            'modal_open' => 'edit',
                            'edit_pet_id' => $pet->id,
                            'edit_pet_data' => $pet
                        ]);
                }

                $validated['image_path'] = $storagePath;
            } catch (\Exception $e) {
                return redirect()->back()
                    ->withErrors(['image' => 'Failed to process image: ' . $e->getMessage()], 'edit_pet')
                    ->withInput()
                    ->with([
                        'modal_open' => 'edit',
                        'edit_pet_id' => $pet->id,
                        'edit_pet_data' => $pet
                    ]);
            }
        }

        unset($validated['image']);

        $pet->update($validated);

        // Record audit trail
        $this->recordAuditTrail(
            'update_pet',
            "Updated pet #{$pet->pet_number} ({$pet->pet_name})",
            [
                'pet_id' => $pet->id,
                'pet_number' => $pet->pet_number,
                'pet_name' => $pet->pet_name,
                'old_data' => $oldData,
                'new_data' => $pet->toArray()
            ],
            $request
        );

        return redirect()->to(url()->previous())
            ->with([
                'edit_pet_id' => $pet->id,
                'edit_success' => '<a target="_blank" class="text-blue-500" href="/services/' . $pet->slug . '/adoption-form">#' . $validated['pet_number'] . '</a>',
                'modal_open' => null,
            ]);
    }

    public function archive(Request $request, Pet $pet)
    {
        $validator = Validator::make($request->all(), [
            'archive_reason' => ['required', 'string', 'max:255'],
            'archive_notes' => [
                Rule::requiredIf(fn() => $request->archive_reason === 'Other'),
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('archive_pet_number', $pet->pet_number);
        }

        // Archive the pet
        $pet->update([
            'is_hidden' => 0,
            'archive_reason' => $request->archive_reason,
            'archive_notes' => $request->archive_notes,
            'archived_at' => now(),
        ]);

        // Get all pending applications for this pet
        $pendingApplications = \App\Models\AdoptionApplication::where('pet_id', $pet->id)
            ->whereIn('status', ['to be confirmed', 'confirmed', 'to be scheduled', 'adoption on-going'])
            ->get();

        $rejectedApplications = [];
        $rejectedCount = 0;

        foreach ($pendingApplications as $application) {
            // Determine rejection reason based on archive reason
            $rejectReason = $request->archive_reason === 'Pet has passed away'
                ? 'The pet has passed away and is no longer available for adoption.'
                : 'The pet is no longer available for adoption as it has been archived.';

            $application->update([
                'status' => 'rejected',
                'reject_reason' => $rejectReason,
            ]);

            // Send rejection notification to applicant
            $application->user->notify(new \App\Notifications\AdoptionStatusNotification($application->id));

            $rejectedApplications[] = $application->transaction_number;
            $rejectedCount++;
        }

        // Record audit trail with bulk rejection details
        $this->recordAuditTrail(
            'archive_pet',
            "Archived pet #{$pet->pet_number} ({$pet->pet_name}) - Reason: {$request->archive_reason} and rejected {$rejectedCount} pending applications",
            [
                'pet_id' => $pet->id,
                'pet_number' => $pet->pet_number,
                'pet_name' => $pet->pet_name,
                'archive_reason' => $request->archive_reason,
                'rejected_applications_count' => $rejectedCount,
                'rejected_transaction_numbers' => $rejectedApplications,
                'archive_notes' => $request->archive_notes,
                'bulk_rejection_reason' => $request->archive_reason === 'Pet has passed away'
                    ? 'The pet has passed away and is no longer available for adoption.'
                    : 'The pet is no longer available for adoption as it has been archived.'
            ],
            $request
        );

        $successMessage = $rejectedCount > 0
            ? "Pet archived successfully. {$rejectedCount} pending application(s) have been rejected and notifications sent."
            : "Pet archived successfully.";

        return back()->with('success', $successMessage);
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
