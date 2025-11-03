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
            'adoption' => AdoptionApplication::where('status', 'archived')
                ->orderBy('updated_at', 'desc')
                ->paginate($perPage),
            'surrender' => SurrenderApplication::where('status', 'archived')
                ->orderBy('updated_at', 'desc')
                ->paginate($perPage),
            'missing' => MissingPetReport::where('status', 'archived')
                ->orderBy('updated_at', 'desc')
                ->paginate($perPage),
            'abused' => AnimalAbuseReport::where('status', 'archived')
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
            'adoption' => AdoptionApplication::findOrFail($id),
            'surrender' => SurrenderApplication::findOrFail($id),
            'missing' => MissingPetReport::findOrFail($id),
            'abused' => AnimalAbuseReport::findOrFail($id),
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
            'adoption' => AdoptionApplication::findOrFail($id),
            'surrender' => SurrenderApplication::findOrFail($id),
            'missing' => MissingPetReport::findOrFail($id),
            'abused' => AnimalAbuseReport::findOrFail($id),
            default => null,
        };

        if (!$item) {
            return back()->with('error', 'Invalid archive type');
        }

        $itemName = $this->getItemName($type, $item);

        // Soft delete the item
        $item->delete();

        // Record audit trail
        $this->recordAuditTrail(
            'delete_archive',
            "Permanently deleted {$type} item: {$itemName}",
            [
                'item_type' => $type,
                'item_id' => $item->id,
                'item_name' => $itemName
            ]
        );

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
