<?php

namespace Tests\Feature;

use App\Models\TrainingAttendance;
use App\Models\TrainingAttendanceSession;
use App\Models\TrainingClass;
use App\Models\TrainingEnrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class TrainingAttendanceTest extends TestCase
{
    use RefreshDatabase;

    private function createClass(): TrainingClass
    {
        return TrainingClass::create([
            'title' => 'Pelatihan PPR Medik TK.II',
            'slug' => 'pelatihan-ppr-medik-tk-ii-batch-2',
            'category' => 'PPR Medik',
            'program_type' => TrainingClass::PROGRAM_TYPE_TRAINING,
            'batch_name' => 'Batch II',
            'price' => 6000000,
            'is_active' => true,
        ]);
    }

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_ACADEMY_ADMIN,
            'is_active' => true,
        ]);
    }

    private function createStudent(string $name = 'Atikah Zahara', string $institution = 'RS Annisa Payakumbuh'): User
    {
        return User::factory()->create([
            'name' => $name,
            'institution' => $institution,
            'role' => 'student',
            'is_active' => true,
        ]);
    }

    public function test_student_can_check_in_only_on_todays_session_and_is_idempotent(): void
    {
        $class = $this->createClass();
        $student = $this->createStudent();

        $enrollment = TrainingEnrollment::create([
            'user_id' => $student->id,
            'training_class_id' => $class->id,
            'status' => TrainingEnrollment::STATUS_ACTIVE,
        ]);

        $todaySession = TrainingAttendanceSession::create([
            'training_class_id' => $class->id,
            'session_date' => now()->toDateString(),
        ]);

        $yesterdaySession = TrainingAttendanceSession::create([
            'training_class_id' => $class->id,
            'session_date' => now()->subDay()->toDateString(),
        ]);

        $tomorrowSession = TrainingAttendanceSession::create([
            'training_class_id' => $class->id,
            'session_date' => now()->addDay()->toDateString(),
        ]);

        // Today check-in succeeds
        $this->actingAs($student)
            ->post(route('student.classroom.attendance.checkin', [$enrollment->id, $todaySession->id]))
            ->assertRedirect();

        $this->assertDatabaseCount('training_attendances', 1);
        $this->assertDatabaseHas('training_attendances', [
            'training_attendance_session_id' => $todaySession->id,
            'user_id' => $student->id,
            'status' => TrainingAttendance::STATUS_HADIR,
            'source' => TrainingAttendance::SOURCE_STUDENT,
        ]);

        // Second click on today is idempotent (no duplicate)
        $this->actingAs($student)
            ->post(route('student.classroom.attendance.checkin', [$enrollment->id, $todaySession->id]))
            ->assertRedirect();
        $this->assertDatabaseCount('training_attendances', 1);

        // Past & future dates are blocked
        $this->actingAs($student)
            ->post(route('student.classroom.attendance.checkin', [$enrollment->id, $yesterdaySession->id]))
            ->assertRedirect();
        $this->actingAs($student)
            ->post(route('student.classroom.attendance.checkin', [$enrollment->id, $tomorrowSession->id]))
            ->assertRedirect();

        $this->assertDatabaseCount('training_attendances', 1);
    }

    public function test_pending_student_cannot_check_in(): void
    {
        $class = $this->createClass();
        $student = $this->createStudent();

        $enrollment = TrainingEnrollment::create([
            'user_id' => $student->id,
            'training_class_id' => $class->id,
            'status' => TrainingEnrollment::STATUS_PENDING,
        ]);

        $todaySession = TrainingAttendanceSession::create([
            'training_class_id' => $class->id,
            'session_date' => now()->toDateString(),
        ]);

        $this->actingAs($student)
            ->post(route('student.classroom.attendance.checkin', [$enrollment->id, $todaySession->id]))
            ->assertForbidden();
    }

    public function test_admin_can_create_date_range_import_csv_toggle_and_print(): void
    {
        $admin = $this->createAdmin();
        $class = $this->createClass();
        $student = $this->createStudent('Atikah Zahara', 'RS Annisa Payakumbuh');

        TrainingEnrollment::create([
            'user_id' => $student->id,
            'training_class_id' => $class->id,
            'status' => TrainingEnrollment::STATUS_ACTIVE,
        ]);

        // 1. Create date range (3 days)
        $this->actingAs($admin)
            ->post(route('dashboard.trainings.attendances.sessions.store', $class->id), [
                'start_date' => '2025-10-16',
                'end_date' => '2025-10-18',
            ])
            ->assertRedirect();

        $this->assertDatabaseCount('training_attendance_sessions', 3);

        // 2. Import CSV with semicolon delimiter (Indonesian Excel style) and an extra date column (19/10/2025)
        $csvContent = "\xEF\xBB\xBFNama;Instansi;16/10/2025;17/10/2025;18/10/2025;19/10/2025\n"
            . "Atikah Zahara;RS Annisa Payakumbuh;H;H;;H\n"
            . "Azza Azahra Ronald;Institut Teknologi Bandung;H;1;v;✓\n";

        $file = UploadedFile::fake()->createWithContent('absen-batch-2.csv', $csvContent);

        $this->actingAs($admin)
            ->post(route('dashboard.trainings.attendances.import', $class->id), [
                'csv_file' => $file,
            ])
            ->assertRedirect();

        // 4 sessions total (16, 17, 18, 19)
        $this->assertDatabaseCount('training_attendance_sessions', 4);
        // 3 records for Atikah + 4 records for Azza = 7 records
        $this->assertDatabaseCount('training_attendances', 7);
        // Registered student Atikah was auto-linked to her user_id
        $this->assertDatabaseHas('training_attendances', [
            'training_class_id' => $class->id,
            'user_id' => $student->id,
            'participant_key' => TrainingAttendance::keyForUser($student->id),
            'source' => TrainingAttendance::SOURCE_IMPORT,
        ]);
        // Non-registered archive participant Azza was saved cleanly without user_id
        $this->assertDatabaseHas('training_attendances', [
            'training_class_id' => $class->id,
            'user_id' => null,
            'participant_name' => 'Azza Azahra Ronald',
            'participant_institution' => 'Institut Teknologi Bandung',
        ]);

        // 3. Admin index, print view, template, and CSV export all return 200
        $this->actingAs($admin)
            ->get(route('dashboard.trainings.attendances.index', ['class_id' => $class->id]))
            ->assertOk()
            ->assertSee('Atikah Zahara')
            ->assertSee('Azza Azahra Ronald');

        $this->actingAs($admin)
            ->get(route('dashboard.trainings.attendances.print', $class->id))
            ->assertOk()
            ->assertSee('DAFTAR KEHADIRAN PESERTA')
            ->assertSee('RS Annisa Payakumbuh');

        $this->actingAs($admin)
            ->get(route('dashboard.trainings.attendances.template', $class->id))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('dashboard.trainings.attendances.export', $class->id))
            ->assertOk();

        // 4. Admin can edit a session date & label
        $firstSession = TrainingAttendanceSession::where('training_class_id', $class->id)
            ->orderBy('session_date')
            ->firstOrFail();

        $this->actingAs($admin)
            ->put(route('dashboard.trainings.attendances.sessions.update', [$class->id, $firstSession->id]), [
                'session_date' => '2025-10-15',
                'label' => 'Hari 1 - Pembukaan',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('training_attendance_sessions', [
            'id' => $firstSession->id,
            'label' => 'Hari 1 - Pembukaan',
        ]);

        // 5. Admin can edit & delete an archive participant
        $azzaKey = TrainingAttendance::keyForManual('Azza Azahra Ronald', 'Institut Teknologi Bandung');
        $this->actingAs($admin)
            ->put(route('dashboard.trainings.attendances.participants.update', $class->id), [
                'participant_key' => $azzaKey,
                'participant_name' => 'Azza A. Ronald',
                'participant_institution' => 'ITB Bandung',
            ])
            ->assertRedirect();

        $updatedKey = TrainingAttendance::keyForManual('Azza A. Ronald', 'ITB Bandung');
        $this->assertDatabaseHas('training_attendances', [
            'training_class_id' => $class->id,
            'participant_key' => $updatedKey,
            'participant_name' => 'Azza A. Ronald',
            'participant_institution' => 'ITB Bandung',
        ]);

        $this->actingAs($admin)
            ->delete(route('dashboard.trainings.attendances.participants.destroy', $class->id), [
                'participant_key' => $updatedKey,
                'participant_name' => 'Azza A. Ronald',
            ])
            ->assertRedirect();

        $this->assertDatabaseMissing('training_attendances', [
            'training_class_id' => $class->id,
            'participant_key' => $updatedKey,
        ]);
    }
}
