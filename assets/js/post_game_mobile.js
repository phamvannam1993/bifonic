function postGameMobile(data, isLoss, totalMax, isProfileOwner) {
   var percent = (data.totalDamageDealtToChampions*100/totalMax).toFixed(2)
   if(data.summonerId == sumId) {
       isProfileOwner = "is-profile-owner_loss"
   }
    var html = `
    <div class="summoner-row summoner-row_mobile is-loss media-query media-query_MOBILE_SMALL__MOBILE_MEDIUM">
    <div class="col-1">
       <div class="champion-container">
          <div class="champion-face">
             <div style="height: 36px; width: 36px;">
                <div>
                  <img src="https://deeplol-ddragon-cdn.deeplol.gg/cdn/`+version+`/img/champion/`+data.championName+`.png?w=64&h=64&f=webp">
                </div>
             </div>
          </div>
          <div class="champion-level">`+data.champion_level+`</div>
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

       <div>
          <div class="player">
             <div class="player-info"><a title="`+data.riot_id_name+`" class="summoner-name">`+data.riot_id_name+`</a></div>
             <div class="kda">
               <div class="counts">`+data.kills+` <span class="slash">/</span> <span class="deaths">`+data.deaths+`</span> <span class="slash">/</span> `+data.assists+`</div>
               <div class="label"><span class="ratio" style="color: rgb(255, 255, 255);">`+data.kda+`</span>&nbsp;KDA</div>
            </div>
          </div>
       </div>
    </div>
    <div class="col-2">
       <div class="items-list">
          <div class="horizontal-items">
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
       <div class="other-stats">
          <div><span class="cs">`+data.cs+`/m</span></div>
          <div class="damage-bar">
             <div class="damage-percent is-loss" style="width: 77.6919%;"></div>
             <div class="damage-text">`+(data.total_damage_dealt_to_champion/1000).toFixed(1).replace(".", ",")+`kk</div>
          </div>
       </div>
    </div>
 </div>
    `
    return html
}