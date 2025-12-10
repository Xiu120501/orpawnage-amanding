<!DOCTYPE html>
<html lang="en" class="smooth-scroll scrollbar-hidden">

<head>
  <meta charset="UTF-8" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
  {{--
  <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet" /> --}}
  <link rel="icon" href="{{ asset('images/orpawnage-logo.png') }}" type="image/x-icon">
  @vite(['resources/css/admin/style.css', 'resources/css/admin/fonts/phosphor/phosphor.css',
  'resources/css/admin/fonts/phosphor/phosphor-fill.css', 'resources/css/admin/fonts/phosphor/phosphor-bold.css',
  'resources/css/admin/fonts/remix/remixicon.css'])
  <script src="https://cdn.tailwindcss.com"></script>
  {{-- <script src="https://unpkg.com/@phosphor-icons/web@2.1.1"></script> --}}
  <script src="{{ asset('js/theme.js') }}"></script>
  <title>Orpawnage | Admin</title>

  <style>
    .draggable-item {
      transition: transform 0.2s ease;
      cursor: grab;
      user-select: none;
    }

    .draggable-item.dragging {
      opacity: 0.5;
      transform: scale(1.02);
      cursor: grabbing;
      z-index: 1000;
      position: relative;
      background: rgba(255, 255, 255, 0.9);
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }

    #staffGrid {
      min-height: 300px;
      position: relative;
    }

    /* Main content always full width (no margin for sidebar) */
    .main {
      margin-left: 0 !important;
      width: 100% !important;
    }

    .sidebar-menu {
      transform: translateX(-100%);
      transition: transform 0.3s ease;
    }

    .sidebar-menu.-translate-x-full {
      transform: translateX(-100%);
    }

    .sidebar-menu:not(.-translate-x-full) {
      transform: translateX(0);
    }

    /* Overlay hidden by default - prevents flash */
    .sidebar-overlay {
      display: none;
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .sidebar-overlay:not(.hidden) {
      display: block;
      opacity: 1;
    }

    @keyframes slide-in {
      from {
        transform: translateX(100%);
        opacity: 0;
      }
      to {
        transform: translateX(0);
        opacity: 1;
      }
    }

    .animate-slide-in {
      animation: slide-in 0.3s ease-out;
    }

    #admin-update-toasts {
      max-height: 80vh;
      overflow-y: auto;
    }
  </style>
</head>

<body class="text-gray-800 font-inter">
  <!-- start: Sidebar -->
  <div
    class="fixed left-0 top-0 w-64 h-full bg-white p-4 z-50 sidebar-menu -translate-x-full transition-transform flex flex-col border-r border-gray-300">
    <a href="/" target="_blank" class="flex items-center pb-4 border-b border-b-gray-300">
      <img src="{{ asset('images/orpawnage-brand-logo-2.PNG') }}" alt="logo" class="h-8 rounded object-cover" />
      {{-- <span class="text-lg font-bold text-yellow-500 ml-3">
        Or<span class="text-orange-500">PAW</span>nage
      </span> --}}
    </a>
    <div class="flex-1 overflow-y-auto">
      <ul class="mt-4">
        <li class="mb-1 group {{ request()->is('admin') ? 'active' : '' }}">
          <a href="/admin"
            class="flex items-center py-2 px-4 text-gray-900 hover:bg-yellow-400 hover:text-black hover:font-semibold rounded-md group-[.active]:bg-yellow-400 group-[.active]:text-black">
            <i class="ph-fill ph-squares-four mr-3 text-lg"></i>
            <span class="text-sm">Dashboard</span>
          </a>
        </li>
        <li class="mb-1 group {{ request()->is('admin/pet-profiles') ? 'active' : '' }}">
          <a href="/admin/pet-profiles"
            class="flex items-center py-2 px-4 text-gray-900 hover:bg-yellow-400 hover:text-black hover:font-semibold rounded-md group-[.active]:bg-yellow-400 group-[.active]:text-black">
            <i class=" ph-fill ph-paw-print mr-3 text-lg"></i>
            <span class="text-sm">Pet Profiles</span>
          </a>
        </li>
        <li
          class="mb-1 group {{ request()->is('admin/adoption-applications') || request()->is('admin/surrender-applications') ? 'selected' : '' }}">
          <a href="#"
            class="flex items-center py-2 px-4 text-gray-900 hover:bg-yellow-400 hover:text-black hover:font-semibold transition-colors duration-300 rounded-md group-[.active]:bg-gray-800 group-[.active]:text-white group-[.selected]:bg-yellow-400/60 group-[.selected]:text-black sidebar-dropdown-toggle">
            <i class="ph-fill ph-mailbox mr-3 text-lg"></i>
            <span class="text-sm">Applications</span>
            <i class="ri-arrow-right-s-line ml-auto group-[.selected]:rotate-90"></i>
          </a>
          <ul class="pl-7 mt-2 hidden group-[.selected]:block">
            <li class="mb-1 group {{ request()->is('admin/adoption-applications') ? 'active' : '' }}">
              <a href="/admin/adoption-applications"
                class="text-gray-900 text-sm flex items-center before:contents-[''] before:w-1 hover:bg-yellow-400 hover:text-black hover:font-semibold p-2 rounded-full group-[.active]:bg-yellow-400 group-[.active]:text-black">
                Adoption Applications
              </a>

            </li>
            <li class="mb-1 group {{ request()->is('admin/surrender-applications') ? 'active' : '' }}">
              <a href="/admin/surrender-applications"
                class="text-gray-900 text-sm flex items-center before:contents-[''] before:w-1 hover:bg-yellow-400 hover:text-black hover:font-semibold p-2 rounded-full group-[.active]:bg-yellow-400 group-[.active]:text-black">
                Surrender Applications
              </a>

            </li>
          </ul>
        </li>
        <li
          class="mb-1 group {{ request()->is('admin/abused-or-stray-pets') || request()->is('admin/missing-pets') ? 'selected' : '' }}">
          <a href="#"
            class="flex items-center py-2 px-4 text-gray-900 hover:bg-yellow-400 hover:text-black hover:font-semibold transition-colors duration-300 rounded-md group-[.active]:bg-gray-800 group-[.active]:text-white group-[.selected]:bg-yellow-400/60 group-[.selected]:text-black sidebar-dropdown-toggle">
            <i class="ph-fill ph-warning-circle mr-3 text-lg"></i>
            <span class="text-sm">Reports</span>
            <i class="ri-arrow-right-s-line ml-auto group-[.selected]:rotate-90"></i>
          </a>
          <ul class="pl-7 mt-2 hidden group-[.selected]:block">
            <li class="mb-1 group {{ request()->is('admin/missing-pets') ? 'active' : '' }}">
              <a href="/admin/missing-pets"
                class="text-gray-900 text-sm flex items-center before:contents-[''] before:w-1 hover:bg-yellow-400 hover:text-black hover:font-semibold p-2 rounded-full group-[.active]:bg-yellow-400 group-[.active]:text-black">
                Missing Pets
              </a>

            </li>
            <li class="mb-1 group {{ request()->is('admin/abused-or-stray-pets') ? 'active' : '' }}">
              <a href="/admin/abused-or-stray-pets"
                class="text-gray-900 text-sm flex items-center before:contents-[''] before:w-1 hover:bg-yellow-400 hover:text-black hover:font-semibold p-2 rounded-full group-[.active]:bg-yellow-400 group-[.active]:text-black">
                Abused / Stray Pets
              </a>

            </li>
          </ul>
        </li>

        <li class="mb-1 group {{ request()->is('admin/archives') ? 'active' : '' }}">
          <a href="/admin/archives"
            class="flex items-center py-2 px-4 text-gray-900 hover:bg-yellow-400 hover:text-black hover:font-semibold rounded-md group-[.active]:bg-yellow-400 group-[.active]:text-black">
            <i class=" ph-fill ph-archive mr-3 text-lg"></i>
            <span class="text-sm">Archives</span>
          </a>
        </li>

        <li class="mb-1 group {{ request()->is('admin/bug-reports') ? 'active' : '' }}">
          <a href="/admin/bug-reports"
            class="flex items-center py-2 px-4 text-gray-900 hover:bg-yellow-400 hover:text-black hover:font-semibold rounded-md group-[.active]:bg-yellow-400 group-[.active]:text-black">
            <i class="ph-fill ph-bug mr-3 text-lg"></i>
            <span class="text-sm">Bug Reports</span>
          </a>
        </li>

        <li class="mb-1 group {{ request()->is('admin/gallery') ? 'active' : '' }}">
          <a href="/admin/gallery"
            class="flex items-center py-2 px-4 text-gray-900 hover:bg-yellow-400 hover:text-black hover:font-semibold rounded-md group-[.active]:bg-yellow-400 group-[.active]:text-black">
            <i class=" ph-fill ph-images-square mr-3 text-lg"></i>
            <span class="text-sm">Gallery</span>
          </a>
        </li>

        @if(auth()->user()->isSuperAdmin)
        <li class="mb-1 group {{ request()->is('admin/users') ? 'active' : '' }}">
          <a href="/admin/users"
            class="flex items-center py-2 px-4 text-gray-900 hover:bg-yellow-400 hover:text-black hover:font-semibold rounded-md group-[.active]:bg-yellow-400 group-[.active]:text-black">
            <i class=" ph-fill ph-user mr-3 text-lg"></i>
            <span class="text-sm">Users</span>
          </a>
        </li>
        @endif

        <li class="mb-1 group {{ request()->is('admin/team-members') ? 'active' : '' }}">
          <a href="/admin/team-members"
            class="flex items-center py-2 px-4 text-gray-900 hover:bg-yellow-400 hover:text-black hover:font-semibold rounded-md group-[.active]:bg-yellow-400 group-[.active]:text-black">
            <i class=" ph-fill ph-users-four mr-3 text-lg"></i>
            <span class="text-sm">Team Members</span>
          </a>
        </li>
      </ul>
    </div>

    <!-- Fixed bottom items -->
    <div>
      <ul>
        <!-- Settings Item -->
        <li class="mb-2 pb-2 group border-b border-gray-300">
          <button onclick="openSettingsModal()"
            class="w-full text-left flex items-center py-2 px-4 text-gray-900 hover:bg-yellow-400 hover:text-black hover:font-semibold rounded-md">
            <i class="ph-fill ph-gear-six mr-3 text-lg"></i>
            <span class="text-sm">Settings</span>
          </button>
        </li>

        <!-- Profile Info + Logout -->
        <li class="my-3 px-2">
          <div class="flex items-center gap-3">
            <!-- User Image -->
            <img src="{{ asset('images/orpawnage-logo.png') }}" alt="User" class="w-10 h-10 rounded object-cover" />

            <!-- Admin Info -->
            <div class="flex flex-col text-gray-900 text-sm leading-tight flex-1 max-w-28">
              <span class="text-xs truncate">{{ Auth::user()->email }}</span>
              <span class="font-semibold text-xs text-gray-400 truncate">{{ Auth::user()->isSuperAdmin ? 'SuperAdmin' : 'Admin' }}</span>
            </div>

            <!-- Logout Button -->
            <button type="button" onclick="openLogoutModal()"
              class="w-10 h-10 rounded-full text-gray-900 flex items-center justify-center text-xl hover:bg-yellow-400 hover:text-black transition-colors">
              <i class="ph-fill ph-sign-out"></i>
            </button>
          </div>
        </li>
      </ul>
    </div>
  </div>
  <div class="fixed top-0 left-0 w-full h-full bg-black/50 z-40 lg:hidden sidebar-overlay hidden"></div>
  <!-- end: Sidebar -->

  <!-- start: Main -->
  <main class="relative min-h-screen transition-all main bg-gradient-to-b from-orange-50 to-white">
    <!-- Desktop/Large screens: warm gradient + subtle pattern background -->
    <div class="hidden sm:block absolute inset-0 z-0">
      <div class="absolute inset-0 bg-gradient-to-br from-amber-50 via-orange-50 to-rose-100">
      </div>
      <div class="absolute inset-0 opacity-20"
        style="background-image: radial-gradient(rgba(251, 191, 36, 0.1) 1px, transparent 1px); background-size: 22px 22px;">
      </div>
      <!-- Paw accents sprinkled like background (non-interactive) -->
      <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
        <i class="ph-fill ph-paw-print absolute text-yellow-400 opacity-20 text-7xl -top-10 left-8"></i>
        <i class="ph-fill ph-paw-print absolute text-orange-400 opacity-15 text-6xl top-6 left-1/4"></i>
        <i class="ph-fill ph-paw-print absolute text-rose-400 opacity-15 text-5xl top-10 right-1/3"></i>
        <i class="ph-fill ph-paw-print absolute text-yellow-400 opacity-10 text-8xl top-1/3 -left-6"></i>
        <i class="ph-fill ph-paw-print absolute text-orange-400 opacity-15 text-7xl top-1/2 left-1/5"></i>
        <i class="ph-fill ph-paw-print absolute text-rose-400 opacity-10 text-6xl top-2/3 left-1/2"></i>
        <i class="ph-fill ph-paw-print absolute text-yellow-400 opacity-15 text-7xl bottom-10 right-16"></i>
        <i class="ph-fill ph-paw-print absolute text-orange-400 opacity-10 text-5xl bottom-24 right-1/4"></i>
        <i class="ph-fill ph-paw-print absolute text-rose-400 opacity-15 text-6xl bottom-8 left-1/3"></i>
        <!-- Extra right-side sprinkles -->
        <i class="ph-fill ph-paw-print absolute text-yellow-400 opacity-15 text-6xl top-4 right-6"></i>
        <i class="ph-fill ph-paw-print absolute text-orange-400 opacity-10 text-5xl top-1/4 right-10"></i>
        <i class="ph-fill ph-paw-print absolute text-rose-400 opacity-15 text-7xl top-1/3 right-1/6"></i>
        <i class="ph-fill ph-paw-print absolute text-yellow-400 opacity-10 text-6xl top-1/2 right-3"></i>
        <i class="ph-fill ph-paw-print absolute text-orange-400 opacity-15 text-7xl bottom-1/3 right-8"></i>
        <i class="ph-fill ph-paw-print absolute text-rose-400 opacity-10 text-5xl bottom-1/5 right-1/12"></i>
        <i class="ph-fill ph-paw-print absolute text-yellow-400 opacity-15 text-6xl bottom-6 right-4"></i>
      </div>
    </div>
    <div class="relative py-2 px-6 bg-white flex items-center shadow-md shadow-black/5 sticky top-0 left-0 z-40"
      id="main-header">
      <button type="button" class="text-lg text-gray-600 sidebar-toggle">
        <i class="ri-menu-line"></i>
      </button>
      <ul class="flex items-center text-sm ml-4 flex-1">
        <li class="mr-2">
          <a href="#" class="text-gray-400 hover:text-gray-600 font-medium">Dashboard</a>
        </li>
        <li class="text-gray-600 mr-2 font-medium flex items-center"><i class="ph-bold ph-caret-right"></i></li>
        <li class="text-gray-600 mr-2 font-medium">{{ Route::currentRouteName() ? ucwords(str_replace(['.', '-'], ' ', Route::currentRouteName())) : '' }}</li>
        
        <!-- Notification Bell -->
        <li class="ml-auto">
          <div id="admin-notification-bell" class="inline-block"></div>
          <div id="admin-alerts" class="fixed top-20 right-4 z-50 flex flex-col gap-2 pointer-events-none" style="width: min(92vw, 520px);"></div> 
        </li>
      </ul>

    </div>

    <div class="relative z-30 p-6 w-full">
      {{ $slot }}
    </div>
  </main>
  <!-- end: Main -->

  @php
  // Determine which tab should be active based on the errors
  $activeTab = 'account-tab';
  if ($errors->has('current_password') || $errors->has('password')) {
  $activeTab = 'password-tab';
  } elseif ($errors->has('email') || $errors->has('email_current_password')) {
  $activeTab = 'account-tab';
  }

  // Check if modal should be open
  $modalOpen = $errors->has('email') || $errors->has('email_current_password') ||
  $errors->has('current_password') || $errors->has('password')
  @endphp

<!-- Settings Modal -->
  <div id="settingsModal" class="{{ $modalOpen ? '' : 'hidden' }} fixed inset-0 z-50 flex items-start sm:items-center justify-center p-4 overflow-y-auto">
  <!-- Background overlay -->
  <div class="fixed inset-0 bg-gray-500 opacity-75" aria-hidden="true"></div>

      <!-- Modal content -->
      <div
        class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle w-full sm:max-w-3xl sm:w-full">
        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
          <div class="sm:flex sm:items-start">
            <div class="w-full">
              <!-- Header -->
              <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-900">
                  <i class="ph-fill ph-gear mr-2 text-yellow-500"></i>{{ auth()->user()->isSuperAdmin ? 'Super' : '' }}Admin Settings
                </h3>
                <button onclick="closeSettingsModal()" class="text-gray-400 hover:text-gray-500">
                  <i class="ph-fill ph-x text-2xl"></i>
                </button>
              </div>

              <!-- Tabs -->
              <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8">
                  <button onclick="switchTab('account-tab')" id="account-tab-btn"
                    class="tab-button whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'account-tab' ? 'border-yellow-500 text-yellow-600' : 'border-transparent text-gray-500' }}">
                    Account
                  </button>
                  <button onclick="switchTab('password-tab')" id="password-tab-btn"
                    class="tab-button whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'password-tab' ? 'border-yellow-500 text-yellow-600' : 'border-transparent text-gray-500' }}">
                    Security
                  </button>
                </nav>
              </div>

              <!-- Tab content -->
              <div class="py-4">
                <!-- Success Alert -->
                @if(session('settings-success'))
                <div id="alert-3"
                  class="flex items-center pl-4 pr-6 py-3 mb-4 text-green-800 rounded-lg bg-green-50 border-l-4 border-green-400"
                  role="alert">
                  <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    fill="currentColor" viewBox="0 0 20 20">
                    <path
                      d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                  </svg>
                  <span class="sr-only">Info</span>
                  <div class="ms-3 text-sm font-medium">
                    {!! session('settings-success') !!}
                  </div>
                  <button type="button"
                    class="ms-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex items-center justify-center h-8 w-8"
                    data-dismiss-target="#alert-3" aria-label="Close">
                    <span class="sr-only">Close</span>
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                      viewBox="0 0 14 14">
                      <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                    </svg>
                  </button>
                </div>
                @endif

                <!-- Account Tab -->
                <div id="account-tab" class="tab-content {{ $activeTab === 'account-tab' ? 'activeTab' : 'hidden' }}">
                  <!-- Overview / Verification -->
                  <div class="bg-yellow-50 border-l-4 border-yellow-400 rounded-r-lg p-4 mb-6">
                    <div class="flex items-center justify-between">
                      <div class="flex items-start">
                        <i class="ph-fill ph-warning text-yellow-500 text-xl mr-2"></i>
                        <div>
                          <h3 class="text-lg font-medium text-gray-900">Email Verification</h3>
                          <p class="text-sm text-gray-700">
                            Status: <span
                              class="{{ auth()->user()->hasVerifiedEmail() ? 'text-green-600 font-medium' : 'text-red-600 font-medium' }}">
                              {{ auth()->user()->hasVerifiedEmail() ? 'Verified' : 'Not Verified' }}
                            </span>
                          </p>
                        </div>
                      </div>
                      @unless(auth()->user()->hasVerifiedEmail())
                      <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit"
                          class="text-sm bg-yellow-500 hover:bg-yellow-600 text-yellow-800 px-4 py-2 rounded-md transition">
                          Resend Verification
                        </button>
                      </form>
                      @endunless
                    </div>
                  </div>

                  <!-- Profile & Contact -->
                  <div class="grid grid-cols-1 {{ auth()->user()->isSuperAdmin ? 'md:grid-cols-1' : ''}} gap-6">
                    <!-- Email Update -->
                    @if (auth()->user()->isSuperAdmin)
                    <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 shadow-sm">
                      <h3 class="text-base font-semibold text-gray-800 mb-4 flex items-center">
                        <i class="ph-fill ph-envelope mr-2 text-yellow-500"></i>Change Email
                      </h3>
                      <form method="POST" action="{{ route('admin.settings.email.update') }}" id="emailUpdateForm">
                        @csrf
                        @method('PATCH')
                        <div class="space-y-4">
                          <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Current Email</label>
                            <input type="email" value="{{ auth()->user()->email }}"
                              class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm bg-gray-100" readonly>
                          </div>
                          <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">New Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                              class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-yellow-300 focus:border-yellow-400"
                              placeholder="New email address">
                            <x-form-error name="email" />
                          </div>
                          <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Current Password</label>
                            <div class="relative">
                              <input type="password" name="email_current_password" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-yellow-300 focus:border-yellow-400"
                                placeholder="Enter your current password">
                              <button type="button" onclick="togglePasswordVisibility(this)"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-600">
                                <i class="ph-fill ph-eye text-lg"></i>
                              </button>
                            </div>
                            <x-form-error name="email_current_password" />
                          </div>
                          <div class="pt-1 flex justify-end">
                            <button type="submit"
                              class="px-4 py-2 bg-yellow-500 text-yellow-800 text-sm font-medium rounded-lg hover:bg-yellow-600 transition duration-300 flex items-center justify-center shadow">
                              <i class="ph-fill ph-check-circle mr-2"></i>Save
                            </button>
                          </div>
                        </div>
                      </form>
                    </div>
                    @endif
                  </div>
                </div>

                <!-- Password Tab -->
                <div id="password-tab" class="tab-content {{ $activeTab === 'password-tab' ? 'activeTab' : 'hidden' }}">
                  <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 shadow-sm">
                    <h3 class="text-base font-semibold text-gray-800 mb-4 flex items-center">
                      <i class="ph-fill ph-lock mr-2 text-yellow-500"></i>
                      @if(auth()->user()->signed_up_with_google && !auth()->user()->has_set_password)
                      Set a Password
                      @else
                      Change Password
                      @endif
                    </h3>

                    @if(auth()->user()->signed_up_with_google && !auth()->user()->has_set_password)
                    <!-- Password Setup Form (for Google sign-ups without password) -->
                    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-4 rounded-r-lg">
                      <div class="flex items-center">
                        <i class="ph-fill ph-info text-blue-500 text-xl mr-2"></i>
                        <p class="text-sm text-gray-700">
                          You signed in with Google. Set a password to enable additional security features.
                        </p>
                      </div>
                    </div>

                    <form method="POST" action="{{ route('admin.settings.password.setup') }}" id="passwordSetupForm">
                      @csrf
                      @method('PATCH')
                      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                          <label class="block text-sm font-medium text-gray-600 mb-1">New Password</label>
                          <div class="relative">
                            <input type="password" id="password" name="password" required
                              class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-yellow-300 focus:border-yellow-400"
                              placeholder="Choose a password">
                            <button type="button" onclick="togglePasswordVisibility(this)"
                              class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-600">
                              <i class="ph-fill ph-eye text-lg"></i>
                            </button>
                          </div>
                          <x-form-error name="password" />

                          <!-- Password Strength Meter -->
                          <div class="mt-2 space-y-2">
                            <p id="strength-text" class="text-xs text-blue-700">Start typing to see strength...</p>
                            <div class="h-1.5 mt-1 rounded-full w-full bg-transparent">
                              <div id="strength-progress"
                                class="h-1.5 rounded-full w-0 bg-transparent transition-all duration-300"></div>
                            </div>
                          </div>

                          <!-- Password Requirements -->
                          <div class="bg-blue-50 p-3 rounded-lg border border-blue-100 mt-3">
                            <h4 class="text-sm font-medium text-blue-800 mb-2 flex items-center">
                              <i class="ph-fill ph-info mr-2"></i>Password Requirements
                            </h4>
                            <ul class="text-xs space-y-1">
                              <li id="req-length" class="flex items-center text-blue-700">
                                <i class="ph-fill ph-circle mr-2 text-xs"></i> Minimum 6 characters
                              </li>
                              <li id="req-uppercase" class="flex items-center text-blue-700">
                                <i class="ph-fill ph-circle mr-2 text-xs"></i> At least one uppercase letter
                              </li>
                              <li id="req-lowercase" class="flex items-center text-blue-700">
                                <i class="ph-fill ph-circle mr-2 text-xs"></i> At least one lowercase letter
                              </li>
                              <li id="req-number" class="flex items-center text-blue-700">
                                <i class="ph-fill ph-circle mr-2 text-xs"></i> At least one number
                              </li>
                              <li id="req-symbol" class="flex items-center text-blue-700">
                                <i class="ph-fill ph-circle mr-2 text-xs"></i> At least one symbol
                              </li>
                            </ul>
                          </div>
                        </div>
                        <div>
                          <label class="block text-sm font-medium text-gray-600 mb-1">Confirm Password</label>
                          <div class="relative">
                            <input type="password" name="password_confirmation" required
                              class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-yellow-300 focus:border-yellow-400"
                              placeholder="Confirm your password">
                            <button type="button" onclick="togglePasswordVisibility(this)"
                              class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-600">
                              <i class="ph-fill ph-eye text-lg"></i>
                            </button>
                          </div>
                        </div>
                      </div>
                      <div class="pt-3 flex justify-end">
                        <button type="submit"
                          class="px-5 py-2.5 bg-yellow-500 text-yellow-800 text-sm font-medium rounded-lg hover:bg-yellow-600 transition duration-300 flex items-center justify-center shadow">
                          <i class="ph-fill ph-check-circle mr-2"></i>Set Password
                        </button>
                      </div>
                    </form>
                    @else
                    <!-- Regular Password Change Form -->
                    <form method="POST" action="{{ route('admin.settings.password.update') }}" id="passwordChangeForm">
                      @csrf
                      @method('PATCH')
                      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                          <label class="block text-sm font-medium text-gray-600 mb-1">Current Password</label>
                          <div class="relative">
                            <input type="password" name="current_password" required
                              class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-yellow-300 focus:border-yellow-400"
                              placeholder="Current password">
                            <button type="button" onclick="togglePasswordVisibility(this)"
                              class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-600">
                              <i class="ph-fill ph-eye text-lg"></i>
                            </button>
                          </div>
                          <x-form-error name="current_password" />
                        </div>
                        <div>
                          <label class="block text-sm font-medium text-gray-600 mb-1">New Password</label>
                          <div class="relative">
                            <input type="password" id="password" name="password" required
                              class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-yellow-300 focus:border-yellow-400"
                              placeholder="New password">
                            <button type="button" onclick="togglePasswordVisibility(this)"
                              class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-600">
                              <i class="ph-fill ph-eye text-lg"></i>
                            </button>
                          </div>
                          <x-form-error name="password" />

                          <!-- Password Strength Meter -->
                          <div class="mt-2 space-y-2">
                            <p id="strength-text" class="text-xs text-blue-700"><span class="text-green-600 font-semibold">Strong</span> password is required</p>
                            <div class="h-1.5 mt-1 rounded-full w-full bg-transparent">
                              <div id="strength-progress"
                                class="h-1.5 rounded-full w-0 bg-transparent transition-all duration-300"></div>
                            </div>
                          </div>

                          <!-- Password Requirements -->
                          <div class="bg-blue-50 p-3 rounded-lg border border-blue-100 mt-3">
                            <h4 class="text-sm font-medium text-blue-800 mb-2 flex items-center">
                              <i class="ph-fill ph-info mr-2"></i>Password Requirements
                            </h4>
                            <ul class="text-xs space-y-1">
                              <li id="req-length" class="flex items-center text-blue-700">
                                <i class="ph-fill ph-circle mr-2 text-xs"></i> Minimum 6 characters
                              </li>
                              <li id="req-uppercase" class="flex items-center text-blue-700">
                                <i class="ph-fill ph-circle mr-2 text-xs"></i> At least one uppercase letter
                              </li>
                              <li id="req-lowercase" class="flex items-center text-blue-700">
                                <i class="ph-fill ph-circle mr-2 text-xs"></i> At least one lowercase letter
                              </li>
                              <li id="req-number" class="flex items-center text-blue-700">
                                <i class="ph-fill ph-circle mr-2 text-xs"></i> At least one number
                              </li>
                              <li id="req-symbol" class="flex items-center text-blue-700">
                                <i class="ph-fill ph-circle mr-2 text-xs"></i> At least one symbol
                              </li>
                            </ul>
                          </div>
                        </div>
                        <div>
                          <label class="block text-sm font-medium text-gray-600 mb-1">Confirm New Password</label>
                          <div class="relative">
                            <input type="password" name="password_confirmation" required
                              class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-yellow-300 focus:border-yellow-400"
                              placeholder="Confirm new password">
                            <button type="button" onclick="togglePasswordVisibility(this)"
                              class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-600">
                              <i class="ph-fill ph-eye text-lg"></i>
                            </button>
                          </div>
                        </div>
                      </div>
                      <div class="pt-3 flex justify-end">
                        <button type="submit"
                          class="px-5 py-2.5 bg-yellow-500 text-yellow-800 text-sm font-medium rounded-lg hover:bg-yellow-600 transition duration-300 flex items-center justify-center shadow">
                          <i class="ph-fill ph-check-circle mr-2"></i>Update Password
                        </button>
                      </div>
                    </form>
                    @endif
                  </div>
                </div>
              </div>
              <!-- End Tab content -->
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Logout Confirmation Modal -->
  <div id="logoutModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
      <!-- Background overlay -->
      <div class="fixed inset-0 bg-gray-500 opacity-75 transition-opacity"></div>

      <!-- Modal content -->
      <div class="relative bg-white rounded-lg shadow-xl max-w-md w-full mx-auto overflow-hidden">
        <div class="px-6 py-6">
          <div class="flex items-center justify-center mb-4">
            <div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-yellow-100">
              <i class="ph-fill ph-sign-out text-yellow-600 text-xl"></i>
            </div>
          </div>
          <div class="text-center">
            <h3 class="text-lg font-medium text-gray-900 mb-2">
              Confirm Logout
            </h3>
            <p class="text-sm text-gray-500">
              Are you sure you want to log out?
            </p>
          </div>
        </div>
        <div class="bg-gray-50 px-6 py-4 flex justify-between gap-3 rounded-b-lg">
          <button type="button" onclick="closeLogoutModal()"
            class="w-full sm:w-auto inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-colors">
            Cancel
          </button>
          <form action="/logout" method="POST" id="logoutForm" class="w-full sm:w-auto">
            @csrf
            @method('DELETE')
            <button type="submit"
              class="w-full inline-flex justify-center items-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-orange-600 text-base font-medium text-white hover:bg-orange-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors">
              <i class="ph-fill ph-sign-out mr-2"></i>Logout
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <button id="backToTopBtn" 
    onclick="scrollToTop()" 
    class="fixed bottom-6 right-6 w-14 h-14 bg-blue-600 hover:bg-blue-700 text-white rounded-full shadow-lg flex items-center justify-center transition-all duration-300 opacity-0 pointer-events-none hover:-translate-y-0.5 active:translate-y-0 z-50 cursor-pointer"
    title="Back to top"
    aria-label="Back to top">
    <i class="ph-bold ph-arrow-up text-2xl pointer-events-none"></i>
  </button>

  <script>
  // Show/hide back to top button based on scroll position
  window.addEventListener('scroll', function() {
    const backToTopBtn = document.getElementById('backToTopBtn');
    if (window.scrollY > 300) {
      backToTopBtn.classList.remove('opacity-0', 'pointer-events-none');
      backToTopBtn.classList.add('opacity-100', 'pointer-events-auto');
    } else {
      backToTopBtn.classList.remove('opacity-100', 'pointer-events-auto');
      backToTopBtn.classList.add('opacity-0', 'pointer-events-none');
    }
  });

  // Smooth scroll to top
  function scrollToTop() {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  }

  // Settings Modal Functions
  function openSettingsModal() {
    document.getElementById('settingsModal').classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
    // Reset to first tab when opening
    switchTab('account-tab');
  }

  function closeSettingsModal() {
    document.getElementById('settingsModal').classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
    window.location.hash = '';
    history.replaceState(null, null, ' ');
  }

  // Logout Modal Functions
  function openLogoutModal() {
    document.getElementById('logoutModal').classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
  }

  function closeLogoutModal() {
    document.getElementById('logoutModal').classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
  }

  // Modify your switchTab function to update URL
  function switchTab(tabId) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(tab => {
      tab.classList.add('hidden');
      tab.classList.remove('activeTab');
    });
    
    // Deactivate all tab buttons
    document.querySelectorAll('.tab-button').forEach(button => {
      button.classList.remove('border-yellow-500', 'text-yellow-600');
      button.classList.add('border-transparent', 'text-gray-500');
    });
    
    // Show selected tab content
    document.getElementById(tabId).classList.remove('hidden');
    document.getElementById(tabId).classList.add('activeTab');
    
    // Activate selected tab button
    const tabButton = document.getElementById(tabId + '-btn');
    tabButton.classList.remove('border-transparent', 'text-gray-500');
    tabButton.classList.add('border-yellow-500', 'text-yellow-600');
    
    // Update URL without reloading
    history.replaceState(null, null, '#settingsModal?tab=' + tabId);
  }

  // Password strength checker helper function
  const updateRequirement = (condition, element) => {
    if (!element) return;
    
    if (condition) {
      element.classList.remove('text-blue-700');
      element.classList.add('text-green-600');
      const icon = element.querySelector('i');
      if (icon) {
        icon.classList.replace('ph-circle', 'ph-check-circle');
      }
    } else {
      element.classList.remove('text-green-600');
      element.classList.add('text-blue-700');
      const icon = element.querySelector('i');
      if (icon) {
        icon.classList.replace('ph-check-circle', 'ph-circle');
      }
    }
  };

  // Password strength checker
  const updatePasswordStrength = (password) => {
    const strengthText = document.getElementById('strength-text');
    const strengthProgress = document.getElementById('strength-progress');
    const reqLength = document.getElementById('req-length');
    const reqUpper = document.getElementById('req-uppercase');
    const reqLower = document.getElementById('req-lowercase');
    const reqNumber = document.getElementById('req-number');
    const reqSymbol = document.getElementById('req-symbol');

    // If elements don't exist, return early
    if (!strengthText || !strengthProgress) return;

    const hasLength = password.length >= 6;
    const hasUpper = /[A-Z]/.test(password);
    const hasLower = /[a-z]/.test(password);
    const hasNumber = /[0-9]/.test(password);
    const hasSymbol = /[^A-Za-z0-9]/.test(password);

    updateRequirement(hasLength, reqLength);
    updateRequirement(hasUpper, reqUpper);
    updateRequirement(hasLower, reqLower);
    updateRequirement(hasNumber, reqNumber);
    updateRequirement(hasSymbol, reqSymbol);

    let strength = 0;
    if (hasLength) strength += 1;
    if (hasUpper) strength += 1;
    if (hasLower) strength += 1;
    if (hasNumber) strength += 1;
    if (hasSymbol) strength += 1;

    let progressPercentage = (strength / 5) * 100;
    strengthProgress.style.width = `${progressPercentage}%`;

    if (progressPercentage === 0) {
      strengthText.innerText = 'Start typing to see strength...';
      strengthText.className = 'text-xs text-blue-700';
      strengthProgress.style.backgroundColor = 'transparent';
    } else if (progressPercentage < 40) {
      strengthText.innerText = 'Weak';
      strengthText.className = 'text-xs text-red-600';
      strengthProgress.style.backgroundColor = '#ef4444'; // Red
    } else if (progressPercentage < 100) {
      strengthText.innerText = 'Medium';
      strengthText.className = 'text-xs text-yellow-600';
      strengthProgress.style.backgroundColor = '#f59e0b'; // Orange
    } else {
      strengthText.innerText = 'Strong';
      strengthText.className = 'text-xs text-green-600';
      strengthProgress.style.backgroundColor = '#10b981'; // Green
    }
  };

  // Initialize password strength checker
  function initializePasswordStrength() {
    // Get all password inputs that need strength checking
    const passwordInputs = document.querySelectorAll('input[name="password"]');
    
    passwordInputs.forEach(passwordInput => {
      if (passwordInput) {
        passwordInput.addEventListener('input', () => {
          updatePasswordStrength(passwordInput.value);
        });
      }
    });
  }

  // Toggle password visibility
  function togglePasswordVisibility(button) {
    const input = button.parentElement.querySelector('input');
    const type = input.type === 'password' ? 'text' : 'password';
    input.type = type;
    button.innerHTML = type === 'password' 
      ? '<i class="ph-fill ph-eye text-lg"></i>' 
      : '<i class="ph-fill ph-eye-slash text-lg"></i>';
  }

  // Update your DOMContentLoaded event listener
  document.addEventListener('DOMContentLoaded', function() {
    // Check if we should open the modal (from URL hash)
    if (window.location.hash.includes('settingsModal')) {
      openSettingsModal();
      
      // Parse the tab parameter from the URL
      const urlParams = new URLSearchParams(window.location.hash.split('?')[1]);
      const tab = urlParams.get('tab');
      
      // Switch to the specified tab if valid
      if (tab && ['account-tab', 'password-tab'].includes(tab)) {
        switchTab(tab);
      }
    }

    // Initialize password strength checker
    initializePasswordStrength();

    // Add event listeners for logout modal
    const logoutModal = document.getElementById('logoutModal');
    if (logoutModal) {
      const logoutModalContent = logoutModal.querySelector('.relative');

      // Close modal when clicking outside
      logoutModal.addEventListener('click', function(e) {
        if (e.target === logoutModal) {
          closeLogoutModal();
        }
      });
    }

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
      const logoutModal = document.getElementById('logoutModal');
      const settingsModal = document.getElementById('settingsModal');
      
      if (e.key === 'Escape') {
        if (logoutModal && !logoutModal.classList.contains('hidden')) {
          closeLogoutModal();
        }
        if (settingsModal && !settingsModal.classList.contains('hidden')) {
          closeSettingsModal();
        }
      }
    });
  });

  // Prevent default form submission and handle it manually
  document.getElementById('emailUpdateForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const submitButton = this.querySelector('button[type="submit"]');
    submitButton.disabled = true;
    submitButton.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-2"></i> Processing...';
    
    this.submit();
  });

  document.getElementById('contactUpdateForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const submitButton = this.querySelector('button[type="submit"]');
    submitButton.disabled = true;
    submitButton.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-2"></i> Processing...';
    
    this.submit();
  });

  document.getElementById('passwordChangeForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const submitButton = this.querySelector('button[type="submit"]');
    submitButton.disabled = true;
    submitButton.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-2"></i> Processing...';
    
    this.submit();
  });

  document.getElementById('passwordSetupForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const submitButton = this.querySelector('button[type="submit"]');
    submitButton.disabled = true;
    submitButton.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-2"></i> Processing...';
    
    this.submit();
  });

  document.getElementById('logoutForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const submitButton = this.querySelector('button[type="submit"]');
    const cancelButton = document.querySelector('button[onclick="closeLogoutModal()"]');
    
    // Disable both buttons to prevent any interaction
    submitButton.disabled = true;
    if (cancelButton) {
      cancelButton.disabled = true;
    }
    
    // Update button appearance and text
    submitButton.classList.add('opacity-50', 'cursor-not-allowed');
    submitButton.innerHTML = '<i class="ph-fill ph-circle-notch animate-spin mr-2"></i>Logging out...';
    
    // Submit the form
    this.submit();
  });
  </script>

  <script>
  window.SERVER_TIME_ISO = {!! json_encode(\Carbon\Carbon::now()->toIso8601String()) !!};
  window.SERVER_TIME_MS = {!! json_encode(\Carbon\Carbon::now()->timestamp * 1000) !!};
  window.CURRENT_ADMIN_ID = {!! json_encode(auth()->id()) !!};
  </script>

  <script>
  (function () {
    const SERVER_TIME_ISO = (window.SERVER_TIME_ISO && typeof window.SERVER_TIME_ISO === 'string') 
      ? window.SERVER_TIME_ISO 
      : new Date().toISOString();
    const pageLoadTimeMs = Date.now();
    let lastChecked = SERVER_TIME_ISO;
    const CURRENT_ADMIN_ID = (typeof window.CURRENT_ADMIN_ID !== 'undefined') ? Number(window.CURRENT_ADMIN_ID) : null;

    const SHOWN_KEYS_STORAGE_KEY = 'admin_notifications_shown_keys_v1';
    const NOTIFICATIONS_STORAGE_KEY = 'admin_notifications_v1';

    function restoreShownKeys() {
      try {
        const raw = sessionStorage.getItem(SHOWN_KEYS_STORAGE_KEY);
        if (!raw) return new Set();
        const arr = JSON.parse(raw);
        return new Set(Array.isArray(arr) ? arr : []);
      } catch (e) { return new Set(); }
    }

    function persistShownKeys(set) {
      try { 
        sessionStorage.setItem(SHOWN_KEYS_STORAGE_KEY, JSON.stringify(Array.from(set))); 
      } catch (e) {}
    }

    const shownKeys = restoreShownKeys();

    function loadNotifications() {
      try {
        const raw = localStorage.getItem(NOTIFICATIONS_STORAGE_KEY);
        if (!raw) return [];
        const arr = JSON.parse(raw);
        return Array.isArray(arr) ? arr : [];
      } catch (e) { return []; }
    }

    function saveNotifications(list) {
      try { 
        localStorage.setItem(NOTIFICATIONS_STORAGE_KEY, JSON.stringify(list)); 
        window.dispatchEvent(new Event('admin:notifications-updated'));
      } catch (e) {}
    }

    function updateTsMs(update) {
      if (!update) return null;
      if (Object.prototype.hasOwnProperty.call(update, 'updated_at_ms') && Number.isFinite(Number(update.updated_at_ms))) {
        return Number(update.updated_at_ms);
      }
      if (update.updated_at) {
        const t = Date.parse(update.updated_at);
        return isNaN(t) ? null : t;
      }
      return null;
    }

    function makeShownKey(update) {
      const ts = updateTsMs(update) || Date.now();
      const status = (update.status || '').replace(/\s+/g, '_');
      const action = update.action || 'update';
      return `${update.type}:${update.id}:${ts}:${status}:${action}`;
    }

    function generateNotificationTitle(update) {
      const type = (update.type || '').toLowerCase();
      const number = update.number || update.id || '';
      const action = (update.action || '').toLowerCase();
      
      if (action === 'new') {
        const typeLabel = {
          'adoption': 'New Adoption Application',
          'surrender': 'New Surrender Application',
          'missing': 'New Missing Pet Report',
          'abuse': 'New Abuse Report',
          'bug': 'New Bug Report'
        }[type] || 'New Submission';
        return `${typeLabel} ${number}`;
      }

      const typeLabel = type.charAt(0).toUpperCase() + type.slice(1);
      const statusLabel = (update.status || '').replace(/_/g, ' ');
      return `${typeLabel} ${number} updated: ${statusLabel}`;
    }

    function getToastBorderColor(update) {
      const action = (update.action || '').toLowerCase();
      if (action === 'new') return '#10B981';
      
      const s = (update.status || '').toLowerCase();
      const colors = {
        'to be confirmed': '#F59E0B',
        'confirmed': '#3B82F6',
        'to be scheduled': '#8B5CF6',
        'adoption on-going': '#06B6D4',
        'surrender on-going': '#06B6D4',
        'picked up': '#10B981',
        'completed': '#10B981',
        'approved': '#10B981',
        'action taken': '#10B981',
        'rejected': '#EF4444',
        'cancelled': '#6B7280',
        'pending': '#F59E0B',
        'found': '#3B82F6',
      };
      return colors[s] || '#4F46E5';
    }

    function showToast(update) {
      try {
        const key = makeShownKey(update);
        if (shownKeys.has(key)) return;
        shownKeys.add(key);
        persistShownKeys(shownKeys);

        let container = document.getElementById('admin-alerts');
        if (!container) {
          container = document.createElement('div');
          container.id = 'admin-alerts';
          container.className = 'fixed top-20 right-4 z-50 flex flex-col gap-2 pointer-events-none';
          document.body.appendChild(container);
        }

        const el = document.createElement('div');
        el.className = 'pointer-events-auto w-full max-w-md bg-white border rounded-lg shadow-lg flex items-start gap-3 px-4 py-3 animate-slide-in';
        el.style.borderLeft = `4px solid ${getToastBorderColor(update)}`;

        const icon = document.createElement('div');
        icon.className = 'flex-shrink-0 mt-0.5';
        
        let iconSvg = '<svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0 1 18 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5" stroke="#4F46E5" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
        icon.innerHTML = iconSvg;

        const content = document.createElement('div');
        content.className = 'flex-1 min-w-0';
        
        const title = document.createElement('div');
        title.className = 'text-sm font-semibold text-gray-900';
        title.textContent = generateNotificationTitle(update);

        const meta = document.createElement('div');
        meta.className = 'text-xs text-gray-500';
        const tsMs = updateTsMs(update);
        meta.textContent = tsMs ? new Date(tsMs).toLocaleString() : new Date().toLocaleString();

        content.appendChild(title);
        content.appendChild(meta);

        const actions = document.createElement('div');
        actions.className = 'flex items-center gap-2 ml-3';

        const viewBtn = document.createElement('button');
        viewBtn.className = 'inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:text-gray-800 hover:bg-gray-100';
        viewBtn.title = 'View';
        viewBtn.innerHTML = '<i class="ph ph-arrow-right"></i>';
        viewBtn.addEventListener('click', () => {
          const routes = {
            'adoption': '/admin/adoption-applications',
            'surrender': '/admin/surrender-applications',
            'missing': '/admin/missing-pets',
            'abuse': '/admin/abused-or-stray-pets',
            'bug': '/admin/bug-reports'
          };
          if (routes[update.type]) {
            window.location.href = routes[update.type];
          }
        });
        actions.appendChild(viewBtn);

        const closeBtn = document.createElement('button');
        closeBtn.className = 'inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-600 hover:bg-gray-100';
        closeBtn.title = 'Dismiss';
        closeBtn.innerHTML = '<i class="ph ph-x"></i>';
        closeBtn.addEventListener('click', () => el.remove());
        actions.appendChild(closeBtn);

        el.appendChild(icon);
        el.appendChild(content);
        el.appendChild(actions);
        container.appendChild(el);

        setTimeout(() => { try { el.remove(); } catch (e) {} }, 10000);
      } catch (e) {
        console.error('Toast error:', e);
      }
    }

    function persistNotification(update) {
      try {
        if ((update.status || '').toLowerCase() === 'archived') return;

        const key = makeShownKey(update);
        const list = loadNotifications();
        if (list.some(n => n.key === key)) return;

        const title = generateNotificationTitle(update);

        const item = {
          key,
          type: update.type || 'unknown',
          id: update.id || null,
          number: update.number || '',
          status: update.status || '',
          action: update.action || 'update',
          updated_at: update.updated_at || new Date().toISOString(),
          updated_at_ms: update.updated_at_ms || updateTsMs(update) || Date.now(),
          title,
          seen: false,
        };

        list.unshift(item);
        if (list.length > 250) list.splice(250);
        saveNotifications(list);
      } catch (e) {
        console.error('Persist notification error:', e);
      }
    }

    window.initAdminNotificationBell = function (selectorOrEl) {
      try {
        const mountEl = (typeof selectorOrEl === 'string') ? document.querySelector(selectorOrEl) : selectorOrEl;
        if (!mountEl) return null;

        mountEl.innerHTML = '';

        const root = document.createElement('div');
        root.className = 'admin-bell-root relative inline-flex items-center';

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'admin-bell-button flex items-center justify-center gap-2 px-4 py-2 bg-yellow-500 hover:bg-orange-500 text-white text-sm font-medium rounded-full shadow-sm transition-colors active:scale-95';
        btn.innerHTML = '<i class="ph ph-bell text-lg"></i>';

        const badge = document.createElement('span');
        badge.className = 'admin-bell-badge inline-flex items-center justify-center bg-red-600 text-white text-xs font-semibold px-2.5 py-0.5 rounded-full shadow-sm';
        badge.style.position = 'absolute';
        badge.style.top = '6px';
        badge.style.right = '6px';
        badge.style.transform = 'translate(35%, -35%)';
        badge.style.display = 'none'; // Initially hidden
        badge.textContent = '0';

        const dropdown = document.createElement('div');
        dropdown.className = 'admin-bell-dropdown bg-white border rounded-lg shadow-lg hidden';
        dropdown.style.cssText = 'position:absolute;top:110%;right:0px;margin-top:0.5rem;z-index:9999;padding:0;width:min(89vw,520px);max-height:60vh;overflow:auto';

        dropdown.innerHTML = `
          <div class="flex items-center justify-between p-3 border-b">
            <div class="font-semibold text-sm">Notifications</div>
            <button class="admin-clear-all text-sm text-gray-600 hover:text-gray-800">Clear all</button>
          </div>
          <div class="admin-list p-2 flex flex-col gap-2"></div>
        `;

        root.appendChild(btn);
        root.appendChild(badge);
        root.appendChild(dropdown);
        mountEl.appendChild(root);

        const listEl = dropdown.querySelector('.admin-list');
        const clearAllBtn = dropdown.querySelector('.admin-clear-all');

        function renderCount() {
          const list = loadNotifications();
          const unread = list.filter(n => !n.seen).length;
          if (unread > 0) { 
            badge.style.display = 'inline-flex';
            badge.textContent = String(unread);
          } else { 
            badge.style.display = 'none';
            badge.textContent = '0';
          }
        }

        function escapeHtml(s) {
          if (!s) return '';
          return String(s).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;"}[m]));
        }

        function renderList() {
          const list = loadNotifications();
          listEl.innerHTML = '';
          
          if (!list.length) {
            const empty = document.createElement('div');
            empty.className = 'text-sm text-gray-600 p-3';
            empty.textContent = 'No notifications';
            listEl.appendChild(empty);
            return;
          }

          list.forEach((n, idx) => {
            const node = document.createElement('div');
            node.className = 'admin-notification flex items-start gap-3 p-3 rounded-md hover:bg-gray-50 cursor-pointer';
            
            const iconClass = {
              'adoption': 'ph-paw-print',
              'surrender': 'ph-hand-arrow-up',
              'missing': 'ph-magnifying-glass',
              'abuse': 'ph-warning-circle',
              'bug': 'ph-bug'
            }[n.type] || 'ph-bell';

            node.innerHTML = `
              <div class="flex-shrink-0 w-10 h-10 bg-gray-100 rounded-md flex items-center justify-center">
                <i class="ph ${iconClass} text-gray-600"></i>
              </div>
              <div class="flex-1 min-w-0">
                <div class="text-sm font-medium text-gray-900">${escapeHtml(n.title)}</div>
                <div class="text-xs text-gray-500 mt-1">${escapeHtml(new Date(n.updated_at_ms || n.updated_at).toLocaleString())}</div>
              </div>
              <button class="admin-clear-btn text-gray-500 hover:text-gray-700" data-key="${n.key}"><i class="ph ph-x"></i></button>
            `;

            if (!n.seen) node.classList.add('bg-blue-50');

            node.querySelector('.admin-clear-btn').addEventListener('click', (e) => {
              e.stopPropagation();
              let list = loadNotifications();
              list = list.filter(x => x.key !== n.key);
              saveNotifications(list);
              renderList();
              renderCount();
            });

            node.addEventListener('click', () => {
              const routes = {
                'adoption': '/admin/adoption-applications',
                'surrender': '/admin/surrender-applications',
                'missing': '/admin/missing-pets',
                'abuse': '/admin/abused-or-stray-pets',
                'bug': '/admin/bug-reports'
              };
              if (routes[n.type]) {
                window.location.href = routes[n.type];
              }
            });

            listEl.appendChild(node);
          });
        }

        btn.addEventListener('click', (e) => {
          e.stopPropagation();
          const open = !dropdown.classList.contains('hidden');
          if (open) {
            dropdown.classList.add('hidden');
          } else {
            let list = loadNotifications();
            list = list.map(n => ({ ...n, seen: true }));
            saveNotifications(list);
            renderCount();
            renderList();
            dropdown.classList.remove('hidden');
          }
        });

        clearAllBtn.addEventListener('click', (e) => {
          e.stopPropagation();
          saveNotifications([]);
          renderList();
          renderCount();
        });

        document.addEventListener('click', (e) => {
          if (!root.contains(e.target)) {
            dropdown.classList.add('hidden');
          }
        });

        // Listen for notification updates
        window.addEventListener('admin:notifications-updated', () => {
          renderCount();
        });

        // Initial render
        renderCount();
        
        return { root, btn, badge, dropdown, renderCount, renderList };
      } catch (e) { 
        console.error('Bell init error:', e);
        return null; 
      }
    };

    async function poll() {
      try {
        const url = `/admin/notifications/updates?since=${encodeURIComponent(lastChecked)}`;
        const res = await fetch(url, {
          method: 'GET',
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
          credentials: 'same-origin'
        });

        if (!res.ok) {
          if (res.status === 401 || res.status === 403) { 
            clearInterval(pollInterval); 
            return; 
          }
          return;
        }

        const data = await res.json();
        if (data && Array.isArray(data.updates) && data.updates.length > 0) {
          data.updates.forEach(u => {
            try {
              if ((u.status || '').toLowerCase() === 'archived') return;
              const updatedAtMs = updateTsMs(u);
              if (!updatedAtMs) return;
              if (updatedAtMs <= pageLoadTimeMs) return;

              showToast(u);
              persistNotification(u);
            } catch (e) {
              console.error('Update processing error:', e);
            }
          });
        }

        if (data && Number.isFinite(Number(data.server_time_ms))) {
          lastChecked = new Date(Number(data.server_time_ms)).toISOString();
        } else if (data && data.server_time) {
          lastChecked = data.server_time;
        } else {
          lastChecked = new Date().toISOString();
        }
      } catch (err) {
        console.error('Poll error:', err);
      }
    }

    let pollInterval;

    (async function init() {
      const api = window.initAdminNotificationBell('#admin-notification-bell');
      pollInterval = setInterval(poll, 1000);
      setTimeout(poll, 250);
      window.addEventListener('pagehide', function () { clearInterval(pollInterval); }, { once: true });
    })();

  })();
  </script>

  <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.14.0/Sortable.min.js"></script>
  <script src="https://unpkg.com/@popperjs/core@2"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="{{ asset('js/admin/script.js') }}"></script>
  <script src="{{ asset('js/admin/modal.js') }}"></script>
  <script src="{{ asset('js/admin/disableSubmission.js') }}"></script>
  <script src="{{ asset('js/admin/custom.js') }}"></script>
</body>

</html>
