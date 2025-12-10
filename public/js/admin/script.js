// start: Sidebar
const sidebarToggle = document.querySelector(".sidebar-toggle");
const sidebarOverlay = document.querySelector(".sidebar-overlay");
const sidebarMenu = document.querySelector(".sidebar-menu");
const main = document.querySelector(".main");

// Get sidebar state from localStorage (defaults to 'collapsed')
const getSidebarState = () => {
    return localStorage.getItem("sidebarState") || "collapsed";
};

// Save sidebar state to localStorage
const setSidebarState = (state) => {
    localStorage.setItem("sidebarState", state);
};

// Apply sidebar state
const applySidebarState = (state) => {
    if (state === "collapsed") {
        main.classList.add("active");
        sidebarOverlay.classList.add("hidden");
        sidebarMenu.classList.add("-translate-x-full");
    } else {
        main.classList.remove("active");
        sidebarOverlay.classList.remove("hidden");
        sidebarMenu.classList.remove("-translate-x-full");
    }
};

// Initialize sidebar state on page load
const initSidebarState = () => {
    const state = getSidebarState();

    // On mobile, always start collapsed
    if (window.innerWidth < 768) {
        applySidebarState("collapsed");
        setSidebarState("collapsed");
    } else {
        // On desktop, use saved state
        applySidebarState(state);
    }
};

// Initialize on page load
initSidebarState();

// Toggle sidebar
sidebarToggle.addEventListener("click", function (e) {
    e.preventDefault();
    main.classList.toggle("active");
    sidebarOverlay.classList.toggle("hidden");
    sidebarMenu.classList.toggle("-translate-x-full");

    // Save state
    const newState = sidebarMenu.classList.contains("-translate-x-full")
        ? "collapsed"
        : "expanded";
    setSidebarState(newState);
});

// Close sidebar when clicking overlay
sidebarOverlay.addEventListener("click", function (e) {
    e.preventDefault();
    main.classList.add("active");
    sidebarOverlay.classList.add("hidden");
    sidebarMenu.classList.add("-translate-x-full");
    setSidebarState("collapsed");
});

// Handle window resize
window.addEventListener("resize", function () {
    if (window.innerWidth < 768) {
        // On mobile, always collapse
        applySidebarState("collapsed");
        setSidebarState("collapsed");
    }
});

// Sidebar dropdown toggles
document.querySelectorAll(".sidebar-dropdown-toggle").forEach(function (item) {
    item.addEventListener("click", function (e) {
        e.preventDefault();
        const parent = item.closest(".group");
        if (parent.classList.contains("selected")) {
            parent.classList.remove("selected");
        } else {
            document
                .querySelectorAll(".sidebar-dropdown-toggle")
                .forEach(function (i) {
                    i.closest(".group").classList.remove("selected");
                });
            parent.classList.add("selected");
        }
    });
});
// end: Sidebar

// start: Popper
const popperInstance = {};
document.querySelectorAll(".dropdown").forEach(function (item, index) {
    const popperId = "popper-" + index;
    const toggle = item.querySelector(".dropdown-toggle");
    const menu = item.querySelector(".dropdown-menu");
    menu.dataset.popperId = popperId;
    popperInstance[popperId] = Popper.createPopper(toggle, menu, {
        modifiers: [
            {
                name: "offset",
                options: {
                    offset: [0, 8],
                },
            },
            {
                name: "preventOverflow",
                options: {
                    padding: 24,
                },
            },
        ],
        placement: "bottom-end",
    });
});
document.addEventListener("click", function (e) {
    const toggle = e.target.closest(".dropdown-toggle");
    const menu = e.target.closest(".dropdown-menu");
    if (toggle) {
        const menuEl = toggle
            .closest(".dropdown")
            .querySelector(".dropdown-menu");
        const popperId = menuEl.dataset.popperId;
        if (menuEl.classList.contains("hidden")) {
            hideDropdown();
            menuEl.classList.remove("hidden");
            showPopper(popperId);
        } else {
            menuEl.classList.add("hidden");
            hidePopper(popperId);
        }
    } else if (!menu) {
        hideDropdown();
    }
});

function hideDropdown() {
    document.querySelectorAll(".dropdown-menu").forEach(function (item) {
        item.classList.add("hidden");
    });
}
function showPopper(popperId) {
    popperInstance[popperId].setOptions(function (options) {
        return {
            ...options,
            modifiers: [
                ...options.modifiers,
                { name: "eventListeners", enabled: true },
            ],
        };
    });
    popperInstance[popperId].update();
}
function hidePopper(popperId) {
    popperInstance[popperId].setOptions(function (options) {
        return {
            ...options,
            modifiers: [
                ...options.modifiers,
                { name: "eventListeners", enabled: false },
            ],
        };
    });
}
// end: Popper

// start: Tab
document.querySelectorAll("[data-tab]").forEach(function (item) {
    item.addEventListener("click", function (e) {
        e.preventDefault();
        const tab = item.dataset.tab;
        const page = item.dataset.tabPage;
        const target = document.querySelector(
            '[data-tab-for="' + tab + '"][data-page="' + page + '"]'
        );
        document
            .querySelectorAll('[data-tab="' + tab + '"]')
            .forEach(function (i) {
                i.classList.remove("active");
            });
        document
            .querySelectorAll('[data-tab-for="' + tab + '"]')
            .forEach(function (i) {
                i.classList.add("hidden");
            });
        item.classList.add("active");
        target.classList.remove("hidden");
    });
});
// end: Tab

// start: Chart
const orderChartElement = document.getElementById("order-chart");
if (orderChartElement) {
    new Chart(orderChartElement, {
        type: "line",
        data: {
            labels: generateNDays(7),
            datasets: [
                {
                    label: "Active",
                    data: generateRandomData(7),
                    borderWidth: 1,
                    fill: true,
                    pointBackgroundColor: "rgb(59, 130, 246)",
                    borderColor: "rgb(59, 130, 246)",
                    backgroundColor: "rgb(59 130 246 / .05)",
                    tension: 0.2,
                },
                {
                    label: "Completed",
                    data: generateRandomData(7),
                    borderWidth: 1,
                    fill: true,
                    pointBackgroundColor: "rgb(16, 185, 129)",
                    borderColor: "rgb(16, 185, 129)",
                    backgroundColor: "rgb(16 185 129 / .05)",
                    tension: 0.2,
                },
                {
                    label: "Canceled",
                    data: generateRandomData(7),
                    borderWidth: 1,
                    fill: true,
                    pointBackgroundColor: "rgb(244, 63, 94)",
                    borderColor: "rgb(244, 63, 94)",
                    backgroundColor: "rgb(244 63 94 / .05)",
                    tension: 0.2,
                },
            ],
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                },
            },
        },
    });
}

function generateNDays(n) {
    const data = [];
    for (let i = 0; i < n; i++) {
        const date = new Date();
        date.setDate(date.getDate() - i);
        data.push(
            date.toLocaleString("en-US", {
                month: "short",
                day: "numeric",
            })
        );
    }
    return data;
}
function generateRandomData(n) {
    const data = [];
    for (let i = 0; i < n; i++) {
        data.push(Math.round(Math.random() * 10));
    }
    return data;
}
// end: Chart

// Badge Texts
function changeText(element) {
    const description = element.getAttribute("data-description");
    element.setAttribute("data-original-text", element.textContent);
    element.textContent = description;
    element.setAttribute("onclick", "resetText(this)");
}

function resetText(element) {
    const originalText = element.getAttribute("data-original-text");
    element.textContent = originalText;
    element.setAttribute("onclick", "changeText(this)");
}

// Save the original text when the page loads
document.querySelectorAll("span[data-description]").forEach(function (span) {
    span.setAttribute("data-original-text", span.textContent);
});

// ACTION BUTTONS
document.addEventListener("DOMContentLoaded", function () {
    let currentOpenMenu = null;

    document.querySelectorAll(".menu-toggle").forEach((button) => {
        button.addEventListener("click", function (e) {
            e.stopPropagation();
            const menuId = this.getAttribute("data-menu-id");
            const menu = document.getElementById(menuId);

            if (currentOpenMenu && currentOpenMenu !== menu) {
                currentOpenMenu.classList.add("hidden");
            }

            menu.classList.toggle("hidden");
            currentOpenMenu = menu.classList.contains("hidden") ? null : menu;
        });
    });

    document.addEventListener("click", function (e) {
        if (currentOpenMenu && !currentOpenMenu.contains(e.target)) {
            const isMenuToggle = e.target.closest(".menu-toggle");
            if (!isMenuToggle) {
                currentOpenMenu.classList.add("hidden");
                currentOpenMenu = null;
            }
        }
    });

    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && currentOpenMenu) {
            currentOpenMenu.classList.add("hidden");
            currentOpenMenu = null;
        }
    });
});
