<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $books = Book::with('category')
            ->when($search, fn ($query) => $query->where('title', 'like', "%{$search}%")
                ->orWhere('author', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('books.index', [
            'books' => $books,
            'categories' => Category::orderBy('name')->get(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('books.form', ['book' => new Book, 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $cover = $validated['cover'] ?? null;
        unset($validated['cover']);

        if ($cover instanceof UploadedFile) {
            $validated['cover_path'] = $this->storeCover($cover);
        }

        Book::create($validated);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function show(Book $book): RedirectResponse
    {
        return redirect()->route('books.edit', $book);
    }

    public function edit(Book $book): View
    {
        return view('books.form', ['book' => $book, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $cover = $validated['cover'] ?? null;
        unset($validated['cover']);

        if ($cover instanceof UploadedFile) {
            $previousCover = $book->cover_path;
            $validated['cover_path'] = $this->storeCover($cover);
            $book->update($validated);

            if ($previousCover !== null) {
                Storage::disk('public')->delete($previousCover);
            }
        } else {
            $book->update($validated);
        }

        return redirect()->route('books.index')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        if ($book->loans()->exists()) {
            return back()->with('error', 'Buku yang memiliki riwayat transaksi tidak dapat dihapus.');
        }

        $coverPath = $book->cover_path;
        $book->delete();

        if ($coverPath !== null) {
            Storage::disk('public')->delete($coverPath);
        }

        return back()->with('success', 'Buku berhasil dihapus.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        Category::create($validated);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        if ($category->books()->exists()) {
            return back()->with('error', 'Kategori masih digunakan oleh buku.');
        }

        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'synopsis' => ['nullable', 'string', 'max:5000'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=3000,max_height=4000'],
            'published_year' => ['nullable', 'integer', 'min:1000', 'max:'.now()->year],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
        ]);
    }

    private function storeCover(UploadedFile $cover): string
    {
        $path = $cover->store('book-covers', 'public');

        if ($path === false) {
            throw new RuntimeException('Cover buku gagal disimpan. Periksa izin folder penyimpanan.');
        }

        return $path;
    }
}
