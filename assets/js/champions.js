$('.HomePageTab').click(function () {
	if (!$(this).hasClass('active')) {
		$('.active').removeClass('active');
		$(this).addClass('active');
		var id = $(this).data('id');
		$('.tab' + id).addClass('active');
	}
});
function show_team(e, type) {
	if (type == 1) {
		$(e).find('.team-expanded').show();
		$(e).attr('onclick', 'show_team(this,0)');
	} else {
		$(e).find('.team-expanded').hide();
		$(e).attr('onclick', 'show_team(this,1)');
	}
}$('.this_champ').each(function(){
	if($(this).data('role')==1){
		$(this).css('display','table-row');
	}else{
		$(this).css('display','none');
	}
})
$('.role-option').click(function () {
	if (!$(this).hasClass('active')) {
		$('.active').removeClass('active');
		var role = $(this).data('role');
		if(role == 0){
			$('.this_champ').css('display','table-row');
		}else{
			$('.this_champ').each(function(){
				if($(this).data('role')==role){
					$(this).css('display','table-row');
				}else{
					$(this).css('display','none');
				}
			})
		}
		$(this).addClass('active');
	}
})
$('.p_load').click(function(){
	$('.this_champ:nth-last-child(n+29)').show();
	$(this).hide();
})
var isExpanded = false;
$('.btn_load').click(function () {
    console.log(isExpanded); if (isExpanded) {
        $('.box_content').css('max-height', '180px');
        $(this).text('Xem thêm');
        $('.fade').show();
    } else {
        $('.box_content').css('max-height', 'unset');
        $(this).text('Thu gọn');
        $('.fade').hide();
    }
    isExpanded = !isExpanded;
});