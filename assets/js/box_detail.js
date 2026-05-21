function boxDetail(data, uuid) {
   var match_basic_dict = data.match_basic_dict 
   var gameId = data.gameId
   var dataUser = {}
   var participants_list = data.participants_list

   for(var i = 0; i < participants_list.length;i++) {
      if(participants_list[i].puu_id == uuid) {
         dataUser = participants_list[i]
         var runeDetailDict = participants_list[i].rune_detail_dict
         dataUser.style1 = runeDetailDict.perk_primary_style
         dataUser.style2 = runeDetailDict.perk_sub_style
         dataUser.items = participants_list[i].final_item_dict
      }
   }
   dataUser.participants_list = participants_list
   dataUser.queue_id = data.match_basic_dict.queue_id
   dataUser.gameId = data.match_id
   dataUser.spell1 = getSpellBy(dataUser.spell_id_dict.spell_1)
   dataUser.spell2 = getSpellBy(dataUser.spell_id_dict.spell_2)
   dataUser.style1 = getStyleBy(dataUser.rune_detail_dict.perk_primary_style)
   dataUser.style2 = getStyleBy(dataUser.rune_detail_dict.perk_sub_style)
   var dataItems = []
   for(var it = 0; it < 7; it++) {
      if(dataUser.items['item_'+it]) {
         dataItems.push("https://deeplol-ddragon-cdn.deeplol.gg/cdn/14.22.1/img/item/"+dataUser.items['item_'+it]+".png?w=56&h=56&f=webp")
      }
   }
   dataUser.listItem = dataItems
   dataUser.classHistory =  dataUser.is_win ? "win" : "lose"
   dataUser.color =  dataUser.is_win ? "#3273FA" : "#FF4655"
   dataUser.text = dataUser.is_win ? "WIN" : "LOSS"
   dataUser.gameCreation =  match_basic_dict.creation_timestamp 
   dataUser.gameEnd = match_basic_dict.creation_timestamp + match_basic_dict.game_duration
   dataUser.game_duration = match_basic_dict.game_duration
   dataUser.time = convertTimeStamp(match_basic_dict.game_duration)
   dataUser.styleClass = 'bg-match-history-loss' 
   if(dataUser.is_win) { 
      dataUser.styleClass =  'bg-match-history-win' 
   }
   champItem = getChampBy(dataUser.champion_id)
   dataUser.championName = champItem.champion_name_en
   dataUser.champLevel = dataUser.champLevel
   dataUser.kills = dataUser.lane_stat_dict.kills
   dataUser.deaths = dataUser.lane_stat_dict.deaths
   dataUser.champion_level = dataUser.final_stat_dict.champion_level
   dataUser.assists = dataUser.lane_stat_dict.assists
   dataUser.cs = dataUser.lane_stat_dict.cs
   if(dataUser.lane_stat_dict.deaths > 0) {
      dataUser.kda =  ((dataUser.lane_stat_dict.kills + dataUser.lane_stat_dict.assists) /(dataUser.lane_stat_dict.deaths)).toFixed(2)
   } else {
      dataUser.kda = 0
   }
   dataUser.gameId = gameId
   var htmlDetail = showBox(data, dataUser, uuid)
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


function showBox(data, dataUser, uuid) {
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
         `+postGame(data, dataUser, uuid)+`
      </div>`;
      htmlBox += `</div>
   </div>`
return htmlBox
}

function postGame(matchs, dataUser, uuid) {
  var participants_list = matchs.participants_list;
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
     if(data.puu_id == uuid) {
        isWin = data.is_win
     }
     console.log(data)
     data.minute = minute
  }

   var html = showDetail(teamwins, teamLosses, totalMax, isWin)
    return html
} 

function convertGameMode(a) {
   const modes = {
      0: "Custom Game",
      400: "Draft Pick",
      420: "Ranked Solo",
      430: "Blind Pick",
      440: "Ranked Flex",
      450: "ARAM",
      490: "Quickplay",
      830: "Co-op vs AI (Intro)",
      840: "Co-op vs AI (Beginner)",
      850: "Co-op vs AI (Intermediate)",
      900: "ARURF",
      1400: "Ultimate Spellbook",
      1200: "Nexus Blitz",
      1300: "Nexus Blitz",
      1900: "Pick URF",
      2000: "Tutorial",
      2010: "Tutorial",
      2020: "Tutorial"
   };

   return modes[a] || "Unknown";
}

function listQueue() {
   var data = [
      {
         id:0,
         text:"Tất cả"
      },
      {
         id:440,
         text:"Linh Hoạt"
      },
      {
         id:430,
         text:"Đánh thường"
      },
      {
         id:450,
         text:"Aram"
      },
      {
         id:490,
         text:"Quick Play"
      },
   ]
   var html = ``
   for(var i = 0; i < data.length; i++) {
      html += `<div role="menuitemradio" aria-checked="false" class="relative item-queue cursor-default select-none text-sm outline-none transition-colors data-[disabled]:pointer-events-none data-[disabled]:opacity-50 focus:bg-accent focus:text-accent-foreground mx-0 flex items-center justify-between rounded-none px-5 py-3 hover:bg-gray-40" data-state="unchecked" tabindex="-1" data-orientation="vertical" data-id="`+data[i].id+`"><span class="text-sm font-medium text-gray-50">`+data[i].text+`</span></div>`
   }
   $('.select-queue div').html(html)
}
listQueue()
showChampoinpPlayed()
function showChampoinpPlayed() {
   var listChamp = localStorage.getItem("list_champ");
   var html = ''
   if(listChamp) {
      var listChampArr = JSON.parse(listChamp)
      for(var i = 0; i < listChampArr.length; i++) {
         html += `<div class="flex cursor-pointer items-center gap-2 border-b py-2 pl-2 dark:border-slash champ-item" data-id="`+listChampArr[i].championId+`" data-name="`+listChampArr[i].championName+`"><img alt="champion" loading="lazy" width="40" height="40" decoding="async" data-nimg="1" class="object-cover rounded-full border border-purple-primary h-5.5 w-5.5" src="/img/square-champions/14.20.1/`+ listChampArr[i].championName+`.png?w=100&amp;q=75" style="color: transparent;"><span class="text-sm font-medium leading-5 text-gray-90 dark:text-gray-50">`+ listChampArr[i].championName+`</span></div>`
      }
   }
   $(".show-all-champoin-played").html(html)
}

function checkExistChamp(champId, champs) {
   for(var i = 0; i < champs.length; i++) {
      if(champId == champs[i].champId) {
         return true
      }
   }
   return false
}


function getSpellBy(id) {
   var summoners = JSON.parse(localStorage.getItem("summoners"))
   var data = summoners.data
   var url = ""
   Object.entries(data).forEach(entry => {
      const [key, value] = entry;
      if(parseInt(value.key) == id) {
         url = "https://deeplol-ddragon-cdn.deeplol.gg/cdn/14.22.1/img/spell/"+key+".png?w=56&h=56&f=webp";
      }
   })
   return url
}

function getStyleBy(id) {
   var runes = JSON.parse(localStorage.getItem("runes"))
   var url = ""
   Object.entries(runes).forEach(entry => {
      const [key, value] = entry;
      if(parseInt(value.id) == id) {
         url = "https://deeplol-ddragon-cdn.deeplol.gg/cdn/img/"+value.icon+"?w=56&h=56&f=webp";
      }
   })
   return url
}


function convertTimeStamp(time) {
   var text = ""
   if(time > 60*60) {
      var hour = Math.floor(time/(60*60))
      if(hour > 9) {
         text = text + hour+":"
      } else {
         text = text + "0"+hour+":"
      }
      time = time - hour*60*60
   }
   if(time > 60) {
   
      var minute = Math.floor(time/60)
      if(minute > 9) {
         text = text + minute+":"
      } else {
         text = text + "0"+minute+":"
      }
      time = time - minute*60

   }
  
   if(time > 9) {
      text = text + time
   } else {
      text = text + "0"+time
   }
   return text
}

function uploadImage(url, name, folder) {
   var apiUrl = "/api/upload-image?url="+url+"&name="+name+"&folder="+folder
   $.ajax(apiUrl, {
       success: function(res) {
       }
  })
}