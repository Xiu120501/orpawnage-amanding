<x-admin-layout>
  <div class="max-w-[1600px] mx-auto">
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-900">Manage Users</h1>
      <p class="text-sm text-gray-600 mt-1">View and manage all registered users on the platform.</p>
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
            <nav class="flex overflow-x-auto" aria-label="Tabs">
                <a href="{{ request()->fullUrlWithQuery(['status' => 'active']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'active' || !request('status') ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-check-circle mr-2"></i>
                    Active
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'active' || !request('status') ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\User::where('is_banned', false)->where('is_temporarily_banned', false)->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'admin']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'admin' ? 'border-purple-500 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-shield-check mr-2"></i>
                    Admin
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\User::where('isAdmin', true)->orWhere('isSuperAdmin', true)->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'verified']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'verified' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-seal-check mr-2"></i>
                    Verified
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'verified' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\User::whereNotNull('email_verified_at')->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'unverified']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'unverified' ? 'border-yellow-500 text-yellow-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-warning mr-2"></i>
                    Unverified
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'unverified' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\User::whereNull('email_verified_at')->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'banned']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'banned' ? 'border-red-500 text-red-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-prohibit mr-2"></i>
                    Banned
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'banned' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\User::where('isAdmin', false)->where('is_banned', true)->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'temporarily_banned']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ request('status') === 'temporarily_banned' ? 'border-orange-500 text-orange-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-clock mr-2"></i>
                    Temporarily Banned
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ request('status') === 'temporarily_banned' ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\User::where('isAdmin', false)->where('is_temporarily_banned', true)->count() }}
                    </span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'all']) }}"
                    class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-colors
                      {{ !request()->has('status') || request('status') === 'all' ? 'border-gray-500 text-gray-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <i class="ph-fill ph-users mr-2"></i>
                    All Users
                    <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ !request()->has('status') || request('status') === 'all' ? 'bg-gray-100 text-gray-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ \App\Models\User::count() }}
                    </span>
                </a>
            </nav>
        </div>

        <!-- Search and Sort -->
        <div class="p-4 bg-gray-50 border-b border-gray-200">
            <form method="GET" action="{{ route('admin.users') }}" class="flex flex-wrap gap-4 items-center">
              <div class="flex-1 min-w-[250px]">
                  <div class="relative">
                      <input type="text" name="search" value="{{ request('search') }}"
                          placeholder="Search by email or username"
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

              <!-- Keep the status parameter -->
              <input type="hidden" name="status" value="{{ request('status', 'active') }}" />
              
              <!-- Add a search button -->
              <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg text-sm hover:bg-blue-600 transition">
                  <i class="ph-fill ph-magnifying-glass mr-1"></i>Search
              </button>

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
      {{ $users->appends(request()->except('page'))->links('vendor.pagination.simple-pagination') }}
    </div>

    @if($users->isEmpty())
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
      <i class="ph-fill ph-users text-6xl text-gray-300 mb-4"></i>
      <p class="text-lg text-gray-500">No users found.</p>
    </div>
    @else
    <div class="bg-white shadow-md rounded-lg overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          @foreach($users as $user)
          <tr class="hover:bg-gray-50 cursor-pointer" onclick="showUserModal('{{ $user->id }}')">
            <td class="px-6 py-4">
              <div class="flex items-center">
                <div class="flex-shrink-0 h-10 w-10">
                  <img class="h-10 w-10 rounded-full" src="{{ asset('images/profile_pic.png') }}" alt="Avatar">
                </div>
                <div class="ml-4">
                  <div class="text-sm font-medium text-gray-900">{{ $user->username ?? 'No Name' }}</div>
                  <div class="text-sm text-gray-500">{{ $user->email }}</div>
                  <div class="mt-1">
                    @if($user->is_banned)
                    <span
                      class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Banned</span>
                    @elseif($user->is_temporarily_banned)
                    <span
                      class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">Temporarily Banned</span>
                    @elseif($user->isSuperAdmin)
                    <span
                      class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">SuperAdmin</span>
                    @elseif($user->isAdmin)
                    <span
                      class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">Admin</span>
                    @elseif($user->email_verified_at)
                    <span
                      class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                    @else
                    <span
                      class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Unverified</span>
                    @endif
                  </div>
                </div>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
      {{ $users->appends(request()->except('page'))->links() }}
    </div>
    @endif

    <!-- Audit Trail Section - Only for SuperAdmin -->
    @if(auth()->user()->isSuperAdmin)
    <div class="mt-12 bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="border-b border-gray-200 px-4 sm:px-6 py-4">
            <h2 class="text-base sm:text-lg font-semibold text-gray-900 flex items-center gap-2">
                <i class="ph-fill ph-clipboard-text text-blue-600"></i>
                Admin Audit Trail
            </h2>
            <p class="text-xs sm:text-sm text-gray-600 mt-1">Track all admin actions and modifications</p>
        </div>

        <!-- Audit Trail Filters -->
        <div class="p-3 sm:p-4 bg-gray-50 border-b border-gray-200">
            <form method="GET" action="{{ route('admin.users') }}" class="space-y-3">
                <!-- Hidden fields to preserve main user filters -->
                <input type="hidden" name="status" value="{{ request('status', 'active') }}" />
                <input type="hidden" name="search" value="{{ request('search') }}" />
                <input type="hidden" name="direction" value="{{ request('direction', 'desc') }}" />
                
                <!-- Search Input - Full Width on Mobile -->
                <div class="w-full">
                    <div class="relative">
                        <input type="text" name="audit_search" value="{{ request('audit_search') }}"
                              placeholder="Search actions, descriptions..."
                              class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg p-2.5 pl-10 focus:ring-2 focus:ring-blue-200 focus:border-blue-400 transition" />
                        <div class="absolute left-3 inset-y-0 flex items-center h-full pointer-events-none">
                            <i class="ph-fill ph-magnifying-glass text-gray-500"></i>
                        </div>
                    </div>
                </div>

                <!-- Date Input and Buttons Row -->
                <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
                    <div class="flex-1">
                        <input type="date" name="audit_date" value="{{ request('audit_date') }}"
                              class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg p-2.5 focus:ring-2 focus:ring-blue-200 focus:border-blue-400 transition" />
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 sm:flex-initial px-4 py-2 bg-blue-500 text-white rounded-lg text-sm hover:bg-blue-600 transition whitespace-nowrap">
                            <i class="ph-fill ph-magnifying-glass mr-1"></i>Search
                        </button>

                        @if(request('audit_search') || request('audit_date'))
                        <a href="{{ route('admin.users') }}?status={{ request('status', 'active') }}&search={{ request('search') }}&direction={{ request('direction', 'desc') }}"
                          class="flex-1 sm:flex-initial px-3 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300 transition text-center whitespace-nowrap">
                            <i class="ph-fill ph-x mr-1"></i><span class="hidden sm:inline">Clear</span>
                        </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- Audit Trail Content -->
        <div class="p-3 sm:p-6">
            @if($auditTrails->isEmpty())
            <div class="text-center py-8">
                <i class="ph-fill ph-clipboard-text text-4xl sm:text-6xl text-gray-300 mb-4"></i>
                <p class="text-base sm:text-lg text-gray-500">No audit trail records found.</p>
                @if(request('audit_search') || request('audit_date'))
                <p class="text-xs sm:text-sm text-gray-400 mt-2">Try adjusting your search filters</p>
                @endif
            </div>
            @else
            <div class="space-y-3 sm:space-y-4">
                @foreach($auditTrails as $audit)
                <div class="border border-gray-200 rounded-lg p-3 sm:p-4 hover:bg-gray-50 transition-colors">
                    <div class="flex flex-col space-y-3">
                        <!-- Header Section -->
                        <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3">
                            <!-- Admin Info -->
                            <div class="flex items-center gap-2 flex-1 min-w-0">
                                <img class="h-8 w-8 sm:h-10 sm:w-10 rounded-full flex-shrink-0" 
                                    src="{{ asset('images/profile_pic.png') }}" 
                                    alt="Admin Avatar">
                                <div class="min-w-0 flex-1">
                                    <div class="font-medium text-gray-900 text-sm sm:text-base truncate">
                                        {{ $audit->user->username }}
                                    </div>
                                    <div class="text-xs sm:text-sm text-gray-500 truncate">
                                        {{ $audit->user->email }}
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Action Badge -->
                            <span class="px-2 py-1 text-xs font-medium rounded-full self-start sm:self-auto whitespace-nowrap
                                @if(str_contains($audit->action, 'update')) bg-blue-100 text-blue-800
                                @elseif(str_contains($audit->action, 'delete')) bg-red-100 text-red-800
                                @elseif(str_contains($audit->action, 'create')) bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst(str_replace('_', ' ', $audit->action)) }}
                            </span>
                        </div>
                        
                        <!-- Description -->
                        <p class="text-sm sm:text-base text-gray-700 break-words">{{ $audit->description }}</p>
                        
                        <!-- Metadata -->
                        <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4 text-xs sm:text-sm text-gray-500">
                            <span class="flex items-center gap-1 flex-shrink-0">
                                <i class="ph-fill ph-clock"></i>
                                <span class="truncate">{{ $audit->created_at->format('M d, Y g:i A') }}</span>
                            </span>
                            @if($audit->ip_address)
                            <span class="flex items-center gap-1 flex-shrink-0">
                                <i class="ph-fill ph-globe"></i>
                                <span class="truncate">{{ $audit->ip_address }}</span>
                            </span>
                            @endif
                        </div>

                        <!-- Additional Data -->
                        @if($audit->data && !empty($audit->data))
                        <div class="mt-1">
                            <details class="group">
                                <summary class="cursor-pointer font-medium text-gray-700 text-sm hover:text-gray-900 flex items-center gap-1">
                                    <i class="ph-fill ph-caret-right group-open:rotate-90 transition-transform"></i>
                                    Additional Data
                                </summary>
                                <pre class="mt-2 p-2 bg-gray-100 rounded text-xs overflow-x-auto">{{ json_encode($audit->data, JSON_PRETTY_PRINT) }}</pre>
                            </details>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination for Audit Trail -->
            <div class="mt-4 sm:mt-6">
                {{ $auditTrails->appends(array_merge(request()->except('audit_page'), ['audit_page' => $auditTrails->currentPage()]))->links() }}
            </div>
            @endif
        </div>
    </div>
    @endif
  </div>

  <!-- User Details Modal -->
  <div id="userModal" class="fixed inset-0 px-1 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-2xl relative max-h-[70vh] overflow-y-auto scrollbar-hidden">
      <button type="button" id="closeUserModal" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
        <i class="ph ph-x"></i>
      </button>

      <div id="userModalContent">
        <!-- Content will be loaded via AJAX -->
        <div class="flex justify-center items-center h-64">
          <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-gray-900"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Grant Admin Confirmation Modal -->
  <div id="grantAdminModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
      <button onclick="closeConfirmModal('grantAdminModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
        <i class="ph-fill ph-x text-xl"></i>
      </button>
      <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
        <i class="ph-fill ph-shield-check text-purple-600"></i>
        Grant Admin Privileges
      </h2>
      <p class="text-sm text-gray-700 mb-4">Are you sure you want to grant admin privileges to this user?</p>
      <div class="bg-purple-50 border border-purple-200 rounded-lg p-3 mb-4">
        <p class="text-sm text-purple-800 font-medium mb-2">Important Notes:</p>
        <ul class="list-disc list-inside text-sm text-purple-700 space-y-1">
          <li>Admin users can access the admin dashboard</li>
          <li>Email change and account deletion option will be disabled for audit trail purposes</li>
          <li>They won't be able to access users management</li>
          <li>You can revoke these privileges at any time</li>
        </ul>
      </div>
      <form id="grantAdminForm" method="POST" action="">
        @csrf
        @method('PATCH')
        <div class="flex justify-end gap-3">
          <button type="button" onclick="closeConfirmModal('grantAdminModal')" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
          <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 flex items-center gap-2">
            <i class="ph-fill ph-shield-check"></i>
            Grant Admin Access
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Revoke Admin Confirmation Modal -->
  <div id="revokeAdminModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
      <button onclick="closeConfirmModal('revokeAdminModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
        <i class="ph-fill ph-x text-xl"></i>
      </button>
      <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
        <i class="ph-fill ph-shield-slash text-purple-600"></i>
        Revoke Admin Privileges
      </h2>
      <p class="text-sm text-gray-700 mb-4">Are you sure you want to revoke admin privileges from this user?</p>
      <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4">
        <p class="text-sm text-yellow-800">
          <i class="ph-fill ph-warning mr-1"></i>
          This user will lose access to the admin dashboard and all elevated permissions.
        </p>
      </div>
      <form id="revokeAdminForm" method="POST" action="">
        @csrf
        @method('PATCH')
        <div class="flex justify-end gap-3">
          <button type="button" onclick="closeConfirmModal('revokeAdminModal')" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
          <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 flex items-center gap-2">
            <i class="ph-fill ph-shield-slash"></i>
            Revoke Admin Access
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Applications Modal -->
  <div id="applicationsModal"
    class="fixed inset-0 px-1 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-xl relative max-h-[90vh] overflow-y-auto">
      <div class="flex justify-between items-center mb-4">
        <h3 id="modalTitle" class="text-lg font-medium text-gray-900"></h3>
        <button onclick="closeApplicationsModal()" class="text-gray-500 hover:text-gray-700">
          <i class="ph ph-x"></i>
        </button>
      </div>
      <div id="modalContent" class="max-h-96 overflow-y-auto scrollbar-hidden">
        <!-- Content will be loaded here dynamically -->
      </div>
    </div>
  </div>

  <!-- Ban Modal -->
  <div id="banModal" class="fixed inset-0 px-1 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
      <button type="button" id="closeBanModal" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
        <i class="ph-fill ph-x text-xl"></i>
      </button>

      <h2 class="text-xl font-semibold text-gray-800">Ban User</h2>
      <p class="mb-4">Please provide a reason for banning this user:</p>
      <p class="mb-4 text-red-500 text-sm">This will send an email notification to the user.</p>

      <form id="banForm" method="POST" action="">
        @csrf
        @method('PATCH')
        <input type="hidden" name="user_id" id="banUserId">

        <label for="ban_reason" class="block font-medium text-gray-700">Reason:</label>
        <textarea id="ban_reason" name="ban_reason" class="w-full border p-2 rounded-md mb-4" required></textarea>

        <button type="submit" id="banSubmitBtn" class="bg-red-500 px-4 py-2 text-white hover:bg-red-400 rounded-md w-full disabled:opacity-50 disabled:cursor-not-allowed">
          <i class="ph-fill ph-prohibit mr-2"></i>Confirm Ban
        </button>
      </form>
    </div>
  </div>

  <!-- Temporary Ban Modal -->
  <div id="temporaryBanModal"
    class="fixed inset-0 px-1 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
      <button type="button" id="closeTemporaryBanModal"
        class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
        <i class="ph-fill ph-x text-xl"></i>
      </button>

      <h2 class="text-xl font-semibold text-gray-800">Temporarily Ban User</h2>
      <p class="mb-4">Please provide a reason and select an expiration date for temporarily banning this user:</p>
      <p class="mb-4 text-orange-500 text-sm">This will send an email notification to the user.</p>

      <form id="temporaryBanForm" method="POST" action="">
        @csrf
        @method('PATCH')
        <input type="hidden" name="user_id" id="temporaryBanUserId">

        <div class="mb-4">
          <label for="temporary_ban_reason" class="block font-medium text-gray-700 mb-1">Reason:</label>
          <textarea id="temporary_ban_reason" name="temporary_ban_reason" class="w-full border p-2 rounded-md"
            required></textarea>
        </div>

        <div class="mb-4">
          <label for="temporary_ban_expires_at" class="block font-medium text-gray-700 mb-1">Ban Until:</label>
          <input type="datetime-local" id="temporary_ban_expires_at" name="temporary_ban_expires_at"
            class="w-full border p-2 rounded-md" required min="{{ now()->addDay()->format('Y-m-d\TH:i') }}">
          <p class="text-xs text-gray-500 mt-1">Select the date and time when the ban should be lifted</p>
        </div>

        <button type="submit" id="temporaryBanSubmitBtn"
          class="bg-orange-500 px-4 py-2 text-white hover:bg-orange-400 rounded-md w-full disabled:opacity-50 disabled:cursor-not-allowed">
          <i class="ph-fill ph-clock mr-2"></i>Confirm Temporary Ban
        </button>
      </form>
    </div>
  </div>

  <!-- Unban Confirmation Modal -->
  <div id="unbanModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
      <button onclick="closeConfirmModal('unbanModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
        <i class="ph-fill ph-x text-xl"></i>
      </button>
      <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
        <i class="ph-fill ph-arrow-counter-clockwise text-green-600"></i>
        Confirm Unban
      </h2>
      <p class="text-sm text-gray-700 mb-4">Are you sure you want to unban this user? They will regain full access to their account.</p>
      <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-4">
        <p class="text-sm text-green-800">
          <i class="ph-fill ph-check-circle mr-1"></i>
          The user will be notified via email about the account restoration.
        </p>
      </div>
      <form id="unbanForm" method="POST" action="">
        @csrf
        @method('PATCH')
        <div class="flex justify-end gap-3">
          <button type="button" onclick="closeConfirmModal('unbanModal')" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
          <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 flex items-center gap-2">
            <i class="ph-fill ph-arrow-counter-clockwise"></i>
            Confirm Unban
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Lift Temporary Ban Confirmation Modal -->
  <div id="liftTempBanModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
      <button onclick="closeConfirmModal('liftTempBanModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
        <i class="ph-fill ph-x text-xl"></i>
      </button>
      <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
        <i class="ph-fill ph-arrow-counter-clockwise text-green-600"></i>
        Lift Temporary Ban
      </h2>
      <p class="text-sm text-gray-700 mb-4">Are you sure you want to lift the temporary ban for this user? They will regain immediate access to their account.</p>
      <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-4">
        <p class="text-sm text-green-800">
          <i class="ph-fill ph-check-circle mr-1"></i>
          The user will be notified via email about the ban being lifted.
        </p>
      </div>
      <form id="liftTempBanForm" method="POST" action="">
        @csrf
        @method('PATCH')
        <div class="flex justify-end gap-3">
          <button type="button" onclick="closeConfirmModal('liftTempBanModal')" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
          <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 flex items-center gap-2">
            <i class="ph-fill ph-arrow-counter-clockwise"></i>
            Confirm Lift Ban
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Password Reset Confirmation Modal -->
  <div id="passwordResetModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
      <button onclick="closeConfirmModal('passwordResetModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
        <i class="ph-fill ph-x text-xl"></i>
      </button>
      <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
        <i class="ph-fill ph-key text-blue-600"></i>
        Send Password Reset Email
      </h2>
      <p class="text-sm text-gray-700 mb-4">Are you sure you want to send a password reset email to this user?</p>
      <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4">
        <p class="text-sm text-blue-800 font-medium mb-2">This will:</p>
        <ul class="list-disc list-inside text-sm text-blue-700 space-y-1">
          <li>Send a password reset link to the user's email</li>
          <li>Allow them to create a new password</li>
          <li>The link will expire after 60 minutes</li>
        </ul>
      </div>
      <form id="passwordResetForm" method="POST" action="">
        @csrf
        <div class="flex justify-end gap-3">
          <button type="button" onclick="closeConfirmModal('passwordResetModal')" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
          <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 flex items-center gap-2">
            <i class="ph-fill ph-paper-plane-tilt"></i>
            Send Reset Email
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Delete User Confirmation Modal -->
  <div id="deleteUserModal" class="fixed inset-0 px-4 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md relative">
      <button onclick="closeConfirmModal('deleteUserModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
        <i class="ph-fill ph-x text-xl"></i>
      </button>
      <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
        <i class="ph-fill ph-trash text-red-600"></i>
        Delete Unverified User
      </h2>
      <p class="text-sm text-gray-700 mb-4">Are you sure you want to permanently delete this unverified user account?</p>
      <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-4">
        <p class="text-sm text-red-800 font-medium mb-2">Warning:</p>
        <ul class="list-disc list-inside text-sm text-red-700 space-y-1">
          <li>This action cannot be undone</li>
          <li>All user data will be permanently deleted</li>
          <li>Only unverified users can be deleted</li>
        </ul>
      </div>
      <form id="deleteUserForm" method="POST" action="">
        @csrf
        @method('DELETE')
        <div class="flex justify-end gap-3">
          <button type="button" onclick="closeConfirmModal('deleteUserModal')" class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
          <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 flex items-center gap-2">
            <i class="ph-fill ph-trash"></i>
            Delete User
          </button>
        </div>
      </form>
    </div>
  </div>
  
  <script>
    function showUserModal(userId) {
      const modal = document.getElementById('userModal');
      modal.classList.remove('hidden');
      
      // Load user details via AJAX
      fetch(`/admin/users/${userId}/details`)
        .then(response => response.text())
        .then(html => {
          document.getElementById('userModalContent').innerHTML = html;
        })
        .catch(error => {
          console.error('Error loading user details:', error);
          document.getElementById('userModalContent').innerHTML = `
            <div class="p-4 text-red-500">
              Error loading user details. Please try again.
            </div>
          `;
        });
    }

    document.getElementById('closeUserModal').addEventListener('click', () => {
      document.getElementById('userModal').classList.add('hidden');
    });

    // Make these functions globally available
    window.showBanModal = function(userId) {
      document.getElementById('banUserId').value = userId;
      document.getElementById('banForm').action = `/admin/users/${userId}/ban`;
      document.getElementById('banModal').classList.remove('hidden');
      
      // Reset form and button state
      document.getElementById('banForm').reset();
      const submitBtn = document.getElementById('banSubmitBtn');
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="ph-fill ph-prohibit mr-2"></i>Confirm Ban';
        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
      }
    }

    window.showTemporaryBanModal = function(userId) {
      document.getElementById('temporaryBanUserId').value = userId;
      document.getElementById('temporaryBanForm').action = `/admin/users/${userId}/temporary-ban`;
      document.getElementById('temporaryBanModal').classList.remove('hidden');
      
      // Reset form and button state
      document.getElementById('temporaryBanForm').reset();
      const submitBtn = document.getElementById('temporaryBanSubmitBtn');
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="ph-fill ph-clock mr-2"></i>Confirm Temporary Ban';
        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
      }
    }

    window.openUnbanModal = function(userId, actionUrl) {
      const form = document.getElementById('unbanForm');
      form.action = actionUrl;
      document.getElementById('unbanModal').classList.remove('hidden');
    }

    window.openLiftTempBanModal = function(userId, actionUrl) {
      const form = document.getElementById('liftTempBanForm');
      form.action = actionUrl;
      document.getElementById('liftTempBanModal').classList.remove('hidden');
    }

    window.openPasswordResetModal = function(userId, actionUrl) {
      const form = document.getElementById('passwordResetForm');
      form.action = actionUrl;
      document.getElementById('passwordResetModal').classList.remove('hidden');
    }

    window.openGrantAdminModal = function(userId, actionUrl) {
      const form = document.getElementById('grantAdminForm');
      form.action = actionUrl;
      document.getElementById('grantAdminModal').classList.remove('hidden');
    }

    window.openRevokeAdminModal = function(userId, actionUrl) {
      const form = document.getElementById('revokeAdminForm');
      form.action = actionUrl;
      document.getElementById('revokeAdminModal').classList.remove('hidden');
    }

    window.openDeleteUserModal = function(userId, actionUrl) {
      const form = document.getElementById('deleteUserForm');
      form.action = actionUrl;
      document.getElementById('deleteUserModal').classList.remove('hidden');
    }

    function closeConfirmModal(modalId) {
      document.getElementById(modalId).classList.add('hidden');
    }

    // Initialize event listeners when the main page loads
    document.addEventListener('DOMContentLoaded', function() {
      // Handle ban modal close
      document.getElementById('closeBanModal')?.addEventListener('click', () => {
        document.getElementById('banModal').classList.add('hidden');
        document.getElementById('banForm').reset();
        const submitBtn = document.getElementById('banSubmitBtn');
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<i class="ph-fill ph-prohibit mr-2"></i>Confirm Ban';
          submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        }
      });
      
      // Handle temporary ban modal close
      document.getElementById('closeTemporaryBanModal')?.addEventListener('click', () => {
        document.getElementById('temporaryBanModal').classList.add('hidden');
        document.getElementById('temporaryBanForm').reset();
        const submitBtn = document.getElementById('temporaryBanSubmitBtn');
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<i class="ph-fill ph-clock mr-2"></i>Confirm Temporary Ban';
          submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        }
      });

      // Handle ban form submission
      document.getElementById('banForm')?.addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('banSubmitBtn');
        if (submitBtn && !submitBtn.disabled) {
          submitBtn.disabled = true;
          submitBtn.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-2"></i>Processing...';
          submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
        }
      });

      // Handle temporary ban form submission
      document.getElementById('temporaryBanForm')?.addEventListener('submit', function(e) {
        const expiryDate = new Date(document.getElementById('temporary_ban_expires_at').value);
        const now = new Date();
        
        if (expiryDate <= now) {
          e.preventDefault();
          alert('Expiration date must be in the future.');
          return false;
        }
        
        const submitBtn = document.getElementById('temporaryBanSubmitBtn');
        if (submitBtn && !submitBtn.disabled) {
          submitBtn.disabled = true;
          submitBtn.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-2"></i>Processing...';
          submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
        }
      });

      // Handle confirmation modal forms
      const confirmForms = document.querySelectorAll('#unbanForm, #liftTempBanForm, #passwordResetForm, #grantAdminForm, #revokeAdminForm, #deleteUserForm');
      confirmForms.forEach(form => {
        form.addEventListener('submit', function(e) {
          const submitButton = this.querySelector('button[type="submit"]');
          if (submitButton && !submitButton.disabled) {
            submitButton.disabled = true;
            const originalText = submitButton.innerHTML;
            submitButton.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-2"></i>Processing...';
            submitButton.setAttribute('data-original-text', originalText);
            
            // Re-enable after 10 seconds as fallback
            setTimeout(() => {
              if (submitButton.disabled) {
                submitButton.disabled = false;
                const original = submitButton.getAttribute('data-original-text');
                if (original) submitButton.innerHTML = original;
              }
            }, 10000);
          }
        });
      });

      // Close modals when clicking outside
      ['banModal', 'temporaryBanModal', 'unbanModal', 'liftTempBanModal', 'passwordResetModal', 'grantAdminModal', 'revokeAdminModal', 'deleteUserModal'].forEach(modalId => {
        document.getElementById(modalId)?.addEventListener('click', function(e) {
          if (e.target === this) {
            this.classList.add('hidden');
            
            // Reset forms based on modal type
            if (modalId === 'banModal') {
              document.getElementById('banForm').reset();
              const btn = document.getElementById('banSubmitBtn');
              if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="ph-fill ph-prohibit mr-2"></i>Confirm Ban';
                btn.classList.remove('opacity-50', 'cursor-not-allowed');
              }
            } else if (modalId === 'temporaryBanModal') {
              document.getElementById('temporaryBanForm').reset();
              const btn = document.getElementById('temporaryBanSubmitBtn');
              if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="ph-fill ph-clock mr-2"></i>Confirm Temporary Ban';
                btn.classList.remove('opacity-50', 'cursor-not-allowed');
              }
            }
          }
        });
      });

      // Handle escape key to close modals
      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
          ['banModal', 'temporaryBanModal', 'unbanModal', 'liftTempBanModal', 'passwordResetModal', 'grantAdminModal', 'revokeAdminModal'].forEach(modalId => {
            const modal = document.getElementById(modalId);
            if (modal && !modal.classList.contains('hidden')) {
              modal.classList.add('hidden');
              
              // Reset forms
              if (modalId === 'banModal') {
                document.getElementById('banForm').reset();
                const btn = document.getElementById('banSubmitBtn');
                if (btn) {
                  btn.disabled = false;
                  btn.innerHTML = '<i class="ph-fill ph-prohibit mr-2"></i>Confirm Ban';
                  btn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
              } else if (modalId === 'temporaryBanModal') {
                document.getElementById('temporaryBanForm').reset();
                const btn = document.getElementById('temporaryBanSubmitBtn');
                if (btn) {
                  btn.disabled = false;
                  btn.innerHTML = '<i class="ph-fill ph-clock mr-2"></i>Confirm Temporary Ban';
                  btn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
              }
            }
          });
        }
      });
    });

    // Define functions for applications modal
    function showApplicationsModal(type, items) {
      const modal = document.getElementById('applicationsModal');
      const title = document.getElementById('modalTitle');
      const content = document.getElementById('modalContent');
      
      switch(type) {
        case 'adoption':
          title.textContent = 'Adoption Applications';
          break;
        case 'surrender':
          title.textContent = 'Surrender Applications';
          break;
        case 'abuse':
          title.textContent = 'Abuse Reports';
          break;
        case 'missing':
          title.textContent = 'Missing Pet Reports';
          break;
      }
      
      let html = '';
      if (items && items.length > 0) {
        items.forEach(item => {
          html += `
            <div class="border-b border-gray-200 py-2">
              <div class="font-medium">${item.transaction_number || item.report_number}</div>
              <div class="text-gray-500">${item.previous_status || item.status}</div>
              <div class="text-xs text-gray-400">${new Date(item.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}</div>
            </div>
          `;
        });
      } else {
        html = '<p class="text-gray-500">No items found</p>';
      }
      
      content.innerHTML = html;
      modal.classList.remove('hidden');
    }

    function closeApplicationsModal() {
      document.getElementById('applicationsModal').classList.add('hidden');
    }

    // Make it globally available
    window.showApplicationsModal = showApplicationsModal;
  </script>
</x-admin-layout>