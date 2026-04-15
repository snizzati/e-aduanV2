<?php

use App\Livewire\Complaints\Create;
use App\Livewire\Complaints\Edit;
use App\Livewire\Complaints\Index;
use App\Livewire\Complaints\Show;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\Officer;
use App\Models\User;
use Livewire\Livewire;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

describe('index', function () {
    it('renders the complaints list', function () {
        Livewire::test(Index::class)
            ->assertOk();
    });

    it('lists complaints', function () {
        $category = Category::factory()->create();
        $complaint = Complaint::factory()->create([
            'user_id' => $this->user->id,
            'category_id' => $category->id,
        ]);

        Livewire::test(Index::class)
            ->assertSee($complaint->reference_no)
            ->assertSee($complaint->title);
    });

    it('filters by status', function () {
        $category = Category::factory()->create();
        $pending = Complaint::factory()->pending()->create(['user_id' => $this->user->id, 'category_id' => $category->id]);
        $resolved = Complaint::factory()->resolved()->create(['user_id' => $this->user->id, 'category_id' => $category->id]);

        Livewire::test(Index::class)
            ->set('filterStatus', 'pending')
            ->assertSee($pending->reference_no)
            ->assertDontSee($resolved->reference_no);
    });

    it('searches by title', function () {
        $category = Category::factory()->create();
        $match = Complaint::factory()->create([
            'user_id' => $this->user->id,
            'category_id' => $category->id,
            'title' => 'Road damage near school',
        ]);
        $other = Complaint::factory()->create([
            'user_id' => $this->user->id,
            'category_id' => $category->id,
            'title' => 'Water pipe leaking',
        ]);

        Livewire::test(Index::class)
            ->set('search', 'Road damage')
            ->assertSee($match->reference_no)
            ->assertDontSee($other->reference_no);
    });

    it('deletes a complaint', function () {
        $category = Category::factory()->create();
        $complaint = Complaint::factory()->create([
            'user_id' => $this->user->id,
            'category_id' => $category->id,
        ]);

        Livewire::test(Index::class)
            ->call('confirmDelete', $complaint->id)
            ->call('delete');

        $this->assertSoftDeleted('complaints', ['id' => $complaint->id]);
    });
});

describe('create', function () {
    it('renders the create form', function () {
        Livewire::test(Create::class)
            ->assertOk();
    });

    it('creates a complaint', function () {
        $category = Category::factory()->create();

        Livewire::test(Create::class)
            ->set('title', 'Broken streetlight')
            ->set('description', 'The streetlight on Main St has been broken for a week.')
            ->set('categoryId', $category->id)
            ->set('status', 'pending')
            ->set('priority', 'high')
            ->call('save')
            ->assertRedirect(route('complaints.index'));

        $this->assertDatabaseHas('complaints', [
            'title' => 'Broken streetlight',
            'user_id' => $this->user->id,
            'category_id' => $category->id,
            'status' => 'pending',
            'priority' => 'high',
        ]);
    });

    it('validates required fields', function () {
        Livewire::test(Create::class)
            ->call('save')
            ->assertHasErrors(['title', 'description', 'categoryId']);
    });
});

describe('edit', function () {
    it('renders the edit form with existing data', function () {
        $category = Category::factory()->create();
        $complaint = Complaint::factory()->create([
            'user_id' => $this->user->id,
            'category_id' => $category->id,
            'title' => 'Original title',
        ]);

        Livewire::test(Edit::class, ['complaint' => $complaint])
            ->assertSet('title', 'Original title')
            ->assertSet('categoryId', $category->id);
    });

    it('updates a complaint', function () {
        $category = Category::factory()->create();
        $complaint = Complaint::factory()->create([
            'user_id' => $this->user->id,
            'category_id' => $category->id,
        ]);

        Livewire::test(Edit::class, ['complaint' => $complaint])
            ->set('title', 'Updated title')
            ->set('description', 'Updated description')
            ->call('save')
            ->assertRedirect(route('complaints.index'));

        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'title' => 'Updated title',
        ]);
    });

    it('sets resolved_at when status changes to resolved', function () {
        $category = Category::factory()->create();
        $complaint = Complaint::factory()->pending()->create([
            'user_id' => $this->user->id,
            'category_id' => $category->id,
        ]);

        Livewire::test(Edit::class, ['complaint' => $complaint])
            ->set('status', 'resolved')
            ->call('save');

        $this->assertDatabaseMissing('complaints', [
            'id' => $complaint->id,
            'resolved_at' => null,
        ]);
    });
});

describe('show', function () {
    it('renders complaint details', function () {
        $category = Category::factory()->create();
        $complaint = Complaint::factory()->create([
            'user_id' => $this->user->id,
            'category_id' => $category->id,
            'title' => 'Noise complaint',
        ]);

        Livewire::test(Show::class, ['complaint' => $complaint])
            ->assertSee($complaint->reference_no)
            ->assertSee('Noise complaint');
    });
});
