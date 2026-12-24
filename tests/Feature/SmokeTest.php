<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_pages_render(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@test.local', 'password' => 'password', 'role' => 'admin']);
        $member = User::create(['name' => 'Member', 'email' => 'member@test.local', 'password' => 'password', 'role' => 'member', 'member_code' => 'M-1']);
        $category = Category::create(['name' => 'Fiksi', 'slug' => 'fiksi']);

        foreach (range(1, 12) as $i) {
            $book = Book::create([
                'category_id' => $category->id,
                'title' => 'Buku ' . $i,
                'author' => 'Penulis ' . $i,
                'publisher' => 'Penerbit',
                'year' => 2024,
                'isbn' => 'ISBN-' . $i,
                'stock' => 3,
                'description' => 'Sinopsis buku ' . $i,
            ]);

            Loan::create([
                'user_id' => $member->id,
                'book_id' => $book->id,
                'loan_date' => now()->subDays(10),
                'due_date' => now()->subDays(3),
                'status' => 'dipinjam',
                'fine' => 0,
            ]);
        }

        $adminPages = [
            '/admin/dashboard', '/admin/categories', '/admin/categories/create',
            '/admin/categories/' . $category->id . '/edit', '/admin/books',
            '/admin/books?search=Buku', '/admin/books/create', '/admin/books/' . $book->id,
            '/admin/books/' . $book->id . '/edit', '/admin/loans', '/profile',
        ];

        foreach ($adminPages as $uri) {
            $this->actingAs($admin)->get($uri)->assertOk();
        }

        $memberPages = [
            '/catalog', '/catalog?category=fiksi', '/catalog?search=Buku',
            '/catalog/' . $book->id, '/history', '/profile',
        ];

        foreach ($memberPages as $uri) {
            $this->actingAs($member)->get($uri)->assertOk();
        }

        $this->app['auth']->forgetGuards();

        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }
}
