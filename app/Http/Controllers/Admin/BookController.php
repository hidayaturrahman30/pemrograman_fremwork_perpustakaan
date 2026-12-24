<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('category')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        if ($error = $this->coverUploadError()) {
            return back()->withInput()->withErrors(['cover' => $error]);
        }

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title'       => ['required', 'string', 'max:255'],
            'author'      => ['required', 'string', 'max:255'],
            'publisher'   => ['required', 'string', 'max:255'],
            'year'        => ['required', 'digits:4', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'isbn'        => ['required', 'string', 'max:50', 'unique:books,isbn'],
            'stock'       => ['required', 'integer', 'min:0'],
            'cover'       => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/avif', 'max:10240'],
            'description' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Book::create($validated);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function show(Book $book)
    {
        $book->load('category');
        return view('admin.books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        if ($error = $this->coverUploadError()) {
            return back()->withInput()->withErrors(['cover' => $error]);
        }

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title'       => ['required', 'string', 'max:255'],
            'author'      => ['required', 'string', 'max:255'],
            'publisher'   => ['required', 'string', 'max:255'],
            'year'        => ['required', 'digits:4', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'isbn'        => ['required', 'string', 'max:50', Rule::unique('books', 'isbn')->ignore($book->id)],
            'stock'       => ['required', 'integer', 'min:0'],
            'cover'       => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/avif', 'max:10240'],
            'description' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('cover')) {
            if ($book->cover && Storage::disk('public')->exists($book->cover)) {
                Storage::disk('public')->delete($book->cover);
            }
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $book->update($validated);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        if ($book->loans()->where('status', 'dipinjam')->exists()) {
            return back()->with('error', 'Buku tidak dapat dihapus karena sedang dipinjam.');
        }

        if ($book->cover && Storage::disk('public')->exists($book->cover)) {
            Storage::disk('public')->delete($book->cover);
        }

        $book->delete();

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil dihapus.');
    }

    /**
     * Beri pesan yang jelas saat PHP menolak unggahan sebelum Laravel menerimanya.
     */
    private function coverUploadError(): ?string
    {
        $error = $_FILES['cover']['error'] ?? null;

        if ($error === null || $error === UPLOAD_ERR_OK || $error === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        return match ($error) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Ukuran gambar terlalu besar. Maksimal 10 MB.',
            UPLOAD_ERR_PARTIAL => 'Unggahan gambar tidak lengkap. Silakan coba lagi.',
            UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE => 'Folder sementara tidak bisa ditulis. Periksa izin storage.',
            default => 'Gambar gagal diunggah. Silakan coba lagi.',
        };
    }
}
