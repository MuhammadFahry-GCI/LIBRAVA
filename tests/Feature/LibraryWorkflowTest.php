<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LibraryWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_browse_the_catalog_but_cannot_open_admin_pages(): void
    {
        $this->get(route('catalog'))->assertOk()->assertSee('Jelajahi dunia');
        $this->get(route('books.index'))->assertRedirect(route('login'));
    }

    public function test_member_can_sign_in_with_their_nim(): void
    {
        $member = User::factory()->create([
            'nim' => '240099',
            'password' => Hash::make('member-secret'),
        ]);

        $this->post(route('login.store'), [
            'identity' => '240099',
            'password' => 'member-secret',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($member);
        $this->get(route('dashboard'))->assertOk()->assertSee('Halo, '.$member->name);
    }

    public function test_member_cannot_access_administrator_book_management(): void
    {
        $member = User::factory()->create(['role' => 'member']);

        $this->actingAs($member)->get(route('books.index'))->assertForbidden();
    }

    public function test_admin_and_member_pages_render_for_their_roles(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $member = User::factory()->create(['role' => 'member']);
        Book::create([
            'title' => 'Langit Pagi',
            'author' => 'A. Penulis',
            'stock' => 1,
        ]);

        $this->actingAs($admin);

        foreach ([
            route('dashboard'),
            route('books.index'),
            route('books.create'),
            route('members.index'),
            route('members.create'),
            route('loans.index'),
            route('reports.index'),
        ] as $url) {
            $this->get($url)->assertOk();
        }

        $this->actingAs($member);
        $this->get(route('dashboard'))->assertOk();
        $this->get(route('loans.history'))->assertOk();
        $this->get(route('profile.edit'))->assertOk();
    }

    public function test_admin_borrow_and_return_updates_the_available_stock(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $member = User::factory()->create(['role' => 'member']);
        $book = Book::create([
            'title' => 'Langit Pagi',
            'author' => 'A. Penulis',
            'stock' => 2,
        ]);

        $this->actingAs($admin)->post(route('loans.store'), [
            'user_id' => $member->id,
            'book_id' => $book->id,
            'due_date' => today()->addDays(7)->toDateString(),
        ])->assertRedirect(route('loans.index'));

        $this->get(route('loans.index'))
            ->assertSee('class="flash-stack"', false)
            ->assertSee('Peminjaman berhasil dicatat.');
        $this->get(route('loans.index'))
            ->assertSee('button-return', false)
            ->assertSee('class="return-confirm"', false)
            ->assertDontSee('onsubmit="return confirm');

        $this->assertSame(1, $book->fresh()->stock);
        $loan = Loan::firstOrFail();

        $this->patch(route('loans.return', $loan))->assertRedirect();

        $this->assertSame(2, $book->fresh()->stock);
        $this->assertDatabaseHas('loans', ['id' => $loan->id, 'status' => 'returned']);
        $this->assertSame(today()->toDateString(), $loan->fresh()->returned_at->toDateString());
        $this->actingAs($admin)->get(route('loans.receipt', $loan))->assertOk()->assertSee('Bukti pengembalian buku');
        $this->actingAs($member)->get(route('loans.member-receipt', $loan))->assertOk()->assertSee($loan->book->title);

        $anotherMember = User::factory()->create(['role' => 'member']);
        $this->actingAs($anotherMember)->get(route('loans.member-receipt', $loan))->assertForbidden();
    }

    public function test_admin_cannot_borrow_a_book_without_available_stock(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $member = User::factory()->create(['role' => 'member']);
        $book = Book::create([
            'title' => 'Buku Habis',
            'author' => 'A. Penulis',
            'stock' => 0,
        ]);

        $this->actingAs($admin)->from(route('loans.index'))->followingRedirects()->post(route('loans.store'), [
            'user_id' => $member->id,
            'book_id' => $book->id,
            'due_date' => today()->addDays(7)->toDateString(),
        ])
            ->assertOk()
            ->assertSee('class="flash-stack"', false)
            ->assertSee('Buku tersebut sedang tidak tersedia.');

        $this->assertDatabaseCount('loans', 0);
        $this->assertSame(0, $book->fresh()->stock);
    }

    public function test_admin_can_upload_and_replace_a_book_cover(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('books.store'), [
            'title' => 'Langit Pagi',
            'author' => 'A. Penulis',
            'stock' => 1,
            'cover' => UploadedFile::fake()->image('langit-pagi.jpg', 600, 900),
        ])->assertRedirect(route('books.index'));

        $book = Book::firstOrFail();
        $previousCover = $book->cover_path;
        Storage::disk('public')->assertExists($previousCover);

        $this->put(route('books.update', $book), [
            'title' => 'Langit Pagi',
            'author' => 'A. Penulis',
            'stock' => 1,
            'cover' => UploadedFile::fake()->image('cover-baru.png', 600, 900),
        ])->assertRedirect(route('books.index'));

        $book->refresh();
        $this->assertNotSame($previousCover, $book->cover_path);
        Storage::disk('public')->assertMissing($previousCover);
        Storage::disk('public')->assertExists($book->cover_path);
    }

    public function test_book_cover_rejects_non_image_uploads(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->from(route('books.create'))->post(route('books.store'), [
            'title' => 'Langit Pagi',
            'author' => 'A. Penulis',
            'stock' => 1,
            'cover' => UploadedFile::fake()->create('cover.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors('cover');

        $this->assertDatabaseCount('books', 0);
    }

    public function test_admin_can_save_a_book_synopsis_that_members_can_read_in_the_catalog(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $synopsis = 'Sebuah perjalanan yang mengubah cara pandang tentang persahabatan.';

        $this->actingAs($admin)->post(route('books.store'), [
            'title' => 'Langit Pagi',
            'author' => 'A. Penulis',
            'synopsis' => $synopsis,
            'stock' => 1,
        ])->assertRedirect(route('books.index'));

        $book = Book::firstOrFail();
        $this->assertSame($synopsis, $book->synopsis);

        $this->get(route('catalog'))
            ->assertOk()
            ->assertSee('Baca sinopsis')
            ->assertSee($synopsis);
    }
}
