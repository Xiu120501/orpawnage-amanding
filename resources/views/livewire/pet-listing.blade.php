<div>
  <!-- Header Section -->
  <div class="text-black flex flex-col items-center mb-6 gap-4" id="pets">
    <div class="flex flex-col sm:flex-row justify-between items-center w-full gap-4">
      <!-- Mobile Filter Toggle -->
      <button onclick="toggleMobileFilters()" 
        class="lg:hidden flex items-center gap-2 px-4 py-2.5 bg-orange-500 text-white rounded-lg text-sm font-semibold">
        <i class="ph-fill ph-faders"></i>
        Filters
      </button>
    </div>

    <!-- SEARCH BAR -->
    <div class="w-full">
      <form class="w-full" onsubmit="event.preventDefault();">
        <label for="search" class="mb-2 text-sm font-medium text-gray-900 sr-only">Search</label>
        <div class="relative">
          <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
            <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
              viewBox="0 0 20 20">
              <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
            </svg>
          </div>
          <input wire:model.live.debounce.300ms="search" type="search" id="search"
            class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-orange-500 focus:border-orange-500"
            placeholder="Search by name, species, color, breed..." />
        </div>
      </form>
    </div>
  </div>

  <!-- FEATURED PETS SPOTLIGHT SECTION -->
  @if($featuredPets->count() > 0)
  <div class="mb-8 bg-gradient-to-br from-rose-50 via-orange-50 to-amber-50 rounded-2xl border-2 border-orange-200 overflow-hidden shadow-lg">
    <div class="p-6">
      <!-- Header -->
      <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
          <div class="w-12 h-12 bg-rose-500 rounded-full flex items-center justify-center animate-pulse">
            <i class="ph-fill ph-heart text-white text-2xl"></i>
          </div>
          <div>
            <h3 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
              Meet Our Featured Friends
              <span class="text-sm font-normal text-gray-600 bg-white px-3 py-1 rounded-full">{{ $featuredPets->count() }} pets need you</span>
            </h3>
            <p class="text-sm text-gray-600">These special pets need extra love and attention</p>
          </div>
        </div>
      </div>

      <!-- Info Banner -->
      <div class="mb-6 p-4 bg-white/80 backdrop-blur-sm border border-orange-200 rounded-xl">
        <div class="flex items-start gap-3">
          <div class="flex-shrink-0 w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
            <i class="ph-fill ph-info text-amber-600 text-xl"></i>
          </div>
          <div class="flex-1">
            <h4 class="font-semibold text-gray-900 mb-1">Why are these pets featured?</h4>
            <p class="text-sm text-gray-700">
              These wonderful companions have been waiting longer or may be overlooked due to age, appearance, or personality. 
              <span class="font-medium text-orange-600">They deserve a loving home just as much as any other pet!</span>
            </p>
          </div>
        </div>
      </div>

      <!-- Featured Pets Carousel -->
      <div class="relative">
        <div class="overflow-x-auto pb-4 scrollbar-thin scrollbar-thumb-orange-300 scrollbar-track-orange-100">
          <div class="flex gap-4 min-w-max px-1">
            @foreach($featuredPets as $featured)
            <div class="w-72 flex-shrink-0 bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-orange-400 group">
              <!-- Image -->
              <div class="relative h-64 overflow-hidden">
                <img src="{{ asset('storage/' . ($featured->pet->image_path ?? 'pet-images/catdog.svg')) }}" 
                     alt="{{ $featured->pet->pet_name }}"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                
                <!-- Floating Badge -->
                <div class="absolute top-3 left-3">
                  <div class="bg-rose-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg flex items-center gap-1.5 animate-bounce">
                    <i class="ph-fill ph-star"></i>
                    <span>Featured</span>
                  </div>
                </div>

                <!-- Time Badge -->
                <div class="absolute top-3 right-3">
                  <span class="bg-black/70 backdrop-blur-sm text-white text-xs px-2 py-1 rounded-full flex items-center gap-1">
                    <i class="ph-fill ph-clock"></i>
                    {{ \Carbon\Carbon::parse($featured->pet->created_at)->diffForHumans(null, true, true) }}
                  </span>
                </div>

                <!-- Gradient Overlay -->
                <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-black/60 to-transparent"></div>
              </div>

              <!-- Content -->
              <div class="p-4">
                <!-- Name & ID -->
                <div class="flex items-center justify-between mb-3">
                  <h4 class="text-lg font-bold text-gray-900 truncate">
                    {{ strtolower($featured->pet->pet_name) !== 'n/a' ? ucwords($featured->pet->pet_name) : 'Unnamed' }}
                  </h4>
                  <span class="bg-yellow-400 text-black text-xs font-bold px-2 py-1 rounded">
                    {{ $featured->pet->species == 'feline' ? 'Cat' : 'Dog' }}#{{ $featured->pet->pet_number }}
                  </span>
                </div>

                <!-- Quick Info -->
                <div class="flex flex-wrap gap-2 mb-4">
                  <span class="text-xs px-2 py-1 bg-blue-100 text-blue-800 rounded-full">
                    {{ $featured->pet->formatted_age }} {{ $featured->pet->formatted_age == 1 ? Str::singular($featured->pet->age_unit) : Str::plural($featured->pet->age_unit) }}
                  </span>
                  <span class="text-xs px-2 py-1 {{ $featured->pet->sex == 'male' ? 'bg-blue-100 text-blue-800' : 'bg-pink-100 text-pink-800' }} rounded-full">
                    {{ ucfirst($featured->pet->sex) }}
                  </span>
                  <span class="text-xs px-2 py-1 bg-green-100 text-green-800 rounded-full">
                    {{ ucfirst($featured->pet->color) }}
                  </span>
                </div>

                <!-- CTA Button -->
                <a href="/services/{{ $featured->pet->slug }}/adoption-form" 
                   class="block w-full text-center px-4 py-3 bg-orange-500 hover:bg-orange-600 hover:bg-orange-600 text-white font-semibold rounded-lg transition-all shadow-md hover:shadow-lg">
                  <i class="ph-fill ph-heart mr-2"></i>Give Me a Chance
                </a>
              </div>
            </div>
            @endforeach
          </div>
        </div>

        <!-- Scroll Hint (mobile only) -->
        <div class="lg:hidden text-center mt-2">
          <p class="text-xs text-gray-500 flex items-center justify-center gap-1">
            <i class="ph-fill ph-swipe-right"></i>
            Swipe to see more featured pets
          </p>
        </div>
      </div>
    </div>
  </div>
  @endif

  <div class="flex gap-6">
    <!-- LEFT SIDEBAR FILTERS -->
    <aside wire:ignore id="filterSidebar" class="fixed lg:static inset-0 z-50 lg:z-0 w-full lg:w-52 bg-white lg:bg-transparent -translate-x-full lg:translate-x-0 transition-transform duration-300">
      <!-- Mobile Overlay -->
      <div onclick="toggleMobileFilters()" class="lg:hidden absolute inset-0 bg-black/50 -z-10"></div>
      
      <!-- Filter Panel -->
      <div class="h-full lg:h-auto overflow-y-auto bg-white p-6 lg:bg-gray-50 lg:border lg:border-gray-200 lg:rounded-xl lg:p-5 lg:sticky lg:top-4">
        <!-- Mobile Header -->
        <div class="lg:hidden flex justify-between items-center mb-6">
          <h3 class="text-xl font-bold text-gray-900">Filters</h3>
          <button onclick="toggleMobileFilters()" class="text-gray-500 hover:text-gray-700">
            <i class="ph-fill ph-x text-2xl"></i>
          </button>
        </div>

        <div class="space-y-6">
           <!-- Sort By -->
          <div class="filter-group">
            <label class="block text-sm font-semibold text-gray-900 mb-3">Sort By</label>
            <select wire:model.live="sort_by"
              class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg px-3 py-2.5 focus:ring-orange-500 focus:border-orange-500">
              <option value="">Default</option>
              <option value="latest">Newest Arrivals</option>
              <option value="oldest">Oldest Arrivals</option>
              <option value="youngest">Youngest First</option>
              <option value="oldest_age">Oldest First</option>
            </select>
          </div>
          
          <!-- Species Filter -->
          <div class="filter-group">
            <label class="block text-sm font-semibold text-gray-900 mb-3">Species</label>
            <div class="space-y-2">
              <label class="flex items-center cursor-pointer group">
                <input type="radio" wire:model.live="species" value="" name="species" class="w-4 h-4 text-orange-500 bg-white border-gray-300 focus:ring-orange-500 focus:ring-2">
                <span class="ml-3 text-sm text-gray-700 group-hover:text-gray-900">All Species</span>
              </label>
              <label class="flex items-center cursor-pointer group">
                <input type="radio" wire:model.live="species" value="feline" name="species" class="w-4 h-4 text-orange-500 bg-white border-gray-300 focus:ring-orange-500 focus:ring-2">
                <span class="ml-3 text-sm text-gray-700 group-hover:text-gray-900">Cats</span>
              </label>
              <label class="flex items-center cursor-pointer group">
                <input type="radio" wire:model.live="species" value="canine" name="species" class="w-4 h-4 text-orange-500 bg-white border-gray-300 focus:ring-orange-500 focus:ring-2">
                <span class="ml-3 text-sm text-gray-700 group-hover:text-gray-900">Dogs</span>
              </label>
            </div>
          </div>

          <hr class="border-gray-200">

          <!-- Gender Filter -->
          <div class="filter-group">
            <label class="block text-sm font-semibold text-gray-900 mb-3">Gender</label>
            <div class="space-y-2">
              <label class="flex items-center cursor-pointer group">
                <input type="radio" wire:model.live="sex" value="" name="sex" class="w-4 h-4 text-orange-500 bg-white border-gray-300 focus:ring-orange-500 focus:ring-2">
                <span class="ml-3 text-sm text-gray-700 group-hover:text-gray-900">All Genders</span>
              </label>
              <label class="flex items-center cursor-pointer group">
                <input type="radio" wire:model.live="sex" value="male" name="sex" class="w-4 h-4 text-orange-500 bg-white border-gray-300 focus:ring-orange-500 focus:ring-2">
                <span class="ml-3 text-sm text-gray-700 group-hover:text-gray-900">Male</span>
              </label>
              <label class="flex items-center cursor-pointer group">
                <input type="radio" wire:model.live="sex" value="female" name="sex" class="w-4 h-4 text-orange-500 bg-white border-gray-300 focus:ring-orange-500 focus:ring-2">
                <span class="ml-3 text-sm text-gray-700 group-hover:text-gray-900">Female</span>
              </label>
            </div>
          </div>

          <hr class="border-gray-200">

          <!-- Reproductive Status Filter -->
          <div class="filter-group">
            <label class="block text-sm font-semibold text-gray-900 mb-3">Reproductive Status</label>
            <div class="space-y-2">
              <label class="flex items-center cursor-pointer group">
                <input type="radio" wire:model.live="reproductive_status" value="" name="reproductive_status" class="w-4 h-4 text-orange-500 bg-white border-gray-300 focus:ring-orange-500 focus:ring-2">
                <span class="ml-3 text-sm text-gray-700 group-hover:text-gray-900">All</span>
              </label>
              <label class="flex items-center cursor-pointer group">
                <input type="radio" wire:model.live="reproductive_status" value="intact" name="reproductive_status" class="w-4 h-4 text-orange-500 bg-white border-gray-300 focus:ring-orange-500 focus:ring-2">
                <span class="ml-3 text-sm text-gray-700 group-hover:text-gray-900">Intact</span>
              </label>
              <label class="flex items-center cursor-pointer group">
                <input type="radio" wire:model.live="reproductive_status" value="neutered" name="reproductive_status" class="w-4 h-4 text-orange-500 bg-white border-gray-300 focus:ring-orange-500 focus:ring-2">
                <span class="ml-3 text-sm text-gray-700 group-hover:text-gray-900">Neutered</span>
              </label>
            </div>
          </div>

          <hr class="border-gray-200">

          <!-- Color Filter -->
          <div class="filter-group">
            <label class="block text-sm font-semibold text-gray-900 mb-3">Color</label>
            <div class="grid grid-cols-2 gap-2">
              <label class="flex items-center justify-center cursor-pointer p-2 rounded-lg border-2 border-transparent hover:border-orange-200 hover:bg-orange-50 transition has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50">
                <input type="radio" wire:model.live="color" value="" name="color" class="sr-only">
                <span class="text-xs font-medium text-gray-700">All</span>
              </label>
              <label class="flex items-center justify-center cursor-pointer p-2 rounded-lg border-2 border-transparent hover:border-orange-200 hover:bg-orange-50 transition has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50">
                <input type="radio" wire:model.live="color" value="black" name="color" class="sr-only">
                <span class="text-xs font-medium text-gray-700">Black</span>
              </label>
              <label class="flex items-center justify-center cursor-pointer p-2 rounded-lg border-2 border-transparent hover:border-orange-200 hover:bg-orange-50 transition has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50">
                <input type="radio" wire:model.live="color" value="white" name="color" class="sr-only">
                <span class="text-xs font-medium text-gray-700">White</span>
              </label>
              <label class="flex items-center justify-center cursor-pointer p-2 rounded-lg border-2 border-transparent hover:border-orange-200 hover:bg-orange-50 transition has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50">
                <input type="radio" wire:model.live="color" value="gray" name="color" class="sr-only">
                <span class="text-xs font-medium text-gray-700">Gray</span>
              </label>
              <label class="flex items-center justify-center cursor-pointer p-2 rounded-lg border-2 border-transparent hover:border-orange-200 hover:bg-orange-50 transition has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50">
                <input type="radio" wire:model.live="color" value="brown" name="color" class="sr-only">
                <span class="text-xs font-medium text-gray-700">Brown</span>
              </label>
              <label class="flex items-center justify-center cursor-pointer p-2 rounded-lg border-2 border-transparent hover:border-orange-200 hover:bg-orange-50 transition has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50">
                <input type="radio" wire:model.live="color" value="brindle" name="color" class="sr-only">
                <span class="text-xs font-medium text-gray-700">Brindle</span>
              </label>
              <label class="flex items-center justify-center cursor-pointer p-2 rounded-lg border-2 border-transparent hover:border-orange-200 hover:bg-orange-50 transition has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50">
                <input type="radio" wire:model.live="color" value="orange" name="color" class="sr-only">
                <span class="text-xs font-medium text-gray-700">Orange</span>
              </label>
              <label class="flex items-center justify-center cursor-pointer p-2 rounded-lg border-2 border-transparent hover:border-orange-200 hover:bg-orange-50 transition has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50">
                <input type="radio" wire:model.live="color" value="calico" name="color" class="sr-only">
                <span class="text-xs font-medium text-gray-700">Calico</span>
              </label>
              <label class="flex items-center justify-center cursor-pointer p-2 rounded-lg border-2 border-transparent hover:border-orange-200 hover:bg-orange-50 transition has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50">
                <input type="radio" wire:model.live="color" value="tabby" name="color" class="sr-only">
                <span class="text-xs font-medium text-gray-700">Tabby</span>
              </label>
              <label class="flex items-center justify-center cursor-pointer p-2 rounded-lg border-2 border-transparent hover:border-orange-200 hover:bg-orange-50 transition has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50">
                <input type="radio" wire:model.live="color" value="bi-color" name="color" class="sr-only">
                <span class="text-xs font-medium text-gray-700">Bi-Color</span>
              </label>
              <label class="flex items-center justify-center cursor-pointer p-2 rounded-lg border-2 border-transparent hover:border-orange-200 hover:bg-orange-50 transition has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50">
                <input type="radio" wire:model.live="color" value="tri-color" name="color" class="sr-only">
                <span class="text-xs font-medium text-gray-700">Tri-Color</span>
              </label>
              <label class="flex items-center justify-center cursor-pointer p-2 rounded-lg border-2 border-transparent hover:border-orange-200 hover:bg-orange-50 transition has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50">
                <input type="radio" wire:model.live="color" value="others" name="color" class="sr-only">
                <span class="text-xs font-medium text-gray-700">Others</span>
              </label>
            </div>
          </div>

          <hr class="border-gray-200">

          <!-- Source Filter -->
          <div class="filter-group">
            <label class="block text-sm font-semibold text-gray-900 mb-3">Source</label>
            <div class="space-y-2">
              <label class="flex items-center cursor-pointer group">
                <input type="radio" wire:model.live="source" value="" name="source" class="w-4 h-4 text-orange-500 bg-white border-gray-300 focus:ring-orange-500 focus:ring-2">
                <span class="ml-3 text-sm text-gray-700 group-hover:text-gray-900">All Sources</span>
              </label>
              <label class="flex items-center cursor-pointer group">
                <input type="radio" wire:model.live="source" value="surrendered" name="source" class="w-4 h-4 text-orange-500 bg-white border-gray-300 focus:ring-orange-500 focus:ring-2">
                <span class="ml-3 text-sm text-gray-700 group-hover:text-gray-900">Surrendered</span>
              </label>
              <label class="flex items-center cursor-pointer group">
                <input type="radio" wire:model.live="source" value="rescued" name="source" class="w-4 h-4 text-orange-500 bg-white border-gray-300 focus:ring-orange-500 focus:ring-2">
                <span class="ml-3 text-sm text-gray-700 group-hover:text-gray-900">Rescued</span>
              </label>
            </div>
          </div>

          <hr class="border-gray-200">

          <!-- Reset Button -->
          <button wire:click="resetFilters"
            class="w-full bg-gray-800 hover:bg-gray-900 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition">
            Reset All Filters
          </button>
        </div>
      </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1 min-w-0">
      <!-- All Pets Section Header -->
      <div class="mb-4">
        <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
          <i class="ph-fill ph-paw-print text-orange-500"></i>
          All Available Pets
        </h3>
        <p class="text-sm text-gray-600 mt-1">Browse all pets available for adoption</p>
      </div>

      <!-- Pagination -->
      <div class="mb-3">
        {{ $pets->appends(request()->except('page'))->links() }}
      </div>

      <!-- Pet Cards Grid Container with polling -->
      <div wire:poll.5s>
        @if ($pets->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4">
          @foreach ($pets as $pet)
          @include('partials.pet-card', ['pet' => $pet])
          @endforeach
        </div>
        @else
        <!-- No Pets Found Message -->
        <div class="text-center text-black mt-10">
          <p class="text-lg font-semibold">
            No pets found matching your filters.
          </p>
          <p class="text-xl">Try adjusting your search criteria.</p>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>

<script>
  function toggleMobileFilters() {
    const sidebar = document.getElementById('filterSidebar');
    sidebar.classList.toggle('-translate-x-full');
  }
</script>

