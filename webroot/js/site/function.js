$(document).ready(function() {
    var ourStoryH = $('.ourStory .img').height();
    $('.ourStory .tableOut').css('height', ourStoryH);
    var chatezyH = $('.chatezySM .img').height();
    $('.chatezySM .tableOut').css('height', chatezyH);
    var headerH = $('header').height();
    $('.mainCon').css('paddingTop', headerH);
    var footerH = $('footer').height();
    $('.mainCon').css('paddingBottom', footerH);
    var maxHeight = 0;
    $(".stakingAffiliate .textBox").each(function() {
        if ($(this).height() > maxHeight) {
            maxHeight = $(this).height();
        }
    });
    $(".stakingAffiliate .textBox").height(maxHeight);
    $(window).resize(function() {
        var ourStoryH = $('.ourStory .img').height();
        $('.ourStory .tableOut').css('height', ourStoryH);
        var chatezyH = $('.chatezySM .img').height();
        $('.chatezySM .tableOut').css('height', chatezyH);
        var headerH = $('header').height();
        $('.mainCon').css('paddingTop', headerH);
        var footerH = $('footer').height();
        $('.mainCon').css('paddingBottom', footerH);
        var maxHeight = 0;
        $(".stakingAffiliate .textBox").each(function() {
            if ($(this).height() > maxHeight) {
                maxHeight = $(this).height();
            }
        });
        $(".stakingAffiliate .textBox").height(maxHeight);
    });
    wow = new WOW({
        boxClass: 'wow',
        animateClass: 'animated',
        offset: 0,
        mobile: true,
        live: true
    })
    wow.init();
    $(document).mouseup(function(e) {
        var container = $(".showMobMenu");
        var container1 = $(".menuLink");
        var container2 = $(".menuLink *");
        if (!container.is(e.menuLink) && !container2.is(e.target) && !container.is(e.target) && !container1.is(e.target) && container.has(e.target).length === 0) {
            container1.stop().removeClass("active");
            $(".showMobMenu").removeClass("active");
        }
    });
    $(".showMobMenu").click(function() {
        $('.menuLink').removeClass("active");
        if ($(this).hasClass("active")) {
            $(".showMobMenu").removeClass("active");
            $(this).next(".menuLink").removeClass("active");
        } else {
            $(".showMobMenu").removeClass("active");
            $(this).addClass("active");
            $(this).next(".menuLink").addClass("active");
        }
    });
    $(".login-btn").click(function() {
        $("#second_step_login").hide();
        $("#login-popup-market-place").fadeOut(300);
        $("#login_verification_code").val("");
        $("#user_id").val(0);
        $("#login-form")[0].reset();
        $("#user_login_form").show();
        $("#signup-popup").fadeOut(300);
        $("#login-popup").fadeIn(300);
        $(".black-bg#login-popup").fadeIn(300);
        $("body").addClass("hidden");
    });
    /* added by niraj lal rahi */
    $("#user_login_market_place").click(function() {
        $(".black-bg#login-popup").fadeOut(300);
        $("#second_step_login").hide();
        $("#login_verification_code").val("");
        $("#user_id").val(0);
        $("#login-form")[0].reset();
        $("#user_login_form").show();
        $("#signup-popup").fadeOut(300);
        $("#login-popup-market-place").fadeIn(300);
        //$(".black-bg#login-popup").fadeIn(300);
        $("body").addClass("hidden");
    });
    $(".forgot-btn").click(function() {
        $("#forget_password")[0].reset();
        $("#forget_msg").text("");
        $("#login-popup").fadeOut(300);
        $("#forgot-popup").fadeIn(300);
        $(".black-bg#forgot-popup").fadeIn(300);
        $("body").addClass("hidden");
    });
    $(".signup-btn").click(function() {
        $("#2FA_msg").html("Sign up to start your session");
        $("#second_step").css("display", "none");
        $("#login-popup").fadeOut(300);
        $("#signup-popup").fadeIn(300);
        $("#forgot-popup").fadeOut(300);
        $(".black-bg#signup-popup").fadeIn(300);
        $("body").addClass("hidden");
    });
    $(".close-btn").click(function() {
        $("#login-popup-market-place").fadeOut(300); //added by niraj lal rahi
        $("#registerForm")[0].reset();
        $("#user_register_form").show();
        $(".text-center").show();
        $("#register_welcome_msg").html("SIGN UP").show();
        $("#login-popup").fadeOut(300);
        $("#forgot-popup").fadeOut(300);
        $("#signup-popup").fadeOut(300);
        $("#video-popup").fadeOut(300);
        $("#join-our-team").fadeOut(300);
        $(".black-bg#login-popup").fadeOut(300);
        $("body").removeClass("hidden");
    });
    $(".joinTeam").click(function() {
        $("#join-our-team").fadeIn(300);
        $("#join_form").show();
        $("#join_success_msg").css("display", "none");
        $("#user_join_form")[0].reset();
        $("body").addClass("hidden");
    });
    $(document).click(function() {
        $(".dropdownA").fadeOut();
        $(".caretNW").fadeOut();
    });
    $(".dropdownClickCaretICO").click(function(e) {
        e.stopPropagation();
        $(".dropdownA").slideToggle();
        $(".caretNW").slideToggle();
    });
    $(".dropdownA li").click(function() {
        $(".dropdownA").fadeOut();
        $(".caretNW").fadeOut();
        $(".menuLink").removeClass("active");
        $(".showMobMenu").removeClass("active");
    });
});
