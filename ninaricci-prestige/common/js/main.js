$(function() {
    $(".toggle").click(function() {
        $(this).toggleClass("active");
        if ($(this).hasClass("active")) {
            $(".otherMenu").addClass("active");
        } else {
            $(".otherMenu").removeClass("active");
        }
    });
});

$(function() {
    $(".icon-search").click(function() {
        $(this).toggleClass("active");
        if ($(this).hasClass("active")) {
            $(".searchMenu").addClass("active");
        } else {
            $(".searchMenu").removeClass("active");
        }
    });
});

$(function() {
    $('a, input[type="button"], input[type="submit"], button')
        .bind("touchstart", function() {
            $(this).addClass("hover");
        })
        .bind("touchend", function() {
            $(this).removeClass("hover");
        });
});

$(function() {
    $(".openmenu").on("click", function() {
        $(this)
            .toggleClass("active")
            .next()
            .slideToggle();
    });
});

$(function() {
    var topBtn = $("#pageTop");
    topBtn.hide();

    $(window).scroll(function() {
        if ($(this).scrollTop() > 100) {
            // ��ʂ�100px�X�N���[��������A�{�^���\��
            topBtn.fadeIn();
        } else {
            //��ʂ�100px����Ȃ�A�{�^����\�����Ȃ�
            topBtn.fadeOut();
        }
    });

    // �{�^�����N���b�N������A�X�N���[�����ď�ɖ߂�
    topBtn.click(function() {
        $("body,html").animate(
            {
                scrollTop: 0
            },
            500
        );
        return false;
    });
});

smooth = 10;
speed = 10;

function scrlWin() {
    if (distYY >= 1 || distYY <= -1) {
        if (distYY > 0) {
            moveYY = Math.ceil(distYY / smooth);
        } else {
            moveYY = Math.floor(distYY / smooth);
        }
        distYY -= moveYY;
        window.scrollBy(0, -moveYY);

        clearTimeout(timerId);
        timerId = setTimeout("scrlWin()", speed);
    }
}

function smScroll(ET) {
    if (document.body.scrollTop) {
        winYY = document.body.scrollTop;
    } else {
        winYY = document.documentElement.scrollTop;
    }

    if (window.innerHeight) {
        winHH = window.innerHeight;
    } else if (
        document.all &&
        document.getElementById &&
        document.compatMode == "CSS1Compat"
    ) {
        winHH = document.documentElement.clientHeight;
    } else {
        winHH = document.body.clientHeight;
    }

    linkVal = "" + ET;
    linkName = linkVal.split("#");

    targetEt = document.getElementById(linkName[1]);
    targetYY = targetEt.offsetTop;
    distYY = winYY - targetYY;
    pageHH = document.body.scrollHeight;

    if (pageHH - targetYY < winHH) {
        difVal = winHH - (pageHH - targetYY) - 15;
        distYY += difVal;
    }

    timerId = setTimeout("scrlWin()", speed);
}

var searchItem = ".search_item"; // 絞り込む項目を選択するエリア
var listItem = ".list_box"; // 絞り込み対象のアイテム
var hideClass = "is-hide"; // 絞り込み対象外の場合に付与されるclass名
var activeClass = "is-active"; // 選択中のグループに付与されるclass名

$(function() {
    // 絞り込みを変更した時
    $(searchItem).on("click", function() {
        $(searchItem).removeClass(activeClass);
        var group = $(this)
            .addClass(activeClass)
            .data("group");
        search_filter(group);
    });
});

function search_filter(group) {
    // 非表示状態を解除
    $(listItem).removeClass(hideClass);
    // 値が空の場合はすべて表示
    if (group === "") {
        return;
    }
    // リスト内の各アイテムをチェック
    for (var i = 0; i < $(listItem).length; i++) {
        // アイテムに設定している項目を取得
        var itemData = $(listItem)
            .eq(i)
            .data("group");
        // 絞り込み対象かどうかを調べる
        if (itemData !== group) {
            $(listItem)
                .eq(i)
                .addClass(hideClass);
        }
    }
}

// 下記で個数を制限
// var max_checked = 6;
// $(function() {
//     $(".list :checkbox").on("change", function() {
//         var flg =
//             $(this)
//                 .closest(".list")
//                 .find(":checkbox:checked").length >= max_checked;
//         $(this)
//             .closest(".list")
//             .find(":checkbox:not(:checked)")
//             .prop("disabled", flg);
//     });
// });

// 警告アラート
// $(function() {
//     $(".list_item").off("click");
//     $(".list_item").click(function() {
//         var g = $(this)
//             // .hide()
//             .find("input")
//             .is(":disabled");
//         // console.log(g);
//         if (g == true) {
//             alert("これ以上選択できません（一度に6本まで選択可能です）");
//         }
//     });
// });

// $(function() {
//     $(".list :checkbox")
//         .change(function() {
//             var checked = $(".list input:checkbox:checked");
//             var cnt = checked.length;
//             $("#howmany").text(cnt + "/6本選択中");
//         })
//         .trigger("change");
// });

// rent枠のcss変更
$(function() {
    $(".rent").on("change", function() {
        var $check = $(this).closest("label");
        $("label").removeClass("ck");
        if ($(this).prop("checked")) {
            $check.addClass("ck");
        }
    });
});

// 指輪の選択を外した時にサイズの選択を消す
// $(function() {
//     $(".list_item :checkbox").on("change", function () {
//         var $l = $(this)
//             .closest("li")
//             .next("li");
//         var $m = $(this)
//             .parent();
//         var $x = $($l).find("input");
//         if ($(this).prop("checked")) {
//             // チェックされた状態で発生させたい処理
//             $($l).slideDown();
//             $($m).addClass("ring_ck");
//         } else {
//             // チェックが外れた状態で発生させたい処理
//             $($l).slideUp();
//             $($m).removeClass("ring_ck");
//             $($l).find("input").prop("checked",false);
//         }
//     });
// });

// ==============================================================

// 以下変更のjs

$(function() {
    $(".size_wrap label").addClass("ddd");
});

$(function() {
    $(".size_wrap label")
        .on("change", function() {
            const h = $(this).parents(".size_wrap");
            const y = h.find("label");
            const j = $(h).prev("li");
            const i = $(j).find("label");

            $(this).toggleClass("ddd");

            var count = $(h).find(".ddd").length;
            // console.log(count);

            if (count == 0) {
                $(i).removeClass("ring_ck");
            } else {
                $(i).addClass("ring_ck");
            }
        })
        .trigger("change");
});

// $(window).on('load', function () {
//     const h = $(".size_wrap");
//     var counts = $(h).find(".ddd").length;
//     console.log(counts);
//     if (counts == 0) {
//         $(i).removeClass("ring_ck");
//     } else {
//         $(i).addClass("ring_ck");
//     }
// });

$(function() {
    $(".size_wrap :checkbox")
        .change(function() {
            var checked = $(".size_wrap input:checkbox:checked");
            var cnt = checked.length;
            $("#howmany").text(cnt + "/6本選択中");
        })
        .trigger("change");
});

var max_checked = 6;
$(function() {
    $(".list :checkbox")
        .on("change", function() {
            var flg =
                $(this)
                    .closest(".list")
                    .find(":checkbox:checked").length >= max_checked;
            $(this)
                .closest(".list")
                .find(":checkbox:not(:checked)")
                .prop("disabled", flg);
        })
        .trigger("change");
});

$(function() {
    $(".size_wrap").off("click");
    $(".size_wrap").click(function() {
        var g = $(this)
            // .hide()
            .find("input")
            .is(":disabled");
        // console.log(g);
        if (g == true) {
            alert("これ以上選択できません（一度に6本まで選択可能です）");
        }
    });
});

$(function() {
    if ($(".error")[0]) {
        $(".mw_wp_form").addClass("mw_wp_form_error");
        $("div.error_text").addClass("is-show");
    }
});

$(function() {
    // スクロールさせたい場所を定義
    if (element.classList.contains('confirm_error') == true) {
        var position = $(".confirm_error").offset().top - 200;

        // 指定のボタンを押したら、スクロールさせる。
        $(".error_text_btn").click(function () {
            $("html,body").animate(
                {
                    scrollTop: position
                },
                {
                    queue: false
                }
            );
        });
    }
});
