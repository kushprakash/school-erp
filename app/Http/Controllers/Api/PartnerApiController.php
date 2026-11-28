<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Models\PartnerPassbook;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PartnerApiController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $partner = Partner::where('email', $request->email)->first();
        if (!$partner || !Hash::check($request->password, $partner->password)) {
            return response()->json(['message' => 'Invalid partner email or password.'], 422);
        }
        if ($partner->status !== 'active') {
            return response()->json(['message' => 'This partner account is inactive.'], 403);
        }

        session([
            'partner_logged_in' => true,
            'partner_id' => $partner->id,
            'partner_name' => $partner->name,
        ]);

        return response()->json([
            'authenticated' => true,
            'partner' => $partner,
        ]);
    }

    public function logout()
    {
        session()->forget(['partner_logged_in', 'partner_id', 'partner_name']);
        return response()->json(['authenticated' => false]);
    }

    public function dashboard()
    {
        if (!session()->has('partner_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $partner = Partner::findOrFail(session('partner_id'));
        $schools = School::with(['plan', 'latestSubscription', 'statistics'])
            ->where('partner_id', $partner->id)
            ->latest('id')
            ->get();

        $passbooks = PartnerPassbook::with('school:id,school_name,school_code,owner_name,mobile,email')
            ->where('partner_id', $partner->id)
            ->latest('id')
            ->get();

        $pendingCommission = (float) $passbooks->where('payout_status', 'pending')->sum('commission_amount');
        $creditedCommission = (float) $passbooks->where('payout_status', 'credited')->sum('commission_amount');

        return response()->json([
            'partner' => $partner,
            'schools' => $schools,
            'passbooks' => $passbooks,
            'stats' => [
                'totalSchools' => $schools->count(),
                'pendingCommission' => $pendingCommission,
                'creditedCommission' => $creditedCommission,
                'nextPayoutDate' => now()->addMonthNoOverflow()->startOfMonth()->format('d M, Y'),
            ],
        ]);
    }
}

