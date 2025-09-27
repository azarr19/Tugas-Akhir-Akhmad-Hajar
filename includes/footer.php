</main>
<footer class="text-center mt-5">
  <p>&copy; <?= date("Y") ?> Absensi QR-Code</p>
</footer>
<script src="/assets/vendor/jquery/jquery.min.js"></script>
<script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/main.js"></script>

<!-- Vendor JS Files -->
<script src="/assets/vendor/jquery/jquery.min.js"></script>
<script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/assets/vendor/jquery.easing/jquery.easing.min.js"></script>
<script src="/assets/vendor/php-email-form/validate.js"></script>
<script src="/assets/vendor/jquery-sticky/jquery.sticky.js"></script>
<script src="/assets/vendor/venobox/venobox.min.js"></script>
<script src="/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
<script src="/assets/vendor/owl.carousel/owl.carousel.min.js"></script>
<script src="/assets/vendor/aos/aos.js"></script>

<!-- Template Main JS File -->
<script src="/assets/js/main.js"></script>

<!-- JS Kamera -->
<script src="/assets/js/jquery-1.10.2.js"></script>
<script type="text/javascript" src="/assets/js/qrcodelib.js"></script>
<script type="text/javascript" src="/assets/js/webcodecamjquery.js"></script>
<script type="text/javascript">
  var arg = {
    resultFunction: function(result) {
      var redirect = 'absensi.php';
      $.redirectPost(redirect, {
        scancode: result.code
      });
    }
  };

  var decoder = $("canvas").WebCodeCamJQuery(arg).data().plugin_WebCodeCamJQuery;
  decoder.buildSelectMenu("select");
  decoder.play();
  $('select').on('change', function() {
    decoder.stop().play();
  });

  // jquery extend function
  $.extend({
    redirectPost: function(location, args) {
      var form = '';
      $.each(args, function(key, value) {
        form += '<input type="hidden" name="' + key + '" value="' + value + '">';
      });
      $('<form action="' + location + '" method="POST">' + form + '</form>').appendTo('body').submit();
    }
  });
</script>
</body>

</html>