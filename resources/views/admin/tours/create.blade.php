<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Paket Wisata - NusaTripNow</title>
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
        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">Tambah Paket Wisata Baru</h1>
                <p class="text-gray-300 text-lg">Buat paket wisata baru untuk platform NusaTripNow</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('admin.tours.index') }}" class="btn btn-secondary inline-flex items-center justify-center px-6 py-3">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali ke Daftar
                </a>
            </div>
        </div>

        <div class="card mb-6">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-white">Timeline Pembuatan Paket Wisata</h3>
                    <span class="text-sm text-gray-400">Ikuti langkah-langkah untuk membuat paket wisata</span>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center step-indicator active" data-step="1">
                        <div class="w-8 h-8 bg-yellow-500 rounded-full flex items-center justify-center step-circle">
                            <span class="text-black font-bold text-sm">1</span>
                        </div>
                        <span class="ml-2 text-white font-medium step-text">Informasi Dasar</span>
                    </div>
                    <div class="flex-1 h-px step-line bg-gray-600" data-line="1-2"></div>
                    <div class="flex items-center step-indicator" data-step="2">
                        <div class="w-8 h-8 bg-gray-600 rounded-full flex items-center justify-center step-circle">
                            <span class="text-gray-300 font-bold text-sm">2</span>
                        </div>
                        <span class="ml-2 text-gray-400 step-text">Kategori & Fasilitas</span>
                    </div>
                </div>
            </div>
        </div>

        <form id="tourForm" action="{{ route('admin.tours.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            
            <div class="card step-section" id="step1-section" data-step="1">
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
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="lg:col-span-2">
                            <label for="name" class="block text-sm font-medium text-white mb-2">
                                <i class="fas fa-tag mr-2 text-yellow-500"></i>
                                Nama Paket Wisata <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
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
                            <input type="text" name="location" id="location" value="{{ old('location') }}" required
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
                                @if(isset($provinces) && count($provinces) > 0)
                                    @foreach ($provinces as $province)
                                        <option value="{{ $province->id }}" {{ old('province_id') == $province->id ? 'selected' : '' }} class="bg-gray-700">
                                            {{ $province->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            @error('province_id')
                                <p class="text-red-400 text-sm mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div>
                            <label for="price" class="block text-sm font-medium text-white mb-2">
                                <i class="fas fa-money-bill-wave mr-2 text-yellow-500"></i>
                                Harga Paket (IDR) <span class="text-red-400">*</span>
                            </label>
                            <input type="number" name="price" id="price" value="{{ old('price') }}" required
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
                                Gambar Utama <span class="text-red-400">*</span>
                            </label>
                            <input type="file" name="image" id="image" accept="image/*" required
                                class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition duration-200 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-yellow-500 file:text-black hover:file:bg-yellow-600">
                            <div id="image-preview" class="mt-2 hidden">
                                <p class="text-sm text-gray-400 mb-2">Pratinjau gambar:</p>
                                <img id="preview-img" alt="Preview" class="h-32 w-auto rounded-lg border border-gray-600">
                            </div>
                            @error('image')
                                <p class="text-red-400 text-sm mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-white mb-2">
                            <i class="fas fa-align-left mr-2 text-yellow-500"></i>
                            Deskripsi Paket Wisata <span class="text-red-400">*</span>
                        </label>
                        <textarea name="description" id="description" rows="5" required
                            class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition duration-200"
                            placeholder="Jelaskan detail paket wisata, aktivitas yang dilakukan, dan keunikan destinasi">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-400 text-sm mt-1 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card step-section hidden" id="step2-section" data-step="2">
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
                    <div>
                        <label class="block text-sm font-medium text-white mb-4">
                            <i class="fas fa-list mr-2 text-yellow-500"></i>
                            Pilih Kategori <span class="text-red-400">*</span>
                        </label>
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                            @if(isset($categories) && count($categories) > 0)
                                @foreach ($categories as $category)
                                    <label class="checkbox-label p-3 bg-gray-700 rounded-lg hover:bg-gray-600 transition duration-200 cursor-pointer">
                                        <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                                            {{ is_array(old('categories')) && in_array($category->id, old('categories')) ? 'checked' : '' }}
                                            class="custom-checkbox">
                                        <span class="checkmark"></span>
                                        <span class="text-white text-sm">{{ $category->name }}</span>
                                    </label>
                                @endforeach
                            @else
                                <p class="text-gray-400 col-span-full">Tidak ada kategori tersedia</p>
                            @endif
                        </div>
                        @error('categories')
                            <p class="text-red-400 text-sm mt-2 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                    <hr class="border-gray-600">
                    <div>
                        <label class="block text-sm font-medium text-white mb-4">
                            <i class="fas fa-list-ul mr-2 text-yellow-500"></i>
                            Pilih Fasilitas yang Tersedia <span class="text-red-400">*</span>
                        </label>
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                            @if(isset($inclusions) && count($inclusions) > 0)
                                @foreach ($inclusions as $inclusion)
                                    <label class="checkbox-label p-3 bg-gray-700 rounded-lg hover:bg-gray-600 transition duration-200 cursor-pointer">
                                        <input type="checkbox" name="inclusions[]" value="{{ $inclusion->id }}"
                                            {{ is_array(old('inclusions')) && in_array($inclusion->id, old('inclusions')) ? 'checked' : '' }}
                                            class="custom-checkbox">
                                        <span class="checkmark"></span>
                                        <span class="text-white text-sm">{{ $inclusion->name }}</span>
                                    </label>
                                @endforeach
                            @else
                                <p class="text-gray-400 col-span-full">Tidak ada fasilitas tersedia</p>
                            @endif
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



            <div class="flex justify-between items-center pt-6">
                <button type="button" id="prevBtn" class="btn btn-secondary inline-flex items-center justify-center px-6 py-3 hidden">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Sebelumnya
                </button>

                <a href="{{ route('admin.tours.index') }}" class="btn btn-secondary inline-flex items-center justify-center px-6 py-3">
                    <i class="fas fa-times mr-2"></i>
                    Batal
                </a>

                <button type="button" id="nextBtn" class="btn btn-primary inline-flex items-center justify-center px-8 py-3">
                    <i class="fas fa-arrow-right mr-2"></i>
                    Selanjutnya
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let currentStep = 1;
            const totalSteps = 2;

            const stepSections = document.querySelectorAll('.step-section');
            const stepIndicators = document.querySelectorAll('.step-indicator');
            const stepLines = document.querySelectorAll('.step-line');
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const tourForm = document.getElementById('tourForm');

            function updateTimeline() {
                stepIndicators.forEach((indicator, index) => {
                    const stepNumber = index + 1;
                    const circle = indicator.querySelector('.step-circle');
                    const text = indicator.querySelector('.step-text');

                    if (stepNumber < currentStep) {
                        circle.className = 'w-8 h-8 bg-green-500 rounded-full flex items-center justify-center step-circle';
                        text.className = 'ml-2 text-green-400 step-text';
                        circle.innerHTML = '<i class="fas fa-check text-black text-xs"></i>';
                    } else if (stepNumber === currentStep) {
                        circle.className = 'w-8 h-8 bg-yellow-500 rounded-full flex items-center justify-center step-circle';
                        text.className = 'ml-2 text-white font-medium step-text';
                        circle.innerHTML = '<span class="text-black font-bold text-sm">' + stepNumber + '</span>';
                    } else {
                        circle.className = 'w-8 h-8 bg-gray-600 rounded-full flex items-center justify-center step-circle';
                        text.className = 'ml-2 text-gray-400 step-text';
                        circle.innerHTML = '<span class="text-gray-300 font-bold text-sm">' + stepNumber + '</span>';
                    }
                });

                stepLines.forEach((line, index) => {
                    if (index < currentStep - 1) {
                        line.className = 'flex-1 h-px step-line bg-green-500';
                    } else {
                        line.className = 'flex-1 h-px step-line bg-gray-600';
                    }
                });
            }

            function showStep(stepNumber) {
                stepSections.forEach(section => {
                    section.classList.add('hidden');
                });

                document.getElementById('step' + stepNumber + '-section').classList.remove('hidden');

                if (stepNumber === 1) {
                    prevBtn.classList.add('hidden');
                    nextBtn.innerHTML = '<i class="fas fa-arrow-right mr-2"></i>Selanjutnya';
                } else if (stepNumber === totalSteps) {
                    prevBtn.classList.remove('hidden');
                    nextBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Simpan Paket Wisata';
                } else {
                    prevBtn.classList.remove('hidden');
                    nextBtn.innerHTML = '<i class="fas fa-arrow-right mr-2"></i>Selanjutnya';
                }

                updateTimeline();
            }

            function validateStep(stepNumber) {
                let isValid = true;
                const errors = [];

                if (stepNumber === 1) {
                    const requiredFields = ['name', 'location', 'province_id', 'price', 'description'];
                    const fileField = 'image';

                    requiredFields.forEach(field => {
                        const element = document.getElementById(field);
                        if (!element || !element.value.trim()) {
                            isValid = false;
                            errors.push(`${field} is required`);
                        }
                    });

                    const imageField = document.getElementById(fileField);
                    if (!imageField || !imageField.files || imageField.files.length === 0) {
                        isValid = false;
                        errors.push('Image is required');
                    }
                } else if (stepNumber === 2) {
                    const categories = document.querySelectorAll('input[name="categories[]"]:checked');
                    const inclusions = document.querySelectorAll('input[name="inclusions[]"]:checked');

                    if (categories.length === 0) {
                        isValid = false;
                        errors.push('At least one category must be selected');
                    }

                    if (inclusions.length === 0) {
                        isValid = false;
                        errors.push('At least one inclusion must be selected');
                    }
                }

                if (!isValid && errors.length > 0) {
                    alert('Please fill in all required fields:\n' + errors.join('\n'));
                }

                return isValid;
            }

            prevBtn.addEventListener('click', function() {
                if (currentStep > 1) {
                    currentStep--;
                    showStep(currentStep);
                }
            });

            nextBtn.addEventListener('click', function() {
                if (currentStep < totalSteps) {
                    if (validateStep(currentStep)) {
                        currentStep++;
                        showStep(currentStep);
                    }
                } else {
                    if (validateStep(currentStep)) {
                        tourForm.submit();
                    }
                }
            });

            showStep(1);

            // Image preview functionality
            const imageInput = document.getElementById('image');
            const imagePreviewContainer = document.getElementById('image-preview');
            const previewImg = document.getElementById('preview-img');

            imageInput.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImg.setAttribute('src', e.target.result);
                        imagePreviewContainer.classList.remove('hidden');
                    }
                    reader.readAsDataURL(file);
                } else {
                    previewImg.setAttribute('src', '');
                    imagePreviewContainer.classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html>