<div
  class="relative bg-white w-full mx-auto rounded-xl shadow-sm overflow-hidden group hover:shadow-md transition-all duration-200 border border-gray-200"
  wire:poll.1s>

  <!-- Mobile: Link to view page -->
  <a href="/services/{{ $pet->slug }}/adoption-form" class="block relative md:hidden">
    <img src="{{ asset('storage/' . ($pet->image_path ?? 'pet-images/catdog.svg')) }}" alt="Pet Image"
      class="h-48 w-full object-cover {{ $pet->archived_at ? 'grayscale opacity-60' : '' }}" />
    @if($pet->is_hidden)
    <div class="absolute top-2 left-2">
        <span class="bg-gray-600 text-white text-[10px] font-bold px-2 py-1 rounded">Hidden</span>
    </div>
    @elseif($pet->archived_at && $pet->archive_reason === 'Pet has passed away')
    <div class="absolute top-2 left-2">
      <span class="bg-gray-600 text-white text-[10px] font-bold px-2 py-1 rounded">Deceased</span>
    </div>
    @elseif($pet->archived_at)
    <div class="absolute top-2 left-2">
      <span class="bg-gray-600 text-white text-[10px] font-bold px-2 py-1 rounded">Archived</span>
    </div>
    @else
    <div class="absolute top-2 left-2">
      <span class="bg-rose-600 text-white text-[10px] font-bold px-2 py-1 rounded">Pick me!</span>
    </div>
    @endif
    <div class="absolute top-2 right-2">
      <span class="bg-black/60 text-white text-[10px] px-2 py-1 rounded flex items-center">
        <i class="ph-fill ph-clock mr-1"></i>
        {{ \Carbon\Carbon::parse($pet->created_at)->diffForHumans(['short' => true]) }}
      </span>
    </div>
  </a>

  <!-- Desktop: Image with click handler for slide-up -->
  <div class="hidden md:block relative cursor-pointer" onclick="toggleSlideUp(this.closest('.group'))">
    <img src="{{ asset('storage/' . ($pet->image_path ?? 'pet-images/catdog.svg')) }}" alt="Pet Image"
      class="h-64 w-full object-cover group-hover:brightness-95 transition-all duration-300 {{ $pet->archived_at ? 'grayscale opacity-60' : '' }}" />
    @if($pet->archived_at && $pet->archive_reason === 'Pet has passed away')
    <div class="absolute top-2 left-2">
      <span class="bg-gray-600 text-white text-[10px] font-bold px-2 py-1 rounded">Deceased</span>
    </div>
    @elseif($pet->archived_at)
    <div class="absolute top-2 left-2">
      <span class="bg-gray-600 text-white text-[10px] font-bold px-2 py-1 rounded">Archived</span>
    </div>
    @else
    <div class="absolute top-2 left-2">
      <span class="bg-rose-600 text-white text-[10px] font-bold px-2 py-1 rounded">Pick me!</span>
    </div>
    @endif
    <div class="absolute top-2 right-2">
      <span class="bg-black/60 text-white text-[10px] px-2 py-1 rounded flex items-center">
        <i class="ph-fill ph-clock mr-1"></i>
        {{ \Carbon\Carbon::parse($pet->created_at)->diffForHumans() }}
      </span>
    </div>
  </div>

  <!-- Slide-Up Panel with Blur (Desktop only) -->
  <div
    class="slide-up-panel hidden md:block absolute bottom-0 left-0 w-full bg-white/70 backdrop-blur-md text-gray-900 p-4 translate-y-full transition-all duration-300 ease-in-out">

    <!-- Name & ID -->
    <div class="flex justify-between items-center mb-3">
      <h3 class="text-lg font-bold text-black">
        {{ strtolower($pet->pet_name) !== 'n/a' ? ucwords($pet->pet_name) : 'Unnamed' }}
      </h3>
      <span class="bg-yellow-400 text-xs text-black py-1 px-2 rounded font-bold">
        {{ $pet->species == 'feline' ? 'Cat' : 'Dog' }}#{{ $pet->pet_number }}
      </span>
    </div>

    <!-- Simplified Badges: Sex and Age only -->
    <div class="flex flex-wrap gap-2 mb-4">
      <span class="bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full border border-blue-200">
        {{ $pet->formatted_age }} {{ $pet->formatted_age == 1 ? Str::singular($pet->age_unit) :
        Str::plural($pet->age_unit) }} old
      </span>
      <span
        class="{{ $pet->sex == 'male' ? 'bg-blue-100 text-blue-800 border-blue-200' : 'bg-pink-100 text-pink-800 border-pink-200' }} text-xs px-3 py-1 rounded-full border">
        {{ ucfirst($pet->sex) }}
      </span>
    </div>

    <!-- View Button -->
    <div class="flex justify-center">
      <a href="/services/{{ $pet->slug }}/adoption-form" onclick="event.stopPropagation()"
        class="inline-flex w-full justify-center items-center px-4 py-2 text-sm font-semibold text-white bg-orange-500 rounded-lg hover:bg-orange-600 transition">
        <i class="ph-fill ph-paw-print mr-2"></i>Adopt Me
      </a>
    </div>
  </div>
</div>

<script>
  function toggleSlideUp(card) {
  const panel = card.querySelector('.slide-up-panel');
  const isOpen = !panel.classList.contains('translate-y-full');

  if (isOpen) {
    // Close
    panel.classList.add('translate-y-full');
    card.classList.remove('details-open');
  } else {
    // Close all other open panels first
    document.querySelectorAll('.slide-up-panel').forEach(p => {
      p.classList.add('translate-y-full');
      p.closest('.group').classList.remove('details-open');
    });

    // Open this one
    panel.classList.remove('translate-y-full');
    card.classList.add('details-open');
  }
}

function closeSlideUp(button) {
  const panel = button.closest('.slide-up-panel');
  const card = button.closest('.group');
  panel.classList.add('translate-y-full');
  card.classList.remove('details-open');
}

// Close slide-up when clicking outside
document.addEventListener('click', function(e) {
  if (!e.target.closest('.group')) {
    document.querySelectorAll('.slide-up-panel').forEach(panel => {
      panel.classList.add('translate-y-full');
      panel.closest('.group').classList.remove('details-open');
    });
  }
});
</script>