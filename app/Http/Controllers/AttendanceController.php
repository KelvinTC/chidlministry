<?php

namespace App\Http\Controllers;

use App\Filters\AttendanceFilter;
use App\Models\Attendance;
use App\Models\Child;
use App\Models\Guardian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Import DB facade for transactions

class AttendanceController extends Controller
{
    public function index(AttendanceFilter $filter)
    {
        $list = Attendance::filter($filter, [])->paginate(
            request()->get('size')
                ? request()->get('size')
                : 30
        );

        return api()->data('attendance', $list)->build();
    }

    /**
     * Handle check-in for multiple children by guardian's national ID.
     */
    public function checkIn(Request $request)
    {
        $request->validate([
            'guardian_national_id' => 'required|string|exists:guardians,national_id',
            'child_ids' => 'required|array|min:1',
            'child_ids.*' => 'exists:children,id'
        ]);

        $guardian = Guardian::where('national_id', $request->guardian_national_id)->first();

        // Security check: Ensure the guardian is actually authorized for these children
        // Assuming your Guardian model has a 'children' relationship
        $authorizedChildIds = $guardian->children->pluck('id')->toArray();
        $invalidChildIds = array_diff($request->child_ids, $authorizedChildIds);

        if (!empty($invalidChildIds)) {
            return response()->json([
                'message' => 'One or more children are not authorized for this guardian.',
                'unauthorized_children' => $invalidChildIds
            ], 403);
        }

        $successfulCheckIns = [];
        $skipped = [];

        DB::beginTransaction(); // Start a database transaction
        try {
            foreach ($request->child_ids as $childId) {
                // Check if child is already checked in today (and not checked out)
                $existing = Attendance::where('child_id', $childId)
                    ->whereDate('date', today())
                    ->whereNull('check_out') // Only consider those still present
                    ->first();

                if ($existing) {
                    $skipped[] = $childId; // Child is already checked in
                    continue;
                }

                // If not already present, create new attendance record
                Attendance::create([
                    'child_id' => $childId,
                    'date' => today(),
                    'check_in' => now(),
                    'checked_by' => $guardian->national_id, // Record who checked them in
                    'status' => 'present'
                ]);
                $successfulCheckIns[] = $childId;
            }

            DB::commit(); // Commit the transaction if all good

            if (empty($successfulCheckIns) && !empty($skipped)) {
                return response()->json([
                    'message' => 'All selected children were already checked in.',
                    'skipped' => $skipped,
                ], 400);
            } elseif (empty($successfulCheckIns)) {
                return response()->json([
                    'message' => 'No children were checked in (no valid children selected or authorized).',
                ], 400);
            }

            return response()->json([
                'message' => count($successfulCheckIns) . ' children checked in successfully.',
                'checked_in_ids' => $successfulCheckIns,
                'skipped_ids' => $skipped,
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack(); // Rollback on error
            \Log::error('Check-in failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['message' => 'An error occurred during check-in. Please try again.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Handle check-out for multiple children by guardian's national ID.
     */
    public function checkOut(Request $request)
    {
        $request->validate([
            'guardian_national_id' => 'required|string|exists:guardians,national_id',
            'child_ids' => 'required|array|min:1',
            'child_ids.*' => 'exists:children,id'
        ]);

        $guardian = Guardian::where('national_id', $request->guardian_national_id)->first();

        // Security check: Ensure the guardian is actually authorized for these children
        $authorizedChildIds = $guardian->children->pluck('id')->toArray();
        $invalidChildIds = array_diff($request->child_ids, $authorizedChildIds);

        if (!empty($invalidChildIds)) {
            return response()->json([
                'message' => 'One or more children are not authorized for this guardian.',
                'unauthorized_children' => $invalidChildIds
            ], 403);
        }


        $successfulCheckOuts = [];
        $skipped = [];

        DB::beginTransaction(); // Start a database transaction
        try {
            foreach ($request->child_ids as $childId) {
                // Find the attendance record for today that is currently checked in (null check_out)
                $attendance = Attendance::where('child_id', $childId)
                    ->whereDate('date', today())
                    ->whereNull('check_out') // Only update if not already checked out
                    ->first();

                if ($attendance) {
                    $attendance->update([
                        'check_out' => now(),
                        'checked_by' => $guardian->national_id, // Record who checked them out
                        'status' => 'checked_out'
                    ]);
                    $successfulCheckOuts[] = $childId;
                } else {
                    $skipped[] = $childId; // Child not found or already checked out
                }
            }

            DB::commit(); // Commit the transaction

            if (empty($successfulCheckOuts) && !empty($skipped)) {
                return response()->json([
                    'message' => 'All selected children were not checked in or already checked out.',
                    'skipped' => $skipped,
                ], 400);
            } elseif (empty($successfulCheckOuts)) {
                return response()->json([
                    'message' => 'No children were checked out (no valid children selected or authorized).',
                ], 400);
            }

            return response()->json([
                'message' => count($successfulCheckOuts) . ' children checked out successfully.',
                'checked_out_ids' => $successfulCheckOuts,
                'skipped_ids' => $skipped,
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack(); // Rollback on error
            \Log::error('Check-out failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['message' => 'An error occurred during check-out. Please try again.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get all attendance records for today.
     */
    public function getTodayRecords()
    {
        return Attendance::with(['child', 'child.guardians'])
            ->whereDate('date', today())
            ->get();
    }

    /**
     * Get today's attendance statistics.
     */
    public function getTodayStatistics()
    {
        $today = today(); // Use a variable for consistency

        return response()->json([
            'total_checkins' => Attendance::whereDate('date', $today)->count(),
            'total_checkouts' => Attendance::whereDate('date', $today)
                ->whereNotNull('check_out')
                ->count(),
            'currently_present' => Attendance::whereDate('date', $today)
                ->whereNull('check_out')
                ->count()
        ]);
    }

    /**
     * Handles QR code scan for identifying guardian and their children's status.
     * This replaces checkInByQrCode and provides data for both check-in/out.
     */
    public function checkByQrCode(Request $request)
    {
        $request->validate([
            'qr_code_data' => 'required|string',
        ]);

        $qrData = $request->input('qr_code_data');
        $guardian = null;
        $guardianNationalId = null; // Use this variable to store the extracted national ID

        // --- Step 1: Decode/Validate QR Data ---
        // Option A: Assume QR code contains Guardian's National ID (simple, less secure but fits your current setup)
        // If your QR codes only contain the National ID, this is what you need.
        $guardianNationalId = $qrData; // Directly use QR data as National ID

        // Option B: If you're using JWTs or encrypted data, implement decryption/decoding here.
        // This is highly recommended for security.
        /*
        try {
            // Example for JWT:
            // $secretKey = config('app.jwt_secret'); // Make sure this is defined in your .env
            // $decoded = \Firebase\JWT\JWT::decode($qrData, new \Firebase\JWT\Key($secretKey, 'HS256'));
            // if (isset($decoded->exp) && $decoded->exp < time()) {
            //     return response()->json(['message' => 'QR Code has expired.'], 401);
            // }
            // $guardianNationalId = $decoded->guardian_national_id ?? null; // Assuming JWT contains 'guardian_national_id'
            // if (!$guardianNationalId) {
            //     return response()->json(['message' => 'Invalid QR Code data (missing guardian ID).'], 400);
            // }
            // Optional: Implement JTI (JWT ID) for single-use tokens to prevent replay attacks
            // if (isset($decoded->jti) && Attendance::where('qr_jti', $decoded->jti)->exists()) {
            //     return response()->json(['message' => 'This QR Code has already been used.'], 409);
            // }
        } catch (\Exception $e) {
            \Log::error('QR Code data processing failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['message' => 'Invalid or malformed QR Code.', 'error' => $e->getMessage()], 400);
        }
        */
        // --- End QR Data Validation ---

        if (empty($guardianNationalId)) {
            return response()->json(['message' => 'QR Code data could not be processed into a valid guardian ID.'], 400);
        }

        // Step 2: Find Guardian
        $guardian = Guardian::where('national_id', $guardianNationalId)->first();

        if (!$guardian) {
            return response()->json(['message' => 'Guardian not found for this QR code.'], 404);
        }

        // Step 3: Get Children and Determine Current Attendance Status
        $childrenData = [];
        $presentChildrenCount = 0;
        $availableChildrenCount = 0; // Children not currently checked in

        foreach ($guardian->children as $child) {
            // Get current attendance status for each child for today
            $currentAttendance = Attendance::where('child_id', $child->id)
                ->whereDate('date', today())
                ->whereNull('check_out') // Child is present if check_out is null
                ->first();

            $status = $currentAttendance ? 'present' : 'available'; // 'present' for checked in, 'available' for not
            if ($status === 'present') {
                $presentChildrenCount++;
            } else {
                $availableChildrenCount++;
            }

            $childrenData[] = [
                'id' => $child->id,
                'full_name' => $child->first_name . ' ' . $child->last_name,
                'age' => $child->age, // Ensure your Child model has an 'age' attribute or accessor
                'current_status' => $status,
            ];
        }

        // Step 4: Suggest an Action based on children's status
        $actionTaken = null;
        $message = "Guardian recognized. Please select children for attendance.";

        if ($availableChildrenCount > 0 && $presentChildrenCount === 0) {
            $actionTaken = 'checkin'; // All associated children are available for check-in
            $message = "All linked children are currently absent. Ready for check-in.";
        } elseif ($presentChildrenCount > 0 && $availableChildrenCount === 0) {
            $actionTaken = 'checkout'; // All associated children are currently present
            $message = "All linked children are currently present. Ready for check-out.";
        } elseif ($presentChildrenCount > 0 && $availableChildrenCount > 0) {
            $actionTaken = 'mixed'; // Some are present, some are not (might need user decision)
            $message = "Some linked children are present, others are absent. Please review and choose action.";
        } else {
            $message = "No children linked to this guardian found or their status is unclear.";
        }

        return response()->json([
            'message' => $message,
            'guardian_national_id' => $guardian->national_id, // Important for frontend to use in checkIn/Out calls
            'children' => $childrenData,
            'action_taken' => $actionTaken // 'checkin', 'checkout', 'mixed', or null
        ]);
    }
}
