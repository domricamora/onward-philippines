const OnwardAdmin = (() => {
    function initSidebar() {
        const sidebarWrapper = document.querySelector(".sidebar-wrapper");
        const sidebar = document.querySelector(".app-sidebar");
        const sidebarLinks = document.querySelectorAll(".app-sidebar .sidebar-menu > .nav-item > .nav-link");
        const sidebarToggle = document.querySelector('[data-lte-toggle="sidebar"]');

        if (sidebarWrapper && typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== "undefined") {
            OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                scrollbars: {
                    theme: "os-theme-light",
                    autoHide: "leave",
                    clickScroll: true
                }
            });
        }

        if (!sidebar || sidebar.dataset.navReady === "true") {
            return;
        }

        sidebar.dataset.navReady = "true";
        const appWrapper = document.querySelector(".app-wrapper");

        function isSidebarCollapsed() {
            return document.body.classList.contains("sidebar-collapse")
                || document.body.classList.contains("sidebar-closed")
                || appWrapper?.classList.contains("sidebar-collapse");
        }

        function expandSidebar() {
            if (!isSidebarCollapsed()) {
                return;
            }

            document.body.classList.remove("sidebar-collapse", "sidebar-closed");
            document.body.classList.add("sidebar-open");
            document.documentElement.classList.remove("sidebar-collapse");
            appWrapper?.classList.remove("sidebar-collapse");
            sidebar.classList.remove("sidebar-collapse");

            if (sidebarToggle instanceof HTMLElement) {
                sidebarToggle.setAttribute("aria-expanded", "true");
            }
        }

        sidebarLinks.forEach((link) => {
            const navItem = link.parentElement;
            const treeview = navItem?.querySelector(":scope > .nav-treeview");

            if (!navItem || !treeview) {
                return;
            }

            if (!navItem.classList.contains("menu-open")) {
                treeview.style.display = "none";
            }

            link.addEventListener("click", (event) => {
                event.preventDefault();

                if (isSidebarCollapsed()) {
                    expandSidebar();
                    navItem.classList.add("menu-open");
                    treeview.style.display = "block";
                    return;
                }

                const willOpen = !navItem.classList.contains("menu-open");
                navItem.classList.toggle("menu-open", willOpen);
                treeview.style.display = willOpen ? "block" : "none";
            });
        });
    }

    function ensureResponsiveWrapper(table) {
        if (table.parentElement && table.parentElement.classList.contains("table-responsive")) {
            return table.parentElement;
        }

        const wrapper = document.createElement("div");
        wrapper.className = "table-responsive";
        table.parentNode.insertBefore(wrapper, table);
        wrapper.appendChild(table);

        return wrapper;
    }

    function createToolbar(wrapper, table, options = {}) {
        if (wrapper.previousElementSibling && wrapper.previousElementSibling.classList.contains("table-toolbar")) {
            return {
                toolbar: wrapper.previousElementSibling,
                searchInput: wrapper.previousElementSibling.querySelector("[data-table-search]")
            };
        }

        const toolbar = document.createElement("div");
        toolbar.className = "table-toolbar";

        const title = document.createElement("div");
        title.className = "table-toolbar-title";
        title.innerHTML = `<strong>${options.title || table.dataset.title || "List View"}</strong><span>Showing up to 50 rows per page</span>`;

        const actions = document.createElement("div");
        actions.className = "table-toolbar-actions";

        const searchWrap = document.createElement("div");
        searchWrap.className = "table-search";
        searchWrap.innerHTML = `
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" class="form-control" data-table-search placeholder="Search this list">
            </div>
        `;

        const printButton = document.createElement("button");
        printButton.type = "button";
        printButton.className = "btn btn-outline-secondary btn-sm";
        printButton.innerHTML = `<i class="bi bi-printer"></i><span>Print</span>`;
        printButton.addEventListener("click", () => window.print());

        actions.appendChild(searchWrap);
        actions.appendChild(printButton);
        toolbar.appendChild(title);
        toolbar.appendChild(actions);

        wrapper.parentNode.insertBefore(toolbar, wrapper);

        return {
            toolbar,
            searchInput: toolbar.querySelector("[data-table-search]")
        };
    }

    function initPaginatedTable(tableSelector, options = {}) {
        const table = typeof tableSelector === "string"
            ? document.querySelector(tableSelector)
            : tableSelector;

        if (!table || !table.tBodies.length || table.dataset.paginated === "true") {
            return;
        }

        const tbody = table.tBodies[0];
        const allRows = Array.from(tbody.querySelectorAll("tr")).filter((row) => row.children.length > 1);

        table.dataset.paginated = "true";

        const pageSize = Math.min(Number(options.pageSize || table.dataset.pageSize || 50), 50);
        const headers = Array.from(table.querySelectorAll("th[data-sort-index], thead th"));
        const wrapper = ensureResponsiveWrapper(table);
        const toolbarData = createToolbar(wrapper, table, options);
        const searchInput = options.searchInput
            ? document.querySelector(options.searchInput)
            : toolbarData.searchInput;

        let currentPage = 1;
        let sortIndex = null;
        let sortDirection = "asc";

        headers.forEach((header, index) => {
            if (!header.dataset.sortIndex && header.closest("thead")) {
                header.dataset.sortIndex = String(index);
            }
        });

        const controls = document.createElement("div");
        controls.className = "table-pagination";
        controls.innerHTML = `
            <div class="text-muted small" data-table-summary></div>
            <div class="table-pagination-actions">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-table-prev>Previous</button>
                <span class="table-page-indicator" data-table-page></span>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-table-next>Next</button>
            </div>
        `;
        wrapper.insertAdjacentElement("afterend", controls);

        const summary = controls.querySelector("[data-table-summary]");
        const pageIndicator = controls.querySelector("[data-table-page]");
        const prevButton = controls.querySelector("[data-table-prev]");
        const nextButton = controls.querySelector("[data-table-next]");

        function updateHeaderSortState() {
            headers.forEach((header) => {
                if (!header.dataset.sortIndex) {
                    return;
                }

                const headerIndex = Number(header.dataset.sortIndex);
                const isActive = sortIndex === headerIndex;
                header.classList.toggle("is-sorted-asc", isActive && sortDirection === "asc");
                header.classList.toggle("is-sorted-desc", isActive && sortDirection === "desc");
                header.setAttribute(
                    "aria-sort",
                    isActive ? (sortDirection === "asc" ? "ascending" : "descending") : "none"
                );
            });
        }

        function rowValue(row, index) {
            const cell = row.children[index];
            return (cell?.textContent || "").trim().toLowerCase();
        }

        function filteredRows() {
            const term = (searchInput?.value || "").trim().toLowerCase();

            return allRows.filter((row) => {
                if (!term) {
                    return true;
                }

                return row.textContent.toLowerCase().includes(term);
            });
        }

        function sortRows(rows) {
            if (sortIndex === null) {
                return rows;
            }

            return [...rows].sort((left, right) => {
                const leftValue = rowValue(left, sortIndex);
                const rightValue = rowValue(right, sortIndex);
                const comparison = leftValue.localeCompare(rightValue, undefined, {
                    numeric: true,
                    sensitivity: "base"
                });

                return sortDirection === "asc" ? comparison : -comparison;
            });
        }

        function render() {
            const visibleRows = sortRows(filteredRows());
            const totalRows = visibleRows.length;
            const totalPages = Math.max(1, Math.ceil(totalRows / pageSize));
            currentPage = Math.min(currentPage, totalPages);

            const start = (currentPage - 1) * pageSize;
            const end = start + pageSize;
            const rowsForPage = new Set(visibleRows.slice(start, end));

            allRows.forEach((row) => {
                row.style.display = rowsForPage.has(row) ? "" : "none";
            });

            const from = totalRows === 0 ? 0 : start + 1;
            const to = Math.min(end, totalRows);

            if (summary) {
                summary.textContent = `Showing ${from}-${to} of ${totalRows}`;
            }

            if (pageIndicator) {
                pageIndicator.textContent = `Page ${currentPage} / ${totalPages}`;
            }

            prevButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= totalPages;
            updateHeaderSortState();
        }

        headers.forEach((header) => {
            if (!header.dataset.sortIndex) {
                return;
            }

            header.classList.add("is-sortable");
            header.tabIndex = 0;
            header.setAttribute("role", "button");
            header.setAttribute("aria-sort", "none");
            header.addEventListener("click", () => {
                const nextIndex = Number(header.dataset.sortIndex);

                if (sortIndex === nextIndex) {
                    sortDirection = sortDirection === "asc" ? "desc" : "asc";
                } else {
                    sortIndex = nextIndex;
                    sortDirection = "asc";
                }

                currentPage = 1;
                render();
            });
            header.addEventListener("keydown", (event) => {
                if (event.key !== "Enter" && event.key !== " ") {
                    return;
                }

                event.preventDefault();
                header.click();
            });
        });

        searchInput?.addEventListener("input", () => {
            currentPage = 1;
            render();
        });

        prevButton?.addEventListener("click", () => {
            currentPage = Math.max(1, currentPage - 1);
            render();
        });

        nextButton?.addEventListener("click", () => {
            currentPage += 1;
            render();
        });

        render();
    }

    function initAllTables() {
        document.querySelectorAll("table").forEach((table, index) => {
            if (table.dataset.noPaginate === "true") {
                return;
            }

            if (!table.id) {
                table.id = `onward-table-${index + 1}`;
            }

             table.dataset.pageSize = "50";

            initPaginatedTable(table, {
                pageSize: 50
            });
        });
    }

    return {
        initSidebar,
        initPaginatedTable,
        initAllTables
    };
})();
