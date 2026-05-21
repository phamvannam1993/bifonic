

var offset = 0
getListChampoin()
async function overview() {
   $(".loader-all").show()
   var type = 'ALL'
   var url = 'https://b2c-api-cdn.deeplol.gg/match/matches?puu_id='+puuid+'&platform_id='+code+'&offset='+offset+'&count=20&queue_type='+type+'&champion_id=0&only_list=1&last_updated_at=0'
   try {
      const res = await fetch(url);
      const data = await res.json();
      var datas = [];
      if(data.match_id_list) {
        var match_id_list = data.match_id_list
        for(var i = 0; i < match_id_list.length;i++) {
            var dataItem = await getDetailApi(match_id_list[i].match_id, code);
            dataItem.gameId = match_id_list[i].match_id
            datas[i] = dataItem;
        }
        genData(datas)
      }
    } catch (err) {
      console.error('Lỗi khi tải sơ đồ:', err);
    }
   // $.ajax(url, {
   //     success: function(res) {
   //       var data = res.match_id_list
   //       if(data.length == 0) {
   //          callApi();
   //       } else {
   //          genData(res)
   //       }
   //     },
   //     error: function() {
   //       $('#notification-bar').text('An error occurred');
   //     }
   // });
}

async function getDetailApi(match_id, platform_id) {
   try {
      var url = "https://b2c-api-cdn.deeplol.gg/match/match-cached?match_id="+match_id+"&platform_id="+platform_id
      const res = await fetch(url);
      const data = await res.json();
      return data;
    } catch (err) {
      console.error('Lỗi khi tải sơ đồ:', err);
    }
}

var sign = ""
var timeDbRes = ""
var skip = 0
function callApi() {
   var url = '/api/get-matches-v2?uuid='+uuidNew+'&region='+code+'&count=20&skip='+offset;
   if(sign) {
      url = '/api/get-matches-v2?uuid='+uuidNew+'&region='+code+'&count=20&skip='+skip+'&sign='+sign+'&timeDbRes='+timeDbRes;
   }
   $.ajax(url, {
       success: function(res) {
         var data = Jres
         sign = data.signSkip
         skip = data.skip
         timeDbRes = data.timeDbRes
         genDataV2(data)
       },
       error: function() {
           $('#notification-bar').text('An error occurred');
       }
   });
}

function genDataV2(data) {
   $(".loader-more").hide()
   var listOverview = []
   var champoins = []
   var htmlDetail = ''
   $(".more_game").show()
   $(".more_game span").show()
   var gameList = []
   var matches = data.matches
   for(var idx = 0; idx < matches.length; idx++) { 
      if(matches[idx].participant["puuid"] == uuidNew) { 
         gameList.push(matches[idx].participant["win"])
      }
   }
   var kills = 0
   var deaths = 0
   var assists = 0
   for(var i = 0; i < matches.length; i++) {
      var participant = matches[i].participant
      kills = kills + participant.kills
      deaths = deaths + participant.deaths
      assists = assists + participant.assists
      htmlDetail += boxDetailV2(matches[i], uuidNew)
      var remainingPlayers = matches[i].remainingPlayers
      for(var k = 0 ; k < remainingPlayers.length; k++) {
         var check = checkExist(remainingPlayers[k]["riotIdGameName"], listOverview)
         if(gameList[i] != remainingPlayers[k]["win"]) {
            continue
         }
         if(check) {
            for(h = 0; h < listOverview.length; h++) {
               if(listOverview[h]["riot_id_name"] == remainingPlayers[k]["riotIdGameName"]) {
                  if(remainingPlayers[k]["win"]) {
                     listOverview[h]["numberWin"] = listOverview[h]["numberWin"] + 1
                  } else {
                     listOverview[h]["numberLosses"] = listOverview[h]["numberLosses"] + 1
                  }
                  listOverview[h]["kills"] = kills
                  listOverview[h]["deaths"] = deaths
                  listOverview[h]["assists"] = assists
               } 
            }
         } else {
            overview = {
               riot_id_name:participants_list[k]["riot_id_name"],
               numberWin:0,
               numberLosses:0,
               profileIcon:remainingPlayers[k]["profileIcon"],
               kills:kills,
               deaths:deaths,
               assists:assists,
               puu_id:remainingPlayers[k]["puuid"],
            }
            if(participants_list[k]["is_win"]) {
               overview["numberWin"] = 1
               overview["numberLosses"] = 0
            } else {
               overview["numberWin"] = 0
               overview["numberLosses"] = 1
            }
            listOverview.push(overview)
         }
         if(remainingPlayers[k]["puuid"] == uuidNew) {
            var checkChampoin = checkChampionIDV2(remainingPlayers[k]["championName"], champoins);
            
            if(checkChampoin) {
               for(v = 0; v < champoins.length; v++) {
                  if(champoins[v]["championName"] == remainingPlayers[k]["championName"]) {
                     if(participants_list[k]["is_win"]) {
                        champoins[v]["numberWin"] = champoins[v]["numberWin"] + 1
                     } else {
                        champoins[v]["numberLosses"] = champoins[v]["numberLosses"] + 1
                     }
                     champoins[v]["kills"] = kills
                     champoins[v]["deaths"] = deaths
                     champoins[v]["assists"] = assists
                  } 
               }
            } else {
               champoin = {
                  championID:0,
                  championName:remainingPlayers[k]["championName"],
                  numberWin:0,
                  numberLosses:0,
                  kills:kills,
                  deaths:deaths,
                  assists:assists,
               }
               if(participants_list[k]["is_win"]) {
                  champoin["numberWin"] = 1
               } else {
                  champoin["numberLosses"] = 1
               }
               champoins.push(champoin)
            }
         }
      }
   }
   $(".show-all").append(htmlDetail)
   genHtmlOverview(listOverview)
   boxChampion([], listOverview, uuidNew, matches)
   $(".loader-all").hide()
}

$(".more_game").click(function() {
   $(".more_game span").hide()
   $(".loader-more").show()
   if(sign != "") {
      callApi()
   } else {
      offset = offset + 1
      var type = 'ALL'
      var url = '/api/get-matches?puu_id='+puuid+'&type='+type+'&platform_id='+code+'&count=20&offset='+offset;
      $.ajax(url, {
          success: function(res) {
            genData(res)
          },
          error: function() {
              $('#notification-bar').text('An error occurred');
          }
      });
   }
})

function genData(res) {

   $(".loader-more").hide()
   var data = res
   var listOverview = []
   var champoins = []
   var htmlDetail = ''
   if(data.length == 0) {
      return
   }
   $(".more_game").show()
   $(".more_game span").show()
   var gameList = []
   for(var idx = 0; idx < data.length; idx++) { 
      var participantsList = data[idx].participants_list
      for(var kdx =0 ; kdx < participantsList.length; kdx++) { 
         if(participantsList[kdx]["puu_id"] == puuid) { 
            gameList.push(participantsList[kdx]["is_win"])
         }
      }
   }
   for(var i = 0; i < data.length; i++) {
      var participants_list = data[i].participants_list
      htmlDetail += boxDetail(data[i], puuid)
      for(var k =0 ; k < participants_list.length; k++) {
      var check = checkExist(participants_list[k]["riot_id_name"], listOverview)
      if(gameList[i] != participants_list[k]["is_win"]) {
         continue
      }
      if(check) {
            for(h = 0; h < listOverview.length; h++) {
               if(listOverview[h]["riot_id_name"] == participants_list[k]["riot_id_name"]) {
                  if(participants_list[k]["is_win"]) {
                        listOverview[h]["numberWin"] = listOverview[h]["numberWin"] + 1
                  } else {
                        listOverview[h]["numberLosses"] = listOverview[h]["numberLosses"] + 1
                  }
                  listOverview[h]["kills"] = listOverview[h]["kills"] + participants_list[k]['final_stat_dict']["kills"]
                  listOverview[h]["deaths"] = listOverview[h]["deaths"] + participants_list[k]['final_stat_dict']["deaths"]
                  listOverview[h]["assists"] = listOverview[h]["assists"] + participants_list[k]['final_stat_dict']["assists"]
               } 
            }
         } else {
            overview = {
            riot_id_name:participants_list[k]["riot_id_name"],
            numberWin:0,
            numberLosses:0,
            profileIcon:participants_list[k]["profile_icon"],
            kills:participants_list[k]['final_stat_dict']["kills"],
            deaths:participants_list[k]['final_stat_dict']["deaths"],
            assists:participants_list[k]['final_stat_dict']["assists"],
            puu_id:participants_list[k]["puu_id"],
            }
            if(participants_list[k]["is_win"]) {
            overview["numberWin"] = 1
            overview["numberLosses"] = 0
            } else {
            overview["numberWin"] = 0
            overview["numberLosses"] = 1
            }
            listOverview.push(overview)
         }
         if(participants_list[k]["puu_id"] == puuid) {
            var checkChampoin = checkChampionID(participants_list[k]["champion_id"], champoins);
            if(checkChampoin) {
               for(v = 0; v < champoins.length; v++) {
                  if(champoins[v]["championID"] == participants_list[k]["champion_id"]) {
                     if(participants_list[k]["is_win"]) {
                        champoins[v]["numberWin"] = champoins[v]["numberWin"] + 1
                     } else {
                        champoins[v]["numberLosses"] = champoins[v]["numberLosses"] + 1
                     }
                     champoins[v]["kills"] =  champoins[v]["kills"] + participants_list[k]['final_stat_dict']["kills"]
                     champoins[v]["deaths"] =  champoins[v]["deaths"] + participants_list[k]['final_stat_dict']["deaths"]
                     champoins[v]["assists"] =  champoins[v]["assists"] + participants_list[k]['final_stat_dict']["assists"]
                  } 
               }
            } else {
               champoin = {
                  championID:participants_list[k]["champion_id"],
                  numberWin:0,
                  numberLosses:0,
                  kills:participants_list[k]['final_stat_dict']["kills"],
                  deaths:participants_list[k]['final_stat_dict']["deaths"],
                  assists:participants_list[k]['final_stat_dict']["assists"],
               }
               if(participants_list[k]["is_win"]) {
                  champoin["numberWin"] = 1
               } else {
                  champoin["numberLosses"] = 1
               }
               champoins.push(champoin)
            }
         }
      }
   }
   $(".show-all").append(htmlDetail)
   genHtmlOverview(listOverview)
   boxChampion(champoins, listOverview, puuid, data)
   $(".loader-all").hide()
}

$("body").on("click", ".item-queue", function() {
   var queueText = $(this).find('span').text();
   var queue = $(this).attr('data-id');
   var url = '/api/riot/v3/matches/preview-list/'+code+'/v5/'+puuID+'?count=20&skip=0&filter={"queueId":'+queue+'}';
   $(".select-queue").hide()
   $('.default-select__single-value').text(queueText)
   $(".loader-all").show()
   $(".show-all").html("")
   $(".loader-show-data").show()
   $(".show-data").html("")
   $('.box1').html("")
   $('.box-champoin').html("")
   overviewNew(url)
})

$("body").on("click", ".champ-item", function() {
   var champId = $(this).attr('data-id');
   var champName = $(this).attr('data-name');
   var url = '/api/riot/v3/matches/preview-list/'+code+'/v5/'+puuID+'?count=20&skip=0&filter={"championId":'+champId+'}';
   $(".box-all-champ").hide()
   $(".loader-all").show()
   $(".show-all").html("")
   $(".loader-show-data").show()
   $(".show-data").html("")
   $('.box1').html("")
   $('.box-champoin').html("")
   var listChamp = localStorage.getItem("list_champ");
   if(listChamp) {
      var listChampArr = JSON.parse(listChamp)
      var check =  checkExistChamp(champId, listChampArr)
      if(!check) {
         listChampArr.push({
            champId:champId,
            championName:champName,
         })
         localStorage.setItem("list_champ", JSON.stringify(listChampArr));
         showChampoinpPlayed()
      }
   } else {
      var listChampArr = [
         {
            champId:champId,
            championName:champName,
         }
      ]
      localStorage.setItem("list_champ", JSON.stringify(listChampArr));
      showChampoinpPlayed()
   }
   overviewNew(url)
})

$("body").on("click", ".default-select__single-value, .default-select__indicators", function() { 
   $(".select-queue").toggle()
})

$(".multi-search-label").click(function() {
   $(".box-all-champ").show()
})

$("body").click(function (e) {
   if ($(e.target).parents(".multi-search").length === 0) {
      $(".box-all-champ").hide()
   } 
});
$("body").click(function (e) {
   if ($(e.target).parents(".show-all-queue").length === 0) {
      $(".select-queue").hide()
   } 
});

$("body").on("click", '.show-box-role', function() {
   $(".box-role").toggleClass("hide")
})

function checkExist(item, items) {
    if(items.length > 0) {
        for(var indx = 0; indx < items.length; indx++) {
            if(items[indx].riot_id_name == item) {
                return true;
            }
        }
    }
    return false;
}

function genHtmlOverview(data){
    html = ''
    if(data.length > 0) {
        for(var index = 0; index < data.length ; index++) {
            if(index <= 10) {
                var percent = 0
                if(data[index].numberWin > 0) {
                    percent = Math.round(data[index].numberWin*100/(data[index].numberWin+data[index].numberLosses))
                }
               html += `
                <div class="grid grid-cols-[48%_14%_21%_19%] px-[18px] max-sm:px-[12px] py-[6px] items-center border-t-[1px] border-purple-500 text-lavender-50 text-[11px] font-medium leading-[13px]">
                   <div class="flex items-center">
                      <div class="mr-[6px] w-[24px] h-[24px] rounded-[2px] bg-purple-100"><img src="https://deeplol-ddragon-cdn.deeplol.gg/cdn/`+version+`/img/profileicon/`+data[index].profileIcon+`.png?w=2048&q=75&version=`+version+`" class="w-full h-full rounded-[2px]"></div>
                      <div class="max-w-[86px] truncate group-hover/player:text-white">`+data[index].riot_id_name+`</div>
                   </div>
                   <div class="text-center">`+(data[index].numberWin+data[index].numberLosses)+`</div>
                   <div class="text-center">`+data[index].numberWin+` - `+data[index].numberLosses+`</div>
                   <div class="text-center">`+percent+`%</div>
                </div>
            `
            }
        }
    } 
    $(".show-data").html(html)
    $(".loader-show-data").hide()
}

 function boxChampion(champions, listOverview, puuid, data) { 
   var boxKDA = []
   for(var i = 0 ; i < listOverview.length; i++) {
      if(listOverview[i].puu_id == puuid) {
         boxKDA = listOverview[i]
      }
   }
   var percentSum = Math.round(boxKDA.numberWin*100/(boxKDA.numberWin+boxKDA.numberLosses)).toFixed(2)
   var kills = (boxKDA.kills / data.length).toFixed(2)
   var deaths = (boxKDA.deaths / data.length).toFixed(2)
   var assists = (boxKDA.assists / data.length).toFixed(2)
   var kda =  ((boxKDA.kills + boxKDA.assists) /(boxKDA.deaths)).toFixed(2)
   var  htmlChamp = `<div class="flex items-center gap-[16px] mr-[18px]">
        <div class="flex flex-col justify-center w-[80px] whitespace-nowrap">
           <div class="mb-[4px] font-semibold text-[14px] leading-[17px]">`+percentSum+`% WR</div>
           <span class="font-normal text-[11px] leading-[13px] text-lavender-50">20 trận gần đây</span>
        </div>
        <div class="flex flex-col justify-center items-center whitespace-nowrap">
           <div class="mb-[2px] font-semibold text-[14px] leading-[17px]">`+kda+` KDA</div>
           <div class="font-normal text-[11px] leading-[13px] text-lavender-50">`+kills+`<span class="text-lavender-300"> / </span>`+deaths+`<span class="text-lavender-300"> / </span>`+assists+`</div>
        </div>
     </div>`
       htmlChamp += `<div class="flex-1 grid gap-[14px] grid-cols-[repeat(auto-fill,116px)] grid-rows-[33px_33px] max-h-[33px] max-xs:flex-wrap max-xs:basis-full overflow-hidden">`
       for(var i = 0; i < champions.length; i++) {
         if(i < 3) {
            var champItem = getChampBy(champions[i].championID)
            var textClass = 'gray-okay-tier'
            var textClass2 = 'okay-tier'
            if(i == 1) {
               textClass = 'volxd-tier'
               textClass2 = 'great-tier'
            }
            var percent = (champions[i].numberWin*100/(champions[i].numberWin+champions[i].numberLosses)).toFixed(0)
            var kda = ((champions[i].kills + champions[i].assists) /(champions[i].deaths)).toFixed(0)

         htmlChamp += `<div class="flex items-center text-[11px]">
         <div class="flex-none mr-[6px] w-[33px] h-[33px] rounded-[3px] overflow-hidden max-xs:w-[28px] max-xs:h-[28px]">
            <img src="https://deeplol-ddragon-cdn.deeplol.gg/cdn/`+version+`/img/champion/`+champItem.champion_name_en+`.png?w=64&h=64&f=webp">
         </div>
         <div class="flex flex-col whitespace-nowrap">
            <div class="mb-[2px]"><span class="font-semibold `+textClass2+`">`+percent+`%</span><span class="text-lavender-50"> (`+champions[i].numberWin+`W - `+champions[i].numberLosses+`L)</span></div>
            <div class="`+textClass+`">`+kda+` KDA</div>
         </div>
      </div>`
         }
       }
htmlChamp += ` </div>
     <div class="ml-[4px] media-query media-query_DESKTOP_SMALL__DESKTOP_LARGE">
        <div class="flex items-center justify-center w-[20px] h-[20px] rounded-[3px] hover:cursor-pointer hover:bg-purple-500 bg-purple-100 show-box-role">
           <svg fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 8 6" class="w-[8px] [&amp;>path]:fill-white rotate-180">
              <path d="M4 2.857L1.643 5.214.463 4.036 4 .5l3.536 3.536-1.18 1.178L4 2.857z" fill="#fff"></path>
           </svg>
        </div>
     </div>`
      //   htmlChamp += '</div>'
      genChart([boxKDA.numberWin, boxKDA.numberLosses])
      $('.box-champoin').html(htmlChamp)
        
 }

function checkChampionIDV2(championName, champions) {
    for(var k = 0; k < champions.length;k++) {
       if(championName == champions[k].championName) {
          return true
       }
    }
    return false
}

function checkChampionID(championID, champions) {
   for(var k = 0; k < champions.length;k++) {
      if(championID == champions[k].championID) {
         return true
      }
   }
   return false
}

function getListChampoin() {
   var url = 'https://b2c-api-cdn.deeplol.gg/common/champion-info';
   $.ajax(url, {
      success: function(res) { 
         localStorage.setItem("champoins", JSON.stringify(res))
      }
   })
}

function getChampBy(championId) {
   var champ = localStorage.getItem("champoins")
   var champArr = JSON.parse(champ)
   var champs = champArr.champions
   for(var i = 0; i < champs.length; i++) {
      if(champs[i].champion_id == championId) {
         return champs[i]
      }
   }
   return ""
}
