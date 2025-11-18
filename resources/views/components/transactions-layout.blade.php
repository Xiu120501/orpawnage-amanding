<x-layout>
  <div class="flex flex-col min-h-screen" id="mainContent">
    <!-- Header with Title and Bell -->
    <div class="bg-white border-b border-gray-200 px-4 sm:px-6 lg:px-8">
      <div class="max-w-[1800px] mx-auto">
        <div class="flex items-center justify-between py-4">
          <h2 class="text-lg sm:text-xl font-semibold">Manage Transactions</h2>
          <!-- Bell placeholder; initTransactionBell will render the actual bell here -->
          <span id="txn-bell-transactions" class="inline-block" aria-hidden="true"></span>
        </div>
      </div>
    </div>

    <!-- Initialize bell on page load -->
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        // Mount the bell (the initTransactionBell implementation in transactions-layout will create
        // the button, the badge (.txn-bell-badge) and the dropdown)
        let api = null;
        if (window.initTransactionBell) {
          api = window.initTransactionBell('#txn-bell-transactions', 'adoption');
        }

        // Ensure the visible badge count stays in sync across tabs and updates when localStorage changes.
        const STORAGE_KEY = 'transactions_notifications_v1';
        const mountSelector = '#txn-bell-transactions';

        function readNotifications() {
          try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (!raw) return [];
            const arr = JSON.parse(raw);
            return Array.isArray(arr) ? arr : [];
          } catch (e) {
            return [];
          }
        }

        function updateBadge() {
          const root = document.querySelector(mountSelector);
          if (!root) return;
          // initTransactionBell uses class 'txn-bell-badge' for the unread badge
          let badge = root.querySelector('.txn-bell-badge');
          // If the bell implementation hasn't created the badge yet, create a minimal one so UX is consistent.
          if (!badge) {
            badge = document.createElement('span');
            badge.className = 'txn-bell-badge hidden inline-flex items-center justify-center bg-red-600 text-white text-xs font-semibold px-2 py-0.5 rounded-full -ml-3 -mt-2 shadow-sm';
            root.appendChild(badge);
          }

          const notifs = readNotifications();
          const unread = notifs.filter(n => !n.seen).length;
          if (unread > 0) {
            badge.classList.remove('hidden');
            badge.textContent = String(unread);
            badge.setAttribute('aria-label', `${unread} unread notifications`);
          } else {
            badge.classList.add('hidden');
            badge.textContent = '0';
            badge.removeAttribute('aria-label');
          }
        }

        // Initial badge sync
        updateBadge();

        // Update badge when localStorage changes (other tabs)
        window.addEventListener('storage', function (e) {
          if (e.key === STORAGE_KEY) {
            updateBadge();
          }
        });

        // Also listen for a custom event (useful if other page scripts call persistNotification)
        window.addEventListener('transactions:notifications-updated', updateBadge);

        // Some initTransactionBell implementations return an API object with renderCount() – call it when available
        if (api && typeof api.renderCount === 'function') {
          api.renderCount(); // ensure the internal bell UI syncs immediately
          // keep our badge in sync after the bell renders its own content
          // call updateBadge again shortly after mount to reconcile both
          setTimeout(updateBadge, 60);
        }

        // Optional: poll fallback to catch updates if other mechanisms aren't available (lightweight)
        const pollInterval = setInterval(updateBadge, 5000);
        window.addEventListener('pagehide', () => clearInterval(pollInterval), { once: true });
      });
    </script>

    <!-- Tab Navigation -->
    <div class="bg-white border-b border-gray-200 sticky top-0 z-10 shadow-sm">
      <div class="max-w-[1800px] mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex overflow-x-auto hide-scrollbar -mb-px" aria-label="Transaction tabs">
          <!-- Adoption Applications Tab -->
          <a href="/transactions/adoption-status"
            class="{{ request()->is('transactions/adoption-status') || request()->is('transactions') ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap flex items-center gap-2 py-4 px-3 sm:px-4 border-b-2 font-medium text-sm transition-colors">
            <i class="ph-fill ph-paw-print text-lg"></i>
            <span class="hidden xs:inline">Adoption</span>
            <span class="xs:hidden">Adopt</span>
          </a>

          <!-- Surrender Applications Tab -->
          <a href="/transactions/surrender-status"
            class="{{ request()->is('transactions/surrender-status') ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap flex items-center gap-2 py-4 px-3 sm:px-4 border-b-2 font-medium text-sm transition-colors">
            <i class="ph-fill ph-hand-arrow-up text-lg"></i>
            <span class="hidden xs:inline">Surrender</span>
            <span class="xs:hidden">Surr.</span>
          </a>

          <!-- Missing Pet Reports Tab -->
          <a href="/transactions/missing-status"
            class="{{ request()->is('transactions/missing-status') ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap flex items-center gap-2 py-4 px-3 sm:px-4 border-b-2 font-medium text-sm transition-colors">
            <i class="ph-fill ph-magnifying-glass text-lg"></i>
            <span class="hidden xs:inline">Missing</span>
            <span class="xs:hidden">Miss.</span>
          </a>

          <!-- Abused/Stray Reports Tab -->
          <a href="/transactions/abused-status"
            class="{{ request()->is('transactions/abused-status') ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap flex items-center gap-2 py-4 px-3 sm:px-4 border-b-2 font-medium text-sm transition-colors">
            <i class="ph-fill ph-warning-circle text-lg"></i>
            <span class="hidden xs:inline">Abused/Stray</span>
            <span class="xs:hidden">Abuse</span>
          </a>
        </nav>
      </div>
    </div>

    <!-- Main Content Area -->
    <div class="flex-1 bg-gray-50">
      <main class="pt-6 pb-10 px-4 sm:px-6 lg:px-8 w-full max-w-[1800px] mx-auto">
        {{ $slot }}
      </main>
    </div>
  </div>

  <!-- Toast container (top-right) -->
  <div id="transaction-alerts" class="fixed top-4 right-4 z-50 flex flex-col gap-2 pointer-events-none" style="width: min(92vw, 520px);"></div>

  <!-- Hide scrollbar for tab navigation -->
  <style>
    .hide-scrollbar::-webkit-scrollbar {
      display: none;
    }
    .hide-scrollbar {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }
    @media (min-width: 400px) {
      .xs\:inline {
        display: inline;
      }
      .xs\:hidden {
        display: none;
      }
    }
  </style>

  <!-- Server-provided time and current user id -->
  <script>
    window.SERVER_TIME_ISO = {!! json_encode(\Carbon\Carbon::now()->toIso8601String()) !!};
    window.SERVER_TIME_MS = {!! json_encode(\Carbon\Carbon::now()->timestamp * 1000) !!};
    // Current authenticated user id (null if guest)
    window.CURRENT_USER_ID = {!! json_encode(optional(auth()->user())->id) !!};
  </script>

  <script>
  /*
    Fixed transactions-layout client JS
    - Properly syncs notification removal with localStorage
    - Clears notifications from both localStorage and database
    - Fixes persistence issues on page reload
  */

  (function () {
    // Use server-supplied baseline if present else fallback to client now
    const SERVER_TIME_ISO = (window.SERVER_TIME_ISO && typeof window.SERVER_TIME_ISO === 'string') ? window.SERVER_TIME_ISO : new Date().toISOString();
    const pageLoadTimeMs = Date.now();
    let lastChecked = SERVER_TIME_ISO;
    const CURRENT_USER_ID = (typeof window.CURRENT_USER_ID !== 'undefined') ? Number(window.CURRENT_USER_ID) : null;

    // Storage keys
    const SHOWN_KEYS_STORAGE_KEY = 'transactions_shown_keys_v1';
    const NOTIFICATIONS_STORAGE_KEY = 'transactions_notifications_v1';

    // sessionStorage helpers
    function restoreShownKeys() {
      try {
        const raw = sessionStorage.getItem(SHOWN_KEYS_STORAGE_KEY);
        if (!raw) return new Set();
        const arr = JSON.parse(raw);
        return new Set(Array.isArray(arr) ? arr : []);
      } catch (e) { return new Set(); }
    }
    function persistShownKeys(set) {
      try { sessionStorage.setItem(SHOWN_KEYS_STORAGE_KEY, JSON.stringify(Array.from(set))); } catch (e) {}
    }
    const shownKeys = restoreShownKeys();

    // localStorage helpers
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
        // Trigger storage event manually for same-tab updates
        window.dispatchEvent(new Event('transactions:notifications-updated'));
      } catch (e) {}
    }

    // Helper: canonical update timestamp in ms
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

    // Defensive helper: ignore pet-card removal events
    function isPetCardRemoval(update) {
      return update &&
            Object.prototype.hasOwnProperty.call(update, 'pet_card_available') &&
            update.pet_card_available === false &&
            !update.pet_card_url;
    }

    // Ensure update is targeted to this user
    function isForCurrentUser(update) {
      if (!update) return false;
      if (CURRENT_USER_ID === null) return false;
      if (!Object.prototype.hasOwnProperty.call(update, 'user_id')) {
        return false;
      }
      return Number(update.user_id) === Number(CURRENT_USER_ID);
    }

    // Build dedupe key
    function makeShownKey(update) {
      const ts = updateTsMs(update) || Date.now();
      const status = (update.status || '').replace(/\s+/g, '_');
      return `${update.type}:${update.id}:${ts}:${status}`;
    }

    // --- Toast UI (top-right) ---
    function showToast(update) {
      try {
        if (isPetCardRemoval(update)) return;
        if (!isForCurrentUser(update)) return;

        const key = makeShownKey(update);
        if (shownKeys.has(key)) return;
        shownKeys.add(key);
        persistShownKeys(shownKeys);

        let container = document.getElementById('transaction-alerts');
        if (!container) {
          container = document.createElement('div');
          container.id = 'transaction-alerts';
          container.className = 'fixed top-4 right-4 z-50 flex flex-col gap-2 pointer-events-none';
          document.body.appendChild(container);
        }

        const el = document.createElement('div');
        el.className = 'pointer-events-auto w-full max-w-md bg-white border rounded-lg shadow-lg flex items-start gap-3 px-4 py-3';
        el.style.borderLeft = '4px solid #4F46E5';

        const icon = document.createElement('div');
        icon.className = 'flex-shrink-0 mt-0.5';
        icon.innerHTML = '<svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0 1 18 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5" stroke="#4F46E5" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';

        const content = document.createElement('div');
        content.className = 'flex-1 min-w-0';
        const title = document.createElement('div');
        title.className = 'text-sm font-semibold text-gray-900';

        if (update.pet_card_available) {
          const identifier = update.number || update.id || '';
          title.textContent = `Pet card attached to application ${identifier}`;
        } else {
          title.textContent = `${(update.type || '').charAt(0).toUpperCase() + (update.type || '').slice(1)} ${update.number || ''} updated: ${(update.status||'').replace(/_/g,' ')}`;
        }

        const meta = document.createElement('div');
        meta.className = 'text-xs text-gray-500';
        const tsMs = updateTsMs(update);
        meta.textContent = tsMs ? new Date(tsMs).toLocaleString() : (update.updated_at ? new Date(update.updated_at).toLocaleString() : new Date().toLocaleString());

        content.appendChild(title);
        content.appendChild(meta);

        const actions = document.createElement('div');
        actions.className = 'flex items-center gap-2 ml-3';

        const refreshBtn = document.createElement('button');
        refreshBtn.className = 'inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:text-gray-800 hover:bg-gray-100';
        refreshBtn.title = 'Refresh page';
        refreshBtn.innerHTML = '<i class="ph ph-arrows-clockwise"></i>';
        refreshBtn.addEventListener('click', () => window.location.reload());
        actions.appendChild(refreshBtn);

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
      } catch (e) { /* silent */ }
    }

    // --- Persistent notifications (localStorage) ---
    function persistNotification(update, extra = {}) {
      try {
        if (isPetCardRemoval(update)) return;
        if (!update || (update.status || '').toLowerCase() === 'archived') return;
        if (!isForCurrentUser(update)) return;

        const key = makeShownKey(update);
        const list = loadNotifications();
        if (list.some(n => n.key === key)) return;

        let title;
        if (update.pet_card_available) {
          const identifier = update.number || update.id || '';
          title = `Pet card attached to application ${identifier}`;
        } else {
          title = `${(update.type || '').charAt(0).toUpperCase() + (update.type || '').slice(1)} ${update.number || ''} updated: ${(update.status||'').replace(/_/g,' ')}`;
        }

        const item = {
          key,
          type: update.type || 'unknown',
          id: update.id || null,
          number: update.number || '',
          status: update.status || '',
          updated_at: update.updated_at || new Date().toISOString(),
          updated_at_ms: update.updated_at_ms || updateTsMs(update) || Date.now(),
          title,
          seen: false,
          ...extra
        };

        list.unshift(item);
        saveNotifications(list);
      } catch (e) { /* noop */ }
    }

    // --- Merge server-side persisted notifications into localStorage ---
    async function seedNotificationsFromServer() {
      if (CURRENT_USER_ID === null) return;
      try {
        const res = await fetch('/transactions/notifications', {
          method: 'GET',
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
          credentials: 'same-origin'
        });
        if (!res.ok) return;
        const data = await res.json();
        if (!data || !Array.isArray(data.notifications)) return;

        const serverList = data.notifications;
        let list = loadNotifications();

        const existingKeys = new Set(list.map(i => i.key));

        serverList.forEach(sn => {
          const serverNotifKey = sn.notification_id ? `notif:${sn.notification_id}` : `${sn.type}:${sn.record_id}:${sn.created_at_ms || Date.parse(sn.created_at)}:${(sn.status||'').replace(/\s+/g,'_')}`;

          if (existingKeys.has(serverNotifKey)) {
            const idx = list.findIndex(x => x.key === serverNotifKey);
            if (idx !== -1) {
              if (sn.read && list[idx].seen === false) {
                list[idx].seen = true;
              }
            }
            return;
          }

          const mapped = {
            key: serverNotifKey,
            type: sn.type || 'unknown',
            id: sn.record_id || null,
            number: sn.number || '',
            status: sn.status || '',
            updated_at: sn.created_at || new Date().toISOString(),
            updated_at_ms: sn.created_at_ms || (sn.created_at ? Date.parse(sn.created_at) : Date.now()),
            title: sn.title || ((sn.type || '').charAt(0).toUpperCase() + (sn.type || '').slice(1) + ' update'),
            seen: !!sn.read,
            notification_id: sn.notification_id // Store DB notification ID for deletion
          };

          list.unshift(mapped);
          existingKeys.add(serverNotifKey);
        });

        if (list.length > 250) list = list.slice(0, 250);

        saveNotifications(list);
      } catch (e) {
        // ignore network errors
      }
    }

    // --- In-place card update ---
    function applyUpdateToCard(update) {
      try {
        if (!isForCurrentUser(update)) return;

        const id = update.id;
        const selectors = ['#app-' + id, `[data-application-id="${id}"]`, '#report-' + id, `[data-report-id="${id}"]`];
        let card = null;
        for (const s of selectors) { card = document.querySelector(s); if (card) break; }
        if (!card) return;

        const badge = card.querySelector('.transaction-status') || card.querySelector('[data-transaction-status], [data-report-status]');
        const oldStatus = badge ? (badge.getAttribute('data-transaction-status') || badge.getAttribute('data-report-status') || null) : null;

        try {
          if (oldStatus && oldStatus !== update.status) {
            const oldEl = document.querySelector(`.transaction-tab-count[data-type="${update.type}"][data-status="${oldStatus}"]`);
            if (oldEl) oldEl.textContent = Math.max(0, parseInt(oldEl.textContent.replace(/[^\d]/g,''),10) - 1);
          }
          if (update.status) {
            const newEl = document.querySelector(`.transaction-tab-count[data-type="${update.type}"][data-status="${update.status}"]`);
            if (newEl) newEl.textContent = (parseInt(newEl.textContent.replace(/[^\d]/g,''),10) + 1);
          }
        } catch (e) {}

        const map = {
          'to be confirmed': { text: 'Waiting', classes: 'bg-orange-100 text-orange-700' },
          'confirmed': { text: 'Confirmed', classes: 'bg-blue-100 text-blue-700' },
          'to be scheduled': { text: 'Schedule', classes: 'bg-yellow-100 text-yellow-700' },
          'adoption on-going': { text: 'On-going', classes: 'bg-indigo-100 text-indigo-700' },
          'picked up': { text: 'Adopted', classes: 'bg-green-100 text-green-700' },
          'rejected': { text: 'Rejected', classes: 'bg-red-100 text-red-700' },
          'cancelled': { text: 'Cancelled', classes: 'bg-gray-100 text-gray-700' },
          'pending': { text: 'Pending', classes: 'bg-yellow-100 text-yellow-700' },
          'approved': { text: 'Approved', classes: 'bg-green-100 text-green-700' },
          'found': { text: 'Found', classes: 'bg-blue-100 text-blue-700' },
          'action taken': { text: 'Action Taken', classes: 'bg-green-100 text-green-700' }
        };

        const key = (update.status || '').toLowerCase();
        const entry = map[key] || { text: update.status || 'Updated', classes: 'bg-gray-100 text-gray-700' };

        if (badge) {
          badge.className = `transaction-status px-2.5 py-1 text-xs font-medium rounded-full whitespace-nowrap flex-shrink-0 ${entry.classes}`;
          badge.innerHTML = entry.text;
          if (badge.hasAttribute('data-transaction-status')) badge.setAttribute('data-transaction-status', update.status);
          if (badge.hasAttribute('data-report-status')) badge.setAttribute('data-report-status', update.status);
        }

        let ts = card.querySelector('.transaction-updated-at');
        if (!ts) {
          ts = document.createElement('div');
          ts.className = 'transaction-updated-at text-xs text-gray-500 mt-2';
          const rightColumn = card.querySelector('[class*="pt-4"], .p-4') || card;
          rightColumn.appendChild(ts);
        }
        ts.textContent = 'Updated ' + (update.updated_at_ms ? new Date(update.updated_at_ms).toLocaleString() : (update.updated_at ? new Date(update.updated_at).toLocaleString() : new Date().toLocaleString()));
      } catch (e) {}
    }

    // --- Delete notification from server ---
    async function deleteNotificationFromServer(notificationId) {
      if (!notificationId) return;
      try {
        await fetch(`/transactions/notifications/${notificationId}`, {
          method: 'DELETE',
          headers: { 
            'Accept': 'application/json', 
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
          },
          credentials: 'same-origin'
        });
      } catch (e) {
        console.error('Failed to delete notification from server:', e);
      }
    }

    // --- Clear all notifications from server ---
    async function clearAllNotificationsFromServer() {
      try {
        await fetch('/transactions/notifications/clear-all', {
          method: 'POST',
          headers: { 
            'Accept': 'application/json', 
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
          },
          credentials: 'same-origin'
        });
      } catch (e) {
        console.error('Failed to clear notifications from server:', e);
      }
    }

    // --- initTransactionBell (responsive Tailwind) ---
    window.initTransactionBell = function (selectorOrEl, type = 'adoption') {
      try {
        const mountEl = (typeof selectorOrEl === 'string') ? document.querySelector(selectorOrEl) : selectorOrEl;
        if (!mountEl) return null;

        mountEl.innerHTML = '';

        const root = document.createElement('div');
        root.className = 'txn-bell-root relative inline-flex items-center';

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'txn-bell-button flex items-center justify-center gap-2 px-4 py-2 bg-yellow-500 hover:bg-orange-500 text-white text-sm font-medium rounded-full shadow-sm transition-colors active:scale-95';
        btn.setAttribute('aria-haspopup', 'true');
        btn.setAttribute('aria-expanded', 'false');
        btn.setAttribute('title', 'Notifications');
        btn.innerHTML = '<i class="ph ph-bell text-lg"></i>';

        const badge = document.createElement('span');
        badge.className = 'txn-bell-badge hidden inline-flex items-center justify-center bg-red-600 text-white text-xs font-semibold px-2.5 py-0.5 rounded-full shadow-sm';
        badge.style.position = 'absolute';
        badge.style.top = '6px';
        badge.style.right = '6px';
        badge.style.transform = 'translate(35%, -35%)';
        badge.setAttribute('aria-hidden', 'true');
        badge.textContent = '0';

        const dropdown = document.createElement('div');
        dropdown.className = 'txn-bell-dropdown bg-white border rounded-lg shadow-lg hidden';
        dropdown.style.position = 'absolute';
        dropdown.style.top = '110%';
        dropdown.style.right = '0px';
        dropdown.style.marginTop = '0.5rem';
        dropdown.style.zIndex = 9999;
        dropdown.style.boxSizing = 'border-box';
        dropdown.style.padding = '0';
        dropdown.style.width = 'min(89vw, 520px)';
        dropdown.style.maxHeight = '60vh';
        dropdown.style.overflow = 'auto';

        dropdown.innerHTML = `
          <div class="flex items-center justify-between p-3 border-b">
            <div class="font-semibold text-sm">Notifications</div>
            <div class="flex items-center gap-2">
              <button class="txn-clear-all text-sm text-gray-600 hover:text-gray-800">Clear all</button>
            </div>
          </div>
          <div class="txn-list p-2 flex flex-col gap-2"></div>
        `;

        root.appendChild(btn);
        root.appendChild(badge);
        root.appendChild(dropdown);
        mountEl.appendChild(root);

        const listEl = dropdown.querySelector('.txn-list');
        const clearAllBtn = dropdown.querySelector('.txn-clear-all');

        function escapeHtml(s) {
          if (!s) return '';
          return String(s).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;"}[m]));
        }

        function renderCount() {
          const list = loadNotifications();
          const unread = list.filter(n => !n.seen).length;
          if (unread > 0) { 
            badge.classList.remove('hidden'); 
            badge.textContent = String(unread); 
            badge.setAttribute('aria-label', `${unread} unread notifications`); 
          } else { 
            badge.classList.add('hidden'); 
            badge.textContent = '0'; 
            badge.removeAttribute('aria-label'); 
          }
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
            node.className = 'txn-notification flex items-start gap-3 p-3 rounded-md hover:bg-gray-50';
            node.setAttribute('data-notif-key', n.key);

            node.innerHTML = `
              <div class="flex-shrink-0 w-10 h-10 bg-gray-100 rounded-md flex items-center justify-center">
                <i class="ph ph-bell text-gray-600"></i>
              </div>
              <div class="flex-1 min-w-0">
                <div class="text-sm font-medium text-gray-900 whitespace-normal break-words">${escapeHtml(n.title)}</div>
                <div class="text-xs text-gray-500 mt-1">${escapeHtml(new Date(n.updated_at_ms || n.updated_at).toLocaleString())}</div>
              </div>
              <div class="flex items-start gap-2 ml-3">
                <button class="txn-clear-btn text-gray-500 hover:text-gray-700" data-key="${n.key}" data-notification-id="${n.notification_id || ''}" aria-label="Clear"><i class="ph ph-x"></i></button>
              </div>
            `;

            if (!n.seen) node.classList.add('bg-blue-50');
            listEl.appendChild(node);
          });

          listEl.querySelectorAll('.txn-clear-btn').forEach(b => {
            b.addEventListener('click', async (ev) => {
              ev.stopPropagation();
              const key = b.getAttribute('data-key');
              const notificationId = b.getAttribute('data-notification-id');
              
              // Delete from server if notification_id exists
              if (notificationId) {
                await deleteNotificationFromServer(notificationId);
              }
              
              // Remove from localStorage
              let list = loadNotifications();
              list = list.filter(x => x.key !== key);
              saveNotifications(list);
              
              // Re-render
              renderList();
              renderCount();
            });
          });

          listEl.querySelectorAll('.txn-notification').forEach((node, idx) => {
            node.addEventListener('click', () => {
              const list = loadNotifications();
              const n = list[idx];
              if (!n) return;
              let path = '/transactions';
              if (n.type === 'adoption') path = '/transactions/adoption-status';
              else if (n.type === 'surrender') path = '/transactions/surrender-status';
              else if (n.type === 'missing') path = '/transactions/missing-status';
              else if (n.type === 'abuse') path = '/transactions/abused-status';
              window.open(path, '_blank');
            });
          });
        }

        btn.addEventListener('click', (ev) => {
          ev.stopPropagation();
          const open = !dropdown.classList.contains('hidden');
          if (open) {
            dropdown.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
          } else {
            let list = loadNotifications();
            list = list.map(n => ({ ...n, seen: true }));
            saveNotifications(list);
            renderCount();
            renderList();
            dropdown.classList.remove('hidden');
            btn.setAttribute('aria-expanded', 'true');
          }
        });

        clearAllBtn.addEventListener('click', async (e) => {
          e.stopPropagation();
          
          // Clear from server
          await clearAllNotificationsFromServer();
          
          // Clear from localStorage
          saveNotifications([]);
          
          // Re-render
          renderList();
          renderCount();
        });

        document.addEventListener('click', (e) => {
          if (!root.contains(e.target)) {
            dropdown.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
          }
        });

        renderCount();
        return { root, btn, badge, dropdown, renderCount, renderList };
      } catch (e) {
        return null;
      }
    };

    // Polling loop
    async function poll() {
      try {
        const url = `/transactions/updates?since=${encodeURIComponent(lastChecked)}`;
        const res = await fetch(url, {
          method: 'GET',
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
          credentials: 'same-origin'
        });

        if (!res.ok) {
          if (res.status === 401 || res.status === 403) { clearInterval(pollInterval); return; }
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
              if (isPetCardRemoval(u)) return;

              showToast(u);
              const extra = {};
              persistNotification(u, extra);
              applyUpdateToCard(u);
            } catch (e) {
              if (!isPetCardRemoval(u) && (u.status || '').toLowerCase() !== 'archived') {
                showToast(u);
                persistNotification(u);
                applyUpdateToCard(u);
              }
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
        // ignore network errors
      }
    }

    (async function init() {
      await seedNotificationsFromServer();

      const pollInterval = setInterval(poll, 1000);
      setTimeout(poll, 250);

      window.addEventListener('pagehide', function () { clearInterval(pollInterval); }, { once: true });
    })();

    window.transactions = window.transactions || {};
    window.transactions.seedNotificationsFromServer = seedNotificationsFromServer;
    window.transactions.loadNotifications = loadNotifications;
    window.transactions.saveNotifications = saveNotifications;
  })();
  </script>
</x-layout>