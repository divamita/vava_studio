<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminPackageController extends Controller
{
    private function checkAdmin()
    {
        abort_unless(Auth::user()->role === 'admin', 403);
    }

    // Menampilkan semua paket
    public function index()
    {
        $this->checkAdmin();

        $packages = Package::with('category')
            ->withCount('bookings')
            ->latest()
            ->get();

        return view('admin.packages.index', compact('packages'));
    }

    // Menampilkan form tambah paket
    public function create()
    {
        $this->checkAdmin();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.packages.create', compact('categories'));
    }

    // Menyimpan paket baru
    public function store(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['required', 'boolean'],
        ]);

        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $number = 2;

        while (Package::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $number;
            $number++;
        }

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('packages', 'public');
        }

        Package::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'duration_minutes' => $validated['duration_minutes'],
            'image' => $imagePath,
            'is_active' => $validated['is_active'],
        ]);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket foto berhasil ditambahkan.');
    }

    // Menampilkan form edit paket
    public function edit($id)
    {
        $this->checkAdmin();

        $package = Package::findOrFail($id);

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.packages.edit', compact(
            'package',
            'categories'
        ));
    }

    // Memperbarui paket
    public function update(Request $request, $id)
    {
        $this->checkAdmin();

        $package = Package::findOrFail($id);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['required', 'boolean'],
        ]);

        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $number = 2;

        while (
            Package::where('slug', $slug)
                ->where('id', '!=', $package->id)
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $number;
            $number++;
        }

        $imagePath = $package->image;

        if ($request->hasFile('image')) {
            if ($package->image) {
                Storage::disk('public')->delete($package->image);
            }

            $imagePath = $request->file('image')
                ->store('packages', 'public');
        }

        $package->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'duration_minutes' => $validated['duration_minutes'],
            'image' => $imagePath,
            'is_active' => $validated['is_active'],
        ]);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket foto berhasil diperbarui.');
    }

    // Menghapus paket
    public function destroy($id)
    {
        $this->checkAdmin();

        $package = Package::findOrFail($id);

        if ($package->bookings()->exists()) {
            return redirect()
                ->route('admin.packages.index')
                ->with('error', 'Paket tidak dapat dihapus karena sudah memiliki riwayat booking. Silakan nonaktifkan paket.');
        }

        if ($package->image) {
            Storage::disk('public')->delete($package->image);
        }

        $package->delete();

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket foto berhasil dihapus.');
    }
}
