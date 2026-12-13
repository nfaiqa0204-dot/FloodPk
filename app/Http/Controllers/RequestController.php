<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FloodRequest;
use App\Models\VolunteerResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RequestController extends Controller
{
    // Create new request
    public function create(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Please login first']);
        }

        $request->validate([
            'area_name' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'need_type' => 'required',
        ]);

        $floodRequest = FloodRequest::create([
            'user_id' => Auth::id(),
            'area_name' => $request->area_name,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'need_type' => $request->need_type,
            'description' => $request->description,
            'urgency' => $request->urgency ?? 'normal',
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'Request submitted successfully!',
            'request_id' => $floodRequest->id
        ]);
    }

    // Get My Requests
    public function myRequests()
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Please login first']);
        }

        $requests = FloodRequest::where('user_id', Auth::id())
                                ->orderBy('created_at', 'desc')
                                ->get();

        return response()->json(['success' => true, 'requests' => $requests]);
    }

    // Get All Verified Requests
    public function all()
    {
        $requests = FloodRequest::with(['user:id,full_name,phone'])
                                ->whereIn('status', ['verified', 'in_progress'])
                                ->orderByRaw("FIELD(urgency, 'critical', 'high', 'normal')")
                                ->orderBy('created_at', 'desc')
                                ->get()
                                ->map(function ($req) {
                                    $req->full_name = $req->user->full_name;
                                    $req->phone = $req->user->phone;
                                    return $req;
                                });

        return response()->json(['success' => true, 'requests' => $requests]);
    }

    // Update Status (Volunteer)
    public function updateStatus(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Please login first']);
        }

        $floodRequest = FloodRequest::find($request->request_id);
        if (!$floodRequest) {
            return response()->json(['success' => false, 'message' => 'Request not found']);
        }

        try {
            $floodRequest->status = $request->status;
            
            $userRole = strtolower(Auth::user()->role);

            // Fix: Check if user is volunteer before assigning volunteer_id
            // Also update if not currently assigned
            if ($userRole === 'volunteer') {
                if (!$floodRequest->volunteer_id) {
                    $floodRequest->volunteer_id = Auth::id();
                }
            }
            
            $floodRequest->save();

            if (in_array($request->status, ['in_progress', 'completed'])) {
                // Only track volunteer response if user is a volunteer
                if ($userRole === 'volunteer') {
                    VolunteerResponse::firstOrCreate([
                        'request_id' => $floodRequest->id,
                        'volunteer_id' => Auth::id()
                    ]);
                }
            }

            return response()->json(['success' => true, 'message' => 'Status updated!']);
        } catch (\Exception $e) {
            Log::error('Update Status Error: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    // Global Stats
    public function stats()
    {
        return response()->json([
            'success' => true,
            'stats' => [
                'total_requests' => FloodRequest::count(),
                'verified_areas' => FloodRequest::whereIn('status', ['verified', 'in_progress', 'completed'])
                                                ->distinct('area_name')
                                                ->count('area_name'),
                'active_volunteers' => \App\Models\User::where('role', 'volunteer')->count() // Simple count
            ]
        ]);
    }

    // Volunteer Stats
    public function volunteerStats()
    {
        if (!Auth::check()) return response()->json(['success' => false]);
        
        $userId = Auth::id();
        
        return response()->json([
            'success' => true,
            'stats' => [
                'active_helps' => FloodRequest::where('volunteer_id', $userId)->where('status', 'in_progress')->count(),
                'completed_helps' => FloodRequest::where('volunteer_id', $userId)->where('status', 'completed')->count(),
                'available_requests' => FloodRequest::where('status', 'verified')->count()
            ]
        ]);
    }

    // Get Volunteer Completed History
    public function volunteerHistory()
    {
        if (!Auth::check()) return response()->json(['success' => false, 'message' => 'Please login first']);
        
        $requests = FloodRequest::with(['user:id,full_name,phone'])
                                ->where('volunteer_id', Auth::id())
                                ->where('status', 'completed')
                                ->orderBy('updated_at', 'desc')
                                ->get()
                                ->map(function ($req) {
                                    $req->full_name = $req->user->full_name;
                                    $req->phone = $req->user->phone;
                                    return $req;
                                });

        return response()->json(['success' => true, 'requests' => $requests]);
    }
}
