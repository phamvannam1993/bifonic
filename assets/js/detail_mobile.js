function detailMobile(data) {
    html = `
    <div class="match-summary match-detail match-detail-`+data.gameId+` queue-id-`+data.queue_id+` match-summary_mobile match_`+data.classHistory+` media-query media-query_MOBILE_SMALL__MOBILE_MEDIUM" data-id="`+data.gameId+`">
    <div class="content-container">
       <div class="match-outcome">
          <div class="flex align-items-center win-lp-stat">
                  <div class="victory-status">`+(data.text == 'LOSS'?'Thua':'Thắng')+`</div>
          </div>
          <div class="flex align-items-center queue-type-time">
             <div class="queue-type">`+convertGameMode(data.queue_id)+`</div>
             <div class="from-now">`+prettyDate(data.gameEnd*1000)+`</div>
          </div>
       </div>
       <div class="match-details">
          <div class="champion-details">
             <div style="position: relative; margin-right: 4px;">
               <img src="https://deeplol-ddragon-cdn.deeplol.gg/cdn/`+version+`/img/champion/`+data.championName+`.png?w=64&h=64&f=webp">
             </div>
             <span style="font-size: 16px; color: red; display: flex;"></span>
            `
   html +=  `
            <div class="summoner-spells">
            `
            if(data.spell1) {
   html +=  `
               <div class="summoner-spell"><img class="" src="`+data.spell1+`"></div>
            `
            }
            if(data.spell2) {
   html +=  `
               <div class="summoner-spell"><img class="" src="`+data.spell2+`"></div>
            `
            }
   html +=  ` 
            </div> 
            `
   html +=  `
            <div class="runes">
            `
            if(data.style1) {
   html +=  `
               <div class="rune"><img class="" src="`+data.style1+`"></div>
            `
            }
            if(data.style2) {
   html +=  `
               <div class="rune"><img class="" src="`+data.style2+`"></div>
            `
            }
   html +=  `
            </div>
            `
   html += `</div>
          <div class="match-stats">
             <div class="align-items-center">
                <div class="multikill"></div>
                <div class="items">
                   <div class="items-container">`
                   for(var i = 0; i < data.listItem.length; i++)  {
                      if(data.listItem[i] != "") {
                        html += `
                     <div class="item-wrapper no-item match_`+data.classHistory+`" style="width: 18px; height: 18px;">
                         <div class="sprite">
                            <div style="height: 18px; width: 18px;">
                              <img class="" src="`+data.listItem[i]+`">
                            </div>
                         </div>
                      </div>`
                      } else {
                        html += `<div class="item-wrapper match_`+data.classHistory+`" style="width: 18px; height: 18px;"></div>`
                      }
                   }
            html += `</div>
                </div>
             </div>
             <div class="align-items-center justify-content-space-between">
                <div class="KDA-totals">`+data.kills+` <span class="slash">/</span> <span class="red">`+data.deaths+`</span> <span class="slash">/</span> `+data.assists+`</div>
                <div class="KDA-ratio" style="color: rgb(50, 115, 250);">`+data.kda+` <span class="faded">KDA</span></div>
                <div class="cs">`+data.cs+` <span class="faded"> CS (`+(data.cs/data.minute).toFixed(2)+`)</span></div>
             </div>
          </div>
       </div>
    </div>
 </div>
    `
    return html
}