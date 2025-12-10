<x-transactions-layout>
  <div class="max-w-[1600px] mx-auto">
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">My Adoption Applications</h1>
        <p class="text-sm text-gray-600 mt-1">Track and manage your adoption applications</p>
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

    <!-- Adoption Process Steps - Card Layout -->
    <div class="mb-8">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Step 1 -->
        <div class="bg-yellow-300 border border-yellow-400 rounded-lg p-4">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-8 h-8 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">1</div>
            <h4 class="font-semibold text-gray-800 text-sm">Submit Application</h4>
          </div>
          <p class="text-xs text-gray-700">Complete the adoption form with accurate information. One active application at a time.</p>
        </div>

        <!-- Step 2 -->
        <div class="bg-yellow-300 border border-yellow-400 rounded-lg p-4">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-8 h-8 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">2</div>
            <h4 class="font-semibold text-gray-800 text-sm">Confirm (24h)</h4>
          </div>
          <p class="text-xs text-gray-700">Confirm via email within <strong>24 hours</strong> or application auto-cancels.</p>
        </div>

        <!-- Step 3 -->
        <div class="bg-yellow-300 border border-yellow-400 rounded-lg p-4">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-8 h-8 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">3</div>
            <h4 class="font-semibold text-gray-800 text-sm">Background Review</h4>
          </div>
          <p class="text-xs text-gray-700">Team reviews application. Priority to Angeles City residents.</p>
        </div>

        <!-- Step 4 -->
        <div class="bg-yellow-300 border border-yellow-400 rounded-lg p-4">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-8 h-8 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">4</div>
            <h4 class="font-semibold text-gray-800 text-sm">Schedule Pickup (48h)</h4>
          </div>
          <p class="text-xs text-gray-700">Schedule pickup date within <strong>48 hours</strong> or application auto-cancels.</p>
        </div>

        <!-- Step 5 -->
        <div class="bg-yellow-300 border border-yellow-400 rounded-lg p-4">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-8 h-8 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">5</div>
            <h4 class="font-semibold text-gray-800 text-sm">Visit & Verify</h4>
          </div>
          <p class="text-xs text-gray-700">Bring valid ID and transaction number. Discuss pet care requirements.</p>
        </div>

        <!-- Step 6 -->
        <div class="bg-yellow-300 border border-yellow-400 rounded-lg p-4">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-8 h-8 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">6</div>
            <h4 class="font-semibold text-gray-800 text-sm">Documentation</h4>
          </div>
          <p class="text-xs text-gray-700">Official photo with pet taken. Health card provided. Featured online.</p>
        </div>

        <!-- Step 7 -->
        <div class="bg-yellow-300 border border-yellow-400 rounded-lg p-4">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-8 h-8 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">7</div>
            <h4 class="font-semibold text-gray-800 text-sm">Post-Adoption</h4>
          </div>
          <p class="text-xs text-gray-700">Follow-up visits to ensure pet's happiness and wellbeing.</p>
        </div>

        <!-- Tip Card -->
        <div class="bg-green-500/10 border border-green-400 rounded-lg p-4 md:col-span-2 lg:col-span-4">
          <div class="flex items-center gap-3">
            <i class="ph-fill ph-info text-green-700 text-lg mt-0.5 flex-shrink-0"></i>
            <div>
              <h4 class="font-semibold text-green-700 text-sm mb-1">Tips for Success</h4>
              <p class="text-xs text-green-700">Check your email regularly, meet all deadlines, and bring required documents. Young kittens/puppies (3 months or younger) can go home immediately.</p>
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
      $unconfirmedApp = \App\Models\AdoptionApplication::where('user_id', Auth::id())->where('status', 'to be confirmed')->first();
      $unscheduledApp = \App\Models\AdoptionApplication::where('user_id', Auth::id())->where('status', 'to be scheduled')->first();
    @endphp

    @if($unconfirmedApp)
    <div class="mb-6 p-4 bg-orange-50 border-l-4 border-orange-400 rounded-r-lg flex items-start gap-3">
      <i class="ph-fill ph-warning text-orange-600 text-xl mt-0.5 flex-shrink-0"></i>
      <div class="flex-1">
        <h3 class="font-semibold text-orange-800 mb-1">Action Required: Confirm Your Application</h3>
        <p class="text-sm text-orange-700 mb-2">
          Your adoption application (Transaction #<span class="font-medium">{{ $unconfirmedApp->transaction_number }}</span>) needs to be confirmed within <strong>24 hours</strong>. Please check your email for the confirmation link.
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
        <h3 class="font-semibold text-yellow-800 mb-1">Action Required: Schedule Your Visitation</h3>
        <p class="text-sm text-yellow-700 mb-2">
          Your confirmed adoption application (Transaction #<span class="font-medium">{{ $unscheduledApp->transaction_number }}</span>) is ready for scheduling. You have <strong>48 hours</strong> to set a pickup date.
        </p>
        <p class="text-xs text-yellow-600 mb-3">
          If you don't schedule within 48 hours, your application will be automatically cancelled. Go to "To be Schedule" section to schedule it now.
        </p>
      </div>
    </div>
    @endif

    <!-- Status Tabs -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6 overflow-hidden">
        <div class="border-b border-gray-200">
            <nav class="flex overflow-x-auto scrollbar-hidden" aria-label="Tabs">
                <a href="{{ request()->fullUrlWithQuery(['status' => 'to be confirmed']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ (request('status') === 'to be confirmed' || !request('status')) ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-clock mr-2"></i>
                    Waiting Confirmation
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ (request('status') === 'to be confirmed' || !request('status')) ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\AdoptionApplication::where('user_id', Auth::id())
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
                        {{ \App\Models\AdoptionApplication::where('user_id', Auth::id())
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
                        {{ \App\Models\AdoptionApplication::where('user_id', Auth::id())
                            ->where(function($q) {
                                $q->where('status', 'to be scheduled')
                                  ->orWhere(function($subQ) {
                                      $subQ->where('status', 'archived')->where('previous_status', 'to be scheduled');
                                  });
                            })->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'adoption on-going']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'adoption on-going' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-hourglass mr-2"></i>
                    On-going
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'adoption on-going' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\AdoptionApplication::where('user_id', Auth::id())
                            ->where(function($q) {
                                $q->where('status', 'adoption on-going')
                                  ->orWhere(function($subQ) {
                                      $subQ->where('status', 'archived')->where('previous_status', 'adoption on-going');
                                  });
                            })->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'picked up']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'picked up' ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-check-square mr-2"></i>
                    Adopted
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'picked up' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\AdoptionApplication::where('user_id', Auth::id())
                            ->where(function($q) {
                                $q->where('status', 'picked up')
                                  ->orWhere(function($subQ) {
                                      $subQ->where('status', 'archived')->where('previous_status', 'picked up');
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
                        {{ \App\Models\AdoptionApplication::where('user_id', Auth::id())
                            ->where(function($q) {
                                $q->where('status', 'rejected')
                                  ->orWhere(function($subQ) {
                                      $subQ->where('status', 'archived')->where('previous_status', 'rejected');
                                  });
                            })->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'cancelled']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'cancelled' ? 'border-gray-500 text-gray-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-prohibit mr-2"></i>
                    Cancelled
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'cancelled' ? 'bg-gray-100 text-gray-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\AdoptionApplication::where('user_id', Auth::id())
                            ->where(function($q) {
                                $q->where('status', 'cancelled')
                                  ->orWhere(function($subQ) {
                                      $subQ->where('status', 'archived')->where('previous_status', 'cancelled');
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
                        {{ \App\Models\AdoptionApplication::where('user_id', Auth::id())->where('status', '!=', 'archived')->count() }}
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
                    <option value="desc" {{ request('direction', 'desc' )==='desc' ? 'selected' : '' }}>Newest First</option>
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
      {{ $adoptionApplications->appends(request()->except('page'))->links('vendor.pagination.simple-pagination') }}
    </div>

    @if($adoptionApplications->isEmpty())
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
      <i class="ph-fill ph-file-search text-6xl text-gray-300 mb-4"></i>
      <p class="text-lg text-gray-500">No adoption applications found.</p>
    </div>
    @else
    <!-- Applications Grid -->
    <div class="space-y-4">
      @foreach($adoptionApplications as $application)
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow" id="app-{{ $application->id }}">
        <div class="p-4">
          <div class="flex flex-col lg:flex-row gap-4">
            <!-- Pet Image + Details (side by side on mobile, left column on desktop) -->
            <div class="flex gap-4 lg:flex-1">
              <!-- Pet Image -->
              <a href="/services/{{ $application->pet->slug }}/adoption-form" target="_blank"
                class="flex-shrink-0 w-24 h-24 bg-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition-shadow group">
                <img src="{{ asset('storage/' . $application->pet->image_path) }}" alt="{{ $application->pet->pet_name }}"
                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200">
              </a>

              <!-- Pet Details -->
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
                      {{ $application->status === 'adoption on-going' ? 'bg-indigo-100 text-indigo-700' : '' }}
                      {{ $application->status === 'picked up' ? 'bg-green-100 text-green-700' : '' }}
                      {{ $application->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}
                      {{ $application->status === 'cancelled' ? 'bg-gray-100 text-gray-700' : '' }}">
                      @switch($application->status)
                        @case('to be confirmed') <i class="ph-fill ph-clock"></i> Waiting @break
                        @case('confirmed') <i class="ph-fill ph-check-circle"></i> Confirmed @break
                        @case('to be scheduled') <i class="ph-fill ph-calendar"></i> Schedule @break
                        @case('adoption on-going') <i class="ph-fill ph-hourglass"></i> On-going @break
                        @case('picked up') <i class="ph-fill ph-check-square"></i> Adopted @break
                        @case('rejected') <i class="ph-fill ph-x-circle"></i> Rejected @break
                        @case('cancelled') <i class="ph-fill ph-prohibit"></i> Cancelled @break
                      @endswitch
                  </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-1.5 text-sm">
                  <div>
                    <span class="text-gray-500">Pet:</span>
                    <span class="text-gray-900 font-medium ml-1">{{ strtolower($application->pet->pet_name) !== 'n/a' ? ucwords($application->pet->pet_name) : 'Unnamed' }}</span>
                  </div>
                  <div>
                    <span class="text-gray-500">Species:</span>
                    <span class="text-gray-900 ml-1">{{ $application->pet->species === 'feline' ? 'Cat' : 'Dog' }}</span>
                  </div>
                  @if($application->pet->breed)
                  <div>
                    <span class="text-gray-500">Breed:</span>
                    <span class="text-gray-900 ml-1">{{ ucwords($application->pet->breed) }}</span>
                  </div>
                  @endif
                  <div>
                    <span class="text-gray-500">Color:</span>
                    <span class="text-gray-900 ml-1">{{ ucwords($application->pet->color) }}</span>
                  </div>
                  <div>
                    <span class="text-gray-500">Age:</span>
                    <span class="text-gray-900 ml-1">{{ $application->pet->formatted_age }} {{ $application->pet->age == 1 ? Str::singular($application->pet->age_unit) : Str::plural($application->pet->age_unit) }}</span>
                  </div>
                  <div>
                    <span class="text-gray-500">Sex:</span>
                    <span class="text-gray-900 ml-1">{{ ucfirst($application->pet->sex) }}</span>
                  </div>
                  <div>
                    <span class="text-gray-500">Status:</span>
                    <span class="text-gray-900 ml-1">{{ ucwords(str_replace('_', ' ', $application->pet->reproductive_status)) }}</span>
                  </div>
                  <div>
                    <span class="text-gray-500">Source:</span>
                    <span class="text-gray-900 ml-1">{{ ucwords($application->pet->source) }}</span>
                  </div>
                  <div class="col-span-1 sm:col-span-2">
                    <span class="text-gray-500">Applied:</span>
                    <span class="text-gray-900 ml-1">{{ $application->created_at->format('M d, Y') }} <span class="text-gray-500 text-xs">({{ $application->created_at->diffForHumans() }})</span></span>
                  </div>
                </div>

                @if($application->pickup_date)
                <div class="mt-2 p-2 bg-indigo-50 border border-indigo-200 rounded text-xs">
                  <i class="ph-fill ph-calendar-check text-indigo-700"></i>
                  <span class="text-indigo-800 font-medium ml-1">Pickup Date:</span>
                  <span class="text-indigo-700 ml-1">{{ \Carbon\Carbon::parse($application->pickup_date)->format('M d, Y') }}</span>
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

                @if(($application->status === 'cancelled' || $application->previous_status === 'cancelled') && $application->reject_reason)
                <div class="mt-2 p-2 bg-gray-50 border border-gray-200 rounded text-xs">
                  <div>
                    <span class="text-gray-800 font-medium">Cancellation Reason:</span>
                    <p class="text-gray-700 mt-1">{{ $application->reject_reason }}</p>
                  </div>
                </div>
                @endif
              </div>
            </div>

            <!-- Applicant Details (full width row on mobile, right column on desktop) -->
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
                    <span class="text-gray-900 font-medium">{{ $application->full_name }}</span>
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
                    <span class="text-gray-500 w-20 flex-shrink-0">Occupation:</span>
                    <span class="text-gray-900">{{ $application->occupation ?? 'Not specified' }}</span>
                  </div>
                  <div class="flex items-start">
                    <span class="text-gray-500 w-20 flex-shrink-0">Status:</span>
                    <span class="text-gray-900">{{ $application->civil_status }}</span>
                  </div>
                  <div class="flex items-start sm:col-span-2">
                    <span class="text-gray-500 w-20 flex-shrink-0">Address:</span>
                    <span class="text-gray-900">{{ $application->address }}</span>
                  </div>
                  <div class="flex items-start">
                    <span class="text-gray-500 w-20 flex-shrink-0">Has Pets:</span>
                    <span class="text-gray-900">{{ $application->existing_pets }} pet(s)</span>
                  </div>
                  <div class="flex items-start">
                    <span class="text-gray-500 w-20 flex-shrink-0">Visits Vet:</span>
                    <span class="text-gray-900">{{ $application->visit_veterinarian }}</span>
                  </div>
                </div>

                <!-- Collapsible Reason -->
                <div class="mt-2">
                  <button onclick="toggleReason('{{ $application->id }}')" 
                    class="text-xs text-blue-600 hover:text-blue-700 font-medium flex items-center gap-1">
                    <i id="reason-icon-{{ $application->id }}" class="ph-fill ph-caret-right text-sm"></i>
                    View Adoption Reason
                  </button>
                  <div id="reason-{{ $application->id }}" class="hidden mt-2 p-2 bg-gray-50 rounded text-xs text-gray-700 border border-gray-200">
                    {{ $application->reason_for_adoption }}
                  </div>
                </div>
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

            @if($application->status === 'to be scheduled')
            <button type="button" onclick="openScheduleModal('{{ $application->id }}')"
              class="px-3 py-1.5 text-xs bg-yellow-600 text-white rounded hover:bg-yellow-700 transition">
              <i class="ph-fill ph-calendar mr-1"></i>Schedule Visit
            </button>
            @endif

            <button type="button" onclick="openFullSize('{{ asset('storage/' . $application->valid_id) }}', {{ $application->id }})"
              class="px-3 py-1.5 text-xs border border-gray-300 text-gray-700 rounded hover:bg-gray-50 transition inline-flex items-center">
              <i class="ph-fill ph-image mr-1"></i>View ID
            </button>

            @if(($application->status === 'picked up' || $application->previous_status === 'picked up'))
            <div class="inline-flex items-center px-3 py-1.5 bg-green-100 text-green-700 rounded text-xs font-medium">
              <i class="ph-fill ph-check-circle mr-1"></i>Adopted on {{ $application->updated_at->format('M d, Y \a\t h:i A') }}
            </div>
            @endif

            @if(($application->status === 'rejected' || $application->previous_status === 'rejected'))
            <div class="inline-flex items-center px-3 py-1.5 bg-red-100 text-red-700 rounded text-xs font-medium">
              <i class="ph-fill ph-x-circle mr-1"></i>Rejected on {{ $application->updated_at->format('M d, Y \a\t h:i A') }}
            </div>
            @endif

            @if(($application->status === 'cancelled' || $application->previous_status === 'cancelled'))
            <div class="inline-flex items-center px-3 py-1.5 bg-red-100 text-red-700 rounded text-xs font-medium">
              <i class="ph-fill ph-x-circle mr-1"></i>Cancelled on {{ $application->updated_at->format('M d, Y \a\t h:i A') }}
            </div>
            @endif
            
            @if($application->status === 'picked up' && $application->pet_card_path)
            <a href="{{ route('adoption.pet-card.download', ['application' => $application->id]) }}?t={{ time() }}" 
              class="px-3 py-1.5 text-xs border border-green-300 text-green-700 rounded hover:bg-green-50 transition inline-flex items-center">
              <i class="ph-fill ph-download mr-2"></i>
              Download Pet Card
            </a>
            @elseif($application->status == 'picked up' && !$application->pet_card_path)
            <p
              class="px-3 py-1.5 text-xs border border-gray-300 text-gray-700 rounded hover:bg-gray-50 transition inline-flex items-cente">
              Your pet card will be available soon. You'll receive an email once it's ready for download.
            </p>
            @endif

            @if(in_array($application->status, ['to be confirmed', 'confirmed', 'to be scheduled']))
            <button type="button" onclick="openCancelModal('{{ $application->id }}')"
              class="px-3 py-1.5 text-xs border border-red-300 text-red-600 rounded hover:bg-red-50 transition ml-auto">
              <i class="ph-fill ph-x mr-1"></i>Cancel Application
            </button>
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
        
        <!-- Close Button - Top Right of Image -->
        <button onclick="closeFullSize()"
          class="absolute top-2 right-2 w-8 h-8 flex items-center justify-center text-white hover:text-blue-400 transition-colors bg-black/80 hover:bg-black rounded-full shadow-lg border border-white/20">
          <i class="ph ph-x text-base"></i>
        </button>
      </div>
    </div>
    
    <!-- Image Type Label - Centered at Bottom -->
    <div class="flex justify-center items-center py-6 w-full">
      <div class="bg-black/70 text-white px-3 py-1 rounded-full text-xs backdrop-blur-sm">
        Valid ID
      </div>
    </div>
  </div>

  <!-- Resend Confirmation Modal -->
  <div id="resendModal" class="fixed inset-0 px-1 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
        <button id="closeResendModal" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
            <i class="ph-fill ph-x text-xl"></i>
        </button>
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Resend Confirmation Email</h2>
        <p class="text-gray-700 mb-4">Are you sure you want to resend the confirmation email for this application?</p>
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


 <!-- Cancel Modal -->
  <div id="cancelModal" class="fixed inset-0 px-1 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
        <button id="closeCancelModal" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
            <i class="ph-fill ph-x text-xl"></i>
        </button>
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Cancel Application</h2>
        <p class="text-gray-700 mb-4">Are you sure you want to cancel this adoption application?</p>
        <form id="cancelForm" method="POST" action="" class="space-y-4">
            @csrf
            @method('POST')
            <div>
                <label for="cancelReason" class="block text-sm font-medium text-gray-700 mb-2">Reason for cancellation (optional)</label>
                <textarea id="cancelReason" name="cancel_reason" rows="3" placeholder="Tell us why you're cancelling (optional)"
                    class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"></textarea>
                <p class="text-xs text-gray-500 mt-1">Maximum 500 characters</p>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" id="cancelCancelBtn" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 disabled:opacity-50 disabled:cursor-not-allowed">
                    Confirm Cancel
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
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Schedule a Visit</h2>
        <p class="text-sm text-gray-600 mb-2">Please select a weekday (Monday-Friday) within the next 7 business days.</p>
        <p class="text-sm text-gray-600 mb-4">
            <strong>Business Hours:</strong> 8:00 AM - 5:00 PM<br>
            Please come as early as you can during these hours. Contact us if you cannot make it.
        </p>
        <form id="scheduleForm" method="POST" action="">
            @csrf
            <input type="hidden" name="application_id" id="scheduleAppId">
            <div class="mb-4">
                <label class="text-sm font-medium text-gray-600 block mb-2">Visit Date <span class="text-red-600">*</span></label>
                <input type="date" name="pickup_date" id="pickupDateInput" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500" required min="" max="">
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
    function scrollToApp(id) {
      const element = document.getElementById('app-' + id);
      if (element) {
          element.scrollIntoView({ behavior: 'smooth', block: 'center' });
          setTimeout(() => {
              openScheduleModal(id);
          }, 300);
      }
    }

    function copyToClipboard(text, element) {
      navigator.clipboard.writeText(text).then(function() {
          const toast = document.getElementById('copyToast');
          toast.classList.remove('translate-y-20', 'opacity-0');
          toast.classList.add('translate-y-0', 'opacity-100');
          
          const originalText = element.innerHTML;
          element.innerHTML = text + ' <i class="ph-fill ph-check text-sm ml-1 text-green-600"></i>';
          element.classList.add('text-green-600');
          
          setTimeout(function() {
              toast.classList.remove('translate-y-0', 'opacity-100');
              toast.classList.add('translate-y-20', 'opacity-0');
          }, 3000);
          
          setTimeout(function() {
              element.innerHTML = originalText;
              element.classList.remove('text-green-600');
          }, 2000);
      }).catch(function(err) {
          console.error('Failed to copy: ' + err);
      });
    }

    function openFullSize(imageSrc, applicationId) {
      const modal = document.getElementById('fullSizeModal');
      const fullSizeImage = document.getElementById('fullSizeImage');
      
      fullSizeImage.src = imageSrc;
      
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

    function toggleApplicant(id) {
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

    function openResendModal(appId) {
      const form = document.getElementById('resendForm');
      form.action = `/transactions/${appId}/resend-email`;
      document.getElementById('resendModal').classList.remove('hidden');
    }

    function openCancelModal(appId) {
      const form = document.getElementById('cancelForm');
      form.action = `/transactions/adoption-status/${appId}`;
      document.getElementById('cancelModal').classList.remove('hidden');
    }

    function openScheduleModal(appId) {
      const form = document.getElementById('scheduleForm');
      form.action = `/transactions/schedule-visit/${appId}`;
      
      document.getElementById('scheduleAppId').value = appId;
      
      const allowedDates = getNext7BusinessDays();
      const input = document.getElementById('pickupDateInput');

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

    document.addEventListener('DOMContentLoaded', function() {  
      const forms = document.querySelectorAll('form');
      forms.forEach(form => {
          form.addEventListener('submit', function(e) {
            const submitButton = this.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
                const originalText = submitButton.innerHTML;
                submitButton.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-2"></i>Processing...';
                
                submitButton.setAttribute('data-original-text', originalText);
                
                setTimeout(() => {
                    if (submitButton.disabled) {
                        submitButton.disabled = false;
                        const original = submitButton.getAttribute('data-original-text');
                        submitButton.innerHTML = original;
                    }
                }, 10000);
            }
        });
      });
    
      document.getElementById('closeResendModal')?.addEventListener('click', () => {
          document.getElementById('resendModal').classList.add('hidden');
      });

      document.getElementById('cancelResendBtn')?.addEventListener('click', () => {
          document.getElementById('resendModal').classList.add('hidden');
      });

      document.getElementById('closeCancelModal')?.addEventListener('click', () => {
          document.getElementById('cancelModal').classList.add('hidden');
      });

      document.getElementById('cancelCancelBtn')?.addEventListener('click', () => {
          document.getElementById('cancelModal').classList.add('hidden');
      });

      document.getElementById('closeScheduleModal')?.addEventListener('click', () => {
          document.getElementById('scheduleModal').classList.add('hidden');
      });

      document.getElementById('cancelScheduleBtn')?.addEventListener('click', () => {
          document.getElementById('scheduleModal').classList.add('hidden');
      });

      document.addEventListener('keydown', (e) => {
          if (e.key === 'Escape') {
              document.getElementById('resendModal')?.classList.add('hidden');
              document.getElementById('cancelModal')?.classList.add('hidden');
              document.getElementById('scheduleModal')?.classList.add('hidden');
              
              const fullSizeModal = document.getElementById('fullSizeModal');
              if (fullSizeModal && !fullSizeModal.classList.contains('hidden')) {
                  closeFullSize();
              }
          }
      });

      document.getElementById('resendModal')?.addEventListener('click', (e) => {
          if (e.target === e.currentTarget) {
              e.currentTarget.classList.add('hidden');
          }
      });

      document.getElementById('cancelModal')?.addEventListener('click', (e) => {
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

    function updateDownloadLink(event, element) {
      const baseUrl = element.getAttribute('data-base-url');
      const timestamp = Date.now();
      element.href = `${baseUrl}?t=${timestamp}`;
    }    

    // Add this to the existing adoptions.blade.php script section

const RESEND_COOLDOWN_DURATION = 60; // seconds
const RESEND_COOLDOWN_PREFIX = 'adoption_resend_cooldown_';

let resendCooldownIntervals = {};

/**
 * Check if application has active cooldown
 */
function hasActiveCooldown(appId) {
  const cooldownEnd = localStorage.getItem(RESEND_COOLDOWN_PREFIX + appId);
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
function startResendCooldown(appId, duration = RESEND_COOLDOWN_DURATION) {
  const cooldownEnd = Date.now() + (duration * 1000);
  localStorage.setItem(RESEND_COOLDOWN_PREFIX + appId, cooldownEnd);
  
  updateResendButton(appId, duration);
}

/**
 * Update resend button state with countdown
 */
function updateResendButton(appId, timeLeft) {
  const buttons = document.querySelectorAll(`button[onclick="openResendModal('${appId}')"]`);
  
  buttons.forEach(btn => {
    btn.disabled = true;
    const originalHTML = btn.innerHTML;
    btn.setAttribute('data-original-html', originalHTML);
    btn.innerHTML = `<i class="ph-fill ph-clock mr-1"></i>Wait ${timeLeft}s`;
    
    if (resendCooldownIntervals[appId]) {
      clearInterval(resendCooldownIntervals[appId]);
    }
    
    resendCooldownIntervals[appId] = setInterval(() => {
      timeLeft--;
      
      if (timeLeft <= 0) {
        endResendCooldown(appId);
      } else {
        btn.innerHTML = `<i class="ph-fill ph-clock mr-1"></i>Wait ${timeLeft}s`;
      }
    }, 1000);
  });
}

/**
 * End resend cooldown
 */
function endResendCooldown(appId) {
  if (resendCooldownIntervals[appId]) {
    clearInterval(resendCooldownIntervals[appId]);
    delete resendCooldownIntervals[appId];
  }
  
  localStorage.removeItem(RESEND_COOLDOWN_PREFIX + appId);
  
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
  const timeLeft = hasActiveCooldown(appId);
  if (timeLeft > 0) {
    return; // Button should already be disabled
  }
  
  const form = document.getElementById('resendForm');
  form.action = `/transactions/${appId}/resend-email`;
  document.getElementById('resendModal').classList.remove('hidden');
}

// Initialize cooldowns on page load
document.addEventListener('DOMContentLoaded', function() {
  // Check all resend buttons for active cooldowns
  document.querySelectorAll('button[onclick^="openResendModal"]').forEach(btn => {
    const match = btn.getAttribute('onclick').match(/openResendModal\('([^']+)'\)/);
    if (match) {
      const appId = match[1];
      const timeLeft = hasActiveCooldown(appId);
      if (timeLeft > 0) {
        updateResendButton(appId, timeLeft);
      }
    }
  });
  
  // Enhanced form submission for resend modal
  const resendForm = document.getElementById('resendForm');
  if (resendForm) {
    resendForm.addEventListener('submit', function(e) {
      const submitBtn = this.querySelector('button[type="submit"]');
      const appId = this.action.match(/\/transactions\/([^\/]+)\/resend-email/)[1];
      
      // Disable button and show loader
      submitBtn.disabled = true;
      const originalText = submitBtn.innerHTML;
      submitBtn.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-2"></i>Sending...';
      
      // Start cooldown
      setTimeout(() => {
        startResendCooldown(appId);
        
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
    Object.values(resendCooldownIntervals).forEach(interval => {
      clearInterval(interval);
    });
  });
});
  </script>
</x-transactions-layout>