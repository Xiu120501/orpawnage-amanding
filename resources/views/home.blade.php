<x-layout>
  <style>
    /* Ensure buttons are clickable and have proper hover effects */
    .hero-button {
      position: relative;
      z-index: 40;
      cursor: pointer;
      pointer-events: auto;
    }

    .hero-button:hover {
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    /* Ensure carousel content is properly layered */
    .carousel-content {
      position: relative;
      z-index: 10;
    }
  </style>
  <!-- ========== START OF HERO CAROUSEL ========== -->
  <div class="relative w-full h-[70vh] overflow-hidden">
    <!-- Carousel wrapper -->
    <div id="default-carousel" class="relative w-full h-full flex transition-transform duration-[1100ms] ease-in-out"
      data-carousel="static">
      <!-- Item 2 -->
      <div class="min-w-full flex-shrink-0 relative h-full">
        <img src="{{ asset('images/orpawnage-service-3.png') }}" class="absolute block w-full h-full object-cover"
          alt="Slide 2" />
        <div class="absolute inset-0 bg-black bg-opacity-60 flex items-center justify-center px-2">
          <div class="text-center text-white">
            <h1 class="text-3xl font-bold mb-4 text-yellow-400">
              Explore Our Services
            </h1>
            <p class="text-sm md:text-lg/10 mt-10 mx-auto max-w-[700px] tracking-widest drop-shadow-md bg-black/20 px-4 py-2 rounded-lg transition-all duration-300 shadow-md hover:shadow-lg text-center flex justify-center items-center border border-white/20">
              We offer the best services.
            </p>
          </div>
        </div>
      </div>

      <!-- Item 1 -->
      <div class="min-w-full flex-shrink-0 relative h-full">
        <img src="{{ asset('images/orpawnage-service-2.png') }}" class="absolute block w-full h-full object-cover"
          alt="Slide 1" />
        <div class="absolute inset-0 bg-black bg-opacity-60 flex items-center justify-center px-2">
          <div class="text-center text-white">
            <h1 class="text-4xl font-bold mb-2 text-white cursor-pointer relative group">
              <span class="tracking-widest px-4 py-2 bg-black/20 rounded-lg relative overflow-hidden">
                <span class="animate-color-change-orange">
                  OR<strong class="animate-color-change-yellow">PAW</strong>NAGE
                </span>
                <span class="glowing-border"></span>
              </span>
            </h1>
            <p class="text-sm md:text-lg/10 mt-10 mx-auto max-w-[700px] tracking-widest drop-shadow-md bg-black/20 px-4 py-2 rounded-lg transition-all duration-300 shadow-md hover:shadow-lg text-center flex justify-center items-center border border-white/20">
              Pet Adoption & Animal Welfare Services
            </p>
            <div class="mt-8 flex flex-row flex-wrap justify-center gap-2 md:gap-4 relative z-40 carousel-content">
              <a href="/services/adopt-a-pet"
                class="hero-button inline-flex items-center px-3 py-2 md:px-6 md:py-3 bg-orange-500 hover:bg-yellow-400 hover:text-black rounded-md font-medium transition-all duration-200 text-white text-sm md:text-base">
                <i class="ph-fill ph-paw-print mr-2"></i> Adopt a Pet
              </a>
              <a href="/donate"
                class="hero-button inline-flex items-center px-3 py-2 md:px-6 md:py-3 bg-transparent border-2 border-white hover:bg-white hover:text-gray-900 rounded-md font-medium transition-all duration-200 text-white text-sm md:text-base">
                <i class="ph-fill ph-hand-heart mr-2"></i> Donate Now
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Item 3 -->
      <div class="min-w-full flex-shrink-0 relative h-full">
        @php
        $latestGalleryPosts = App\Models\GalleryPost::orderBy('created_at', 'desc')->take(3)->get();
        @endphp

        @if($latestGalleryPosts->count() > 0)
        <!-- Mobile/Tablet - Single Image -->
        <div class="absolute block w-full h-full md:hidden">
          @php
          $firstPostImages = json_decode($latestGalleryPosts[0]->images, true);
          $firstImage = is_array($firstPostImages) && count($firstPostImages) > 0 ? $firstPostImages[0] : null;
          @endphp
          @if($firstImage)
          <img src="{{ asset('storage/' . $firstImage) }}"
            class="w-full h-full object-cover" alt="Featured Posts">
          @else
          <img src="{{ asset('images/orpawnage-logo.png') }}"
            class="w-full h-full object-cover" alt="OrPAWnage Logo">
          @endif
        </div>

        <!-- Desktop - Three Images -->
        <div class="absolute hidden w-full h-full md:flex">
          @foreach($latestGalleryPosts as $post)
          @php
          $postImages = json_decode($post->images, true);
          $displayImage = is_array($postImages) && count($postImages) > 0 ? $postImages[0] : null;
          @endphp
          <div class="w-1/3 h-full">
            @if($displayImage)
            <img src="{{ asset('storage/' . $displayImage) }}" class="w-full h-full object-cover"
              alt="Featured Posts {{ $loop->iteration }}">
            @else
            <img src="{{ asset('images/orpawnage-logo.png') }}" class="w-full h-full object-cover"
              alt="OrPAWnage Logo {{ $loop->iteration }}">
            @endif
          </div>
          @endforeach
        </div>
        @else
        <img src="{{ asset('images/orpawnage-logo.png') }}"
          class="absolute block w-full h-full object-cover sm:object-cover md:object-cover lg:object-contain xl:object-contain"
          alt="Slide 3" />
        @endif

        <div class="absolute inset-0 bg-black bg-opacity-60 flex items-center justify-center px-2">
          <div class="text-center text-white">
            <h1 class="text-4xl font-bold mb-4 text-yellow-400">
              Join Us Today
            </h1>
            <p class="text-sm md:text-lg/10 mt-10 mx-auto max-w-[700px] tracking-widest drop-shadow-md bg-black/20 px-4 py-2 rounded-lg transition-all duration-300 shadow-md hover:shadow-lg text-center flex justify-center items-center border border-white/20">
              Become a part of our community.
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Slider controls container -->
    <div class="absolute inset-0 group pointer-events-none">
      <!-- Previous button -->
      <button type="button"
        class="absolute top-1/2 left-4 z-30 flex items-center justify-center w-10 h-10 bg-white/30 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform -translate-y-1/2 hover:bg-yellow-400/50 focus:outline-none pointer-events-auto"
        onclick="slidePrev()">
        <span class="sr-only">Previous</span>
        <svg class="w-6 h-6 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
          viewBox="0 0 6 10">
          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M5 1 1 5l4 4" />
        </svg>
      </button>

      <!-- Next button -->
      <button type="button"
        class="absolute top-1/2 right-4 z-30 flex items-center justify-center w-10 h-10 bg-white/30 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform -translate-y-1/2 hover:bg-yellow-400/50 focus:outline-none pointer-events-auto"
        onclick="slideNext()">
        <span class="sr-only">Next</span>
        <svg class="w-6 h-6 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
          viewBox="0 0 6 10">
          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="m1 9 4-4-4-4" />
        </svg>
      </button>
    </div>

    <!-- Slider indicators -->
    <div
      class="absolute bottom-4 md:bottom-8 left-0 right-0 z-30 flex justify-center space-x-2 pointer-events-none pb-[max(env(safe-area-inset-bottom),0px)] md:pb-0">
      <button type="button"
        class="h-2 w-2 rounded-full bg-white/50 hover:bg-yellow-400 transition-all duration-300 pointer-events-auto"
        onclick="goToSlide(0)"></button>
      <button type="button"
        class="h-2 w-2 rounded-full bg-white/50 hover:bg-yellow-400 transition-all duration-300 pointer-events-auto"
        onclick="goToSlide(1)"></button>
      <button type="button"
        class="h-2 w-2 rounded-full bg-white/50 hover:bg-yellow-400 transition-all duration-300 pointer-events-auto"
        onclick="goToSlide(2)"></button>
    </div>
  </div>
  <!-- ========== END OF HERO CAROUSEL ========== -->

  <!-- ========== START OF A NEW SECTION ========== -->
  <section class="w-full py-16 bg-gray-50">
    <div class="max-w-screen-xl mx-auto flex flex-col md:flex-row items-center gap-10 px-4">
      <!-- Text Section -->
      <div class="w-full md:w-1/2 text-black flex flex-col justify-between gap-y-6">
        <div>
          <h2 class="text-4xl font-bold mb-4 text-black">What We Do</h2>
          <div class="w-20 h-1 bg-orange-400 rounded-full mt-1"></div>
        </div>
        <div class="text-sm/10 sm:text-lg/10 text-justify">
          <p class="leading-relaxed">
            At OrPAWnage, we believe that every animal deserves a loving
            home. Our mission is to rescue, protect, and find forever homes
            for abandoned or abused pets. With the help of our compassionate
            team and supportive community, we strive to reduce animal
            homelessness and promote responsible pet ownership.
          </p>
          <p class="mt-4 leading-relaxed">
            Our dedicated team works day and night to ensure that every pet
            we rescue receives medical care, attention, and affection. You
            can be a part of this mission by adopting, donating, or
            spreading awareness.
          </p>
        </div>
      </div>

      <!-- Image Section -->
      <div class="w-full md:w-1/2">
        <img src="{{ asset('images/orpawnage-service.png') }}"
          class="w-full h-96 object-cover rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300" />
      </div>
    </div>
  </section>
  <!-- ========== END OF A NEW SECTION ========== -->

  <!-- ========== START OF FEATURED PETS SECTION ========== -->
  @php
  $featuredPets = app('App\Http\Controllers\FeaturedPetController')->index()->getData()['featuredPets'];
  @endphp

  <!-- ========== START OF FEATURED PETS SECTION (HOME PAGE) ========== -->
  @if($featuredPets->count() > 4)
  <section class="w-full py-16 bg-white bg-yellow-20">
    <div class="max-w-screen-xl mx-auto px-4 md:px-8">
      <div class="flex justify-between items-center mb-8">
        <h2 class="text-3xl font-bold text-black">
          <i class="ph-fill ph-paw-print mr-2 text-orange-400"></i>Featured Pets
        </h2>
        <a href="/services/adopt-a-pet"
          class="flex items-center text-orange-400 hover:text-yellow-400 transition-colors duration-300">
          Show More <i class="ph-fill ph-arrow-right ml-1"></i>
        </a>
      </div>

      <div class="relative mx-2 sm:mx-0">
        <!-- Scroll Left Button -->
        <button
          class="absolute left-0 top-1/2 -translate-y-1/2 z-10 w-10 h-10 bg-white/80 rounded-full hover:bg-orange-400 hover:text-white transition-all duration-300 opacity-75 hover:opacity-100 -ml-4 md:-ml-5 shadow-md"
          onclick="scrollFeaturedPets(-1)">
          <i class="ph-fill ph-caret-left text-xl"></i>
        </button>

        <!-- Scrollable Container -->
        <div class="relative overflow-x-auto pb-4 scrollbar-hidden" id="featuredPetsContainer">
          <div class="flex gap-x-6 px-2">
            @foreach($featuredPets as $featured)
            <!-- ENHANCED CARD DESIGN WITH CLICK-TO-SLIDE -->
            <div
              class="flex-shrink-0 w-[350px] relative bg-white rounded-xl shadow-sm overflow-hidden group hover:shadow-md transition-all duration-200 border border-gray-200"
              wire:poll.10s>

              <!-- Image with click handler (NO LONGER AN <a> TAG) -->
              <div class="block relative cursor-pointer" onclick="toggleSlideUp(this.closest('.group'))">
                <img src="{{ asset('storage/' . ($featured->pet->image_path ?? 'pet-images/catdog.svg')) }}"
                  alt="Pet Image"
                  class="h-64 w-full object-cover group-hover:brightness-95 transition-all duration-300" />
                <div class="absolute top-2 left-2">
                  <span class="bg-rose-600 text-white text-[10px] font-bold px-2 py-1 rounded">Pick me!</span>
                </div>
                <div class="absolute top-2 right-2">
                  <span class="bg-black/60 text-white text-[10px] px-2 py-1 rounded flex items-center">
                    <i class="ph-fill ph-clock mr-1"></i>
                    Added {{ \Carbon\Carbon::parse($featured->pet->created_at)->diffForHumans() }}
                  </span>
                </div>
              </div>

              <!-- Slide-Up Panel with Blur (CLICK-TO-SLIDE VERSION) -->
              <div
                class="slide-up-panel absolute bottom-0 left-0 w-full bg-white/70 backdrop-blur-md text-gray-900 p-4 translate-y-full transition-all duration-300 ease-in-out">

                <!-- Close button -->
                <button onclick="event.stopPropagation(); closeSlideUp(this)"
                  class="absolute top-2 right-2 text-gray-500 hover:text-gray-700 z-10 opacity-0 pointer-events-none">
                  <i class="ph-fill ph-x text-lg"></i>
                </button>

                <!-- Name & ID -->
                <div class="flex justify-between items-center mb-3 pr-8">
                  <h3 class="text-lg font-bold text-black">
                    {{ strtolower($featured->pet->pet_name) !== 'n/a' ? ucwords($featured->pet->pet_name) : 'Unnamed' }}
                  </h3>
                  <span class="bg-yellow-400 text-xs text-black py-1 px-2 rounded font-bold">
                    {{ $featured->pet->species == 'feline' ? 'Cat' : 'Dog' }}#{{ $featured->pet->pet_number }}
                  </span>
                </div>

                <!-- Colorized Badges (clickable/togglable) -->
                <div class="flex flex-wrap gap-2 mb-3">
                  <span
                    class="bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full border border-blue-200 cursor-pointer"
                    data-description="Age" onclick="event.stopPropagation(); changeText(this)">
                    {{ $featured->pet->formatted_age }} {{ $featured->pet->formatted_age == 1 ?
                    Str::singular($featured->pet->age_unit) :
                    Str::plural($featured->pet->age_unit) }} old
                  </span>
                  <span
                    class="{{ $featured->pet->sex == 'male' ? 'bg-blue-100 text-blue-800 border-blue-200' : 'bg-pink-100 text-pink-800 border-pink-200' }} text-xs px-3 py-1 rounded-full border cursor-pointer"
                    data-description="Sex" onclick="event.stopPropagation(); changeText(this)">
                    {{ ucfirst($featured->pet->sex) }}
                  </span>
                  <span
                    class="bg-green-100 text-green-800 text-xs px-3 py-1 rounded-full border border-green-200 cursor-pointer"
                    data-description="Color" onclick="event.stopPropagation(); changeText(this)">
                    {{ ucfirst($featured->pet->color) }}
                  </span>
                </div>

                <!-- CTAs -->
                <div class="flex items-center justify-between">
                  <div class="text-[11px] text-gray-600 inline-flex items-center gap-2">
                    <span class="inline-flex items-center"><i class="ph-fill ph-sparkle mr-1 text-amber-600"></i>Give me
                      a chance</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <a href="/services/{{ $featured->pet->slug }}/adoption-form" onclick="event.stopPropagation()"
                      class="inline-flex items-center px-3 py-1.5 text-xs font-semibold text-white bg-orange-500 rounded-md hover:bg-orange-600 transition">
                      <i class="ph-fill ph-paw-print mr-1"></i>Adopt me
                    </a>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>

        <!-- Scroll Right Button -->
        <button
          class="absolute right-0 top-1/2 -translate-y-1/2 z-10 w-10 h-10 bg-white/80 rounded-full shadow-md hover:bg-orange-400 hover:text-white transition-all duration-300 opacity-75 hover:opacity-100 -mr-4 md:-mr-5"
          onclick="scrollFeaturedPets(1)">
          <i class="ph-fill ph-caret-right text-xl"></i>
        </button>
      </div>
    </div>
  </section>

  <script>
    // HORIZONTAL SCROLL FUNCTIONALITY (HOME PAGE SPECIFIC)
    function scrollFeaturedPets(direction) {
      const container = document.getElementById('featuredPetsContainer');
      const scrollAmount = 350; // Matches card width + gap
      container.scrollBy({
        left: direction * scrollAmount,
        behavior: 'smooth'
      });
    }

    // CLICK-TO-SLIDE FUNCTIONALITY (SHARED WITH FEATURED PAGE)
    function toggleSlideUp(card) {
      const panel = card.querySelector('.slide-up-panel');
      const closeButton = panel.querySelector('button');
      const isOpen = !panel.classList.contains('translate-y-full');

      if (isOpen) {
        // Close
        panel.classList.add('translate-y-full');
        card.classList.remove('details-open');
        closeButton.classList.add('opacity-0', 'pointer-events-none');
      } else {
        // Close all other open panels first
        document.querySelectorAll('.slide-up-panel').forEach(p => {
          p.classList.add('translate-y-full');
          p.closest('.group').classList.remove('details-open');
          p.querySelector('button').classList.add('opacity-0', 'pointer-events-none');
        });

        // Open this one
        panel.classList.remove('translate-y-full');
        card.classList.add('details-open');
        closeButton.classList.remove('opacity-0', 'pointer-events-none');
      }
    }

    function closeSlideUp(button) {
      const panel = button.closest('.slide-up-panel');
      const card = button.closest('.group');
      panel.classList.add('translate-y-full');
      card.classList.remove('details-open');
      button.classList.add('opacity-0', 'pointer-events-none');
    }

    // Close slide-up when clicking outside
    document.addEventListener('click', function(e) {
      if (!e.target.closest('.group')) {
        document.querySelectorAll('.slide-up-panel').forEach(panel => {
          panel.classList.add('translate-y-full');
          panel.closest('.group').classList.remove('details-open');
          panel.querySelector('button').classList.add('opacity-0', 'pointer-events-none');
        });
      }
    });

    // Badge toggler shared with featured page
    function changeText(el) {
      const original = el.getAttribute('data-original-text') || el.textContent.trim();
      const desc = el.getAttribute('data-description') || '';
      if (!el.getAttribute('data-original-text')) {
        el.setAttribute('data-original-text', original);
      }
      const showingDesc = el.getAttribute('data-showing') === 'desc';
      if (showingDesc) {
        el.textContent = el.getAttribute('data-original-text');
        el.setAttribute('data-showing', 'orig');
      } else {
        el.textContent = desc;
        el.setAttribute('data-showing', 'desc');
      }
    }
  </script>
  @endif
  <!-- ========== END OF FEATURED PETS SECTION (HOME PAGE) ========== -->

  <!-- ========== START OF FAQ SECTION ========== -->
  <section class="w-full py-16 bg-gray-50">
      <div class="max-w-screen-xl mx-auto px-4 md:px-8">
          <div class="text-center mb-12">
              <h2 class="text-3xl font-bold text-black mb-2">
                  <i class="ph-fill ph-question mr-2 text-orange-400"></i>Frequently Asked Questions
              </h2>
              <div class="w-20 h-1 bg-orange-400 rounded-full mx-auto mt-2"></div>
          </div>

          <div class="max-w-3xl mx-auto space-y-4">
              <!-- FAQ Item 1: Adoption Process -->
              <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                  <button onclick="toggleFAQ(this)" class="w-full flex items-center justify-between p-5 text-left hover:bg-gray-50 transition-colors duration-200">
                      <span class="font-semibold text-gray-900 pr-4">How does the pet adoption process work?</span>
                      <i class="ph-fill ph-caret-down text-orange-400 text-xl transition-transform duration-300 flex-shrink-0"></i>
                  </button>
                  <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                      <div class="p-5 pt-0 text-gray-700 leading-relaxed">
                          <ol class="list-decimal list-inside space-y-3">
                              <li><strong>Submit Application:</strong> Complete the adoption form with accurate information. You can only have one active application at a time.</li>
                              <li><strong>Confirm (24h):</strong> Check your email and confirm within 24 hours or application auto-cancels.</li>
                              <li><strong>Background Review:</strong> Our team reviews your application. Priority given to Angeles City residents.</li>
                              <li><strong>Schedule Pickup (48h):</strong> Schedule pickup date within 48 hours or application auto-cancels.</li>
                              <li><strong>Visit & Verify:</strong> Bring valid ID and transaction number. We'll discuss your pet's care requirements.</li>
                              <li><strong>Documentation:</strong> Official photo with your pet taken. Health card provided. Featured on our pages.</li>
                              <li><strong>Post-Adoption:</strong> Our team visits to ensure your new pet is happy and well-cared for.</li>
                          </ol>
                      </div>
                  </div>
              </div>

              <!-- FAQ Item 2: Surrender Process -->
              <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                  <button onclick="toggleFAQ(this)" class="w-full flex items-center justify-between p-5 text-left hover:bg-gray-50 transition-colors duration-200">
                      <span class="font-semibold text-gray-900 pr-4">What if I need to surrender my pet?</span>
                      <i class="ph-fill ph-caret-down text-orange-400 text-xl transition-transform duration-300 flex-shrink-0"></i>
                  </button>
                  <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                      <div class="p-5 pt-0 text-gray-700 leading-relaxed">
                          <p class="mb-3">We understand that sometimes circumstances change. Our surrender process varies by animal type:</p>
                          <ol class="list-decimal list-inside space-y-3">
                              <li><strong>Submit Form:</strong> Complete the surrender application with animal type and all required information.</li>
                              <li><strong>Confirm (24h):</strong> Check your email and confirm within 24 hours or application auto-cancels.</li>
                              <li><strong>Review & Contact:</strong> Our team reviews your application. If approved, contacts you for handover arrangements.</li>
                              <li><strong>Schedule (48h for Domestic):</strong> Domestic animals must schedule surrender date within 48 hours or auto-cancels. Wild/Other animals skip scheduling.</li>
                              <li><strong>Handover:</strong> Domestic: Bring animal to office with ID. Wild/Other: Our team retrieves from your location.</li>
                              <li><strong>Complete:</strong> Surrender finalized. You'll receive confirmation and your animal begins care with us.</li>
                          </ol>
                          <p class="mt-3 text-sm text-gray-600"><strong>Note:</strong> Process differs for domestic animals (cats/dogs) vs. wild/endangered/other animals.</p>
                      </div>
                  </div>
              </div>

              <!-- FAQ Item 3: Missing Pet -->
              <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                  <button onclick="toggleFAQ(this)" class="w-full flex items-center justify-between p-5 text-left hover:bg-gray-50 transition-colors duration-200">
                      <span class="font-semibold text-gray-900 pr-4">How do I report a missing pet?</span>
                      <i class="ph-fill ph-caret-down text-orange-400 text-xl transition-transform duration-300 flex-shrink-0"></i>
                  </button>
                  <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                      <div class="p-5 pt-0 text-gray-700 leading-relaxed">
                          <ol class="list-decimal list-inside space-y-3">
                              <li><strong>Submit Report:</strong> Fill out the missing pet report form with all details about your pet and where they were last seen.</li>
                              <li><strong>Team Review:</strong> Our team reviews your submission to ensure all information is complete and accurate.</li>
                              <li><strong>Post Approved:</strong> Once approved, your missing pet report will be posted on our website for the community to see.</li>
                              <li><strong>Community Help:</strong> Our community will help search for your pet. You can repost every 5 days if needed.</li>
                          </ol>
                      </div>
                  </div>
              </div>

              <!-- FAQ Item 4: Abuse Reporting -->
              <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                  <button onclick="toggleFAQ(this)" class="w-full flex items-center justify-between p-5 text-left hover:bg-gray-50 transition-colors duration-200">
                      <span class="font-semibold text-gray-900 pr-4">How do I report animal abuse, neglect, or stray pets?</span>
                      <i class="ph-fill ph-caret-down text-orange-400 text-xl transition-transform duration-300 flex-shrink-0"></i>
                  </button>
                  <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                      <div class="p-5 pt-0 text-gray-700 leading-relaxed">
                          <ol class="list-decimal list-inside space-y-3">
                              <li><strong>Submit Report:</strong> Fill out the report form with all details about the incident and upload supporting photos.</li>
                              <li><strong>Team Review:</strong> Our team reviews your submission and may contact you for further details or investigation.</li>
                              <li><strong>Emergency Cases:</strong> For urgent emergencies requiring immediate attention, you may visit the City Veterinary Office directly.</li>
                              <li><strong>Case Resolution:</strong> Once resolved, your report will be marked as completed. You can check status in your transactions.</li>
                          </ol>
                      </div>
                  </div>
              </div>

              <!-- FAQ Item 5: Animal Type Differences -->
              <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                  <button onclick="toggleFAQ(this)" class="w-full flex items-center justify-between p-5 text-left hover:bg-gray-50 transition-colors duration-200">
                      <span class="font-semibold text-gray-900 pr-4">What's the difference between surrendering domestic vs. wild/endangered animals?</span>
                      <i class="ph-fill ph-caret-down text-orange-400 text-xl transition-transform duration-300 flex-shrink-0"></i>
                  </button>
                  <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                      <div class="p-5 pt-0 text-gray-700 leading-relaxed">
                          <div class="space-y-4">
                              <div>
                                  <h5 class="font-semibold text-blue-800 mb-2">Domestic Animals (Cats/Dogs):</h5>
                                  <ul class="list-disc list-inside space-y-1 text-sm">
                                      <li>You bring the animal to our office</li>
                                      <li>Must schedule surrender date within 48 hours of confirmation</li>
                                      <li>Bring valid ID for verification</li>
                                      <li>Office hours: Monday-Friday, 8:00 AM - 5:00 PM</li>
                                  </ul>
                              </div>
                              <div>
                                  <h5 class="font-semibold text-orange-800 mb-2">Wild/Endangered/Other Animals:</h5>
                                  <ul class="list-disc list-inside space-y-1 text-sm">
                                      <li>Our trained team retrieves the animal from your location</li>
                                      <li>No need to schedule - we contact you for retrieval arrangement</li>
                                      <li>Do not attempt to transport these animals yourself for safety</li>
                                      <li>Includes birds, reptiles, wildlife, and other non-domestic species</li>
                                  </ul>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>

              <!-- FAQ Item 6: Donation -->
              <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                  <button onclick="toggleFAQ(this)" class="w-full flex items-center justify-between p-5 text-left hover:bg-gray-50 transition-colors duration-200">
                      <span class="font-semibold text-gray-900 pr-4">How can I support OrPAWnage through donations?</span>
                      <i class="ph-fill ph-caret-down text-orange-400 text-xl transition-transform duration-300 flex-shrink-0"></i>
                  </button>
                  <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                      <div class="p-5 pt-0 text-gray-700 leading-relaxed">
                          <p class="mb-3">Your support helps us save more lives! We accept in-kind donations of:</p>
                          <ul class="list-disc list-inside space-y-2">
                              <li><strong>Food:</strong> Dry, wet, and canned pet food</li>
                              <li><strong>Treats:</strong> Dog and cat treats</li>
                              <li><strong>Accessories:</strong> Collars, leashes, and harnesses</li>
                              <li><strong>Cat Litter:</strong> All types of cat litter</li>
                              <li><strong>Towels:</strong> Clean towels and blankets</li>
                              <li><strong>Toys:</strong> Pet toys for enrichment</li>
                          </ul>
                          <p class="mt-3"><strong>Drop-Off Location:</strong></p>
                          <p class="text-sm">Orpawnage Main Building, Angeles City<br>
                          123 Pusang Gala St, Brgy. Pampang, Angeles City<br>
                          Mon-Fri: 8AM-5PM (Weekends by appointment)</p>
                          <p class="mt-3 text-sm italic">Note: We currently do not accept monetary donations.</p>
                      </div>
                  </div>
              </div>

              <!-- FAQ Item 7: General Requirements -->
              <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                  <button onclick="toggleFAQ(this)" class="w-full flex items-center justify-between p-5 text-left hover:bg-gray-50 transition-colors duration-200">
                      <span class="font-semibold text-gray-900 pr-4">What are your adoption requirements?</span>
                      <i class="ph-fill ph-caret-down text-orange-400 text-xl transition-transform duration-300 flex-shrink-0"></i>
                  </button>
                  <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                      <div class="p-5 pt-0 text-gray-700 leading-relaxed">
                          <p class="mb-3">To ensure the best match between pets and adopters, we require:</p>
                          <ul class="list-disc list-inside space-y-2">
                              <li>Must be at least 18 years old</li>
                              <li>Valid government-issued ID</li>
                              <li>Proof of residence</li>
                              <li>Make sure you have the time, space, and care to provide</li>
                              <li>Priority is given to Angeles City residents, but open to others as well</li>
                              <li>Commitment to spay/neuter if not already done</li>
                              <li>Agreement to regular veterinary care</li>
                              <li>Ability to confirm application within 24 hours and schedule pickup within 48 hours</li>
                          </ul>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </section>
  <!-- ========== END OF FAQ SECTION ========== -->

  <script>
    function toggleFAQ(button) {
      const content = button.nextElementSibling;
      const icon = button.querySelector('i');
      const isOpen = !content.classList.contains('max-h-0');

      // Close all other FAQs
      document.querySelectorAll('.faq-content').forEach(item => {
        if (item !== content) {
          item.classList.remove('max-h-[1000px]');
          item.classList.add('max-h-0');
          item.previousElementSibling.querySelector('i').classList.remove('rotate-180');
        }
      });

      // Toggle current FAQ
      if (isOpen) {
        content.classList.remove('max-h-[1000px]');
        content.classList.add('max-h-0');
        icon.classList.remove('rotate-180');
      } else {
        content.classList.remove('max-h-0');
        content.classList.add('max-h-[1000px]');
        icon.classList.add('rotate-180');
      }
    }
  </script>
</x-layout>
