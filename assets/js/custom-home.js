jQuery(document).ready(function() {
  var $stickyMenu = jQuery('#SymbolTextGenerator');
  
  var hboxnik = jQuery("#boxGenerator").height();
  var stickyNavTop = jQuery("#boxGenerator").offset().top + hboxnik;
  jQuery("#boxGenerator").height(hboxnik);
      
  var isAnimating = false;

  jQuery(".btnGenerator").click(function(){
      if(isAnimating) {
          return;
      }
      isAnimating = true;
      jQuery('html, body').stop(true, true).animate({
          scrollTop: jQuery("#some_random_variants").offset().top
      }, 2000, function() {
          isAnimating = false;
      });
  });

  $('#clickMoveCursor').click(function() {
    var inputElement = document.getElementById('text_letters');
    var inputOffset = jQuery(inputElement).offset().top;

    jQuery('html, body').animate({
      scrollTop: inputOffset
    }, 1000, function() {
      inputElement.focus();
      inputElement.classList.add('blinking');
    });
  });

});
