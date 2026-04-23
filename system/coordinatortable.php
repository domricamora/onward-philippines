<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

$currentUser = Auth::requireLogin(3.0);
$employeeRepository = new EmployeeRepository($conn);
$coordinators = $employeeRepository->listEmployees(null, 4, false);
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
                            <h3 class="mb-0">Coordinator List</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Coordinator List</li>
                            </ol>
                        </div>
                    </div>

                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-6 page-card">
                                <div class="card-header">
                                    <h3 class="card-title">Onward Philippines Coordinators</h3>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered" data-page-size="50" data-title="Coordinator List">
                                        <thead>
                                            <tr>
                                                <th data-sort-index="0">#</th>
                                                <th data-sort-index="1">Name</th>
                                                <th data-sort-index="2">Cellphone</th>
                                                <th data-sort-index="3">Address</th>
                                                <th data-sort-index="4">Company ID No.</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($coordinators as $coordinator) { ?>
                                                <tr class="align-middle">
                                                    <td><?php echo (int) $coordinator['employeeId']; ?></td>
                                                    <td><?php echo htmlspecialchars((string) $coordinator['fullName']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $coordinator['phoneNumber']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $coordinator['address']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $coordinator['currentId']); ?></td>
                                                    <td>
                                                        <?php if ((float) $currentUser['userLevel'] <= 3.0) { ?>
                                                            <a class="btn btn-primary btn-sm" href="employeedetail.php?employeeId=<?php echo (int) $coordinator['employeeId']; ?>&return=coordinators">View</a>
                                                            <a class="btn btn-warning btn-sm" href="employeeedit.php?employeeId=<?php echo (int) $coordinator['employeeId']; ?>&return=coordinators">Edit</a>
                                                            <?php if ((float) $currentUser['userLevel'] === 1.0) { ?>
                                                                <a class="btn btn-danger btn-sm" href="employeedelete.php?employeeId=<?php echo (int) $coordinator['employeeId']; ?>">Delete</a>
                                                            <?php } ?>
                                                            <button
                                                                type="button"
                                                                class="btn btn-success btn-sm js-view-members"
                                                                data-employee-id="<?php echo (int) $coordinator['employeeId']; ?>"
                                                                data-employee-name="<?php echo htmlspecialchars((string) $coordinator['fullName']); ?>"
                                                                data-members-url="memberlist.php?employeeId=<?php echo (int) $coordinator['employeeId']; ?>&return=coordinators&modal=1"
                                                            >
                                                                View Members
                                                            </button>
                                                        <?php } else { ?>
                                                            <em>You are not authorized.</em>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="card-footer clearfix">
                                    <a class="btn btn-success" href="index.php">Back</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <div class="modal fade" id="membersModal" tabindex="-1" aria-labelledby="membersModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="membersModalLabel">Members</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="text-muted">Select a coordinator to view members.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="memberActionModal" tabindex="-1" aria-labelledby="memberActionModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="memberActionModalLabel">Member Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="text-muted">Select a member action to view details here.</div>
                    </div>
                </div>
            </div>
        </div>

        <?php include_once 'footer.php'; ?>
    </div>
    <?php renderFooterScripts(); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalElement = document.getElementById('membersModal');
            const modalTitle = document.getElementById('membersModalLabel');
            const modalBody = modalElement ? modalElement.querySelector('.modal-body') : null;
            const actionModalElement = document.getElementById('memberActionModal');
            const actionModalTitle = document.getElementById('memberActionModalLabel');
            const actionModalBody = actionModalElement ? actionModalElement.querySelector('.modal-body') : null;

            if (!modalElement || !modalTitle || !modalBody || !actionModalElement || !actionModalTitle || !actionModalBody || typeof bootstrap === 'undefined') {
                return;
            }

            const membersModal = new bootstrap.Modal(modalElement);
            const actionModal = new bootstrap.Modal(actionModalElement);
            let shouldRestoreMembersModal = false;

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

            async function openActionModal(url, fallbackTitle) {
                shouldRestoreMembersModal = modalElement.classList.contains('show');

                if (shouldRestoreMembersModal) {
                    membersModal.hide();
                }

                actionModal.show();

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
                return label !== '' ? label : 'Member Details';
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

                    openActionModal(targetUrl, fallbackTitle);
                });
            }

            actionModalElement.addEventListener('hidden.bs.modal', function () {
                if (shouldRestoreMembersModal) {
                    membersModal.show();
                }

                shouldRestoreMembersModal = false;
            });

            attachModalNavigation(modalBody, 'primary');
            attachModalNavigation(actionModalBody, 'secondary');

            document.querySelectorAll('.js-view-members').forEach((button) => {
                button.addEventListener('click', async function () {
                    const membersUrl = button.getAttribute('data-members-url');
                    const employeeName = button.getAttribute('data-employee-name') || 'Coordinator';

                    try {
                        membersModal.show();
                        await loadModalContent(modalBody, modalTitle, membersUrl, employeeName + '\'s Members');
                    } catch (error) {
                        modalBody.innerHTML = '<div class="alert alert-danger mb-0" role="alert">Unable to load the members list right now.</div>';
                    }
                });
            });
        });
    </script>
</body>
</html>
