{{-- Open Graph Meta Tags --}}
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:title" content="Missing Pet: {{ ucwords($post->pet_name) }} - Help Find {{ ucwords($post->pet_name) }}">
<meta property="og:description" content="{{ $post->pet_name }} has been missing since {{ \Carbon\Carbon::parse($post->last_seen_date)->format('F d, Y') }} in {{ $post->last_seen_location }}. Please help reunite with owner.">

@php
    $petPhotos = json_decode($post->pet_photos);
    $firstPhoto = $petPhotos[0] ?? null;
@endphp

@if($firstPhoto)
<meta property="og:image" content="{{ asset('storage/' . $firstPhoto) }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
@else
{{-- Fallback image if no pet photos --}}
<meta property="og:image" content="{{ asset('images/missing-pet-default.jpg') }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
@endif

{{-- Additional Open Graph tags for better sharing --}}
<meta property="og:site_name" content="Orpawnage">
<meta property="og:locale" content="en_US">

<x-layout>
  <section id="mainContent" class="relative min-h-screen bg-gradient-to-b from-orange-50 to-white pt-4 pb-8 sm:pt-4">
    <!-- Background decorations (same as browse page) -->
    <div class="hidden sm:block absolute inset-0 z-0">
      <div class="absolute inset-0 bg-gradient-to-br from-amber-50 via-orange-50 to-rose-100 animate-[gradientShift_14s_ease-in-out_infinite]"></div>
      <div class="absolute inset-0 opacity-40" style="background-image: radial-gradient(rgba(251, 191, 36, 0.25) 1px, transparent 1px); background-size: 22px 22px;"></div>
    </div>

    <div class="relative z-10 px-4 mx-auto max-w-5xl sm:px-6 lg:px-8 py-8">
      <!-- Back Button -->
      <div class="mb-6">
        <a href="{{ url()->previous() === url()->current() ? route('Browse Missing Pets') : url()->previous() }}"
          class="inline-flex items-center gap-2 text-gray-600 hover:text-orange-600 transition-colors">
          <i class="ph ph-arrow-left"></i>
          <span>Back to Missing Pets</span>
        </a>
      </div>

      <!-- Main Content Card -->
      <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <!-- Header with Badge -->
        <div class="bg-yellow-500 px-6 py-4">
          <div class="flex items-center justify-between">
            <span class="inline-flex items-center gap-2 text-black font-bold text-lg">
              <i class="ph-fill ph-warning text-2xl"></i>
              MISSING PET
            </span>
            <span class="text-black text-sm">
              <i class="ph-fill ph-clock"></i>
              {{ \Carbon\Carbon::parse($post->last_reposted_at ?? $post->created_at)->diffForHumans() }}
            </span>
          </div>
        </div>

        <!-- Image Gallery Section -->
        <div class="p-6 border-b border-gray-100">
          @php
            $petPhotos = json_decode($post->pet_photos);
          @endphp
          
          @if(count($petPhotos) > 0)
            <!-- Split Layout: Main Image Left (Square), Thumbnails Right (Flex) -->
            <div class="flex flex-col md:flex-row gap-4">
              <!-- Left: Main Image (Square) -->
              <div class="flex-1 relative">
                <img id="mainImage" src="{{ asset('storage/' . $petPhotos[0]) }}" 
                  alt="{{ $post->pet_name }}" 
                  class="w-full aspect-square object-cover rounded-lg shadow-md cursor-zoom-in"
                  onclick="openFullSize('{{ asset('storage/' . $petPhotos[0]) }}')">
                
                <!-- View Full Size Button -->
                <button onclick="openFullSize('{{ asset('storage/' . $petPhotos[0]) }}')"
                  class="absolute bottom-4 right-4 bg-black/70 hover:bg-black/90 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-all duration-200 backdrop-blur-sm">
                  <i class="ph ph-arrows-out"></i>
                  View Full Size
                </button>
              </div>
              
              <!-- Right: Thumbnail Gallery (Flex Wrap) -->
              @if(count($petPhotos) > 1)
              <div class="flex-1 flex flex-wrap gap-2 content-start md:max-h-full md:aspect-square">
                @foreach($petPhotos as $index => $photo)
                <button onclick="changeMainImage('{{ asset('storage/' . $photo) }}')" 
                  class="thumbnail-btn w-[calc(33.333%-0.375rem)] aspect-square overflow-hidden rounded-lg border-2 border-transparent hover:border-orange-500 transition-all focus:outline-none focus:border-orange-500 {{ $index === 0 ? 'border-orange-500' : '' }}">
                  <img src="{{ asset('storage/' . $photo) }}" 
                    alt="Photo {{ $index + 1 }}" 
                    class="w-full h-full object-cover">
                </button>
                @endforeach
              </div>
              @endif
            </div>
          @else
            <div class="w-full h-96 bg-gray-200 flex items-center justify-center rounded-lg">
              <i class="ph-fill ph-image text-gray-400 text-6xl"></i>
            </div>
          @endif
        </div>

        <!-- Pet Information -->
        <div class="p-6 space-y-6">
          <!-- Pet Name and Basic Info -->
          <div>
              <h1 class="text-4xl font-bold text-gray-900 mb-3">{{ ucwords($post->pet_name) }}</h1>
              
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                  <div class="bg-gray-50 rounded-lg p-4">
                      <p class="text-sm text-gray-600 mb-1">Species</p>
                      <p class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                          @if($post->pet_species == 'dog')
                              <i class="ph-fill ph-dog text-amber-600"></i> Dog
                          @elseif($post->pet_species == 'cat')
                              <i class="ph-fill ph-cat text-gray-600"></i> Cat
                          @else
                              <i class="ph-fill ph-paw-print text-orange-500"></i> Other
                          @endif
                      </p>
                  </div>
                  
                  <div class="bg-gray-50 rounded-lg p-4">
                      <p class="text-sm text-gray-600 mb-1">Age</p>
                      <p class="text-lg font-semibold text-gray-900">{{ $post->pet_age ?? 'Not specified' }}</p>
                  </div>
                  
                  <div class="bg-gray-50 rounded-lg p-4">
                      <p class="text-sm text-gray-600 mb-1">Sex</p>
                      <p class="text-lg font-semibold text-gray-900">
                          @if($post->pet_sex == 'male')
                              <i class="ph-fill ph-gender-male text-blue-500"></i> Male
                          @elseif($post->pet_sex == 'female')
                              <i class="ph-fill ph-gender-female text-pink-500"></i> Female
                          @else
                              Unknown
                          @endif
                      </p>
                  </div>
                  
                  <div class="bg-gray-50 rounded-lg p-4">
                      <p class="text-sm text-gray-600 mb-1">Breed</p>
                      <p class="text-lg font-semibold text-gray-900">{{ $post->pet_breed ?? 'Not specified' }}</p>
                  </div>
                  
                  <div class="bg-gray-50 rounded-lg p-4 md:col-span-2">
                      <p class="text-sm text-gray-600 mb-1">Color/Markings</p>
                      <p class="text-lg font-semibold text-gray-900">{{ $post->pet_color ?? 'Not specified' }}</p>
                  </div>
              </div>
              
              <div class="space-y-2">
                  <div class="flex items-start gap-3 text-gray-700">
                      <i class="ph-fill ph-map-pin text-red-500 text-xl flex-shrink-0 mt-1"></i>
                      <div>
                          <p class="font-semibold">Last Seen Location</p>
                          <p class="text-lg">{{ $post->last_seen_location }}</p>
                      </div>
                  </div>

                  <div class="flex items-start gap-3 text-gray-700">
                      <i class="ph-fill ph-calendar text-orange-500 text-xl flex-shrink-0 mt-1"></i>
                      <div>
                          <p class="font-semibold">Last Seen Date</p>
                          <p class="text-lg">{{ \Carbon\Carbon::parse($post->last_seen_date)->format('F d, Y') }}</p>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Description -->
          <div class="bg-gray-50 rounded-lg p-5 border border-gray-100">
              <h3 class="font-bold text-gray-900 mb-3 text-lg flex items-center gap-2">
                  <i class="ph-fill ph-note text-orange-500"></i>
                  Description / Message
              </h3>
              <div class="text-gray-700 leading-relaxed whitespace-pre-line font-sans">
                  {{ $post->pet_description }}
              </div>
          </div>

          <!-- Contact Information -->
          <div class="bg-orange-50 rounded-lg p-5 border border-orange-200">
            <h3 class="font-bold text-orange-900 mb-4 text-lg flex items-center gap-2">
              <i class="ph-fill ph-phone text-orange-600"></i>
              Contact Owner
            </h3>
            
            <div class="space-y-3">
              <div>
                <p class="text-sm text-gray-600 mb-1">Owner's Name</p>
                <p class="text-lg font-semibold text-gray-900">{{ $post->owner_name }}</p>
              </div>

              <div>
                <p class="text-sm text-gray-600 mb-1">Contact Number</p>
                <p class="text-lg font-mono font-semibold text-gray-900 bg-white px-4 py-2 rounded border border-orange-200">
                  {{ $post->contact_no }}
                </p>
              </div>
              <a href="tel:{{ $post->contact_no }}" 
                class="inline-flex items-center gap-2 px-5 py-3 bg-orange-500 hover:bg-orange-600 text-white font-medium rounded-lg transition-colors shadow-sm">
                <i class="ph-fill ph-phone text-xl"></i>
                Call Owner Now
              </a>
            </div>
          </div>

          <!-- Share Section -->
          <div class="border-t border-gray-200 pt-6">
            <h3 class="font-bold text-gray-900 mb-4 text-lg flex items-center gap-2">
              <i class="ph-fill ph-share-network text-orange-500"></i>
              Help Spread the Word
            </h3>
            
            <div class="flex flex-wrap gap-3">
              <!-- Facebook Share -->
              <button onclick="shareOnFacebook()" 
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#1877F2] hover:bg-[#0d65d9] text-white font-medium rounded-lg transition-colors">
                <i class="ph-fill ph-facebook-logo text-xl"></i>
                Share on Facebook
              </button>

              <!-- Copy Link -->
              <button onclick="copyToClipboard()" 
                id="copyButton"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg transition-colors">
                <i class="ph ph-copy text-xl" id="copyIcon"></i>
                <span id="copyText">Copy Link</span>
              </button>
            </div>
          </div>

          <!-- Report Details -->
          <div class="bg-gray-50 rounded-lg p-4 text-sm text-gray-600 space-y-1">
            <p><span class="font-medium text-gray-800">Report Posted:</span> {{ \Carbon\Carbon::parse($post->created_at)->format('F d, Y') }}</p>
            <p><span class="font-medium text-gray-800">Last Updated:</span> {{ \Carbon\Carbon::parse($post->last_reposted_at ?? $post->created_at)->format('F d, Y') }}</p>
          </div>
        </div>
      </div>

      <!-- Call to Action -->
      <div class="mt-8 bg-white rounded-lg shadow-md p-6 text-center">
        <h3 class="text-xl font-bold text-gray-900 mb-2">Have You Seen This Pet?</h3>
        <p class="text-gray-600 mb-4">Every share could help reunite {{ ucwords($post->pet_name) }} with their family.</p>
        <a href="{{ route('Browse Missing Pets') }}" 
          class="inline-flex items-center gap-2 px-6 py-3 bg-orange-500 hover:bg-orange-600 text-white font-medium rounded-lg transition-colors">
          <i class="ph-fill ph-magnifying-glass"></i>
          View More Missing Pets
        </a>
      </div>
    </div>

    <!-- Full Size Image Modal -->
    <div id="fullSizeModal" class="fixed inset-0 bg-black/90 z-50 hidden items-center justify-center p-4">
      <div class="relative max-w-4xl max-h-full w-full h-full flex items-center justify-center">
        <!-- Close Button -->
        <button onclick="closeFullSize()"
          class="absolute top-4 right-4 z-10 text-white hover:text-orange-400 transition-colors bg-black/50 hover:bg-black/70 rounded-full p-3">
          <i class="ph ph-x text-2xl"></i>
        </button>
        
        <!-- Previous Button -->
        <button onclick="navigateFullSize(-1)"
          class="absolute left-4 top-1/2 transform -translate-y-1/2 z-10 text-white hover:text-orange-400 transition-colors bg-black/50 hover:bg-black/70 rounded-full p-3">
          <i class="ph ph-caret-left text-2xl"></i>
        </button>
        
        <!-- Next Button -->
        <button onclick="navigateFullSize(1)"
          class="absolute right-4 top-1/2 transform -translate-y-1/2 z-10 text-white hover:text-orange-400 transition-colors bg-black/50 hover:bg-black/70 rounded-full p-3">
          <i class="ph ph-caret-right text-2xl"></i>
        </button>
        
        <!-- Image Container -->
        <div class="flex items-center justify-center w-full h-full">
          <img id="fullSizeImage" src="" alt="Full size view" 
            class="max-w-full max-h-full object-contain rounded-lg">
        </div>
        
       <!-- Image Counter -->
        <div class="absolute bottom-4 left-0 right-0 flex justify-center">
          <div class="bg-black/70 text-white px-4 py-2 rounded-full text-sm backdrop-blur-sm">
            <span id="imageCounter">1 / {{ count($petPhotos) }}</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script>
    const pageUrl = window.location.href;
    const petName = "{{ ucwords($post->pet_name) }}";
    const lastSeenDate = "{{ \Carbon\Carbon::parse($post->last_seen_date)->format('F d, Y') }}";
    const lastSeenLocation = "{{ $post->last_seen_location }}";
    const shareText = `Help find ${petName}! This pet has been missing since ${lastSeenDate} in ${lastSeenLocation}.`;

    function shareOnFacebook() {
      const facebookUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(pageUrl)}&hashtag=%23MissingPet%20%23Orpawnage`;
      window.open(facebookUrl, '_blank', 'width=600,height=400');
    }

    // Full Size Image
    let currentFullSizeIndex = 0;
    const petPhotos = @json($petPhotos);

    function openFullSize(imageSrc = null) {
        const modal = document.getElementById('fullSizeModal');
        const fullSizeImage = document.getElementById('fullSizeImage');
        
        if (imageSrc) {
            // Find the index of the clicked image
            const thumbnails = Array.from(document.querySelectorAll('.thumbnail-btn img'));
            const clickedIndex = thumbnails.findIndex(thumb => thumb.src.includes(imageSrc.split('/').pop()));
            currentFullSizeIndex = clickedIndex !== -1 ? clickedIndex : 0;
        }
        
        const currentPhoto = petPhotos[currentFullSizeIndex];
        const imageUrl = '{{ asset("storage/") }}/' + currentPhoto;
        
        fullSizeImage.src = imageUrl;
        updateImageCounter();
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeFullSize() {
        const modal = document.getElementById('fullSizeModal');
        modal.classList.remove('flex');
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    function navigateFullSize(direction) {
        currentFullSizeIndex += direction;
        
        // Loop around
        if (currentFullSizeIndex < 0) {
            currentFullSizeIndex = petPhotos.length - 1;
        } else if (currentFullSizeIndex >= petPhotos.length) {
            currentFullSizeIndex = 0;
        }
        
        const fullSizeImage = document.getElementById('fullSizeImage');
        const imageUrl = '{{ asset("storage/") }}/' + petPhotos[currentFullSizeIndex];
        
        fullSizeImage.src = imageUrl;
        updateImageCounter();
    }

    function updateImageCounter() {
        const counter = document.getElementById('imageCounter');
        counter.textContent = `${currentFullSizeIndex + 1} / ${petPhotos.length}`;
    }

    // Keyboard navigation for full size view
    document.addEventListener('keydown', function(event) {
        const modal = document.getElementById('fullSizeModal');
        if (!modal.classList.contains('hidden')) {
            if (event.key === 'Escape') {
                closeFullSize();
            } else if (event.key === 'ArrowLeft') {
                navigateFullSize(-1);
            } else if (event.key === 'ArrowRight') {
                navigateFullSize(1);
            }
        }
    });

    // Click outside to close
    document.getElementById('fullSizeModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeFullSize();
        }
    });

    function copyToClipboard() {
      navigator.clipboard.writeText(pageUrl).then(() => {
        const button = document.getElementById('copyButton');
        const icon = document.getElementById('copyIcon');
        const text = document.getElementById('copyText');
        
        icon.className = 'ph-fill ph-check text-xl';
        text.textContent = 'Link Copied!';
        button.classList.remove('bg-gray-600', 'hover:bg-gray-700');
        button.classList.add('bg-green-600', 'hover:bg-green-700');
        
        setTimeout(() => {
          icon.className = 'ph ph-copy text-xl';
          text.textContent = 'Copy Link';
          button.classList.remove('bg-green-600', 'hover:bg-green-700');
          button.classList.add('bg-gray-600', 'hover:bg-gray-700');
        }, 2000);
      }).catch(err => {
        console.error('Failed to copy:', err);
        alert('Failed to copy link. Please copy manually: ' + pageUrl);
      });
    }

    function changeMainImage(imageSrc) {
      document.getElementById('mainImage').src = imageSrc;
      
      // Update active thumbnail
      document.querySelectorAll('.thumbnail-btn').forEach(btn => {
        btn.classList.remove('border-orange-500');
        btn.classList.add('border-transparent');
      });
      event.currentTarget.classList.remove('border-transparent');
      event.currentTarget.classList.add('border-orange-500');
    }
  </script>
</x-layout>