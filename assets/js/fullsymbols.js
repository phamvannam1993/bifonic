function boxFullSymbol(element,sid){
    //if ($("div#" + sid).length === 0){
        $('<div id="'+sid+'">').remove();
        $("#boxFullSymbol").html('<div id="loader"></div>');
        setTimeout(function(){
          $.getJSON( "/assets/json/fullsymbols.json?v=25102024", function( data ) {
              var $select = $('<div id="'+sid+'">');
              $(element).html($select);
              $.each(data, function(i, optgroups) {
                $.each(optgroups, function(groupName, options) {
                    var $optgroup = $("<div>", {html: "<span class=\"btn btn-success h3 d-block\">" + groupName + "</span>","level": i});
                    $optgroup.appendTo($select);

                    $.each(options, function(j, option) {
                        var $option = $("<span>", {html: option.name, "data-clipboard-text": option.id, "class": "cs"});
                        $optgroup.append($option);
                        // class="cs" data-clipboard-text="☓"
                    });
                });
              });
          });
        }, 1500);
    //}
}

$('#fullSymbolModal').on('show.bs.modal', function (e) {
  boxFullSymbol("#boxFullSymbol","fullsymbollist");
  var clipboardFullSymbol = new Clipboard(".cs",{
      container: document.getElementById('fullSymbolModal')
  });
  clipboardFullSymbol.on("success", function(e) {showAsCopied(e.trigger);});
});
////////////////////////////////////////////////
if (window.history && window.history.pushState) {
  $('#fullSymbolModal').on('show.bs.modal', function (e) {
      window.history.pushState('forward', null, '#boxsymbols');
  });

  $(window).on('popstate', function () {
      $('#fullSymbolModal').modal('hide');
  });
}