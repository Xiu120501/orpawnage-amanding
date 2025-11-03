<?php

namespace App\Traits;

use App\Models\AuditTrail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

trait Auditable
{
    /**
     * Record admin actions for audit trail
     */
    protected function recordAuditTrail($action, $description, $data = null, Request $request = null)
    {
        if (Auth::check() && (Auth::user()->isAdmin || Auth::user()->isSuperAdmin)) {
            AuditTrail::record(Auth::id(), $action, $description, $data, $request);
        }
    }
}
