<x-layout>
  <!-- START OF THE SECTION -->
  <section class="relative min-h-screen bg-white pt-4 pb-8 sm:pt-4" id="mainContent">

    <!-- Desktop/Large screens: warm gradient + subtle pattern background -->
    <div class="hidden sm:block absolute inset-0 z-0">
      <div class="absolute inset-0 bg-gradient-to-br from-amber-50 via-orange-50 to-rose-100 animate-[gradientShift_14s_ease-in-out_infinite]"></div>
      <div class="absolute inset-0 opacity-40" style="background-image: radial-gradient(rgba(251, 191, 36, 0.25) 1px, transparent 1px); background-size: 22px 22px;"></div>
      <!-- Paw accents sprinkled like background (non-interactive) -->
      <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
        <i class="ph-fill ph-paw-print absolute text-yellow-400 opacity-30 text-7xl -top-10 left-8"></i>
        <i class="ph-fill ph-paw-print absolute text-orange-400 opacity-25 text-6xl top-6 left-1/4"></i>
        <i class="ph-fill ph-paw-print absolute text-rose-400 opacity-25 text-5xl top-10 right-1/3"></i>
        <i class="ph-fill ph-paw-print absolute text-yellow-400 opacity-20 text-8xl top-1/3 -left-6"></i>
        <i class="ph-fill ph-paw-print absolute text-orange-400 opacity-25 text-7xl top-1/2 left-1/5"></i>
        <i class="ph-fill ph-paw-print absolute text-rose-400 opacity-20 text-6xl top-2/3 left-1/2"></i>
        <i class="ph-fill ph-paw-print absolute text-yellow-400 opacity-25 text-7xl bottom-10 right-16"></i>
        <i class="ph-fill ph-paw-print absolute text-orange-400 opacity-20 text-5xl bottom-24 right-1/4"></i>
        <i class="ph-fill ph-paw-print absolute text-rose-400 opacity-25 text-6xl bottom-8 left-1/3"></i>
        <!-- Extra right-side sprinkles -->
        <i class="ph-fill ph-paw-print absolute text-yellow-400 opacity-25 text-6xl top-4 right-6"></i>
        <i class="ph-fill ph-paw-print absolute text-orange-400 opacity-20 text-5xl top-1/4 right-10"></i>
        <i class="ph-fill ph-paw-print absolute text-rose-400 opacity-25 text-7xl top-1/3 right-1/6"></i>
        <i class="ph-fill ph-paw-print absolute text-yellow-400 opacity-20 text-6xl top-1/2 right-3"></i>
        <i class="ph-fill ph-paw-print absolute text-orange-400 opacity-25 text-7xl bottom-1/3 right-8"></i>
        <i class="ph-fill ph-paw-print absolute text-rose-400 opacity-20 text-5xl bottom-1/5 right-1/12"></i>
        <i class="ph-fill ph-paw-print absolute text-yellow-400 opacity-25 text-6xl bottom-6 right-4"></i>
      </div>
    </div>
    
    <div class="relative z-10 max-w-screen-xl mx-auto px-4 md:px-8">
      @if($isPetArchived)
        <div class="mb-6 p-4 bg-gray-100 border-l-4 border-gray-400 rounded-r-lg">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <i class="ph-fill ph-warning text-gray-600 text-xl"></i>
            </div>
            <div class="ml-3">
              <p class="text-sm text-gray-800">
                <span class="font-semibold">{{ $pet->archive_reason === 'Pet has passed away' ? 'This pet is deceased. ' : '' }}This pet has been archived and is no longer available for adoption.</span>
                In the meantime, please browse other available pets for adoption.
              </p>
            </div>
          </div>
        </div>
      @elseif($isPetAdopted)
        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-400 rounded-r-lg">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <i class="ph-fill ph-check-circle text-green-600 text-xl"></i>
            </div>
            <div class="ml-3">
              <p class="text-sm text-green-800">
                <span class="font-semibold">This pet has already been adopted.</span>
                Please browse other available pets for adoption.
              </p>
            </div>
          </div>
        </div>
      @elseif($isPetSelectedForAdoption)
        <div class="mb-6 p-4 bg-blue-50 border-l-4 border-blue-400 rounded-r-lg">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <i class="ph-fill ph-info text-blue-600 text-xl"></i>
            </div>
            <div class="ml-3">
              <p class="text-sm text-blue-800">
                <span class="font-semibold">This pet is no longer accepting applications.</span>
                An adoption is currently in progress. Please browse other available pets for adoption.
              </p>
            </div>
          </div>
        </div>
      @endif

      <div class="my-6">
        <a href="{{ route('Available Pets') }}"
          class="inline-flex items-center gap-2 text-gray-600 hover:text-orange-600 transition-colors">
          <i class="ph ph-arrow-left"></i>
          <span>Back to Browsing Pets</span>
        </a>
      </div>

      <!-- Pet Header -->
      <div class="py-4 rounded-full mb-4">
        <div class="flex items-center justify-between">
          <span class="inline-flex items-center gap-2 text-black font-bold text-2xl">
             {{ strtolower($pet->pet_name) !== 'n/a' ? ucwords($pet->pet_name) : 'Unnamed' }}
          </span>
          <span class="flex items-center bg-yellow-500 text-black py-1 px-3 rounded-full text-2xl font-bold shadow-sm">
          {!! $pet->species === 'feline' ? '<i class="ph-fill ph-cat mr-1"></i> Cat' : '<i class="ph-fill ph-dog mr-1"></i> Dog' !!} #{{ $pet->pet_number }}
          </span>
        </div>
      </div>

      <!-- Global Alerts under Pet Header -->
      @if (session('success'))
      <div id="global-alert-success" class="flex items-center p-4 mb-4 text-green-800 rounded-lg bg-green-50 border-l-4 border-green-400" role="alert">
        <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
          <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
        </svg>
        <span class="sr-only">Info</span>
        <div class="ms-3 text-sm font-medium">
          {!! session('success') !!}
        </div>
        <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex items-center justify-center h-8 w-8" onclick="this.parentElement.remove()" aria-label="Close">
          <span class="sr-only">Close</span>
          <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
          </svg>
        </button>
      </div>
      @endif

      @if (session('error_request') || session('submission_error'))
      <div id="global-alert-error" class="flex items-center p-4 mb-4 text-red-800 rounded-lg bg-red-50 border-l-4 border-red-400" role="alert">
        <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
          <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
        </svg>
        <span class="sr-only">Info</span>
        <div class="ms-3 text-sm font-medium">
          {{ session('error_request') ?? session('submission_error') }}
        </div>
        <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 rounded-lg focus:ring-2 focus:ring-red-400 p-1.5 hover:bg-red-200 inline-flex items-center justify-center h-8 w-8" onclick="this.parentElement.remove()" aria-label="Close">
          <span class="sr-only">Close</span>
          <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
          </svg>
        </button>
      </div>
      @endif

      <!-- TOP SECTION: Pet Image (Left) + Pet Details (Right) -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start mb-10">
        <!-- LEFT: Pet Image -->
        <div class="md:col-span-1">
          <div class="overflow-hidden rounded-lg shadow-md h-fit cursor-pointer" onclick="openImageModal('{{ asset('storage/' . ($pet->image_path ?? 'pet-images/catdog.svg')) }}', '{{ strtolower($pet->pet_name) !== 'n/a' ? ucwords($pet->pet_name) : 'Unnamed' }}')">
            <img src="{{ asset('storage/' . ($pet->image_path ?? 'pet-images/catdog.svg')) }}" alt="Pet Image" class="w-full h-auto max-h-[500px] object-cover transition-transform duration-500 hover:scale-105 {{ $pet->archived_at ? 'grayscale opacity-60' : '' }}" />
          </div>
        </div>

        <!-- RIGHT: Pet Details Cards -->
        <div class="md:col-span-2">
          @if($hasPendingApplication)
          <div class="mb-4 p-4 bg-red-100 border-l-4 border-red-400 rounded-r-lg">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="ph-fill ph-warning text-red-500 text-xl"></i>
              </div>
              <div class="ml-3">
                <p class="text-sm text-yellow-700">
                  You currently have an ongoing adoption application.
                  <a href="/transactions/adoption-status" class="font-medium underline text-red-700 hover:text-red-600">View your current application</a>.
                  Please wait until it's completed or rejected before submitting a new request.
                </p>
              </div>
            </div>
          </div>
          @endif

          @if($applicationLimitReached)
          <div class="mb-4 p-4 bg-yellow-100 border-l-4 border-yellow-400 rounded-r-lg">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="ph-fill ph-warning text-yellow-600 text-xl"></i>
              </div>
              <div class="ml-3">
                <p class="text-sm text-yellow-800">
                  <span class="font-semibold">This pet is no longer accepting applications at the moment.</span> In the meantime, please browse other available pets for adoption.
                </p>
              </div>
            </div>
          </div>
          @endif

          <div class="mb-4">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center mb-4">
              <i class="ph-fill ph-paw-print mr-2 text-orange-500"></i>Pet Details
            </h3>
            <div class="flex flex-wrap gap-2 mb-4">
              @php
              $timeAgo = \Carbon\Carbon::parse($pet->created_at)->diffForHumans();
              $applicantCount = \App\Models\AdoptionApplication::where('pet_id', $pet->id)
              ->whereNotIn('status', ['archived', 'rejected', 'cancelled', 'picked up', 'adoption on-going'])
              ->count();
              @endphp
              <span class="bg-black/10 text-gray-700 text-sm px-4 py-2 rounded-full flex items-center">
                <i class="ph-fill ph-clock mr-1.5 text-base"></i> Added {{ $timeAgo }}
              </span>
              <span class="bg-green-100 text-green-700 text-sm px-4 py-2 rounded-full flex items-center font-medium">
                <i class="ph-fill ph-users mr-1.5 text-base"></i> {{ $applicantCount }} {{ $applicantCount === 1 ? 'Applicant' : 'Applicants' }} on Waiting List
              </span>
            </div>
          </div>

          <!-- Pet Details Grid -->
          <div class="grid grid-cols-2 gap-3">
            <!-- Species Card -->
            @php
            $speciesIcon = match ($pet->species) {
            'canine' => 'dog',
            'feline' => 'cat',
            default => 'paw-print'
            };
            @endphp
            <div class="relative bg-blue-50 text-blue-800 p-4 rounded-xl border border-blue-100 shadow-sm overflow-hidden hover:shadow-md transition-shadow">
              <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
                <i class="ph-fill ph-paw-print absolute text-blue-300 opacity-10 text-3xl -top-2 -right-2"></i>
              </div>
              <div class="relative z-10">
                <p class="text-xs font-medium text-blue-600 flex items-center mb-2">
                  <i class="ph-fill ph-{{ $speciesIcon }} mr-1"></i> Species
                </p>
                <p class="font-semibold text-lg">{{ ucfirst($pet->species) }}</p>
              </div>
            </div>

            <!-- Breed Card (if exists) -->
            @if(!empty($pet->breed))
            <div class="relative bg-teal-50 text-teal-800 p-4 rounded-xl border border-teal-100 shadow-sm overflow-hidden hover:shadow-md transition-shadow">
              <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
                <i class="ph-fill ph-paw-print absolute text-teal-300 opacity-10 text-3xl -top-2 -right-2"></i>
              </div>
              <div class="relative z-10">
                <p class="text-xs font-medium text-teal-600 flex items-center mb-2">
                  <i class="ph-fill ph-paw-print mr-1"></i> Breed
                </p>
                <p class="font-semibold text-lg">{{ ucfirst($pet->breed) }}</p>
              </div>
            </div>
            @endif

            <!-- Age Card -->
            <div class="relative bg-purple-50 text-purple-800 p-4 rounded-xl border border-purple-100 shadow-sm overflow-hidden hover:shadow-md transition-shadow">
              <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
                <i class="ph-fill ph-paw-print absolute text-purple-300 opacity-10 text-3xl -top-2 -right-2"></i>
              </div>
              <div class="relative z-10">
                <p class="text-xs font-medium text-purple-600 flex items-center mb-2">
                  <i class="ph-fill ph-cake mr-1"></i> Age
                </p>
                <p class="font-semibold text-lg">
                  {{ $pet->formatted_age }} {{ $pet->formatted_age == 1 ? Str::singular($pet->age_unit) : Str::plural($pet->age_unit) }}
                </p>
              </div>
            </div>

            <!-- Sex Card -->
            <div class="relative {{ $pet->sex == 'male' ? 'bg-blue-50 text-blue-800 border-blue-100' : 'bg-pink-50 text-pink-800 border-pink-100' }} p-4 rounded-xl border shadow-sm overflow-hidden hover:shadow-md transition-shadow">
              <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
                <i class="ph-fill ph-paw-print absolute {{ $pet->sex == 'male' ? 'text-blue-300' : 'text-pink-300' }} opacity-10 text-3xl -top-2 -right-2"></i>
              </div>
              <div class="relative z-10">
                <p class="text-xs font-medium {{ $pet->sex == 'male' ? 'text-blue-600' : 'text-pink-600' }} flex items-center mb-2">
                  <i class="ph-fill ph-{{ $pet->sex == 'male' ? 'gender-male' : 'gender-female' }} mr-1"></i> Sex
                </p>
                <p class="font-semibold text-lg">{{ ucfirst($pet->sex) }}</p>
              </div>
            </div>

            <!-- Reproductive Status Card -->
            @php
            $isNeutered = $pet->reproductive_status === 'neutered';
            $isIntact = $pet->reproductive_status === 'intact';
            $isCanine = $pet->species === 'canine';
            $isFeline = $pet->species === 'feline';

            $bgClass = $isNeutered ? 'bg-green-50 text-green-800 border-green-100' : 'bg-amber-50 text-amber-800 border-amber-100';
            $textColor = $isNeutered ? 'text-green-600' : 'text-amber-600';
            $accentColor = $isNeutered ? 'text-green-300' : 'text-amber-300';
            $icon = match (true) {
            $isNeutered => 'scissors',
            $isIntact && $isCanine => 'dog',
            $isIntact && $isFeline => 'cat',
            default => 'question'
            };
            @endphp
            <div class="relative {{ $bgClass }} p-4 rounded-xl border shadow-sm overflow-hidden hover:shadow-md transition-shadow">
              <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
                <i class="ph-fill ph-paw-print absolute {{ $accentColor }} opacity-10 text-3xl -top-2 -right-2"></i>
              </div>
              <div class="relative z-10">
                <p class="text-xs font-medium {{ $textColor }} flex items-center mb-2">
                  <i class="ph-fill ph-{{ $icon }} mr-1"></i> Reproductive
                </p>
                <p class="font-semibold text-lg">{{ ucfirst($pet->reproductive_status) }}</p>
              </div>
            </div>

            <!-- Color Card -->
            <div class="relative bg-indigo-50 text-indigo-800 p-4 rounded-xl border border-indigo-100 shadow-sm overflow-hidden hover:shadow-md transition-shadow">
              <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
                <i class="ph-fill ph-paw-print absolute text-indigo-300 opacity-10 text-3xl -top-2 -right-2"></i>
              </div>
              <div class="relative z-10">
                <p class="text-xs font-medium text-indigo-600 flex items-center mb-2">
                  <i class="ph-fill ph-palette mr-1"></i> Color
                </p>
                <p class="font-semibold text-lg">{{ ucfirst($pet->color) }}</p>
              </div>
            </div>

            <!-- Source Card -->
            <div class="relative bg-gray-50 text-gray-800 p-4 rounded-xl border border-gray-200 shadow-sm overflow-hidden hover:shadow-md transition-shadow">
              <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
                <i class="ph-fill ph-paw-print absolute text-gray-300 opacity-10 text-3xl -top-2 -right-2"></i>
              </div>
              <div class="relative z-10">
                <p class="text-xs font-medium text-gray-600 flex items-center mb-2">
                  <i class="ph-fill ph-buildings mr-1"></i> Source
                </p>
                <p class="font-semibold text-lg">{{ ucfirst($pet->source) }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ADOPTION PROCESS SECTION - Full Width Below -->
      <div class="mb-10">
        <div class="text-center mb-8">
          <h3 class="text-2xl font-bold text-gray-800">
            <i class="ph-fill ph-clipboard-text text-orange-500 mr-2"></i>Adoption Process
          </h3>
        </div>

        <!-- Process Steps Grid (from adopt-a-pet) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
          <!-- Step 1 -->
          <div class="group">
            <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
              <div class="flex items-center gap-4 mb-4">
                <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">1</div>
                <h4 class="font-semibold text-lg leading-tight">Submit Application</h4>
              </div>
              <p class="text-sm text-gray-700">Complete the adoption form with accurate information. You can only have one active application at a time.</p>
            </div>
          </div>

          <!-- Step 2 -->
          <div class="group">
            <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
              <div class="flex items-center gap-4 mb-4">
                <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">2</div>
                <h4 class="font-semibold text-lg leading-tight">Confirm (24h)</h4>
              </div>
              <p class="text-sm text-gray-700">Check your email and confirm within <strong>24 hours</strong> or application auto-cancels.</p>
            </div>
          </div>

          <!-- Step 3 -->
          <div class="group">
            <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
              <div class="flex items-center gap-4 mb-4">
                <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">3</div>
                <h4 class="font-semibold text-lg leading-tight">Background Review</h4>
              </div>
              <p class="text-sm text-gray-700">Our team reviews your application. Priority given to Angeles City residents.</p>
            </div>
          </div>

          <!-- Step 4 -->
          <div class="group">
            <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
              <div class="flex items-center gap-4 mb-4">
                <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">4</div>
                <h4 class="font-semibold text-lg leading-tight">Schedule Pickup (48h)</h4>
              </div>
              <p class="text-sm text-gray-700">Schedule pickup date within <strong>48 hours</strong> or application auto-cancels.</p>
            </div>
          </div>

          <!-- Step 5 -->
          <div class="group">
            <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
              <div class="flex items-center gap-4 mb-4">
                <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">5</div>
                <h4 class="font-semibold text-lg leading-tight">Visit & Verify</h4>
              </div>
              <p class="text-sm text-gray-700">Bring valid ID and transaction number. We'll discuss your pet's care requirements.</p>
            </div>
          </div>

          <!-- Step 6 -->
          <div class="group">
            <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
              <div class="flex items-center gap-4 mb-4">
                <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">6</div>
                <h4 class="font-semibold text-lg leading-tight">Documentation</h4>
              </div>
              <p class="text-sm text-gray-700">Official photo with your pet taken. Health card provided. Featured on our pages.</p>
            </div>
          </div>

          <!-- Step 7 -->
          <div class="group">
            <div class="h-full bg-yellow-300 rounded-lg p-6 text-gray-800 shadow-md hover:shadow-lg transition-shadow">
              <div class="flex items-center gap-4 mb-4">
                <div class="w-10 h-10 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0">7</div>
                <h4 class="font-semibold text-lg leading-tight">Post-Adoption</h4>
              </div>
              <p class="text-sm text-gray-700">Our team visits to ensure your new pet is happy and well-cared for.</p>
            </div>
          </div>

          <!-- Tip Card -->
          <div class="md:col-span-2 lg:col-span-4">
            <div class="h-full bg-pink-500/10 border border-pink-400 rounded-lg p-6 text-pink-700 shadow-md">
              <div class="flex items-center gap-4">
                <i class="ph-fill ph-heart text-2xl mt-1 flex-shrink-0"></i>
                <div>
                  <h4 class="font-semibold text-lg mb-2">Ready to Give Love?</h4>
                  <p class="text-sm text-pink-700">Check your emails, meet deadlines, and bring required documents. Young kittens/puppies (3 months or younger) can go home immediately!</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ADOPTION FORM -->
      <div class="relative p-6 rounded-xl bg-gray-50 border border-gray-300 shadow-md overflow-hidden">
        <!-- Paw Accents -->
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
          <i class="ph-fill ph-paw-print absolute text-yellow-400 opacity-15 text-4xl -top-6 left-8"></i>
          <i class="ph-fill ph-paw-print absolute text-orange-400 opacity-10 text-3xl top-10 right-12"></i>
          <i class="ph-fill ph-paw-print absolute text-rose-400 opacity-10 text-4xl bottom-8 left-16"></i>
          <i class="ph-fill ph-paw-print absolute text-yellow-400 opacity-15 text-3xl bottom-4 right-8"></i>
          <i class="ph-fill ph-paw-print absolute text-orange-400 opacity-10 text-2xl top-20 left-24"></i>
          <i class="ph-fill ph-paw-print absolute text-rose-400 opacity-10 text-3xl bottom-16 right-20"></i>
        </div>

        <div class="relative z-10">
          <h3 class="text-lg font-semibold text-gray-800 mb-6 flex items-center">
            <i class="ph-fill ph-clipboard-text mr-2 text-orange-500"></i>Adoption Application Form
          </h3>

          <form method="POST" action="/services/{{ $pet->slug }}/adoption-form" id="applicationForm" enctype="multipart/form-data" data-preview-enabled="true" data-form-type="adoption">
            @csrf

            @guest
            <x-login-required-banner />
            @endguest

            <!-- Step 1: Personal Information -->
            <div class="mb-8">
              <h4 class="text-md font-medium text-gray-700 mb-4 flex items-center">
                <i class="ph-fill ph-user-circle mr-2"></i>Personal Information
              </h4>
              <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-600 mb-2">Full Name</label>
                  <input type="text" name="full_name" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" placeholder="Your full name" value="{{ old('full_name') }}" required />
                  <x-form-error name="full_name" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-600 mb-2">Email</label>
                  @guest
                  <input type="email" name="email" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm" placeholder="Your email" value="{{ old('email') }}" required />
                  @endguest
                  @auth
                  <input type="email" name="email" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm bg-gray-100" placeholder="Your email" value="{{ auth()->user()->email }}" readonly required />
                  @endauth
                  <x-form-error name="email" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-600 mb-2">Birthdate</label>
                  <input type="date" name="birthdate" id="birthdate" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" value="{{ old('birthdate') }}" required max="{{ date('Y-m-d') }}" onchange="calculateAge(this.value)" />
                  <x-form-error name="birthdate" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-600 mb-2">Age</label>
                  <input type="number" name="age" id="age" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm bg-gray-100" placeholder="Auto-calculated" value="{{ old('age') }}" readonly required />
                  <x-form-error name="age" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-600 mb-2">Contact Number</label>
                  <input type="text" name="contact_number" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" pattern="^09\d{9}$" maxlength="11" placeholder="Your contact number (e.g., 09123456789)" value="{{ old('contact_number') }}" required />
                  <x-form-error name="contact_number" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-600 mb-2">Address</label>
                  <input type="text" name="address" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" placeholder="Your residential address" value="{{ old('address') }}" required />
                  <x-form-error name="address" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-600 mb-2">Civil Status</label>
                  <select name="civil_status" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" required>
                    <option value="" disabled {{ old('civil_status') ? '' : 'selected' }}>Select status</option>
                    <option value="Single" {{ old('civil_status')=='Single' ? 'selected' : '' }}>Single</option>
                    <option value="Married" {{ old('civil_status')=='Married' ? 'selected' : '' }}>Married</option>
                    <option value="Divorced" {{ old('civil_status')=='Divorced' ? 'selected' : '' }}>Divorced</option>
                  </select>
                  <x-form-error name="civil_status" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-600 mb-2">Citizenship</label>
                  <input type="text" name="citizenship" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" placeholder="Your citizenship" value="{{ old('citizenship') }}" required />
                  <x-form-error name="citizenship" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-600 mb-2">Occupation</label>
                  <input type="text" name="occupation" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" placeholder="Your occupation" value="{{ old('occupation') }}" required />
                  <x-form-error name="occupation" />
                </div>
              </div>
            </div>

            <!-- Step 2: Pet-related Questions -->
            <div class="mb-8">
              <h4 class="text-md font-medium text-gray-700 mb-4 flex items-center">
                <i class="ph-fill ph-paw-print mr-2"></i>Pet Information
              </h4>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-600 mb-2">Why do you want to adopt?</label>
                  <textarea name="reason_for_adoption" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" rows="8" placeholder="Explain why you want to adopt this pet" required>{{ old('reason_for_adoption') }}</textarea>
                  <x-form-error name="reason_for_adoption" />
                </div>
                <div class="flex flex-col gap-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-600 mb-2">Do you visit a Veterinarian?</label>
                    <select name="visit_veterinarian" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" required>
                      <option value="" disabled {{ old('visit_veterinarian') ? '' : 'selected' }}>Select option</option>
                      <option value="Yes" {{ old('visit_veterinarian')=='Yes' ? 'selected' : '' }}>Yes</option>
                      <option value="No" {{ old('visit_veterinarian')=='No' ? 'selected' : '' }}>No</option>
                      <option value="Sometimes" {{ old('visit_veterinarian')=='Sometimes' ? 'selected' : '' }}>Sometimes</option>
                    </select>
                    <x-form-error name="visit_veterinarian" />
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-600 mb-2">Do you have any pet(s) in your house? How many?</label>
                    <input type="number" name="existing_pets" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-300 focus:border-orange-400" placeholder="Number of pets you currently have" value="{{ old('existing_pets') }}" required />
                    <x-form-error name="existing_pets" />
                  </div>
                </div>
              </div>
            </div>

            <!-- Step 3: Documents -->
            <div class="mb-8">
              <h4 class="text-md font-medium text-gray-700 mb-4 flex items-center">
                <i class="ph-fill ph-identification-card mr-2"></i>Documents
              </h4>
              
              <!-- Privacy Notice for Valid ID -->
              <div class="mb-4 p-4 bg-blue-50 border-l-4 border-blue-400 rounded-r-lg">
                <div class="flex items-start">
                  <div class="flex-shrink-0">
                    <i class="ph-fill ph-shield-check text-blue-600 text-xl"></i>
                  </div>
                  <div class="ml-3">
                    <h5 class="text-sm font-semibold text-blue-800 mb-1">Your Privacy is Protected</h5>
                    <p class="text-xs text-blue-700 leading-relaxed">
                      Your ID is used solely for identity verification and eligibility confirmation. We do not share, sell, or use your ID for any other purpose. All documents are securely stored and handled in accordance with our <a href="/privacy-policy" class="underline font-medium hover:text-blue-900" target="_blank">Privacy Policy</a>.
                    </p>
                  </div>
                </div>
              </div>

              <div>
                <div class="flex justify-between items-center mb-2">
                  <label class="block text-sm font-medium text-gray-600">Upload Image of Valid ID (max 15MB) <span class="text-red-500">*</span></label>
                  <button type="button" onclick="openValidIdModal()" class="text-sm text-orange-600 hover:text-orange-700 font-medium cursor-pointer">View Accepted Valid IDs</button>
                </div>
                <input type="file" name="valid_id" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100" accept="image/*" required />
                <x-form-error name="valid_id" />
              </div>
            </div>

            <!-- Step 4: Oath & Submit -->
            <div class="mb-8">
              <div class="p-4 bg-orange-50 rounded-lg border border-orange-100 mb-4">
                <h4 class="text-sm font-medium text-orange-800 mb-3 flex items-center">
                  <i class="ph-fill ph-hand-palm mr-2"></i>Oath Declaration
                </h4>
                <div class="text-sm text-gray-700 leading-relaxed">
                  I, <span id="inserted_name" class="font-semibold text-orange-600">[Your Full Name]</span>, do solemnly swear that I will take good care of my adopted pet, and he/she will not stray in the street again. I will take him/her to a veterinarian for regular check-ups and/or vaccination.
                  <br><br>
                  Issued this <span id="oath_day" class="font-semibold text-orange-600">[Day]</span> day of <span id="oath_month" class="font-semibold text-orange-600">[Month]</span>, 20<span id="oath_year" class="font-semibold text-orange-600">[YY]</span>, at the Orpawnage Angeles Main Office - Animal Shelter, Angeles City Pampanga.
                </div>
              </div>

              <!-- Terms and Conditions Agreement -->
              <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                <div class="flex items-start gap-3">
                  <input type="checkbox" name="terms_agreement" id="terms_agreement" class="mt-1 w-4 h-4 text-orange-500 bg-orange-200 border-orange-300 rounded focus:ring-orange-500 focus:ring-2" required />
                  <label for="terms_agreement" class="text-sm text-gray-700 leading-relaxed">
                    I have read and agree to the <a href="/terms-and-conditions" target="_blank" class="text-orange-600 hover:text-orange-700 font-medium underline">Terms and Conditions</a> and <a href="/privacy-policy" target="_blank" class="text-orange-600 hover:text-orange-700 font-medium underline">Privacy Policy</a> of OrPAWnage. I understand that the information I provide will be used solely for processing my adoption application and verifying my eligibility.
                  </label>
                </div>
                <x-form-error name="terms_agreement" />
              </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end">
              @auth
              @if($applicationLimitReached)
              <button type="button" disabled class="px-6 py-3 bg-gray-400 text-white text-sm font-medium rounded-lg flex items-center justify-center shadow-md cursor-not-allowed">
                <i class="ph-fill ph-x-circle mr-2"></i>Application Limit Reached
              </button>
              @else
              <button type="submit" id="submitAdoption" class="px-6 py-3 bg-orange-500 text-white text-sm font-medium rounded-lg hover:bg-yellow-400 hover:text-black transition duration-300 flex items-center justify-center shadow-md hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
                <i class="ph-fill ph-paw-print mr-2"></i>Submit Adoption Request
              </button>
              @endif
              @endauth

              @guest
              <button type="button" disabled class="px-6 py-3 bg-gray-500 text-white text-sm font-medium rounded-lg flex items-center justify-center shadow-md cursor-not-allowed">
                <i class="ph-fill ph-paw-print mr-2"></i>Login to Submit
              </button>
              @endguest
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Valid ID Modal -->
  <div id="validIdModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center px-1">
    <div class="bg-white p-6 rounded-lg shadow-lg max-w-md w-full space-y-4 relative max-h-[90vh] overflow-y-auto">
      <button onclick="closeValidIdModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
        <i class="ph-fill ph-x text-xl"></i>
      </button>
      <h2 class="text-xl font-semibold">Accepted Valid IDs</h2>
      <div class="text-sm text-gray-600 space-y-4">
        <div>
          <strong class="block mb-2">Primary IDs:</strong>
          <ul class="list-disc list-inside ml-4 space-y-1">
            <li>Philippine Identification (PhilID/ePhilID)</li>
            <li>Passport</li>
            <li>Driver's License</li>
            <li>UMID</li>
            <li>PRC ID</li>
            <li>Voter's ID</li>
          </ul>
        </div>
        <div>
          <strong class="block mb-2">Secondary IDs:</strong>
          <ul class="list-disc list-inside ml-4 space-y-1">
            <li>PhilHealth ID</li>
            <li>Postal ID</li>
            <li>Senior Citizen ID</li>
            <li>PWD ID</li>
            <li>School ID</li>
            <li>TIN</li>
            <li>Company ID</li>
            <li>Baptismal Certificate</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <!-- Full Image View Modal -->
  <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 z-50 hidden flex items-center justify-center p-4">
    <div class="relative w-auto">
      <img id="modalImage" src="" alt="Full size pet image" class="w-full h-auto max-h-[90vh] object-contain rounded-lg {{ $pet->archived_at ? 'grayscale' : '' }}">
      <div class="text-center mt-2 text-white">
        <span id="imageCaption" class="text-lg"></span>
      </div>
    </div>
  </div>

  <!-- Minor Age Modal -->
  <div id="minorAgeModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center px-1">
    <div class="bg-white p-6 rounded-lg shadow-lg max-w-md w-full space-y-4 relative max-h-[90vh] overflow-y-auto">
      <button onclick="closeMinorAgeModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
        <i class="ph-fill ph-x text-xl"></i>
      </button>
      <h2 class="text-xl font-semibold">Assistance Required</h2>
      <div class="text-sm text-gray-600 space-y-2">
        <p>Since you are under 18 years old, you will need assistance from a parent or guardian to proceed with the application.</p>
      </div>
      <div class="flex justify-end">
        <button onclick="closeMinorAgeModal()" class="px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-yellow-400 hover:text-black transition">OK</button>
      </div>
    </div>
  </div>

  <script>
    function getOrdinal(n) {
      const s = ["th", "st", "nd", "rd"], v = n % 100;
      return n + (s[(v - 20) % 10] || s[v] || s[0]);
    }

    document.addEventListener('DOMContentLoaded', function () {
      const fullNameInput = document.querySelector('input[name="full_name"]');
      const oathNameSpan = document.getElementById('inserted_name');
      const birthdateInput = document.getElementById('birthdate');
      const termsCheckbox = document.getElementById('terms_agreement');
      const submitBtn = document.getElementById('submitAdoption');

      if (fullNameInput && oathNameSpan) {
        if (fullNameInput.value) {
          oathNameSpan.textContent = fullNameInput.value;
        }
        fullNameInput.addEventListener('input', () => {
          oathNameSpan.textContent = fullNameInput.value.trim() || '[Your Full Name]';
        });
      }

      const today = new Date();
      const oathDay = document.getElementById('oath_day');
      const oathMonth = document.getElementById('oath_month');
      const oathYear = document.getElementById('oath_year');
      if (oathDay) oathDay.textContent = getOrdinal(today.getDate());
      if (oathMonth) oathMonth.textContent = today.toLocaleString('default', { month: 'long' });
      if (oathYear) oathYear.textContent = String(today.getFullYear()).slice(-2);

      if (birthdateInput && birthdateInput.value) {
        calculateAge(birthdateInput.value);
      }

      if (termsCheckbox && submitBtn) {
        submitBtn.disabled = !termsCheckbox.checked;
        termsCheckbox.addEventListener('change', () => {
          submitBtn.disabled = !termsCheckbox.checked;
        });
      }
    });

    function calculateAge(birthdate) {
      if (!birthdate) return;
      const today = new Date();
      const birthDate = new Date(birthdate);
      let age = today.getFullYear() - birthDate.getFullYear();
      const monthDiff = today.getMonth() - birthDate.getMonth();
      if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
      }
      const ageInput = document.getElementById('age');
      if (ageInput) {
        ageInput.value = age;
      }
      if (age < 18) {
        const modal = document.getElementById('minorAgeModal');
        if (modal) {
          modal.classList.remove('hidden');
        }
      }
    }

    function closeMinorAgeModal() {
      const modal = document.getElementById('minorAgeModal');
      if (modal) {
        modal.classList.add('hidden');
      }
    }

    function openImageModal(imageSrc, caption) {
      const modal = document.getElementById('imageModal');
      const modalImage = document.getElementById('modalImage');
      const imageCaption = document.getElementById('imageCaption');
      if (modal && modalImage && imageCaption) {
        modalImage.src = imageSrc;
        imageCaption.textContent = caption;
        modal.classList.remove('hidden');
      }
    }

    function openValidIdModal() {
      const modal = document.getElementById('validIdModal');
      if (modal) {
        modal.classList.remove('hidden');
      }
    }

    function closeValidIdModal() {
      const modal = document.getElementById('validIdModal');
      if (modal) {
        modal.classList.add('hidden');
      }
    }

    document.addEventListener('click', function(e) {
      const imageModal = document.getElementById('imageModal');
      const validIdModal = document.getElementById('validIdModal');
      if (e.target === imageModal) {
        imageModal.classList.add('hidden');
      }
      if (e.target === validIdModal) {
        validIdModal.classList.add('hidden');
      }
    });

    // PREVIEW
    document.addEventListener('DOMContentLoaded', function() {
      const form = document.querySelector('form[data-preview-enabled]');
      if (!form) return;

      // Create preview modal HTML
      const modalHTML = `
        <div id="previewModal" class="fixed inset-0 bg-black bg-opacity-75 z-[60] hidden flex items-center justify-center p-4">
          <div class="bg-white rounded-xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden flex flex-col">
            <!-- Modal Header -->
            <div class="bg-orange-500 text-white px-6 py-4 flex items-center justify-between">
              <h2 class="text-xl font-bold flex items-center">
                <i class="ph-fill ph-eye mr-2"></i>Review Your Submission
              </h2>
              <button type="button" onclick="closePreviewModal()" class="text-white hover:text-gray-200 transition">
                <i class="ph-fill ph-x text-2xl"></i>
              </button>
            </div>

            <!-- Important Notice -->
            <div class="px-6 py-4 bg-yellow-50 border-b border-yellow-200">
              <div class="flex items-start gap-3">
                <i class="ph-fill ph-warning text-yellow-600 text-2xl flex-shrink-0 mt-1"></i>
                <div>
                  <h3 class="font-semibold text-yellow-800 mb-1">Please Review Carefully</h3>
                  <p class="text-sm text-yellow-700 leading-relaxed">
                    Once submitted, you <strong>cannot edit</strong> this information. Please verify all details are correct. 
                    If you need to make changes after submission, you'll need to cancel and resubmit your application.
                  </p>
                </div>
              </div>
            </div>

            <!-- Modal Body with Preview Content -->
            <div id="previewContent" class="flex-1 overflow-y-auto px-6 py-4">
              <!-- Content will be dynamically inserted here -->
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-between gap-4">
              <button type="button" onclick="closePreviewModal()" 
                class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium flex items-center gap-2">
                <i class="ph-fill ph-arrow-left"></i>
                Go Back & Edit
              </button>
              <button type="button" onclick="confirmAndSubmit()" 
                class="px-6 py-3 bg-orange-500 text-white rounded-lg hover:bg-yellow-400 hover:text-black transition font-medium flex items-center gap-2 shadow-md hover:shadow-lg">
                <i class="ph-fill ph-check-circle"></i>
                Confirm & Submit
              </button>
            </div>
          </div>
        </div>
      `;

      // Insert modal into body
      document.body.insertAdjacentHTML('beforeend', modalHTML);

      // Override form submission
      const originalSubmitButton = form.querySelector('button[type="submit"]');
      if (!originalSubmitButton) return;

      originalSubmitButton.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Validate form first
        if (!form.checkValidity()) {
          form.reportValidity();
          return;
        }

        // Show preview modal
        openPreviewModal();
      });
    });

    function openPreviewModal() {
      const form = document.querySelector('form[data-preview-enabled]');
      const modal = document.getElementById('previewModal');
      const content = document.getElementById('previewContent');
      
      if (!form || !modal || !content) return;

      // Generate preview content based on form type
      const formType = form.getAttribute('data-form-type');
      let previewHTML = '';

      switch(formType) {
        case 'adoption':
          previewHTML = generateAdoptionPreview(form);
          break;
        case 'surrender':
          previewHTML = generateSurrenderPreview(form);
          break;
        case 'missing':
          previewHTML = generateMissingPreview(form);
          break;
        case 'abuse':
          previewHTML = generateAbusePreview(form);
          break;
      }

      content.innerHTML = previewHTML;
      modal.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
    }

    // Close preview modal
    function closePreviewModal() {
      const modal = document.getElementById('previewModal');
      if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
      }
    }

    // Confirm and actually submit the form
    function confirmAndSubmit() {
      const form = document.querySelector('form[data-preview-enabled]');
      const confirmButton = document.querySelector('#previewModal button[onclick="confirmAndSubmit()"]');
      
      if (!form) return;

      // Disable the confirm button and show loading state
      if (confirmButton) {
        confirmButton.disabled = true;
        confirmButton.classList.add('opacity-50', 'cursor-not-allowed');
        confirmButton.innerHTML = `
          <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          Submitting...
        `;
      }

      // Disable the back button as well
      const backButton = document.querySelector('#previewModal button[onclick="closePreviewModal()"]');
      if (backButton) {
        backButton.disabled = true;
        backButton.classList.add('opacity-50', 'cursor-not-allowed');
      }

      // Remove the preview prevention and submit
      form.removeAttribute('data-preview-enabled');
      form.submit();
    }

    // Helper function to create preview sections
    function createPreviewSection(title, icon, fields) {
      let html = `
        <div class="mb-6">
          <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center">
            <i class="ph-fill ph-${icon} mr-2 text-orange-500"></i>${title}
          </h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      `;

      fields.forEach(field => {
        const fullWidth = field.fullWidth ? 'md:col-span-2' : '';
        html += `
          <div class="${fullWidth}">
            <p class="text-sm font-medium text-gray-600 mb-1">${field.label}</p>
            <p class="text-base text-gray-900 bg-gray-50 px-3 py-2 rounded border border-gray-200">${field.value || 'Not provided'}</p>
          </div>
        `;
      });

      html += `
          </div>
        </div>
      `;

      return html;
    }

    // Helper function to preview files
    function createFilePreview(label, inputName, maxPreview = 3) {
      const input = document.querySelector(`input[name="${inputName}"], input[name="${inputName}[]"]`);
      if (!input || !input.files || input.files.length === 0) {
        return `
          <div class="mb-4">
            <p class="text-sm font-medium text-gray-600 mb-2">${label}</p>
            <p class="text-sm text-gray-500 italic">No files uploaded</p>
          </div>
        `;
      }

      let html = `
        <div class="mb-4">
          <p class="text-sm font-medium text-gray-600 mb-2">${label} (${input.files.length} file${input.files.length > 1 ? 's' : ''})</p>
          <div class="grid grid-cols-3 gap-2">
      `;

      const filesToShow = Math.min(input.files.length, maxPreview);
      for (let i = 0; i < filesToShow; i++) {
        const file = input.files[i];
        if (file.type.startsWith('image/')) {
          const url = URL.createObjectURL(file);
          html += `
            <div class="relative">
              <img src="${url}" class="w-full h-24 object-cover rounded border border-gray-300" />
              <span class="absolute bottom-1 right-1 bg-black bg-opacity-50 text-white text-xs px-1 rounded">${i + 1}</span>
            </div>
          `;
        } else {
          html += `
            <div class="flex items-center justify-center h-24 bg-gray-100 rounded border border-gray-300">
              <i class="ph-fill ph-file text-gray-400 text-3xl"></i>
            </div>
          `;
        }
      }

      if (input.files.length > maxPreview) {
        html += `
          <div class="flex items-center justify-center h-24 bg-gray-100 rounded border border-gray-300">
            <span class="text-sm text-gray-600">+${input.files.length - maxPreview} more</span>
          </div>
        `;
      }

      html += `
          </div>
        </div>
      `;

      return html;
    }

    // Generate adoption form preview
    function generateAdoptionPreview(form) {
      const formData = new FormData(form);
      
      let html = createPreviewSection('Personal Information', 'user-circle', [
        { label: 'Full Name', value: formData.get('full_name') },
        { label: 'Email', value: formData.get('email') },
        { label: 'Birthdate', value: formData.get('birthdate') },
        { label: 'Age', value: formData.get('age') },
        { label: 'Contact Number', value: formData.get('contact_number') },
        { label: 'Address', value: formData.get('address') },
        { label: 'Civil Status', value: formData.get('civil_status') },
        { label: 'Citizenship', value: formData.get('citizenship') },
        { label: 'Occupation', value: formData.get('occupation') }
      ]);

      html += createPreviewSection('Pet Information', 'paw-print', [
        { label: 'Reason for Adoption', value: formData.get('reason_for_adoption'), fullWidth: true },
        { label: 'Visit Veterinarian', value: formData.get('visit_veterinarian') },
        { label: 'Existing Pets', value: formData.get('existing_pets') }
      ]);

      html += createFilePreview('Valid ID', 'valid_id', 1);

      return html;
    }

    // Generate surrender form preview
    function generateSurrenderPreview(form) {
      const formData = new FormData(form);
      
      let html = createPreviewSection('Your Information', 'user-circle', [
        { label: 'Full Name', value: formData.get('full_name') },
        { label: 'Email', value: formData.get('email') },
        { label: 'Birthdate', value: formData.get('birthdate') },
        { label: 'Age', value: formData.get('age') },
        { label: 'Contact Number', value: formData.get('contact_number') },
        { label: 'Address', value: formData.get('address') },
        { label: 'Civil Status', value: formData.get('civil_status') },
        { label: 'Citizenship', value: formData.get('citizenship') }
      ]);

      html += createPreviewSection('Animal Information', 'paw-print', [
        { label: 'Animal Type', value: formData.get('animal_type') === 'domestic' ? 'Domestic Animal (Cat/Dog)' : 'Wild/Endangered/Other Animal' },
        { label: 'Species', value: formData.get('species') },
        { label: 'Pet Name', value: formData.get('pet_name') || 'Not provided' },
        { label: 'Breed', value: formData.get('breed') || 'Not provided' },
        { label: 'Sex', value: formData.get('sex') },
        { label: 'Reason for Surrendering', value: formData.get('reason'), fullWidth: true }
      ]);

      html += createFilePreview('Valid ID', 'valid_id', 1);
      html += createFilePreview('Animal Photos', 'animal_photos[]', 5);

      return html;
    }

    // Generate missing pet form preview
    function generateMissingPreview(form) {
      const formData = new FormData(form);
      
      let html = createPreviewSection('Your Information', 'user-circle', [
        { label: 'Your Name', value: formData.get('owner_name') },
        { label: 'Contact Number', value: formData.get('contact_no') }
      ]);

      html += createPreviewSection('Pet Information', 'paw-print', [
        { label: 'Pet\'s Name', value: formData.get('pet_name') },
        { label: 'Last Seen Date', value: formData.get('last_seen_date') },
        { label: 'Last Seen Location', value: formData.get('last_seen_location'), fullWidth: true },
        { label: 'Description', value: formData.get('pet_description'), fullWidth: true }
      ]);

      html += createFilePreview('Valid ID', 'valid_id', 1);
      html += createFilePreview('Pet Photos', 'pet_photos[]', 5);
      html += createFilePreview('Location Photos', 'location_photos[]', 5);

      return html;
    }

    // Generate abuse/stray report preview
    function generateAbusePreview(form) {
      const formData = new FormData(form);
      
      let html = createPreviewSection('Reporter Information', 'user-circle', [
        { label: 'Full Name', value: formData.get('full_name') || 'Anonymous' },
        { label: 'Contact Number', value: formData.get('contact_no') }
      ]);

      html += createPreviewSection('Incident Information', 'map-pin', [
        { label: 'Location', value: formData.get('incident_location') },
        { label: 'Date', value: formData.get('incident_date') },
        { label: 'Type of Animal', value: formData.get('species') },
        { label: 'Animal Condition', value: formData.get('animal_condition') },
        { label: 'Additional Notes', value: formData.get('additional_notes'), fullWidth: true }
      ]);

      html += createFilePreview('Valid ID', 'valid_id', 1);
      html += createFilePreview('Incident Photos', 'incident_photos[]', 5);

      return html;
    }

    // Close modal when clicking outside
    document.addEventListener('click', function(e) {
      const modal = document.getElementById('previewModal');
      if (e.target === modal) {
        closePreviewModal();
      }
    });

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
</x-layout>