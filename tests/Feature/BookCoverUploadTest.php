<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookCoverUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_cover_when_creating_book(): void
    {
        Storage::fake('public');

        $admin = User::create([
            'name' => 'Admin Cover',
            'email' => 'admin-cover@test.local',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $category = Category::create(['name' => 'Uji Cover', 'slug' => 'uji-cover']);

        $this->actingAs($admin)->post(route('admin.books.store'), [
            'category_id' => $category->id,
            'title' => 'Buku Uji Cover',
            'author' => 'Penulis Uji',
            'publisher' => 'Penerbit Uji',
            'year' => 2024,
            'isbn' => '978-602-99999-9',
            'stock' => 3,
            'cover' => UploadedFile::fake()->image('cover.png', 400, 600),
            'description' => 'Buku untuk menguji unggah sampul.',
        ])->assertRedirect(route('admin.books.index'));

        $book = Book::where('isbn', '978-602-99999-9')->firstOrFail();
        $this->assertNotNull($book->cover);
        Storage::disk('public')->assertExists($book->cover);
    }

    public function test_unsupported_cover_format_is_rejected(): void
    {
        Storage::fake('public');

        $admin = User::create([
            'name' => 'Admin Cover',
            'email' => 'admin-cover@test.local',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $category = Category::create(['name' => 'Uji Cover', 'slug' => 'uji-cover']);

        $this->actingAs($admin)->post(route('admin.books.store'), [
            'category_id' => $category->id,
            'title' => 'Buku Cover Salah Format',
            'author' => 'Penulis Uji',
            'publisher' => 'Penerbit Uji',
            'year' => 2024,
            'isbn' => '978-602-99998-8',
            'stock' => 3,
            'cover' => UploadedFile::fake()->create('cover.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors('cover');

        $this->assertDatabaseMissing('books', ['isbn' => '978-602-99998-8']);
    }

    public function test_cover_up_to_ten_megabytes_is_accepted(): void
    {
        Storage::fake('public');

        $admin = User::create([
            'name' => 'Admin Cover',
            'email' => 'admin-cover@test.local',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $category = Category::create(['name' => 'Uji Cover', 'slug' => 'uji-cover']);

        $this->actingAs($admin)->post(route('admin.books.store'), [
            'category_id' => $category->id,
            'title' => 'Buku Cover Besar',
            'author' => 'Penulis Uji',
            'publisher' => 'Penerbit Uji',
            'year' => 2024,
            'isbn' => '978-602-99997-7',
            'stock' => 3,
            'cover' => UploadedFile::fake()->image('cover.png', 400, 600)->size(5000),
        ])->assertSessionDoesntHaveErrors();

        $book = Book::where('isbn', '978-602-99997-7')->firstOrFail();
        Storage::disk('public')->assertExists($book->cover);
    }
}
