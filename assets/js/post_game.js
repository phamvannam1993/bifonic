$(document)
  .off("click.matchDetail", ".js-toggle-match-detail")
  .on("click.matchDetail", ".js-toggle-match-detail", function (e) {
    e.preventDefault();
    e.stopPropagation();

    const $button = $(this);
    const gameId = String($button.attr("data-id") || "");

    if (!gameId) {
      return;
    }

    const $card = $button.closest(".match-history_match-card");

    if (!$card.length) {
      return;
    }

    const $detailBox = $card.find('.box-show-detail[data-game-id="' + gameId + '"]');

    if (!$detailBox.length) {
      return;
    }

    const isOpening = $detailBox.hasClass("hide");

    $(".match-history_match-card")
      .not($card)
      .find(".box-show-detail")
      .addClass("hide");

    $(".match-history_match-card")
      .not($card)
      .find(".expand-match-icon")
      .removeClass("is-expanded");

    if (isOpening) {
      $detailBox.removeClass("hide");
      $card.find(".expand-match-icon").addClass("is-expanded");
    } else {
      $detailBox.addClass("hide");
      $card.find(".expand-match-icon").removeClass("is-expanded");
    }
});

function postgame(info, id) {
  var participants = info.participants
  var teamwins = []
  var teamLosses = []
  var totalMax = 0
  var isWin = false
  var minute = (info.gameEndTimestamp - info.gameCreation) / 6000
  for(var i = 0; i < participants.length; i++) {
     var data = participants[i];
     if(data.deaths > 0) {
        data.kda =  ((data.kills + data.assists) /(data.deaths)).toFixed(2)
     } else {
        data.kda = 0
     }
     data.wards = data.wardsPlaced+`/`+data.wardsKilled
     spell1 = convertSpell(data.summoner1Id)
     data.spell1 = spell1.image
     spell2 = convertSpell(data.summoner2Id)
     data.spell2 = spell2.image
     data.listItem = [data.item0, data.item1, data.item2, data.item3, data.item4, data.item5, data.item6]
     data.style1 = ""
     data.style2 = ""
     var styles = data.perks.styles;
     for(var key = 0; key < styles.length; key++) {
        if(key == 0) {
           data.style1 = styles[key].selections[0].perk
        } else if(key == 1) {
           data.style2 = styles[key].selections[1].perk
        }
     }
     if(data.win) {
        teamwins.push(data)
     } else {
        teamLosses.push(data)
     }
     if(totalMax < data.totalDamageDealtToChampions) {
        totalMax = data.totalDamageDealtToChampions;
     }
     if(sumId == data.summonerId) {
        isWin = data.win
     }
     data.minute = minute
  }
   html = showDetail(teamwins, teamLosses, totalMax, isWin)
   $(".show-detail-"+id).html(html)
   showRankDetail(info)
   return
}


function getItem(data, info) {
  var kills = data.kills
  var deaths = data.deaths
  var assists = data.assists
  var gameCreation = info.gameCreation
  var gameEndTimestamp = info.gameEndTimestamp
  var minute = (gameEndTimestamp - gameCreation) / 6000
  var kda =  ((data.kills + data.assists) /(data.deaths)).toFixed(2)
  var legendaryItemUsed = data.challenges.legendaryItemUsed
  var spell1 = "SummonerFlash.png";
  if(typeof data.spell1 != 'undefined' && data.spell1 != null) {
     spell1 = data.spell1.image
  }
  var spell2 = "Summoner_UltBookPlaceholder.png";
  if(typeof data.spell2 != 'undefined' && data.spell2 != null) {
     spell2 = data.spell2.image
  }
  style1 = ""
  style2 = ""
  var styles = data.perks.styles;
  for(var key = 0; key < styles.length; key++) {
     if(key == 0) {
        style1 = styles[key].selections[0].perk
     } else if(key == 1) {
        style2 = styles[key].selections[1].perk
     }
  }
  var htmlItem = `<div class="flex items-center justify-between gap-4 px-2 py-1 hover:bg-light/5 xl:gap-6">
   <div class="flex basis-2/3 flex-wrap gap-2">
      <div class="flex flex-shrink-0 flex-wrap items-center gap-1 md:w-full md:gap-2 lg:w-auto">
         <div class="relative">
            <img alt="champion" loading="lazy" width="40" height="40" decoding="async" data-nimg="1" class="object-cover w-10 h-10 rounded-full border border-purple-primary"  src="/img/square-champions/laste/`+data.championName+`.png?w=100&q=75" style="color: transparent;" referrerpolicy="no-referrer">
            <div class="absolute bottom-[-8px] left-[-6px] flex h-5 w-5 items-center justify-center rounded-full border border-solid border-purple-primary bg-black md:bottom-0  md:left-0 "><span class="text-xs font-medium leading-4 text-light">`+data.champLevel+`</span></div>
         </div>
         <div class="grid grid-cols-2 gap-1">`
         htmlItem += `<img alt="champion" loading="lazy" width="40" height="40" decoding="async" data-nimg="1" class="h-6 w-6" sizes="(max-width: 768px) 11vw, 3vw" src="/img/spells/14.19.1/`+spell1+`?w=2048&q=75" style="color: transparent;"  referrerpolicy="no-referrer">`
         htmlItem += `<img alt="champion" loading="lazy" width="40" height="40" decoding="async" data-nimg="1" class="h-6 w-6" sizes="(max-width: 768px) 11vw, 3vw" src="/img/spells/14.19.1/`+spell2+`?w=2048&q=75" style="color: transparent;"  referrerpolicy="no-referrer">`
        if(style1 != "") {
           htmlItem += `<img alt="champion" loading="lazy" width="40" height="40" decoding="async" data-nimg="1" class="h-6 w-6" sizes="(max-width: 768px) 11vw, 3vw" src="`+style1+`.png?w=2048&q=75" style="color: transparent;" referrerpolicy="no-referrer">`
        }
        if(style2 != "") {
           htmlItem += `<img alt="champion" loading="lazy" width="40" height="40" decoding="async" data-nimg="1" class="h-6 w-6" sizes="(max-width: 768px) 11vw, 3vw" src="`+style2+`.png?w=2048&q=75" style="color: transparent;" referrerpolicy="no-referrer">`
        }
       
        htmlItem += `</div>
         <div class="flex w-29.5 flex-col showRank-`+data.summonerId+`" >
           
         </div>
      </div>`
      htmlItem += `<div class="grid grid-cols-10 md:grid-cols-4">`
      for(var i = 0; i < legendaryItemUsed.length;i++) {
           htmlItem += `<img alt="champion" loading="lazy" width="40" height="40" decoding="async" data-nimg="1" class="object-cover h-6 w-6 rounded-none border-none" sizes="(max-width: 768px) 11vw, 3vw" src="/img/items/laste/`+legendaryItemUsed[i]+`.png?w=2048&q=75" style="color: transparent;" referrerpolicy="no-referrer">`
      }
     
      htmlItem += `</div>
   </div>
   <div class="flex basis-1/2 flex-wrap">
      <div class="flex gap-3">
         <div class="flex flex-wrap justify-end gap-x-2 gap-y-1 xl:gap-5">
            <div class="text-center">
               <p class="text-xs font-medium leading-5 tracking-[0.5rem] text-gray-90 dark:text-light md:tracking-widest">`+kills+`/`+deaths+`/`+assists+`</p>
               <p class="text-xs"><span class="mr-1 text-blue-primary-light">`+kda+`</span><span class="text-tab-default">KDA</span></p>
            </div>
            <div>
               <p class="text-xs font-medium leading-5 text-gray-90 dark:text-light">`+data.totalMinionsKilled+` CS</p>
               <p class="text-xs text-tab-default">`+(data.totalMinionsKilled/minute).toFixed(2)+`/m</p>
            </div>
         </div>
         <div class="flex flex-wrap justify-end gap-2 md:justify-normal xl:gap-5">
            <div data-state="closed">
               <p class="flex items-center justify-center text-xs font-medium leading-5 text-gray-90 dark:text-light">14 <img alt="lane" loading="lazy" width="136" height="136" decoding="async" data-nimg="1" class="h-3 w-3 rounded-none ml-1"  src="/_next/static/media/utility.385bf308.png?w=512&q=75" style="color: transparent;" referrerpolicy="no-referrer"></p>
               <p class="text-xs text-tab-default">`+data.wardsPlaced+` / `+data.wardsKilled+`</p>
            </div>
            <div class="flex gap-2">
               <div>
                  <div data-state="closed">
                     <div class="flex w-12 flex-col items-end gap-1 md:items-stretch">
                        <p class="text-sm font-medium leading-5 text-gray-90 dark:text-light">`+(data.totalDamageDealtToChampions/1000).toFixed(1)+`K</p>
                        <div aria-valuemax="100" aria-valuemin="0" role="progressbar" data-state="indeterminate" data-max="100" class="relative w-full overflow-hidden rounded-full h-1 rotate-180 bg-transparent md:h-2 md:rotate-0 child:rounded-sm child:bg-red-20">
                           <div data-state="indeterminate" data-max="100" class="h-full w-full flex-1 bg-champion-stats-tag-win-bg transition-all" style="transform: translateX(-23%);"></div>
                        </div>
                     </div>
                  </div>
               </div>
               <div>
                  <div data-state="closed">
                     <div class="flex w-12 flex-col items-end gap-1 md:items-stretch">
                        <p class="text-sm font-medium leading-5 text-gray-90 dark:text-light">`+(data.totalDamageTaken/1000).toFixed(1)+`K</p>
                        <div aria-valuemax="100" aria-valuemin="0" role="progressbar" data-state="indeterminate" data-max="100" class="relative w-full overflow-hidden rounded-full h-1 rotate-180 bg-transparent md:h-2 md:rotate-0 child:rounded-sm child:bg-slate-500">
                           <div data-state="indeterminate" data-max="100" class="h-full w-full flex-1 bg-champion-stats-tag-win-bg transition-all" style="transform: translateX(-11%);"></div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>`
return htmlItem
}

function showRankDetail(info) {
  var participants = info.participants
  for(var i = 0; i < participants.length; i++) {
     var url =`/api/riot/v1/rank/db/VN2/v5/`+participants[i].summonerId
     const name = participants[i].riotIdGameName
     const summonerId = participants[i].summonerId
     $.ajax("/api-call?url="+url, {
        success: function(res) {
           var data = JSON.parse(res)
           var html = ''
           if(data && data.length > 0) {
              for(var k = 0; k < data.length; k++) {
                 if(data[k]) {
                    var html = `
                       <img class="rank-img" src="/static/ranked-emblems/rank-`+data[k].tier.toLowerCase()+`.png?w=256&q=75">
                       <div class="rank-text">`+data[k].tier+`</div>
                    `
                 }
              }
           }
           if(html == "") {
              var html = `<img class="rank-img" src="https://static.bigbrain.gg/assets/lol/ranks/s13/mini/unranked.svg">
              <div class="rank-text"></div>`
           }
           $(".summoner-row-"+summonerId+' .rank-section').html(html)
        },
        error: function() {
           $('#notification-bar').text('An error occurred');
        }
     });
 }
}