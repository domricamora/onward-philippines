<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

Auth::requireLogin(3.0);

$employeeRepository = new EmployeeRepository($conn);
$coordinators = $employeeRepository->listCoordinatorsWithCurrentCollectibles();
?>
<!DOCTYPE html>
<html lang="en">
<?php include_once 'head.php'; ?>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <?php include_once 'header.php'; ?>
        <?php include_once 'sidebar.php'; ?>

        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Coordinator Collectibles</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Coordinator Collectibles</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
                        <h4 class="mb-0">Current Collectibles Per Coordinator</h4>
                    </div>
                    <div class="row g-4 mb-4">
                        <?php foreach ($coordinators as $coordinator) { ?>
                            <div class="col-xl-3 col-md-6" data-coordinator-card>
                                <div class="small-box coordinator-collectible-card">
                                    <div class="inner">
                                        <h6><?php echo htmlspecialchars((string) $coordinator['fullName']); ?></h6>
                                        <p>Collectibles: <?php echo number_format((float) $coordinator['collectibleAmount'], 2); ?></p>
                                        <p class="mb-0">Late Payables: <?php echo (int) $coordinator['collectibleCount']; ?> | No.: <?php echo htmlspecialchars((string) $coordinator['phoneNumber']); ?></p>
                                    </div>
                                    <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M18.375 2.25c-1.035 0-1.875.84-1.875 1.875v15.75c0 1.035.84 1.875 1.875 1.875h.75c1.035 0 1.875-.84 1.875-1.875V4.125c0-1.036-.84-1.875-1.875-1.875h-.75zM9.75 8.625c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-.75a1.875 1.875 0 01-1.875-1.875V8.625zM3 13.125c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v6.75c0 1.035-.84 1.875-1.875 1.875h-.75A1.875 1.875 0 013 19.875v-6.75z"></path>
                                    </svg>
                                    <button
                                        type="button"
                                        class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover border-0 w-100 text-start bg-transparent js-view-collectibles"
                                        data-employee-name="<?php echo htmlspecialchars((string) $coordinator['fullName']); ?>"
                                        data-collectibles-url="coordinatorards.php?employeeId=<?php echo (int) $coordinator['employeeId']; ?>"
                                    >
                                        Collectible Details <i class="bi bi-link-45deg"></i>
                                    </button>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </main>

        <div class="modal fade" id="collectiblesModal" tabindex="-1" aria-labelledby="collectiblesModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="collectiblesModalLabel">Collectible Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="text-muted">Select a coordinator to view collectible details.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="collectiblesActionModal" tabindex="-1" aria-labelledby="collectiblesActionModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="collectiblesActionModalLabel">Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="text-muted">Select an action to view details here.</div>
                    </div>
                </div>
            </div>
        </div>

        <?php include_once 'footer.php'; ?>
    </div>
    <?php renderFooterScripts(); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalElement = document.getElementById('collectiblesModal');
            const modalTitle = document.getElementById('collectiblesModalLabel');
            const modalBody = modalElement ? modalElement.querySelector('.modal-body') : null;
            const actionModalElement = document.getElementById('collectiblesActionModal');
            const actionModalTitle = document.getElementById('collectiblesActionModalLabel');
            const actionModalBody = actionModalElement ? actionModalElement.querySelector('.modal-body') : null;

            if (!modalElement || !modalTitle || !modalBody || !actionModalElement || !actionModalTitle || !actionModalBody || typeof bootstrap === 'undefined') {
                return;
            }

            const primaryModal = new bootstrap.Modal(modalElement);
            const secondaryModal = new bootstrap.Modal(actionModalElement);
            let shouldRestorePrimaryModal = false;

            function isInternalLink(url) {
                if (!url || url.startsWith('#') || url.startsWith('javascript:') || url.startsWith('mailto:') || url.startsWith('tel:')) {
                    return false;
                }

                const resolvedUrl = new URL(url, window.location.href);
                return resolvedUrl.origin === window.location.origin;
            }

            function extractModalPayload(html, fallbackTitle) {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const appMain = doc.querySelector('.app-main');
                const appContentHeader = doc.querySelector('.app-content-header');
                const appContent = doc.querySelector('.app-content');
                const heading = doc.querySelector('.app-content-header h3, .app-content h3, title');
                let contentHtml = html;

                if (appMain) {
                    const wrapper = document.createElement('div');

                    if (appContentHeader) {
                        wrapper.innerHTML += appContentHeader.outerHTML;
                    }

                    if (appContent) {
                        wrapper.innerHTML += appContent.outerHTML;
                    } else {
                        wrapper.innerHTML = appMain.innerHTML;
                    }

                    contentHtml = wrapper.innerHTML;
                }

                return {
                    title: heading ? heading.textContent.trim() : fallbackTitle,
                    html: contentHtml
                };
            }

            async function loadModalContent(targetModalBody, targetModalTitle, url, fallbackTitle) {
                targetModalTitle.textContent = fallbackTitle;
                targetModalBody.innerHTML = '<div class="py-4 text-center text-muted">Loading...</div>';

                const response = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) {
                    throw new Error('Failed to load modal content.');
                }

                const payload = extractModalPayload(await response.text(), fallbackTitle);
                targetModalTitle.textContent = payload.title || fallbackTitle;
                targetModalBody.innerHTML = payload.html;
                OnwardAdmin.initAllTables();
            }

            async function openSecondaryModal(url, fallbackTitle) {
                shouldRestorePrimaryModal = modalElement.classList.contains('show');

                if (shouldRestorePrimaryModal) {
                    primaryModal.hide();
                }

                secondaryModal.show();

                try {
                    await loadModalContent(actionModalBody, actionModalTitle, url, fallbackTitle);
                } catch (error) {
                    actionModalBody.innerHTML = '<div class="alert alert-danger mb-0" role="alert">Unable to load this page right now.</div>';
                }
            }

            function resolveTriggerUrl(trigger) {
                if (trigger.tagName === 'A') {
                    return trigger.getAttribute('href');
                }

                if (trigger.hasAttribute('data-modal-url')) {
                    return trigger.getAttribute('data-modal-url');
                }

                if (trigger.hasAttribute('formaction')) {
                    return trigger.getAttribute('formaction');
                }

                const form = trigger.closest('form');
                return form ? form.getAttribute('action') : null;
            }

            function resolveTriggerTitle(trigger) {
                const label = (trigger.textContent || '').trim();
                return label !== '' ? label : 'Details';
            }

            function attachModalNavigation(sourceElement, mode) {
                sourceElement.addEventListener('click', function (event) {
                    const trigger = event.target.closest('a, button');

                    if (!trigger || !sourceElement.contains(trigger)) {
                        return;
                    }

                    if (trigger.tagName === 'A' && (trigger.target === '_blank' || trigger.hasAttribute('download'))) {
                        return;
                    }

                    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                        return;
                    }

                    const targetUrl = resolveTriggerUrl(trigger);

                    if (!isInternalLink(targetUrl)) {
                        return;
                    }

                    event.preventDefault();
                    const fallbackTitle = resolveTriggerTitle(trigger);

                    if (mode === 'secondary') {
                        loadModalContent(actionModalBody, actionModalTitle, targetUrl, fallbackTitle).catch(function () {
                            actionModalBody.innerHTML = '<div class="alert alert-danger mb-0" role="alert">Unable to load this page right now.</div>';
                        });
                        return;
                    }

                    openSecondaryModal(targetUrl, fallbackTitle);
                });
            }

            actionModalElement.addEventListener('hidden.bs.modal', function () {
                if (shouldRestorePrimaryModal) {
                    primaryModal.show();
                }

                shouldRestorePrimaryModal = false;
            });

            attachModalNavigation(modalBody, 'primary');
            attachModalNavigation(actionModalBody, 'secondary');

            document.querySelectorAll('.js-view-collectibles').forEach((button) => {
                button.addEventListener('click', async function () {
                    const collectiblesUrl = button.getAttribute('data-collectibles-url');
                    const employeeName = button.getAttribute('data-employee-name') || 'Coordinator';

                    try {
                        primaryModal.show();
                        await loadModalContent(modalBody, modalTitle, collectiblesUrl, employeeName + '\'s Collectibles');
                    } catch (error) {
                        modalBody.innerHTML = '<div class="alert alert-danger mb-0" role="alert">Unable to load the collectibles list right now.</div>';
                    }
                });
            });
        });
    </script>
</body>
</html>
