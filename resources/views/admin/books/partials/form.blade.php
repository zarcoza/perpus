<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="block text-[#5b3d2e] font-semibold mb-2">Judul Buku</label>
        <input type="text" name="title" value="{{ old('title', $book->title ?? '') }}"
               class="w-full border border-gray-300 rounded-xl px-4 py-2" required>
        @error('title') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-[#5b3d2e] font-semibold mb-2">Penulis</label>
        <input type="text" name="author" value="{{ old('author', $book->author ?? '') }}"
               class="w-full border border-gray-300 rounded-xl px-4 py-2" required>
        @error('author') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-[#5b3d2e] font-semibold mb-2">ISBN</label>
        <input type="text" name="isbn" value="{{ old('isbn', $book->isbn ?? '') }}"
               class="w-full border border-gray-300 rounded-xl px-4 py-2" required>
        @error('isbn') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-[#5b3d2e] font-semibold mb-2">Kategori</label>
        <select name="category_id" class="w-full border border-gray-300 rounded-xl px-4 py-2" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" 
                        {{ old('category_id', $book->category_id ?? '') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-[#5b3d2e] font-semibold mb-2">Penerbit</label>
        <input type="text" name="publisher" value="{{ old('publisher', $book->publisher ?? '') }}"
               class="w-full border border-gray-300 rounded-xl px-4 py-2">
    </div>

    <div>
        <label class="block text-[#5b3d2e] font-semibold mb-2">Tahun Terbit</label>
        <input type="number" name="publication_year" value="{{ old('publication_year', $book->publication_year ?? '') }}"
               class="w-full border border-gray-300 rounded-xl px-4 py-2">
    </div>

    <div>
        <label class="block text-[#5b3d2e] font-semibold mb-2">Stok</label>
        <input type="number" name="stock" value="{{ old('stock', $book->stock ?? 0) }}"
               class="w-full border border-gray-300 rounded-xl px-4 py-2" min="0" required>
    </div>

    <div>
        <label class="block text-[#5b3d2e] font-semibold mb-2">Gambar Buku</label>
        <input type="file" name="image" class="w-full border border-gray-300 rounded-xl px-4 py-2">
        @if(!empty($book->image))
            <img src="{{ asset('storage/'.$book->image) }}" alt="Book Image" class="mt-3 w-32 rounded-lg shadow">
        @endif
    </div>

    <div class="md:col-span-2">
        <label class="block text-[#5b3d2e] font-semibold mb-2">Deskripsi</label>
        <textarea name="description" rows="4" class="w-full border border-gray-300 rounded-xl px-4 py-2">{{ old('description', $book->description ?? '') }}</textarea>
    </div>
</div>
