<?php

namespace Tests\Feature\Livewire\Proposals;

use App\Livewire\Proposals\EditProposalTemplate;
use App\Models\Proposals\ProposalTemplate;
use App\Models\Proposals\ProposalTemplateField;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EditProposalTemplateTest extends TestCase
{
    use RefreshDatabase;

    public ?User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    /** @test */
    public function renders_successfully()
    {
        Livewire::test(EditProposalTemplate::class)
            ->assertStatus(200);
    }

    public function test_can_create_record(): void
    {
        $this->markTestIncomplete();

        return;

        $proposal = ProposalTemplate::factory()->make();
        $count = fake()->numberBetween(5, 15);

        $data = [
            'name' => $proposal->name,
            'description' => $proposal->description,
            'fields' => [],
        ];

        for ($i = 0; $i < $count; $i++) {
            $field = ProposalTemplateField::factory()->make();
            $data['fields'][] = [
                'id' => null,
                'title' => $field->title,
                'type' => $field->type,
                'uuid' => strval(\Str::uuid()),
            ];
        }

        Livewire::test(EditProposalTemplate::class)
            ->set($data)
            ->call('submit')
            ->assertRedirect(route('proposals.templates'));

        $this->assertDatabaseHas('proposal_templates', [
            'name' => $data['name'],
            'description' => $data['description'],
            'type' => 'type',
        ]);

        $fields = ProposalTemplateField::query()
            ->get();
        $this->assertEquals($count, $fields->count());
    }

    public function test_can_edit_record(): void
    {
        $this->markTestIncomplete();

        return;

        $proposal = ProposalTemplate::factory()->create();
        $originalField = ProposalTemplateField::factory()->create([
            'proposal_template_id' => $proposal->id,
        ]);

        // This should be deleted once we are done
        ProposalTemplateField::factory()->create([
            'proposal_template_id' => $proposal->id,
        ]);

        $proposalEdit = ProposalTemplate::factory()->make();
        $count = fake()->numberBetween(5, 15);

        $data = [
            'name' => $proposalEdit->name,
            'description' => $proposalEdit->description,
            'fields' => [
                [
                    'id' => $originalField->id,
                    'title' => $originalField->title,
                    'type' => $originalField->type,
                    'uuid' => strval(\Str::uuid()),
                ],
            ],
        ];

        for ($i = 0; $i < $count; $i++) {
            $field = ProposalTemplateField::factory()->make();
            $data['fields'][] = [
                'id' => null,
                'title' => $field->title,
                'type' => $field->type,
                'uuid' => strval(\Str::uuid()),
            ];
        }

        Livewire::test(EditProposalTemplate::class, ['template_id' => $proposal->id])
            ->assertViewHas('fields', function ($fields) use ($originalField) {
                // Test mount() sets fields
                $this->assertCount(2, $fields);
                $this->assertEquals($originalField->id, $fields[0]['id']);
                $this->assertEquals($originalField->title, $fields[0]['title']);
                $this->assertEquals($originalField->type, $fields[0]['type']);

                return true;
            })
            ->set($data)
            ->call('submit')
            ->assertRedirect(route('proposals.templates'));

        $this->assertDatabaseHas('proposal_templates', [
            'id' => $proposal->id,
            'name' => $data['name'],
            'description' => $data['description'],
            'type' => 'type',
        ]);

        $fields = ProposalTemplateField::query()
            ->get();
        $this->assertEquals($count + 1, $fields->count());
    }

    public function test_can_handle_exceptions_gracefully(): void
    {
        $this->markTestIncomplete();

        return;

        $proposal = ProposalTemplate::factory()->make();

        $count = fake()->numberBetween(5, 15);

        $data = [
            'name' => $proposal->name,
            'description' => $proposal->description,
            'fields' => [],
        ];

        for ($i = 0; $i < $count; $i++) {
            $field = ProposalTemplateField::factory()->make();
            $data['fields'][] = [
                'id' => null,
                'title' => $field->title,
                'type' => $field->type,
                'uuid' => strval(\Str::uuid()),
            ];
        }

        ProposalTemplate::saving(fn () => throw new \Exception('test', code: 12345));

        $this->expectExceptionCode(12345);
        Livewire::test(EditProposalTemplate::class)
            ->set($data)
            ->call('submit');
    }

    public function test_can_add_field(): void
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(EditProposalTemplate::class)
            ->call('addField')
            ->assertViewHas('fields', function ($fields) {
                $this->assertCount(2, $fields);

                return true;
            });
    }

    public function test_can_remove_field(): void
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(EditProposalTemplate::class)
            ->call('addField')
            ->call('addField')
            ->call('removeField', 2)
            ->assertViewHas('fields', function ($fields) {
                $this->assertCount(2, $fields);

                return true;
            });
    }
}
