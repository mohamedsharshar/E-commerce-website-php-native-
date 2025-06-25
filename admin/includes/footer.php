<!-- Footer & JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(function(){
    var sidebar = $('#sidebar');
    var backdrop = $('#sidebarBackdrop');
    $('#sidebarToggle').on('click', function(){
        sidebar.toggleClass('show');
        sidebar.toggleClass('hide');
        backdrop.toggle();
    });
    backdrop.on('click', function(){
        sidebar.removeClass('show').addClass('hide');
        backdrop.hide();
    });
    $(window).on('resize', function(){
        if($(window).width() >= 992){
            sidebar.removeClass('hide').removeClass('show');
            backdrop.hide();
        } else {
            sidebar.addClass('hide');
        }
    });
});
</script>
</body>
</html> 