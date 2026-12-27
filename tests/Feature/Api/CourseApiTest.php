<?php

namespace Tests\Feature\Api;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_course_resources_with_expected_shape(): void
    {
        $course = Course::create($this->validCourseAttributes());

        $this->getJson(route('api.courses.index'))
            ->assertOk()
            ->assertJsonStructure([
                'data' => [[
                    'id',
                    'name',
                    'description',
                    'duration',
                    'fee',
                    'difficulty',
                    'is_active',
                ]],
            ])
            ->assertJsonPath('data.0.id', $course->id)
            ->assertJsonPath('data.0.fee', '1500.00')
            ->assertJsonPath('data.0.is_active', true);
    }

    public function test_store_creates_a_course_and_returns_201(): void
    {
        $this->postJson(route('api.courses.store'), $this->validCourseAttributes())
            ->assertCreated()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'description',
                    'duration',
                    'fee',
                    'difficulty',
                    'is_active',
                ],
            ])
            ->assertJsonPath('data.name', 'Web Development');

        $this->assertDatabaseHas('courses', [
            'name' => 'Web Development',
            'difficulty' => 'Medium',
            'is_active' => true,
        ]);
    }

    public function test_show_returns_the_requested_course(): void
    {
        $course = Course::create($this->validCourseAttributes());

        $this->getJson(route('api.courses.show', $course))
            ->assertOk()
            ->assertJsonPath('data.id', $course->id)
            ->assertJsonPath('data.name', $course->name);
    }

    public function test_put_replaces_course_fields(): void
    {
        $course = Course::create($this->validCourseAttributes());

        $this->putJson(route('api.courses.update', $course), [
            ...$this->validCourseAttributes(),
            'name' => 'Updated Course',
            'is_active' => false,
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Updated Course')
            ->assertJsonPath('data.is_active', false);

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Updated Course',
            'is_active' => false,
        ]);
    }

    public function test_patch_updates_only_the_submitted_course_fields(): void
    {
        $course = Course::create($this->validCourseAttributes());

        $this->patchJson(route('api.courses.update', $course), ['difficulty' => 'Hard'])
            ->assertOk()
            ->assertJsonPath('data.difficulty', 'Hard')
            ->assertJsonPath('data.duration', 12);

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'difficulty' => 'Hard',
            'duration' => 12,
        ]);
    }

    public function test_destroy_deletes_course_and_returns_204_without_content(): void
    {
        $course = Course::create($this->validCourseAttributes());

        $this->deleteJson(route('api.courses.destroy', $course))
            ->assertNoContent();

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_invalid_course_values_return_422_validation_errors(): void
    {
        $this->postJson(route('api.courses.store'), [
            'name' => str_repeat('x', 256),
            'description' => str_repeat('x', 5001),
            'duration' => 0,
            'fee' => '1.234',
            'difficulty' => 'Expert',
            'is_active' => 'active',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'name',
                'description',
                'duration',
                'fee',
                'difficulty',
                'is_active',
            ]);
    }

    public function test_missing_required_course_fields_return_422(): void
    {
        $this->postJson(route('api.courses.store'), [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty', 'is_active']);
    }

    public function test_missing_course_returns_404_json(): void
    {
        $this->get('/api/courses/999999')
            ->assertNotFound()
            ->assertJsonStructure(['message']);
    }

    /**
     * @return array{name: string, description: string, duration: int, fee: string, difficulty: string, is_active: bool}
     */
    private function validCourseAttributes(): array
    {
        return [
            'name' => 'Web Development',
            'description' => 'An introductory web development course.',
            'duration' => 12,
            'fee' => '1500.00',
            'difficulty' => 'Medium',
            'is_active' => true,
        ];
    }
}
