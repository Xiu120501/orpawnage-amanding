<x-layout>
  <div class="flex flex-col min-h-screen" id="mainContent">
    <!-- Header with Title and Bell -->
    <div class="bg-white border-b border-gray-200 px-4 sm:px-6 lg:px-8">
      <div class="max-w-[1800px] mx-auto">
        <div class="flex items-center justify-between py-4">
          <h2 class="text-lg sm:text-xl font-semibold">Manage Transactions</h2>
          <span id="txn-bell-transactions" class="inline-block" aria-hidden="true"></span>
        </div>
      </div>
    </div>

    <!-- Initialize bell on page load -->
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        let api = null;
        if (window.initTransactionBell) {
          api = window.initTransactionBell('#txn-bell-transactions', 'adoption');
        }

        const STORAGE_KEY = 'transactions_notifications_v1';
        const mountSelector = '#txn-bell-transactions';

        function readNotifications() {
          try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (!raw) return [];
            const arr = JSON.parse(raw);
            return Array.isArray(arr) ? arr : [];
          } catch (e) { return []; }
        }

        function updateBadge() {
          const root = document.querySelector(mountSelector);
          if (!root) return;
          let badge = root.querySelector('.txn-bell-badge');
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

        updateBadge();
        window.addEventListener('storage', function (e) {
          if (e.key === STORAGE_KEY) updateBadge();
        });
        window.addEventListener('transactions:notifications-updated', updateBadge);

        if (api && typeof api.renderCount === 'function') {
          api.renderCount();
          setTimeout(updateBadge, 60);
        }

        const pollInterval = setInterval(updateBadge, 5000);
        window.addEventListener('pagehide', () => clearInterval(pollInterval), { once: true });
      });
    </script>

    <!-- Tab Navigation -->
    <div class="bg-white border-b border-gray-200 sticky top-0 z-10 shadow-sm">
      <div class="max-w-[1800px] mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex overflow-x-auto hide-scrollbar -mb-px" aria-label="Transaction tabs">
          <a href="/transactions/adoption-status"
            class="{{ request()->is('transactions/adoption-status') || request()->is('transactions') ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap flex items-center gap-2 py-4 px-3 sm:px-4 border-b-2 font-medium text-sm transition-colors">
            <i class="ph-fill ph-paw-print text-lg"></i>
            <span class="hidden xs:inline">Adoption</span>
            <span class="xs:hidden">Adopt</span>
          </a>
          <a href="/transactions/surrender-status"
            class="{{ request()->is('transactions/surrender-status') ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap flex items-center gap-2 py-4 px-3 sm:px-4 border-b-2 font-medium text-sm transition-colors">
            <i class="ph-fill ph-hand-arrow-up text-lg"></i>
            <span class="hidden xs:inline">Surrender</span>
            <span class="xs:hidden">Surr.</span>
          </a>
          <a href="/transactions/missing-status"
            class="{{ request()->is('transactions/missing-status') ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap flex items-center gap-2 py-4 px-3 sm:px-4 border-b-2 font-medium text-sm transition-colors">
            <i class="ph-fill ph-magnifying-glass text-lg"></i>
            <span class="hidden xs:inline">Missing</span>
            <span class="xs:hidden">Miss.</span>
          </a>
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

  <div id="transaction-alerts" class="fixed top-4 right-4 z-50 flex flex-col gap-2 pointer-events-none" style="width: min(92vw, 520px);"></div>

  <style>
    .hide-scrollbar::-webkit-scrollbar { display: none; }
    .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    @media (min-width: 400px) {
      .xs\:inline { display: inline; }
      .xs\:hidden { display: none; }
    }
  </style>

  <script>
    window.SERVER_TIME_ISO = {!! json_encode(\Carbon\Carbon::now()->toIso8601String()) !!};
    window.SERVER_TIME_MS = {!! json_encode(\Carbon\Carbon::now()->timestamp * 1000) !!};
    window.CURRENT_USER_ID = {!! json_encode(optional(auth()->user())->id) !!};
  </script>

  <script>
  (function () {
    const SERVER_TIME_ISO = (window.SERVER_TIME_ISO && typeof window.SERVER_TIME_ISO === 'string') ? window.SERVER_TIME_ISO : new Date().toISOString();
    const pageLoadTimeMs = Date.now();
    let lastChecked = SERVER_TIME_ISO;
    const CURRENT_USER_ID = (typeof window.CURRENT_USER_ID !== 'undefined') ? Number(window.CURRENT_USER_ID) : null;

    const SHOWN_KEYS_STORAGE_KEY = 'transactions_shown_keys_v1';
    const NOTIFICATIONS_STORAGE_KEY = 'transactions_notifications_v1';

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
        window.dispatchEvent(new Event('transactions:notifications-updated'));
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

    function isPetCardRemoval(update) {
      return update &&
            Object.prototype.hasOwnProperty.call(update, 'pet_card_available') &&
            update.pet_card_available === false &&
            !update.pet_card_url;
    }

    function isForCurrentUser(update) {
      if (!update) return false;
      if (CURRENT_USER_ID === null) return false;
      if (!Object.prototype.hasOwnProperty.call(update, 'user_id')) return false;
      return Number(update.user_id) === Number(CURRENT_USER_ID);
    }

    function makeShownKey(update) {
      const ts = updateTsMs(update) || Date.now();
      const status = (update.status || '').replace(/\s+/g, '_');
      const action = update.action || (isRepost(update) ? 'repost' : '');
      return `${update.type}:${update.id}:${ts}:${status}:${action}`;
    }

    function isRepost(update) {
      return update && 
            update.is_repost === true || 
            update.reposted === true ||
            (update.type === 'missing' && update.action === 'repost');
    }

    function generateNotificationTitle(update) {
      const type = (update.type || '').toLowerCase();
      const status = (update.status || '').toLowerCase();
      const number = update.number || update.id || '';

      if (isRepost(update)) {
        if (type === 'missing') {
          return `Missing pet report ${number} has been reposted`;
        }
        return `Report ${number} has been reposted`;
      }

      if (update.pet_card_available) {
        return `Pet card attached to application ${number}`;
      }

      const typeLabel = type.charAt(0).toUpperCase() + type.slice(1);
      const statusLabel = (update.status || '').replace(/_/g, ' ');
      return `${typeLabel} ${number} updated: ${statusLabel}`;
    }

    function getToastBorderColor(update) {
      if (isRepost(update)) return '#8B5CF6'; // Purple for reposted
      
      const s = (update.status || '').toLowerCase();
      const colors = {
        'found': '#3B82F6',          // Blue
        'picked up': '#10B981',      // Green
        'completed': '#10B981',      // Green
        'approved': '#10B981',       // Green
        'action taken': '#10B981',   // Green
        'rejected': '#EF4444',       // Red
        'cancelled': '#6B7280',      // Gray
        'pending': '#F59E0B',        // Yellow/Amber
        'to be confirmed': '#F59E0B', // Yellow/Amber
        'confirmed': '#3B82F6',      // Blue
        'to be scheduled': '#8B5CF6', // Purple
        'adoption on-going': '#06B6D4', // Cyan
        'surrender on-going': '#06B6D4', // Cyan
      };
      return colors[s] || '#4F46E5'; // Default indigo
    }

    function getRouteForType(type) {
      const routes = {
        'adoption': '/transactions/adoption-status',
        'surrender': '/transactions/surrender-status',
        'missing': '/transactions/missing-status',
        'abuse': '/transactions/abused-status'
      };
      return routes[type] || '/transactions';
    }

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
          container.className = 'fixed top-20 right-4 z-50 flex flex-col gap-2 pointer-events-none';
          container.style.width = 'min(92vw, 520px)';
          document.body.appendChild(container);
        }

        const el = document.createElement('div');
        el.className = 'pointer-events-auto w-full max-w-md bg-white border rounded-lg shadow-lg flex items-start gap-3 px-4 py-3 animate-slide-in';
        el.style.borderLeft = `4px solid ${getToastBorderColor(update)}`;

        const icon = document.createElement('div');
        icon.className = 'flex-shrink-0 mt-0.5';
        
        let iconSvg = '<svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0 1 18 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5" stroke="#4F46E5" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
        
        if (isRepost(update)) {
          iconSvg = '<svg class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24"><path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" stroke="#8B5CF6" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
        }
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
          const route = getRouteForType(update.type);
          window.location.href = route;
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

    function persistNotification(update, extra = {}) {
      try {
        if (isPetCardRemoval(update)) return;
        if (!update || (update.status || '').toLowerCase() === 'archived') return;
        if (!isForCurrentUser(update)) return;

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
          action: update.action || (isRepost(update) ? 'repost' : ''),
          is_repost: isRepost(update),
          updated_at: update.updated_at || new Date().toISOString(),
          updated_at_ms: update.updated_at_ms || updateTsMs(update) || Date.now(),
          title,
          seen: false,
          ...extra
        };

        list.unshift(item);
        if (list.length > 250) list.splice(250);
        saveNotifications(list);
      } catch (e) {
        console.error('Persist notification error:', e);
      }
    }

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
            if (idx !== -1 && sn.read && list[idx].seen === false) {
              list[idx].seen = true;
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
            title: sn.title || generateNotificationTitle({ type: sn.type, status: sn.status, number: sn.number, id: sn.record_id }),
            seen: !!sn.read,
            notification_id: sn.notification_id
          };

          list.unshift(mapped);
          existingKeys.add(serverNotifKey);
        });

        if (list.length > 250) list = list.slice(0, 250);
        saveNotifications(list);
      } catch (e) {
        console.error('Seed notifications error:', e);
      }
    }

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
          'surrender on-going': { text: 'On-going', classes: 'bg-indigo-100 text-indigo-700' },
          'picked up': { text: 'Adopted', classes: 'bg-green-100 text-green-700' },
          'completed': { text: 'Completed', classes: 'bg-green-100 text-green-700' },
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
      } catch (e) {
        console.error('Apply update to card error:', e);
      }
    }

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
      } catch (e) { console.error('Failed to delete notification from server:', e); }
    }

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
      } catch (e) { console.error('Failed to clear notifications from server:', e); }
    }

    function getNotificationIcon(notif) {
      if (notif.is_repost || notif.reposted || notif.action === 'repost') {
        return '<i class="ph ph-arrows-clockwise text-purple-600"></i>';
      }
      
      const type = (notif.type || '').toLowerCase();
      
      if (type === 'missing') {
        return '<i class="ph ph-magnifying-glass text-gray-600"></i>';
      }
      if (type === 'adoption') {
        return '<i class="ph ph-paw-print text-gray-600"></i>';
      }
      if (type === 'surrender') {
        return '<i class="ph ph-hand-arrow-up text-gray-600"></i>';
      }
      if (type === 'abuse') {
        return '<i class="ph ph-warning-circle text-gray-600"></i>';
      }
      return '<i class="ph ph-bell text-gray-600"></i>';
    }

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
        badge.className = 'txn-bell-badge inline-flex items-center justify-center bg-red-600 text-white text-xs font-semibold px-2.5 py-0.5 rounded-full shadow-sm';
        badge.style.position = 'absolute';
        badge.style.top = '6px';
        badge.style.right = '6px';
        badge.style.transform = 'translate(35%, -35%)';
        badge.style.display = 'none';
        badge.setAttribute('aria-hidden', 'true');
        badge.textContent = '0';

        const dropdown = document.createElement('div');
        dropdown.className = 'txn-bell-dropdown bg-white border rounded-lg shadow-lg hidden';
        dropdown.style.cssText = 'position:absolute;top:110%;right:0px;margin-top:0.5rem;z-index:9999;padding:0;width:min(89vw,520px);max-height:60vh;overflow:auto';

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
            badge.style.display = 'inline-flex';
            badge.textContent = String(unread); 
            badge.setAttribute('aria-label', `${unread} unread notifications`); 
          } else { 
            badge.style.display = 'none';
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
            node.className = 'txn-notification flex items-start gap-3 p-3 rounded-md hover:bg-gray-50 cursor-pointer';
            node.setAttribute('data-notif-key', n.key);

            const iconHtml = getNotificationIcon(n);

            node.innerHTML = `
              <div class="flex-shrink-0 w-10 h-10 bg-gray-100 rounded-md flex items-center justify-center">
                ${iconHtml}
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

            // Add click handler for clearing notification
            const clearBtn = node.querySelector('.txn-clear-btn');
            clearBtn.addEventListener('click', async (ev) => {
              ev.stopPropagation();
              const key = clearBtn.getAttribute('data-key');
              const notificationId = clearBtn.getAttribute('data-notification-id');
              
              if (notificationId) {
                await deleteNotificationFromServer(notificationId);
              }
              
              let list = loadNotifications();
              list = list.filter(x => x.key !== key);
              saveNotifications(list);
              
              renderList();
              renderCount();
            });

            // Add click handler for navigation
            node.addEventListener('click', () => {
              const route = getRouteForType(n.type);
              window.location.href = route;
            });

            listEl.appendChild(node);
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
          await clearAllNotificationsFromServer();
          saveNotifications([]);
          renderList();
          renderCount();
        });

        document.addEventListener('click', (e) => {
          if (!root.contains(e.target)) {
            dropdown.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
          }
        });

        // Listen for notification updates
        window.addEventListener('transactions:notifications-updated', () => {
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
        const url = `/transactions/updates?since=${encodeURIComponent(lastChecked)}`;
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
              if (isPetCardRemoval(u)) return;

              showToast(u);
              persistNotification(u, {});
              applyUpdateToCard(u);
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
      await seedNotificationsFromServer();
      pollInterval = setInterval(poll, 1000);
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