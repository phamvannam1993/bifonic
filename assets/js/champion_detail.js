$('.TeamBuilderFilter_classFilter__kQo4M').click(function () {
    $(this).addClass('TeamBuilderFilter_isShowOption__M2mSU');
    $('.TeamBuilderFilter_traitSelection__h2jmI').show();
})
$('.TeamBuilderFilter_traitOption__Wp0SB').click(function () {
    $('.TeamBuilderFilter_classFilter__kQo4M').html($(this).html() + `<svg viewBox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="m15 1.5-7 7-7-7" stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>`);

})
$(document).click(function (event) {
    $target = $(event.target);
    if (
        !$target.closest(".TeamBuilderFilter_isShowOption__M2mSU").length &&
        $(".TeamBuilderFilter_traitSelection__h2jmI").is(":visible")
    ) {
        $('.TeamBuilderFilter_isShowOption__M2mSU').removeClass('TeamBuilderFilter_isShowOption__M2mSU');
        $('.TeamBuilderFilter_traitSelection__h2jmI').hide();
    }
});
function get_clan(e, id, type) {
    if (type == 0) {
        var form_data = new FormData();
        form_data.append("id", id);
        $.ajax({
            url: "/get_clan",
            type: "POST",
            processData: false,
            contentType: false,
            dataType: "json",
            data: form_data,
            success: function (data) {
                if (data.status == 1) {
                    $(e).append(data.html)
                }
            },
            error: function () {
                alert("error");
            },
        });
        $(e).attr('onclick', 'get_clan(this, ' + id + ', 1)')
    } else if (type == 1) {
        $(e).find('.TraitsDetail_traitDetail__lBVdo').hide();
        $(e).attr('onclick', 'get_clan(this, ' + id + ', 2)')
    } else {
        $(e).find('.TraitsDetail_traitDetail__lBVdo').show();
        $(e).attr('onclick', 'get_clan(this, ' + id + ', 1)')
    }
}
function search_champ(e, id) {
    if (id == 0) {
        $('.ChampList_champWrapperWithoutDrag__VAqhf').show();
    } else {
        $('.ChampList_champWrapperWithoutDrag__VAqhf').hide();
        var form_data = new FormData();
        form_data.append("id", id);
        $.ajax({
            url: "/get_champ",
            type: "POST",
            processData: false,
            contentType: false,
            dataType: "json",
            data: form_data,
            success: function (data) {
                if (data.status == 1) {
                    data.arr.forEach(element => {
                        var this_champ = $('.ChampList_champWrapperWithoutDrag__VAqhf[data-id="' + element.id + '"]');
                        console.log('.ChampList_champWrapperWithoutDrag__VAqhf[data-id="' + element.id + '"]')
                        if (this_champ.length > 0) {
                            this_champ.show();
                        }
                    });
                }
            },
            error: function () {
                alert("error");
            },
        });
    }
}
$('.inp_search_champ').on('keyup', function () {
    var searchText = $(this).val().toLowerCase();
    $('.ChampList_champWrapperWithoutDrag__VAqhf').each(function () {
        var linkText = $(this).find('span').text().toLowerCase();
        if (linkText.indexOf(searchText) !== -1) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
});function show_team(e,type){
	if (type == 1) {
	  $(e).find('.team-expanded').show();
	  $(e).attr('onclick', 'show_team(this,0)');
	} else {
	  $(e).find('.team-expanded').hide();
	  $(e).attr('onclick', 'show_team(this,1)');
	}
  }