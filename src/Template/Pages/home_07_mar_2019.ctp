<!--Start Banner -->
<div class="bannerCon">
    <div class="canvas-block">
        <canvas id="myCanvas6" style="position: absolute;"></canvas>
    </div>
    <div class="container clearfix wow zoomInUp">
        <div class="bannerRgt">
            <div class="clearfix">
                <div class="tokenDistribution margBot30">AUD<sup>TM</sup> Presale Coming Soon</div>
                <div class="currentPeriod margBot30"><a href="javaScript:void(0);" class="signup-btn">Join Our Whitelist</a></div>
            </div>
            <div class="bannerInner">
                <div class="bannerSubHD">TOTAL DISTRIBUTED</div>
                <div class="adt-slider margBot30">
                    <input type="text" id="example_id" name="example_name" value="">
                    <span class="minValue">0 AUD</span>
                    <span class="maxValue">25,000,000,000 AUD</span>
                </div>
                <div class="bannerSubHD">CURRENT DISTRIBUTION</div>
                <div class="currentDis margBot30 clearfix">
                    <div class="left">0 <span>AUD</span></div>
                </div>
                <div class="bannerSubHD">CURRENT DISTRIBUTION ENDS IN</div>
                <div class="yourCountdownContainer"></div>
            </div>
        </div>
        <div class="bannerLft">
            <div><img src="/images/coin.png" alt="AUD Coin"></div>
            <div><a href="javaScript:void(0)" class="getAud transition signup-btn">GET AUD</a></div>
            <div>

<!--                <button class="getAud transition" id="our_whitepaper">Our Whitepaper</button> -->
                                <a target="_blank" href="/uploads/Whitepaper.pdf" class="getAud transition">Our Whitepaper</a>
                <?php echo $this->Flash->render(); ?>
                <form action="whitepaper" method="post" style="display: none;" id="white_paper_form" class="whitepaperForm">

                    <input type="email" placeholder="Enter Email Id" name="whitepaper_email" id="whitepaper_email">
                    <input type="submit" value="Submit" class="getAud transition">
                </form>

            </div>
        </div>
    </div>        
</div>
<!--End Banner -->
<!--Start Introduction -->
<div class="introductionCon paddTop60 ohCon">
    <div class="container">
        <h1 class="mainHd">Rewriting the future of e-commerce on blockchain</h1>
        <div class="clearfix">
            <!-- <div class="introductionVideo wow fadeInRight">
                <div class="videoBox"><iframe src="https://www.youtube.com/embed/9F97sgZVaYU" class="videoFile"  allowfullscreen></iframe></div>
            </div> -->
            <div class="introductionVideo wow fadeInRight">
                <div class="videoMain">
                    <div class="videoBox">
                        <iframe width="560" height="315" src="https://www.youtube.com/embed/9F97sgZVaYU" class="videoFile" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
<!--                        <iframe width="560" height="315" src="https://www.youtube.com/embed/9F97sgZVaYU" class="videoFile" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>-->
                    </div>
                </div>
                <div class="videoSlider">
<!--                    <div class="item"><a href="javascript:void(0)" class="showVideo active" data-="https://www.youtube.com/embed/9F97sgZVaYU?rel=0&autoplay=1"><img src="https://i.ytimg.com/vi/9F97sgZVaYU/hqdefault.jpg?sqp=-oaymwEXCPYBEIoBSFryq4qpAwkIARUAAIhCGAE=&rs=AOn4CLBZLH3BmLjIzYcMEvn_WjFfyluP7Q" alt=""></a></div>-->
<!--                    <div class="item"><a href="javascript:void(0)" class="showVideo active" data-="https://www.youtube.com/embed/9F97sgZVaYU?rel=0&autoplay=1"><img src="https://i.ytimg.com/vi/9F97sgZVaYU/hqdefault.jpg?sqp=-oaymwEXCPYBEIoBSFryq4qpAwkIARUAAIhCGAE=&rs=AOn4CLBZLH3BmLjIzYcMEvn_WjFfyluP7Q" alt=""></a></div>-->
                    <div class="item"><a href="javascript:void(0)" class="showVideo" data-="https://www.youtube.com/embed/NoqW3yARNlE?rel=0&autoplay=1"><img src="https://i.ytimg.com/vi/NoqW3yARNlE/hqdefault.jpg?sqp=-oaymwEXCPYBEIoBSFryq4qpAwkIARUAAIhCGAE=&rs=AOn4CLDlGDmEdwgFWyTmLHqedsCgVqUb9g" alt=""></a></div>
                    <div class="item"><a href="javascript:void(0)" class="showVideo" data-="https://www.youtube.com/embed/M-2w9kvgFTc?rel=0&autoplay=1"><img src="https://i.ytimg.com/vi/M-2w9kvgFTc/hqdefault.jpg?sqp=-oaymwEXCPYBEIoBSFryq4qpAwkIARUAAIhCGAE=&rs=AOn4CLCWZhqpFBOghIgAW0X1wbTbRnCRog" alt=""></a></div>
                    <div class="item"><a href="javascript:void(0)" class="showVideo" data-="https://www.youtube.com/embed/Ug_5sbE7W3E?rel=0&autoplay=1"><img src="https://i.ytimg.com/vi/Ug_5sbE7W3E/hqdefault.jpg?sqp=-oaymwEXCPYBEIoBSFryq4qpAwkIARUAAIhCGAE=&rs=AOn4CLC9ElKdSuyYn6hphSz7WzbvdyvzUQ" alt=""></a></div>
                </div>
            </div>


            <div class="introductionDet wow fadeInLeft">
                <div class="hd">Overview To Aussie Digital</div>
                <div class="contentBox">
                    Aussie Digital has taken a different approach to most projects in this space. <br><br>
                    <span style="color:#999;font-weight:700">It’s about YOU </span>and getting a fair go – as well as the Technology, Innovation, Community and the Coin.<br><br>
                    It is all about making life easier for You as a Consumer and Retailer. You as a Manufacturer and an Importer and You as a Mum and Dad Investor.<br><br>
                    I hope we have your attention now because <span style="color:#999;font-weight:700">we are building this just for YOU.</span>
                </div>
            </div>    
        </div>
    </div>
</div>
<!--End Introduction -->
<!--Start Our Story -->
<div class="ourStory paddTop60 ohCon" id="about_usI">
    <div class="container clearfix">
        <div class="img wow fadeInLeft"><img src="/images/our_story.jpg" alt="About Aussie Digital"></div>
        <div class="det wow fadeInRight">
            <div class="tableOut">
                <div class="tableInner">
                    <div class="mainHd">About Us</div>
                    <div class="contentBox">
                        The Aussie Digital Team and its Advisors come from a variety of different sectors including Importation, Exporting, Business Strategy, Business Development, Business Marketing, Business Banking, Digital Marketing, Social Media,TV Production, Interactive Design, HR Training, Trading Stocks & Currencies, Blockchain Analysts and Cryptocurrency experts.<br><br>
                        They are a diverse group of like-minded people with different backgrounds, different educations and different cultures. All with the same goal.<br><br>
                        Helping You!<br><br><br>
                        <a href="/about-us" class="learnMore transition">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--End Our Story -->
<!--Start Tradedo Trading Platform -->
<div class="ttfCon paddTop60 ohCon" id="trading_exchangeI">
    <div class="container wow zoomInUp">
        <div class="mainHd">
            TRADEDO TRADING EXCHANGE<br>
            <small style="color:black;font-size: 18px;">Our Trading Exchange is almost completed.</small>
        </div>
        <div class="contentBox paddBot40">
            The interface has been designed to be very user friendly with quick access functions. This will make it standout from all other cryptocurrency exchanges for its shear usability and functionality.<br><br>Through our exchange you’ll have the ability to exchange our coins and many other reputable coins. We like to refer to our exchange as the "Engine Room" <span style="color:#999;font-weight:700">as it plays a big part in our Ecommerce Platform</span> and allows our retailers to accept any coin we have on the exchange.<br><br>Retailers will have the ability to automatically convert their sale to their chosen currency in real time which takes out some of the worry caused through volatility and freeing up their time, so they can concentrate on business.
        </div>
        <div class="tac"><img src="/images/tradedo_trading_platform.png" alt="Tradedo Trading Exchange"></div>
    </div>
</div>
<!--End Tradedo Trading Platform -->
<!--Start Tradezy Ecommerce -->
<div class="tradezyCon paddTop60 ohCon" id="ecommerceI">
    <div class="container">
        <div class="det wow fadeInLeft">
            <div class="mainHd whtClr">TRADEZY ECOMMERCE</div>
            <div class="contentBox whtClr">
                As part of our ecosystem we have begun creating an Amazon/ eBay style ecommerce platform that will take Crypto and standard (fiat) currency.  Its designed to help small business and new business set up quickly and at minimal cost. Like any online enterprise, you need to promote, so we’ve loaded it full of features to help with your SEO and added a very generous and unique rewards program.<br><br>
                TRADEZY clients will have access to the TRADEDO (B2B) Trading platform <span style="font-weight:700">making wholesale products cost effective</span>, user friendly and search engine smart. This will change the way people shop and small business does business forever.
            </div>
        </div>
        <div class="img wow fadeInRight"><img src="/images/tradezy_ecommerce.png" alt="Tradezy E-Commerce"></div>
    </div>
</div>
<!--End Tradezy Ecommerce -->
<!--Start Rewards Program -->
<div class="rewardsProgram paddTop60 ohCon" id="reward_programI">
    <div class="container clearfix">
        <div class="img wow fadeInLeft"><img src="/images/rewards_program.png" alt="Rewards Program"></div>
        <div class="det wow fadeInRight">
            <div class="mainHd">REWARDS PROGRAM<br>
                <small style="color:black;font-size: 18px;">Who doesn't like free stuff?</small>
            </div>
            <div class="contentBox">
                TRADEZY will offer a generous rewards program to help promote its e-tail community. This program will be done at no expense to the e-tailer and offer great incentives to the shopper. The more you shop the more you earn. Shopper rewards will be paid in AUDcoin to introduce newcomers to this new way of shopping which can be redeemed at the shoppers’ leisure.<br><br><br>
                <a href="#" class="learnMore transition">Learn More</a> 
            </div>
        </div>
    </div>
</div>
<!--End Rewards Program -->
<!--Start Chatezy Social Media -->
<div class="chatezySM paddTop60 paddBot60 ohCon" id="social_mediaI">
    <div class="container clearfix">
        <div class="img wow fadeInRight"><img src="/images/chatezy_social_media.png" alt="Chatezy Social Media"></div>
        <div class="det wow fadeInLeft">
            <div class="tableOut">
                <div class="tableInner">
                    <div class="mainHd">CHATEZY SOCIAL MEDIA</div>
                    <div class="contentBox">
                        To help buyers and sellers connect, an Internal Social Media Platform will be introduced. This can be used by anyone in our Community for business or for pleasure. Promote a product or business or simply connect with new friends. Import contacts from other platforms and get new people involved. Let people in our/ your community know of an upcoming event. It’s there for members to use how they wish and to support the Community.  
                    </div>
                </div>
            </div>        
        </div>
    </div>
</div>
<!--End Chatezy Social Media -->
<!--Start Advertising -->
<div class="advertising paddTop60 ohCon" id="advertisingI">
    <div class="container clearfix">
        <div class="det wow fadeInLeft">
            <div class="mainHd whtClr">ADVERTISING<br>
                <small style="color:black;font-size: 18px;">Just being online is not enough.</small></div>
            <div class="contentBox whtClr">
                If you’re not seen, how can you sell? Our internal paid advertising is being created to connect Sellers and Buyers and vice versa.<br><br>
                You can Reach Thousands of qualified customers through personal email or our E-commerce and Social platforms. Advertise your business or single out a product you wish to push. Our aim here is to provide the most affordable, user friendly advertising so our valued customers can maximise their profits and get on with business.
            </div>
        </div>
        <div class="img wow fadeInRight"><img src="/images/advertising.png" alt="Advertising Business"></div>
    </div>
</div>
<!--End Advertising -->
<!--Start b2b Platform -->
<div class="b2bPlatform paddTop60 ohCon" id="B2BI">
    <div class="container clearfix wow fadeInDown">
        <div class="img"><img src="/images/b2b_platform.png" alt="B2B Platform"></div>
        <div class="det">
            <div class="tableOut">
                <div class="tableInner">
                    <div class="mainHd">B2B PLATFORM<br>
                        <small style="color:black;font-size: 18px;">The Future of International Trade</small></div>
                    <div class="contentBox">
                        This is a unique platform allowing ordinary people to form Buying Groups with other like-minded members to team up and buy products. This gives these Groups or Communities the power to Buy like the Big guys with direct access to high-quality manufacturers <span style="color:#999;font-weight:700">saving up to 50%</span> on the usual cost of products.<br><br>
                        The way we see it, large Minimum Order Quantities (MOQ) is the major barrier to International trade. It's the reason why small business is not competing on a level playing field. MOQ is an economic necessity for factories and consequently the barrier to entry for Small & Family Businesses.
                    </div>
                </div>
            </div>        
        </div>
    </div>
</div>
<!--End b2b Platform -->
<!--Start Market Perspectives -->
<div class="marketPerspectives paddTop60 ohCon">
    <div class="container clearfix">
        <div class="mainHd tac">MARKET PERSPECTIVES</div>
        <div class="tac wow zoomInUp"><img src="/images/market_perspectives.png" alt="Market Perspectives"></div>        	
        <div class="clearfix">
            <div class="fundAllocation paddTop60 wow fadeInLeft">
                <div class="mainHd uppercaseNone">Fund Allocation </div>
                <div><img src="/images/fund_allocation.png" alt="Fund Allocation"></div>
            </div>
            <div class="coinAllocation paddTop60 wow fadeInRight">
                <div class="mainHd uppercaseNone">Coin Allocation</div>
                <div><img src="/images/coin_allocation.png" alt="Coin Allocation"></div>
            </div>
        </div>
        <div class="contentBox">The unsold Crowd Sale coins will be used in our Rewards Program. “All remaining coin left over from Crowd Sale will only ever be used for Rewards Points to help grow the community by introducing Cryptocurrency sceptics to our ecosystem”</div>
    </div>
</div>
<!--End Market Perspectives -->
<!--Start The Ecosystem -->
<div class="theEcosystem paddTop60 ohCon">
    <div class="container clearfix wow fadeInDown">
        <div class="mainHd">THE ECOSYSTEM</div>
        <div class="contentBox paddBot40">
            There are so many ICOs out there and so many new coins all claiming to be the next globally accepted currency, out doing all Crypto and Fiat Currency. The fact is there is no use for most of these coins!<br><br>
            The goal is to build an ecosystem of supporting services that will accept our coins, allowing our users to pay for Goods and Services without leaving the platform.<br><br>
            We want these coins to keep circulating through the Ecosystem, slowly growing in value as more and more consumers discover the advantages our Coins have to offer. With the added advantage of lower platform fees, we think this is more than achievable.<br><br>
            With all our services accepting the coins and a philosophy of keeping it simple “to improve new user uptake" we have a real chance of making a big impact on how people view Cryptocurrency. This is why we say our coins will have REAL value and with the support of our Community will continue to gain value.
        </div>
    </div>
    <div class="theEcosystemImg">
        <div class="container"><img src="/images/the_ecosystem.png" alt="Aussie Digital Ecosystem" class="wow zoomInDown"></div>
    </div>    
</div>
<!--End The Ecosystem -->
<!--Start Timeline -->
<div class="timeline paddTop60 ohCon" id="timelineI">
    <div class="container clearfix">
        <div class="mainHd tac">Timeline</div>
        <ul class="timeLineList">
            <li class="wow fadeInLeft">
                <div class="icon active"><img src="/images/timeline_icon1.png" alt="Aussie Digital Timeline"></div>
                <div class="tableOut timelineInfo">
                    <div class="tableInner">
                        <span>2016 - 1st Quarter</span>
                        <ul>
                            <li>AUD Coin and Ecosystem</li>
                            <li>Idea conceived</li>
                            <li>Market research begins</li>
                        </ul>
                    </div>
                </div>
            </li>
            <li class="wow fadeInRight">
                <div class="icon active"><img src="/images/timeline_icon2.png" alt=""></div>
                <div class="tableOut timelineInfo">
                    <div class="tableInner">
                        <span>2017 - 1st Quarter</span>
                        <ul>
                            <li>Blockchain team put together</li>
                        </ul>
                    </div>
                </div>
            </li>
            <li class="wow fadeInLeft">
                <div class="icon active"><img src="/images/timeline_icon3.png" alt=""></div>
                <div class="tableOut timelineInfo">
                    <div class="tableInner">
                        <span>2017 - 2nd Quarter</span>
                        <ul>
                            <li>Work begins on AUD Coin and Ecosystem</li>
                            <li>Consisting of a trading platform</li>
                            <li>Ecommerce and Social media</li>
                        </ul>
                    </div>
                </div>
            </li>
            <li class="wow fadeInRight">
                <div class="icon active"><img src="/images/timeline_icon4.png" alt=""></div>
                <div class="tableOut timelineInfo">
                    <div class="tableInner">
                        <span>2017 - 3rd Quarter</span>
                        <ul>
                            <li>Development Begins on AUDcoin and Exchange Platform</li>
                        </ul>
                    </div>
                </div>
            </li>
            <li class="wow fadeInLeft">
                <div class="icon active"><img src="/images/timeline_icon5.png" alt=""></div>
                <div class="tableOut timelineInfo">
                    <div class="tableInner">
                        <span>2017 - 4th Quarter</span>
                        <ul>
                            <li>Platform testing begins</li>
                        </ul>
                    </div>
                </div>
            </li>
            <li class="wow fadeInRight">
                <div class="icon active"><img src="/images/timeline_icon6.png" alt=""></div>
                <div class="tableOut timelineInfo">
                    <div class="tableInner">
                        <span>2018 - 1st Quarter</span>
                        <ul>
                            <li>Second team brought in to help development of the Ecosystem</li>
                        </ul>
                    </div>
                </div>
            </li>
            <li class="wow fadeInLeft">
                <div class="icon active"><img src="/images/timeline_icon7.png" alt=""></div>
                <div class="tableOut timelineInfo">
                    <div class="tableInner">
                        <span>2018 - 4th Quarter</span>
                        <ul>
                            <li>Seed Funding Completed</li>
                        </ul>
                    </div>
                </div>
            </li>
            <li class="wow fadeInRight">
                <div class="icon"><img src="/images/timeline_icon8.png" alt=""></div>
                <div class="tableOut timelineInfo">
                    <div class="tableInner">
                        <span>2019 - 2nd Quarter</span>
                        <ul>
                            <li>Retail Platform "Tradezy" is ready for business. Signups welcome!</li>
                        </ul>
                    </div>
                </div>
            </li>
            <li class="wow fadeInRight">
                <div class="icon"><img src="/images/Presale-Begins.PNG" alt=""></div>
                <div class="tableOut timelineInfo">
                    <div class="tableInner">
                        <span>2019 - 2nd Quarter</span>
                        <ul>
                            <li>Presale Begins</li>
                        </ul>
                    </div>
                </div>
            </li>
            <li class="wow fadeInLeft">
                <div class="icon"><img src="/images/timeline_icon9.png" alt=""></div>
                <div class="tableOut timelineInfo">
                    <div class="tableInner">
                        <span>2019 - 4th Quarter</span>
                        <ul>
                            <li>Tradedo Exchange is completed and ready for the release of AUDcoin. AUDcoin is released on External Exchanges</li>
                        </ul>
                    </div>
                </div>
            </li>
            <li class="wow fadeInLeft">
                <div class="icon"><img src="/images/FMT.PNG" alt=""></div>
                <div class="tableOut timelineInfo">
                    <div class="tableInner">
                        <span>2020 - 1st Quarter</span>
                        <ul>
                            <li>Fast Money Transfer Protocol is completed "FMT". Cheap and fast Retail Transactions are now possible throughout the ecosystem.</li>
                        </ul>
                    </div>
                </div>
            </li>
        </ul>
        <div class="paddTop60 icoSaleCon wow zoomInDown">
            <div class="icoSaleHd">ICO SALE</div>
            <div class="icoSaleTable">
                <table class="ico-table">
                    <tr>
                        <td>Coin Price</td>
                        <td>Bonus</td>
                    </tr>
                    <?php foreach ($ico as $ic) { ?>
                        <tr>
                            <td><?php echo $ic->title . " (" . $ic->price . "$)"; ?></td>
                            <td><?php echo $ic->extra . " AUD"; ?></td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
            <div class="tac"><a href="javaScript:void(0);" class="buyCoins transition signup-btn">BUY COINS</a></div>
        </div>
        <div class="clearfix paddBot60">
            <div class="stakingAffiliate wow fadeInLeft">
                <div class="img"><img src="/images/staking.jpg" alt=""></div>
                <div class="textBox">
                    <span>Staking</span>
                    Proof of stake No expensive hardware or power costs. Earn 7.5% extra on your investment. Simply hold Coins in your Staking wallet. The more you hold the more you earn.
                    <div class="tar"><a href="/staking" class="readMore transition">Read More</a></div>
                </div>
            </div>
            <div class="stakingAffiliate wow fadeInRight">
                <div class="img"><img src="/images/affiliate.jpg" alt=""></div>
                <div class="textBox">
                    <span>Affiliate</span>
                    All affiliate bonuses are paid directly to the member's account.<br>
                    Coin purchase is NOT required for affiliate bonuses.
                    <div class="tar"><a href="/affiliate" class="readMore transition">Read More</a></div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--End Timeline -->
<!--Start Media About Us -->
<div class="mediaAboutus paddTop60 paddBot60 ohCon" id="mediaI">
    <div class="container wow fadeInDown">
        <div class="mainHd whtClr tac">MEDIA ABOUT US</div>
        <div class="img"><img src="/images/media.png" alt=""></div>
    </div>
</div>
<!--End Media About Us -->
<!--Start Trusted by industry experts -->
<div class="industryCon paddTop60 ohCon">
    <div class="container wow fadeInLeft">
        <div class="blueHd tac">Trusted by industry experts</div>
        <ul class="clearfix wow industryList">
            <li><img src="/images/industry_experts1.png" alt=""></li>
            <li><img src="/images/industry_experts2.png" alt=""></li>
            <li><a href="https://icobench.com/" target="_blank"><img src="/images/industry_experts3.png" alt=""></a></li>
            <li><img src="/images/industry_experts4.png" alt=""></li>
            <li><img src="/images/industry_experts5.png" alt=""></li>
            <li><img src="/images/industry_experts6.png" alt=""></li>
            <li><a href="http://icoalert.com" target="_blank"><img src="/images/industry_experts7.png" alt=""></a></li>
            <li><img src="/images/industry_experts8.png" alt=""></li>
            <li><img src="/images/industry_experts9.png" alt=""></li>
            <li><img src="/images/industry_experts10.png" alt=""></li>
            <li><img src="/images/industry_experts11.png" alt=""></li>
            <li><img src="/images/industry_experts12.png" alt=""></li>
            <li><img src="/images/industry_experts13.png" alt=""></li>
            <li><img src="images/industry_experts14.png" alt=""></li>
            <li><a href="https://www.trackico.io/" target="_blank"><img src="/images/industry_experts15.png" alt=""></a></li>
            <li><img src="/images/industry_experts16.png" alt=""></li>
            <li><a href="https://icoslot.com/" target="_blank"><img src="/images/industry_experts17.png" alt=""></a></li>
            <li><a href="http://coinrating.co/" target="_blank"><img src="images/industry_experts18.png" alt=""></a></li>
            <li><a href="http://cryptorated.com/" target="_blank"><img src="/images/industry_experts19.png" alt=""></a></li>
        </ul>
    </div>
</div>
<!--End Trusted by industry experts -->
<!--Start Strategic Partners -->
<div class="strategicPartners paddTop60 paddBot60 ohCon">
    <div class="container wow fadeInRight">
        <div class="blueHd tac">STRATEGIC PARTNERS</div>
        <ul class="clearfix strategicList">
            <li><span class="img"><a href="javaScript:void(0);" ><img src="/images/strategic_partners1.png" alt=""></a></span></li>
<!--            <li><span class="img"><img src="/images/strategic_partners2.png" alt=""></span></li>
            <li><span class="img"><img src="/images/strategic_partners3.png" alt=""></span></li>
            <li><span class="img"><img src="/images/strategic_partners4.png" alt=""></span></li>
            <li><span class="img"><img src="/images/strategic_partners5.png" alt=""></span></li>
            <li><span class="img"><img src="/images/strategic_partners6.png" alt=""></span></li>-->
            <li><span class="img"><a href="https://www.flexsin.com/" target="_blank"><img src="/images/strategic_partners10.jpg" alt=""></a></span></li>
            <li><span class="img"><a href="javaScript:void(0);"><img src="/images/strategic_partners7.png" alt=""></a></span></li>
        </ul>
    </div>
</div>
<!--End Strategic Partners -->
<!--Start Team -->
<div class="teamCon paddTop60 paddBot60 ohCon" id="teamI">
    <div class="container">
        <div class="mainHd whtClr tac">TEAM</div>
        <ul class="teamList clearfix wow zoomIn">
            <li>
                <div class="teamImg">
                    <a target="_blank" href="https://www.linkedin.com/in/peter-edyvean-69ba8a160/" class="linkedin"><img src="/images/linkedin.png" alt=""></a>
                    <div><img src="/images/peter.jpg" alt=""></div>
                </div>
                <div class="teamDet">
                    <span>PETER EDYVEAN</span>
                    Co-Founder Business Strategy
                </div>
            </li>
                        <li>
                <div class="teamImg">
                    <a href="https://www.linkedin.com/in/todd-james-johnson/" class="linkedin"><img src="/images/linkedin.png" alt=""></a>
                    <div><img src="/images/todd.jpg" alt=""></div>
                </div>
                <div class="teamDet">
                    <span>TODD JOHNSON</span>
                    Co-Founder Business Development & SEO
                </div>
            </li>
            <li>
                <div class="teamImg">
                    <a href="https://www.linkedin.com/in/fiona-pirlo-683a97145/" class="linkedin"><img src="/images/linkedin.png" alt=""></a>
                    <div><img src="/images/fiona.jpg" alt=""></div>
                </div>
                <div class="teamDet">
                    <span>FIONA PIRLO</span>
                    Co-Founder Community
                </div>
            </li>
            <li>
                <div class="teamImg">
                    <a target="_blank" href="https://www.linkedin.com/in/mike-mazin-08b8a170/" class="linkedin"><img src="/images/linkedin.png" alt=""></a>
                    <div><img src="/images/mmazin.jpg" alt=""></div>
                </div>
                <div class="teamDet">
                    <span>Mike Mazin</span>
                    Business Banker Consultant
                </div>
            </li>
            <li>
                <div class="teamImg">
                    <a target="_blank" href="https://www.linkedin.com/in/armandeleon/" class="linkedin"><img src="/images/linkedin.png" alt=""></a>
                    <div><img src="/images/arman_de_leon.jpg" alt=""></div>
                </div>
                <div class="teamDet">
                    <span>Arman de Leon</span>
                    Web Developer
                </div>
            </li>
            <li>
                <div class="teamImg">
                    <a  target="_blank" href="https://www.linkedin.com/in/andy-pinnegar-703a4631/" class="linkedin"><img src="/images/linkedin.png" alt=""></a>
                    <div><img src="/images/pinnegar.jpg" alt=""></div>
                </div>
                <div class="teamDet">
                    <span>Andy Pinnegar</span>
                    Business Marketing
                </div>
            </li>
            <li>
                <div class="teamImg">
                    <a  target="_blank" href="https://www.linkedin.com/in/graceomipon/" class="linkedin"><img src="/images/linkedin.png" alt=""></a>
                    <div><img src="/images/Grace_Omipon.jpg" alt=""></div>
                </div>
                <div class="teamDet">
                    <span>Grace Omipon</span>
                    Web Developer
                </div>
            </li>
            <li>
                <div class="teamImg">
                    <a  target="_blank" href="https://www.linkedin.com/in/joulescastillon/" class="linkedin"><img src="/images/linkedin.png" alt=""></a>
                    <div><img src="/images/Joules_Castillon.jpg" alt=""></div>
                </div>
                <div class="teamDet">
                    <span>Joules Castillon</span>
                    Web Developer
                </div>
            </li>
            <li>
                <div class="teamImg">
                    <a  target="_blank" href="https://www.linkedin.com/in/himanshu-rajput-75a637165" class="linkedin"><img src="/images/linkedin.png" alt=""></a>
                    <div><img src="/images/himanshu.jpg" alt=""></div>
                </div>
                <div class="teamDet">
                    <span>Himanshu Rajput</span>
                    Senior Developer
                </div>
            </li>
            <li>
                <div class="teamImg">
                    <a target="_blank" href="https://www.linkedin.com/in/rumaiz-ahamed-5090ab55/" class="linkedin"><img src="/images/linkedin.png" alt=""></a>
                    <div><img src="/images/rumaiz_ahamed.jpg" alt="Rumaz Ahmed"></div>
                </div>
                <div class="teamDet">
                    <span>Rumaiz Ahamed</span>
                    Block Chain Developer
                </div>
            </li>
            <li>
                <div class="teamImg">
                    <a target="_blank" href="https://www.linkedin.com/in/davidagoncillo/" class="linkedin"><img src="/images/linkedin.png" alt=""></a>
                    <div><img src="/images/DAVID_AGONCILLO.jpg" alt=""></div>
                </div>
                <div class="teamDet">
                    <span>David Agoncillo</span>
                    Graphic Designer
                </div>
            </li>
            <li>
                <div class="teamImg">
                    <a target="_blank" href="https://www.linkedin.com/in/samdecastro/" class="linkedin"><img src="/images/linkedin.png" alt=""></a>
                    <div><img src="/images/Samantha_De_Castro.jpg" alt=""></div>
                </div>
                <div class="teamDet">
                    <span>Samantha De Castro</span>
                    Customer Service Representative
                </div>
            </li>
            <li>
                <div class="teamImg">
                    <a target="_blank" href="https://www.linkedin.com/in/prosongit-sorker-911b48150/" class="linkedin"><img src="/images/linkedin.png" alt=""></a>
                    <div><img src="/images/prosongit.jpg" alt=""></div>
                </div>
                <div class="teamDet">
                    <span>Prosongit</span>
                    Social Media Marketing Expert<br> And Social Networking Expert
                </div>
            </li>
            <li class="joinTeam"><a href="javaScript:void(0);" class="joinTeam">JOIN OUR TEAM</a></li>
        </ul>
    </div>
</div>
<!--End Team -->
<div class="clearfix"></div>
<!--Start Team -->
<div class="teamCon paddTop60 paddBot60 ohCon" style="background: #c8dde8;">
    <div class="container">
        <div class="mainHd whtClr tac">Advisors</div>
        <ul class="teamList clearfix wow zoomIn">
            <li>
                <div class="teamImg">
                    <a target="_blank" href="https://www.linkedin.com/in/kyleeingram/" class="linkedin"><img src="/images/linkedin.png" alt=""></a>
                    <div><img src="/images/kklee.jpg" alt=""></div>
                </div>
                <div class="teamDet">
                    <span>Kylee Ingram</span>
                    TV Production, entrepreneur and interactive design<br>
                    Sydney, Australia
                </div>
            </li>
            <li>
                <div class="teamImg">
                    <a target="_blank" href="https://www.linkedin.com/in/ay-shin-c-56999a164/" class="linkedin"><img src="/images/linkedin.png" alt=""></a>
                    <div><img src="/images/Ay-Shin_C.jpg" alt=""></div>
                </div>
                <div class="teamDet">
                    <span>Ay-Shin C.</span>
                    Business Development Consultant
                </div>
            </li>
            <li>
                <div class="teamImg">
                    <a target="_blank" href="https://www.linkedin.com/in/don-willet-48749169/" class="linkedin"><img src="/images/linkedin.png" alt=""></a>
                    <div><img src="/images/don_willet.jpg" alt=""></div>
                </div>
                <div class="teamDet">
                    <span>Don Willet</span>
                    Business Consultant
                </div>
            </li>
            <li>
                <div class="teamImg">
                    <a  target="_blank" href="https://www.linkedin.com/in/munesh-tomar-10a62b165/" class="linkedin"><img src="/images/linkedin.png" alt=""></a>
                    <div><img src="/images/munesh.jpg" alt=""></div>
                </div>
                <div class="teamDet">
                    <span>Munesh Tomar</span>
                    Technology Head
                </div>
            </li>
            <li>
                <div class="teamImg">
                    <a  target="_blank" href="https://www.linkedin.com/in/rakesh-sinha-336630165/" class="linkedin"><img src="/images/linkedin.png" alt=""></a>
                    <div><img src="/images/rakesh_sir.jpg" alt=""></div>
                </div>
                <div class="teamDet">
                    <span>Rakesh Sinha</span>
                    Blockchain Analyst
                </div>
            </li>
            <li>
                <div class="teamImg">
                    <a target="_blank" href="https://www.linkedin.com/school/southern-cross-university/" class="linkedin"><img src="/images/linkedin.png" alt=""></a>
                    <div><img src="/images/advisor.png" alt=""></div>
                </div>
                <div class="teamDet">
                    <span>Southern Cross University</span>
                </div>
            </li>

            <li class="joinTeam"><a href="#">Become an Advisor</a></li>
        </ul>
    </div>
</div>
<!--End Team -->
