    $(document).ready(function() {
        initGeneratorSymbols();
        ////////////////////////////
        $(".symbolBox").on("click",function(e){
          e.preventDefault();
          var putid = $(this).closest(".input-group").find("input.form-control").attr("id");
          var puttext = $(this).closest(".input-group").find("input.form-control").attr("placeholder");
          $('#symbolTextModal').modal('show');
          $("#symbolTextModal").attr("data-putid",putid);
          $("#symbolTextModal").find(".modal-title").text(puttext);
          buildSelectBoxSymbol("#boxSymbol","symboltext");
        });
        ////////////////////////////////////////////////
        if (window.history && window.history.pushState) {
          $('#symbolTextModal').on('show.bs.modal', function (e) {
              window.history.pushState('forward', null, '#symbols');
          });

          $(window).on('popstate', function () {
              $('#symbolTextModal').modal('hide');
          });
        }
    });

    function buildSelectBoxSymbol(element,sid){
        if ($("div#" + sid).length === 0){
            $.getJSON( "/assets/json/textsymbols.json?v=25102024", function( data ) {
                var $select = $('<div id="'+sid+'">');
                $(element).html($select);
                $.each(data, function(i, optgroups) {
                  $.each(optgroups, function(groupName, options) {
                      var $optgroup = $("<div>", {html: "<span class=\"btn btn-success d-block\">" + groupName + "</span>","level": i,"class":"dbox box-"+i+""});
                      $optgroup.appendTo($select);

                      $.each(options, function(j, option) {
                          var $option = $("<div>", {html: option.name, "data-value": option.id, "class": "one_generated_variant"});
                          $optgroup.append($option);
                      });
                  });
                });
            });
        }
        $(document).on("click","#boxSymbol div.one_generated_variant", function(event){
            event.preventDefault();
            var putid = $("#symbolTextModal").attr("data-putid");
            var symboltext = $(this).attr("data-value");
            $("#"+putid).val(symboltext);
            $('#symbolTextModal').modal('hide');
        });
    }