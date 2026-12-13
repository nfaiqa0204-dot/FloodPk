<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FloodRequest;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    private function checkAdmin() {
        return Auth::check() && Auth::user()->role === 'admin';
    }

    public function pending()
    {
        if (!$this->checkAdmin()) return response()->json(['success' => false, 'message' => 'Admin only']);

        $requests = FloodRequest::with('user:id,full_name,phone,email')
                                ->where('status', 'pending')
                                ->orderBy('created_at', 'desc')
                                ->get()
                                ->map(function($req) {
                                    $req->full_name = $req->user->full_name;
                                    $req->phone = $req->user->phone;
                                    $req->email = $req->user->email;
                                    return $req;
                                });

        return response()->json(['success' => true, 'requests' => $requests]);
    }

    public function allRequests()
    {
        if (!$this->checkAdmin()) return response()->json(['success' => false, 'message' => 'Admin only']);

        $requests = FloodRequest::with('user:id,full_name,phone')
                                ->orderBy('created_at', 'desc')
                                ->get()
                                ->map(function($req) {
                                    $req->full_name = $req->user->full_name;
                                    $req->phone = $req->user->phone;
                                    return $req;
                                });

        return response()->json(['success' => true, 'requests' => $requests]);
    }

    public function verify(Request $request)
    {
        if (!$this->checkAdmin()) return response()->json(['success' => false]);

        FloodRequest::where('id', $request->request_id)->update([
            'status' => 'verified',
            'verified_by' => Auth::id()
        ]);

        return response()->json(['success' => true, 'message' => 'Request verified!']);
    }

    public function reject(Request $request)
    {
        if (!$this->checkAdmin()) return response()->json(['success' => false]);

        FloodRequest::where('id', $request->request_id)->update([
            'status' => 'rejected',
            'verified_by' => Auth::id()
        ]);

        return response()->json(['success' => true, 'message' => 'Request rejected!']);
    }

    public function setUrgent(Request $request)
    {
        if (!$this->checkAdmin()) return response()->json(['success' => false]);

        FloodRequest::where('id', $request->request_id)->update(['urgency' => 'critical']);

        return response()->json(['success' => true, 'message' => 'Marked as critical!']);
    }

    public function delete(Request $request)
    {
        if (!$this->checkAdmin()) return response()->json(['success' => false]);
     
        FloodRequest::destroy($request->request_id);

        return response()->json(['success' => true, 'message' => 'Request deleted!']);
    }

    public function stats()
    {
        return response()->json([
            'success' => true,
            'stats' => [
                'total_requests' => FloodRequest::count(),
                'completed_helps' => FloodRequest::where('status', 'completed')->count(),
                'active_zones' => FloodRequest::whereIn('status', ['verified', 'in_progress'])->distinct('area_name')->count('area_name'),
                'critical_requests' => FloodRequest::where('urgency', 'critical')->where('status', '!=', 'completed')->count(),
                'pending_requests' => FloodRequest::where('status', 'pending')->count()
            ]
        ]);
    }
}
