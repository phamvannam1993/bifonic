
function showRank(cusId) {
    url = 'https://b2c-api-cdn.deeplol.gg/summoner/summoner-realtime?platform_id='+code+'&puu_id='+cusId+'&summoner_id=';
    $.ajax(url, {
        success: function(res) {
            var data = res
            var data = data.season_tier_info_dict
            var url = '/assets/rank-unranked.png'
            var textRank = 'UNRANKED NA'  
            var textLP = 'UNRANKED NA'   
            var textWL = '0W - 0L'    
            var textWR = '0% Tỉ lệ thắng'    
            rankSolo(url, textRank, textLP, textWL, textWR)
            rankFlex(url, textRank, textLP, textWL, textWR)       
            
            if(data["ranked_flex_sr"]) {
                var ranked_flex_sr = data["ranked_flex_sr"];
                textRank = convertText(ranked_flex_sr.tier)
                textLP = ranked_flex_sr.league_points+' LP'   
                textWL = ranked_flex_sr.wins+'W - '+ranked_flex_sr.losses+'L'   
                percent = Math.round(ranked_flex_sr.wins*100/(ranked_flex_sr.wins+ranked_flex_sr.losses))
                textWR = percent+'% Tỉ lệ thắng'    
                url = iconRank = 'https://www.deeplol.gg/images/Emblem_'+ranked_flex_sr.tier+'.png'
                if(ranked_flex_sr.tier) {
                    rankFlex(url, textRank, textLP, textWL, textWR)
                }
            }
            if(data["ranked_solo_5x5"]) {
                var ranked_solo_5x5 = data["ranked_solo_5x5"];
                textRank = convertText(ranked_solo_5x5.tier)
                textLP = ranked_solo_5x5.league_points+' LP'   
                textWL = ranked_solo_5x5.wins+'W - '+ranked_solo_5x5.losses+'L'   
                percent = Math.round(ranked_solo_5x5.wins*100/(ranked_solo_5x5.wins+ranked_solo_5x5.losses))
                textWR = percent+'% Tỉ lệ thắng'    
                url = iconRank = 'https://www.deeplol.gg/images/Emblem_'+ranked_solo_5x5.tier+'.png'
                if(ranked_solo_5x5.tier) {
                    rankSolo(url, textRank, textLP, textWL, textWR)
                }
            }  
        },
        error: function() {
            $('#notification-bar').text('An error occurred');
        }
    });
}

function rankSolo(url, textRank, textLP, textWL, textWR) {
    var html = '<img alt="champion" loading="lazy" width="80" height="80" decoding="async" data-nimg="1" class="object-cover w-30 h-30 rounded-none border-none max-w-25" src="'+url+'" style="color: transparent;" referrerpolicy="no-referrer">'
                html += '<div>'
                html += '<span class="leading-340 block text-xl font-semibold text-blue-340 text-rank">'+textRank+'</span>'   
                html += '<span class="text-base font-medium leading-6 text-slash dark:text-gray-30 text-lp">'+textLP+'</span>'   
                html += '<div class="mt-2 flex items-center gap-3 text-sm text-slash dark:text-gray-40">'   
                html += '<span class="block text-right text-sm font-medium leading-5 text-gray-60 dark:text-gray-40 text-wl">'+textWL+'</span>'   
                html += '<span class="text-sm font-medium leading-6 text-gray-60 dark:text-gray-40 text-wr">'+textWR+'</span>'   
                html += '</div>'  
                html += '</div>'   
    $(".show-rank").html(html)
}

function rankFlex(url,textRank, textLP, textWL, textWR) {
    var html = '<img alt="champion" loading="lazy" width="80" height="80" decoding="async" data-nimg="1" class="object-cover w-30 h-30 rounded-none border-none max-w-25" src="'+url+'" style="color: transparent;" referrerpolicy="no-referrer">'
        html += '<div>'
        html += '<span class="leading-340 block text-xl font-semibold text-blue-340 text-rank">'+textRank+'</span>'   
        html += '<span class="text-base font-medium leading-6 text-slash dark:text-gray-30 text-lp">'+textLP+'</span>'   
        html += '<div class="mt-2 flex items-center gap-3 text-sm text-slash dark:text-gray-40">'   
        html += '<span class="block text-right text-sm font-medium leading-5 text-gray-60 dark:text-gray-40 text-wl">'+textWL+'</span>'   
        html += '<span class="text-sm font-medium leading-6 text-gray-60 dark:text-gray-40 text-wr">'+textWR+'</span>'   
        html += '</div>'  
        html += '</div>'  
    $(".show-flex").html(html)
}

function convertText(tierEn) {
    var tierVi =  {
        "CHALLENGER": "Thách đấu",
        "GRANDMASTER": "Đại cao thủ",
        "MASTER": "Cao thủ",
        "DIAMOND": "Kim cương",
        "EMERALD": "Lục Bảo",
        "PLATINUM": "Bạch kim",
        "GOLD": "Vàng",
        "SILVER": "Bạc",
        "BRONZE": "Đồng",
        "IRON": "Sắt",
        "UNRANKED": "UNRANKED"
    }
    return tierVi[tierEn]
}