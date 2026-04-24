<?php
function renderFooterScripts(?string $tableSelector = null, ?string $searchSelector = null, int $pageSize = 50): void
{
    ?>
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.3.0/browser/overlayscrollbars.browser.es6.min.js" defer integrity="sha256-H2VM7BKda+v2Z4+DRy69uknwxjyDRhszjXFhsL4gD3w=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" defer integrity="sha256-whL0tQWoY1Ku1iskqPFvmZ+CHsvmRWx/PIoEvIeWh4I=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" defer integrity="sha256-YMa+wAM6QkVyz999odX7lPRxkoYAan8suedu4k2Zur8=" crossorigin="anonymous"></script>
    <script src="../dist/js/adminlte.js" defer></script>
    <script src="assets/admin.js" defer></script>
    <?php if ($tableSelector !== null) { ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                OnwardAdmin.initSidebar();
                OnwardAdmin.initPrintButtons();
                OnwardAdmin.initPaginatedTable('<?php echo addslashes($tableSelector); ?>', {
                    searchInput: <?php echo $searchSelector ? "'" . addslashes($searchSelector) . "'" : 'null'; ?>,
                    pageSize: <?php echo (int) $pageSize; ?>
                });
                OnwardAdmin.initAllTables();
            });
        </script>
    <?php } else { ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                OnwardAdmin.initSidebar();
                OnwardAdmin.initPrintButtons();
                OnwardAdmin.initAllTables();
            });
        </script>
    <?php }
}
