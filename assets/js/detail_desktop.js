function detailDesktop(data) {
    html = `
      <div class="match-summary match-detail-`+data.gameId+` queue-id-`+data.queue_id+` match-summary_desktop match_`+data.classHistory+` media-query media-query_MOBILE_LARGE__DESKTOP_LARGE" data-id="`+data.gameId+`">
         <div class="content-container">
            <div class="group-one">
               <div class="row-one">
                  <div class="queue-type">`+convertGameMode(data.queue_id)+`</div>
                  <div class="from-now">`+prettyDate(data.gameEnd*1000)+`</div>
               </div>
               <div class="row-two row-two_spacing">
                  <div class="new-match-notification-container new-match-notification-container_exited">
                     <div class="new-match-tag new-match-tag_exited">NEW</div>
                  </div>
               </div>
               <div class="row-three">
                  <div class="victory-status">`+(data.text == 'LOSS'?'Thua':'Thắng')+`</div>
                  &nbsp;&nbsp;
                  <div class="game-duration">`+data.time+`</div>
               </div>
            </div>
            <div class="group-two">
               <div class="row-one">
                  <div class="champion">
                     <div class="champion-face">
                        <img src="https://deeplol-ddragon-cdn.deeplol.gg/cdn/`+version+`/img/champion/`+data.championName+`.png?w=64&h=64&f=webp">
                        <div class="champion-level">`+data.champion_level+`</div>
                     </div>
                  </div>
                  `
         html +=  `
                  <div class="summoner-spells">
                  `
                  if(data.spell1 != "") {
         html +=  `
                     <div class="summoner-spell"><img class="" src="`+data.spell1+`"></div>
                  `
                  }
                  if(data.spell2 != "") {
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

         html +=  `
                  </div>
                  `
         html +=  `
               </div>
            </div>
            <div class="post-stats">
               <div class="KDA-totals">`+data.kills+` <span class="slash">/</span> <span class="red">`+data.deaths+`</span> <span class="slash">/</span> `+data.assists+`</div>
               <div class="KDA-ratio" style="color: rgb(50, 115, 250);">`+data.kda+` <span class="faded">KDA</span></div>
              <div class="cs">`+data.cs+` <span class="faded"> CS (`+(data.cs/data.minute).toFixed(2)+`)</span></div>
            </div>
            <div class="box-item">`
               for(var i = 0; i < data.listItem.length; i++)  {
                  if(data.listItem[i] != "") {
                     html += `<img class="" src="`+data.listItem[i]+`">`
                  } else {
                     html += `<div class="item-wrapper match_`+data.classHistory+`" style="width: 22px; height: 22px;"></div>`
                  }
                } 
               html += `</div>`
               if(data.final_stat_dict) {
                  var itemScore = getItemScrore(data.final_stat_dict.ai_score_rank, data.ai_score, data.mvp)
                  html += `
                  <div class="group-three">
                        <div class="items">
                           <div class="main-items">
                              <div class="items-container">
                                 <div height="auto" width="140px" class="sc-jcFjpl MjvIF">
                                    <h5 class="sc-hBMlgW">AI-Score</h5><div class="sc-gjmbqR kHMObo">
                                       <div class="sc-iOLxrX fraOUP">
                                          <div class="sc-izUTpy cwtOAA" style="background-color:`+itemScore.bgColor+`">
                                          <span font-size="19" class="sc-bexQF HUibO">`+data.ai_score.toFixed(0)+`</span></div>
                                       </div>
                                    </div>
                                    <div class="sc-cCcXHH sc-lGKEc krfrsY hXQNFa">
                                       <span class="sc-fezjJO `+itemScore.class+`"></span>
                                       <span class="sc-hBmRdn iLUVyb" style="color:`+itemScore.textColor+`">`+itemScore.text+`</span>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>`
                  }
            html += `   
            <div class="group-four">
               <div class="team-list">
               `
               for(var i = 0; i < 5; i++) {
                  var  champItem = getChampBy(data.participants_list[i].champion_id)
                  var champion_name = ""
                  if(data.participants_list[i].champion_name) {
                     champion_name = data.participants_list[i].champion_name
                  } else {
                     champion_name = champItem.champion_name_en
                  }
      html +=  `
                  <div class="summoner-entry ">
                     <div class="champion-face">
                        <div style="height: 17px; width: 17px;">
                           <div>
                              <img src="https://deeplol-ddragon-cdn.deeplol.gg/cdn/`+version+`/img/champion/`+champion_name+`.png?w=64&h=64&f=webp">
                           </div>
                        </div>
                     </div>
                     <div class="summoner-name"><a href="#">`+data.participants_list[i].riot_id_name+`</a></div>
                  </div>
               `
               }
      html +=  `
               </div>
               <div class="team-list">
               `
               for(var i = 5; i < 10; i++) {
                  var  champItem = getChampBy(data.participants_list[i].champion_id)
                  var champion_name = ""
                  if(data.participants_list[i].champion_name) {
                     champion_name = data.participants_list[i].champion_name
                  } else {
                     champion_name = champItem.champion_name_en
                  }
      html +=  `
                  <div class="summoner-entry ">
                     <div class="champion-face">
                        <div style="height: 17px; width: 17px;">
                           <div>
                              <img src="https://deeplol-ddragon-cdn.deeplol.gg/cdn/`+version+`/img/champion/`+champion_name+`.png?w=64&h=64&f=webp">
                           </div>
                        </div>
                     </div>
                     <div class="summoner-name"><a href="#">`+data.participants_list[i].riot_id_name+`</a></div>
                  </div>
               `
               }
      html +=  `
               </div>
            </div>
         </div>
         <div class="icons-container js-toggle-match-detail match_`+data.classHistory+`" data-id="`+data.gameId+`">
            <div class="expand-match-icon">
               <svg fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                  <path d="M16 13a3 3 0 01-3 3H3a3 3 0 01-3-3V3a3 3 0 013-3h10a3 3 0 013 3v10z" fill="`+data.color+`"></path>
                  <path d="M8 8.115l1.886-1.886.943.942L8 10 5.172 7.171l.943-.942L8 8.115z" fill="#fff"></path>
               </svg>
            </div>
         </div>
      </div>
    `
    return html
    
}

function getItemScrore(ai_score_rank,  ai_score, mvp) {
   var data = {
      bgColor:"rgb(84, 181, 158)",
      textColor:"#fff",
      image:"",
      class:"",
      text:"",
   }

   if(ai_score < 50) {
      data.bgColor = "rgb(229, 116, 116)"
   }

   if(ai_score >= 50 && ai_score < 75) {
      data.bgColor = "rgb(84, 181, 158)"
   }

   if(ai_score >= 75) {
      data.bgColor = "rgb(243, 166, 52)"
   }

   if(ai_score == 0) {
      data.text = "AFK"
      data.bgColor = "rgb(137, 151, 171)"
      data.textColor = "red"
      return data
   }

   if(mvp) {
      data.class = "bZpRHb"
      data.textColor="rgb(243, 166, 52)"
      data.text = "MVP"
      return data
   }

   if(ai_score_rank > 3) {
      data.text = ai_score_rank+"th"
   }
   switch(ai_score_rank) {
      case 1:
         data.class = "EJTvA"
         data.textColor="rgb(243, 166, 52)"
         data.text = "ACE"
        break;
      case 2:
        data.text = "2nd"
        break;
      case 3:
         data.text = "3rd"
         break;
      default:
        // code block
    }
    return data
}