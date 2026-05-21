$(".icon-back").click(function() {
    $(".modal").hide()
    $(".modal-backdrop").hide()
})
var isTab = true
$(".modal").hide()
// getGiftCode()
// function getGiftCode() {
//     var apiUrl = "/api/gift-randon-gift"
//     $.ajax(apiUrl, {
//         success: function(res) {
//             var data = JSON.parse(res)
//             if(data.success) {
//                 $(".box-link .link a").text(data.data.link)
//                 $(".box-link .link a").attr("href", data.data.link)
//                 $("#modal-1").show()
//                 $(".modal-backdrop").show()
//             }
//         }
//    })
// }
getUserGiftCode()
$(".btnShowRaward").click(function() {
    $("#modal-5").show()
    $(".modal-backdrop").show()
})
// $(".modal-1 .box-submit").click(function() {
//     $(".modal").hide()
//     $("#modal-2").show()
// })
// $(".btnReceiveGift").click(function() {
//     $("#modal-1").show()
//     $(".modal-backdrop").show()
// })
var dayInt = 0
function getUserGiftCode() {
    var apiUrl = "/api/user-gift/list"
    $.ajax(apiUrl, {
        success: function(res) {
            var data = JSON.parse(res)
            if(data.success) {
                var settingRP =  data.setting_rp
                var is_confirm = data.is_confirm
                var day_max = JSON.parse(data.day_max)
                var end = data.day_end
                var textEnd = data.day_max
                if(textEnd < 10) {
                    textEnd = "0"+textEnd
                }
                $(".text-day-left").text(textEnd)
                var data = data.data
                var boxLeft = ''
                var boxRight = ''
                var dataLefts = [
                    {
                        day:3,
                        total:0
                    },
                    {
                        day:7,
                        total:0
                    },
                    {
                        day:12,
                        total:0
                    },
                    {
                        day:17,
                        total:0
                    },
                    {
                        day:25,
                        total:0
                    },
                    {
                        day:30,
                        total:0
                    },
                ]
               
                for(var i = 0; i < data.length; i++) {
                   for(var j = 0; j < dataLefts.length; j++) {
                        if(dataLefts[j].day >= data[i].day_int) {
                            dataLefts[j].total = dataLefts[j].total + JSON.parse(data[i].rp)
                        }
                   }
                }
                for(var k = 0; k < dataLefts.length; k++) {
                    boxLeft += `
                        <div class="item-day">
                            <img src="/images/icon_rp/path.png" class="light" style="z-index:1">
                            <img src="/images/icon_rp/icon_item_day.png" style="z-index:9;position: relative;">
                            <p class="text-number">`+dataLefts[k].day+`</p>
                            <p class="text-rp">`+dataLefts[k].total+` RP</p>
                        </div> 
                    `
                }
                for(var idx = 0; idx < settingRP.length; idx++) {
                    var day = 0
                    var color = ""
                    var active = "blue"
                    if(!settingRP[idx]['is_day'] && JSON.parse(settingRP[idx]['day_int']) < JSON.parse(end)) {
                        if(settingRP[idx]['day_int'] ==  day_max + 1 && !is_confirm) {
                            day = settingRP[idx]['day_int']
                            active = "active"
                        } else {
                            active = "red"
                        }
                        boxRight += `
                            <div class="item `+active+`" data-day="`+day+`">
                                <img src="/images/icon_rp/icon_rp1.png" class="icon-rp1">
                                <img src="/images/icon_rp/icon_rp2.png" class="icon-rp2">
                                <p class="text-number color-red">`+settingRP[idx].day_int+`</p>
                                <p class="text-rp color-red">`+settingRP[idx].rp+` RP</p>
                            </div>
                        `
                    } else {
                        var iconTick = "hidden"
                        if(settingRP[idx]['day_int'] == day_max + 1 && !settingRP[idx]['is_day']  && !is_confirm) {
                            active = "active"
                            dayInt = settingRP[idx]['day_int']
                            day = settingRP[idx]['day_int']
                        }
                        if(settingRP[idx]['is_day']) {
                            iconTick = ""
                        } else if(settingRP[idx].rp < 7){
                            color = "color-yellow"
                            active = "yellow"
                        }
                        if(settingRP[idx]['day_int'] ==  day_max + 1 && !is_confirm) {
                            day = settingRP[idx]['day_int']
                            active = "active"
                        } 
                        boxRight += `
                            <div class="item `+active+`" data-day="`+day+`">
                                <img src="/images/icon_rp/icon_rp1.png" class="icon-rp1">
                                <img src="/images/icon_rp/icon_rp2.png" class="icon-rp2">
                                <img src="/images/icon_rp/icon_tick.png" class="icon-tick `+iconTick+`">
                                <p class="text-number `+color+`">`+settingRP[idx].day_int+`</p>
                                <p class="text-rp `+color+`">`+settingRP[idx].rp+` RP</p>
                            </div>
                        `
                    }
                }
                $('.show-item-day').html(boxLeft)
                $('.modal-5 .content-right').html(boxRight)
            }
        }
   })
}
var timeWaiting = 0;
var interval = ""
$("body").on("click", ".modal-5 .item", function() {
    if(timeWaiting > 0) {
        alert("Bạn đang trong quá trình điểm danh. Vui lòng chờ.")
        return false
    }
    dayInt = $(this).attr("data-day")
    if(dayInt <= 0) {
        return
    }
    $("#modal-confirm").show()
    $(".modal-5").hide()
})

$(".modal-confirm .btn-confirm").click(function() {
    timeWaiting = 30
    $(".show-time").text(timeWaiting)
    $("#modal-result").show()
    $("#modal-result .btn").hide()
    $("#modal-result .btn-1").show()
    $("#modal-result .text-body").hide()
    $("#modal-result .text-1").show()
    $("#modal-confirm").hide()
    interval = setInterval(function () {
        if(isTab) {
            if(timeWaiting > 0) {
                timeWaiting = timeWaiting - 1
                $(".show-time").text(timeWaiting)
            } else {
                clearInterval(interval)
                updateRP()
            }
        }
    }, 1000);
})

$(".modal-confirm .btn-close").click(function() {
    clearInterval(interval)
    timeWaiting = 0
    $(".modal-confirm").hide()
    $(".modal-5").show()
})

function updateRP() {
    var apiUrl = "/api/update-rp?day="+dayInt
    $.ajax(apiUrl, {
        success: function(res) {
            var data = JSON.parse(res)
            if(data.success) { 
                $(".modal-5 .item.active").removeClass("active")
                $(".modal-5").hide();
                $("#modal-result .text-2").text(data.message)
                $("#modal-result .text-body").hide()
                $("#modal-result .btn").hide()
                $("#modal-result .text-2").show()
                $("#modal-result .btn-2").show()
                $(".limit_username").text("+ "+data.rp_user+" RP");
                getUserGiftCode()
            } else {
            }
        }
   })
}

$("#modal-result .btn-2").click(function() {
    $("#modal-result .text-body").hide()
    $("#modal-result .modal-footer .btn").hide()
    $("#modal-result .text-3").show()
    $("#modal-result .modal-footer .btn-3").show()
})

$("#modal-result .btn-3").click(function() { 
    $("#modal-result").hide()
    $(".modal-backdrop").hide()
})

$(".modal-3 .box-submit, .modal-2 .box-submit").click(function() {
    var code = $(this).closest(".modal-mission").find(".box-code input").val();
    if(code.trim() == "") {
        alert("Vui lòng nhập mã nhận quà")
        $(this).closest(".modal-mission").find(".box-code input").focus();
        return
    }
    var apiUrl = "/api/confirm-code?code="+code
    $.ajax(apiUrl, {
        success: function(res) {
            var data = JSON.parse(res)
            if(data.success) {
                $(".modal").hide()
                $(".modal-4 .p-text").text(data.message)
                $(".modal-4").show()
            } else {
                $(".modal").hide()
                $(".modal-3").show()
                $(".modal-3 .text-error").text(data.message)
            }
        }
   })
})
$(".btnWithDraw").click(function() {
    $("#modal-withdraw").show()
    $(".modal-backdrop").show()
})
$("html").mouseenter(function(){
    isTab = true
});
$("html").mouseleave(function(){
    isTab = false
});
// if(Cookies.get('close_modal4') == 1){
// 	$('.modal-confirm').hide();$('.modal-backdrop').hide();
// }else{
// 	$('.modal-confirm').show();$('.modal-backdrop').show();
// }