</div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var currentUrl = window.location.href;
        var menuItems = document.querySelectorAll('#iq-sidebar-toggle a');

        menuItems.forEach(function(item) {
            if (item.href === currentUrl) {
                var parentLi = item.closest('li.prent');
                if (parentLi) {
                    var submenu = parentLi.querySelector('.iq-submenu');
                    if (submenu) {
                        parentLi.classList.add('active', 'menu-open');
                        submenu.style.display = 'block';
                    } else {
                        parentLi.classList.add('active');
                    }
                }
            }
        });
        const alertsSuccess = document.querySelectorAll('.alert-success');
        setTimeout(() => {
            alertsSuccess.forEach(alert => {
                alert.remove();
            });
        }, 10000);
        const alertsError = document.querySelectorAll('.alert-danger');
        setTimeout(() => {
            alertsError.forEach(alert => {
                alert.remove();
            });
        }, 10000);

    });
</script>
<script src="assets/js/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.copy.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/jquery.appear.js"></script>
<script src="assets/js/countdown.min.js"></script>
<script src="assets/js/waypoints.min.js"></script>
<script src="assets/js/jquery.counterup.min.js"></script>
<script src="assets/js/wow.min.js"></script>
<script src="assets/js/apexcharts.js"></script>
<script src="assets/js/swiper-bundle.min.js"></script>
<script src="assets/js/select2.min.js"></script>
<script src="assets/js/owl.carousel.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/smooth-scrollbar.js"></script>
<script src="assets/js/lottie.js"></script>
<script src="assets/js/core.js"></script>
<script src="assets/js/maps.js"></script>
<script src="assets/js/worldLow.js"></script>
<script src="assets/js/animated.js"></script>
<script src="assets/js/kelly.js"></script>
<script src="assets/js/chart-custom.js"></script>
<script src="assets/js/custom.js"></script>
</body>



</html>