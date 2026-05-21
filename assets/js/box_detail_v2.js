function boxDetailV2(data, uuid) {
   var participant = data.participant
   var dataUser = {}
   dataUser.is_win = participant.win
   dataUser.queue_id = data.queueId
   dataUser.gameId = data.gameId
   dataUser.spell1 = "/assets/images/spells/"+data.spell1.image
   dataUser.spell2 = "/assets/images/spells/"+data.spell2.image
   uploadImage("/img/spells/latest/", data.spell1.image, "spells")
   uploadImage("/img/spells/latest/", data.spell2.image, "spells")

   var styles = participant.perks.styles
   dataUser.style1 = ""
   dataUser.style2 = ""
   for(var i = 0; i < styles.length; i++) {
      if(i == 0) {
         dataUser.style1 = "/assets/images/styles/"+styles[i].selections[0].perk+".png";
         uploadImage("/img/runes/", styles[i].selections[0].perk+".png", "styles")
      } else {
         dataUser.style2 = "/assets/images/styles/"+styles[i].selections[0].perk+".png";
         uploadImage("/img/runes/", styles[i].selections[0].perk+".png", "styles")
      }
   }
   var dataItems = []
   if(participant.item0 > 0) {
      dataItems.push("/assets/images/items/"+participant.item0+".png");
      uploadImage("/img/items/latest/", participant.item0+".png", "items")
   }
   if(participant.item1 > 0) {
      dataItems.push("/assets/images/items/"+participant.item1+".png");
      uploadImage("/img/items/latest/", participant.item1+".png", "items")
   }
   if(participant.item2 > 0) {
      dataItems.push("/assets/images/items/"+participant.item2+".png");
      uploadImage("/img/items/latest/", participant.item2+".png", "items")
   }
   if(participant.item3 > 0) {
      dataItems.push("/assets/images/items/"+participant.item3+".png");
      uploadImage("/img/items/latest/", participant.item3+".png", "items")
   }
   if(participant.item4 > 0) {
      dataItems.push("/assets/images/items/"+participant.item4+".png");
      uploadImage("/img/items/latest/", participant.item4+".png", "items")
   }
   if(participant.item5 > 0) {
      dataItems.push("/assets/images/items/"+participant.item5+".png");
      uploadImage("/img/items/latest/", participant.item5+".png", "items")
   }
   if(participant.item6 > 0) {
      dataItems.push("/assets/images/items/"+participant.item6+".png");
      uploadImage("/img/items/latest/", participant.item6+".png", "items")
   }

   dataUser.listItem = dataItems
   dataUser.classHistory =  dataUser.is_win ? "win" : "lose"
   dataUser.color =  dataUser.is_win ? "#3273FA" : "#FF4655"
   dataUser.text = dataUser.is_win ? "WIN" : "LOSS"
   dataUser.gameCreation =  data.gameCreation 
   dataUser.gameEnd = data.gameEnd/1000
   dataUser.game_duration = data.gameDuration
   dataUser.time = convertTimeStamp(dataUser.game_duration)
   dataUser.styleClass = 'bg-match-history-loss' 
   if(dataUser.is_win) { 
      dataUser.styleClass =  'bg-match-history-win' 
   }
   champItem = getChampBy(dataUser.champion_id)
   dataUser.championName = participant.championName
   participants_list = []
   var remainingPlayers = data.remainingPlayers
   for(var i = 0; i < remainingPlayers.length; i++) {
      participants_list.push({
         champion_id:0,
         champion_name:remainingPlayers[i].championName,
         riot_id_name:remainingPlayers[i].riotIdGameName
      })
   }
   dataUser.participants_list = participants_list
   dataUser.champLevel = participant.champLevel
   dataUser.kills = participant.kills
   dataUser.deaths = participant.deaths
   dataUser.champion_level = participant.champLevel
   dataUser.assists = participant.assists
   dataUser.cs = participant.totalMinionsKilled
  
   if(dataUser.deaths > 0) {
      dataUser.kda =  ((dataUser.kills + dataUser.assists) /(dataUser.deaths)).toFixed(2)
   } else {
      dataUser.kda = 0
   }
   var htmlDetail = showBox2(data, dataUser, uuid)
   return htmlDetail
 }

 function prettyDate(date) {
   var delta = Math.round((+ new Date() - date)/1000);
   var minute = 60,
      hour = minute * 60,
      day = hour * 24,
      week = day * 7;
      month = day * 30;
      year = month * 12;
   var fuzzy;

   if (delta < 30) {
      fuzzy = 'ngay lúc đó.';
   } else if (delta < minute) {
      fuzzy = delta + ' vài giây trước.';
   } else if (delta < 2 * minute) {
      fuzzy = '1 phút trước.'
   } else if (delta < hour) {
      fuzzy = Math.floor(delta / minute) + ' phút trước.';
   } else if (Math.floor(delta / hour) == 1) {
      fuzzy = '1 hour ago.'
   } else if (delta < day) {
      fuzzy = Math.floor(delta / hour) + ' giờ trước.';
   } else if (delta < day * 2) {
      fuzzy = 'yesterday';
   } else if (delta < week) {
      fuzzy = Math.floor(delta / day) + ' ngày trước.';
   } else if (delta < month) {
      fuzzy = Math.floor(delta / week) + ' tuần trước.';
   } else if (delta < year) {
      fuzzy = Math.floor(delta / month) + ' tháng trước.';
   } else {
      fuzzy = Math.floor(delta / year) + ' năm trước.';
   }
return fuzzy
}

function showBox2(data, dataUser, uuid) {
   data.gameCreation = dataUser.gameCreation
   data.gameId =  dataUser.gameId
   data.minute = dataUser.game_duration/60
   dataUser.minute = dataUser.game_duration/60
   data.styleClass = 'bg-match-history-loss' 
   if(dataUser.is_win) { 
      styleClass =  'bg-match-history-win' 
   }
   var htmlBox= `<div class="match-history_match-card">
   <div class="match-card-container match_`+dataUser.classHistory+`">`
      htmlBox += detailMobile(dataUser)
      htmlBox += detailDesktop(dataUser)
      htmlBox += `<div 
         class="expanded-match-card-container show-detail-`+dataUser.gameId+` hide box-show-detail"
         id="game_`+dataUser.gameId+`"
         data-game-id="`+dataUser.gameId+`">
      </div>`
      htmlBox += `</div>
   </div>`
   postGame2(dataUser)
   return htmlBox
}

function postGame2(dataUser) {
   var match_id = code+"_"+dataUser.gameId
   var url = '/api/get-detail-matches?match_id='+match_id+'&platform_id='+code;
   $.ajax(url, {
       success: function(res) {
         var data = JSON.parse(res)
         genBox2(dataUser, data)
       },
       error: function() {
           $('#notification-bar').text('An error occurred');
       }
   }); 
} 

function genBox2(dataUser, data) {
  var participants_list = data.participants_list
  var teamwins = []
  var teamLosses = []
  var totalMax = 0
  var isWin = false
  var minute =  ((dataUser.gameEnd - dataUser.gameCreation)/60)
  for(var i = 0; i < participants_list.length;i++) {
     var data = participants_list[i];
     var champItem = getChampBy(data.champion_id)
     data.championName = champItem.champion_name_en
   
     data.kills = data.lane_stat_dict.kills
    
     data.deaths = data.lane_stat_dict.deaths
     data.assists = data.lane_stat_dict.assists
     data.cs = data.lane_stat_dict.cs
     if(data.deaths > 0) {
        data.kda =  ((data.lane_stat_dict.kills + data.lane_stat_dict.assists) /(data.lane_stat_dict.deaths)).toFixed(2)
     } else {
        data.kda = 0
     }
     data.wards = data.final_stat_dict.vision_wards_bought
     data.champion_level = data.final_stat_dict.champion_level
     data.spell1 = getSpellBy(data.spell_id_dict.spell_1)
     data.spell2 = getSpellBy(data.spell_id_dict.spell_2)
     data.style1 = getStyleBy(data.rune_detail_dict.perk_primary_style)
     data.style2 = getStyleBy(data.rune_detail_dict.perk_sub_style)
     var Items = participants_list[i].final_item_dict;;
     var dataItems = []
     for(var it = 0; it < 7; it++) {
        if(Items['item_'+it]) {
           dataItems.push("https://deeplol-ddragon-cdn.deeplol.gg/cdn/14.22.1/img/item/"+Items['item_'+it]+".png?w=56&h=56&f=webp")
        }
     }
     data.listItem = dataItems
     if(data.is_win) {
        teamwins.push(data)
     } else {
        teamLosses.push(data)
     }
     if(totalMax < data.total_damage_dealt) {
        totalMax = data.total_damage_dealt;
     }
     if(data.puu_id == puuid) {
        isWin = data.is_win
     }
     data.minute = minute
  }
   var html = showDetail(teamwins, teamLosses, totalMax, isWin)
   $("#game_"+dataUser.gameId).html(html)
}