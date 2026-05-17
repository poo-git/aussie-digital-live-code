<!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
        <meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0">
        <title>Aussie Digital - Rewriting the Future of E-Commerce on Blockchain</title>
        <link rel="shortcut icon" href="/img/favicon.ico" type="image/x-icon">
        <!--[if IE]>
        <script src="js/html5.js"></script>
        <script src="js/placeholder.js"></script>
        <![endif]-->
        <?php
        echo $this->Html->css([
            'promotion/stylesheet.css',
            'promotion/responsive.css',
            'promotion/animate.css'
        ]);
        ?>
    </head>

    <body>
        <div class="main-cont">
            <!--Start Header-->
            <header>
                <div class="container">
                    <div class="headerInn clearfix">
                        <div class="header-Left"><a href="#"><img src="/images/logo.png" alt=""></a></div>
                        <div class="header-Right">
                            <a href="https://www.facebook.com/aussiedigital/" target="_blank"><img src="/images/social-icon1.png" alt=""></a>
                            <a href="https://twitter.com/aussie_digital" target="_blank"><img src="/images/social-icon2.png" alt=""></a>
                            <a href="https://bitcointalk.org/index.php?topic=4469503" target="_blank"><img src="/images/social-icon3.png" alt=""></a>
                            <a href="https://t.me/aussiedigital" target="_blank"><img src="/images/social-icon4.png" alt=""></a>
                        </div>
                    </div>
                </div>
            </header>
            <!--End Header-->
            <!--Start Banner-->
            <section class="bannerBx">
                <div id="particle-canvas"></div>
                <div class="bannerInn">
                    <div class="container clearfix">
                        <div class="banner_left wow fadeInLeft" data-wow-delay="0.5s">
                            <div class="bannerHd">
                                <strong>AUD TOKEN SALE <span>COMING SOON</span></strong>
                                <span>AUDcoins are coming your way at a 30% discount</span>
                            </div>
                            <div class="bannerCont">
                                <strong>Pre-book and get a <span>30% Bonus</span></strong>
                                <p>Aussie Digital is about to change the face of your small retail business. First off, this ecosystem will shift your shop online. And it’ll make sure that the shift is quick and affordable. Then, you can use other in-platform services for growing your shop into a powerful retail brand. You’ll have to use AUDcoins to pay for these services. That brings us to AUDcoin—it’s Aussie Digital’s native crypto coin and a robust store of value. Since this idea is to completely transform retail, Aussie Digital should have a solid team. And it does have one. This team includes experts from different walks of life—import, export, cryptocurrency, blockchain, stocks, business development training, and whatnot.
                                </p>
                                <p>So be part of Aussie Digital. Be part of a retail revolution. And joining the revolution is as simple as filling this form on your right.</p>
                            </div>
                        </div>
                        <div class="bannerFrmBx wow fadeInRight" data-wow-delay="0.5s">
                            <div class="banner_frmHd">Sign up here</div>
                            <?php echo $this->Form->create('promotion_contact', ['url' => '/contact-promotion', "id" => "promotion-contact-form"]); ?>
                            <input type="hidden" name="social_id" id="social_id" value="<?php echo $id; ?>">
                            <div class="frmBx">
                                <input type="text" name="name" class="signupInp" placeholder="Name">
                            </div>
                            <div class="frmBx">
                                <input type="text" name="email" class="signupInp" placeholder="Email">
                            </div>
                            <div class="frmBx">
                                <textarea name="about" class="TxtareaInp" placeholder="About"></textarea>
                            </div>
                            <div class="frmBx">
                                <button id="submit_pre_book" type="submit" name="button" class="signupBtn">Pre-Book Now!</button>
                            </div>
                            <div id="msg"></div>
                            </form>
                            <div class="frmNote">
                                <span>Your Privacy is important to us.</span> 
                                <span>We'll never share your information.</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!--<div class="downarrow"><img src="images/dow-arrow.png" alt=""></div>-->
            </section>
            <!--End Banner-->
            <!--Start Mid section-->
            <section class="midSecBx">
                <div class="container">
                    <div class="mainHd wow fadeInTop" data-wow-delay="0.5s">OUR PLATFORMS</div>
                    <div class="platformList">
                        <ul class="clearfix">
                            <li class="wow fadeInLeft" data-wow-delay="0.5s">
                                <i><span>Tradedo</span></i>
                                <span>It’s a robust cryptocurrency exchange that’s designed in a way that even first-timers can trade cryptos just like a pro.</span>
                            </li>
                            <li class="wow fadeInUp" data-wow-delay="0.5s">
                                <i><span>Tradezy</span></i>
                                <span>Trading is getting simpler and more interesting with Tradezy. It’s an Amazon-styled store that’ll make your shop an online brand.</span>
                            </li>
                            <li class="wow fadeInRight" data-wow-delay="0.5s">
                                <i><span>Rewards</span></i>
                                <span>It’s a reward program that builds the loyalty of your shoppers. The best part—rewards are given by Aussie Digital, and not you.</span>
                            </li>
                            <li class="wow fadeInLeft" data-wow-delay="0.5s">
                                <i><span>Chatezy</span></i>
                                <span>Want to find new buyers? Or simply want to meet sellers like you? In either of the cases, Chatezy is the social media channel for you.</span>
                            </li>
                            <li class="wow fadeInDown" data-wow-delay="0.5s">
                                <i><span>Advertising</span></i>
                                <span>Finding the right buyers and connecting with them get a whole lot simpler with Aussie Digital’s internal advertising platform.</span>
                            </li>
                            <li class="wow fadeInRight" data-wow-delay="0.5s">
                                <i><span>B2B Platform</span></i>
                                <span>It’s the future of international trade where you can form buying groups and meet large minimum order quantities of big manufacturers.</span>
                            </li>

                        </ul>
                    </div>
                </div>
                <!--<div class="downarrow"><img src="images/dow-arrow.png" alt=""></div>-->
            </section>
            <!--End Mid Section-->
            <!--start Media Partners-->
            <section class="mediapartBg">
                <div class="container">
                    <div class="mainHd wht wow fadeInUp" data-wow-delay="1s">MEDIA PARTNERS</div>
                    <div class="mediapartList wow fadeInDown" data-wow-delay="1s">
                        <ul>
                            <li><img src="/images/media-icon1.png" alt=""></li>
                            <li><img src="/images/media-icon2.png" alt=""></li>
                            <li><img src="/images/media-icon3.png" alt=""></li>
                            <li><img src="/images/media-icon4.png" alt=""></li>
                            <li><img src="/images/media-icon5.png" alt=""></li>
                            <li><img src="/images/media-icon6.png" alt=""></li>
                            <li><img src="/images/media-icon7.png" alt=""></li>
                            <li><img src="/images/media-icon8.png" alt=""></li>
                            <li><img src="/images/media-icon9.png" alt=""></li>
                            <li><img src="/images/media-icon10.png" alt=""></li>
                            <li><img src="/images/media-icon11.png" alt=""></li>
                            <li><img src="/images/media-icon12.png" alt=""></li>
                            <li><img src="/images/media-icon13.png" alt=""></li>
                            <li><img src="/images/media-icon14.png" alt=""></li>
                        </ul>
                    </div>
                </div>
            </section>
            <!--End Media Partners-->
            <!--start INDUSTRY EXPERTS-->
            <section class="industryBg">
                <div class="container">
                    <div class="mainHd wow fadeInUp" data-wow-delay="0.5s">TRUSTED BY INDUSTRY EXPERTS</div>
                    <div class="industryList wow fadeInDown" data-wow-delay="0.5s">
                        <ul class="clearfix">
                            <li><a href="javacsript:void(0)"><img src="/images/industry_experts1.png" alt=""></a></li>
                            <li><a href="javacsript:void(0)"><img src="/images/industry_experts2.png" alt=""></a></li>
                            <li><a href="javacsript:void(0)"><img src="/images/industry_experts3.png" alt=""></a></li>
                            <li><a href="javacsript:void(0)"><img src="/images/industry_experts4.png" alt=""></a></li>
                            <li><a href="javacsript:void(0)"><img src="/images/industry_experts5.png" alt=""></a></li>
                            <li><a href="javacsript:void(0)"><img src="/images/industry_experts6.png" alt=""></a></li>
                            <li><a href="javacsript:void(0)"><img src="/images/industry_experts7.png" alt=""></a></li>
                            <li><a href="javacsript:void(0)"><img src="/images/industry_experts8.png" alt=""></a></li>
                            <li><a href="javacsript:void(0)"><img src="/images/industry_experts9.png" alt=""></a></li>
                            <li><a href="javacsript:void(0)"><img src="/images/industry_experts10.png" alt=""></a></li>
                            <li><a href="javacsript:void(0)"><img src="/images/industry_experts11.png" alt=""></a></li>
                            <li><a href="javacsript:void(0)"><img src="/images/industry_experts12.png" alt=""></a></li>
                            <li><a href="javacsript:void(0)"><img src="/images/industry_experts13.png" alt=""></a></li>
                            <li><a href="javacsript:void(0)"><img src="/images/industry_experts14.png" alt=""></a></li>
                            <li><a href="javacsript:void(0)"><img src="/images/industry_experts15.png" alt=""></a></li>
                            <li><a href="javacsript:void(0)"><img src="/images/industry_experts16.png" alt=""></a></li>
                            <li><a href="javacsript:void(0)"><img src="/images/industry_experts17.png" alt=""></a></li>
                            <li><a href="javacsript:void(0)"><img src="/images/industry_experts18.png" alt=""></a></li>
                            <li><a href="javacsript:void(0)"><img src="/images/industry_experts19.png" alt=""></a></li>
                        </ul>
                    </div>
                </div>
            </section>
            <!--End INDUSTRY EXPERTS-->
            <footer class="wow fadeInUp" data-wow-delay="0.5s">2018 <a href="#">aussiedigital.io</a> All rights reserved</footer>
        </div>

        <?php
        echo $this->Html->script([
            'promotion/jquery.min.js',
            'promotion/function.js',
            "https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/jquery.validate.js",
            "https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/additional-methods.js",
        ]);
        ?>

        <script>
            $(document).ready(function () {

                $("#promotion-contact-form").validate({
                    rules: {
                        name: {
                            required: true
                        },
                        email: {
                            required: true,
                            email: true
                        },
                        about: {
                            required: true
                        },
                    },
                    submitHandler: function (form) {
                        $.ajax({
                            url: form.action,
                            type: form.method,
                            data: $(form).serialize(),
                            dataType: 'json',
                            beforeSend: function () {
                                $("#submit_pre_book").attr("disabled", true);
                            },
                            success: function (response) {
                                $("#msg").fadeIn();
                                $("#submit_pre_book").attr("disabled", false);
                                $("#msg").css("text-align", "center");
                                $("#msg").css("background-color", "white");
                                $("#msg").css("padding", "10px");
                                $("#msg").css("padding", "10px");
                                $("#msg").css("margin-bottom", "5px");
                                $("#msg").css("font-weight", "700");
                                if (response.success) {
                                    $("#msg").css("color", "green");
                                } else {
                                    $("#msg").css("color", "red");
                                }
                                $("#msg").html(response.message);
                                
                                setTimeout(function () {
                                    $("#msg").fadeOut();
                                }, 5000);
                            }
                        });
                    }
                });
            });
        </script>
        <script>

            !function (a) {
                var b = "object" == typeof self && self.self === self && self || "object" == typeof global && global.global === global && global;
                "function" == typeof define && define.amd ? define(["exports"], function (c) {
                    b.ParticleNetwork = a(b, c)
                }) : "object" == typeof module && module.exports ? module.exports = a(b, {}) : b.ParticleNetwork = a(b, {})
            }(function (a, b) {
                var c = function (a) {
                    this.canvas = a.canvas, this.g = a.g, this.particleColor = a.options.particleColor, this.x = Math.random() * this.canvas.width, this.y = Math.random() * this.canvas.height, this.velocity = {x: (Math.random() - .5) * a.options.velocity, y: (Math.random() - .5) * a.options.velocity}
                };
                return c.prototype.update = function () {
                    (this.x > this.canvas.width + 20 || this.x < -20) && (this.velocity.x = -this.velocity.x), (this.y > this.canvas.height + 20 || this.y < -20) && (this.velocity.y = -this.velocity.y), this.x += this.velocity.x, this.y += this.velocity.y
                }, c.prototype.h = function () {
                    this.g.beginPath(), this.g.fillStyle = this.particleColor, this.g.globalAlpha = .7, this.g.arc(this.x, this.y, 1.5, 0, 2 * Math.PI), this.g.fill()
                }, b = function (a, b) {
                    this.i = a, this.i.size = {width: this.i.offsetWidth, height: this.i.offsetHeight}, b = void 0 !== b ? b : {}, this.options = {particleColor: void 0 !== b.particleColor ? b.particleColor : "#fff", background: void 0 !== b.background ? b.background : "#1a252f", interactive: void 0 !== b.interactive ? b.interactive : !0, velocity: this.setVelocity(b.speed), density: this.j(b.density)}, this.init()
                }, b.prototype.init = function () {
                    if (this.k = document.createElement("div"), this.i.appendChild(this.k), this.l(this.k, {position: "absolute", top: 0, left: 0, bottom: 0, right: 0, "z-index": 1}), /(^#[0-9A-F]{6}$)|(^#[0-9A-F]{3}$)/i.test(this.options.background))
                        this.l(this.k, {background: this.options.background});
                    else {
                        if (!/\.(gif|jpg|jpeg|tiff|png)$/i.test(this.options.background))
                            return console.error("Please specify a valid background image or hexadecimal color"), !1;
                        this.l(this.k, {background: 'url("' + this.options.background + '") no-repeat center', "background-size": "cover"})
                    }
                    if (!/(^#[0-9A-F]{6}$)|(^#[0-9A-F]{3}$)/i.test(this.options.particleColor))
                        return console.error("Please specify a valid particleColor hexadecimal color"), !1;
                    this.canvas = document.createElement("canvas"), this.i.appendChild(this.canvas), this.g = this.canvas.getContext("2d"), this.canvas.width = this.i.size.width, this.canvas.height = this.i.size.height, this.l(this.i, {position: "relative"}), this.l(this.canvas, {"z-index": "20", position: "relative"}), window.addEventListener("resize", function () {
                        return this.i.offsetWidth === this.i.size.width && this.i.offsetHeight === this.i.size.height ? !1 : (this.canvas.width = this.i.size.width = this.i.offsetWidth, this.canvas.height = this.i.size.height = this.i.offsetHeight, clearTimeout(this.m), void(this.m = setTimeout(function () {
                            this.o = [];
                            for (var a = 0; a < this.canvas.width * this.canvas.height / this.options.density; a++)
                                this.o.push(new c(this));
                            this.options.interactive && this.o.push(this.p), requestAnimationFrame(this.update.bind(this))
                        }.bind(this), 500)))
                    }.bind(this)), this.o = [];
                    for (var a = 0; a < this.canvas.width * this.canvas.height / this.options.density; a++)
                        this.o.push(new c(this));
                    this.options.interactive && (this.p = new c(this), this.p.velocity = {x: 0, y: 0}, this.o.push(this.p), this.canvas.addEventListener("mousemove", function (a) {
                        this.p.x = a.clientX - this.canvas.offsetLeft, this.p.y = a.clientY - this.canvas.offsetTop
                    }.bind(this)), this.canvas.addEventListener("mouseup", function (a) {
                        this.p.velocity = {x: (Math.random() - .5) * this.options.velocity, y: (Math.random() - .5) * this.options.velocity}, this.p = new c(this), this.p.velocity = {x: 0, y: 0}, this.o.push(this.p)
                    }.bind(this))), requestAnimationFrame(this.update.bind(this))
                }, b.prototype.update = function () {
                    this.g.clearRect(0, 0, this.canvas.width, this.canvas.height), this.g.globalAlpha = 1;
                    for (var a = 0; a < this.o.length; a++) {
                        this.o[a].update(), this.o[a].h();
                        for (var b = this.o.length - 1; b > a; b--) {
                            var c = Math.sqrt(Math.pow(this.o[a].x - this.o[b].x, 2) + Math.pow(this.o[a].y - this.o[b].y, 2));
                            c > 120 || (this.g.beginPath(), this.g.strokeStyle = this.options.particleColor, this.g.globalAlpha = (120 - c) / 120, this.g.lineWidth = .7, this.g.moveTo(this.o[a].x, this.o[a].y), this.g.lineTo(this.o[b].x, this.o[b].y), this.g.stroke())
                        }
                    }
                    0 !== this.options.velocity && requestAnimationFrame(this.update.bind(this))
                }, b.prototype.setVelocity = function (a) {
                    return"fast" === a ? 1 : "slow" === a ? .33 : "none" === a ? 0 : .66
                }, b.prototype.j = function (a) {
                    return"high" === a ? 5e3 : "low" === a ? 2e4 : isNaN(parseInt(a, 10)) ? 1e4 : a
                }, b.prototype.l = function (a, b) {
                    for (var c in b)
                        a.style[c] = b[c]
                }, b
            });
            var canvasDiv = document.getElementById('particle-canvas');
            var options = {
                particleColor: '#77bedf',
                background: '#006ea2',
                interactive: true,
                speed: 'fast',
                density: 'high'
            };
            var particleCanvas = new ParticleNetwork(canvasDiv, options);
        </script>
        <?php
        echo $this->Html->script([
            'promotion/wow.min.js'
        ]);
        ?>
        <script>
            new WOW().init();
        </script>
    </body>
</html>
