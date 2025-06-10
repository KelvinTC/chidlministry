<?php

namespace App\Http\Controllers;

use App\Filters\AttendanceFilter;
use App\filters\UserFilter;
use App\Models\Attendance;
use App\Models\Child;
use App\Models\Guardian;
use App\Models\User;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
//    public function index(Request $request)
//    {
//        return Attendance::with(['child', 'child.guardians'])
//            ->orderBy('date', 'desc')
//            ->paginate(20);
//
//    }

    public function index(AttendanceFilter $filter)
    {
        $list = Attendance::filter($filter, [
        ])->paginate(
            request()->get('size')
                ? request()->get('size')
                : 30
        );

        return api()
            ->data('attendance' , $list)
            ->build();


      dd($list);
    }





    public function checkIn(Request $request)
    {
        $request->validate([
            'guardian_national_id' => 'required|exists:guardians,national_id',
            'child_ids' => 'required|array|min:1',  // at least one child ID
            'child_ids.*' => 'exists:children,id'
        ]);

        $guardian = Guardian::where('national_id', $request->guardian_national_id)->first();
        $children = Child::whereIn('id', $request->child_ids)->get();

        $attendances = [];
        $skipped = [];

        foreach ($children as $child) {
            // Check if child is already checked in today
            $existing = Attendance::where('child_id', $child->id)
                ->whereDate('date', today())
                ->first();

            if ($existing) {
                $skipped[] = $child->id; // Skip already checked-in children
                continue;
            }

            $attendances[] = Attendance::create([
                'child_id' => $child->id,
                'date' => today(),
                'check_in' => now(),
                'checked_by' => $guardian->national_id,
                'status' => 'present'
            ]);
        }

        if (count($attendances) === 0) {
            return response()->json([
                'message' => 'No children were checked in (all already checked in or invalid).',
                'skipped' => $skipped,
            ], 400);
        }

        return response()->json([
            'message' => 'Check-in successful',
            'checked_in' => $attendances,
            'skipped' => $skipped,
        ]);
    }


    public function checkOut(Request $request)
    {
        $request->validate([
            'guardian_national_id' => 'required|exists:guardians,national_id',
            'child_ids' => 'required|array|min:1',
            'child_ids.*' => 'exists:children,id'
        ]);

        $guardian = Guardian::where('national_id', $request->guardian_national_id)->first();
        $checkedOut = [];
        $skipped = [];

        foreach ($request->child_ids as $childId) {
            // Find attendance record for today with no check_out yet
            $attendance = Attendance::where('child_id', $childId)
                ->whereDate('date', today())
                ->whereNull('check_out')
                ->first();

            if ($attendance) {
                $attendance->update([
                    'check_out' => now(),
                    'checked_by' => $guardian->national_id,
                    'status' => 'checked_out'
                ]);
                $checkedOut[] = $attendance;
            } else {
                $skipped[] = $childId;
            }
        }

        if (count($checkedOut) === 0) {
            return response()->json([
                'message' => 'No children were checked out (none were checked in or already checked out).',
                'skipped' => $skipped,
            ], 400);
        }

        return response()->json([
            'message' => 'Check-out successful',
            'checked_out' => $checkedOut,
            'skipped' => $skipped,
        ]);
    }


    public function getTodayRecords()
    {
        return Attendance::with(['child', 'child.guardians'])
            ->whereDate('date', today())
            ->get();
    }

    public function getTodayStatistics()
    {
        return [
            'total_checkins' => Attendance::whereDate('date', today())->count(),
            'total_checkouts' => Attendance::whereDate('date', today())
                ->whereNotNull('check_out')
                ->count(),
            'present_count' => Attendance::whereDate('date', today())
                ->whereNull('check_out')
                ->count()
        ];
    }

    // In AttendanceController.php
    public function checkInByGuardian(Request $request)
    {
        $request->validate([
            'guardian_national_id' => 'required|exists:guardians,national_id'
        ]);

        $guardian = Guardian::with(['children' => function($query) {
            $query->whereDoesntHave('attendances', function($q) {
                $q->whereDate('date', today());
            });
        }])->where('national_id', $request->guardian_national_id)->first();

        if ($guardian->children->isEmpty()) {
            return response()->json([
                'message' => 'No children available for check-in',
                'data' => []
            ], 200);
        }

        $attendances = [];
        foreach ($guardian->children as $child) {
            $attendances[] = Attendance::create([
                'child_id' => $child->id,
                'date' => today(),
                'check_in' => now(),
                'checked_by' => $guardian->national_id,
                'status' => 'present'
            ]);
        }

        return response()->json([
            'message' => 'All children checked in successfully',
            'data' => $attendances
        ]);
    }

    public function checkInByQrCode(Request $request)
    {
        $request->validate([
            'code' => 'required|string'
        ]);

        // You can decide what the QR code maps to:
        // Option A: It’s a guardian national ID
        // Option B: It’s a child unique code (e.g. from children.qr_code column)

        // Here’s Option A: Assume it’s a Guardian National ID
        $guardian = Guardian::where('national_id', $request->code)->first();

        if (!$guardian) {
            return response()->json(['message' => 'Guardian not found.'], 404);
        }

        // Filter only children who haven’t been checked in today
        $children = $guardian->children()->whereDoesntHave('attendances', function ($query) {
            $query->whereDate('date', today());
        })->get();

        if ($children->isEmpty()) {
            return response()->json(['message' => 'No children available for check-in'], 400);
        }

        $attendances = [];
        foreach ($children as $child) {
            $attendances[] = Attendance::create([
                'child_id' => $child->id,
                'date' => today(),
                'check_in' => now(),
                'checked_by' => $guardian->national_id,
                'status' => 'present'
            ]);
        }

        return response()->json([
            'message' => 'QR check-in successful',
            'checked_in' => $attendances
        ]);
    }

}
