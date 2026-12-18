<?php

namespace Tests\Feature\Admin;

use App\Models\Student;
use App\Models\UploadLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\Concerns\BuildsSchool;
use Tests\TestCase;

class StudentImportTest extends TestCase
{
    use RefreshDatabase, BuildsSchool;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seedRoles();
    }

    private function csv(string $content): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('students.csv', $content);
    }

    private function upload(string $content)
    {
        return $this->post(route('admin.students.import.store'), ['file' => $this->csv($content)]);
    }

    public function test_valid_rows_are_imported_with_capital_admission_numbers(): void
    {
        $this->primaryClass('Primary 1');
        $this->secondaryClass('JSS 1');
        $this->actingAs($this->admin());

        $this->upload("admission_number,full_name,class\nstu/2027/1001,Ada Obi,Primary 1\nSTU/2027/1002,Emeka Eze,jss 1\n")
            ->assertRedirect();

        $this->assertDatabaseCount('students', 2);
        $this->assertDatabaseHas('students', ['admission_number' => 'STU/2027/1001', 'full_name' => 'Ada Obi']);

        $log = UploadLog::firstOrFail();
        $this->assertSame(2, $log->rows_imported);
        $this->assertSame(0, $log->rows_failed);
    }

    public function test_bad_rows_are_skipped_and_reported_with_row_numbers(): void
    {
        $primary1 = $this->primaryClass('Primary 1');
        $this->primaryClass('Primary 2');
        $this->secondaryClass('JSS 1');
        Student::factory()->create(['admission_number' => 'STU/2026/0001', 'school_class_id' => $primary1->id]);
        $this->actingAs($this->admin());

        $this->upload(implode("\n", [
            'admission_number,full_name,class',
            'STU/2027/2001,Ada Obi,Primary 1',
            'STU/2027/2002,,Primary 1',
            'STU/2027/2003,Emeka Eze,Primary 9',
            'STU/2027/2001,Ada Duplicate,Primary 2',
            'STU/2026/0001,Existing Student,Primary 1',
            'BAD NUMBER,Zainab Musa,JSS 1',
        ]) . "\n");

        $log = UploadLog::firstOrFail();
        $this->assertSame(1, $log->rows_imported);
        $this->assertSame(5, $log->rows_failed);
        $this->assertDatabaseCount('students', 2); // the existing one plus Ada Obi

        $errors = collect($log->errors)->keyBy('row');
        $this->assertSame([3, 4, 5, 6, 7], $errors->keys()->all());
        $this->assertStringContainsString('Full name is missing', $errors[3]['reason']);
        $this->assertStringContainsString('does not exist', $errors[4]['reason']);
        $this->assertStringContainsString('Duplicate of row 2', $errors[5]['reason']);
        $this->assertStringContainsString('already exists', $errors[6]['reason']);
        $this->assertStringContainsString('admission number may only', $errors[7]['reason']);

        $this->get(route('admin.students.import.show', $log))->assertOk()->assertSee('Import report');

        $download = $this->get(route('admin.students.import.errors', $log));
        $download->assertOk();
        $this->assertStringContainsString('Full name is missing', $download->streamedContent());
    }

    public function test_a_file_with_the_wrong_headings_is_rejected(): void
    {
        $this->primaryClass('Primary 1');
        $this->actingAs($this->admin());

        $this->upload("admission,name,class\nSTU/1,Ada,Primary 1\n")->assertSessionHasErrors('file');

        $this->assertDatabaseCount('students', 0);
        $this->assertDatabaseCount('upload_logs', 0);
    }

    public function test_the_wrong_file_type_is_rejected(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.students.import.store'), [
                'file' => UploadedFile::fake()->create('students.pdf', 10, 'application/pdf'),
            ])
            ->assertSessionHasErrors('file');
    }

    public function test_teachers_cannot_import_students(): void
    {
        $this->actingAs($this->primaryTeacher())
            ->post(route('admin.students.import.store'), ['file' => $this->csv("admission_number,full_name,class\n")])
            ->assertForbidden();
    }

    public function test_importing_the_same_file_twice_adds_nothing(): void
    {
        $this->primaryClass('Primary 1');
        $this->actingAs($this->admin());
        $content = "admission_number,full_name,class\nSTU/2027/1001,Ada Obi,Primary 1\n";

        $this->upload($content);
        $this->upload($content);

        $this->assertDatabaseCount('students', 1);
        $this->assertSame(1, UploadLog::latest('id')->first()->rows_failed);
    }
}