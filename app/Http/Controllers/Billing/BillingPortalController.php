<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class BillingPortalController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $studentIds = collect();

        if ($user->student) {
            $studentIds->push($user->student->id);
        }

        if ($user->parentProfile) {
            $studentIds = $studentIds->merge($user->parentProfile->students()->pluck('students.id'));
        }

        $invoices = Invoice::query()
            ->with([
                'student',
                'program',
                'payments',
                'paymentConfirmations' => fn ($query) => $query->latest(),
            ])
            ->forCurrentTenant()
            ->whereIn('student_id', $studentIds->unique()->values())
            ->latest()
            ->paginate(10);

        return view('billing.portal.index', compact('invoices'));
    }
}
