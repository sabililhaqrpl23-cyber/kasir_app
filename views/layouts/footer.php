        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Aktifkan sidebar menu sesuai halaman
    $(document).ready(function() {
        var currentUrl = window.location.pathname;
        $('.sidebar .nav-link').each(function() {
            if (currentUrl.indexOf($(this).attr('href')) !== -1) {
                $(this).addClass('active');
            }
        });
    });
</script>
</body>
</html>