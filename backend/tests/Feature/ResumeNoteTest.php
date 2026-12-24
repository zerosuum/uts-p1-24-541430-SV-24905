<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ResumeNoteTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private Task $task;
    private string $url;

    protected function setUp(): void
    {
        parent::setUp();
        $this->owner = User::factory()->create();
        $this->task = $this->owner->tasks()->create([
            'title' => 'Laporan',
            'first_step' => 'Buka dokumen',
            'status' => 'in_progress',
        ]);
        $this->url = "/api/tasks/{$this->task->id}/resume-note";
    }

    public function test_owner_can_resume_after_refresh(): void
    {
        Sanctum::actingAs($this->owner);
        $this->putJson($this->url, ['body' => '  Lanjut tabel  '])
            ->assertCreated()->assertJsonPath('data.body', 'Lanjut tabel');

        $this->getJson('/api/tasks')->assertOk()
            ->assertJsonPath('data.0.resume_note.body', 'Lanjut tabel')
            ->assertJsonPath('data.0.first_step', 'Buka dokumen');
    }

    public function test_second_save_replaces_the_note(): void
    {
        Sanctum::actingAs($this->owner);
        $this->putJson($this->url, ['body' => 'A'])->assertCreated();
        $this->putJson($this->url, ['body' => 'B'])->assertOk()
            ->assertJsonPath('data.body', 'B');
        $this->assertDatabaseCount('task_notes', 1);
        $this->getJson("/api/tasks/{$this->task->id}")->assertOk()
            ->assertJsonPath('data.resume_note.body', 'B');
    }

    public function test_paused_and_finished_tasks_keep_their_last_note(): void
    {
        Sanctum::actingAs($this->owner);
        $this->putJson($this->url, ['body' => 'A'])->assertCreated();
        foreach (['inbox', 'done'] as $status) {
            $this->patchJson("/api/tasks/{$this->task->id}", compact('status'))
                ->assertOk()->assertJsonPath('data.resume_note.body', 'A');
            $this->putJson($this->url, ['body' => 'B'])
                ->assertUnprocessable()->assertJsonValidationErrors('status');
            $this->assertDatabaseHas('task_notes', ['task_id' => $this->task->id, 'body' => 'A']);
        }
    }

    public function test_length_and_blank_input_do_not_destroy_a_valid_note(): void
    {
        Sanctum::actingAs($this->owner);
        $text = str_repeat('a', 160);
        $this->putJson($this->url, ['body' => $text])->assertCreated();
        foreach (['   ', $text.'b', null, ['x']] as $body) {
            $this->putJson($this->url, compact('body'))
                ->assertUnprocessable()->assertJsonValidationErrors('body');
        }
        $this->assertDatabaseHas('task_notes', ['body' => $text]);
    }

    public function test_guests_and_other_users_cannot_change_a_note(): void
    {
        $this->putJson($this->url, ['body' => 'A'])->assertUnauthorized();
        $this->deleteJson($this->url)->assertUnauthorized();
        Sanctum::actingAs($this->owner);
        $this->putJson($this->url, ['body' => 'A'])->assertCreated();

        Sanctum::actingAs(User::factory()->create());
        $this->putJson($this->url, ['body' => 'B'])->assertNotFound();
        $this->deleteJson($this->url)->assertNotFound();
        $this->getJson("/api/tasks/{$this->task->id}")->assertNotFound();
        $this->getJson('/api/tasks')->assertJsonCount(0, 'data');
        $this->putJson('/api/tasks/999999/resume-note', ['body' => 'C'])->assertNotFound();
        $this->assertDatabaseHas('task_notes', ['body' => 'A']);
    }

    public function test_delete_is_idempotent_even_after_completion(): void
    {
        Sanctum::actingAs($this->owner);
        $this->putJson($this->url, ['body' => 'A'])->assertCreated();
        $this->task->update(['status' => 'done']);
        $this->deleteJson($this->url)->assertNoContent();
        $this->deleteJson($this->url)->assertNoContent();
        $this->getJson('/api/tasks')->assertJsonPath('data.0.resume_note', null);
        $this->assertDatabaseCount('task_notes', 0);
    }

    public function test_task_deletion_cascades_to_the_note(): void
    {
        Sanctum::actingAs($this->owner);
        $this->putJson($this->url, ['body' => 'A'])->assertCreated();
        $this->deleteJson("/api/tasks/{$this->task->id}")->assertOk();
        $this->assertDatabaseCount('task_notes', 0);
    }

    public function test_database_rejects_duplicate_notes(): void
    {
        $row = ['task_id' => $this->task->id, 'body' => 'A'];
        DB::table('task_notes')->insert($row);
        $this->expectException(QueryException::class);
        DB::table('task_notes')->insert($row);
    }
}
