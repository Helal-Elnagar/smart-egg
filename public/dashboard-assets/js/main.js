$(window).on("load", function () {
    const theme = localStorage.getItem("theme");
    document.documentElement.style.setProperty("--primary-color", theme);

    $(".preloader").fadeOut("500", function () {
        $(this).remove();
        $("body").removeClass("overflow");
    });
});

$(document).ready(function () {
    ////////////////////* theme *////////////////////
    const primary_color = window
            .getComputedStyle(document.body)
            .getPropertyValue("--primary-color");
    $(".theme-color").val(primary_color);
    $(".theme-color").change(function () {
        const color = $(this).val();
        document.documentElement.style.setProperty("--primary-color", color);
        localStorage.setItem("theme", color);
    });

    if($(".data-table").length){
        $(".data-table").DataTable({
        dom: '<"top"fB><"table-responsive"rt><"bottom"ipl><"clear">',
        buttons: ["excel", "print"],
        responsive: true,
        language: {
            url: document.dir == "rtl" ? "./js/ar.json" : "",
            search: "",
            searchPlaceholder: document.dir == "rtl" ? "البحث" : "Search",
            lengthMenu:
                    document.dir == "rtl"
                    ? "<label>عرض</label> _MENU_"
                    : "<label>Show</label> _MENU_",
            info:
                    document.dir == "rtl"
                    ? "عرض _START_ إلى _END_ من _TOTAL_ نتيجه"
                    : "Showing _START_ to _END_ of (_TOTAL_)",
            buttons: {
//                copy: '<i class="fa-solid fa-beat-fade  fa-copy"></i>',
//                pdf: '<i class="fa-solid fa-beat-fade  fa-file-pdf"></i>',
                excel: '<i class="fa-solid fa-beat-fade  fa-file-excel"></i>',
                print: '<i class="fa-solid fa-beat-fade  fa-print"></i>',
            },
            paginate: {
                previous:
                        document.dir == "rtl"
                        ? '<i class="fa-solid fa-beat-fade  fa-chevron-right"></i>'
                        : '<i class="fa-solid fa-beat-fade  fa-chevron-left"></i>',
                next:
                        document.dir == "rtl"
                        ? '<i class="fa-solid fa-beat-fade  fa-chevron-left"></i>'
                        : '<i class="fa-solid fa-beat-fade  fa-chevron-right"></i>',
            },
        },
    });
    }

    if($(".editor").lenght){
        $(".editor").ckeditor();

    CKEDITOR.config.contentsLangDirection = document.dir == "rtl" ? "rtl" : "ltr";
    CKEDITOR.config.language = document.dir == "rtl" ? "ar" : "en";
    CKEDITOR.config.defaultLanguage = document.dir == "rtl" ? "ar" : "en";
    CKEDITOR.editorConfig = function (config)
    {
        config.height = '25em';
    };
        CKEDITOR.config.removeButtons = 'Save,NewPage,DocProps,Preview,Print,Flash,Iframe,PageBreak,SpecialChar,Smiley,HorizontalRule,Image,Unlink,Subscript,Superscript,RemoveFormat,CreateDiv,Blockquote,Language';

    }
//    CKEDITOR.on('instanceReady', function (ev) {
//        ev.editor.dataProcessor.htmlFilter.addRules({
//            elements: {
//                p: function (e) {
//                    e.attributes.style = 'font-size:14px; font-family:cairo;';
//                }
//            }
//        });
//    });
//    CKEDITOR.config.toolbarGroups = [
//	{ name: 'document', groups: [ 'mode', , 'doctools' ] },
//	{ name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
//	{ name: 'editing', groups: [ 'find', 'selection', 'spellchecker' ] },
//	{ name: 'forms' },
//	'/',
//	{ name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
//	{ name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi' ] },
//	{ name: 'links' },
//	{ name: 'insert' },
//	'/',
//	{ name: 'styles' },
//	{ name: 'colors' },
//	{ name: 'tools' },
//	{ name: 'others' },
//	{ name: 'about' }
//];

    $(".tag-item").click(function () {
        let editor = CKEDITOR.instances.editor1;
        let text = $(this).attr("data-variable");
        editor.insertText("{" + text + "}");
    });

    ////////////////////* navigation *////////////////////
    $(".navigation-link:not([href])").click(function () {
        $(".navigation-link:not([href])").not(this).removeClass("active");
        $(this).toggleClass("active");
        if ($(this).siblings().css("display") == "none") {
            $(this).siblings().slideDown(500);
        } else {
            $(this).siblings().slideUp(500);
        }
        $(".navigation-link:not([href])").not(this).siblings().slideUp(500);
    });

    $(".menu-btn").click(function () {
        $(".navigation-overlay").fadeToggle(500);
        $(".navigation-bar").toggleClass("active");
        $("body").toggleClass("overflow");
    });
    $(".navigation-overlay").click(function () {
        $(".navigation-overlay").fadeOut(500);
        $(".navigation-bar").removeClass("active");
        $("body").removeClass("overflow");
    });
    ////////////////////* statistics *////////////////////

    if ($(".statistics-cards").length > 0) {
        let a = 0;
        $(".card-number").each(function () {
            $(this)
                    .prop("Counter", 0)
                    .animate(
                            {
                                Counter: $(this).text(),
                            },
                            {
                                duration: 1000,
                                easing: "swing",
                                step: function (now) {
                                    $(this).text(Math.ceil(now));
                                },
                            }
                    );
        });
        a++;
    }

    ////////////////////* select2 *////////////////////
    if(  $("select.form-control[multiple]").lenght){
    $("select.form-control[multiple]").select2({
        forcebelow: true,
    });
}

    $(".selected-title").click(function () {
        let checkboxs = $(this).siblings(".selected-permissions").find("input");
        $(checkboxs).prop("checked", true);
    });
    ////////////////////* del btn *////////////////////
    $(document).on("click", ".file-preview>button", function (e) {
        e.preventDefault();
        let parent = $(this).parents(".file-upload");
        let el = parent.find("input");
        el.wrap("<form>").closest("form").get(0).reset();
        el.unwrap();
        $(this).parent().remove();
        parent.find(".preview-placeholder").show();
    });
    // if (document.getElementById('issues_birthdate'))
    //     $(".date-picker .form-control").datepicker({endDate: "today", format: 'dd/mm/yyyy'});
    // else
        // $(".date-picker .form-control").datepicker({format: 'dd/mm/yyyy'});

    $("div.form-control .tags-input").keypress(function (e) {
        if (e.keyCode == 13 || e.keyCode == 44) {
            let allTags = $(this).next("input").val();
            let tag = $(this).val();
            if (tag.length > 0) {
                let newTags = allTags.length ? allTags + ", " + tag : tag;
                $(this).next("input").val(newTags);

                $(this).parent(".form-control").prepend(`
          <span class='tag-preview'>
            ${tag} 
            <button type='button' class='del-file' onclick='removeTag(this)'><i class='fa-solid fa-beat-fade  fa-times'></i></button>
          </span>
        `);
                $(this).val("");
            }
        }
    });
});

function removeTag(ele) {
    let allTags = $(".enterd-tags").val();
    let removed = $(ele).parent().text().trim();
    let tags = allTags.replace(removed, "");
    $(".enterd-tags").val(tags.replace(/, *$/, ""));
    $(ele).parent().remove();
}
function togglePass(ele) {
    let passInput = $(ele).siblings("input");
    if (passInput.attr("type") === "password") {
        passInput.attr("type", "text");
    } else {
        passInput.attr("type", "password");
    }
}

function fileUpload(input) {
    let preview = $(input).siblings(".preview");
    let file = input.files[0];
    preview.find(".preview-placeholder").hide();
    preview.append(`
    <span class='file-preview'>
      ${file.name} 
      <button type='button' class='del-file'><i class='fa-solid fa-beat-fade  fa-times'></i></button>
    </span>
  `);
}

function stepOnUp(btn) {
    let parent = btn.parentElement;
    let input = parent.nextElementSibling;
    input.stepUp();
}
function stepOnDown(btn) {
    let parent = btn.parentElement;
    let input = parent.nextElementSibling;
    input.stepDown();
}

function logoImg(input) {
    $(input).parent(".logo-input").find("img").remove();
    $(input).parent(".logo-input").append("<img />");
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
            $(input).nextAll(".logo-icon").hide();
            $(input).nextAll("img").attr("src", e.target.result);
        };

        reader.readAsDataURL(input.files[0]);
    } else {
        $(input).nextAll(".logo-icon").show();
    }
}

function onlyAlphabets(t, e) {
    debugger;
    var strCheck = "٠١٢٣٤٥٦٧٨٩0123456789/[!@#$%^&*()_+\-=\[\]{};':\\|,.<>\/?]+/";
    var whichCode = e.which ? e.which : e.keyCode;
    if (whichCode == 13 || whichCode == 8 || whichCode == 9)
        return true;
    key = String.fromCharCode(whichCode);
    if (strCheck.indexOf(key) != -1)
        return false;

    return true;
}
function onlyemail(t, e) {
    debugger;
    var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
    var whichCode = e.which ? e.which : e.keyCode;
    if (whichCode == 13 || whichCode == 8 || whichCode == 9)
        return true;
    key = String.fromCharCode(whichCode);
    if (strCheck.indexOf(key) != -1)
        return false;

    return true;
}
function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    return true;
}
function onlyCharsnumber(e) {
    var regex = new RegExp("^[a-zA-Z0-9]+$");
    var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
    if (regex.test(str)) {
        return true;
    }
    e.preventDefault();
    return false;
}

// Toggle boolean via AJAX and persist temporary state across refresh
function toggleBoolean(checkbox, url) {
    try {
        sessionStorage.setItem('toggle:' + url, checkbox.checked ? '1' : '0');
    } catch (e) {}
    fetch(url, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin'
    }).then(function(res) {
        if (!res.ok) throw new Error('Network error');
        return res.text();
    }).then(function() {
        try {
            sessionStorage.removeItem('toggle:' + url);
        } catch (e) {}
    }).catch(function() {
        try {
            var prev = sessionStorage.getItem('toggle:' + url);
            if (prev !== null) {
                checkbox.checked = prev === '1';
            }
        } catch (e) {}
        window.location.href = url;
    });
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('input[type="checkbox"][onchange^="toggleBoolean"]').forEach(function(cb) {
        var attr = cb.getAttribute('onchange') || '';
        var match = attr.match(/toggleBoolean\\(this,\\s*'([^']+)'\\)/);
        if (match) {
            var url = match[1];
            try {
                var prev = sessionStorage.getItem('toggle:' + url);
                if (prev !== null) {
                    cb.checked = prev === '1';
                }
            } catch (e) {}
        }
    });
});
