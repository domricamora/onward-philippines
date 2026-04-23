const OnwardAdmin = (() => {
    function buildPrintDocument(title, bodyHtml) {
        const stylesheetLinks = Array.from(document.querySelectorAll('link[rel="stylesheet"]'))
            .map((link) => link.outerHTML)
            .join("");

        return `<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>${title}</title>
    ${stylesheetLinks}
    <style>
        body {
            background: #fff;
            color: #000;
            margin: 24px;
        }

        .print-shell {
            max-width: 1200px;
            margin: 0 auto;
        }

        .print-title {
            margin-bottom: 16px;
        }

        .table-responsive {
            overflow: visible !important;
        }

        .table-toolbar,
        .table-pagination,
        .btn,
        .breadcrumb,
        .app-header,
        .app-sidebar,
        .app-footer,
        .modal-header .btn-close,
        [data-table-search] {
            display: none !important;
        }

        .modal,
        .modal-dialog,
        .modal-content,
        .modal-body,
        .card,
        .card-body,
        .card-header,
        .container-fluid,
        .row,
        [class*="col-"] {
            display: block !important;
            width: 100% !important;
            max-width: none !important;
            margin: 0 !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            border: 0 !important;
            box-shadow: none !important;
        }

        table {
            width: 100% !important;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #dee2e6 !important;
            padding: 8px !important;
            vertical-align: top;
        }
    </style>
</head>
<body>
    <div class="print-shell">
        <h1 class="print-title">${title}</h1>
        ${bodyHtml}
    </div>
</body>
</html>`;
    }

    function printHtml(title, bodyHtml) {
        const printWindow = window.open("", "_blank", "width=1200,height=800");

        if (!printWindow) {
            return;
        }

        printWindow.document.open();
        printWindow.document.write(buildPrintDocument(title, bodyHtml));
        printWindow.document.close();
        printWindow.focus();

        const triggerPrint = () => {
            printWindow.focus();
            printWindow.print();
            printWindow.close();
        };

        if (printWindow.document.readyState === "complete") {
            setTimeout(triggerPrint, 150);
            return;
        }

        printWindow.addEventListener("load", () => {
            setTimeout(triggerPrint, 150);
        }, { once: true });
    }

    function printNode(node, title = "Print View") {
        if (!node) {
            return;
        }

        const clone = node.cloneNode(true);
        printHtml(title, clone.outerHTML);
    }

    function printCurrentView() {
        const activeModal = Array.from(document.querySelectorAll(".modal.show"))
            .reverse()
            .find((modal) => modal.querySelector(".modal-body"));

        if (activeModal) {
            const modalTitle = activeModal.querySelector(".modal-title")?.textContent?.trim() || "Details";
            const modalBody = activeModal.querySelector(".modal-body");
            printNode(modalBody, modalTitle);
            return;
        }

        const mainContent = document.querySelector(".app-main");
        const title = document.querySelector(".app-content-header h3")?.textContent?.trim() || document.title || "Print View";
        printNode(mainContent, title);
    }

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

    function createPrintableTable(table, rows, title) {
        const clonedTable = table.cloneNode(true);
        const clonedBody = clonedTable.tBodies[0];

        if (!clonedBody) {
            return `<div>${table.outerHTML}</div>`;
        }

        clonedBody.innerHTML = "";
        rows.forEach((row) => {
            clonedBody.appendChild(row.cloneNode(true));
        });

        return `
            <div class="print-table-view">
                <div class="table-responsive">${clonedTable.outerHTML}</div>
            </div>
        `;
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
        const printButton = toolbarData.toolbar.querySelector(".bi-printer")?.closest("button");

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

        printButton?.addEventListener("click", () => {
            const printableRows = sortRows(filteredRows());
            const printTitle = options.title || table.dataset.title || "List View";
            printHtml(printTitle, createPrintableTable(table, printableRows, printTitle));
        });

        render();
    }

    function initPrintButtons() {
        document.querySelectorAll("[data-print-page]").forEach((button) => {
            if (button.dataset.printReady === "true") {
                return;
            }

            button.dataset.printReady = "true";
            button.addEventListener("click", () => {
                printCurrentView();
            });
        });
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
        initPrintButtons,
        initPaginatedTable,
        initAllTables,
        printCurrentView,
        printNode
    };
})();
