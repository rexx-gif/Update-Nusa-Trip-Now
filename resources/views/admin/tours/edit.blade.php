<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Paket Wisata - NusaTripNow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#fffbeb',
                            100: '#fef3c7',
                            200: '#fde68a',
                            300: '#fcd34d',
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                            700: '#b45309',
                            800: '#92400e',
                            900: '#78350f'
                        },
                        dark: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');

        /* Custom checkbox styles */
        .custom-checkbox {
            position: absolute;
            opacity: 0;
            cursor: pointer;
            height: 0;
            width: 0;
        }
        
        .checkmark {
            display: inline-block;
            width: 20px;
            height: 20px;
            background-color: #374151;
            border: 2px solid #4B5563;
            border-radius: 4px;
            margin-right: 10px;
            position: relative;
            transition: all 0.2s ease;
        }
        
        .custom-checkbox:checked ~ .checkmark {
            background-color: #F59E0B;
            border-color: #F59E0B;
        }
        
        .checkmark:after {
            content: "";
            position: absolute;
            display: none;
        }
        
        .custom-checkbox:checked ~ .checkmark:after {
            display: block;
            left: 6px;
            top: 2px;
            width: 5px;
            height: 10px;
            border: solid #1F2937;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }
        
        .checkbox-label {
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #0f172a;
            color: #f1f5f9;
        }

        .card {
            background-color: #1e293b;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.5rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background-color: #f59e0b;
            color: #0f172a;
        }

        .btn-primary:hover {
            background-color: #fbbf24;
            transform: scale(1.05);
        }

        .btn-secondary {
            background-color: #334155;
            color: #e2e8f0;
        }

        .btn-secondary:hover {
            background-color: #475569;
            transform: scale(1.05);
        }
    </style>
</head>
<body class="min-h-screen bg-dark-900">
    <div class="container mx-auto px-4 py-8">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">Edit Paket Wisata</h1>
                <p class="text-gray-300 text-lg">Perbarui informasi paket wisata "{{ $tour->name }}"</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('admin.tours.edit-categories-inclusions-hotels', $tour) }}" class="btn btn-secondary inline-flex items-center justify-center px-6 py-3">
                    <i class="fas fa-tags mr-2"></i>
                    Edit Kategori & Fasilitas
                </a>
                <a href="{{ route('admin.tours.index') }}" class="btn btn-secondary inline-flex items-center justify-center px-6 py-3">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali ke Daftar
                </a>
            </div>
        </div>

        <!-- Form Card -->
        <form action="{{ route('admin.tours.update', $tour) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Basic Information Section -->
            <div class="card">
                <div class="flex items-center gap-3 p-6 border-b border-gray-600">
                    <div class="w-10 h-10 bg-yellow-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-file-alt text-black text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-white">Informasi Dasar</h3>
                        <p class="text-gray-400">Detail utama paket wisata yang akan ditampilkan</p>
                    </div>
                </div>

                <div class="p-6 space-y-6">
                    <!-- Name and Location Row -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="lg:col-span-2">
                            <label for="name" class="block text-sm font-medium text-white mb-2">
                                <i class="fas fa-tag mr-2 text-yellow-500"></i>
                                Nama Paket Wisata <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name', $tour->name) }}" required
                                class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition duration-200"
                                placeholder="Contoh: Wisata Gunung Bromo 3 Hari 2 Malam">
                            @error('name')
                                <p class="text-red-400 text-sm mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label for="location" class="block text-sm font-medium text-white mb-2">
                                <i class="fas fa-map-marker-alt mr-2 text-yellow-500"></i>
                                Lokasi Utama <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="location" id="location" value="{{ old('location', $tour->location) }}" required
                                class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition duration-200"
                                placeholder="Contoh: Kabupaten Probolinggo, Jawa Timur">
                            @error('location')
                                <p class="text-red-400 text-sm mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label for="province_id" class="block text-sm font-medium text-white mb-2">
                                <i class="fas fa-globe-asia mr-2 text-yellow-500"></i>
                                Provinsi <span class="text-red-400">*</span>
                            </label>
                            <select name="province_id" id="province_id" required
                                class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition duration-200">
                                <option value="" class="bg-gray-700">Pilih Provinsi</option>
                                @foreach ($provinces as $province)
                                    <option value="{{ $province->id }}" {{ old('province_id', $tour->province_id) == $province->id ? 'selected' : '' }} class="bg-gray-700">
                                        {{ $province->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('province_id')
                                <p class="text-red-400 text-sm mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <!-- Price and Image Row -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div>
                            <label for="price" class="block text-sm font-medium text-white mb-2">
                                <i class="fas fa-money-bill-wave mr-2 text-yellow-500"></i>
                                Harga Paket (IDR) <span class="text-red-400">*</span>
                            </label>
                            <input type="number" name="price" id="price" value="{{ old('price', $tour->price) }}" required
                                class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition duration-200"
                                placeholder="Contoh: 1250000">
                            @error('price')
                                <p class="text-red-400 text-sm mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label for="image" class="block text-sm font-medium text-white mb-2">
                                <i class="fas fa-image mr-2 text-yellow-500"></i>
                                Gambar Utama
                            </label>
                            <input type="file" name="image" id="image" accept="image/*"
                                class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition duration-200 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-yellow-500 file:text-black hover:file:bg-yellow-600">
                            @if($tour->image)
                                <div class="mt-2">
                                    <p class="text-sm text-gray-400">Gambar saat ini:</p>
                                    <img src="{{ asset('storage/' . $tour->image) }}" alt="{{ $tour->name }}" class="mt-2 h-32 w-auto rounded-lg border border-gray-600">
                                </div>
                            @endif
                            @error('image')
                                <p class="text-red-400 text-sm mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-white mb-2">
                            <i class="fas fa-align-left mr-2 text-yellow-500"></i>
                            Deskripsi Paket Wisata <span class="text-red-400">*</span>
                        </label>
                        <textarea name="description" id="description" rows="5" required
                            class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition duration-200"
                            placeholder="Jelaskan detail paket wisata, aktivitas yang dilakukan, dan keunikan destinasi">{{ old('description', $tour->description) }}</textarea>
                        @error('description')
                            <p class="text-red-400 text-sm mt-1 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Categories & Inclusions Section -->
            <div class="card">
                <div class="flex items-center gap-3 p-6 border-b border-gray-600">
                    <div class="w-10 h-10 bg-yellow-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-tags text-black text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-white">Kategori & Fasilitas</h3>
                        <p class="text-gray-400">Pilih kategori wisata dan fasilitas yang tersedia</p>
                    </div>
                </div>

                <div class="p-6 space-y-6">
                    <!-- Categories -->
                    <div>
                        <label class="block text-sm font-medium text-white mb-4">
                            <i class="fas fa-tag mr-2 text-yellow-500"></i>
                            Kategori Wisata
                        </label>
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                            @foreach ($categories as $category)
                                <label class="checkbox-label p-3 bg-gray-700 border border-gray-600 rounded-lg hover:bg-gray-600 cursor-pointer transition duration-200">
                                    <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                                        {{ is_array(old('categories', $tour->categories->pluck('id')->toArray())) && in_array($category->id, old('categories', $tour->categories->pluck('id')->toArray())) ? 'checked' : '' }}
                                        class="custom-checkbox">
                                    <span class="checkmark"></span>
                                    <span class="text-white text-sm">{{ $category->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('categories')
                            <p class="text-red-400 text-sm mt-1 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Inclusions -->
                    <div>
                        <label class="block text-sm font-medium text-white mb-4">
                            <i class="fas fa-check-circle mr-2 text-yellow-500"></i>
                            Fasilitas / Inklusi
                        </label>
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                            @foreach ($inclusions as $inclusion)
                                <label class="checkbox-label p-3 bg-gray-700 border border-gray-600 rounded-lg hover:bg-gray-600 cursor-pointer transition duration-200">
                                    <input type="checkbox" name="inclusions[]" value="{{ $inclusion->id }}"
                                        {{ is_array(old('inclusions', $tour->inclusions->pluck('id')->toArray())) && in_array($inclusion->id, old('inclusions', $tour->inclusions->pluck('id')->toArray())) ? 'checked' : '' }}
                                        class="custom-checkbox">
                                    <span class="checkmark"></span>
                                    <span class="text-white text-sm">{{ $inclusion->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('inclusions')
                            <p class="text-red-400 text-sm mt-2 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Hotels Section -->
            <div class="card">
                <div class="flex items-center gap-3 p-6 border-b border-gray-600">
                    <div class="w-10 h-10 bg-yellow-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-hotel text-black text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-white">Hotel & Akomodasi</h3>
                        <p class="text-gray-400">Pilih hotel yang tersedia untuk paket wisata ini</p>
                    </div>
                </div>

                <div class="p-6">
                    <div>
                        <label class="block text-sm font-medium text-white mb-4">
                            <i class="fas fa-bed mr-2 text-yellow-500"></i>
                            Pilih Hotel
                        </label>
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                            @foreach ($hotels as $hotel)
                                <label class="checkbox-label p-3 bg-gray-700 border border-gray-600 rounded-lg hover:bg-gray-600 cursor-pointer transition duration-200">
                                    <input type="checkbox" name="hotels[]" value="{{ $hotel->id }}"
                                        {{ is_array(old('hotels', $tour->hotels->pluck('id')->toArray())) && in_array($hotel->id, old('hotels', $tour->hotels->pluck('id')->toArray())) ? 'checked' : '' }}
                                        class="custom-checkbox">
                                    <span class="checkmark"></span>
                                    <span class="text-white text-sm">{{ $hotel->name }} - Rp {{ number_format($hotel->price, 0, ',', '.') }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('hotels')
                            <p class="text-red-400 text-sm mt-1 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end">
                <button type="submit" class="btn btn-primary inline-flex items-center justify-center px-8 py-3">
                    <i class="fas fa-save mr-2"></i>
                    Perbarui Paket Wisata
                </button>
            </div>
        </form>
    </div>
</body>
</html>