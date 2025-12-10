<x-admin-layout>
  <div class="max-w-[1600px] mx-auto">
    <!-- Page Header -->
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-900">Manage Pet Profiles</h1>
      <p class="text-sm text-gray-600 mt-1">Add, edit, and manage pet profiles available for adoption.</p>
    </div>

    <!-- Success Alerts -->
    @if(session('add_success') && !session('modal_open'))
    <div id="alert-success"
      class="flex items-center p-4 mb-4 text-green-800 rounded-lg bg-green-50 border-l-4 border-green-400" role="alert">
      <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
      </svg>
      <div class="ms-3 text-sm font-medium">Pet {!! session('add_success') !!} has been added successfully!</div>
      <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex items-center justify-center h-8 w-8" onclick="this.parentElement.remove()">
        <svg class="w-3 h-3" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" /></svg>
      </button>
    </div>
    @endif

    @if(session('edit_success') && !session('modal_open'))
    <div id="alert-success"
      class="flex items-center p-4 mb-4 text-green-800 rounded-lg bg-green-50 border-l-4 border-green-400" role="alert">
      <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
      </svg>
      <div class="ms-3 text-sm font-medium">Pet {!! session('edit_success') !!} has been updated!</div>
      <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex items-center justify-center h-8 w-8" onclick="this.parentElement.remove()">
        <svg class="w-3 h-3" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" /></svg>
      </button>
    </div>
    @endif

    @if(session('delete_success') && !session('modal_open'))
    <div id="alert-success"
      class="flex items-center p-4 mb-4 text-green-800 rounded-lg bg-green-50 border-l-4 border-green-400" role="alert">
      <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
      </svg>
      <div class="ms-3 text-sm font-medium">{{ session('delete_success') }}</div>
      <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex items-center justify-center h-8 w-8" onclick="this.parentElement.remove()">
        <svg class="w-3 h-3" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" /></svg>
      </button>
    </div>
    @endif

    @if(session('archive_success') && !session('modal_open'))
    <div id="alert-success"
      class="flex items-center p-4 mb-4 text-green-800 rounded-lg bg-green-50 border-l-4 border-green-400" role="alert">
      <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
      </svg>
      <div class="ms-3 text-sm font-medium">{{ session('archive_success') }}</div>
      <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex items-center justify-center h-8 w-8" onclick="this.parentElement.remove()">
        <svg class="w-3 h-3" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" /></svg>
      </button>
    </div>
    @endif

    <!-- Filter and Search Section -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6 overflow-hidden">
      <div class="p-4 bg-gray-50 border-b border-gray-200">
        <div class="flex justify-between items-center mb-4">
          <h2 class="text-lg font-semibold text-gray-800">Pet Profiles</h2>
          <button id="openModal"
            class="bg-yellow-400 text-black hover:bg-orange-500 hover:text-white font-semibold py-2 px-4 rounded-lg flex items-center transition-colors">
            <i class="ph-fill ph-plus-circle mr-2"></i>Add New Pet
          </button>
        </div>

        <form method="GET" action="{{ request()->url() }}" class="space-y-4">
          <!-- Search Bar -->
          <div class="relative">
            <input type="text" name="search" value="{{ request('search') }}"
              placeholder="Search by pet number, name, or breed"
              class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg p-2.5 pl-10 focus:ring-2 focus:ring-blue-200 focus:border-blue-400 transition" />
            <div class="absolute left-3 inset-y-0 flex items-center h-full pointer-events-none">
              <i class="ph-fill ph-magnifying-glass text-gray-500"></i>
            </div>
          </div>

          <!-- Filters Row -->
          <div class="flex flex-wrap gap-3">
            <select name="species"
              class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg p-2.5 min-w-[140px]"
              onchange="this.form.submit()">
              <option value="">All Species</option>
              <option value="feline" {{ request('species')=='feline' ? 'selected' : '' }}>Cats</option>
              <option value="canine" {{ request('species')=='canine' ? 'selected' : '' }}>Dogs</option>
            </select>

            <select name="sex"
              class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg p-2.5 min-w-[140px]"
              onchange="this.form.submit()">
              <option value="">All Sexes</option>
              <option value="male" {{ request('sex')=='male' ? 'selected' : '' }}>Male</option>
              <option value="female" {{ request('sex')=='female' ? 'selected' : '' }}>Female</option>
            </select>

            <select name="reproductive_status"
              class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg p-2.5 min-w-[160px]"
              onchange="this.form.submit()">
              <option value="">Fertility Status</option>
              <option value="intact" {{ request('reproductive_status')=='intact' ? 'selected' : '' }}>Intact</option>
              <option value="neutered" {{ request('reproductive_status')=='neutered' ? 'selected' : '' }}>Neutered/Spayed</option>
            </select>

            <select name="color"
              class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg p-2.5 min-w-[140px]"
              onchange="this.form.submit()">
              <option value="">All Colors</option>
              <option value="black" {{ request('color')=='black' ? 'selected' : '' }}>Black</option>
              <option value="white" {{ request('color')=='white' ? 'selected' : '' }}>White</option>
              <option value="gray" {{ request('color')=='gray' ? 'selected' : '' }}>Gray</option>
              <option value="brown" {{ request('color')=='brown' ? 'selected' : '' }}>Brown</option>
              <option value="brindle" {{ request('color')=='brindle' ? 'selected' : '' }}>Brindle</option>
              <option value="orange" {{ request('color')=='orange' ? 'selected' : '' }}>Orange</option>
              <option value="calico" {{ request('color')=='calico' ? 'selected' : '' }}>Calico</option>
              <option value="tabby" {{ request('color')=='tabby' ? 'selected' : '' }}>Tabby</option>
              <option value="bi-color" {{ request('color')=='bi-color' ? 'selected' : '' }}>Bi-Color</option>
              <option value="tri-color" {{ request('color')=='tri-color' ? 'selected' : '' }}>Tri-Color</option>
              <option value="others" {{ request('color')=='others' ? 'selected' : '' }}>Others</option>
            </select>

            <select name="source"
              class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg p-2.5 min-w-[140px]"
              onchange="this.form.submit()">
              <option value="">All Sources</option>
              <option value="surrendered" {{ request('source')=='surrendered' ? 'selected' : '' }}>Surrendered</option>
              <option value="rescued" {{ request('source')=='rescued' ? 'selected' : '' }}>Rescued</option>
            </select>

            <select name="sort_by"
              class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg p-2.5 min-w-[160px]"
              onchange="this.form.submit()">
              <option value="">Sort By</option>
              <option value="latest" {{ request('sort_by')=='latest' ? 'selected' : '' }}>Newest Arrivals</option>
              <option value="oldest" {{ request('sort_by')=='oldest' ? 'selected' : '' }}>Oldest Arrivals</option>
              <option value="youngest" {{ request('sort_by')=='youngest' ? 'selected' : '' }}>Youngest First</option>
              <option value="oldest_age" {{ request('sort_by')=='oldest_age' ? 'selected' : '' }}>Oldest First</option>
            </select>

            @if(request()->hasAny(['search', 'species', 'sex', 'reproductive_status', 'color', 'source', 'adoption_status', 'sort_by']))
            <a href="{{ request()->url() }}"
              class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300 transition flex items-center">
              <i class="ph-fill ph-x mr-1"></i>Clear
            </a>
            @endif
          </div>
        </form>
      </div>
    </div>

    <!-- Pagination Top -->
    <div class="mb-4">
      {{ $pets->appends(request()->except('page'))->links('vendor.pagination.simple-pagination') }}
    </div>

    <!-- Pet Cards Grid -->
    @if($pets->isEmpty())
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
      <i class="ph-fill ph-file-search text-6xl text-gray-300 mb-4"></i>
      <p class="text-lg text-gray-500">No pets found.</p>
    </div>
    @else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
      @foreach($pets as $pet)
      <div class="relative bg-white w-full mx-auto rounded-xl shadow-sm overflow-hidden transition-all duration-200 border border-gray-200 pet-card cursor-pointer" data-pet-id="{{ $pet->id }}">
        <img src="{{ asset('storage/' . ($pet->image_path ?? 'pet-images/catdog.svg')) }}" alt="Pet Image"
          class="h-64 w-full object-cover transition-all duration-300" />
        <div class="absolute top-2 left-2">
          <span class="bg-rose-600 text-white text-[10px] font-bold px-2 py-1 rounded">Pick me!</span>
        </div>
        <div class="absolute top-2 right-2">
          <span class="bg-black/60 text-white text-[10px] px-2 py-1 rounded flex items-center">
            <i class="ph-fill ph-clock mr-1"></i>
            Added {{ \Carbon\Carbon::parse($pet->created_at)->diffForHumans() }}
          </span>
        </div>

        <div class="absolute bottom-0 left-0 w-full bg-white/70 backdrop-blur-md text-gray-900 p-4 translate-y-full transition-all duration-300 ease-in-out slide-panel">
          <div class="flex justify-between items-start mb-3">
            <div>
              <h3 class="text-lg font-bold text-black">
                {{ strtolower($pet->pet_name) !== 'n/a' ? ucwords($pet->pet_name) : 'Unnamed' }}
              </h3>
              <span class="inline-block mt-1 bg-yellow-400 text-xs text-black py-1 px-2 rounded font-bold">
                {{ $pet->species == 'feline' ? 'Cat' : 'Dog' }}#{{ $pet->pet_number }}
              </span>
            </div>

            <div class="relative">
              <button class="menu-toggle flex items-center justify-center p-1.5 rounded-full hover:bg-gray-100 transition-colors focus:outline-none"
                data-menu-id="menu-{{ $pet->id }}" onclick="event.stopPropagation();">
                <i class="ph-fill ph-dots-three-outline-vertical text-lg text-gray-700"></i>
              </button>
              <div id="menu-{{ $pet->id }}"
                class="hidden absolute right-0 top-8 w-44 bg-white rounded-md shadow-lg z-[100] border border-gray-100">
                <div class="py-1">
                  <a href="/services/{{ $pet->slug }}/adoption-form" target="_blank"
                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    <i class="ph-fill ph-eye mr-2 text-yellow-500"></i> View
                  </a>
                  <button
                    class="w-full text-left flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 edit-btn"
                    data-id="{{ $pet->id }}" data-number="{{ $pet->pet_number }}" data-name="{{ $pet->pet_name }}"
                    data-species="{{ $pet->species }}" data-breed="{{ $pet->breed ?? '' }}" data-age="{{ $pet->age }}" 
                    data-age-unit="{{ $pet->age_unit }}" data-sex="{{ $pet->sex }}" data-repro-status="{{ $pet->reproductive_status }}"
                    data-color="{{ $pet->color }}" data-source="{{ $pet->source }}"
                    data-image="{{ asset('storage/' . $pet->image_path) }}">
                    <i class="ph-fill ph-pencil-simple mr-2 text-blue-600"></i> Edit
                  </button>
                  <button
                    class="w-full text-left flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 delete-btn"
                    data-id="{{ $pet->id }}" data-number="{{ $pet->pet_number }}">
                    <i class="ph-fill ph-archive mr-2 text-red-600"></i> Archive
                  </button>
                </div>
              </div>
            </div>
          </div>

          <div class="flex flex-wrap gap-2 mb-2">
            <span class="bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full border border-blue-200 cursor-pointer"
              data-description="Age" onclick="changeText(this)">
              {{ $pet->formatted_age }} {{ $pet->age == 1 ? Str::singular($pet->age_unit) : Str::plural($pet->age_unit) }} old
            </span>
            <span class="{{ $pet->sex == 'male' ? 'bg-blue-100 text-blue-800 border-blue-200' : 'bg-pink-100 text-pink-800 border-pink-200' }} text-xs px-3 py-1 rounded-full border cursor-pointer"
              data-description="Sex" onclick="changeText(this)">
              {{ ucfirst($pet->sex) }}
            </span>
            @if($pet->breed)
            <span class="bg-indigo-100 text-indigo-800 text-xs px-3 py-1 rounded-full border border-indigo-200 cursor-pointer"
              data-description="Breed" onclick="changeText(this)">
              {{ ucfirst($pet->breed) }}
            </span>
            @endif
            <span class="bg-green-100 text-green-800 text-xs px-3 py-1 rounded-full border border-green-200 cursor-pointer"
              data-description="Color" onclick="changeText(this)">
              {{ ucfirst($pet->color) }}
            </span>
            @php
            $ageYears = 0;
            if (strtolower($pet->age_unit) === 'year' || strtolower($pet->age_unit) === 'years') {
              $ageYears = (int) $pet->age;
            } elseif (strtolower($pet->age_unit) === 'month' || strtolower($pet->age_unit) === 'months') {
              $ageYears = floor(((int) $pet->age) / 12);
            }
            @endphp
            @if ($ageYears >= 6)
            <span class="bg-purple-100 text-purple-800 text-xs px-3 py-1 rounded-full border border-purple-200">Senior</span>
            @endif
            <span class="bg-gray-100 text-gray-800 text-xs px-3 py-1 rounded-full border border-gray-200 cursor-pointer"
              data-description="Source" onclick="changeText(this)">
              {{ ucfirst($pet->source) }}
            </span>
            <span class="{{ $pet->reproductive_status == 'neutered' ? 'bg-green-50 text-green-800 border-green-100' : 'bg-amber-50 text-amber-800 border-amber-100' }} text-xs px-3 py-1 rounded-full border cursor-pointer"
              data-description="Reproductive Status" onclick="changeText(this)">
              {{ ucfirst($pet->reproductive_status) }}
            </span>
          </div>
        </div>
      </div>
      @endforeach
    </div>
    @endif

    <!-- Bottom Pagination -->
    <div class="mt-6">
      {{ $pets->appends(request()->except('page'))->links('vendor.pagination.simple-pagination') }}
    </div>
  </div>

  <!-- Add Pet Modal -->
  <div id="modal" class="fixed inset-0 px-1 flex items-center justify-center bg-black bg-opacity-50 z-50 {{ session('modal_open') === 'add' ? '' : 'hidden' }}">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-5xl max-h-[70vh] overflow-hidden relative flex flex-col">
      <button id="closeModal" class="absolute top-3 right-3 text-gray-600 hover:text-black z-10">
        <i class="ph-bold ph-x text-xl"></i>
      </button>

      <div class="flex flex-col overflow-y-auto scrollbar-hidden p-2 flex-grow">
        <h2 class="text-xl font-semibold text-gray-800 flex items-center mb-6">
          <i class="ph-fill ph-plus-circle mr-2 text-orange-500"></i>Add a New Pet
        </h2>

        <form method="POST" id="addPetForm" action="/admin/pet-profiles" enctype="multipart/form-data">
          @csrf

          <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Left: Image Upload Section -->
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Pet Image <span class="text-red-500">*</span></label>
                <input type="file" name="image" id="imageInput"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100" 
                  accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" required>
                <p class="text-xs text-gray-500 mt-1">Max 15MB. Recommended: 800x800px. Formats: JPG, PNG, WebP</p>
                <x-form-error name="image" />
              </div>

              <div class="relative bg-gray-50 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center" style="min-height: 400px;">
                <p id="imagePlaceholder" class="absolute text-gray-400 text-sm text-center px-4">
                  <i class="ph-fill ph-image text-4xl mb-2 block"></i>
                  Image preview will appear here
                </p>
                <img id="imagePreview" src="" class="w-full h-full object-contain rounded-lg hidden" alt="Pet Image">
              </div>
            </div>

            <!-- Right: Form Fields Section -->
            <div class="space-y-4">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-600 mb-1">Pet Number <span class="text-red-500">*</span></label>
                  <input type="number" name="pet_number" placeholder="Pet Number"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                    value="{{ old('pet_number') }}" min="1" max="100" required>
                  <x-form-error name="pet_number" />
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-600 mb-1">Pet Name</label>
                  <input type="text" name="pet_name" placeholder="Optional - Leave blank for 'Unnamed'"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                    value="{{ old('pet_name') }}">
                  <x-form-error name="pet_name" />
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Species <span class="text-red-500">*</span></label>
                <select name="species"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" required>
                  <option value="feline" {{ old('species')==='feline' ? 'selected' : '' }}>Feline (Cat)</option>
                  <option value="canine" {{ old('species')==='canine' ? 'selected' : '' }}>Canine (Dog)</option>
                </select>
                <x-form-error name="species" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Breed</label>
                <input type="text" name="breed" placeholder="e.g., Labrador, Persian (Optional)"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  value="{{ old('breed') }}">
                <x-form-error name="breed" />
              </div>

              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-600 mb-1">Age <span class="text-red-500">*</span></label>
                  <input type="number" name="age" placeholder="Age" step="0.1" min="0.1" max="100"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                    value="{{ old('age') }}" required>
                  <x-form-error name="age" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-600 mb-1">Unit <span class="text-red-500">*</span></label>
                  <select name="age_unit"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" required>
                    <option value="months" {{ old('age_unit')==='months' ? 'selected' : '' }}>Months</option>
                    <option value="years" {{ old('age_unit')==='years' ? 'selected' : '' }}>Years</option>
                    <option value="weeks" {{ old('age_unit')==='weeks' ? 'selected' : '' }}>Weeks</option>
                  </select>
                  <x-form-error name="age_unit" />
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Sex <span class="text-red-500">*</span></label>
                <select name="sex"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" required>
                  <option value="male" {{ old('sex')==='male' ? 'selected' : '' }}>Male</option>
                  <option value="female" {{ old('sex')==='female' ? 'selected' : '' }}>Female</option>
                </select>
                <x-form-error name="sex" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Reproductive Status <span class="text-red-500">*</span></label>
                <select name="reproductive_status"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" required>
                  <option value="intact" {{ old('reproductive_status')==='intact' ? 'selected' : '' }}>Intact</option>
                  <option value="neutered" {{ old('reproductive_status')==='neutered' ? 'selected' : '' }}>Neutered/Spayed</option>
                </select>
                <x-form-error name="reproductive_status" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Color <span class="text-red-500">*</span></label>
                <select name="color"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" required>
                  @foreach (["black", "white", "gray", "brown", "orange", "brindle", "calico", "tabby", "bi-color", "tri-color", "others"] as $color)
                  <option value="{{ $color }}" {{ old('color')===$color ? 'selected' : '' }}>{{ ucfirst($color) }}</option>
                  @endforeach
                </select>
                <x-form-error name="color" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Source <span class="text-red-500">*</span></label>
                <select name="source"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" required>
                  <option value="surrendered" {{ old('source')==='surrendered' ? 'selected' : '' }}>Surrendered</option>
                  <option value="rescued" {{ old('source')==='rescued' ? 'selected' : '' }}>Rescued</option>
                </select>
                <x-form-error name="source" />
              </div>
            </div>
          </div>

          <div class="flex justify-end pt-6 mt-6 border-t border-gray-200">
            <button type="submit"
              class="w-full sm:w-fit px-6 bg-orange-500 text-white text-sm font-medium rounded-lg py-2.5 hover:bg-yellow-400 hover:text-black transition duration-300 flex items-center justify-center shadow-md hover:shadow-lg">
              <i class="ph-fill ph-plus-circle mr-2"></i>Add Pet
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Edit Pet Modal -->
  <div id="editModal" class="fixed inset-0 px-1 flex items-center justify-center bg-black bg-opacity-50 z-50 {{ session('modal_open') === 'edit' ? '' : 'hidden' }}">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-5xl max-h-[70vh] overflow-hidden relative flex flex-col">
      <button id="closeEditModal" class="absolute top-3 right-3 text-gray-600 hover:text-black z-10">
        <i class="ph-bold ph-x text-xl"></i>
      </button>

      <div class="flex flex-col overflow-y-auto scrollbar-hidden p-2 flex-grow">
        <h2 class="text-xl font-semibold text-gray-800 flex items-center mb-6">
          <i class="ph-fill ph-pencil-simple mr-2 text-orange-500"></i>Edit Pet Profile
        </h2>

        @php $editPetData = session('edit_pet_data'); @endphp

        <form method="POST" id="editPetForm"
          action="{{ $editPetData ? '/admin/pet-profiles/' . $editPetData->id : '#' }}" enctype="multipart/form-data">
          @csrf
          @method('PATCH')
          <input type="hidden" name="id" id="editPetId" value="{{ $editPetData ? $editPetData->id : '' }}">

          <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Left: Image Upload Section -->
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Update Image</label>
                <input type="file" name="image" id="editImageInput"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100"
                  accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                <p class="text-xs text-gray-500 mt-1">Leave blank to keep current image. Max 5MB.</p>
                <x-form-error name="image" />
              </div>

              <div class="relative bg-gray-50 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center" style="min-height: 400px;">
                <p id="editImagePlaceholder" class="absolute text-gray-400 text-sm text-center px-4 {{ $editPetData && $editPetData->image_path ? 'hidden' : '' }}">
                  <i class="ph-fill ph-image text-4xl mb-2 block"></i>
                  Current pet image
                </p>
                <img id="editImagePreview"
                  src="{{ $editPetData && $editPetData->image_path ? asset('storage/' . $editPetData->image_path) : '' }}"
                  class="w-full h-full object-contain rounded-lg {{ $editPetData && $editPetData->image_path ? '' : 'hidden' }}" alt="Pet Image">
              </div>
            </div>

            <!-- Right: Form Fields Section -->
            <div class="space-y-4">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-600 mb-1">Pet Number <span class="text-red-500">*</span></label>
                  <input type="number" name="pet_number" id="editPetNumber"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                    value="{{ old('pet_number', $editPetData ? $editPetData->pet_number : '') }}" min="1" max="100" required>
                  <x-form-error name="pet_number" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-600 mb-1">Pet Name</label>
                  <input type="text" name="pet_name" id="editPetName"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                    placeholder="Optional" value="{{ old('pet_name', $editPetData ? $editPetData->pet_name : '') }}">
                  <x-form-error name="pet_name" />
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Species <span class="text-red-500">*</span></label>
                <select name="species" id="editSpecies"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" required>
                  <option value="feline" {{ old('species', $editPetData ? $editPetData->species : '') == 'feline' ? 'selected' : '' }}>Feline (Cat)</option>
                  <option value="canine" {{ old('species', $editPetData ? $editPetData->species : '') == 'canine' ? 'selected' : '' }}>Canine (Dog)</option>
                </select>
                <x-form-error name="species" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Breed</label>
                <input type="text" name="breed" id="editBreed" placeholder="Optional"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                  value="{{ old('breed', $editPetData ? $editPetData->breed : '') }}">
                <x-form-error name="breed" />
              </div>

              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-600 mb-1">Age <span class="text-red-500">*</span></label>
                  <input type="number" name="age" id="editAge" step="0.1" min="0.1" max="100"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
                    value="{{ old('age', $editPetData ? $editPetData->age : '') }}" required>
                  <x-form-error name="age" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-600 mb-1">Unit <span class="text-red-500">*</span></label>
                  <select name="age_unit" id="editAgeUnit"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" required>
                    <option value="months" {{ old('age_unit', $editPetData ? $editPetData->age_unit : '') == 'months' ? 'selected' : '' }}>Months</option>
                    <option value="years" {{ old('age_unit', $editPetData ? $editPetData->age_unit : '') == 'years' ? 'selected' : '' }}>Years</option>
                    <option value="weeks" {{ old('age_unit', $editPetData ? $editPetData->age_unit : '') == 'weeks' ? 'selected' : '' }}>Weeks</option>
                  </select>
                  <x-form-error name="age_unit" />
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Sex <span class="text-red-500">*</span></label>
                <select name="sex" id="editSex"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" required>
                  <option value="male" {{ old('sex', $editPetData ? $editPetData->sex : '') == 'male' ? 'selected' : '' }}>Male</option>
                  <option value="female" {{ old('sex', $editPetData ? $editPetData->sex : '') == 'female' ? 'selected' : '' }}>Female</option>
                </select>
                <x-form-error name="sex" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Reproductive Status <span class="text-red-500">*</span></label>
                <select name="reproductive_status" id="editReproStatus"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" required>
                  <option value="intact" {{ old('reproductive_status', $editPetData ? $editPetData->reproductive_status : '') == 'intact' ? 'selected' : '' }}>Intact</option>
                  <option value="neutered" {{ old('reproductive_status', $editPetData ? $editPetData->reproductive_status : '') == 'neutered' ? 'selected' : '' }}>Neutered/Spayed</option>
                </select>
                <x-form-error name="reproductive_status" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Color <span class="text-red-500">*</span></label>
                <select name="color" id="editColor"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" required>
                  @foreach (["black", "white", "gray", "brown", "orange", "brindle", "calico", "tabby", "bi-color", "tri-color", "others"] as $color)
                  <option value="{{ $color }}" {{ old('color', $editPetData ? $editPetData->color : '') == $color ? 'selected' : '' }}>{{ ucfirst($color) }}</option>
                  @endforeach
                </select>
                <x-form-error name="color" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Source <span class="text-red-500">*</span></label>
                <select name="source" id="editSource"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" required>
                  <option value="surrendered" {{ old('source', $editPetData ? $editPetData->source : '') == 'surrendered' ? 'selected' : '' }}>Surrendered</option>
                  <option value="rescued" {{ old('source', $editPetData ? $editPetData->source : '') == 'rescued' ? 'selected' : '' }}>Rescued</option>
                </select>
                <x-form-error name="source" />
              </div>
            </div>
          </div>

          <div class="flex justify-end pt-6 mt-6 border-t border-gray-200">
            <button type="submit"
              class="w-full sm:w-fit px-6 bg-orange-500 text-white text-sm font-medium rounded-lg py-2.5 hover:bg-yellow-400 hover:text-black transition duration-300 flex items-center justify-center shadow-md hover:shadow-lg">
              <i class="ph-fill ph-floppy-disk mr-2"></i>Save Changes
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Archive Modal -->
  <div id="archiveModal" class="fixed inset-0 px-1 flex items-center justify-center bg-black bg-opacity-50 z-50 {{ $errors->has('archive_reason') || $errors->has('archive_notes') ? '' : 'hidden' }}">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
      <button type="button" id="closeArchiveModal" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
        <i class="ph-fill ph-x text-xl"></i>
      </button>

      <h2 class="text-xl font-semibold text-gray-800 flex items-center">
        <i class="ph-fill ph-archive mr-2"></i>Archive Pet
      </h2>

      <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg mt-4">
        <div class="flex items-center">
          <div class="flex-shrink-0">
            <i class="ph-fill ph-warning text-yellow-500 text-xl"></i>
          </div>
          <div class="ml-3">
            <p class="text-sm text-yellow-700">
              You are about to archive Pet#<span id="archivePetIdText" class="font-semibold">{{ old('pet_number', session('archive_pet_number')) }}</span>.
              This action cannot be undone. This will also notify all users.
            </p>
          </div>
        </div>
      </div>

      <form id="archivePetForm" method="POST" action="{{ old('pet_id') ? url('/admin/pet-profiles/' . old('pet_id') . '/archive') : '' }}" class="mt-6">
        @csrf
        @method('PATCH')
        <input type="hidden" name="pet_id" id="archivePetId" value="{{ old('pet_id') }}">

        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-600 mb-1">Reason for Archiving <span class="text-red-500">*</span></label>
          <select name="archive_reason" id="archiveReason"
            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" required>
            <option value="" disabled>Select a reason</option>
            <option value="Pet has passed away" {{ old('archive_reason')=='Pet has passed away' ? 'selected' : '' }}>Pet has passed away</option>
            <option value="Other" {{ old('archive_reason')=='Other' ? 'selected' : '' }}>Other (please specify)</option>
          </select>
          <x-form-error name="archive_reason" />
        </div>

        <div class="mb-4" id="archiveNotesContainer" style="{{ old('archive_reason') == 'Other' ? '' : 'display: none;' }}">
          <textarea name="archive_notes" id="archiveNotes"
            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400"
            rows="3" placeholder="Specify the reason for archiving">{{ old('archive_notes') }}</textarea>
          <x-form-error name="archive_notes" />
        </div>

        <div class="flex justify-end space-x-3 mt-6">
          <button type="button" id="cancelArchive"
            class="px-4 py-2.5 border border-gray-300 text-sm font-medium rounded-lg hover:bg-gray-50 focus:ring-2 focus:ring-gray-300">
            Cancel
          </button>
          <button type="submit"
            class="px-4 py-2.5 bg-gray-600 text-white text-sm font-medium rounded-lg hover:bg-gray-500 focus:ring-2 focus:ring-red-300 flex items-center">
            <i class="ph-fill ph-archive mr-2"></i>Confirm Archive
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const petCards = document.querySelectorAll('.pet-card');
      const menuToggles = document.querySelectorAll('.menu-toggle');

      // Pet card image click handler
      petCards.forEach(card => {
        const image = card.querySelector('img');
        if (image) {
          image.addEventListener('click', function(e) {
            e.stopPropagation();
            
            // Close all menus first
            document.querySelectorAll('[id^="menu-"]').forEach(menu => {
              menu.classList.add('hidden');
            });
            
            const slidePanel = card.querySelector('.slide-panel');
            const isActive = slidePanel.classList.contains('translate-y-0');

            petCards.forEach(otherCard => {
              if (otherCard !== card) {
                const otherPanel = otherCard.querySelector('.slide-panel');
                otherPanel.classList.remove('translate-y-0');
                otherPanel.classList.add('translate-y-full');
                otherCard.classList.remove('shadow-md');
              }
            });

            if (isActive) {
              slidePanel.classList.remove('translate-y-0');
              slidePanel.classList.add('translate-y-full');
              card.classList.remove('shadow-md');
            } else {
              slidePanel.classList.remove('translate-y-full');
              slidePanel.classList.add('translate-y-0');
              card.classList.add('shadow-md');
            }
          });
        }
      });

      // Prevent slide panel clicks from bubbling
      petCards.forEach(card => {
        const slidePanel = card.querySelector('.slide-panel');
        if (slidePanel) {
          slidePanel.addEventListener('click', function(e) {
            e.stopPropagation();
          });
        }
      });

      // Menu toggle handlers
      menuToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          e.stopImmediatePropagation();
          
          const menuId = this.getAttribute('data-menu-id');
          const menu = document.getElementById(menuId);
          
          // Close all other menus
          document.querySelectorAll('[id^="menu-"]').forEach(otherMenu => {
            if (otherMenu !== menu) {
              otherMenu.classList.add('hidden');
            }
          });
          
          // Toggle current menu
          menu.classList.toggle('hidden');
          
          return false;
        });
      });

      // Close menus on outside click
      document.addEventListener('click', function(e) {
        if (!e.target.closest('.menu-toggle') && !e.target.closest('[id^="menu-"]')) {
          document.querySelectorAll('[id^="menu-"]').forEach(menu => {
            menu.classList.add('hidden');
          });
        }
      });

      // Close all panels on outside click
      document.addEventListener('click', function(e) {
        if (!e.target.closest('.pet-card')) {
          // Close all menus
          document.querySelectorAll('[id^="menu-"]').forEach(menu => {
            menu.classList.add('hidden');
          });
          
          // Close all panels
          petCards.forEach(card => {
            const panel = card.querySelector('.slide-panel');
            panel.classList.remove('translate-y-0');
            panel.classList.add('translate-y-full');
            card.classList.remove('shadow-md');
          });
        }
      });

      // Archive modal handlers
      document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function() {
          const petId = this.getAttribute('data-id');
          const petNumber = this.getAttribute('data-number');
          const form = document.getElementById('archivePetForm');
          form.action = `/admin/pet-profiles/${petId}/archive`;
          document.getElementById('archivePetId').value = petId;
          document.getElementById('archivePetIdText').textContent = petNumber;
          document.getElementById('archiveModal').classList.remove('hidden');
        });
      });

      document.getElementById('closeArchiveModal').addEventListener('click', () => {
        document.getElementById('archiveModal').classList.add('hidden');
      });

      document.getElementById('cancelArchive').addEventListener('click', () => {
        document.getElementById('archiveModal').classList.add('hidden');
      });

      document.getElementById('archiveReason').addEventListener('change', function() {
        const notesContainer = document.getElementById('archiveNotesContainer');
        notesContainer.style.display = this.value === 'Other' ? 'block' : 'none';
      });

      // Add modal handlers
      const openModalBtn = document.getElementById('openModal');
      const modal = document.getElementById('modal');
      const closeModalBtn = document.getElementById('closeModal');

      if (openModalBtn) openModalBtn.addEventListener('click', () => modal.classList.remove('hidden'));
      if (closeModalBtn) closeModalBtn.addEventListener('click', () => modal.classList.add('hidden'));

      // Edit modal handlers
      const editModal = document.getElementById('editModal');
      const closeEditModalBtn = document.getElementById('closeEditModal');

      document.querySelectorAll('.edit-btn').forEach(button => {
        button.addEventListener('click', function() {
          const data = {
            id: this.getAttribute('data-id'),
            number: this.getAttribute('data-number'),
            name: this.getAttribute('data-name'),
            species: this.getAttribute('data-species'),
            breed: this.getAttribute('data-breed'),
            age: this.getAttribute('data-age'),
            ageUnit: this.getAttribute('data-age-unit'),
            sex: this.getAttribute('data-sex'),
            reproStatus: this.getAttribute('data-repro-status'),
            color: this.getAttribute('data-color'),
            source: this.getAttribute('data-source'),
            image: this.getAttribute('data-image')
          };

          document.getElementById('editPetId').value = data.id;
          document.getElementById('editPetNumber').value = data.number;
          document.getElementById('editPetName').value = data.name;
          document.getElementById('editSpecies').value = data.species;
          document.getElementById('editBreed').value = data.breed || '';
          document.getElementById('editAge').value = data.age;
          document.getElementById('editAgeUnit').value = data.ageUnit;
          document.getElementById('editSex').value = data.sex;
          document.getElementById('editReproStatus').value = data.reproStatus;
          document.getElementById('editColor').value = data.color;
          document.getElementById('editSource').value = data.source;
          document.getElementById('editPetForm').action = `/admin/pet-profiles/${data.id}`;

          if (data.image) {
            document.getElementById('editImagePreview').src = data.image;
            document.getElementById('editImagePreview').classList.remove('hidden');
          }

          editModal.classList.remove('hidden');
        });
      });

      if (closeEditModalBtn) closeEditModalBtn.addEventListener('click', () => editModal.classList.add('hidden'));

      // Image preview handlers
      const imageInput = document.getElementById('imageInput');
      const imagePreview = document.getElementById('imagePreview');
      const imagePlaceholder = document.getElementById('imagePlaceholder');

      if (imageInput) {
        imageInput.addEventListener('change', function() {
          const file = this.files[0];
          if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
              imagePreview.src = e.target.result;
              imagePreview.classList.remove('hidden');
              imagePlaceholder.style.display = 'none';
            };
            reader.readAsDataURL(file);
          }
        });
      }

      const editImageInput = document.getElementById('editImageInput');
      const editImagePreview = document.getElementById('editImagePreview');

      if (editImageInput) {
        editImageInput.addEventListener('change', function() {
          const file = this.files[0];
          if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
              editImagePreview.src = e.target.result;
              editImagePreview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
          }
        });
      }
    });

    function changeText(element) {
      const description = element.getAttribute('data-description');
      const originalText = element.textContent;
      element.textContent = description;
      setTimeout(() => {
        element.textContent = originalText;
      }, 1500);
    }

    class ImageCompressor {
      constructor(options = {}) {
        this.maxFileSize = options.maxFileSize || 15 * 1024 * 1024; // 15MB
        this.targetSize = options.targetSize || 200 * 1024; // 200KB
        this.maxWidth = options.maxWidth || 1200;
        this.maxHeight = options.maxHeight || 1200;
        this.initialQuality = options.initialQuality || 0.85;
        this.minQuality = options.minQuality || 0.1;
      }

      /**
      * Validate file size before processing
      */
      validateFileSize(file) {
        if (file.size > this.maxFileSize) {
          throw new Error(
            `File "${file.name}" is too large (${this.formatFileSize(file.size)}). Maximum allowed size is ${this.formatFileSize(this.maxFileSize)}.`
          );
        }
        return true;
      }

      /**
      * Validate file type
      */
      validateFileType(file) {
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
        if (!validTypes.includes(file.type)) {
          throw new Error(`File "${file.name}" has an invalid type. Only JPEG, PNG, GIF, WebP, and SVG are allowed.`);
        }
        return true;
      }

      /**
      * Compress a single image file
      */
      async compressImage(file) {
        try {
          // Validate file
          this.validateFileSize(file);
          this.validateFileType(file);

          // Skip compression for SVG files
          if (file.type === 'image/svg+xml') {
            return file;
          }

          // Load image
          const img = await this.loadImage(file);
          
          // Calculate new dimensions
          const dimensions = this.calculateDimensions(img.width, img.height);
          
          // Compress image
          const compressedBlob = await this.compressToTarget(img, dimensions, file.type);
          
          // Create new file from blob
          const compressedFile = new File(
            [compressedBlob],
            file.name.replace(/\.[^/.]+$/, '.webp'), // Change extension to webp
            { type: 'image/webp' }
          );

          return compressedFile;
        } catch (error) {
          throw error;
        }
      }

      /**
      * Load image from file
      */
      loadImage(file) {
        return new Promise((resolve, reject) => {
          const reader = new FileReader();
          reader.onload = (e) => {
            const img = new Image();
            img.onload = () => resolve(img);
            img.onerror = () => reject(new Error('Failed to load image'));
            img.src = e.target.result;
          };
          reader.onerror = () => reject(new Error('Failed to read file'));
          reader.readAsDataURL(file);
        });
      }

      /**
      * Calculate new dimensions maintaining aspect ratio
      */
      calculateDimensions(width, height) {
        let newWidth = width;
        let newHeight = height;

        if (width > this.maxWidth || height > this.maxHeight) {
          const aspectRatio = width / height;
          
          if (width > height) {
            newWidth = this.maxWidth;
            newHeight = this.maxWidth / aspectRatio;
          } else {
            newHeight = this.maxHeight;
            newWidth = this.maxHeight * aspectRatio;
          }
        }

        return { width: Math.round(newWidth), height: Math.round(newHeight) };
      }

      /**
      * Compress image to target size using binary search
      */
      async compressToTarget(img, dimensions, originalType) {
        const canvas = document.createElement('canvas');
        canvas.width = dimensions.width;
        canvas.height = dimensions.height;
        
        const ctx = canvas.getContext('2d');
        ctx.drawImage(img, 0, 0, dimensions.width, dimensions.height);

        let quality = this.initialQuality;
        let blob = await this.canvasToBlob(canvas, quality);

        // If already under target, return
        if (blob.size <= this.targetSize) {
          return blob;
        }

        // Binary search for optimal quality
        let minQ = this.minQuality;
        let maxQ = quality;
        let iterations = 0;
        const maxIterations = 10;

        while (iterations < maxIterations && Math.abs(blob.size - this.targetSize) > this.targetSize * 0.1) {
          quality = (minQ + maxQ) / 2;
          blob = await this.canvasToBlob(canvas, quality);

          if (blob.size > this.targetSize) {
            maxQ = quality;
          } else {
            minQ = quality;
          }

          iterations++;
        }

        return blob;
      }

      /**
      * Convert canvas to blob
      */
      canvasToBlob(canvas, quality) {
        return new Promise((resolve) => {
          canvas.toBlob(
            (blob) => resolve(blob),
            'image/webp',
            quality
          );
        });
      }

      /**
      * Format file size for display
      */
      formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round((bytes / Math.pow(k, i)) * 100) / 100 + ' ' + sizes[i];
      }

      /**
      * Compress multiple files
      */
      async compressFiles(files) {
        const results = [];
        const errors = [];

        for (let i = 0; i < files.length; i++) {
          try {
            const compressed = await this.compressImage(files[i]);
            results.push({
              original: files[i],
              compressed: compressed,
              originalSize: files[i].size,
              compressedSize: compressed.size,
              reduction: ((1 - compressed.size / files[i].size) * 100).toFixed(1)
            });
          } catch (error) {
            errors.push({
              file: files[i],
              error: error.message
            });
          }
        }

        return { results, errors };
      }
    }

    function initImageCompression() {
      const compressor = new ImageCompressor({
        maxFileSize: 15 * 1024 * 1024, // 15MB
        targetSize: 200 * 1024, // 200KB
        maxWidth: 1200,
        maxHeight: 1200
      });

      // Find all file inputs that need compression
      const fileInputs = document.querySelectorAll('input[type="file"][accept*="image"]');

      fileInputs.forEach(input => {
        // Store original files for reference
        let originalFiles = null;
        let compressedFiles = null;

        // Create a hidden container for compression status
        const statusDiv = document.createElement('div');
        statusDiv.className = 'compression-status mt-2 text-sm';
        statusDiv.style.display = 'none';
        input.parentElement.appendChild(statusDiv);

        input.addEventListener('change', async function(e) {
          const files = Array.from(e.target.files);
          
          if (files.length === 0) {
            statusDiv.style.display = 'none';
            return;
          }

          // Show loading state
          statusDiv.style.display = 'block';
          statusDiv.innerHTML = '<p class="text-blue-600">⏳ Compressing images...</p>';

          try {
            // Compress files
            const { results, errors } = await compressor.compressFiles(files);

            // Show errors if any
            if (errors.length > 0) {
              const errorMessages = errors.map(e => `❌ ${e.error}`).join('<br>');
              statusDiv.innerHTML = `<div class="text-red-600">${errorMessages}</div>`;
              
              // Clear input
              e.target.value = '';
              return;
            }

            // Create DataTransfer to update file input
            const dataTransfer = new DataTransfer();
            results.forEach(result => {
              dataTransfer.items.add(result.compressed);
            });

            // Update input files
            e.target.files = dataTransfer.files;
            compressedFiles = dataTransfer.files;

            // Show success message with compression stats
            const totalOriginal = results.reduce((sum, r) => sum + r.originalSize, 0);
            const totalCompressed = results.reduce((sum, r) => sum + r.compressedSize, 0);
            const avgReduction = ((1 - totalCompressed / totalOriginal) * 100).toFixed(1);

            statusDiv.innerHTML = `
              <div class="text-green-600">
                ✓ ${results.length} image(s) compressed successfully<br>
              </div>
            `;

          } catch (error) {
            statusDiv.innerHTML = `<p class="text-red-600">❌ ${error.message}</p>`;
            e.target.value = '';
          }
        });
      });
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initImageCompression);
    } else {
      initImageCompression();
    }

    // Export for use in modules
    if (typeof module !== 'undefined' && module.exports) {
      module.exports = { ImageCompressor, initImageCompression };
    }
  </script>
</x-admin-layout>