<?php

namespace Tests\Feature\Api;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_student_resources_with_calculated_age(): void
    {
        $this->travelTo('2026-12-27 12:00:00');
        $student = Student::create($this->validStudentAttributes());

        $this->getJson(route('api.students.index'))
            ->assertOk()
            ->assertJsonStructure([
                'data' => [[
                    'id',
                    'name',
                    'email',
                    'phone',
                    'address',
                    'date_of_birth',
                    'age',
                ]],
            ])
            ->assertJsonPath('data.0.id', $student->id)
            ->assertJsonPath('data.0.age', 26);
    }

    public function test_store_creates_a_student_and_returns_201(): void
    {
        $this->postJson(route('api.students.store'), $this->validStudentAttributes())
            ->assertCreated()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'email',
                    'phone',
                    'address',
                    'date_of_birth',
                    'age',
                ],
            ])
            ->assertJsonPath('data.email', 'morgan@example.test');

        $this->assertDatabaseHas('students', [
            'name' => 'Morgan Student',
            'email' => 'morgan@example.test',
        ]);
    }

    public function test_show_returns_the_requested_student(): void
    {
        $student = Student::create($this->validStudentAttributes());

        $this->getJson(route('api.students.show', $student))
            ->assertOk()
            ->assertJsonPath('data.id', $student->id)
            ->assertJsonPath('data.email', $student->email);
    }

    public function test_put_replaces_student_fields_and_allows_current_email(): void
    {
        $student = Student::create($this->validStudentAttributes());

        $this->putJson(route('api.students.update', $student), [
            ...$this->validStudentAttributes(),
            'name' => 'Updated Student',
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Updated Student')
            ->assertJsonPath('data.email', $student->email);

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Updated Student',
            'email' => $student->email,
        ]);
    }

    public function test_put_rejects_an_email_owned_by_another_student(): void
    {
        $student = Student::create($this->validStudentAttributes());
        $anotherStudent = Student::create([
            ...$this->validStudentAttributes(),
            'name' => 'Another Student',
            'email' => 'another@example.test',
        ]);

        $this->putJson(route('api.students.update', $student), [
            ...$this->validStudentAttributes(),
            'email' => $anotherStudent->email,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'email' => 'morgan@example.test',
        ]);
    }

    public function test_patch_updates_only_the_submitted_student_fields(): void
    {
        $student = Student::create($this->validStudentAttributes());

        $this->patchJson(route('api.students.update', $student), ['phone' => '555-0199'])
            ->assertOk()
            ->assertJsonPath('data.phone', '555-0199')
            ->assertJsonPath('data.email', $student->email);

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'phone' => '555-0199',
            'email' => $student->email,
        ]);
    }

    public function test_destroy_deletes_student_and_returns_204_without_content(): void
    {
        $student = Student::create($this->validStudentAttributes());

        $this->deleteJson(route('api.students.destroy', $student))
            ->assertNoContent();

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_invalid_student_input_returns_422_validation_errors(): void
    {
        $this->postJson(route('api.students.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'phone' => '',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'phone']);
    }

    public function test_duplicate_student_email_returns_422(): void
    {
        Student::create($this->validStudentAttributes());

        $this->postJson(route('api.students.store'), [
            ...$this->validStudentAttributes(),
            'name' => 'Duplicate Student',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    }

    public function test_future_date_of_birth_returns_422(): void
    {
        $this->travelTo('2026-12-27 12:00:00');

        $this->postJson(route('api.students.store'), [
            ...$this->validStudentAttributes(),
            'date_of_birth' => '2026-12-28',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['date_of_birth']);
    }

    public function test_missing_student_returns_404_json(): void
    {
        $this->get('/api/students/999999')
            ->assertNotFound()
            ->assertJsonStructure(['message']);
    }

    /**
     * @return array{name: string, email: string, phone: string, address: string, date_of_birth: string}
     */
    private function validStudentAttributes(): array
    {
        return [
            'name' => 'Morgan Student',
            'email' => 'morgan@example.test',
            'phone' => '555-0100',
            'address' => 'Kathmandu',
            'date_of_birth' => '2000-12-27',
        ];
    }
}
