<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Child;
use App\Models\Classes;
use App\Models\Guardian;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Model::unguard();

        // Create Root User
        $this->createRootUser();

        // Create Roles and Permissions
        $this->createRolesAndPermissions();

        // Run System Seeders
        Artisan::call('seed:system');
        Artisan::call('seed:reports');

        // Seed School Data
        $this->seedSchoolData();

        Model::reguard();
    }

    protected function createRootUser(): void
    {
        /** @var User $user */
        $user = User::query()->create([
            'name' => 'Root',
            'last_name' => 'System',
            'email' => 'root@system',
            'phone' => '263783017279',
            'password' => Hash::make('password'),
            'two_factor' => 'disabled',
            'password_expiry_days' => '365',
            'password_reset' => null,
            'password_last_changed' => now()
        ]);

        $user->assignRole(Role::all());
    }

    protected function createRolesAndPermissions(): void
    {
        $permissions = [
            'manage-users',
            'manage-configuration',
            'manage-children',
            'manage-guardians',
            'manage-teachers',
            'manage-classes',
            'manage-attendance',
            'view-reports'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create Admin Role with all permissions
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions(Permission::all());

        // Create Teacher Role with limited permissions
        $teacher = Role::firstOrCreate(['name' => 'teacher']);
        $teacher->syncPermissions([
            'manage-attendance',
            'view-reports'
        ]);

        // Create Guardian Role with limited permissions
        $guardianRole = Role::firstOrCreate(['name' => 'guardian']);
        $guardianRole->syncPermissions([
            'manage-attendance' // Only for their own children
        ]);
    }

    protected function seedSchoolData(): void
    {
        // Create Teachers
        $teachers = Teacher::factory(5)->create();

        // Create Classes with Teachers
        $classes = Classes::factory(5)->create([
            'teacher_id' => fn() => $teachers->random()->id
        ]);

        // Create Guardians
        $guardians = Guardian::factory(15)->create();

        // Create Children with Classes
        $children = Child::factory(20)->create([
            'class_id' => fn() => $classes->random()->id,
//            'status' => 'active'
        ]);

        // Assign Guardians to Children
        $this->assignGuardiansToChildren($children, $guardians);

        // Create Attendance Records
        $this->createAttendanceRecords($children, $guardians);

        // Create sample users with roles
        $this->createSampleUsers($teachers, $guardians);
    }

    protected function assignGuardiansToChildren($children, $guardians): void
    {
        $children->each(function ($child) use ($guardians) {
            // Each child gets 1-3 guardians
            $childGuardians = $guardians->random(rand(1, 3));

            $child->guardians()->attach($childGuardians, [
                'relationship' => $this->randomRelationship(),
                'is_authorized' => true
            ]);
        });
    }

    protected function createAttendanceRecords($children, $guardians): void
    {
        foreach (range(1, 30) as $day) {
            $date = now()->subDays($day);

            if ($date->isWeekend()) {
                continue;
            }

            $children->each(function ($child) use ($date, $guardians) {
                if (rand(1, 100) <= 90) {
                    $checkIn = $date->copy()->setTime(rand(7, 8), rand(0, 59));
                    $checkOut = $date->copy()->setTime(rand(14, 15), rand(0, 59));
                    $guardian = $child->guardians->random();

                    Attendance::create([
                        'child_id' => $child->id,
                        'date' => $date->format('Y-m-d'),
                        'check_in' => $checkIn->format('H:i:s'),
                        'check_out' => $checkOut->format('H:i:s'),
                        'checked_by' => $guardian->national_id, // Changed to match migration
                        'status' => 'present',
                        'notes' => rand(0, 10) > 8 ? 'Special notes' : null // Optional notes
                    ]);
                } else {
                    Attendance::create([
                        'child_id' => $child->id,
                        'date' => $date->format('Y-m-d'),
                        'status' => 'absent'
                    ]);
                }
            });
        }
    }

    protected function createSampleUsers($teachers, $guardians): void
    {
        // Create teacher users
        $teachers->each(function ($teacher) {
            User::create([
                'name' => $teacher->first_name,
                'last_name' => $teacher->last_name,
                'email' => $teacher->email,
                'phone' => $teacher->phone,
                'password' => Hash::make('password'),
                'two_factor' => 'disabled',
                'password_expiry_days' => '365',
                'password_reset' => null,
                'password_last_changed' => now()
            ])->assignRole('teacher');
        });

        // Create guardian users
        $guardians->take(5)->each(function ($guardian) {
            $email = $guardian->email ?? $this->generateGuardianEmail($guardian);
            User::create([
                'name' => $guardian->first_name,
                'last_name' => $guardian->last_name,
//                'email' => $email,
                'email' => $email,
                'phone' => $guardian->phone,
                'password' => Hash::make('password'),
                'two_factor' => 'disabled',
                'password_expiry_days' => '365',
                'password_reset' => null,
                'password_last_changed' => now()
            ])->assignRole('guardian');
        });
    }
    // Email generation method
    protected function generateGuardianEmail($guardian)
    {
        $faker = \Faker\Factory::create();

        // Create base email from name
        $baseEmail = strtolower(
            $guardian->first_name[0] .
            preg_replace('/[^a-z]/i', '', $guardian->last_name)
        );

        // Check if email exists and make unique if needed
        $email = "{$baseEmail}@school.edu";
        $counter = 1;

        while (User::where('email', $email)->exists()) {
            $email = "{$baseEmail}{$counter}@school.edu";
            $counter++;
        }

        return $email;
    }

    protected function randomRelationship(): string
    {
        $relationships = ['Parent', 'Grandparent', 'Aunt/Uncle', 'Sibling', 'Guardian'];
        return $relationships[array_rand($relationships)];
    }
}
