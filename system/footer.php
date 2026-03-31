<footer class="app-footer"> <!--begin::To the end-->
            <div class="float-end d-none d-sm-inline">Onward Philippines</div> <!--end::To the end--> <!--begin::Copyright--> <strong>
                Copyright &copy; 2014-2024&nbsp;
                <a href="https://onwardphilippines.com" class="text-decoration-none">Onward Philippines</a>.
            </strong>
            All rights reserved.
            <!--end::Copyright-->
</footer>
<script>
(() => {
    if (window.__onwardSidebarInit) {
        return;
    }

    window.__onwardSidebarInit = true;

    const onReady = (callback) => {
        if (document.readyState === "loading") {
            document.addEventListener("DOMContentLoaded", callback, { once: true });
            return;
        }

        callback();
    };

    onReady(() => {
        const body = document.body;

        if (!body) {
            return;
        }

        let overlay = document.querySelector(".sidebar-overlay");

        if (!overlay) {
            overlay = document.createElement("div");
            overlay.className = "sidebar-overlay";
            body.appendChild(overlay);
        }

        const isMobile = () => window.innerWidth < 992;

        const closeMobileSidebar = () => {
            body.classList.remove("sidebar-open");
        };

        const toggleSidebar = (event) => {
            event.preventDefault();

            if (isMobile()) {
                body.classList.toggle("sidebar-open");
                return;
            }

            body.classList.toggle("sidebar-collapse");
        };

        document.querySelectorAll('[data-lte-toggle="sidebar"]').forEach((trigger) => {
            trigger.addEventListener("click", toggleSidebar);
        });

        overlay.addEventListener("click", closeMobileSidebar);

        window.addEventListener("resize", () => {
            if (!isMobile()) {
                closeMobileSidebar();
            }
        });

        document.querySelectorAll(".sidebar-menu .nav-item > .nav-link").forEach((link) => {
            const submenu = link.nextElementSibling;

            if (!submenu || !submenu.classList.contains("nav-treeview")) {
                return;
            }

            link.addEventListener("click", (event) => {
                const href = link.getAttribute("href") || "";

                if (href === "#" || href === "") {
                    event.preventDefault();
                }

                const item = link.parentElement;
                const shouldOpen = !item.classList.contains("menu-open");

                const siblingItems = item.parentElement
                    ? Array.from(item.parentElement.children).filter((child) => child !== item)
                    : [];

                siblingItems.forEach((sibling) => {
                    sibling.classList.remove("menu-open");

                    const siblingLink = sibling.querySelector(":scope > .nav-link");

                    if (siblingLink) {
                        siblingLink.classList.remove("active");
                    }
                });

                item.classList.toggle("menu-open", shouldOpen);
                link.classList.toggle("active", shouldOpen);
            });
        });

        document.querySelectorAll("table").forEach((table) => {
            table.classList.add("table", "table-hover", "align-middle");
        });
    });
})();
</script>
