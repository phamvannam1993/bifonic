function postGameDesktop(data, isLoss, totalMax, isProfileOwner) {
    var percent = (data.totalDamageDealtToChampions*100/totalMax).toFixed(2)
    if(data.summonerId == sumId) {
        isProfileOwner = "is-profile-owner_loss"
    }
    var html = ``
    html+= `
    <div class="summoner-row  summoner-row-`+data.summonerId+` summoner-row_desktop `+isProfileOwner+`  summoner-row_hide-perf `+isLoss+` media-query media-query_MOBILE_LARGE__DESKTOP_LARGE">
    <div class="player">
       <div class="champion-container">
          <div class="champion-face">
             <div style="height: 36px; width: 36px;">
                <div>
                  <img src="https://deeplol-ddragon-cdn.deeplol.gg/cdn/`+version+`/img/champion/`+data.championName+`.png?w=64&h=64&f=webp">
                </div>
             </div>
          </div>
          <div class="champion-level">
          `+data.champion_level+`
          </div>
       </div>
       <div class="summoner-spells">
        `
        if(data.spell1 != "") {
html += `
          <div class="summoner-spell">
            <img class="" src="`+data.spell1+`">
          </div>
        `
        }

if(data.spell2 != "") {
html += `
            <div class="summoner-spell">
               <img class="" src="`+data.spell2+`">
            </div>
        `
        }

html += `
       </div>
       `
html += `
       <div class="runes">
       `
       if(data.style1 != "") {
html +=  `
          <div class="rune"><img class="" src="`+data.style1+`"></div>
       `
       }
       if(data.style2 != "") {
html +=  `
          <div class="rune"><img class="" src="`+data.style2+`"></div>
       `
       }
html +=`
       </div>
       `
html +=  `
       <div class="player-name-and-rank">
          <a title="`+data.riot_id_name+`" class="summoner-name">`+data.riot_id_name+`</a>
          <div class="rank-section">
             <img class="rank-img" src="https://static.bigbrain.gg/assets/lol/ranks/s13/mini/unranked.svg">
             <div class="rank-text">-</div>
          </div>
       </div>
    </div>
    <div class="kda">
       <div class="counts">`+data.kills+` <span class="slash">/</span> <span class="deaths">`+data.deaths+`</span> <span class="slash">/</span> `+data.assists+`</div>
       <div class="label"><span class="ratio" style="color: rgb(255, 255, 255);">`+data.kda+`</span>&nbsp;KDA</div>
    </div>
    <div class="damage">
       <div class="amount">`+(data.total_damage_taken/1000).toFixed(3).replace(".", ",")+`</div>
       <div class="damage-bar">
          <div class="top-bar" style="width: `+percent+`%;"></div>
          <div class="grey-bar" style="width: 0%;"></div>
       </div>
    </div>
    <div>`+(data.total_gold/1000).toFixed(2).replace(".", ",")+`k</div>
    <div class="cs">`+data.cs+`</div>
    <div class="wards">`+data.wards+`</div>
    <div class="items-list">
       <div class="grid-items">
          <div class="main-items">
            <div class="items-container">`
             for(var i = 0; i < data.listItem.length; i++)  {
                if(data.listItem[i] != "") {
                  html += `
                  <div class="item-wrapper no-item match_`+data.classHistory+`" style="width: 16px; height: 16px;">
                  <div class="sprite">
                     <div style="height: 22px; width: 22px;">
                        <div>
                            <img class="" src="`+data.listItem[i]+`">
                        </div>
                     </div>
                  </div>
               </div>`
                } else {
                  html += `<div class="item-wrapper match_`+data.classHistory+`" style="width: 16px; height: 16px;"></div>`
                }
             }
    html += `</div>
          </div>
       </div>
    </div>
 </div>
    `
    return html
}