<!-- AdminLTE Scripts -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>
<!--begin::Third Party Plugin(OverlayScrollbars)-->
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"
    integrity="sha256-dghWARbRe2eLlIJ56wNB+b760ywulqK3DzZYEpsg2fQ=" crossorigin="anonymous"></script>
<!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
<!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
    integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous">
    </script>
<!--end::Required Plugin(Bootstrap 5)--><!--begin::OverlayScrollbars Configure-->
<script>
    const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
    const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
    };
    document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        if (sidebarWrapper && typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== 'undefined') {
            OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                scrollbars: {
                    theme: Default.scrollbarTheme,
                    autoHide: Default.scrollbarAutoHide,
                    clickScroll: Default.scrollbarClickScroll,
                },
            });
        }
    });
</script>
<!--end::OverlayScrollbars Configure-->
<!-- OPTIONAL SCRIPTS -->
<!-- sortablejs -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"
    integrity="sha256-ipiJrswvAR4VAx/th+6zWsdeYmVae0iJuiR+6OqHJHQ=" crossorigin="anonymous"></script>
<!-- sortablejs -->
<script>
    const connectedSortables = document.querySelectorAll('.connectedSortable');
    connectedSortables.forEach((connectedSortable) => {
        let sortable = new Sortable(connectedSortable, {
            group: 'shared',
            handle: '.card-header',
        });
    });

    const cardHeaders = document.querySelectorAll('.connectedSortable .card-header');
    cardHeaders.forEach((cardHeader) => {
        cardHeader.style.cursor = 'move';
    });
</script>
<!-- apexcharts -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
    integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8=" crossorigin="anonymous"></script>
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if (session('success'))
    <script>
        Swal.fire({
            title: "Success",
            text: "{{ session('success') }}",
            icon: "success"
        });
    </script>
@endif
@if (session('error'))
    <script>
        Swal.fire({
            title: "Error",
            text: "{{ session('error') }}",
            icon: "error"
        });
    </script>
@endif
<script>
    function updatePendingTransactions() {
        $.ajax({
            url: "{{ route('pending-transactions-count') }}",
            type: "GET",
            success: function (data) {
                // let pendingCount = data.pendingTransactions;
                @if(Auth::user() && Auth::user()->role === 'admin')
                    let pendingCount = 0;
                    let expiringCount = 0;
                @else
                    let pendingCount = data.pendingTransactions;
                    let expiringCount = data.expiringTransactions;
                @endif
                
                let total = pendingCount + expiringCount;

                let totalBadge = $(".nav-badge-transactions");

                if (total > 0) {
                    totalBadge.addClass("text-bg-danger");
                    totalBadge.text(total).fadeIn();
                } else {
                    totalBadge.removeClass("text-bg-danger");
                    totalBadge.text("").fadeOut();
                }

                let pendingBadge = $(".nav-badge-pending");
                if (pendingCount > 0) {
                    pendingBadge.addClass("text-bg-danger");
                    pendingBadge.text(pendingCount).fadeIn();
                } else {
                    pendingBadge.removeClass("text-bg-danger");
                    pendingBadge.text("").fadeOut();
                }

                let expiringBadge = $(".nav-badge-expiring");
                if (expiringCount > 0) {
                    expiringBadge.addClass("text-bg-danger");
                    expiringBadge.text(expiringCount).fadeIn();
                } else {
                    expiringBadge.removeClass("text-bg-danger");
                    expiringBadge.text("").fadeOut();
                }
            },
            error: function () {
                console.error("Failed to fetch pending transactions.");
            }
        });
    }

    updatePendingTransactions();
    setInterval(updatePendingTransactions, 5000); 
</script>


<script>
    document.addEventListener("DOMContentLoaded", function () {
        const excludedPages = ["/reports"];

        if (!excludedPages.includes(window.location.pathname)) {
            document.querySelectorAll("form").forEach(form => {
                form.addEventListener("submit", function () {
                    const submitButton = this.querySelector("button[type='submit']");
                    if (submitButton) {
                        submitButton.disabled = true;
                    }
                });
            });
        }

        const userRole = @json(Auth::check() ? Auth::user()->role : null);

        if (userRole == 'admin' && !excludedPages.includes(window.location.pathname)) {
            document.querySelectorAll("button[type='submit']").forEach(button => {
                button.disabled = true;
                button.style.display = 'none';
            })
            document.querySelectorAll(".submitButton").forEach(anchor => {
                anchor.disabled = true;
                anchor.style.display = 'none';
            })
            document.querySelectorAll(".form-control:not(#officeFilter)").forEach(element => {
                element.disabled = true;
            })
        }
    });
</script>