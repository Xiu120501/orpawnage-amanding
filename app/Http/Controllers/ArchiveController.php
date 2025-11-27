<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\AdoptionApplication;
use App\Models\SurrenderApplication;
use App\Models\MissingPetReport;
use App\Models\AnimalAbuseReport;
use App\Traits\Auditable;

class ArchiveController extends Controller
{
    use Auditable;

    public function index()
    {
        $type = request('type', 'pets');
        $perPage = 9;

        $items = match ($type) {
            'pets' => Pet::whereNotNull('archived_at')
                ->orderBy('archived_at', 'desc')
                ->paginate($perPage),
            'adoption' => AdoptionApplication::withTrashed()
                ->with(['user' => function ($query) {
                    $query->withTrashed();
                }])
                ->where('status', 'archived')
                ->orderBy('updated_at', 'desc')
                ->paginate($perPage),
            'surrender' => SurrenderApplication::withTrashed()
                ->with(['user' => function ($query) {
                    $query->withTrashed();
                }])
                ->where('status', 'archived')
                ->orderBy('updated_at', 'desc')
                ->paginate($perPage),
            'missing' => MissingPetReport::withTrashed()
                ->with(['user' => function ($query) {
                    $query->withTrashed();
                }])
                ->where('status', 'archived')
                ->orderBy('updated_at', 'desc')
                ->paginate($perPage),
            'abused' => AnimalAbuseReport::withTrashed()
                ->with(['user' => function ($query) {
                    $query->withTrashed();
                }])
                ->where('status', 'archived')
                ->orderBy('updated_at', 'desc')
                ->paginate($perPage),
            default => null,
        };

        return view('admin.archives', [
            'items' => $items,
            'type' => $type
        ]);
    }

    public function restore($type, $id)
    {
        $item = match ($type) {
            'pets' => Pet::findOrFail($id),
            'adoption' => AdoptionApplication::withTrashed()->findOrFail($id),
            'surrender' => SurrenderApplication::withTrashed()->findOrFail($id),
            'missing' => MissingPetReport::withTrashed()->findOrFail($id),
            'abused' => AnimalAbuseReport::withTrashed()->findOrFail($id),
            default => null,
        };

        if (!$item) {
            return back()->with('error', 'Invalid archive type');
        }

        $itemName = $this->getItemName($type, $item);

        if ($type === 'pets') {
            $item->update([
                'is_hidden' => 0,
                'archived_at' => null,
                'archive_reason' => null,
                'archive_notes' => null
            ]);
        } else {
            $item->update(['status' => $item->previous_status ?? $this->getDefaultStatus($type)]);
        }

        // Record audit trail
        $this->recordAuditTrail(
            'restore_archive',
            "Restored {$type} item: {$itemName}",
            [
                'item_type' => $type,
                'item_id' => $item->id,
                'item_name' => $itemName
            ]
        );

        return back()->with('success', 'Item has been unarchived successfully.');
    }

    public function destroy($type, $id)
    {
        $item = match ($type) {
            'pets' => Pet::findOrFail($id),
            'adoption' => AdoptionApplication::withTrashed()->findOrFail($id),
            'surrender' => SurrenderApplication::withTrashed()->findOrFail($id),
            'missing' => MissingPetReport::withTrashed()->findOrFail($id),
            'abused' => AnimalAbuseReport::withTrashed()->findOrFail($id),
            default => null,
        };

        if (!$item) {
            return back()->with('error', 'Invalid archive type');
        }

        $itemName = $this->getItemName($type, $item);

        // Record audit trail before deletion
        $this->recordAuditTrail(
            'delete_archive',
            "Deleted {$type} item from archives: {$itemName}",
            [
                'item_type' => $type,
                'item_id' => $item->id,
                'item_name' => $itemName
            ]
        );

        // Soft delete the item (or force delete if already trashed)
        if ($item->trashed()) {
            $item->forceDelete();
        } else {
            $item->delete();
        }

        return back()->with('success', 'Item has been deleted.');
    }

    protected function getDefaultStatus($type)
    {
        return match ($type) {
            'adoption', 'surrender' => 'rejected',
            'missing', 'abused' => 'acknowledged',
            default => null,
        };
    }

    protected function getItemName($type, $item)
    {
        return match ($type) {
            'pets' => "Pet #{$item->pet_number} ({$item->pet_name})",
            'adoption' => "Adoption #{$item->transaction_number}",
            'surrender' => "Surrender #{$item->transaction_number}",
            'missing' => "Missing Pet #{$item->report_number}",
            'abused' => "Abuse Report #{$item->report_number}",
            default => "Item #{$item->id}",
        };
    }
}
