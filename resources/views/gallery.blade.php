<x-layout>
  <!-- Hero -->
  <section id="mainContent" class="relative min-h-screen py-6 sm:py-16">
    <!-- Background -->
    <div class="hidden sm:block absolute inset-0 z-0">
      <div class="absolute inset-0 bg-gradient-to-br from-amber-50 via-orange-50 to-rose-100 animate-[gradientShift_14s_ease-in-out_infinite]"></div>
      <div class="absolute inset-0 opacity-40" style="background-image: radial-gradient(rgba(251, 191, 36, 0.25) 1px, transparent 1px); background-size: 22px 22px;"></div>
      <!-- Paw accents -->
      <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
        <div class="absolute top-1/4 left-1/6 w-8 h-8 opacity-20">
          <i class="ph-fill ph-paw-print text-orange-400 text-2xl"></i>
        </div>
        <div class="absolute top-1/3 right-1/4 w-6 h-6 opacity-30">
          <i class="ph-fill ph-paw-print text-rose-400 text-xl"></i>
        </div>
        <div class="absolute bottom-1/4 right-1/6 w-10 h-10 opacity-25">
          <i class="ph-fill ph-paw-print text-amber-400 text-3xl"></i>
        </div>
        <div class="absolute bottom-1/3 left-1/4 w-7 h-7 opacity-35">
          <i class="ph-fill ph-paw-print text-orange-300 text-2xl"></i>
        </div>
      </div>
    </div>
    
    <div class="relative z-10 px-4 mx-auto max-w-7xl sm:px-6 lg:px-8 py-8">
      <div class="text-center">
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-100 text-orange-700 text-sm font-medium">
          <i class="ph-fill ph-paw-print"></i>
          City Veterinary Gallery
        </span>
        <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl">Our Work Gallery</h1>
        <p class="max-w-2xl mx-auto mt-3 text-lg text-gray-600">
          Celebrating successful adoptions, rescues, and our daily operations at the City Veterinary Office.
        </p>
      </div>

      <!-- Category Filter -->
      <div class="mt-10 flex flex-col items-center gap-4">
        <div class="w-full flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3">
          <!-- Category Filter -->
          <div class="w-full sm:w-auto">
            <label for="categoryFilter" class="sr-only">Category</label>
            <div class="relative">
              <select id="categoryFilter" class="appearance-none block w-full pl-4 pr-10 py-2.5 text-base bg-white border border-gray-200 rounded-full shadow-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                <option value="all">All Categories</option>
                @foreach($categories as $value => $label)
                <option value="{{ $value }}" {{ $category == $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
              </select>
              <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-gray-400">
                <i class="ph ph-caret-down"></i>
              </div>
            </div>
          </div>

          <!-- Sort Direction -->
          <div class="w-full sm:w-auto">
            <label for="sortFilter" class="sr-only">Sort By</label>
            <div class="relative">
              <select id="sortFilter" class="appearance-none block w-full pl-4 pr-10 py-2.5 text-base bg-white border border-gray-200 rounded-full shadow-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                <option value="desc" {{ $direction == 'desc' ? 'selected' : '' }}>Newest First</option>
                <option value="asc" {{ $direction == 'asc' ? 'selected' : '' }}>Oldest First</option>
              </select>
              <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-gray-400">
                <i class="ph ph-caret-down"></i>
              </div>
            </div>
          </div>
        </div>

        @if ($galleryPosts->count() > 0)
        <div class="text-sm text-gray-600" id="resultsMeta">
          <span id="resultCount"></span>
        </div>
        @endif
      </div>

      <!-- Gallery Grid -->
      <div class="mt-10">
        @if($galleryPosts->count() > 0)
          <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4" id="galleryGrid">
            @foreach($galleryPosts as $month => $posts)
              @foreach($posts as $post)
                @php
                  $images = json_decode($post->images, true);
                @endphp
                @foreach($images as $index => $image)
                  <div class="gallery-item-wrapper">
                    <div class="gallery-item relative overflow-hidden rounded-xl shadow-sm group cursor-pointer transition-all duration-300 hover:shadow-lg"
                         data-src="{{ asset('storage/' . $image) }}"
                         data-category="{{ $post->category }}"
                         data-date="{{ $post->created_at->format('M Y') }}"
                         data-description="Gallery image from {{ $post->created_at->format('F Y') }}">
                      <img src="{{ asset('storage/' . $image) }}" 
                           alt="Gallery image - {{ $post->category }}"
                           class="w-full h-48 object-cover transition-transform duration-500 group-hover:scale-105"
                           loading="lazy">
                      <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                      <div class="absolute bottom-3 left-3 right-3">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-white/90 text-gray-800 backdrop-blur mb-1 capitalize">
                          {{ $post->category }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-white/90 text-gray-800 backdrop-blur">
                          {{ $post->created_at->format('M Y') }}
                        </span>
                      </div>
                      <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-orange-500 text-white shadow-md">
                          <i class="ph ph-magnifying-glass"></i>
                        </span>
                      </div>
                    </div>
                  </div>
                @endforeach
              @endforeach
            @endforeach
          </div>
        @else
          <!-- Empty state -->
          <div id="emptyState" class="text-center py-16">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-orange-100 text-orange-600">
              <i class="ph-fill ph-image"></i>
            </div>
            <h3 class="mt-4 text-xl font-semibold text-gray-900">No photos found</h3>
            <p class="mt-1 text-gray-600">Try adjusting your filters to see more gallery items.</p>
          </div>
        @endif
      </div>
    </div>
  </section>

  <!-- Image Modal -->
  <div id="imageModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/90 p-4">
    <button id="closeModal" class="absolute top-4 right-4 text-white hover:text-orange-400 text-4xl leading-none z-10">&times;</button>
    <button id="prevImage" class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center z-10">
      <i class="ph ph-caret-left text-2xl"></i>
    </button>
    <button id="nextImage" class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center z-10">
      <i class="ph ph-caret-right text-2xl"></i>
    </button>
    <div class="relative w-full h-full flex items-center justify-center">
      <div class="flex flex-col items-center justify-center max-w-full max-h-full">
        <img id="modalImage" class="max-w-full max-h-[70vh] object-contain rounded-lg" src="" alt="Enlarged gallery photo">
        <div id="modalCaption" class="mt-4 text-center text-white max-w-2xl px-4">
          <div id="modalCategory" class="font-semibold capitalize text-lg"></div>
          <div id="modalDescription" class="text-sm text-white/80 mt-1"></div>
          <div id="modalDate" class="text-sm text-white/60 mt-1"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ========== CTA SECTION ========== -->
  <section class="py-16 md:py-24 bg-gray-900 text-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 text-center">
      <h2 class="text-3xl md:text-4xl font-bold mb-6">
        Ready to Make a Difference?
      </h2>
      <p class="text-gray-300 max-w-2xl mx-auto mb-8">
        Whether you want to adopt, volunteer, or support our mission, we'd love to have you join
        the OrPAWnage family.
      </p>
      <div class="flex flex-col sm:flex-row justify-center gap-4">
        <a href="/services/adopt-a-pet"
          class="px-6 py-3 bg-orange-500 hover:bg-yellow-400 hover:text-black rounded-md font-medium transition-colors duration-200 flex items-center justify-center">
          <i class="ph-fill ph-paw-print mr-2"></i> Adopt a Pet
        </a>
        <a href="/donate"
          class="px-6 py-3 bg-transparent border-2 border-white hover:bg-white hover:text-gray-900 rounded-md font-medium transition-colors duration-200 flex items-center justify-center">
          <i class="ph-fill ph-hand-heart mr-2"></i> Donate Now
        </a>
      </div>
    </div>
  </section>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // Modal functionality
      const modal = document.getElementById('imageModal');
      const modalImg = document.getElementById('modalImage');
      const modalCategory = document.getElementById('modalCategory');
      const modalDescription = document.getElementById('modalDescription');
      const modalDate = document.getElementById('modalDate');
      const closeModal = document.getElementById('closeModal');
      const prevBtn = document.getElementById('prevImage');
      const nextBtn = document.getElementById('nextImage');
      let galleryItems = [];
      let currentIndex = -1;

      function rebuildGalleryList() {
        galleryItems = Array.from(document.querySelectorAll('.gallery-item'));
        updateResultCount();
      }

      function openModalByIndex(idx) {
        if (idx < 0 || idx >= galleryItems.length) return;
        currentIndex = idx;
        const item = galleryItems[currentIndex];
        const src = item.getAttribute('data-src');
        const category = item.getAttribute('data-category');
        const description = item.getAttribute('data-description');
        const date = item.getAttribute('data-date');
        
        modalImg.src = src;
        modalCategory.textContent = category.replace('_', ' ');
        modalDescription.textContent = description || 'No description provided';
        modalDate.textContent = date;
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
      }

      function closeModalFn() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = 'auto';
        currentIndex = -1;
      }

      function showPrev() { 
        if (galleryItems.length) openModalByIndex((currentIndex - 1 + galleryItems.length) % galleryItems.length); 
      }
      
      function showNext() { 
        if (galleryItems.length) openModalByIndex((currentIndex + 1) % galleryItems.length); 
      }

      function attachModalListenersToNewItems() {
        document.querySelectorAll('.gallery-item').forEach((item, idx) => {
          if (!item.hasAttribute('data-modal-listener')) {
            item.setAttribute('data-modal-listener', 'true');
            item.addEventListener('click', function() {
              const index = galleryItems.indexOf(item);
              openModalByIndex(index >= 0 ? index : 0);
            });
          }
        });
      }

      function updateResultCount() {
        const count = document.querySelectorAll('.gallery-item').length;
        if (document.getElementById('resultCount')) {
          const categoryFilter = document.getElementById('categoryFilter');
          const category = categoryFilter ? categoryFilter.value : 'all';
          const categoryLabel = category === 'all' ? 'All Categories' : categoryFilter.options[categoryFilter.selectedIndex].text;
          
          document.getElementById('resultCount').textContent = `${count} photo${count === 1 ? '' : 's'} · ${categoryLabel}`;
        }
        
        const emptyState = document.getElementById('emptyState');
        if (emptyState) {
          emptyState.classList.toggle('hidden', count !== 0);
        }
      }

      // Filter functionality
      const categoryFilter = document.getElementById('categoryFilter');
      const sortFilter = document.getElementById('sortFilter');

      function filterGallery() {
        const category = categoryFilter ? categoryFilter.value : 'all';
        const sort = sortFilter ? sortFilter.value : 'desc';
        
        // Build URL with current filters
        const url = new URL(window.location.href);
        url.searchParams.set('category', category);
        url.searchParams.set('direction', sort);
        
        window.location.href = url.toString();
      }

      // Add event listeners to filters
      if (categoryFilter) categoryFilter.addEventListener('change', filterGallery);
      if (sortFilter) sortFilter.addEventListener('change', filterGallery);

      // Event listeners for modal
      closeModal.addEventListener('click', closeModalFn);
      prevBtn.addEventListener('click', showPrev);
      nextBtn.addEventListener('click', showNext);
      modal.addEventListener('click', function(e) {
        // Check if click is directly on the modal backdrop (the dark space)
        // or on any element that's NOT the image, buttons, or caption
        const modalImage = document.getElementById('modalImage');
        const prevBtn = document.getElementById('prevImage');
        const nextBtn = document.getElementById('nextImage');
        const closeBtn = document.getElementById('closeModal');
        const modalCaption = document.getElementById('modalCaption');
        
        // Create an array of all elements that should NOT close the modal
        const nonClosingElements = [modalImage, prevBtn, nextBtn, closeBtn, modalCaption];
        
        // Check if the click target is any of these elements or their children
        const isClickOnContent = nonClosingElements.some(element => 
          element && (element === e.target || element.contains(e.target))
        );
        
        // Close modal if click is NOT on any of the content elements
        if (!isClickOnContent) {
          closeModalFn();
        }
      });
      
      document.addEventListener('keydown', function(e) {
        if (modal.classList.contains('hidden')) return;
        if (e.key === 'Escape') closeModalFn();
        if (e.key === 'ArrowLeft') showPrev();
        if (e.key === 'ArrowRight') showNext();
      });

      // Initialize
      attachModalListenersToNewItems();
      rebuildGalleryList();
    });
  </script>
</x-layout>