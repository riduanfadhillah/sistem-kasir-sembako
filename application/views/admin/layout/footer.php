    </main>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Sidebar Toggle Script -->
    <script>
        const sidebarToggle = document.getElementById('sidebarToggle');
        const adminSidebar = document.getElementById('adminSidebar');
        const adminMain = document.getElementById('adminMain');

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function() {
                adminSidebar.classList.toggle('show');
                adminMain.classList.toggle('shifted');
            });
        }

        // Close sidebar if user clicks outside of it on mobile
        document.addEventListener('click', function(event) {
            const isClickInsideSidebar = adminSidebar ? adminSidebar.contains(event.target) : false;
            const isClickInsideToggle = sidebarToggle ? sidebarToggle.contains(event.target) : false;

            if (!isClickInsideSidebar && !isClickInsideToggle && window.innerWidth < 992) {
                if(adminSidebar) adminSidebar.classList.remove('show');
                if(adminMain) adminMain.classList.remove('shifted');
            }
        });
    </script>

    <!-- Bell Notifikasi Stok Menipis Script -->
    <script>
        (function() {
            const bellBtn     = document.getElementById('notifBellBtn');
            const dropdown    = document.getElementById('notifDropdown');
            const bellWrapper = document.getElementById('notifBellWrapper');

            if (!bellBtn || !dropdown) return;

            bellBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdown.classList.toggle('show');
            });

            // Tutup dropdown kalau klik di luar
            document.addEventListener('click', function(e) {
                if (bellWrapper && !bellWrapper.contains(e.target)) {
                    dropdown.classList.remove('show');
                }
            });

            // Escape key tutup dropdown
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    dropdown.classList.remove('show');
                }
            });
        })();
    </script>
</body>
</html>
