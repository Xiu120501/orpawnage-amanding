<x-transactions-layout>
  <div class="max-w-[1600px] mx-auto">
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">My Abused/Stray Reports</h1>
        <p class="text-sm text-gray-600 mt-1">Track and manage your animal abuse and stray reports</p>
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

    <!-- Process Steps - Card Layout -->
    <div class="mb-8">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Step 1 -->
        <div class="bg-yellow-300 border border-yellow-400 rounded-lg p-4">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-8 h-8 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">1</div>
            <h4 class="font-semibold text-gray-800 text-sm">Submit Report</h4>
          </div>
          <p class="text-xs text-gray-700">Fill out the report form with all details about the incident and upload supporting photos.</p>
        </div>

        <!-- Step 2 -->
        <div class="bg-yellow-300 border border-yellow-400 rounded-lg p-4">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-8 h-8 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">2</div>
            <h4 class="font-semibold text-gray-800 text-sm">Team Review</h4>
          </div>
          <p class="text-xs text-gray-700">Our team reviews your submission and may contact you for further details or investigation.</p>
        </div>

        <!-- Step 3 -->
        <div class="bg-yellow-300 border border-yellow-400 rounded-lg p-4">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-8 h-8 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">3</div>
            <h4 class="font-semibold text-gray-800 text-sm">Emergency Cases</h4>
          </div>
          <p class="text-xs text-gray-700">For urgent emergencies requiring immediate attention, you may visit the City Veterinary Office directly.</p>
        </div>

        <!-- Step 4 -->
        <div class="bg-yellow-300 border border-yellow-400 rounded-lg p-4">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-8 h-8 bg-gray-800/10 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">4</div>
            <h4 class="font-semibold text-gray-800 text-sm">Case Resolution</h4>
          </div>
          <p class="text-xs text-gray-700">Once resolved, your report will be marked as completed. You can check status in your transactions.</p>
        </div>

        <!-- Info Banner -->
        <div class="md:col-span-2 lg:col-span-4">
          <div class="bg-orange-500/10 border border-orange-400 rounded-lg p-4">
            <div class="flex items-center gap-3">
              <i class="ph-fill ph-info text-orange-700 text-xl flex-shrink-0"></i>
              <div>
                <h4 class="font-semibold text-orange-700 text-sm mb-1">Important Reminders</h4>
                <p class="text-xs text-orange-700">While we review all reports, please understand that we may not be able to immediately investigate or resolve every case due to resource limitations. For life-threatening emergencies, contact local authorities or visit the City Veterinary Office directly.</p>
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

    <!-- Status Tabs -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6 overflow-hidden">
      <div class="border-b border-gray-200">
        <nav class="flex overflow-x-auto scrollbar-hidden" aria-label="Tabs">
          <a href="{{ request()->fullUrlWithQuery(['status' => 'pending']) }}"
            class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
              {{ (request('status') === 'pending' || !request('status')) ? 'border-yellow-500 text-yellow-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
            <i class="ph-fill ph-clock mr-2"></i>
            Pending
            <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ (request('status') === 'pending' || !request('status')) ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600' }}">
              {{ \App\Models\AnimalAbuseReport::where('user_id', Auth::id())->where('status', 'pending')->count() }}
            </span>
          </a>
          <a href="{{ request()->fullUrlWithQuery(['status' => 'action taken']) }}"
            class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
              {{ request('status') === 'action taken' ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
            <i class="ph-fill ph-check-circle mr-2"></i>
            Action Taken
            <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'action taken' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
              {{ \App\Models\AnimalAbuseReport::where('user_id', Auth::id())->where('status', 'action taken')->count() }}
            </span>
          </a>
          <a href="{{ request()->fullUrlWithQuery(['status' => 'rejected']) }}"
            class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
              {{ request('status') === 'rejected' ? 'border-red-500 text-red-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
            <i class="ph-fill ph-x-circle mr-2"></i>
            Rejected
            <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600' }}">
              {{ \App\Models\AnimalAbuseReport::where('user_id', Auth::id())->where('status', 'rejected')->count() }}
            </span>
          </a>
          <a href="{{ request()->fullUrlWithQuery(['status' => 'all']) }}"
            class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
              {{ (request('status') === 'all') ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
            <i class="ph-fill ph-files mr-2"></i>
            All Reports
            <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'all' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600' }}">
              {{ \App\Models\AnimalAbuseReport::where('user_id', Auth::id())->count() }}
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
                placeholder="Search by report number or contact"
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

          <input type="hidden" name="status" value="{{ is_array(request('status')) ? '' : request('status') }}" />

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
      {{ $abusedReports->appends(request()->except('page'))->links('vendor.pagination.simple-pagination') }}
    </div>

    @if($abusedReports->isEmpty())
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
      <i class="ph-fill ph-file-search text-6xl text-gray-300 mb-4"></i>
      <p class="text-lg text-gray-500">No abuse/stray reports found.</p>
    </div>
    @else
    <!-- Reports Grid -->
    <div class="space-y-4">
      @foreach($abusedReports as $report)
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow" id="report-{{ $report->id }}" data-report-id="{{ $report->id }}">
        <div class="p-4">
          <div class="flex flex-col lg:flex-row gap-4">
            <!-- Incident Image + Details -->
            <div class="flex gap-4 lg:flex-1">
              <!-- Incident Image -->
              <div class="flex-shrink-0 w-24 h-24 bg-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition-shadow group cursor-zoom-in"
                   onclick="openFullSize('{{ asset('storage/' . json_decode($report->incident_photos)[0]) }}', {{ $report->id }})">
                <img src="{{ asset('storage/' . json_decode($report->incident_photos)[0]) }}" alt="Incident photo"
                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200">
              </div>

              <!-- Report Details -->
              <div class="flex-1 min-w-0 space-y-2">
                <div class="flex items-start justify-between gap-2">
                  <h2 class="text-lg font-bold text-gray-900 truncate cursor-pointer hover:text-blue-600 transition-colors group relative" 
                      onclick="copyToClipboard('{{ $report->report_number }}', this)"
                      title="Click to copy">
                    {{ $report->report_number }}
                    <i class="ph-fill ph-copy text-sm ml-1 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                  </h2>
                  <span
                    data-report-id="{{ $report->id }}"
                    data-report-status="{{ $report->status }}"
                    class="transaction-status px-2.5 py-1 text-xs font-medium rounded-full whitespace-nowrap flex-shrink-0
                      {{ $report->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                      {{ $report->status === 'action taken' ? 'bg-green-100 text-green-700' : '' }}
                      {{ $report->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
                      @switch($report->status)
                        @case('pending') <i class="ph-fill ph-clock"></i> Pending @break
                        @case('action taken') <i class="ph-fill ph-check-circle"></i> Action Taken @break
                        @case('rejected') <i class="ph-fill ph-x-circle"></i> Rejected @break
                      @endswitch
                  </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-1.5 text-sm">
                  <div>
                    <span class="text-gray-500">Species:</span>
                    <span class="text-gray-900 font-medium ml-1">{{ ucwords(strtolower($report->species)) }}</span>
                  </div>
                  <div>
                    <span class="text-gray-500">Reporter:</span>
                    <span class="text-gray-900 ml-1">{{ ucwords(strtolower($report->full_name ?: 'Anonymous')) }}</span>
                  </div>
                  <div>
                    <span class="text-gray-500">Contact:</span>
                    <span class="text-gray-900 ml-1">{{ $report->contact_no }}</span>
                  </div>
                  <div>
                    <span class="text-gray-500">Incident Date:</span>
                    <span class="text-gray-900 ml-1">{{ $report->incident_date->format('M d, Y') }}</span>
                  </div>
                  <div class="col-span-1 sm:col-span-2">
                    <span class="text-gray-500">Location:</span>
                    <span class="text-gray-900 ml-1">{{ $report->incident_location }}</span>
                  </div>
                  <div class="col-span-1 sm:col-span-2">
                    <span class="text-gray-500">Condition:</span>
                    <span class="text-gray-900 ml-1">{{ ucwords($report->animal_condition) }}</span>
                  </div>
                  <div class="col-span-1 sm:col-span-2">
                    <span class="text-gray-500">Reported:</span>
                    <span class="text-gray-900 ml-1">{{ $report->created_at->format('M d, Y') }} <span class="text-gray-500 text-xs">({{ $report->created_at->diffForHumans() }})</span></span>
                  </div>
                </div>

                @if(($report->status === 'rejected' || $report->previous_status === 'rejected') && $report->reject_reason)
                <div class="mt-2 p-2 bg-red-50 border border-red-200 rounded text-xs">
                  <div>
                    <span class="text-red-800 font-medium">Reason:</span>
                    <p class="text-red-700 mt-1">{{ $report->reject_reason }}</p>
                  </div>
                </div>
                @endif
              </div>
            </div>

            <!-- Additional Details -->
            <div class="w-full lg:w-auto lg:flex-1 space-y-2 pt-4 border-t lg:border-t-0 lg:border-l lg:pl-4 border-gray-200">
              <button onclick="toggleReportDetails('{{ $report->id }}')" 
                class="w-full text-left lg:cursor-default">
                <h3 class="text-sm font-semibold text-gray-700 mb-2 flex items-center justify-between lg:justify-start">
                  <span><i class="ph-fill ph-info mr-1"></i>Report Details</span>
                  <i id="details-icon-{{ $report->id }}" class="ph-fill ph-caret-right text-sm lg:hidden"></i>
                </h3>
              </button>
              
              <div id="report-details-{{ $report->id }}" class="hidden lg:block">
                <div class="space-y-2 text-sm">
                  <div class="flex items-start">
                    <span class="text-gray-500 w-24 flex-shrink-0">Notes:</span>
                    <span class="text-gray-900 whitespace-pre-line">{{ $report->additional_notes }}</span>
                  </div>
                  
                  @if($report->incident_photos)
                  <div class="flex items-start">
                    <span class="text-gray-500 w-24 flex-shrink-0">Incident Photos:</span>
                    <div class="flex flex-wrap gap-2">
                      @foreach(json_decode($report->incident_photos) as $index => $photo)
                      <div class="w-16 h-16 rounded-lg overflow-hidden border border-gray-300 hover:border-blue-500 transition shadow-sm cursor-zoom-in"
                           onclick="openFullSize('{{ asset('storage/' . $photo) }}', {{ $report->id }})">
                        <img src="{{ asset('storage/' . $photo) }}" alt="Incident photo {{ $index + 1 }}"
                          class="w-full h-full object-cover hover:scale-105 transition-transform duration-200">
                      </div>
                      @endforeach
                    </div>
                  </div>
                  @endif
                </div>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="mt-3 pt-3 border-t border-gray-200 flex flex-wrap gap-2">
            <button type="button" onclick="openFullSize('{{ asset('storage/' . $report->valid_id_path) }}', {{ $report->id }})"
              class="px-3 py-1.5 text-xs border border-gray-300 text-gray-700 rounded hover:bg-gray-50 transition inline-flex items-center">
              <i class="ph-fill ph-image mr-1"></i>View ID
            </button>
          </div>

          @if($report->status === 'action taken' || $report->previous_status === 'action taken')
          <div class="mt-3 pt-3 border-t border-gray-200">
            <div class="inline-flex items-center px-3 py-1.5 bg-green-100 text-green-700 rounded text-xs font-medium">
              <i class="ph-fill ph-check-circle mr-1"></i>Action taken on {{ $report->updated_at->format('M d, Y \a\t h:i A') }}
            </div>
          </div>
          @endif

          @if($report->status === 'rejected' || $report->previous_status === 'rejected')
          <div class="mt-3 pt-3 border-t border-gray-200">
            <div class="inline-flex items-center px-3 py-1.5 bg-red-100 text-red-700 rounded text-xs font-medium">
              <i class="ph-fill ph-x-circle mr-1"></i>Rejected on {{ $report->updated_at->format('M d, Y \a\t h:i A') }}
            </div>
          </div>
          @endif
        </div>
      </div>
      @endforeach
    </div>
    @endif
  </div>

  <!-- Toast Notification -->
  <div id="copyToast" class="fixed bottom-4 left-4 bg-gray-900 text-white px-4 py-3 rounded-lg shadow-lg transform translate-y-20 opacity-0 transition-all duration-300 z-50 flex items-center gap-2">
    <i class="ph-fill ph-check-circle text-green-400"></i>
    <span class="whitespace-nowrap">Report number copied!</span>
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
          class="absolute left-2 top-1/2 -translate-y-1/2 z-10 text-white hover:text-yellow-400 transition-all bg-black/50 hover:bg-black/70 rounded-full p-3 opacity-0 group-hover:opacity-100">
          <i class="ph ph-caret-left text-2xl"></i>
        </button>
        
        <!-- Next Button -->
        <button onclick="navigateFullSize(1)"
          class="absolute right-2 top-1/2 -translate-y-1/2 z-10 text-white hover:text-yellow-400 transition-all bg-black/50 hover:bg-black/70 rounded-full p-3 opacity-0 group-hover:opacity-100">
          <i class="ph ph-caret-right text-2xl"></i>
        </button>
        
        <!-- Close Button - Top Right of Image -->
        <button onclick="closeFullSize()"
          class="absolute top-2 right-2 w-8 h-8 flex items-center justify-center text-white hover:text-yellow-400 transition-colors bg-black/80 hover:bg-black rounded-full shadow-lg border border-white/20">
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

  <script>
    let currentFullSizeIndex = 0;
    let fullSizeImages = [];
    let currentReportId = null;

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
        alert('Failed to copy: ' + err);
      });
    }

    function toggleReportDetails(id) {
      if (window.innerWidth >= 1024) return;
      
      const details = document.getElementById('report-details-' + id);
      const icon = document.getElementById('details-icon-' + id);
      
      if (details.classList.contains('hidden')) {
        details.classList.remove('hidden');
        icon.classList.remove('ph-caret-right');
        icon.classList.add('ph-caret-down');
      } else {
        details.classList.add('hidden');
        icon.classList.remove('ph-caret-down');
        icon.classList.add('ph-caret-right');
      }
    }

    function openFullSize(imageSrc, reportId) {
      const modal = document.getElementById('fullSizeModal');
      const fullSizeImage = document.getElementById('fullSizeImage');
      
      currentReportId = reportId;
      
      // Get the specific report element using the data attribute
      const reportElement = document.querySelector(`[data-report-id="${reportId}"]`);
      if (!reportElement) return;
      
      // Collect all images from THIS SPECIFIC report only
      fullSizeImages = [];
      const imageTypes = [];
      
      // Get incident photos from the report details section within this report
      const detailsSection = reportElement.querySelector(`#report-details-${reportId}`);
      if (detailsSection) {
        const incidentPhotos = detailsSection.querySelectorAll('img[alt^="Incident photo"]');
        incidentPhotos.forEach(img => {
          fullSizeImages.push(img.src);
          imageTypes.push('Incident Photo');
        });
      }
      
      // Find the clicked image index
      currentFullSizeIndex = fullSizeImages.findIndex(src => src === imageSrc);
      
      // If it's the valid ID (not found in incident photos)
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
  </script>
</x-transactions-layout>