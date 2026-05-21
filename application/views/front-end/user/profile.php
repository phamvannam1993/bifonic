<link rel="stylesheet" href="/assets/css/style.css?v=2">
<link rel="stylesheet" href="/assets/css/main.css">
<link rel="stylesheet" href="/assets/css/detail.css?v=3">
<div class="section-bg"></div>
<div class="m-auto max-w-screen-wrapper mt-8 wrapper-detail" style="margin-top: 100px;">
      <div class="gap-2 xl:flex xl:gap-10 box-info-user">
         <div class="mb-3 flex flex-col items-center rounded-md border bg-highlightMainPlayer pb-2.5 pt-5 dark:border-gray-30/25  lg:mb-0 xl:w-90">
            <div class="loader user-info-load"></div>
            <div class="relative w-fit show-user-info" style="display: none;">
               <svg xmlns="http://www.w3.org/2000/svg" width="129" height="129" fill="none" class="z-40">
                  <path fill="url(#player-info-frame-cricle_svg__a)" fill-rule="evenodd" d="m63.682 12.255.818.857.82-.857L75.39 1.718c29.525 5.191 51.977 31.128 51.977 62.352 0 34.965-28.154 63.297-62.867 63.297S1.633 99.035 1.633 64.07c0-31.224 22.452-57.161 51.977-62.352zM128.5 64.07c0-31.988-23.155-58.532-53.512-63.57l-3.133 3.278-1.718-1.568-.206-.188-.191.204-5.108 5.438-5.107-5.438-.178-.19-.205.162-1.988 1.588L54.013.5C23.656 5.538.5 32.081.5 64.07c0 35.584 28.654 64.43 64 64.43s64-28.846 64-64.43M57.547 4.197l6.17 6.456.783.82.784-.82 6.18-6.465-1.503-1.371L64.84 8.27l-.207.22-.206-.22-5.135-5.467z" clip-rule="evenodd"></path>
                  <defs>
                     <linearGradient id="player-info-frame-cricle_svg__a" x1="64.5" x2="64.5" y1="0.5" y2="128.5" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#836FFF"></stop>
                        <stop offset="1" stop-color="#6FFFEE"></stop>
                     </linearGradient>
                  </defs>
               </svg>
               <img alt="PlayerAvatar" loading="lazy" width="40" height="40" decoding="async" data-nimg="1" class="object-cover show-avatar border-none absolute left-1/2 top-1 -z-10 h-30 w-30 -translate-x-1/2 transform rounded-full" sizes="(max-width: 768px) 80vw, 20vw" src="/img/profile-icons/latest/6594.png?w=2048&amp;q=75" style="color: transparent;">
               <div class="border-l-11 border-r-11 border-t-11 z-[-1]; absolute left-1/2 top-4 h-0 w-0 -translate-x-1/2 border-solid border-black border-transparent"></div>
               <div class="absolute -bottom-3 left-1/2 h-8 w-8 -translate-x-1/2 transform rounded-full border-2 border-transparent bg-gradient-level">
                  <div class="flex h-full items-center justify-center rounded-full bg-gray-800 text-xs font-medium  p-1.5"><span class="text-level"></span></div>
               </div>
            </div>
            <div class="mt-2 flex items-baseline gap-1 show-user-info" style="display: none;">
               <p class="inline-block overflow-hidden text-ellipsis whitespace-nowrap text-3.2xl font-bold leading-10 dark:text-light text-name" style="width:200px"><?=$name?></p>
               <span class="leading-6 text-slash text-white">#<?=$server?></span>
            </div>
         </div>
            <div class="mt-4 block gap-2 md:mt-0 md:flex">
               <div class="h-auto w-full xl:w-90">
                  <div class="w-full rounded-lg border px-3 h-full">
                     <div class="flex items-center gap-3.2 border-b border-gray-30 py-2 dark:border-light/5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none">
                           <path fill="#707176" d="m16.707 9.802-8.75 9.375a.625.625 0 0 1-1.07-.547l1.146-5.73-4.502-1.69a.625.625 0 0 1-.235-1.016L12.046.82a.625.625 0 0 1 1.07.547l-1.149 5.736L16.47 8.79a.625.625 0 0 1 .234 1.012z"></path>
                        </svg>
                        <span class="text-sm font-semibold leading-5 dark:text-light">Rank Solo</span>
                     </div>
                     <div class="flex flex-col gap-1 py-2">
                        <div class="flex items-center gap-5 show-rank">
                           <div class="loader"></div>
                        </div>
                     </div>
                     <div class="mb-3">
                        <div class="flex items-center gap-5">

                        </div>
                     </div>
                  </div>
               </div>
         
               <div class="h-auto w-full xl:w-90">
                  <div class="mb-2 h-full">
                     <div class="w-full rounded-lg border px-3 h-full">
                        <div class="flex items-center gap-3.2 border-b border-gray-30 py-2 dark:border-light/5">
                           <div>
                              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none">
                                 <path fill="#707176" d="m16.707 9.802-8.75 9.375a.625.625 0 0 1-1.07-.547l1.146-5.73-4.502-1.69a.625.625 0 0 1-.235-1.016L12.046.82a.625.625 0 0 1 1.07.547l-1.149 5.736L16.47 8.79a.625.625 0 0 1 .234 1.012z"></path>
                              </svg>
                           </div>
                           <span class="cursor-pointer whitespace-nowrap text-sm leading-5 font-semibold">Rank Flex</span><span class="cursor-pointer whitespace-nowrap text-sm font-normal leading-5 text-tab-default">Rank Normal</span><span class="cursor-pointer whitespace-nowrap text-sm font-normal leading-5 text-tab-default">Rank Aram</span><span class="cursor-pointer whitespace-nowrap text-sm font-normal leading-5 text-tab-default">Quick Play</span>
                        </div>
                        <div class="flex flex-col gap-1 py-2">
                           <div class="flex items-center gap-5 show-flex">
                              <div class="loader"></div>
                           </div>
                        </div>
                        <div class="flex flex-col gap-1 py-2">
                           <div class=" mt-9 flex items-center justify-between"></div>
                        </div>
                        <div class="mb-2">
                           <div></div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
      </div>
      <div class="py-8">
         <div class="content-side-padding w-full max-w-[1016px] mx-auto md:box-content">
            <div>
               <div class="max-md:w-full">
                  <div class="flex items-center justify-center mt-[12px]">
                     <div class="relative flex items-center w-[100%] h-[44px] max-sm:w-[100%] max-sm:h-[44px]">
                        <div class="absolute flex items-center h-[100%] sm:gap-[30px] max-sm:gap-[22px]">
                           <div class="relative h-[100%] sm:text-[16px] max-sm:text-[14px] hover:cursor-pointer">
                              <a aria-current="page" class="relative flex items-center content-center w-[100%] h-[100%] font-bold whitespace-nowrap 
                                 after:absolute after:content=[''] after:bottom-0 after:w-[100%] after:h-[2px] after:rounded-[2px] 
                                 after:bg-transparent hover:after:bg-accent-blue-400 !text-accent-blue-400 after:!bg-accent-blue-400 active" href="javascript:void(0)">
                                 <div class="flex items-center w-[100%] h-[100%]">Overview</div>
                              </a>
                           </div>
                           <!-- <div class="relative h-[100%] sm:text-[16px] max-sm:text-[14px] hover:cursor-pointer">
                              <a class="relative flex items-center content-center w-[100%] h-[100%] font-bold whitespace-nowrap 
                                 after:absolute after:content=[''] after:bottom-0 after:w-[100%] after:h-[2px] after:rounded-[2px] 
                                 after:bg-transparent hover:after:bg-accent-blue-400" href="#">
                                 <div class="flex items-center w-[100%] h-[100%]">Champion Stats</div>
                              </a>
                           </div>
                           <div class="relative h-[100%] sm:text-[16px] max-sm:text-[14px] hover:cursor-pointer">
                              <a class="relative flex items-center content-center w-[100%] h-[100%] font-bold whitespace-nowrap 
                                 after:absolute after:content=[''] after:bottom-0 after:w-[100%] after:h-[2px] after:rounded-[2px] 
                                 after:bg-transparent hover:after:bg-accent-blue-400" href="#">
                                 <div class="flex items-center w-[100%] h-[100%]">Live Game</div>
                              </a>
                           </div> -->
                        </div>
                     </div>
                  </div>
                  <div class="summoner-profile_overview w-[1016px] mt-[24px]">
                     <div class="summoner-profile_overview__side">
                        <div class="flex flex-col bg-purple-400 xs:max-sm:col-[1/3] rounded-[3px]">
                           <div class="flex justify-between px-[18px] h-[56px] text-lavender-50 text-[14px] font-normal max-sm:h-[42px] max-sm:px-[12px]">
                              <div class="relative flex items-center text-[14px] text-white font-bold pl-[14px] before:content-[''] before:absolute before:left-0 before:w-[2px] before:h-[20px] before:rounded-[2px] before:bg-accent-blue-400"><span class="leading-none">Recently Played With</span></div>
                              <p class="flex items-center leading-none">Last 20 games</p>
                           </div>
                           <div class="grid grid-cols-[48%_14%_21%_19%] px-[18px] max-sm:px-[12px] py-[12px] border-t-[1px] border-purple-500 bg-purple-100 text-[11px] text-lavender-50 font-medium whitespace-nowrap">
                              <div> Summoner </div>
                              <div class="text-center"> Played </div>
                              <div class="text-center"> W - L </div>
                              <div class="text-center"> Win Ratio </div>
                           </div>
                           <div class="loader loader-show-data"></div>
                           <div class="flex flex-col show-data">
                        
                           </div>
                        </div>
                     </div>
                     <div class="summoner-profile_overview__main">
                        <div class="content-section content-section_no-padding match-block">
                           <div class="match-block_header">
                              <div class="relative flex items-center text-[14px] text-white font-bold pl-[14px] before:content-[''] before:absolute before:left-0 before:w-[2px] before:h-[20px] before:rounded-[2px] before:bg-accent-blue-400"><span class="leading-none">Lịch sử trận đấu</span></div>
                              <div class="match-block_filters media-query media-query_TABLET__DESKTOP_LARGE">
                                 <div class="media-query media-query_TABLET__DESKTOP_LARGE flex-center">
                                 <div style="position: relative;">
                                       <div class="default-select transparent-button css-0">
                                          <div class="default-select__control css-0 show-all-queue">
                                             <div class="default-select__value-container default-select__value-container--has-value css-1kuy7z7">
                                                <div class="default-select__single-value css-1kuy7z7">Tất cả</div>
                                                <div class="dropdown-content select-queue" style="display: none;top: 50px;">
                                                   <div role="group">
                                                      
                                                      
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="default-select__indicators css-0"><span class="default-select__indicator-separator css-0"></span><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 128" class="custom-indicator"><g data-name="Layer 2"><path fill="#626696" d="M0 0l128 128L256 0z" data-name="Layer 1"></path></g></svg></div>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="multi-search">
                                       <div class="multi-search-label" style="width: auto;">
                                          <input placeholder="Search Champion or Played With..." value="">
                                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="search-icon">
                                             <path d="M443.5 420.2L336.7 312.4c20.9-26.2 33.5-59.4 33.5-95.5 0-84.5-68.5-153-153.1-153S64 132.5 64 217s68.5 153 153.1 153c36.6 0 70.1-12.8 96.5-34.2l106.1 107.1c3.2 3.4 7.6 5.1 11.9 5.1 4.1 0 8.2-1.5 11.3-4.5 6.6-6.3 6.8-16.7.6-23.3zm-226.4-83.1c-32.1 0-62.3-12.5-85-35.2-22.7-22.7-35.2-52.9-35.2-84.9 0-32.1 12.5-62.3 35.2-84.9 22.7-22.7 52.9-35.2 85-35.2s62.3 12.5 85 35.2c22.7 22.7 35.2 52.9 35.2 84.9 0 32.1-12.5 62.3-35.2 84.9-22.7 22.7-52.9 35.2-85 35.2z"></path>
                                          </svg>
                                       </div>
                                       <div class="absolute right-0 z-50 flex max-h-64 overflow-auto rounded border bg-white dark:border-gray-60 dark:bg-gray-70 box-all-champ" style="display: none;">
                                          <div class="md:w-[159px]">
                                             <div class="bg-gray-20 py-2 pl-2 text-xs font-medium leading-4 text-border-rune dark:bg-slash dark:text-tab-default">Recently played</div>
                                             <div class="show-all-champoin-played">
                                                <div class="flex cursor-pointer items-center gap-2 border-b py-2 pl-2 dark:border-slash"><img alt="champion" loading="lazy" width="40" height="40" decoding="async" data-nimg="1" class="object-cover rounded-full border border-purple-primary h-5.5 w-5.5" srcset="/img/square-champions/14.20.1/Volibear.png?w=50&amp;q=75 1x, /img/square-champions/14.20.1/Volibear.png?w=100&amp;q=75 2x" src="/img/square-champions/14.20.1/Volibear.png?w=100&amp;q=75" style="color: transparent;"><span class="text-sm font-medium leading-5 text-gray-90 dark:text-gray-50">Volibear</span></div>
                                             </div>
                                          </div>
                                          <div class="w-[191px]">
                                             <div class="cursor-pointer">
                                                <div class="bg-gray-20 py-2 pl-2 text-xs font-medium leading-4 text-border-rune dark:bg-slash dark:text-tab-default">All champion</div>
                                             </div>
                                             <div class="show-all-champoin"> 
                                                <div class="flex cursor-pointer items-center gap-2 border-b py-2 pl-2 dark:border-slash"><img alt="champion" loading="lazy" width="40" height="40" decoding="async" data-nimg="1" class="object-cover rounded-full border border-purple-primary h-5.5 w-5.5" srcset="/img/square-champions/14.20.1/Aatrox.png?w=50&amp;q=75 1x, /img/square-champions/14.20.1/Aatrox.png?w=100&amp;q=75 2x" src="/img/square-champions/14.20.1/Aatrox.png?w=100&amp;q=75" style="color: transparent;"><span class="text-sm font-medium leading-5 text-gray-90 dark:text-gray-50">Aatrox</span></div>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="mb-[12px] border-[1px] border-purple-500">
                              <div class="chart">
                                    <div class="show-chart">
                                       <canvas id="circleChart" style="width:100px !important"></canvas>
                                    </div>
                               </div> 
                              <div class="flex items-center flex-wrap gap-y-[8px] w-full min-h-[66px] px-[18px] py-[10px] max-sm:px-[12px] bg-purple-400 box-border box-champoin">
                                 
                              </div>
                              <div class="w-full border-t-[1px] border-purple-500 box-role hide">
                                 
                              </div>
                           </div>
                           <div class="loader loader-all" style="display: none;"></div>
                           <div class="show-all">
                           
                           </div>
                           <button class="more_game" style="display: none;">
                              <div class="loader loader-more" style="margin-left: 45%;display: none;"></div>
                              <span style="">Xem thêm</span>
                           </button>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
<script src="/assets/js/chart.js"></script>
<script src="/assets/js/main.js?v=<?= isset($time) ? $time : 1;?>"></script>
<script src="/assets/js/show_rank.js?v=<?= isset($time) ? $time : 1;?>"></script>
<script src="/assets/js/overview.js?v=<?= isset($time) ? $time : 1;?>"></script>
<script src="/assets/js/box_detail_v2.js?v=<?= isset($time) ? $time : 1;?>"></script>
<script src="/assets/js/box_detail.js?v=<?= isset($time) ? $time : 1;?>"></script>
<script src="/assets/js/detail_mobile.js?v=<?= isset($time) ? $time : 1;?>"></script>
<script src="/assets/js/detail_desktop.js?v=<?= isset($time) ? $time : 1;?>"></script>
<script src="/assets/js/show_detail.js?v=<?= isset($time) ? $time : 1;?>"></script>
<script src="/assets/js/data_spell.js?v=<?= isset($time) ? $time : 1;?>"></script>
<script src="/assets/js/post_game.js?v=<?= isset($time) ? $time : 1;?>"></script>
<script src="/assets/js/post_game_desktop.js?v=<?= isset($time) ? $time : 1;?>"></script>
<script src="/assets/js/post_game_mobile.js?v=<?= isset($time) ? $time : 1;?>"></script>
<script>
   var sumId = ""
   var puuid = ""
   var queryString = window.location.search;
   var urlParams = new URLSearchParams(queryString);
   var name = "<?=$name?>"
   var code = "<?=$server?>"
   var tag = "<?=$tag?>"
   $('.text-server').text("#" + code);

   var uuidNew = ""
   async function getUUID() {
      var url = '/api/get-info?name='+name+'%23'+tag+'&region='+code;
      try {
         $.ajax(url, {
            success: function(res) {
               getInfo()
               var data = JSON.parse(res)
               uuidNew = data.puuid
            },
            error: function() {
               getInfo()
               $('#notification-bar').text('An error occurred');
            }
         });
      } catch(ex) {
         getInfo()
      }
   }
    getUUID()
   function getInfo() {
      name = name.replace("#", '%23')
      // var url = '/api/get-detail?region=' + code + '&name=' + name + '&tag='+tag;

      var url = 'https://b2c-api-cdn.deeplol.gg/summoner/summoner?riot_id_name='+name+'&riot_id_tag_line='+tag+'&platform_id='+code;
      $.ajax(url, {
         success: function(res) {
            try {
               var data = res.summoner_basic_info_dict
               $('.show-avatar').attr("src", 'https://deeplol-ddragon-cdn.deeplol.gg/cdn/'+version+'/img/profileicon/' + data.profile_id + '.png?version='+version+'&q=75');
              
               $(".text-level").text(data.level)
               $(".user-info-load").hide()
               $(".show-user-info").show()
             
               puuid = data.puu_id
               showRank(data.puu_id)
               overview(data.puu_id)
            } catch(err) {
               // window.location.href = "/404-not-found-summoner?q="+name
            }
         },
         error: function() {
            $('#notification-bar').text('An error occurred');
         }
      });
   }
   
</script>