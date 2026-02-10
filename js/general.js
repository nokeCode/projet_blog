const validImageTypesByTool = {
    default: ["image/gif", "image/jpeg", "image/jpg", "image/png"],
    "image-to-text": ["image/jpeg", "image/jpg", "image/png", "image/gif", "image/bmp", "image/jpe", "image/jfif", "image/jfi", "image/jif", "image/tiff", "image/webp", "application/pdf", 'image/heif', 'image/heic'],
    "jpg-to-word": IS_PREMIUM ?
        ["image/jpeg", "image/jpg", "image/png", "image/gif", "image/bmp", "image/jpe", "image/webp", 'image/heic'] :
        ["image/jpeg", "image/jpg", "image/png", 'image/heic'],
    "image-translator": IS_PREMIUM ?
        ["image/jpeg", "image/jpg", "image/png", "image/gif", "image/bmp", "image/jpe", "image/jfif", "image/jfi", "image/jif", "image/tiff", "image/webp", 'image/heic'] :
        ["image/jpeg", "image/jpg", "image/png", 'image/heic'],
    "jpg-to-pdf": ["image/jpeg", "image/jpg", "image/png", "image/gif", "image/bmp", "image/jpe", "image/jfif", "image/jfi", "image/jif", "image/tiff", "image/webp", "application/pdf", 'image/heic'],
    "invert-image": ["image/jpeg", "image/jpg", "image/png", "image/gif", "image/bmp", "image/jpe", "image/jfif", "image/jfi", "image/jif", "image/tiff", "image/webp", "application/pdf", 'image/heic'],
    "pdf-to-text": ["application/pdf"],
    "pdf-to-word": ["application/pdf"],
    "pdf-to-jpg": ["application/pdf"],
    "word-to-pdf": ["application/msword", "application/vnd.openxmlformats-officedocument.wordprocessingml.document"],
    "word-to-text": ["application/msword", "application/vnd.openxmlformats-officedocument.wordprocessingml.document"],
    "word-to-jpg": ["application/msword", "application/vnd.openxmlformats-officedocument.wordprocessingml.document"],
};
let allowedExtensions = IS_PREMIUM ?
    [".jpeg", ".jpg", ".png", ".gif", ".bmp", ".jpe", ".jfif", ".jfi", ".jif", ".tiff", ".webp", ".pdf", ".heif", ".heic"] :
    [".jpeg", ".jpg", ".png", ".pdf", ".avif", ".heif", ".heic"];
const maxFileSizeToolWise = {
    'default': IS_PREMIUM ? 10 : 5,
    'image-to-text': IS_PREMIUM ? 30 : 10,
    'word-to-text': IS_PREMIUM ? 0.5 : 0.5,
    'text-to-pdf': IS_PREMIUM ? 5 : 5,
    'text-to-word': IS_PREMIUM ? 5 : 5,
}
const getMaxFileSize = (tool = "default") => {
    return maxFileSizeToolWise[tool] || maxFileSizeToolWise.default;
}
let cropper;
var sentAjaxRequest = false;
const getValidImageTypes = (tool = "default") => {
    return validImageTypesByTool[tool] || validImageTypesByTool.default;
}
const loadScriptsDynamically = (scripts) => {
    scripts.forEach(scriptInfo => {
        const script = document.createElement('script');
        script.src = scriptInfo.src;
        script.async = true;
        script.defer = true;
        if (scriptInfo.id) {
            script.id = scriptInfo.id;
        }
        if (scriptInfo.type) {
            script.type = scriptInfo.type;
        }
        if (scriptInfo.attributes) {
            Object.keys(scriptInfo.attributes).forEach(attr => {
                script.setAttribute(attr, scriptInfo.attributes[attr]);
            });
        }
        document.head.appendChild(script);
    });
}


const loadScript = (src, id, isStyle = false) => {
    return new Promise((resolve, reject) => {
        if ($("#" + id).length) {
            resolve();
            return;
        }

        const element = isStyle ? document.createElement('link') : document.createElement('script');
        element.id = id;
        isStyle ? (element.rel = 'stylesheet', element.href = src) : element.src = src;
        element.onload = resolve;
        element.onerror = reject;

        document.head.appendChild(element);
    });
}

const convertTiffToJpgBase64 = (tiffFile) => {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.onload = function (e) {
            const buffer = e.target.result;
            const tiff = new Tiff({ buffer: buffer });
            const canvas = tiff.toCanvas(0);
            const jpegCanvas = document.createElement('canvas');
            const ctx = jpegCanvas.getContext('2d');
            jpegCanvas.width = canvas.width;
            jpegCanvas.height = canvas.height;
            ctx.drawImage(canvas, 0, 0);
            const jpegBase64 = jpegCanvas.toDataURL('image/jpeg');
            resolve(jpegBase64);
        };
        reader.onerror = function (error) {
            reject(error);
        };
        reader.readAsArrayBuffer(tiffFile);
    });
}

const convertWebpFileToJpgBase64 = (webpFile) => {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.onload = function (e) {
            const img = new Image();
            img.onload = function () {
                const canvas = document.createElement('canvas');
                canvas.width = img.width;
                canvas.height = img.height;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0);
                const jpgBase64 = canvas.toDataURL('image/jpeg');
                resolve(jpgBase64);
            };
            img.onerror = function (error) {
                reject(error);
            };
            img.src = e.target.result;
        };
        reader.onerror = function (error) {
            reject(error);
        };
        reader.readAsDataURL(webpFile);
    });
}

const convertHeicToImg = (file) => {
    return new Promise((resolve, reject) => {
        fetch(URL.createObjectURL(file))
            .then((res) => res.blob())
            .then((blob) => heic2any({
                blob
            }))
            .then((conversionResult) => {

                const reader = new FileReader();
                reader.onload = function (event) {
                    const base64 = event.target.result;
                    resolve(base64);
                };
                reader.onerror = function (error) {
                    reject();
                };
                reader.readAsDataURL(conversionResult);
            })
            .catch((e) => {
                reject();
            });
    })
};

const convertPdfToImage = async (file) => {
    const pdfData = new Uint8Array(await file.arrayBuffer());
    const loadingTask = pdfjsLib.getDocument({
        data: pdfData
    });
    loadingTask.promise.then(pdf => {
        const numPages = pdf.numPages;
        const alreadySelected = parseInt($(".js-single-img-preview").length);
        const remainingLimit = PER_REQUEST_LIMIT - alreadySelected;
        if (!remainingLimit) {
            $("#error_modal").hide();
            const errorTitle = "#limitExcedErrorTitle";
            const errorDetailID = {
                premium: "#limitExcedPremiumErrorDetail",
                default: "#limitExcedErrorDetail"
            };
            displayError(limitExcedImgUrl, errorTitle, errorDetailID);
        }
        // for (let pageNum = 1; pageNum <= numPages; pageNum++) {
        for (let pageNum = 1; pageNum <= remainingLimit; pageNum++) {
            pdf.getPage(pageNum).then(page => {
                const scale = 1.5;
                const viewport = page.getViewport({
                    scale
                });
                const canvas = document.createElement('canvas');
                const context = canvas.getContext('2d');
                canvas.height = viewport.height;
                canvas.width = viewport.width;

                const renderContext = {
                    canvasContext: context,
                    viewport: viewport,
                };
                page.render(renderContext).promise.then(() => {
                    const base64 = canvas.toDataURL('image/jpeg');
                    checkAndCreateCard(base64, file);
                });
            });
        }
    });

};
const toggleDropdown = () => {
    $(".dropdown-content").toggleClass("active");
};

const accountToggleDropdown = () => {
    $(".account-dropdown-content").toggleClass("active");
};
const toggleFaq = (e) => {
    $(e.currentTarget).toggleClass("active");
    if ($(e.currentTarget).hasClass("active")) {
        $(e.currentTarget).children(".ans").slideDown("fast");
    } else {
        $(e.currentTarget).children(".ans").slideUp("fast");
    }
};

$(document).ready(function () {
    var forgot_password_request = false;
    $(".ignore_error_popup, .close-warning-icon").click(function () {
        $("#error_modal").css({
            display: 'none'
        });
    });
    $("#cropButton").on("click", function () {
        const croppedImageUrl = cropper.getCroppedCanvas().toDataURL();
        // Update the image source in the preview
        if (curretCropIndex != null) {
            sortImgConvertArr[curretCropIndex].base64 = croppedImageUrl;
            const imageToReplace = $('.js-single-img-preview').eq(curretCropIndex);
            imageToReplace.find('#previewsImg-bas64').attr('src', croppedImageUrl);
        }

        // Close the modal
        $("#imageModal").hide();
        curretCropIndex = null;
    });
    $("#closeButton").on("click", function () {
        // Close the modal and destroy the cropper instance
        $("#imageModal").hide();
        if (cropper) {
            cropper.destroy();
        }
    });
    $(".uploaded_tool #browse_files").click(function () {
        $("#file").click();
    });

    $(".dropdown").on("click", toggleDropdown);
    $(".account_dropdown").on("click", accountToggleDropdown);
    $(".faq").on("click", toggleFaq);


    // ============================================================
    // EXTRA JS GENERAL
    // ============================================================
    $(".slider_btn").click(function () {
        $(".slider_btn").removeClass("slider-btn-active");
        $(this).addClass("slider-btn-active");
        var imgurl = BASE_URL + "web_assets/frontend/img/signin-signup-img" + $(this).attr("data-img") + ".svg";
        $(".slider1").attr('src', imgurl);
    });

    const login_modal_slider_random = () => {
        setInterval(() => {
            var curSliderIndex = parseInt($(".slider-btn-active").attr('data-img'));
            $(".slider_btn").removeClass("slider-btn-active");
            if (curSliderIndex == 1) {
                $(".slider_btn:nth-child(2)").addClass("slider-btn-active");
                var imgurl = BASE_URL + "web_assets/frontend/img/signin-signup-img" + (curSliderIndex + 1) + ".svg";
                $(".slider1").attr('src', imgurl);
                $(".login_popup_slider_title").text("Export the Result");
                $(".login_popup_slider_detail").text("Copy or save the extracted text into a text file (.txt).");
            } else if (curSliderIndex == 2) {
                $(".slider_btn:nth-child(3)").addClass("slider-btn-active");
                var imgurl = BASE_URL + "web_assets/frontend/img/signin-signup-img" + (curSliderIndex + 1) + ".svg";
                $(".slider1").attr('src', imgurl);
                $(".login_popup_slider_title").text("Large Image File Support");
                $(".login_popup_slider_detail").text("Image files up to 10 MB can be uploaded for text extraction.");
            } else {
                $(".slider_btn:nth-child(1)").addClass("slider-btn-active");
                var imgurl = BASE_URL + "web_assets/frontend/img/signin-signup-img1.svg";
                $(".slider1").attr('src', imgurl);
                $(".login_popup_slider_title").text("Bulk Image Submission");
                $(".login_popup_slider_detail").text("Upload Up to 50 images at once and get the text with a single click.");
            }
        }, 3000);
    }
    $(".login_btn").click(function () {
        var data_id = $(this).attr('data-id');
        var data_code = $(this).attr('data-code');
        $("input.plan-id").val(data_id);
        $("input.plan-code").val(data_code);
        login_modal_slider_random();
        $(".for_forgot_password, .for_registration").addClass("d-none");
        $(".for_login, .divider-var, .gmail-btn").removeClass("d-none");
        $("#login_Modal").css({
            display: 'block'
        });
        const unsetCookie = $(this).hasClass('x-set-no-cookie');
        let CookieRoute = 'set-payment-cookie';
        if (unsetCookie) {
            CookieRoute = 'delete-payment-cookie';
        }
        if (data_id && data_code) {
            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="_token"]').attr("content"),
                },
            });
            $.ajax({
                type: "POST",
                url: BASE_URL + CookieRoute,
                data: {
                    plan_id: data_id,
                    plan_code: data_code
                },
                success: function (response) {

                }
            });
        }
    });

    $(".signup_btn, .signin_btn").click(function () {
        $('#login_captcha').html('');
        if ($(".for_login").hasClass("d-none")) {
            ;
            $(".toggle_image").removeClass("right_rotation");
            $(".toggle_image").addClass("left_rotation");
        } else {
            $(".toggle_image").removeClass("left_rotation");
            $(".toggle_image").addClass("right_rotation");
        }

        $(".for_login").toggleClass("d-none");
        $(".for_registration").toggleClass("d-none");
        $(".for_forgot_password").addClass("d-none");
    });

    $(".forgot_btn").click(function () {
        $('#login_captcha').html('');
        $(".for_login, .for_registration, .divider-var, .gmail-btn").addClass("d-none");
        $(".for_forgot_password").removeClass("d-none");
    });
    $(".back_signin").click(function () {
        $('#login_captcha').html('');
        $(".for_forgot_password").addClass("d-none");
        $(".for_login, .divider-var, .gmail-btn").removeClass("d-none");

    });

    $(".ignore_error_popup").click(function () {
        $("#error_modal").css({
            display: 'none'
        });
    });
    $(".cancel_sub_btn").click(function () {
        $("#error_title").text("Successfully Cancelled");
        $("#error_detail").text("Your account has been cancelled");
        $(".ignore_error_popup").text("Close");
        $(".error-footer").addClass("d-none");
        $(".just-ignore").removeClass("d-none");
    });

    $(".close_error_popup_btn").click(function () {
        $("#login_Modal").css({
            display: 'none'
        });
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="_token"]').attr("content"),
            },
        });
        $.ajax({
            type: "POST",
            url: BASE_URL + "delete-payment-cookie",
            data: {

            },
            success: function (response) {

            }
        });
    });
    $("#reset_password_btn").click(function () {
        if (sentAjaxRequest === true) return false;
        $("#f_email").removeClass("error-field");
        $("#forgot_email_error, #forgot_success").text("");
        var email = $("#f_email").val();
        if (email.length == 0) {
            $("#forgot_email_error").text("Email address required");
            $("#f_email").addClass("error-field");
            response_fun();
            return false;
        }
        if (!isEmail(email)) {
            $("#forgot_email_error").text("Invalid email address");
            $("#f_email").addClass("error-field");
            response_fun();
            return false;
        }
        if (forgot_password_request) {
            return false;
        }
        forgot_password_request = true;
        $("#f_email").attr("readonly", true);
        $("#reset_password_btn").css({
            background: "#0984e3b8"
        });
        sentAjaxRequest = true;
        with_cloudflare_captcha(false, (Date.now() / 1000), forgot_password_function, 'light', '#login_captcha');
    });
    $('#toggleBtn').click(function () {
        $('#url').toggleClass('d-none');
    });
    const forgot_password_function = (hash, token, body) => {
        $.ajax({
            url: BASE_URL + "emd/forgot-password",
            method: "POST",
            data: {
                email: $("#f_email").val(),
                _token: $("meta[name='_token']").attr("content"),
                emd_captcha_1: hash,
                emd_captcha_2: token,
                emd_captcha_3: (Date.now() / 1000),
                emd_is_tool_premium: 0
            },
            success: function (response) {
                sentAjaxRequest = false;
                if (response.status == true) {
                    $("#f_email").removeAttr("readonly");
                    $("#f_email").val("");
                    $("#forgot_email_error").text("");
                    $("#reset_password_btn").css({
                        background: "#0984e3"
                    });
                    $("#forgot_success").text(response.mess);
                    forgot_password_request = false;
                } else {
                    $("#forgot_success").text("");
                    $("#f_email").removeAttr("readonly");
                    $("#f_email").addClass("error-field");
                    $("#reset_password_btn").css({
                        background: "#0984e3"
                    });
                    $("#forgot_email_error").text(response.mess);
                    forgot_password_request = false;
                }
                response_fun();
            },
            error: function () {
                sentAjaxRequest = false;
            }
        });
    }
    function response_fun() {
        setTimeout(function () {
            $("#login_error").text("");
            $("#login_success").text("");
            $("#login_email_error").text("");
            $("#login_password_error").text("");
            $("#register_error").text("");
            $("#register_success").text("");
            $("#register_name_error").text("");
            $("#register_email_error").text("");
            $("#register_password_error").text("");
            $("#forgot_email_error").text("");
            $("#forgot_success").text("");
            $("#r_name, #r_email, #r_password, #l_email, #l_password, #f_email").removeClass("error-field");
        }, 6000);
    }

    const popuploginBtnShadowRoot = document
        .querySelector("#popuploginBtnShadowRoot")
        .attachShadow({
            mode: "closed"
        });
    const pupupLoginBtnWrap = document.createElement("button");
    $(pupupLoginBtnWrap).html("Login");
    const loginBtnStyle = {
        background: "#0984e3",
        border: "none",
        color: "#F0F0F0",
        width: "100%",
        borderRadius: "5px",
        cursor: "pointer",
        height: "35px",
        margin: "10px auto"
    };
    Object.assign(pupupLoginBtnWrap.style, loginBtnStyle);
    pupupLoginBtnWrap.addEventListener("click", (e) => {
        if (sentAjaxRequest === true) return false;
        // login_account();
        $("#l_email, #l_password").removeClass("error-field");
        var email = $("#l_email").val();
        var password = $("#l_password").val();
        // var payment_link = $(".payment_link").val();
        if (email.length == 0) {
            $("#login_email_error").text("Email address required");
            $("#l_email").addClass("error-field");
            response_fun();
            return false;
        }
        if (password.length == 0) {
            $("#login_password_error").text("Password required");
            $("#l_password").addClass("error-field");
            response_fun();
            return false;
        }
        if (!isEmail(email)) {
            $("#login_email_error").text("invalid email address");
            $("#l_email").addClass("error-field");
            response_fun();
            return false;
        }
        if (password.length < 8) {
            $("#login_password_error").text("Min 8 characters required");
            $("#l_password").addClass("error-field");
            response_fun();
            return false;
        }
        $(pupupLoginBtnWrap).html("Loging in...");
        sentAjaxRequest = true;
        with_cloudflare_captcha(false, (Date.now() / 1000), login_account, 'light', '#login_captcha');
    });
    popuploginBtnShadowRoot.appendChild(pupupLoginBtnWrap);

    const popupRegBtnShadowRoot = document
        .querySelector("#popupRegBtnShadowRoot")
        .attachShadow({
            mode: "closed"
        });
    const popupRegBtnWrap = document.createElement("button");
    $(popupRegBtnWrap).html("Register");
    const regBtnStyle = {
        background: "#0984e3",
        border: "none",
        color: "#F0F0F0",
        width: "100%",
        borderRadius: "5px",
        cursor: "pointer",
        height: "35px"
    };
    Object.assign(popupRegBtnWrap.style, regBtnStyle);
    popupRegBtnWrap.addEventListener("click", (e) => {
        if (sentAjaxRequest === true) return false;
        // register_account();
        $("#r_name, #r_email, #r_password").removeClass("error-field");
        var name = $("#r_name").val();
        var email = $("#r_email").val();
        var password = $("#r_password").val();
        var payment_link = $(".payment_link").val();
        if (name.length == 0) {
            $("#register_name_error").text("Name required");
            $("#r_name").addClass("error-field");
            response_fun();
            return false;
        }
        if (email.length == 0) {
            $("#register_email_error").text("Email address required");
            $("#r_email").addClass("error-field");
            response_fun();
            return false;
        }
        if (password.length == 0) {
            $("#register_password_error").text("Password required");
            $("#r_password").addClass("error-field");
            response_fun();
            return false;
        }
        if (name.length < 3) {
            $("#register_name_error").text("Min 3 characters required");
            $("#r_name").addClass("error-field");
            response_fun();
            return false;
        }
        if (!isEmail(email)) {
            $("#register_email_error").text("invalid email address");
            $("#r_email").addClass("error-field");
            response_fun();
            return false;
        }
        if (password.length < 8) {
            $("#register_password_error").text("min 8 char password");
            $("#r_password").addClass("error-field");
            response_fun();
            return false;
        }
        $(popupRegBtnWrap).html("Registering...");
        sentAjaxRequest = true;
        with_cloudflare_captcha(false, (Date.now() / 1000), register_account, 'light', '#login_captcha');
        // with_cloudflare_captcha(false, (Date.now() / 1000), captchaVerifyReg, 'light', '#register_captcha');
    });
    popupRegBtnShadowRoot.appendChild(popupRegBtnWrap);

    const login_account = (hash, token, body) => {
        var email = $("#l_email").val();
        var password = $("#l_password").val();
        const plan_id = $(".plan-id").val();
        const plan_code = $(".plan-code").val();
        // $(".coupon-code").val();
        $.ajax({
            url: BASE_URL + "emd/login/web",
            method: "POST",
            data: {
                email,
                password,
                plan_id,
                plan_code,
                _token: $("meta[name='_token']").attr("content"),
                emd_captcha_1: hash,
                emd_captcha_2: token,
                emd_captcha_3: (Date.now() / 1000),
                emd_is_tool_premium: 0
            },
            success: function (response) {
                sentAjaxRequest = false;
                if (response.status) {
                    $('#login_Modal').hide();
                    $("#login_success").text(response.mess);
                    if (response.checkout_url) {
                        window.open(response.checkout_url, '_blank');
                        location.reload();
                        return;
                    }
                    location.reload();
                    // window.location.reload(); // Does some issues in UAM
                    // location.href = location.href;

                } else {
                    // $("#login_error").text(response[1]);
                    $("#l_email, #l_password").addClass("error-field");
                    $("#login_error").text("Incorrect email or password");
                    $(pupupLoginBtnWrap).html("Login");
                }
                response_fun();
            },
            error: function () {
                sentAjaxRequest = false;
            }
        });
    }

    const register_account = (hash, token, body) => {
        var name = $("#r_name").val();
        var email = $("#r_email").val();
        var password = $("#r_password").val();
        var payment_link = $(".payment_link").val();
        const plan_id = $(".plan-id").val();
        const plan_code = $(".plan-code").val();
        $.ajax({
            url: BASE_URL + "emd/register/web",
            method: "POST",
            data: {
                name,
                email,
                password,
                plan_id,
                plan_code,
                emd_captcha_1: hash,
                emd_captcha_2: token,
                emd_captcha_3: (Date.now() / 1000),
                emd_is_tool_premium: 0,
                '_token': $("meta[name='_token']").attr("content"),
            },
            success: function (response) {
                sentAjaxRequest = false;
                if (response.status) {
                    $("#register_success").text(response[1]);
                    if (response.checkout_url) {
                        window.open(response.checkout_url, '_blank');
                        location.reload();
                        return;
                    }
                    // window.location.reload(); // Does some issues in UAM
                    location.reload();
                    // location.href = location.href;
                } else {
                    // $("#register_error").text(response[1]);
                    $("#r_email").addClass("error-field");
                    $("#register_error").text(response.mess);
                    $(popupRegBtnWrap).html("Register");
                }
                response_fun();
            },
            error: function () {
                sentAjaxRequest = false;
            }
        });
    }
    $('.price-box').on('click', activePriceBox)
    // $(".price-box.monthly_field")[0].click();
});
const activePriceBox = (e) => {
    $('.price-box').removeClass('active-price-box');
    $(e.currentTarget).addClass('active-price-box');
    const id = $(e.currentTarget).attr('data-id');
    const code = $(e.currentTarget).attr('data-code');
    const plan = $(e.currentTarget).attr('data-plan');
    const currentPlan = $(e.currentTarget).attr('data-plan');
    $('.planCheck').prop('checked', false);
    $('#' + currentPlan).prop('checked', true);
    if (code && id) {
        $('.login_btn').attr('data-id', id);
        $('.login_btn').attr('data-code', code);
        const values = {
            weekly: "2.5K",
            monthly: "10K",
            yearly: "60K"
        };
        $('.number_of_images').each(function () {
            $(this).html(function (_, html) {
                return html.replace(/\d+(\.\d+)?[kK]/, values[plan]);
            });
        });
    }
    const checkoutURL = generateCheckoutLink(code, id, USER_ID);
    $('.checkout_url').attr('href', checkoutURL)
}
function generateCheckoutLink(planCode = 91113, planID = 35, User_ID = 0) {
    // Create the query parameters object
    const queryParams = {
        'products[1][id]': planCode,
        'page-template': 16845,
        'language': 'en',
        // 'currency': 'USD',
        // 'payment-method': 14,
        'x-pid': planID,
        'x-uid': User_ID
    };
    // Convert the query parameters object into a query string
    const queryString = new URLSearchParams(queryParams).toString();

    // Construct the full URL
    const baseLink = 'https://store.payproglobal.com/checkout';
    return decodeURIComponent(`${baseLink}?${queryString}`);
}
const decodeHTMLEntities = (text) => {
    var doc = new DOMParser().parseFromString(text, 'text/html');
    return doc.body.textContent || "";
}

$(document).on('click', function (e) {

    if ($(e.target).closest('.mobile-nav-dropdown').length && !$(e.target).closest('.lang-dropdown-click').length && !$(e.target).closest('.account-dropdown-click').length) {
        $(".mobile-nav-dropdown").slideUp();
    }
});
const toggle_menubar = (e) => {
    $(".mobile-nav-dropdown").slideToggle();
};

const check_adblocker = (e) => {
    return false;
    if (IS_PREMIUM == 1) {
        return false;
    }
    if (env != "production") {
        return false;
    }
    if (detectadsbocker == true) {
        $(".ad_blocker").css("display", "flex");
        return true;
    } else {
        return false;
    }
}
const base64CheckImageExists = (base64Data, callback) => {
    var img = new Image();
    img.crossOrigin = 'Anonymous';
    img.onload = function () {
        callback(true);
    };
    img.onerror = function () {
        callback(false);
    };
    img.src = base64Data;
}

const checkIfImageExists = (url, callback) => {
    const img = new Image();
    img.src = url;
    if (img.complete) {
        callback(true);
    } else {
        img.onload = () => {
            callback(true);
        };
        img.onerror = () => {
            callback(false);
        };
    }
}
const imageUrlToFileList = async (imageUrl) => {
    const fileList = new DataTransfer();
    let response;
    try {
        response = await fetch(imageUrl);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
    } catch (e) {
        const formData = new FormData();
        const csrfToken = $('meta[name="_token"]').attr('content');
        formData.append('imageUrl', imageUrl);
        formData.append('_token', csrfToken);
        response = await fetch(BASE_URL + 'fetch-file', {
            method: 'POST',
            body: formData
        });
    }
    const blob = await response.blob();
    const file = new File([blob], 'link_file.' + (blob.type).split("/").pop(), { type: blob.type });
    fileList.items.add(file);
    return [...fileList.files];
};

const displayError = (imgURL, errorTitle, errorDetailId, typeError = false) => {

    $("#error_image").attr('src', imgURL);
    $("#error_title").text($(errorTitle).val());
    $("#error_detail").text($(IS_PREMIUM ? errorDetailId.premium : errorDetailId.default).val());
    $(".error-footer").addClass("d-none");
    $(".ignore-premium").removeClass("d-none");
    if (typeError) {
        $('.popup-pro-plan').hide();
        $('#popup-go-pro-btn').hide();
        $('#header-backgroup').css('display', 'block');
        $('.error_title-popup').css('text-align', 'center');
        $('.error_detail-popup').css({ 'text-align': 'center', 'margin-top': '10px' });
    }
    else {
        $('.price.monthly_field.price-box.p-relative').trigger('click');
        $('.price.monthly_field.price-box.p-relative').addClass('active-price-box');
        $('#header-backgroup').css('display', 'none');
        $('.popup-pro-plan').show();
        $('#popup-go-pro-btn').show();
        $('.error_title-popup').css('text-align', 'unset');
        $('.error_detail-popup').css({ 'text-align': 'unset', 'margin-top': 'unset' });
    }
    $("#error_modal").css({ display: 'block' });
}

const openImageModal = async (imageUrl) => {
    await loadScript(scriptsToRequire.cropper.src, scriptsToRequire.cropper.id);
    await loadScript(scriptsToRequire.cropperCSS.src, scriptsToRequire.cropperCSS.id, true);

    $("#fullImage").attr("src", imageUrl);

    // Destroy the previous cropper instance if it exists
    if (cropper) {
        cropper.destroy();
    }

    $("#imageModal").css({
        display: "flex"
    });

    cropper = new Cropper(document.getElementById('fullImage'), {
        dragMode: 'crop',
        autoCropArea: 0.7,  // Ensures the crop box covers the entire image initially
        restore: false,
        guides: false,
        center: true,  // Center the image in the crop box
        highlight: true,
        cropBoxMovable: true,
        cropBoxResizable: true,
        toggleDragModeOnDblclick: false,
        viewMode: 1,  // Ensures the image fills the crop box without showing empty space
        responsive: true,  // Adjusts the cropper on window resize
        background: true,  // Disable the checkerboard background (optional)
    });


};

const dataURItoBlob = (dataURI) => {
    const byteString = atob(dataURI.split(",")[1]);
    const mimeString = dataURI.split(",")[0].split(":")[1].split(";")[0];
    const ab = new ArrayBuffer(byteString.length);
    const ia = new Uint8Array(ab);

    for (let i = 0; i < byteString.length; i++) {
        ia[i] = byteString.charCodeAt(i);
    }

    return new Blob([ab], { type: mimeString });
}

(() => {
    $("html").on("dragover", function (e) {
        e.preventDefault();
        e.stopPropagation();
    });

    $("html").on("drop", function (e) {
        e.preventDefault();
        e.stopPropagation();
    });
    $(".upload-area , .selected-result").on("dragenter", function (e) {
        e.stopPropagation();
        e.preventDefault();
        $(".upload-area").css({
            'background-color': "#f3f3f3"
        });
    });
    $(".upload-area, .selected-result").on("dragleave", function (e) {
        e.stopPropagation();
        e.preventDefault();
        $(".upload-area").css({
            'background-color': "white"
        });
    });

    // Drag over
    $(".upload-area, .selected-result").on("dragover", function (e) {
        e.stopPropagation();
        e.preventDefault();
        $(".upload-area").css({
            'background-color': "#f3f3f3"
        });
    });
    // Drop
    $(".upload-area, .selected-result").on("drop", function (e) {
        e.stopPropagation();
        e.preventDefault();
        $(".upload-area").css({
            'background-color': "white"
        });
        if (check_adblocker()) {
            return;
        }
        let files = e.originalEvent.dataTransfer.files;
        if (files.length > 0) {
            appendFilesToArray(files);
        }
    });
})();

$('.emoji').click(function () {
    $('.emoji').removeClass('active');
    $(this).addClass('active');
})
$('.main-emoji').click(function () {
    const emojiId = $(this).data("id");
    $(".main-emoji").removeClass("active");
    $('#feedbackTextarea').val($('#feedbackTextarea').val().trim());
    $(this).addClass("active");
    $('.emoji[data-id="' + emojiId + '"]').addClass("active");
    $("#feedbackModal").css({
        display: 'block'
    });

});

// Handle submit button click inside the modal
$('#submit_feedback').click(function () {
    const feedbackText = $('#feedbackTextarea').val();
    const activeEmoji = $(".emoji.active").data("id");

    // Check if an emoji is selected
    if (activeEmoji) {
        ajaxRatingSave(activeEmoji, feedbackText);
    } else {
        alert("add rating before submitting.");
    }
});

// Function to send rating through AJAX
const ajaxRatingSave = (rating, feedbackText = null) => {
    const csrfToken = $('meta[name="_token"]').attr('content');
    $.ajax({
        url: '/submit-rating',
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken
        },
        data: { rating: rating, feedback: feedbackText },
        success: function (response) {
            if (response.error) {
                $('.err_feedback_msg').html(response.error);
                return false;
            }
            // Close the feedback modal on success
            $("#feedbackModal").css({
                display: 'none'
            });
            $('#feedbackTextarea').val('');
            $(".emoji , main-emoji").removeClass("active");
            $("#feedbackSuccessModal").css({
                display: 'block'
            });
            $('.feedback-section').fadeOut();

        },
        error: function (error) {
            console.error('Error submitting rating:', error);
            $('.err_feedback_msg').html('Error Occured');
        }
    });
}

// Handle close button click
$('.close_feed_modal').click(function () {
    $("#feedbackModal").css({
        display: 'none'
    });
    $('#feedbackTextarea').val('');
    $(".emoji , main-emoji").removeClass("active");
});
// Handle close button click
$('.close_feed_success_modal_btn').click(function () {
    $("#feedbackSuccessModal").css({
        display: 'none'
    });
});

// ============================================================
// EXTRA JS GENERAL
// ============================================================

const isEmail = (email) => {
    var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
    return regex.test(email);
}

window.onclick = function (event) {
    if (!event.target.matches('.lang-dropdown-click')) {
        var dropdowns = document.getElementsByClassName("dropdown-content");
        for (var i = 0; i < dropdowns.length; i++) {
            var openDropdown = dropdowns[i];
            if (openDropdown.classList.contains('active')) {
                openDropdown.classList.remove('active');
            }
        }
    }
}

window.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        var dropdowns = document.getElementsByClassName("dropdown-content");
        for (var i = 0; i < dropdowns.length; i++) {
            var openDropdown = dropdowns[i];
            if (openDropdown.classList.contains('active')) {
                openDropdown.classList.remove('active');
            }
        }
    }
});
// Function to read text from various file types and return as a Promise
const getTextFromFile = (file) => {
    // Ensure we return a Promise that resolves with the extracted text
    return new Promise((resolve, reject) => {
        if (file.type === 'text/plain' || file.type === '') {
            // Plain text file
            readTextFile(file).then(resolve).catch(reject);
        } else if (file.type === 'application/pdf') {
            // PDF file
            readPdfFile(file).then(resolve).catch(reject);
        } else if (file.type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document') {
            // DOCX file (using Mammoth)
            readDocumentFile(file).then(resolve).catch(reject);
        } else if (file.type === "application/msword") {
            const formData = new FormData();
            formData.append("file", file);
            promiseReadFile(formData).then(resolve).catch(reject);
        }
        else {
            // Unsupported file type
            reject(new Error('Unsupported file type'));
        }
    });
}
const readFile = (file) => {
    return new Promise((resolve, reject) => {
        const fileSize = (file.size / 1048576).toFixed(2);
        if (fileSize >  (maxFileSize ?? 5)) {
            const limitExcedErrorTitleId = "#imageSizeExcedErrorTitle";
            const limitExcedErrorDetailIds = {
                premium: "#imageSizeExcedPremiumErrorDetail",
                default: "#imageSizeExcedErrorDetail"
            };
            displayError(imageSizeUrl, limitExcedErrorTitleId, limitExcedErrorDetailIds);
            reject();
        }

        var fileName = file.name;
        var fileExtension = fileName.substr(fileName.lastIndexOf(".") + 1);
        const allowedExtensions = ["txt", "pdf", "docx", "doc"];
        if (allowedExtensions.includes(fileExtension)) {
            getTextFromFile(file)
                .then((text) => {
                    resolve(text);
                })
                .catch((error) => {
                    console.error('Error reading file:', error);
                    reject(error);
                });
        } else {
            alert("File Type Not Allowed");
            reject();
        }
    });
};


const promiseReadFile = (formdata) => {
    return new Promise((resolve, reject) => {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
            }
        });

        $.ajax({
            url: BASE_URL + 'read-file',
            type: 'POST',
            data: formdata,
            contentType: false,
            processData: false,
            success: function (response) {
                try {
                    // let result = stripHtml(response) || response;
                    resolve(response); // Resolve the Promise with the result
                } catch (error) {
                    reject(error); // Reject the Promise if an error occurs
                }
            },
            error: function (xhr, textStatus, errorThrown) {
                reject(textStatus); // Reject the Promise with the error message
            }
        });
    });
};

// Function to read text from a plain text file
const readTextFile = (file) => {
    return new Promise((resolve, reject) => {
        var reader = new FileReader();
        reader.onload = function (event) {
            const textContent = event.target.result;
            resolve(textContent);
        };
        reader.onerror = function () {
            reject(new Error('Error reading text file'));
        }
        reader.readAsText(file);
    });
}

// Function to read text from a PDF file
const readPdfFile = (file) => {
    // https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.min.js
    return new Promise((resolve, reject) => {
        var reader = new FileReader();
        reader.onload = function (event) {
            var typedarray = new Uint8Array(event.target.result);
            pdfjsLib.getDocument(typedarray).promise.then(function (pdf) {
                const pagesPromises = [];
                for (let i = 1; i <= pdf.numPages; i++) {
                    pagesPromises.push(getPageText(i, pdf));
                }
                Promise.all(pagesPromises).then(function (pagesText) {
                    resolve(pagesText.join("\n\n"));
                }).catch(reject);
            }).catch(reject);
        };
        reader.onerror = function () {
            reject(new Error('Error reading PDF file'));
        }
        reader.readAsArrayBuffer(file);
    });
}

const readDocumentFile = (file) => {
    // https://cdnjs.cloudflare.com/ajax/libs/mammoth/1.4.2/mammoth.browser.min.js
    return new Promise((resolve, reject) => {
        var reader = new FileReader();
        reader.onload = function (event) {
            var arrayBuffer = event.target.result;
            mammoth.extractRawText({ arrayBuffer: arrayBuffer })
                .then(function (result) {
                    var text = result.value; // The raw text
                    resolve(text);
                })
                .catch(function (err) {
                    reject(new Error('Error extracting text from DOCX file: ' + err));
                });
        };
        reader.onerror = function () {
            reject(new Error('Error reading DOCX file'));
        }
        reader.readAsArrayBuffer(file);
    });
}


const getPageText = (pageNum, PDFDocumentInstance) => {
    return PDFDocumentInstance.getPage(pageNum).then(function (pdfPage) {
        return pdfPage.getTextContent().then(function (textContent) {
            var textItems = textContent.items;
            var finalString = "";
            for (var i = 0; i < textItems.length; i++) {
                var item = textItems[i];
                finalString += item.str + " ";
            }

            return finalString;
        });
    });
}