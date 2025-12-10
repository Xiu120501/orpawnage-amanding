<x-transactions-layout>
  <div class="max-w-[1600px] mx-auto">
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">My Surrender Applications</h1>
        <p class="text-sm text-gray-600 mt-1">Track and manage your pet surrender applications</p>
      </div>

      <div class="flex items-center gap-3">
        <button id="adoptions-refresh-btn" onclick="window.location.reload()"
          class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 active:scale-95 transition-shadow shadow-sm"
          title="Refresh page">
          <i class="ph ph-arrows-clockwise text-lg"></i>
          <span class="hidden sm:inline">Refresh</span>
        </button>
      </div>
    </div>

    <!-- Surrender Process Steps - Card Layout -->
    <div class="mb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4">
            <!-- Step 1 -->
            <div class="bg-yellow-300 border border-yellow-400 rounded-lg p-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">1</div>
                    <h4 class="font-semibold text-gray-800 text-sm">Submit Form</h4>
                </div>
                <p class="text-xs text-gray-700">Complete the surrender application with animal type and all required information.</p>
            </div>

            <!-- Step 2 -->
            <div class="bg-yellow-300 border border-yellow-400 rounded-lg p-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">2</div>
                    <h4 class="font-semibold text-gray-800 text-sm">Confirm (24h)</h4>
                </div>
                <p class="text-xs text-gray-700">Check your email and confirm within <strong>24 hours</strong> or application auto-cancels.</p>
            </div>

            <!-- Step 3 -->
            <div class="bg-yellow-300 border border-yellow-400 rounded-lg p-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">3</div>
                    <h4 class="font-semibold text-gray-800 text-sm">Review & Contact</h4>
                </div>
                <p class="text-xs text-gray-700">
                    Our team reviews your application. If approved, contacts you for:<br>
                    • Domestic: Office drop-off instructions<br>
                    • Wild/Other: Retrieval arrangement
                </p>
            </div>

            <!-- Step 4 -->
            <div class="bg-yellow-300 border border-yellow-400 rounded-lg p-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">4</div>
                    <h4 class="font-semibold text-gray-800 text-sm">Schedule (48h)</h4>
                </div>
                <p class="text-xs text-gray-700">
                    <strong>Domestic:</strong> Schedule surrender date within <strong>48 hours</strong> or auto-cancels<br>
                    <strong>Wild/Other:</strong> Skip scheduling, go to retrieval
                </p>
            </div>

            <!-- Step 5 -->
            <div class="bg-yellow-300 border border-yellow-400 rounded-lg p-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">5</div>
                    <h4 class="font-semibold text-gray-800 text-sm">Handover</h4>
                </div>
                <p class="text-xs text-gray-700">
                    <strong>Domestic:</strong> Bring animal to office with ID<br>
                    <strong>Wild/Other:</strong> Our team retrieves from your location
                </p>
            </div>

            <!-- Step 6 -->
            <div class="bg-yellow-300 border border-yellow-400 rounded-lg p-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">6</div>
                    <h4 class="font-semibold text-gray-800 text-sm">Complete</h4>
                </div>
                <p class="text-xs text-gray-700">Surrender is finalized. You'll receive confirmation and your animal begins care with us.</p>
            </div>

            <!-- Info Banner -->
            <div class="md:col-span-2 lg:col-span-6">
                <div class="bg-pink-500/10 border border-pink-400 rounded-lg p-4">
                    <div class="flex items-center gap-3">
                        <i class="ph-fill ph-heart text-pink-700 text-xl flex-shrink-0"></i>
                        <div>
                            <h4 class="font-semibold text-pink-700 text-sm mb-1">Process Depends on Animal Type</h4>
                            <p class="text-xs text-pink-700">
                                <strong>Domestic Animals (Cats/Dogs):</strong> You bring to our office - Must schedule within 48 hours<br>
                                <strong>Wild/Endangered/Other Animals:</strong> Our team retrieves from your location - No need to transport yourself
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Global Alerts -->
    @if (session('success'))
    <div id="global-alert-success"
      class="flex items-center p-4 mb-4 text-green-800 rounded-lg bg-green-50 border-l-4 border-green-400" role="alert">
      <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
        viewBox="0 0 20 20">
        <path
          d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
      </svg>
      <span class="sr-only">Info</span>
      <div class="ms-3 text-sm font-medium">{!! session('success') !!}</div>
      <button type="button"
        class="ms-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex items-center justify-center h-8 w-8"
        onclick="this.parentElement.remove()" aria-label="Close">
        <span class="sr-only">Close</span>
        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
        </svg>
      </button>
    </div>
    @endif

    @if (session('error'))
    <div id="global-alert-error"
      class="flex items-center p-4 mb-4 text-red-800 rounded-lg bg-red-50 border-l-4 border-red-400" role="alert">
      <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
        viewBox="0 0 20 20">
        <path
          d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
      </svg>
      <span class="sr-only">Info</span>
      <div class="ms-3 text-sm font-medium">{{ session('error') }}</div>
      <button type="button"
        class="ms-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 rounded-lg focus:ring-2 focus:ring-red-400 p-1.5 hover:bg-red-200 inline-flex items-center justify-center h-8 w-8"
        onclick="this.parentElement.remove()" aria-label="Close">
        <span class="sr-only">Close</span>
        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
        </svg>
      </button>
    </div>
    @endif

    <!-- Pending Action Banners -->
    @php
      $unconfirmedApp = \App\Models\SurrenderApplication::where('user_id', Auth::id())->where('status', 'to be confirmed')->first();
      $unscheduledApp = \App\Models\SurrenderApplication::where('user_id', Auth::id())->where('status', 'to be scheduled')->first();
    @endphp

    @if($unconfirmedApp)
    <div class="mb-6 p-4 bg-orange-50 border-l-4 border-orange-400 rounded-r-lg flex items-start gap-3">
      <i class="ph-fill ph-warning text-orange-600 text-xl mt-0.5 flex-shrink-0"></i>
      <div class="flex-1">
        <h3 class="font-semibold text-orange-800 mb-1">Action Required: Confirm Your Application</h3>
        <p class="text-sm text-orange-700 mb-2">
          Your surrender application (Transaction #<span class="font-medium">{{ $unconfirmedApp->transaction_number }}</span>) needs to be confirmed within <strong>24 hours</strong>. Please check your email for the confirmation link.
        </p>
        <p class="text-xs text-orange-600">
          If you don't confirm within 24 hours, your application will be automatically cancelled.
        </p>
      </div>
    </div>
    @endif

    @if($unscheduledApp)
    <div class="mb-6 p-4 bg-yellow-50 border-l-4 border-yellow-400 rounded-r-lg flex items-start gap-3">
      <i class="ph-fill ph-warning text-yellow-600 text-xl mt-0.5 flex-shrink-0"></i>
      <div class="flex-1">
        <h3 class="font-semibold text-yellow-800 mb-1">Action Required: Schedule Your Surrender</h3>
        <p class="text-sm text-yellow-700 mb-2">
          Your confirmed surrender application (Transaction #<span class="font-medium">{{ $unscheduledApp->transaction_number }}</span>) is ready for scheduling. You have <strong>48 hours</strong> to set a surrender date.
        </p>
        <p class="text-xs text-yellow-600 mb-3">
          If you don't schedule within 48 hours, your application will be automatically cancelled. Go to "To be Scheduled" section to schedule it now.
        </p>
      </div>
    </div>
    @endif

    <!-- Status Tabs Section -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6 overflow-hidden">
      <div class="border-b border-gray-200">
        <nav class="flex overflow-x-auto scrollbar-hidden" aria-label="Tabs">
          <a href="{{ request()->fullUrlWithQuery(['status' => 'to be confirmed']) }}"
            class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
              {{ (request('status') === 'to be confirmed' || !request('status')) ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
            <i class="ph-fill ph-clock mr-2"></i>
            Waiting Confirmation
            <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ (request('status') === 'to be confirmed' || !request('status')) ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-600' }}">
              {{ \App\Models\SurrenderApplication::where('user_id', Auth::id())
                  ->where(function($q) {
                      $q->where('status', 'to be confirmed')
                        ->orWhere(function($subQ) {
                            $subQ->where('status', 'archived')->where('previous_status', 'to be confirmed');
                        });
                  })->count() }}
            </span>
          </a>
          <a href="{{ request()->fullUrlWithQuery(['status' => 'confirmed']) }}"
            class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
              {{ request('status') === 'confirmed' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
            <i class="ph-fill ph-check-circle mr-2"></i>
            Confirmed
            <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'confirmed' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600' }}">
              {{ \App\Models\SurrenderApplication::where('user_id', Auth::id())
                  ->where(function($q) {
                      $q->where('status', 'confirmed')
                        ->orWhere(function($subQ) {
                            $subQ->where('status', 'archived')->where('previous_status', 'confirmed');
                        });
                  })->count() }}
            </span>
          </a>
          <a href="{{ request()->fullUrlWithQuery(['status' => 'to be scheduled']) }}"
            class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
              {{ request('status') === 'to be scheduled' ? 'border-yellow-500 text-yellow-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
            <i class="ph-fill ph-calendar mr-2"></i>
            To Be Scheduled
            <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'to be scheduled' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600' }}">
              {{ \App\Models\SurrenderApplication::where('user_id', Auth::id())
                  ->where(function($q) {
                      $q->where('status', 'to be scheduled')
                        ->orWhere(function($subQ) {
                            $subQ->where('status', 'archived')->where('previous_status', 'to be scheduled');
                        });
                  })->count() }}
            </span>
          </a>
          <a href="{{ request()->fullUrlWithQuery(['status' => 'surrender on-going']) }}"
            class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
              {{ request('status') === 'surrender on-going' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
            <i class="ph-fill ph-hourglass mr-2"></i>
            On-going
            <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'surrender on-going' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600' }}">
              {{ \App\Models\SurrenderApplication::where('user_id', Auth::id())
                  ->where(function($q) {
                      $q->where('status', 'surrender on-going')
                        ->orWhere(function($subQ) {
                            $subQ->where('status', 'archived')->where('previous_status', 'surrender on-going');
                        });
                  })->count() }}
            </span>
          </a>
          <a href="{{ request()->fullUrlWithQuery(['status' => 'completed']) }}"
            class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
              {{ request('status') === 'completed' ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
            <i class="ph-fill ph-check-square mr-2"></i>
            Surrendered
            <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'completed' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
              {{ \App\Models\SurrenderApplication::where('user_id', Auth::id())
                  ->where(function($q) {
                      $q->where('status', 'completed')
                        ->orWhere(function($subQ) {
                            $subQ->where('status', 'archived')->where('previous_status', 'completed');
                        });
                  })->count() }}
            </span>
          </a>
          <a href="{{ request()->fullUrlWithQuery(['status' => 'rejected']) }}"
            class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
              {{ request('status') === 'rejected' ? 'border-red-500 text-red-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
            <i class="ph-fill ph-x-circle mr-2"></i>
            Rejected
            <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600' }}">
              {{ \App\Models\SurrenderApplication::where('user_id', Auth::id())
                  ->where(function($q) {
                      $q->where('status', 'rejected')
                        ->orWhere(function($subQ) {
                            $subQ->where('status', 'archived')->where('previous_status', 'rejected');
                        });
                  })->count() }}
            </span>
          </a>
          <a href="{{ request()->fullUrlWithQuery(['status' => 'all']) }}"
            class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
              {{ request('status') === 'all' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
            <i class="ph-fill ph-files mr-2"></i>
            All Applications
            <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'all' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600' }}">
              {{ \App\Models\SurrenderApplication::where('user_id', Auth::id())->where('status', '!=', 'archived')->count() }}
            </span>
          </a>
        </nav>
      </div>

      <!-- Search and Sort -->
      <div class="p-4 bg-gray-50 border-b border-gray-200">
        <form method="GET" action="{{ request()->url() }}" class="flex flex-wrap gap-4 items-center">
          <div class="flex-1 min-w-[250px]">
            <div class="relative">
              <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Search by transaction number, email, or name"
                class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg p-2.5 pl-10 focus:ring-2 focus:ring-blue-200 focus:border-blue-400 transition" />
              <div class="absolute left-3 inset-y-0 flex items-center h-full pointer-events-none">
                <i class="ph-fill ph-magnifying-glass text-gray-500"></i>
              </div>
            </div>
          </div>

          <select name="direction"
            class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg p-2.5 min-w-[150px]"
            onchange="this.form.submit()">
            <option value="desc" {{ request('direction', 'desc')==='desc' ? 'selected' : '' }}>Newest First</option>
            <option value="asc" {{ request('direction')==='asc' ? 'selected' : '' }}>Oldest First</option>
          </select>

          <input type="hidden" name="status" value="{{ request('status') }}" />

          @if(request('search'))
          <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}"
            class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300 transition">
            <i class="ph-fill ph-x mr-1"></i>Clear
          </a>
          @endif
        </form>
      </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6 mb-3">
      {{ $applications->appends(request()->except('page'))->links('vendor.pagination.simple-pagination') }}
    </div>

    @if($applications->isEmpty())
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
      <i class="ph-fill ph-file-search text-6xl text-gray-300 mb-4"></i>
      <p class="text-lg text-gray-500">No surrender applications found.</p>
    </div>
    @else
    <!-- Applications Grid -->
    <div class="space-y-4">
      @foreach($applications as $application)
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow" data-application-id="{{ $application->id }}">
        <div class="p-4">
          <div class="flex flex-col lg:flex-row gap-4">
            <!-- Animal Image + Details -->
            <div class="flex gap-4 lg:flex-1">
              <!-- Animal Image -->
              <div class="flex-shrink-0 w-24 h-24 bg-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition-shadow group cursor-zoom-in"
                   onclick="openFullSize('{{ $application->animal_photos ? asset('storage/' . json_decode($application->animal_photos)[0]) : '#' }}', {{ $application->id }})">
                @if($application->animal_photos)
                <img src="{{ asset('storage/' . json_decode($application->animal_photos)[0]) }}" alt="{{ $application->pet_name ?? 'Animal' }}"
                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200">
                @else
                <div class="w-full h-full flex items-center justify-center bg-gray-100">
                  <i class="ph-fill ph-paw-print text-4xl text-gray-400"></i>
                </div>
                @endif
              </div>

              <!-- Animal Details -->
              <div class="flex-1 min-w-0 space-y-2">
                <div class="flex items-start justify-between gap-2">
                  <h2 class="text-lg font-bold text-gray-900 truncate cursor-pointer hover:text-blue-600 transition-colors group relative" 
                      onclick="copyToClipboard('{{ $application->transaction_number }}', this)"
                      title="Click to copy">
                    {{ $application->transaction_number }}
                    <i class="ph-fill ph-copy text-sm ml-1 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                  </h2>
                  <span
                    data-transaction-id="{{ $application->id }}"
                    data-transaction-status="{{ $application->status }}"
                    class="transaction-status px-2.5 py-1 text-xs font-medium rounded-full whitespace-nowrap flex-shrink-0
                      {{ $application->status === 'to be confirmed' ? 'bg-orange-100 text-orange-700' : '' }}
                      {{ $application->status === 'confirmed' ? 'bg-blue-100 text-blue-700' : '' }}
                      {{ $application->status === 'to be scheduled' ? 'bg-yellow-100 text-yellow-700' : '' }}
                      {{ $application->status === 'surrender on-going' ? 'bg-indigo-100 text-indigo-700' : '' }}
                      {{ $application->status === 'completed' ? 'bg-green-100 text-green-700' : '' }}
                      {{ $application->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
                      @switch($application->status)
                        @case('to be confirmed') <i class="ph-fill ph-clock"></i> Waiting @break
                        @case('confirmed') <i class="ph-fill ph-check-circle"></i> Confirmed @break
                        @case('to be scheduled') <i class="ph-fill ph-calendar"></i> Schedule @break
                        @case('surrender on-going') <i class="ph-fill ph-hourglass"></i> On-going @break
                        @case('completed') <i class="ph-fill ph-check-square"></i> Surrendered @break
                        @case('rejected') <i class="ph-fill ph-x-circle"></i> Rejected @break
                      @endswitch
                  </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-1.5 text-sm">
                  <div>
                    <span class="text-gray-500">Name:</span>
                    <span class="text-gray-900 font-medium ml-1">{{ ucfirst($application->pet_name ?? 'Unnamed') }}</span>
                  </div>
                  <div>
                    <span class="text-gray-500">Animal Type:</span>
                    <span class="text-gray-900 ml-1">
                        @if($application->animal_type === 'domestic')
                            Domestic Animal (Bring to Office)
                        @else
                            Wild/Endangered/Other (We Retrieve)
                        @endif
                    </span>
                  </div>
                  <div>
                    <span class="text-gray-500">Species:</span>
                    <span class="text-gray-900 ml-1">{{ ucfirst($application->species) }}</span>
                  </div>
                  @if($application->breed)
                  <div>
                    <span class="text-gray-500">Breed:</span>
                    <span class="text-gray-900 ml-1">{{ ucwords($application->breed) }}</span>
                  </div>
                  @endif
                  <div>
                    <span class="text-gray-500">Sex:</span>
                    <span class="text-gray-900 ml-1">{{ ucfirst($application->sex) }}</span>
                  </div>
                  <div class="col-span-1 sm:col-span-2">
                    <span class="text-gray-500">Applied:</span>
                    <span class="text-gray-900 ml-1">{{ $application->created_at->format('M d, Y') }} <span class="text-gray-500 text-xs">({{ $application->created_at->diffForHumans() }})</span></span>
                  </div>
                </div>

                @if($application->surrender_date)
                <div class="mt-2 p-2 bg-indigo-50 border border-indigo-200 rounded text-xs">
                  <i class="ph-fill ph-calendar-check text-indigo-700"></i>
                  <span class="text-indigo-800 font-medium ml-1">Surrender Date:</span>
                  <span class="text-indigo-700 ml-1">{{ \Carbon\Carbon::parse($application->surrender_date)->format('M d, Y') }}</span>
                </div>
                @endif

                @if(($application->status === 'rejected' || $application->previous_status === 'rejected') && $application->reject_reason)
                <div class="mt-2 p-2 bg-red-50 border border-red-200 rounded text-xs">
                  <div>
                    <span class="text-red-800 font-medium">Reason:</span>
                    <p class="text-red-700 mt-1">{{ $application->reject_reason }}</p>
                  </div>
                </div>
                @endif
              </div>
            </div>

            <!-- Applicant Details -->
            <div class="w-full lg:w-auto lg:flex-1 space-y-2 pt-4 border-t lg:border-t-0 lg:border-l lg:pl-4 border-gray-200">
              <button onclick="toggleApplicant('{{ $application->id }}')" 
                class="w-full text-left lg:cursor-default">
                <h3 class="text-sm font-semibold text-gray-700 mb-2 flex items-center justify-between lg:justify-start">
                  <span><i class="ph-fill ph-user-circle mr-1"></i>Applicant Details</span>
                  <i id="applicant-icon-{{ $application->id }}" class="ph-fill ph-caret-right text-sm lg:hidden"></i>
                </h3>
              </button>
              
              <div id="applicant-{{ $application->id }}" class="hidden lg:block">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-2 gap-y-1.5 text-sm">
                  <div class="flex items-start">
                    <span class="text-gray-500 w-20 flex-shrink-0">Name:</span>
                    <span class="text-gray-900 font-medium">{{ ucwords(strtolower($application->full_name)) }}</span>
                  </div>
                  <div class="flex items-start">
                    <span class="text-gray-500 w-20 flex-shrink-0">Age:</span>
                    <span class="text-gray-900">{{ $application->age }} years</span>
                  </div>
                  <div class="flex items-start">
                    <span class="text-gray-500 w-20 flex-shrink-0">Email:</span>
                    <span class="text-gray-900">{{ $application->email }}</span>
                  </div>
                  <div class="flex items-start">
                    <span class="text-gray-500 w-20 flex-shrink-0">Phone:</span>
                    <span class="text-gray-900">{{ $application->contact_number }}</span>
                  </div>
                  <div class="flex items-start">
                    <span class="text-gray-500 w-20 flex-shrink-0">Citizenship:</span>
                    <span class="text-gray-900">{{ $application->citizenship }}</span>
                  </div>
                  <div class="flex items-start">
                    <span class="text-gray-500 w-20 flex-shrink-0">Status:</span>
                    <span class="text-gray-900">{{ $application->civil_status }}</span>
                  </div>
                  <div class="flex items-start sm:col-span-2">
                    <span class="text-gray-500 w-20 flex-shrink-0">Address:</span>
                    <span class="text-gray-900">{{ $application->address }}</span>
                  </div>
                </div>

                <!-- Collapsible Reason -->
                <div class="mt-2">
                  <button onclick="toggleReason('{{ $application->id }}')" 
                    class="text-xs text-blue-600 hover:text-blue-700 font-medium flex items-center gap-1">
                    <i id="reason-icon-{{ $application->id }}" class="ph-fill ph-caret-right text-sm"></i>
                    View Surrender Reason
                  </button>
                  <div id="reason-{{ $application->id }}" class="hidden mt-2 p-2 bg-gray-50 rounded text-xs text-gray-700 border border-gray-200">
                    {{ $application->reason }}
                  </div>
                </div>

                <!-- Animal Photos Preview -->
                @if($application->animal_photos)
                <div class="mt-2">
                  <button onclick="togglePhotos('{{ $application->id }}')" 
                    class="text-xs text-blue-600 hover:text-blue-700 font-medium flex items-center gap-1">
                    <i id="photos-icon-{{ $application->id }}" class="ph-fill ph-caret-right text-sm"></i>
                    View Animal Photos ({{ count(json_decode($application->animal_photos)) }})
                  </button>
                  <div id="photos-{{ $application->id }}" class="hidden mt-2 flex flex-wrap gap-2">
                    @foreach(json_decode($application->animal_photos) as $index => $photo)
                    <div class="w-16 h-16 rounded-lg overflow-hidden border border-gray-300 hover:border-blue-500 transition shadow-sm cursor-zoom-in"
                         onclick="openFullSize('{{ asset('storage/' . $photo) }}', {{ $application->id }})">
                      <img src="{{ asset('storage/' . $photo) }}" alt="Animal photo {{ $index + 1 }}"
                        class="w-full h-full object-cover hover:scale-105 transition-transform duration-200">
                    </div>
                    @endforeach
                  </div>
                </div>
                @endif
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="mt-3 pt-3 border-t border-gray-200 flex flex-wrap gap-2">
            @if($application->status === 'to be confirmed')
            <button type="button" onclick="openResendModal('{{ $application->id }}')"
              class="px-3 py-1.5 text-xs border border-orange-300 text-orange-600 rounded hover:bg-orange-50 transition">
              <i class="ph-fill ph-envelope-simple-open mr-1"></i>Resend Confirmation
            </button>
            @endif

            @if($application->status === 'to be scheduled' && $application->animal_type === 'domestic')
            <button type="button" onclick="openScheduleModal('{{ $application->id }}')"
              class="px-3 py-1.5 text-xs bg-yellow-600 text-white rounded hover:bg-yellow-700 transition">
              <i class="ph-fill ph-calendar mr-1"></i>Schedule Surrender
            </button>
            @endif

            <button type="button" onclick="openFullSize('{{ asset('storage/' . $application->valid_id_path) }}', {{ $application->id }})"
              class="px-3 py-1.5 text-xs border border-gray-300 text-gray-700 rounded hover:bg-gray-50 transition inline-flex items-center">
              <i class="ph-fill ph-image mr-1"></i>View ID
            </button>

            @if($application->status === 'completed' || $application->previous_status === 'completed')
            <div class="inline-flex items-center px-3 py-1.5 bg-green-100 text-green-700 rounded text-xs font-medium">
              <i class="ph-fill ph-check-circle mr-1"></i>Surrender Completed on {{ $application->updated_at->format('M d, Y \a\t h:i A') }}
            </div>
          @endif

          @if($application->status === 'rejected' || $application->previous_status === 'rejected')
            <div class="inline-flex items-center px-3 py-1.5 bg-red-100 text-red-700 rounded text-xs font-medium">
              <i class="ph-fill ph-x-circle mr-1"></i>Rejected on {{ $application->updated_at->format('M d, Y \a\t h:i A') }}
            </div>
          @endif
          </div>
        </div>
      </div>
      @endforeach
    </div>
    @endif
  </div>

  <!-- Toast Notification -->
  <div id="copyToast" class="fixed bottom-4 left-4 bg-gray-900 text-white px-4 py-3 rounded-lg shadow-lg transform translate-y-20 opacity-0 transition-all duration-300 z-50 flex items-center gap-2">
    <i class="ph-fill ph-check-circle text-green-400"></i>
    <span class="whitespace-nowrap">Transaction number copied!</span>
  </div>

  <!-- Full Size Image Modal -->
  <div id="fullSizeModal" class="fixed inset-0 bg-black/90 z-50 hidden flex-col items-center justify-center p-4">
    <!-- Image Container -->
    <div class="relative flex-1 flex items-center justify-center w-full max-h-full pt-12">
      <div class="relative group">
        <img id="fullSizeImage" src="" alt="Full size view" 
          class="max-w-[90vw] max-h-[calc(100vh-16rem)] object-contain rounded-lg">
        
        <!-- Previous Button -->
        <button onclick="navigateFullSize(-1)"
          class="absolute left-2 top-1/2 -translate-y-1/2 z-10 text-white hover:text-blue-400 transition-all bg-black/50 hover:bg-black/70 rounded-full p-3 opacity-0 group-hover:opacity-100">
          <i class="ph ph-caret-left text-2xl"></i>
        </button>
        
        <!-- Next Button -->
        <button onclick="navigateFullSize(1)"
          class="absolute right-2 top-1/2 -translate-y-1/2 z-10 text-white hover:text-blue-400 transition-all bg-black/50 hover:bg-black/70 rounded-full p-3 opacity-0 group-hover:opacity-100">
          <i class="ph ph-caret-right text-2xl"></i>
        </button>
        
        <!-- Close Button - Top Right of Image -->
        <button onclick="closeFullSize()"
          class="absolute top-2 right-2 w-8 h-8 flex items-center justify-center text-white hover:text-blue-400 transition-colors bg-black/80 hover:bg-black rounded-full shadow-lg border border-white/20">
          <i class="ph ph-x text-base"></i>
        </button>
      </div>
    </div>
    
    <!-- Bottom Info - Centered -->
    <div class="flex flex-col items-center justify-center gap-2 py-6 w-full">
      <div class="bg-black/70 text-white px-4 py-2 rounded-full text-sm backdrop-blur-sm">
        <span id="imageCounter">1 / 1</span>
      </div>
      <div id="imageType" class="bg-black/70 text-white px-3 py-1 rounded-full text-xs backdrop-blur-sm"></div>
    </div>
  </div>

  <!-- Resend Confirmation Modal -->
  <div id="resendModal" class="fixed inset-0 px-1 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
      <button id="closeResendModal" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
        <i class="ph-fill ph-x text-xl"></i>
      </button>
      <h2 class="text-lg font-semibold text-gray-800 mb-4">Resend Confirmation Email</h2>
      <p class="text-gray-700 mb-4">Are you sure you want to resend the confirmation email for this surrender application?</p>
      <form id="resendForm" method="POST" action="" class="space-y-4">
        @csrf
        <div class="flex justify-end gap-3">
          <button type="button" id="cancelResendBtn" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
          <button type="submit" class="px-4 py-2 bg-orange-500 text-white rounded-md hover:bg-orange-600 disabled:opacity-50 disabled:cursor-not-allowed">
            <i class="ph-fill ph-envelope-simple-open mr-2"></i>Resend Email
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Schedule Modal -->
  <div id="scheduleModal" class="fixed inset-0 px-1 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
        <button id="closeScheduleModal" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
            <i class="ph-fill ph-x text-xl"></i>
        </button>
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Schedule a Surrender</h2>
        <p class="text-sm text-gray-600 mb-2">Please select a weekday (Monday-Friday) within the next 7 business days.</p>
        <p class="text-sm text-gray-600 mb-4">
            <strong>Business Hours:</strong> 8:00 AM - 5:00 PM<br>
            Please come as early as you can during these hours. Contact us if you cannot make it.
        </p>
        <form id="scheduleForm" method="POST" action="">
            @csrf
            <input type="hidden" name="application_id" id="scheduleAppId">
            <div class="mb-4">
                <label class="text-sm font-medium text-gray-600 block mb-2">Surrender Date <span class="text-red-600">*</span></label>
                <input type="date" name="surrender_date" id="surrenderDateInput" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500" required min="" max="">
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" id="cancelScheduleBtn" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded-md hover:bg-yellow-700 disabled:opacity-50 disabled:cursor-not-allowed">
                    <i class="ph-fill ph-calendar mr-2"></i>Submit
                </button>
            </div>
        </form>
    </div>
  </div>

  <script>
    let currentFullSizeIndex = 0;
    let fullSizeImages = [];
    let currentApplicationId = null;

    function copyToClipboard(text, element) {
      navigator.clipboard.writeText(text).then(function() {
        // Show toast notification
        const toast = document.getElementById('copyToast');
        toast.classList.remove('translate-y-20', 'opacity-0');
        toast.classList.add('translate-y-0', 'opacity-100');
        
        // Visual feedback on the element
        const originalText = element.innerHTML;
        element.innerHTML = text + ' <i class="ph-fill ph-check text-sm ml-1 text-green-600"></i>';
        element.classList.add('text-green-600');
        
        // Hide toast after 3 seconds
        setTimeout(function() {
          toast.classList.remove('translate-y-0', 'opacity-100');
          toast.classList.add('translate-y-20', 'opacity-0');
        }, 3000);
        
        // Reset element after 2 seconds
        setTimeout(function() {
          element.innerHTML = originalText;
          element.classList.remove('text-green-600');
        }, 2000);
      }).catch(function(err) {
        alert('Failed to copy: ' + err);
      });
    }

    function toggleApplicant(id) {
      // Only toggle on mobile (not on desktop)
      if (window.innerWidth >= 1024) return;
      
      const applicant = document.getElementById('applicant-' + id);
      const icon = document.getElementById('applicant-icon-' + id);
      
      if (applicant.classList.contains('hidden')) {
        applicant.classList.remove('hidden');
        icon.classList.remove('ph-caret-right');
        icon.classList.add('ph-caret-down');
      } else {
        applicant.classList.add('hidden');
        icon.classList.remove('ph-caret-down');
        icon.classList.add('ph-caret-right');
      }
    }

    function toggleReason(id) {
      const reason = document.getElementById('reason-' + id);
      const icon = document.getElementById('reason-icon-' + id);
      if (reason.classList.contains('hidden')) {
        reason.classList.remove('hidden');
        icon.classList.remove('ph-caret-right');
        icon.classList.add('ph-caret-down');
      } else {
        reason.classList.add('hidden');
        icon.classList.remove('ph-caret-down');
        icon.classList.add('ph-caret-right');
      }
    }

    function togglePhotos(id) {
      const photos = document.getElementById('photos-' + id);
      const icon = document.getElementById('photos-icon-' + id);
      if (photos.classList.contains('hidden')) {
        photos.classList.remove('hidden');
        icon.classList.remove('ph-caret-right');
        icon.classList.add('ph-caret-down');
      } else {
        photos.classList.add('hidden');
        icon.classList.remove('ph-caret-down');
        icon.classList.add('ph-caret-right');
      }
    }

    function openFullSize(imageSrc, applicationId) {
      const modal = document.getElementById('fullSizeModal');
      const fullSizeImage = document.getElementById('fullSizeImage');
      
      currentApplicationId = applicationId;
      
      // Get the specific application element using the data attribute
      const applicationElement = document.querySelector(`[data-application-id="${applicationId}"]`);
      if (!applicationElement) return;
      
      // Collect all images from THIS SPECIFIC application only
      fullSizeImages = [];
      const imageTypes = [];
      
      // Get animal photos from the photos section within this application
      const photosContainer = applicationElement.querySelector(`#photos-${applicationId}`);
      if (photosContainer) {
        const animalPhotos = photosContainer.querySelectorAll('img[alt^="Animal photo"]');
        animalPhotos.forEach(img => {
          fullSizeImages.push(img.src);
          imageTypes.push('Animal Photo');
        });
      }
      
      // Find the clicked image index
      currentFullSizeIndex = fullSizeImages.findIndex(src => src === imageSrc);
      
      // If it's the valid ID (not found in animal photos)
      if (currentFullSizeIndex === -1) {
        fullSizeImages.push(imageSrc);
        imageTypes.push('Valid ID');
        currentFullSizeIndex = fullSizeImages.length - 1;
      }
      
      // Store image types for display
      window.imageTypes = imageTypes;
      
      fullSizeImage.src = imageSrc;
      updateImageInfo();
      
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
        currentFullSizeIndex = fullSizeImages.length - 1;
      } else if (currentFullSizeIndex >= fullSizeImages.length) {
        currentFullSizeIndex = 0;
      }
      
      const fullSizeImage = document.getElementById('fullSizeImage');
      fullSizeImage.src = fullSizeImages[currentFullSizeIndex];
      updateImageInfo();
    }

    function updateImageInfo() {
      const counter = document.getElementById('imageCounter');
      const typeLabel = document.getElementById('imageType');
      
      counter.textContent = `${currentFullSizeIndex + 1} / ${fullSizeImages.length}`;
      
      if (window.imageTypes && window.imageTypes[currentFullSizeIndex]) {
        typeLabel.textContent = window.imageTypes[currentFullSizeIndex];
        typeLabel.style.display = 'block';
      } else {
        typeLabel.style.display = 'none';
      }
    }

    function openResendModal(appId) {
      const form = document.getElementById('resendForm');
      form.action = `/transactions/${appId}/resend-surrender-email`;
      document.getElementById('resendModal').classList.remove('hidden');
    }

    function openScheduleModal(appId) {
      const form = document.getElementById('scheduleForm');
      form.action = `/transactions/schedule-surrender/${appId}`;
      
      document.getElementById('scheduleAppId').value = appId;
      
      const allowedDates = getNext7BusinessDays();
      const input = document.getElementById('surrenderDateInput');

      input.min = allowedDates[0];
      input.max = allowedDates[allowedDates.length - 1];
      input.value = '';

      input.addEventListener('input', function() {
          const selectedDate = new Date(this.value);
          if (isWeekend(selectedDate)) {
              alert('Weekends are not allowed. Please select a weekday (Monday-Friday).');
              this.value = '';
          }
      });

      document.getElementById('scheduleModal').classList.remove('hidden');
    }

    function isWeekend(date) {
      const day = date.getDay();
      return (day === 0 || day === 6);
    }

    function getNext7BusinessDays() {
      const days = [];
      let date = new Date();
      
      date.setDate(date.getDate() + 1);
      
      let daysAdded = 0;
      while (daysAdded < 7) {
          if (!isWeekend(date)) {
              days.push(formatDate(date));
              daysAdded++;
          }
          date.setDate(date.getDate() + 1);
      }

      return days;
    }

    function formatDate(date) {
      const year = date.getFullYear();
      const month = String(date.getMonth() + 1).padStart(2, '0');
      const day = String(date.getDate()).padStart(2, '0');
      return `${year}-${month}-${day}`;
    }

    // Keyboard navigation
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

      // Close modals with escape
      if (event.key === 'Escape') {
        const resendModal = document.getElementById('resendModal');
        if (resendModal && !resendModal.classList.contains('hidden')) {
          resendModal.classList.add('hidden');
        }
        
        const scheduleModal = document.getElementById('scheduleModal');
        if (scheduleModal && !scheduleModal.classList.contains('hidden')) {
          scheduleModal.classList.add('hidden');
        }
      }
    });

    // Handle all form submissions and auto-disable buttons
    document.addEventListener('DOMContentLoaded', function() {
      // Handle all form submissions
      const forms = document.querySelectorAll('form');
      forms.forEach(form => {
        form.addEventListener('submit', function(e) {
          const submitButton = this.querySelector('button[type="submit"]');
          if (submitButton) {
            submitButton.disabled = true;
            const originalText = submitButton.innerHTML;
            submitButton.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-2"></i>Processing...';
            
            // Store original content for potential reset
            submitButton.setAttribute('data-original-text', originalText);
            
            // Safety net - re-enable after 10 seconds if form doesn't submit
            setTimeout(() => {
              if (submitButton.disabled) {
                submitButton.disabled = false;
                const original = submitButton.getAttribute('data-original-text');
                submitButton.innerHTML = original;
                console.log('Form submission timeout - re-enabling button');
              }
            }, 10000);
          }
        });
      });

      // Modal event listeners
      document.getElementById('closeResendModal')?.addEventListener('click', () => {
        document.getElementById('resendModal').classList.add('hidden');
      });

      document.getElementById('cancelResendBtn')?.addEventListener('click', () => {
        document.getElementById('resendModal').classList.add('hidden');
      });

      document.getElementById('closeScheduleModal')?.addEventListener('click', () => {
        document.getElementById('scheduleModal').classList.add('hidden');
      });

      document.getElementById('cancelScheduleBtn')?.addEventListener('click', () => {
        document.getElementById('scheduleModal').classList.add('hidden');
      });

      // Close modals on background click
      document.getElementById('resendModal')?.addEventListener('click', (e) => {
        if (e.target === e.currentTarget) {
          e.currentTarget.classList.add('hidden');
        }
      });

      document.getElementById('scheduleModal')?.addEventListener('click', (e) => {
        if (e.target === e.currentTarget) {
          e.currentTarget.classList.add('hidden');
        }
      });

      document.getElementById('fullSizeModal')?.addEventListener('click', function(event) {
          // Get the image and its container
          const fullSizeImage = document.getElementById('fullSizeImage');
          const imageContainer = fullSizeImage?.parentElement;
          
          // Close if click is NOT on the image or its direct container
          if (fullSizeImage && imageContainer && !imageContainer.contains(event.target)) {
              closeFullSize();
          }
      });
    });

    // Add this to the existing surrender.blade.php script section

const SURRENDER_RESEND_COOLDOWN_DURATION = 60; // seconds
const SURRENDER_RESEND_COOLDOWN_PREFIX = 'surrender_resend_cooldown_';

let surrenderResendCooldownIntervals = {};

/**
 * Check if application has active cooldown
 */
function hasSurrenderActiveCooldown(appId) {
  const cooldownEnd = localStorage.getItem(SURRENDER_RESEND_COOLDOWN_PREFIX + appId);
  if (cooldownEnd) {
    const now = Date.now();
    const timeLeft = Math.ceil((parseInt(cooldownEnd) - now) / 1000);
    return timeLeft > 0 ? timeLeft : 0;
  }
  return 0;
}

/**
 * Start resend cooldown for specific application
 */
function startSurrenderResendCooldown(appId, duration = SURRENDER_RESEND_COOLDOWN_DURATION) {
  const cooldownEnd = Date.now() + (duration * 1000);
  localStorage.setItem(SURRENDER_RESEND_COOLDOWN_PREFIX + appId, cooldownEnd);
  
  updateSurrenderResendButton(appId, duration);
}

/**
 * Update resend button state with countdown
 */
function updateSurrenderResendButton(appId, timeLeft) {
  const buttons = document.querySelectorAll(`button[onclick="openResendModal('${appId}')"]`);
  
  buttons.forEach(btn => {
    btn.disabled = true;
    const originalHTML = btn.innerHTML;
    btn.setAttribute('data-original-html', originalHTML);
    btn.innerHTML = `<i class="ph-fill ph-clock mr-1"></i>Wait ${timeLeft}s`;
    
    if (surrenderResendCooldownIntervals[appId]) {
      clearInterval(surrenderResendCooldownIntervals[appId]);
    }
    
    surrenderResendCooldownIntervals[appId] = setInterval(() => {
      timeLeft--;
      
      if (timeLeft <= 0) {
        endSurrenderResendCooldown(appId);
      } else {
        btn.innerHTML = `<i class="ph-fill ph-clock mr-1"></i>Wait ${timeLeft}s`;
      }
    }, 1000);
  });
}

/**
 * End resend cooldown
 */
function endSurrenderResendCooldown(appId) {
  if (surrenderResendCooldownIntervals[appId]) {
    clearInterval(surrenderResendCooldownIntervals[appId]);
    delete surrenderResendCooldownIntervals[appId];
  }
  
  localStorage.removeItem(SURRENDER_RESEND_COOLDOWN_PREFIX + appId);
  
  const buttons = document.querySelectorAll(`button[onclick="openResendModal('${appId}')"]`);
  buttons.forEach(btn => {
    btn.disabled = false;
    const originalHTML = btn.getAttribute('data-original-html');
    if (originalHTML) {
      btn.innerHTML = originalHTML;
    } else {
      btn.innerHTML = '<i class="ph-fill ph-envelope-simple-open mr-1"></i>Resend Confirmation';
    }
  });
}

/**
 * Enhanced openResendModal with cooldown check
 */
function openResendModal(appId) {
  const timeLeft = hasSurrenderActiveCooldown(appId);
  if (timeLeft > 0) {
    return; // Button should already be disabled
  }
  
  const form = document.getElementById('resendForm');
  form.action = `/transactions/${appId}/resend-surrender-email`;
  document.getElementById('resendModal').classList.remove('hidden');
}

// Initialize cooldowns on page load
document.addEventListener('DOMContentLoaded', function() {
  // Check all resend buttons for active cooldowns
  document.querySelectorAll('button[onclick^="openResendModal"]').forEach(btn => {
    const match = btn.getAttribute('onclick').match(/openResendModal\('([^']+)'\)/);
    if (match) {
      const appId = match[1];
      const timeLeft = hasSurrenderActiveCooldown(appId);
      if (timeLeft > 0) {
        updateSurrenderResendButton(appId, timeLeft);
      }
    }
  });
  
  // Enhanced form submission for resend modal
  const resendForm = document.getElementById('resendForm');
  if (resendForm) {
    resendForm.addEventListener('submit', function(e) {
      const submitBtn = this.querySelector('button[type="submit"]');
      const appId = this.action.match(/\/transactions\/([^\/]+)\/resend-surrender-email/)[1];
      
      // Disable button and show loader
      submitBtn.disabled = true;
      const originalText = submitBtn.innerHTML;
      submitBtn.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-2"></i>Sending...';
      
      // Start cooldown
      setTimeout(() => {
        startSurrenderResendCooldown(appId);
        
        // Close modal and reset button after short delay
        setTimeout(() => {
          document.getElementById('resendModal').classList.add('hidden');
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalText;
        }, 1500);
      }, 100);
    });
  }
  
  // Clean up intervals on page unload
  window.addEventListener('beforeunload', () => {
    Object.values(surrenderResendCooldownIntervals).forEach(interval => {
      clearInterval(interval);
    });
  });
});
  </script>
</x-transactions-layout>