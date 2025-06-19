<?php

namespace App\Http\Controllers;

use App\Filters\GuardianFilter;
use App\Filters\UserFilter;
use App\Models\Child;
use App\Models\Guardian;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class GuardianController extends Controller
{
    /**
     * @param GuardianFilter $filter
     * @return JsonResponse
     */

//    public function index(GuardianFilter $filter)
//    {
//        $list = Guardian::filter($filter, [
//        ])->paginate(
//            request()->get('size')
//                ? request()->get('size')
//                : 30
//        );
//
//        return api()
//            ->data('guardians' , $list)
//            ->build();
//    }

    public function index(GuardianFilter $filter)
    {
        $list = Guardian::filter($filter, [
        ])->paginate(
            request()->get('size')
                ? request()->get('size')
                : 30
        );

        return api()
            ->data('guardian' , $list)
            ->build();
    }


    /**
     * @param Request $request
     * @return JsonResponse
     */
//    public function store(Request $request)
//    {
//        $request->validate([
//            'first_name' => ['required'],
//            'last_name' => ['required'],
//            'national_id' => ['required', 'unique:guardians,national_id'],
//            'phone' => ['required'],
//            'email' => ['nullable', 'email'],
//        ]);
//
//        $model = Guardian::create([
//            'first_name' => $request->get('first_name'),
//            'last_name' => $request->get('last_name'),
//            'national_id' => $request->get('national_id'),
//            'phone' => $request->get('phone'),
//            'email' => $request->get('email'),
//            'address' => $request->get('address'),
//        ]);
//
//        if ($request->has('children')) {
//            $model->children()->sync($request->get('children'));
//        }
//
//        return api()->data('model', $model)->build('Guardian was created successfully');
//    }

    public function store(Request $request)
    {

        $validClasses = ['ECD', 'Grade 1', 'Grade 2', 'Grade 3', 'Grade 4',
            'Grade 5', 'Grade 6', 'Grade 7', 'Form 1', 'Form 2'];

        $validated = $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'national_id' => 'required|string',
            'relationship' => 'required|string',
//            'email' => 'required|email|unique:guardians,email',
            'phone' => 'nullable|string',
//            'password' => 'required|string|min:6',
//            'roles' => 'array',
            'children' => 'nullable|array',
            'children.*.first_name' => 'required|string',
            'children.*.last_name' => 'required|string',
            'children.*.date_of_birth' => 'nullable|date',
//            'children.*.class_id' => 'nullable|exists:classes,id',
            'children.*.class_id' => [
                'required',
                'string',
                Rule::in($validClasses)
            ],
//            'children.*.relationship' => 'required|string',  // <-- Added
//            'children.*.status' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $guardian = Guardian::create([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'national_id' => $validated['national_id'],
                'relationship' => $validated['relationship'], // guardian's relationship
                'phone' => $validated['phone'],
            ]);
//            // Attach roles if needed
//            if (!empty($validated['roles'])) {
//                $guardian->syncRoles($validated['roles']);
//            }

            // Attach children
            if (!empty($validated['children'])) {
                foreach ($validated['children'] as $childData) {
                    $child = Child::create([
                        'first_name' => $childData['first_name'],
                        'last_name' => $childData['last_name'],
                        'date_of_birth' => $childData['date_of_birth'] ?? null,
                        'class_id' => $childData['class_id'] ?? null,
                        'status' => $childData['status'] ?? 'active',
                    ]);

                    // Attach child with pivot data including relationship from guardian
                    $guardian->children()->attach($child->id, ['relationship' => $validated['relationship']]);

                }
            }
        });

        return response()->json([
            'message' => 'Guardian created successfully with children.',
        ]);
    }



    public function update(Request $request, Guardian $model)
    {
        $request->validate([
            'first_name' => ['required'],
            'last_name' => ['required'],
            'national_id' => ['required', 'unique:guardians,national_id,'.$model->id],
            'phone' => ['required'],
//            'email' => ['nullable', 'email'],
        ]);

        $model->update([
            'first_name' => $request->get('first_name'),
            'last_name' => $request->get('last_name'),
            'national_id' => $request->get('national_id'),
            'phone' => $request->get('phone'),
//            'email' => $request->get('email'),
            'address' => $request->get('address'),
        ]);

        if ($request->has('children')) {
            $model->children()->sync($request->get('children'));
        }

        return api()->data('model', $model)->build('Guardian was updated successfully');
    }

    // In your controller
    public function generateAllQrCodes()
    {
        $guardians = Guardian::all();
        $zipFileName = 'guardian-qr-codes-' . now()->format('Y-m-d') . '.zip';
        $zipPath = storage_path(path: 'app/public/' . $zipFileName);

        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE) === TRUE) {
            foreach ($guardians as $guardian) {
                $qrCode = QrCode::format('svg')
                    ->size(200)
                    ->generate($guardian->qr_code_data);

                $zip->addFromString("guardian-{$guardian->id}.svg", $qrCode);
            }
            $zip->close();
        }

        return response()->json([
            'count' => $guardians->count(),
            'zip_url' => asset("storage/$zipFileName")
        ]);
    }

    public function generateQrCode(Guardian $guardian)
    {
        $qrCodeData = $guardian->national_id;

        // Generate QR code as SVG. You can customize size, margin, etc.
        $svg = QrCode::format('svg')
            ->size(200) // Adjust size as needed
            ->margin(2) // Adjust margin as needed
            ->generate($qrCodeData);

        // Encode the SVG to Base64 for easy embedding in HTML <img> tag on the frontend
        $base64Svg = base64_encode($svg);

        return response()->json([
            'message' => 'QR code generated successfully',
            'qr_code_svg_base64' => $base64Svg,
            'guardian_national_id' => $guardian->national_id, // Return national ID for confirmation
        ]);
    }

    public function view(Guardian $model)
    {
        $model->load(['children']);
        return api()->data('model', $model)->build();
    }

    public function getChildrenByNationalId($nationalId)
    {
        // Find guardian with their children
        $guardian = Guardian::with(['children' => function($query) {
            $query->with(['class', 'currentAttendance']);
        }])
            ->where('national_id', $nationalId)
            ->first();

        if (!$guardian) {
            return response()->json([
                'message' => 'Guardian not found'
            ], 404);
        }

        // Format children data
        $children = $guardian->children->map(function($child) {
            return [
                'id' => $child->id,
                'full_name' => $child->first_name . ' ' . $child->last_name,
                'age' => $child->date_of_birth->age,
                'national_id' => $child->national_id,
                'photo' => $child->photo_url,
                'class_name' => $child->class->name ?? 'N/A',
                'current_status' => $child->currentAttendance->status ?? 'absent',
                'is_present' => ($child->currentAttendance->status ?? null) === 'present'
            ];
        });

        return response()->json([
            'guardian' => [
                'id' => $guardian->id,
                'full_name' => $guardian->first_name . ' ' . $guardian->last_name,
                'phone' => $guardian->phone
            ],
            'children' => $children
        ]);
    }
}
