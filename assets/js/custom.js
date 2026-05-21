(function () {
    $(document).ready(function () {
        // var clipboard = new Clipboard(".one_generated_variant",{
        //     container: document.getElementById('generatorTextModal')
        // });

        var clipboard = new Clipboard(".one_generated_variant");
        clipboard.on("success", function (e) { showAsCopied(e.trigger); });
        var clipboard_trend = new Clipboard('.trend_variant .copy_variant');
        clipboard_trend.on('success', function (e) {
            var v_button = e.trigger; var nn; nn = $(v_button).attr('data-clipboard-text'); $(v_button).parent().css('min-width', (12 + $(v_button).width()) + 'px');
            var old_btn_html = $(v_button).html(); $(v_button).html('<b>Copied...</b>').css('color', '#4b26bb');

            var track_nickid = $(v_button).attr('data-nickname-id');
            sendPostTrackingNickname(true, track_nickid);

            return setTimeout(function () { return $(v_button).html(old_btn_html); }, 900);
        });
        var clipboard_variant = new Clipboard('#variants_main .one_variant .copy_variant');
        clipboard_variant.on('success', function (e) {
            var v_button = e.trigger;
            var nn;
            nn = $(v_button).attr('data-clipboard-text');
            $(v_button).parent().css('min-width', (12 + $(v_button).width()) + 'px');
            var old_btn_html = $(v_button).html();
            $(v_button).html('<b>Copied...</b>').css('color', '#4b26bb');

            var track_nickid = $(v_button).attr('data-nickname-id');
            sendPostTrackingNickname(true, track_nickid);

            return setTimeout(function () {
                return $(v_button).html(old_btn_html);
            }, 900);
        });
        var clipboardf = new Clipboard('#l_copy_btn');
        clipboardf.on('success', function (e) {
            $('#l_copy_btn').text('Copied').removeClass('btn-pr').addClass('btn-sc');
            $('#l_copy_txt').addClass('green_bg');
            setTimeout(function () {
                $('#l_copy_txt').removeClass('green_bg');
                $('#l_copy_btn').text('Copy link').addClass('btn-pr').removeClass('btn-sc');
            }, 800
            )
        });

        // var xclipboard = new Clipboard(".cs");
        // xclipboard.on("success", function(e) {showAsTextModal(e.trigger);});
        // var xyclipboard = new Clipboard(".btn-symbol-message");
        // xyclipboard.on("success", function(e) {
        //     showAsTextModalBottom(e.text);
        // });

        var clipboard_custom1 = new Clipboard('.clipboard_custom1');
        clipboard_custom1.on('success', function (e) {

            var c_button = e.trigger;
            $(c_button).text(' Đã sao chép');

            return setTimeout(function () {
                return $(c_button).text('');
            }, 900);
        });

        const device = detectDevice();
        //
        if (device === 'Android') {
            $(".nav-ios").addClass("d-none");
        } else if (device === 'iOS') {
            $("div.nav-android").addClass("d-none");
        } else {
            $("div.nav-android").addClass("d-none");
            $(".nav-ios").addClass("d-none");
        }

    });
    window.CleanValue = function (input) {
        var val = input
        val = val.replace('\\u003cb\\u003e', '')
        val = val.replace('\\u003c\\/b\\u003e', '')
        val = val.replace('\\u003c\\/b\\u003e', '')
        val = val.replace('\\u003cb\\u003e', '')
        val = val.replace('\\u003c\\/b\\u003e', '')
        val = val.replace('\\u003cb\\u003e', '')
        val = val.replace('\\u003cb\\u003e', '')
        val = val.replace('\\u003c\\/b\\u003e', '')
        val = val.replace('\\u0026amp;', '&')
        val = val.replace('\\u003cb\\u003e', '')
        val = val.replace('\\u0026', '')
        val = val.replace('\\u0026#39;', "'")
        val = val.replace('#39;', "'")
        val = val.replace('\\u003c\\/b\\u003e', '')
        val = val.replace('\\u2013', '2013')
        if (val.length > 4 && val.substring(0, 4) == 'http') { val = '' }
        return val
    }
    window.QueryKeyword = function (slug, keyword, name_id) {
        var querykeyword = keyword
        $.ajax({
            url: 'https://suggestqueries.google.com/complete/search',
            jsonp: 'jsonp',
            dataType: 'jsonp',
            data: {
                q: querykeyword,
                client: 'chrome',
                hl: 'vi'
                // ds: 'yt'
            },
            success: function (res) {
                var suggestList = res[1]
                var i = 0
                var keywords = []
                for (i = 0; i < suggestList.length; i++) {
                    var currents = CleanValue(suggestList[i])
                    keywords.push(currents);
                }
                sendSuggestNames(slug, keywords, name_id);
            }
        })
    }
    
    window.generateAnotherRandomVariants = async function (c, f) {
        let a, l, r, s, slug;
        const d = $(c).attr("onclick");
        const e = $(c).text();
        a = $("#text_letters").val();
        slug = $("#slug").val();
    
        if (a !== "") {
            f = a;
            l = $("#text_first").val();
            r = $("#text_last").val();
            s = $("#text_space").val();
        }
    
        if (f.length > 30) {
            sessionStorage.setItem('ChukieuKituhay', f);
            window.location = '/chu-kieu';
            return;
        }
    
        $(".show-item").html('');
    
        const payload = new URLSearchParams({
            action: "generator",
            text_generator: f,
            text_first: l || "",
            text_space: s || "",
            text_last: r || "",
            text_slug: slug || "",
            type: "symbols",
            token: "01101011"
        });
    
        try {
            const response = await fetch("/api/create", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8",
                },
                body: payload.toString()
            });
    
            if (!response.ok) throw new Error("API error");
    
            const text = await response.text();
            if (text) {
                const data = JSON.parse(text);
                handlerData(data);
            } else {
                console.warn("Empty response, fallback to local JSON");
                await loadLocalJson(slug);
            }
        } catch (error) {
            console.error("API request failed:", error);
            await loadLocalJson(slug);
        }
    }
    
    async function loadLocalJson(slug) {
        try {
            const res = await fetch(`/assets/json/${slug}.json`);
            if (!res.ok) throw new Error("Local JSON not found");
            const json = await res.json();
            handlerData(json);
        } catch (error) {
            console.error("Local JSON fallback failed:", error);
            handlerData({ error: "No data available" });
        }
    }

    var data = []
    function handlerData(dataRes) {
        var items = []
        var category1 = dataRes.kaomojis
        var styles = dataRes.styles
        for(var i = 0; i < category1[0].items.length; i++) {
            items.push({
                spanTitle: category1[0].items[i].type,
                pText: category1[0].items[i].kaomoji
            })
        }
        a = $("#text_letters").val();
        var title = "Ký tự Mobifonts"
        if(a != 'mobifonts') {
            title = "Ký tự hay cho "+a
        }
        data = [
            {
                title:title,
                items:items,
            }
        ]
        var categorys = [
            'Chữ kiểu cho '+a,
            'Kí tự cool ngầu '+a+' (boy & girl)',
            a + ' phong cách dễ thương / cute',
            'Kí tự '+a+' theo xu hướng / trending',
            'Tất cả kí tự đặc biệt chữ'
        ]
        for(var i = 0; i < styles.length; i++) {
            items = []
            for(var k = 0; k < styles[i].items.length; k++) {
                if(i == 1) {
                    items.push({
                        spanTitle: 'Cool ngầu '+(k+1),
                        pText: styles[i].items[k].symbol
                    })
                } else  {
                    items.push({
                        spanTitle: styles[i].items[k].name,
                        pText: styles[i].items[k].symbol
                    })
                }
               
            }
            data.push({
                title:categorys[i],
                items:items,
            })
        }
        // var titleBefore = ""
        // $('.vt_df_bg').each(function () {
        //     var title = $(this).find(".tt_h2").first().text();
        //     if (title != "") {
        //         if (titleBefore != "") {
        //             data.push({
        //                 title: titleBefore,
        //                 items: items
        //             })
        //             items = []
        //         }
        //         titleBefore = title
        //         title = ""
        //     } else {
        //         var spanTitle = $(this).find("span").text();
        //         $(this).find("i").remove();
        //         var pText = $(this).find("p").text();
        //         var item = {
        //             spanTitle: spanTitle,
        //             pText: pText
        //         }
        //         items.push(item)
        //     }
        // })
        var tabHtml = ''
        var k = 0
        for (var i = 0; i < data.length; i++) {
            if (data[i].items.length > 0) {
                if (k == 0) {
                    tabHtml += '<a class="active" href="javascript:void(0)" tab-id=' + i + '>' + data[i].title + '</a>'
                    genHTML(i)
                } else {
                    tabHtml += '<a  href="javascript:void(0)" tab-id=' + i + '>' + data[i].title + '</a>'
                }
                k++
            }
        }
        $(".tab-item").html(tabHtml)
    }

    $("body").on("click", ".tab-item a", function () {
        var tabId = $(this).attr("tab-id")
        $(".tab-item a").removeClass("active")
        $(this).addClass("active")
        if(data.length > 0) {
            genHTML(tabId)
        } else {
            $(".boxnames").addClass('hidden')
            $(".tab-"+tabId).removeClass('hidden')
        }
    })

    function genHTML(index) {
        var dataItems = data[index].items
        var html = ''
        for (var i = 0; i < dataItems.length; i++) {
            if (dataItems[i].pText != "") {
                html += `
                    <div class="boxnames vt_df_bg" style="color: rgb(40, 167, 69);">
                        <span>`+ dataItems[i].spanTitle + `</span>
                        <p class="one_generated_variant" data-clipboard-text="`+ dataItems[i].pText + `">` + dataItems[i].pText + `<i class="fa fa-copy"></i></p>
                    </div>
                `
            }
        }
        $(".show-item").html(html);
        $(".generator_area").show()
    }

    window.generateAnotherRandomVariantsCouple = function (c, f) {
        var a, e, d, l, r, s;
        d = $(c).attr("onclick");
        e = $(c).text();
        a = $("#text_letters").val();
        b = $("#text_letters1").val();
        slug = $("#nameslug").val();
        if (a !== "") {
            f = a;
            l = $("#text_first").val();
            r = $("#text_last").val();
            s = $("#text_space").val();
        }

        $(c).attr("onclick", false).text("In progress...");
        return $.ajax("/action/post", {
            method: "POST",
            data: {
                action: "generator",
                text_generator: a + s + b,
                text_first: l,
                text_space: s,
                text_last: r,
                text_slug: slug,
                type: "couple",
                token: ""
            },
            success: function (g) {
                if (!$('#some_random_variants').length) {
                    $('<div class="generator_area mb-4" id="some_random_variants"></div>').insertBefore("#suggestBox");
                }
        
                g = g.replace(/<h2>/g, "<p>");
                g = g.replace(/<\/h2>/g, "</p>");
                g = g.replace(/<h4>/g, "<p>");
                g = g.replace(/<\/h4>/g, "</p>");
                $("#some_random_variants").css("opacity", 1).html(g);
                return $(c).attr("onclick", d).text(e)
            }
        })
    };
    window.showAsCopied = function (a) {
        var b, c, t;
        b = $(a).attr("data-clipboard-text");
        t = $('input[name="token"]').val();
        $(a).html('Copied...<i class="fa fa-copy"></i>');
        return setTimeout(function () {
            $(a).text(b);
            c = $("#nameslug").val();
            return $.ajax("/action/post", {
                method: "POST",
                data: {
                    action: "add",
                    type: "nicknames",
                    token: t,
                    string: b,
                    slug: c,
                    skip: true,
                    copytext: true
                },
                success: function (d) {
                    $("#am_know_block").html(d);
                    return $("#am_know_block").css("opacity", 1)
                },
                error: function (d, f, e) {
                    $("#am_know_block").css("opacity", 1);
                    return $(a).attr("onclick", b)
                }
            })
        }, 800)
    };
    window.showAsTextModal = function (a) {
        var b;
        b = $(a).attr("data-clipboard-text");
        insertRecentSymbols(b);
        $("#copyTextInModal").text(b);
        $('#copyTextModal').modal({
            backdrop: "static",
            show: true
        });
    };
    window.showAsTextModalBottom = function (a) {
        insertRecentSymbols(a);
        $("#copyTextInModal").text(a);
        $('#copyTextModal').modal({
            backdrop: "static",
            show: true
        });
    };

    window.showContent = function (a) {
        $("div.content").removeClass("hidden_content");
        $(a).hide();
    };

    window.insertRecentSymbols = function (a) {

        $(".footer").css('visibility', 'visible');
        if ($("#symbol-message").length > 0)
            insertAtCaret("symbol-message", a);
    };
    window.insertAtCaret = function (areaId, text) {
        var txtarea = document.getElementById(areaId);
        var scrollPos = txtarea.scrollTop;
        var caretPos = txtarea.selectionStart;

        var front = (txtarea.value).substring(0, caretPos);
        var back = (txtarea.value).substring(txtarea.selectionEnd, txtarea.value.length);
        txtarea.value = front + text + back;
        caretPos = caretPos + text.length;
        txtarea.selectionStart = caretPos;
        txtarea.selectionEnd = caretPos;
        // txtarea.focus();
        txtarea.scrollTop = scrollPos;
    };
    window.emptySymbolMessage = function () {
        $("#symbol-message").val("");
        $(".footer").css('visibility', 'hidden');
    };
    window.sendVariantVote = function (a, c, e, d, t) {
        var b;
        if (d == null) {
            d = ""
        }
        b = $(a).attr("onclick");
        $(a).attr("onclick", false);
        $(a).parent().css("opacity", 0.4);
        return $.ajax("/action/post", {
            method: "POST",
            data: {
                action: e,
                id: c,
                type: t,
                token: ""
            },
            success: function (f) {
                return $(a).parent().css("opacity", 1).html(f)
            },
            error: function (f, h, g) {
                $(a).parent().css("opacity", 1);
                return $(a).attr("onclick", b)
            }
        })
    };
    window.sendIAm = function (a, c) {
        var b;
        b = $(a).attr("onclick");
        $(a).attr("onclick", false);
        $("#am_know_block").css("opacity", 0.4);
        return $.ajax("/action/post", {
            method: "POST",
            data: {
                action: "iam",
                id: c,
                type: "names",
                token: ""
            },
            success: function (d) {
                $("#am_know_block").html(d);
                return $("#am_know_block").css("opacity", 1)
            },
            error: function (d, f, e) {
                $("#am_know_block").css("opacity", 1);
                return $(a).attr("onclick", b)
            }
        })
    };

    window.sendIKnow = function (a, c) {
        var b;
        b = $(a).attr("onclick");
        $(a).attr("onclick", false);
        $("#am_know_block").css("opacity", 0.4);
        return $.ajax("/action/post", {
            method: "POST",
            data: {
                action: "iknow",
                id: c,
                type: "names",
                token: ""
            },
            success: function (d) {
                $("#am_know_block").html(d);
                return $("#am_know_block").css("opacity", 1)
            },
            error: function (d, f, e) {
                $("#am_know_block").css("opacity", 1);
                return $(a).attr("onclick", b)
            }
        })
    };
    window.voteReputation = function (a, d, e, c) {
        var b;
        if (c == null) {
            c = ""
        }
        b = $(a).attr("onclick");
        $(a).attr("onclick", false);
        $("#reputation_block" + c).css("opacity", 0.4);
        return $.ajax("/action/post", {
            method: "POST",
            data: {
                action: e,
                id: d,
                type: "names",
                reputation: "1",
                token: ""
            },
            success: function (f) {
                $("#reputation_block" + c).html(f);
                return $("#reputation_block" + c).css("opacity", 1)
            },
            error: function (f, h, g) {
                $("#reputation_block" + c).css("opacity", 1);
                return $(a).attr("onclick", b)
            }
        })
    };
    window.getUrlParameters = function () {
        var pageParamString = window.location.search.substring(1);
        var paramsArray = pageParamString.split('&');

        if (paramsArray.length > 1) {
            var paramsHash = {};
            for (var i = 0; i < paramsArray.length; i++) {
                var singleParam = paramsArray[i].split('=');
                paramsHash[singleParam[0]] = singleParam[1];
            }
            return paramsHash;
        }

    };
    window.initGeneratorSymbols = function () {
        var querytext = getUrlParameters();
        var urlkth = window.location.pathname;
        // var nicknamekth = urlkth.substring(urlkth.lastIndexOf('/')+1);
        // if(nicknamekth.length !== 0){
        //     generateAnotherRandomVariantsFirst();
        // }
        if (typeof (querytext) !== "undefined") {
            createNickname(querytext);
            generateAnotherRandomVariantsFirst();
        }
    };
    window.createNickname = function (data) {
        var TextGenerator = jQuery("#SymbolTextGenerator"),
            text_letter = decodeURI(data.t).replace(/\+/g, '%20'),
            text_first = decodeURI(data.l).replace(/\+/g, '%20'),
            text_last = decodeURI(data.r).replace(/\+/g, '%20'),
            text_space = decodeURI(data.s).replace(/\+/g, '%20');
        TextGenerator.find('input[id="text_letters"]').val(decodeURIComponent(text_letter));
        TextGenerator.find('input[id="text_letters_hide"]').val(decodeURIComponent(text_letter));
        TextGenerator.find('input[id="text_first"]').val(decodeURIComponent(text_first));
        TextGenerator.find('input[id="text_last"]').val(decodeURIComponent(text_last));
        TextGenerator.find('input[id="text_space"]').val(decodeURIComponent(text_space));
    };

    window.postComment = function (s) {
        var c = $("#textcomment").val();
        var n = $("#namecomment").val();
        var e = $("#emailcomment").val();
        return $.ajax("/action/post", {
            method: "POST",
            data: {
                action: "comment",
                slug: s,
                name: n,
                email: e,
                comment: c,
                type: "comment",
                token: ""
            },
            success: function (f) {
                alert("Bình luận thành công!");
            }
        })
    };

    window.sendSaved = function (a, c) {
        var b;
        b = $(a).attr("onclick");
        $(a).attr("onclick", false);
        return $.ajax("/action/post", {
            method: "POST",
            data: {
                action: "saved",
                id: c,
                type: "names",
                token: ""
            },
            success: function (d) {
                alert("Đã lưu vào tài khoản của bạn!");
            }
        })
    };

    window.sendRegisterHtml = function () {
        return $.ajax("/action/post", {
            method: "POST",
            data: {
                action: "register",
                type: "modal",
                users: true,
                token: ""
            },
            success: function (d) {
                $("#signinModal .modal-body").html(d);
            }
        })
    };

    window.sendLoginHtml = function () {
        return $.ajax("/action/post", {
            method: "POST",
            data: {
                action: "login",
                type: "modal",
                users: true,
                token: ""
            },
            success: function (d) {
                $("#signinModal .modal-body").html(d);
            }
        })
    };

    window.sendSavedLogin = function () {
        var t = $("#signinModal").find('input[name="type"]').val();
        var e = $("#signinModal").find('input[name="phone"]').val();
        var p = $("#signinModal").find('input[name="password"]').val();
        var n = $("#savedNameUser").attr("data-nameid");
        return $.ajax("/action/post", {
            method: "POST",
            data: {
                action: "runlogin",
                type: t,
                users: true,
                target: n,
                phone: e,
                password: p,
                token: ""
            },
            success: function (d) {
                $("#signinModal .modal-body").html(d);
            }
        })
    };

    window.sendSuggestNames = function (a, b, c) {

        var tokenGoogle = $("input#tokenGoogle").val();

        return $.ajax("/action/post", {
            method: "POST",
            data: {
                action: "submit_ideas_suggest",
                ideas_slug: a,
                ideas_suggest: b,
                name_id: c,
                type: "ideas",
                token: tokenGoogle
            }
        })
    };
    window.runCSESearch = function (a, b) {
        window.location.replace("/" + a + "?q=" + b);
    };

    window.changeVariantsPage = function (el, nn, page_number) {
        $(el).attr('onclick', false);
        $('#row_variants_main').css('opacity', 0.4);
        return $.ajax('/action/post', {
            method: 'POST',
            data: {
                action: "changeVariantsPage",
                page_number: page_number,
                id: nn,
                type: "pages",
                token: ""
            },
            success: function (data) {
                $('#row_variants_main').html(data).css('opacity', 1);
                return document.getElementById('row_variants_main').scrollIntoView({ behavior: "smooth" });
            },
            error: function (jqXHR, textStatus, errorThrown) {
                $('#row_variants_main').css('opacity', 1);
                return false;
            }
        });
    };
    window.sendPostTrackingNickname = function (a, b) {

        return $.ajax("/action/post", {
            method: "POST",
            data: {
                action: "submit_track_nickname",
                track_nickname: a,
                nickname_id: b,
                type: "tracking",
                token: b
            }
        })
    };
    window.loadScript = function (url) {
        var script = document.createElement('script');
        script.src = url;
        script.type = 'text/javascript';
        document.body.appendChild(script);
    }

}).call(this);

document.addEventListener("DOMContentLoaded", function () {
    var lazyImages = [].slice.call(document.querySelectorAll("img.lazy"));

    if ("IntersectionObserver" in window) {
        let lazyImageObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    let lazyImage = entry.target;
                    lazyImage.src = lazyImage.dataset.src;
                    lazyImage.srcset = lazyImage.dataset.srcset;
                    lazyImage.classList.remove("lazy");
                    lazyImageObserver.unobserve(lazyImage);
                }
            });
        });

        lazyImages.forEach(function (lazyImage) {
            lazyImageObserver.observe(lazyImage);
        });
    } else {
        // Possibly fall back to event handlers here
    }
});


window.onscroll = function () { scrollFunction() };

function scrollFunction() {
    if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
        document.getElementById("btnToTop").style.display = "block";
    } else {
        document.getElementById("btnToTop").style.display = "none";
    }
}
function topFunction() {
    $('html, body').animate({ scrollTop: 0 }, 'slow');
}

function detectDevice() {
    const userAgent = navigator.userAgent || navigator.vendor || window.opera;

    // Kiểm tra Android
    if (/android/i.test(userAgent)) {
        return 'Android';
    }

    // Kiểm tra iOS (iPhone, iPad, iPod)
    if (/iPad|iPhone|iPod/.test(userAgent) && !window.MSStream) {
        return 'iOS';
    }

    // Mặc định là Desktop
    return 'Desktop';
}