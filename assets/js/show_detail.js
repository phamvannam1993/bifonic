function showDetail(teamwins, teamLosses, totalMax, isWin) {
    var text11 = !isWin ? 'Red' : 'Blue'
    var text12 = !isWin ? 'red' : 'blue'
    var text13 = !isWin ? 'Defeat' : 'Victory'
    var text21 = !isWin ? 'Blue' : 'Red'
    var text22 = !isWin ? 'blue' : 'red'
    var text23 = !isWin ? 'Victory' : 'Defeat'

    var participants = teamwins.concat(teamLosses)

    var html = `
<div class="expanded-match-card-container match-detail-tabs-box">
   <div class="expanded-match-card_nav">
      <div class="tabs js-postgame-tabs">
         <div class="nav-btn active" data-tab="post-game">Tổng quan</div>
         <div class="nav-btn" data-tab="build">Lối lên đồ</div>
         <div class="nav-btn" data-tab="timeline">Dòng thời gian</div>
         <div class="nav-btn" data-tab="analysis">Phân tích đội</div>
      </div>
   </div>

   <div class="expanded-match-tab-content active" data-panel="post-game">
      <div class="expanded-match_post-game">
         <div class="teams-info">
         
            <div class="expanded-match-card-team-combined">
               <div class="row-header row-header_hide-perf">
                  <div><span class="status-label `+text12+`">`+text13+`&nbsp;</span>(`+text11+` Team)</div>
                  <div>KDA</div>
                  <div>Damage</div>
                  <div>Gold</div>
                  <div class="cs-header">CS</div>
                  <div class="wards-header">Wards</div>
                  <div>
                     <div class="post-items-header">Items</div>
                  </div>
               </div>
               <div class="expanded-match-card-team `+text12+`">
    `

    if(isWin) {
        for(var i = 0; i < teamwins.length; i++) {
            html += postGameDesktop(teamwins[i], '', totalMax)
            html += postGameMobile(teamwins[i], '', totalMax)
        }
    } else {
        for(var i = 0; i < teamLosses.length; i++) {
            html += postGameDesktop(teamLosses[i], 'is-loss', totalMax)
            html += postGameMobile(teamLosses[i], 'is-loss', totalMax)
        }
    }

    html += `  
               </div>
            </div>

            <div class="expanded-match-card-team-combined">
               <div class="row-header row-header_hide-perf">
                  <div><span class="status-label `+text22+`">`+text23+`&nbsp;</span>(`+text21+` Team)</div>
                  <div>KDA</div>
                  <div>Damage</div>
                  <div>Gold</div>
                  <div class="cs-header">CS</div>
                  <div class="wards-header">Wards</div>
                  <div>
                     <div class="post-items-header">Items</div>
                  </div>
               </div>
               <div class="expanded-match-card-team `+text22+`">
    `

    if(isWin) {
        for(var i = 0; i < teamLosses.length; i++) {
            html += postGameDesktop(teamLosses[i], 'is-loss', totalMax)
            html += postGameMobile(teamLosses[i], 'is-loss', totalMax)
        }
    } else {
        for(var i = 0; i < teamwins.length; i++) {
            html += postGameDesktop(teamwins[i], '', totalMax)
            html += postGameMobile(teamwins[i], '', totalMax)
        }
    }

    html += `  
               </div>
            </div>

         </div>
      </div>
   </div>

   <div class="expanded-match-tab-content" data-panel="build">
      ${renderBuildTab(teamwins, teamLosses)}
   </div>

   <div class="expanded-match-tab-content" data-panel="timeline">
      ${renderTimelineTab(participants)}
   </div>

   <div class="expanded-match-tab-content" data-panel="analysis">
      ${renderAnalysisTab(teamwins, teamLosses)}
   </div>
</div>
    `

    return html
}

/* =========================
   HELPER
========================= */

function getItemIconPostGame(itemId) {
    if (!itemId || itemId == 0) return ''
    return 'https://deeplol-ddragon-cdn.deeplol.gg/cdn/' + version + '/img/item/' + itemId + '.png?w=56&h=56&f=webp'
}

function getChampionIconPostGame(p) {
    if (p.championName) {
        return 'https://deeplol-ddragon-cdn.deeplol.gg/cdn/' + version + '/img/champion/' + p.championName + '.png?w=64&h=64&f=webp'
    }

    var champ = getChampBy(p.champion_id)

    if (!champ || !champ.champion_name_en) return ''

    return 'https://deeplol-ddragon-cdn.deeplol.gg/cdn/' + version + '/img/champion/' + champ.champion_name_en + '.png?w=64&h=64&f=webp'
}

function getPostGameName(p) {
    return p.riot_id_name || p.summonerName || p.riotIdGameName || '-'
}

function getSkillText(skillId) {
    if (skillId == 1) return 'Q'
    if (skillId == 2) return 'W'
    if (skillId == 3) return 'E'
    if (skillId == 4) return 'R'
    return ''
}

function getPostGameDamage(p) {
    return Number(
        p.total_damage_dealt_to_champion ||
        p.totalDamageDealtToChampions ||
        p.total_damage_dealt ||
        0
    )
}

function getPostGameDamageTaken(p) {
    return Number(
        p.total_damage_taken ||
        p.totalDamageTaken ||
        0
    )
}

function getPostGameGold(p) {
    return Number(
        p.total_gold ||
        p.goldEarned ||
        0
    )
}

function getPostGameCs(p) {
    if (p.final_stat_dict && typeof p.final_stat_dict.cs !== 'undefined') {
        return Number(p.final_stat_dict.cs || 0)
    }

    if (p.lane_stat_dict && typeof p.lane_stat_dict.cs !== 'undefined') {
        return Number(p.lane_stat_dict.cs || 0)
    }

    return Number(p.cs || p.totalMinionsKilled || 0)
}

function getPostGameVision(p) {
    if (p.final_stat_dict) {
        return Number(p.final_stat_dict.wards_placed || 0)
            + Number(p.final_stat_dict.wards_killed || 0)
            + Number(p.final_stat_dict.vision_wards_bought || 0)
    }

    return Number(p.wardsPlaced || 0) + Number(p.wardsKilled || 0)
}

function getPostGameKda(p) {
    var kills = Number(p.kills || 0)
    var deaths = Number(p.deaths || 0)
    var assists = Number(p.assists || 0)

    if (deaths <= 0) {
        return 'Perfect'
    }

    return ((kills + assists) / deaths).toFixed(2)
}

function formatPostGameNumber(value) {
    value = Number(value || 0)

    if (value >= 1000) {
        return (value / 1000).toFixed(1) + 'K'
    }

    return value
}

function getFinalItemId(p, index) {
    if (p.final_item_dict && typeof p.final_item_dict['item_' + index] !== 'undefined') {
        return p.final_item_dict['item_' + index]
    }

    if (typeof p['item' + index] !== 'undefined') {
        return p['item' + index]
    }

    return 0
}

function getTeamLabel(team, defaultLabel) {
    if (!team || team.length <= 0) return defaultLabel

    if (team[0].side) {
        return team[0].side == 'BLUE' ? 'Blue Team' : 'Red Team'
    }

    return defaultLabel
}

/* =========================
   TAB 1: LỐI LÊN ĐỒ
========================= */

function renderBuildTab(teamwins, teamLosses) {
    var participants = teamwins.concat(teamLosses)
    var defaultIndex = 0

    for (var i = 0; i < participants.length; i++) {
        if (participants[i].puu_id == puuid || participants[i].summonerId == sumId) {
            defaultIndex = i
            break
        }
    }

    var html = `
      <div class="build-detail-tab">
         <div class="build-player-selector">
    `

    for (var i = 0; i < participants.length; i++) {
        var p = participants[i]
        var active = i == defaultIndex ? 'active' : ''
        var champIcon = getChampionIconPostGame(p)

        html += `
          <div 
             class="build-player-icon ${active}" 
             data-build-index="${i}">
             <img src="${champIcon}">
          </div>
        `
    }

    html += `
         </div>

         <div class="build-selected-content">
            ${renderSelectedBuildPlayer(participants[defaultIndex])}
         </div>
      </div>
    `

    window.currentBuildParticipants = participants

    return html
}

function renderSelectedBuildPlayer(p) {
    return `
      <div class="selected-build-box">
         <div class="selected-build-header">
            <img class="selected-build-champ" src="${getChampionIconPostGame(p)}">
            <div class="selected-build-name">${getPostGameName(p)}</div>
         </div>

         <div class="build-rune-area">
            ${renderRuneBox(p)}
         </div>

         <div class="build-skill-area">
            ${renderSkillOrderBox(p)}
         </div>

         <div class="build-item-timeline-area">
            ${renderItemTimelineBox(p)}
         </div>
      </div>
    `
}

function renderItemTimelineBox(p) {
    var items = p.item_seq_list || []
    var grouped = {}

    for (var i = 0; i < items.length; i++) {
        var minute = Number(items[i].minute || 0)

        if (!grouped[minute]) {
            grouped[minute] = []
        }

        grouped[minute].push(items[i])
    }

    var minutes = Object.keys(grouped).sort(function(a, b) {
        return Number(a) - Number(b)
    })

    if (minutes.length <= 0) {
        return `<div class="item-build-empty">Không có dữ liệu lên đồ.</div>`
    }

    var html = `
      <div class="item-build-flow-box">
    `

    for (var m = 0; m < minutes.length; m++) {
        var minute = minutes[m]
        var group = grouped[minute]

        html += `
          <div class="item-build-flow-group">
             <div class="item-build-icons">
        `

        for (var j = 0; j < group.length; j++) {
            var item = group[j]
            var itemIcon = getItemIconPostGame(item.item_id)
            var isSold = item.type == 'ITEM_SOLD'

            html += `
              <div class="item-build-icon-wrap ${isSold ? 'is-sold' : ''}">
                 ${
                    itemIcon
                    ? `<img src="${itemIcon}" class="item-build-icon">`
                    : `<div class="item-build-icon-empty"></div>`
                 }
                 ${isSold ? `<span class="item-sold-mark">×</span>` : ``}
              </div>
            `
        }

        html += `
             </div>

             <div class="item-build-time">${minute} min</div>
          </div>
        `

        if (m < minutes.length - 1) {
            html += `
              <div class="item-build-step">
                 <div class="item-build-step-number">${m}</div>
                 <div class="item-build-arrow">»</div>
              </div>
            `
        }
    }

    html += `
      </div>
    `

    return html
}

$(document)
  .off('click.buildPlayerSelect', '.build-player-icon')
  .on('click.buildPlayerSelect', '.build-player-icon', function () {
      var index = Number($(this).attr('data-build-index'))
      var box = $(this).closest('.build-detail-tab')
      var player = window.currentBuildParticipants[index]

      box.find('.build-player-icon').removeClass('active')
      $(this).addClass('active')

      box.find('.build-selected-content').html(renderSelectedBuildPlayer(player))
  })

function renderSkillOrderBox(p) {
    var skills = p.skill_seq_list || []
    var maxLevel = skills.length > 0 ? skills.length : 18

    var html = `
      <div class="skill-order-box">
         <div class="skill-row skill-header">
            <div></div>
    `

    for (var i = 1; i <= maxLevel; i++) {
        html += `<div class="skill-level">${i}</div>`
    }

    html += `</div>`

    var skillRows = [
        { id: 1, text: 'Q' },
        { id: 2, text: 'W' },
        { id: 3, text: 'E' },
        { id: 4, text: 'R' }
    ]

    for (var r = 0; r < skillRows.length; r++) {
        html += `
          <div class="skill-row">
             <div class="skill-label">${skillRows[r].text}</div>
        `

        for (var lv = 0; lv < maxLevel; lv++) {
            var skill = skills[lv]
            var active = skill && skill.skill_id == skillRows[r].id

            html += active 
                ? `<div class="skill-cell active">${skillRows[r].text}</div>`
                : `<div class="skill-cell"></div>`
        }

        html += `</div>`
    }

    html += `</div>`

    return html
}

function renderRuneBox(p) {
    return `
      <div class="rune-layout">
         <div class="rune-card">
            <div class="rune-title">Ngọc chính</div>
            <div class="rune-icons">
               ${p.style1 ? `<img class="rune-big" src="${p.style1}">` : ''}
               ${p.rune_detail_dict && p.rune_detail_dict.perk_0 ? renderRuneIcon(p.rune_detail_dict.perk_0) : ''}
               ${p.rune_detail_dict && p.rune_detail_dict.perk_1 ? renderRuneIcon(p.rune_detail_dict.perk_1) : ''}
               ${p.rune_detail_dict && p.rune_detail_dict.perk_2 ? renderRuneIcon(p.rune_detail_dict.perk_2) : ''}
               ${p.rune_detail_dict && p.rune_detail_dict.perk_3 ? renderRuneIcon(p.rune_detail_dict.perk_3) : ''}
            </div>
         </div>

         <div class="rune-card">
            <div class="rune-title">Ngọc phụ</div>
            <div class="rune-icons">
               ${p.style2 ? `<img class="rune-big" src="${p.style2}">` : ''}
               ${p.rune_detail_dict && p.rune_detail_dict.perk_4 ? renderRuneIcon(p.rune_detail_dict.perk_4) : ''}
               ${p.rune_detail_dict && p.rune_detail_dict.perk_5 ? renderRuneIcon(p.rune_detail_dict.perk_5) : ''}
            </div>
         </div>
      </div>
    `
}

function renderRuneIcon(perkId) {
    var runes = JSON.parse(localStorage.getItem("runes"))
    var icon = ""

    Object.entries(runes).forEach(function(entry) {
        var value = entry[1]

        if (parseInt(value.id) == parseInt(perkId)) {
            icon = "https://deeplol-ddragon-cdn.deeplol.gg/cdn/img/" + value.icon + "?w=56&h=56&f=webp"
        }
    })

    if (!icon) return `<div class="rune-empty"></div>`

    return `<img class="rune-icon" src="${icon}">`
}

function renderBuildTeam(team, resultClass) {
    var html = `<div class="build-team-list">`

    for (var i = 0; i < team.length; i++) {
        html += renderBuildPlayerRow(team[i], resultClass)
    }

    html += `</div>`

    return html
}

function renderBuildPlayerRow(p, resultClass) {
    var champIcon = getChampionIconPostGame(p)
    var name = getPostGameName(p)
    var kda = getPostGameKda(p)

    var html = `
      <div class="build-player-row ${resultClass}">
         <div class="build-player-main">
            <img class="build-champion-icon" src="${champIcon}">
            <div class="build-player-info">
               <div class="build-player-name">${name}</div>
               <div class="build-player-sub">
                  ${p.kills || 0}/${p.deaths || 0}/${p.assists || 0} · ${kda} KDA
               </div>
            </div>
         </div>

         <div class="build-spells-runes">
            <div class="build-icon-group">
               ${p.spell1 ? `<img src="${p.spell1}" class="build-small-icon">` : `<div class="build-small-empty"></div>`}
               ${p.spell2 ? `<img src="${p.spell2}" class="build-small-icon">` : `<div class="build-small-empty"></div>`}
            </div>

            <div class="build-icon-group">
               ${p.style1 ? `<img src="${p.style1}" class="build-small-icon">` : `<div class="build-small-empty"></div>`}
               ${p.style2 ? `<img src="${p.style2}" class="build-small-icon">` : `<div class="build-small-empty"></div>`}
            </div>
         </div>

         <div class="build-final-items">
    `

    for (var i = 0; i < 7; i++) {
        var itemId = getFinalItemId(p, i)
        var itemIcon = getItemIconPostGame(itemId)

        if (itemIcon) {
            html += `<img class="build-item-icon" src="${itemIcon}">`
        } else {
            html += `<div class="build-item-empty"></div>`
        }
    }

    html += `
         </div>
      </div>
    `

    return html
}

/* =========================
   TAB 2: DÒNG THỜI GIAN
========================= */

function renderTimelineTab(participants) {
    var events = getTimelineEvents(participants)

    var html = `
      <div class="lol-detail-section timeline-tab-section">
         <div class="timeline-legend">
            <div><span class="legend-dot item"></span>Mua / bán trang bị</div>
            <div><span class="legend-dot skill"></span>Nâng kỹ năng</div>
         </div>

         <div class="timeline-list">
    `

    if (events.length <= 0) {
        html += `
          <div class="timeline-empty">
             Không có dữ liệu dòng thời gian cho trận này.
          </div>
        `
    } else {
        for (var i = 0; i < events.length; i++) {
            html += renderTimelineRow(events[i])
        }
    }

    html += `
         </div>
      </div>
    `

    return html
}

function getTimelineEvents(participants) {
    var events = []

    for (var i = 0; i < participants.length; i++) {
        var p = participants[i]
        var champIcon = getChampionIconPostGame(p)
        var name = getPostGameName(p)

        if (p.item_seq_list && p.item_seq_list.length > 0) {
            for (var a = 0; a < p.item_seq_list.length; a++) {
                var itemEvent = p.item_seq_list[a]
                var itemIcon = getItemIconPostGame(itemEvent.item_id)

                events.push({
                    minute: Number(itemEvent.minute || 0),
                    type: 'item',
                    action: itemEvent.type == 'ITEM_SOLD' ? 'bán' : 'mua',
                    label: 'Item ' + itemEvent.item_id,
                    icon: itemIcon,
                    championIcon: champIcon,
                    name: name,
                    side: p.side || ''
                })
            }
        }

        if (p.skill_seq_list && p.skill_seq_list.length > 0) {
            for (var b = 0; b < p.skill_seq_list.length; b++) {
                var skillEvent = p.skill_seq_list[b]

                events.push({
                    minute: Number(skillEvent.minute || 0),
                    type: 'skill',
                    action: 'nâng kỹ năng',
                    label: getSkillText(skillEvent.skill_id),
                    icon: '',
                    championIcon: champIcon,
                    name: name,
                    side: p.side || ''
                })
            }
        }
    }

    events.sort(function(a, b) {
        if (a.minute == b.minute) {
            if (a.type == b.type) return 0
            return a.type == 'skill' ? -1 : 1
        }

        return a.minute - b.minute
    })

    return events
}

function renderTimelineRow(event) {
    var sideClass = event.side == 'RED' ? 'red' : 'blue'

    var iconHtml = ''

    if (event.type == 'item') {
        iconHtml = event.icon
            ? `<img class="timeline-event-icon" src="${event.icon}">`
            : `<div class="timeline-event-empty"></div>`
    } else {
        iconHtml = `<div class="timeline-skill-icon">${event.label}</div>`
    }

    return `
      <div class="timeline-row ${sideClass}">
         <div class="timeline-minute">${event.minute} min</div>

         <div class="timeline-card">
            <img class="timeline-champion-icon" src="${event.championIcon}">
            <span class="timeline-player-name">${event.name}</span>
            <span class="timeline-action">${event.action}</span>
            ${iconHtml}
            <span class="timeline-label">${event.label}</span>
         </div>
      </div>
    `
}

/* =========================
   TAB 3: PHÂN TÍCH ĐỘI
========================= */

function renderAnalysisTab(teamwins, teamLosses) {
    var html = `
      <div class="lol-detail-section analysis-tab-section">
         ${renderAnalysisBlock('Sát thương gây ra', teamwins, teamLosses, 'damage')}
         ${renderAnalysisBlock('Sát thương nhận vào', teamwins, teamLosses, 'taken')}
         ${renderAnalysisBlock('Farm', teamwins, teamLosses, 'cs')}
         ${renderAnalysisBlock('Điểm tầm nhìn', teamwins, teamLosses, 'vision')}
      </div>
    `

    return html
}

function renderAnalysisBlock(title, teamwins, teamLosses, type) {
    var allPlayers = teamwins.concat(teamLosses)
    var maxValue = 1

    for (var i = 0; i < allPlayers.length; i++) {
        var value = getAnalysisValue(allPlayers[i], type)

        if (value > maxValue) {
            maxValue = value
        }
    }

    var winTotal = getAnalysisTotal(teamwins, type)
    var loseTotal = getAnalysisTotal(teamLosses, type)

    var html = `
      <div class="analysis-block">
         <div class="analysis-title">${title}</div>

         <div class="analysis-content">
            <div class="analysis-team analysis-left">
    `

    for (var w = 0; w < teamwins.length; w++) {
        html += renderAnalysisRow(teamwins[w], getAnalysisValue(teamwins[w], type), maxValue, 'blue')
    }

    html += `
            </div>

            <div class="analysis-center">
               <div class="analysis-total blue">${formatPostGameNumber(winTotal)}</div>
               <div class="analysis-circle">
                  <div class="analysis-circle-inner"></div>
               </div>
               <div class="analysis-total red">${formatPostGameNumber(loseTotal)}</div>
            </div>

            <div class="analysis-team analysis-right">
    `

    for (var l = 0; l < teamLosses.length; l++) {
        html += renderAnalysisRow(teamLosses[l], getAnalysisValue(teamLosses[l], type), maxValue, 'red')
    }

    html += `
            </div>
         </div>
      </div>
    `

    return html
}

function getAnalysisValue(p, type) {
    if (type == 'damage') return getPostGameDamage(p)
    if (type == 'taken') return getPostGameDamageTaken(p)
    if (type == 'cs') return getPostGameCs(p)
    if (type == 'vision') return getPostGameVision(p)

    return 0
}

function getAnalysisTotal(team, type) {
    var total = 0

    for (var i = 0; i < team.length; i++) {
        total += getAnalysisValue(team[i], type)
    }

    return total
}

function renderAnalysisRow(p, value, maxValue, side) {
    var champIcon = getChampionIconPostGame(p)
    var percent = maxValue > 0 ? (value * 100 / maxValue).toFixed(2) : 0

    return `
      <div class="analysis-row ${side}">
         <img class="analysis-champ-icon" src="${champIcon}">
         <div class="analysis-bar-wrap">
            <div class="analysis-bar ${side}" style="width:${percent}%"></div>
            <span>${formatPostGameNumber(value)}</span>
         </div>
      </div>
    `
}

/* =========================
   TAB CLICK EVENT
========================= */

$(document)
  .off('click.expandedMatchTab', '.js-postgame-tabs .nav-btn')
  .on('click.expandedMatchTab', '.js-postgame-tabs .nav-btn', function () {
      var tab = $(this).attr('data-tab')
      var box = $(this).closest('.match-detail-tabs-box')

      box.find('.js-postgame-tabs .nav-btn').removeClass('active')
      $(this).addClass('active')

      box.find('.expanded-match-tab-content').removeClass('active')
      box.find('.expanded-match-tab-content[data-panel="' + tab + '"]').addClass('active')
  })
  $("body").on('click', '.match-detail', function() {
    $(this).closest('.match-history_match-card').find('.box-show-detail').toggleClass('hide')
  })