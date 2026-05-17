<?php

/**
 * Routes configuration
 *
 * In this file, you set up routes to your controllers and their actions.
 * Routes are very important mechanism that allows you to freely connect
 * different URLs to chosen controllers and their actions (functions).
 *
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 * @link          http://cakephp.org CakePHP(tm) Project
 * @license       http://www.opensource.org/licenses/mit-license.php MIT License
 */
use Cake\Core\Plugin;
use Cake\Routing\RouteBuilder;
use Cake\Routing\Router;
use Cake\Routing\Route\DashedRoute;

/**
 * The default class to use for all routes
 *
 * The following route classes are supplied with CakePHP and are appropriate
 * to set as the default:
 *
 * - Route
 * - InflectedRoute
 * - DashedRoute
 *
 * If no call is made to `Router::defaultRouteClass()`, the class used is
 * `Route` (`Cake\Routing\Route\Route`)
 *
 * Note that `Route` does not do any inflections on URLs which will result in
 * inconsistently cased URLs when used with `:plugin`, `:controller` and
 * `:action` markers.
 *
 */


Router::defaultRouteClass('DashedRoute');

//written by vibhor(16-12-2019)
Router::connect('/dashboard', ['controller' => 'Pages', 'action' => 'dashboard']);

Router::connect('/', ['controller' => 'Pages', 'action' => 'home']);
Router::connect('/send-notification-mail', ['controller' => 'Pages', 'action' => 'SendNotificationEmail']);
Router::connect('/send-mail', ['controller' => 'Pages', 'action' => 'SendEmail']);
Router::connect('/notification-mail-for-pending', ['controller' => 'Pages', 'action' => 'SendNotificatioEmailForPending']);
Router::connect('/app', ['controller' => 'Pages', 'action' => 'app']);
Router::connect('/social-media', ['controller' => 'Pages', 'action' => 'social_media']);
Router::connect('/reward-program', ['controller' => 'Pages', 'action' => 'reward_program']);
Router::connect('/burning-program', ['controller' => 'Pages', 'action' => 'burning_program']);
Router::connect('/complete-stake', ['controller' => 'Pages', 'action' => 'complete_stake']);
Router::connect('/tradezy-ecommerce', ['controller' => 'Pages', 'action' => 'tradezy_ecommerce']);
Router::connect('/tradeo-exchange', ['controller' => 'Pages', 'action' => 'tradeo_exchange']);
Router::connect('/vesting-distribution', ['controller' => 'Pages', 'action' => 'vestingDistribution']);
Router::connect('/staking', ['controller' => 'Pages', 'action' => 'staking']);
Router::connect('/our-story', ['controller' => 'Pages', 'action' => 'our_story']);
Router::connect('/about-us', ['controller' => 'Pages', 'action' => 'about_us']);
Router::connect('/verify', ['controller' => 'Pages', 'action' => 'verify']);
Router::connect('/about-us', ['controller' => 'Pages', 'action' => 'about_us']);
Router::connect('/career', ['controller' => 'Pages', 'action' => 'career']);
Router::connect('/affiliate', ['controller' => 'Pages', 'action' => 'affiliate']);
Router::connect('/contact-us', ['controller' => 'Pages', 'action' => 'contact_us']);
Router::connect('/privacy-policy', ['controller' => 'Pages', 'action' => 'privacy_policy']);
Router::connect('/terms-conditions', ['controller' => 'Pages', 'action' => 'term_conditions']);
Router::connect('/news', ['controller' => 'Pages', 'action' => 'news']);
Router::connect('/news-detail/:slug', ['controller' => 'Pages', 'action' => 'news_detail'], ['pass' => ['slug']]);
Router::connect('/verification/*', ['controller' => 'Pages', 'action' => 'verification']);

Router::connect('/distributed-tokens', ['controller' => 'Pages', 'action' => 'getDistributedTokens']);

Router::connect('/referral/*', ['controller' => 'Pages', 'action' => 'home']);
Router::connect('/whitepaper', ['controller' => 'Pages', 'action' => 'downloadWhitePaper']);
Router::connect('/sendcode', ['controller' => 'Pages', 'action' => 'sendVerificationCode']);
Router::connect('/join-team', ['controller' => 'Pages', 'action' => 'joinTeam']);
Router::connect('/contact-promotion', ['controller' => 'Pages', 'action' => 'promotion_contact']);
Router::connect('/promotion/*', ['controller' => 'Pages', 'action' => 'promotion']);
Router::connect('/airdrop', ['controller' => 'Pages', 'action' => 'airdrop']);
Router::connect('/airdrop-promotion/:code', ['controller' => 'Pages', 'action' => 'airdropPromotion'],['code' => '\w+', 'pass' => ['code']]);
Router::connect('/airdrop-term-condition', ['controller' => 'Pages', 'action' => 'airdropTermCondition']);
Router::connect('/airdrop-faq', ['controller' => 'Pages', 'action' => 'airdropFaq']);
Router::connect('/how-to-submit-airdrop', ['controller' => 'Pages', 'action' => 'airdropHowTo']);
Router::connect('/cron-daily-interest-rate', ['controller' => 'Pages', 'action' => 'cron_daily_interest_rate']);
Router::connect('/cron-aud-rate-update', ['controller' => 'Pages', 'action' => 'cron_aud_rate_update']);
/*
 * added by niraj lal rahi on 02-06-2018
 *
 * */
Router::connect('/howtobuy', ['controller' => 'Pages', 'action' => 'howToBuy']);
//Admin routes
Router::prefix('admin', function ($routes) {
    $routes->connect('/', ['controller' => 'Default', 'action' => 'index']);
    $routes->connect('/login', ['controller' => 'Users', 'action' => 'Login']);
    $routes->connect('/logout', ['controller' => 'Users', 'action' => 'logout']);
    $routes->connect('/change-password', ['controller' => 'Users', 'action' => 'change_password']);
    $routes->connect('/forget-password', ['controller' => 'Users', 'action' => 'forget_password']);
    $routes->connect('/two-step', ['controller' => 'Users', 'action' => 'two_factor']);
    $routes->connect('/reset/*', ['controller' => 'Users', 'action' => 'reset_password']);
    $routes->connect('/dashboard', ['controller' => 'Dashboard', 'action' => 'index']);
    $routes->connect('/interest', ['controller' => 'Interest', 'action' => 'index']);
    $routes->connect('/token-burn', ['controller' => 'Users', 'action' => 'burn_token']);
    $routes->connect('/interest/delete/:id', ['controller' => 'Interest', 'action' => 'delete'])->setPatterns(['id' => '\d+'])->setPass(['id']);
    $routes->connect('/users', ['controller' => 'RegisteredUsers', 'action' => 'index']);
    $routes->connect('/users/create-user', ['controller' => 'RegisteredUsers', 'action' => 'create']);
    $routes->connect('/download-csv', ['controller' => 'RegisteredUsers', 'action' => 'downloadCsv']);
    $routes->connect('/users/edit/:id', ['controller' => 'RegisteredUsers', 'action' => 'edit_user'])->setPatterns(['id' => '\d+'])->setPass(['id']);
    $routes->connect('/users/delete/:id', ['controller' => 'RegisteredUsers', 'action' => 'delete'])->setPatterns(['id' => '\d+'])->setPass(['id']);
    $routes->connect('/users/mail/:id', ['controller' => 'RegisteredUsers', 'action' => 'mail'])->setPatterns(['id' => '\d+'])->setPass(['id']);
    $routes->connect('/users/send-action-link', ['controller' => 'RegisteredUsers', 'action' => 'sendActivationLink']);
    $routes->connect('/users/superdrop-participant', ['controller' => 'RegisteredUsers', 'action' => 'superdropUsers']);
    $routes->connect('/users/superdrop-participant-list', ['controller' => 'RegisteredUsers', 'action' => 'superdropUsersList']);
    $routes->connect('/users/airdrop-participant', ['controller' => 'RegisteredUsers', 'action' => 'airdropUsers']);
    $routes->connect('/users/more-details', ['controller' => 'RegisteredUsers', 'action' => 'moreDetails']);
    $routes->connect('/users/airdrop-audb-participant', ['controller' => 'RegisteredUsers', 'action' => 'airdropAudbUsers']); 

    $routes->connect('/users/stake-history/:id', ['controller' => 'RegisteredUsers', 'action' => 'stakeHistory'])->setPatterns(['id' => '\d+'])->setPass(['id']);

    $routes->connect('/users/transfer-token', ['controller' => 'RegisteredUsers', 'action' => 'transferToken'])->setPatterns(['id' => '\d+'])->setPass(['id']);

// Added By Ashutosh
    $routes->connect('/users/stake-history-archive/:id', ['controller' => 'RegisteredUsers', 'action' => 'stakeHistoryArchive'])->setPatterns(['id' => '\d+'])->setPass(['id']);


    $routes->connect('/users/team/:id', ['controller' => 'RegisteredUsers', 'action' => 'ViewTeam'])->setPatterns(['id' => '\d+'])->setPass(['id']);

    $routes->connect('/upload-users', ['controller' => 'RegisteredUsers', 'action' => 'upload_users']);
    $routes->connect('/ico', ['controller' => 'Ico', 'action' => 'index']);
    $routes->connect('/create-ico-launch', ['controller' => 'Ico', 'action' => 'create']);
    $routes->connect('/delete-ico/:id', ['controller' => 'Ico', 'action' => 'delete'])->setPatterns(['id' => '\d+'])->setPass(['id']);
    $routes->connect('/edit-ico/:id', ['controller' => 'Ico', 'action' => 'edit'])->setPatterns(['id' => '\d+'])->setPass(['id']);

    $routes->connect('/commision-purchase', ['controller' => 'Transaction', 'action' => 'purchase_commision']);

    $routes->connect('/transactions', ['controller' => 'Transaction', 'action' => 'index']);
    $routes->connect('/claimed-transactions', ['controller' => 'Transaction', 'action' => 'claim_transactions']);

    $routes->connect('/edit-transaction/:id', ['controller' => 'Transaction', 'action' => 'edit'])->setPatterns(['id' => '\d+'])->setPass(['id']);

    $routes->connect('/create-ticket-subject', ['controller' => 'Subjects', 'action' => 'create']);

    $routes->connect('/subjects/change-status/:id', ['controller' => 'Subjects', 'action' => 'changeStatus'])->setPatterns(['id' => '\d+'])->setPass(['id']);

    $routes->connect('/edit-subject/:id', ['controller' => 'Subjects', 'action' => 'edit'])->setPatterns(['id' => '\d+'])->setPass(['id']);

    $routes->connect('/view-and-reply/:id', ['controller' => 'Tickets', 'action' => 'viewAndReply'])->setPatterns(['id' => '\d+'])->setPass(['id']);

    //News
    $routes->connect('/news', ['controller' => 'News', 'action' => 'index']);
    $routes->connect('/create-news', ['controller' => 'News', 'action' => 'create']);
    $routes->connect('/edit-news/:id', ['controller' => 'News', 'action' => 'edit'])->setPatterns(['id' => '\d+'])->setPass(['id']);
    $routes->connect('/delete-news/:id', ['controller' => 'News', 'action' => 'delete'])->setPatterns(['id' => '\d+'])->setPass(['id']);

    //Contact Us
    $routes->connect('/contact-us', ['controller' => 'ContactUs', 'action' => 'index']);
    $routes->connect('/contact-us/view/:id', ['controller' => 'ContactUs', 'action' => 'view'])->setPatterns(['id' => '\d+'])->setPass(['id']);
    $routes->connect('/cms', ['controller' => 'Cms', 'action' => 'index']);
    $routes->connect('/cms/edit/:id', ['controller' => 'Cms', 'action' => 'edit'])->setPatterns(['id' => '\d+'])->setPass(['id']);
    $routes->connect('/setting/daily-purchase-limit', ['controller' => 'Setting', 'action' => 'daily_purchase_limit']);
    $routes->connect('/setting/affiliate', ['controller' => 'Setting', 'action' => 'affiliate']);
    $routes->connect('/setting/edit-affiliate', ['controller' => 'Setting', 'action' => 'editAffiliate']);
    $routes->connect('/sub-admin', ['controller' => 'SubAdmin', 'action' => 'index']);
    $routes->connect('/sub-admin/create', ['controller' => 'SubAdmin', 'action' => 'create']);
    $routes->connect('/sub-admin/edit/:id', ['controller' => 'SubAdmin', 'action' => 'edit'])->setPatterns(['id' => '\d+'])->setPass(['id']);
    $routes->connect('/sub-admin/edit-permission/:id', ['controller' => 'SubAdmin', 'action' => 'edit_permission'])->setPatterns(['id' => '\d+'])->setPass(['id']);
    $routes->connect('/sub-admin/update-permission/:id', ['controller' => 'SubAdmin', 'action' => 'update_permission'])->setPatterns(['id' => '\d+'])->setPass(['id']);
    $routes->connect('/countries', ['controller' => 'Setting', 'action' => 'countries']);
    $routes->connect('/create-country', ['controller' => 'Setting', 'action' => 'create_country']);
    $routes->connect('/delete-country/:id', ['controller' => 'Setting', 'action' => 'delete_country'])->setPatterns(['id' => '\d+'])->setPass(['id']);
    $routes->connect('/edit-country/:id', ['controller' => 'Setting', 'action' => 'edit_country'])->setPatterns(['id' => '\d+'])->setPass(['id']);
    $routes->connect('/wallet', ['controller' => 'Wallet', 'action' => 'index']);
    $routes->connect('/wallet-transfer', ['controller' => 'Wallet', 'action' => 'transfer']);
    $routes->connect('/stake', ['controller' => 'Stake', 'action' => 'index']);
    $routes->connect('/stake-duration', ['controller' => 'Stake', 'action' => 'duration']);
    $routes->connect('/addStakeDuration', ['controller' => 'Stake', 'action' => 'addStakeDuration']);

    $routes->connect('/user-transfer', ['controller' => 'Wallet', 'action' => 'user_token_transfer']);

    $routes->connect('/referral', ['controller' => 'Referral', 'action' => 'index']);
    $routes->connect('/referral-report', ['controller' => 'Referral', 'action' => 'referral_report']);
    $routes->connect('/shrink-social-sharing', ['controller' => 'Referral', 'action' => 'insert_social_sharing']);
    $routes->connect('/get-client', ['controller' => 'Referral', 'action' => 'getClient']);
    //add tokens
    $routes->connect('/close/:id', ['controller' => 'Tickets', 'action' => 'closeTicket'])->setPatterns(['id' => '\d+'])->setPass(['id']);
    $routes->connect('/users/token/add', ['controller' => 'RegisteredUsers', 'action' => 'addToken']);
    $routes->connect('/users/refferal/detail', ['controller' => 'RegisteredUsers', 'action' => 'referralDetails']);
    $routes->connect('/referral-data', ['controller' => 'Referral', 'action' => 'getSocialReferral']);
    $routes->connect('/referal-delete', ['controller' => 'Referral', 'action' => 'deleteReferral']);
    $routes->connect('/superdrop-data', ['controller' => 'RegisteredUsers', 'action' => 'getSuperDropData']);
    $routes->connect('/users/superdrop', ['controller' => 'RegisteredUsers', 'action' => 'superDrop']);
    $routes->connect('/users/change-status', ['controller' => 'RegisteredUsers', 'action' => 'changeStaus']);
    $routes->connect('/social-status-update', ['controller' => 'RegisteredUsers', 'action' => 'socialStatusUpdate']);
    $routes->connect('/users/assign-token', ['controller' => 'RegisteredUsers', 'action' => 'assignToken']);

    //Stake Limits Routes
    $routes->connect('/setting/stake-limits', ['controller' => 'Setting', 'action' => 'stakeLimits']);

    $routes->connect('/setting/daily_stake_interest_history', ['controller' => 'Setting', 'action' => 'dailyStakeInterestHistory']);
    $routes->connect('/', ['controller' => 'Setting', 'action' => 'restoreData']);

    $routes->fallbacks(DashedRoute::class);
});

//User routes
Router::prefix('user', function ($routes) {
    $routes->connect('/', ['controller' => 'Default', 'action' => 'index']);
    $routes->connect('/userlogin', ['controller' => 'Users', 'action' => 'userlogin']);
    $routes->connect('/login', ['controller' => 'Users', 'action' => 'Login']);
    $routes->connect('/register-second-verification', ['controller' => 'Users', 'action' => 'RegisterSecondVerification']);
    $routes->connect('/login_second_step_verification', ['controller' => 'Users', 'action' => 'loginSecondStepVerification']);

    $routes->connect('/login-market-place', ['controller' => 'Users', 'action' => 'loginFromMarketPlace']);

    $routes->connect('/logout', ['controller' => 'Users', 'action' => 'logout']);
    $routes->connect('/register', ['controller' => 'Users', 'action' => 'register']);
    $routes->connect('/forget-password', ['controller' => 'Users', 'action' => 'forget_password']);
    $routes->connect('/change-password', ['controller' => 'Users', 'action' => 'change_password']);
    $routes->connect('/marketing-banner', ['controller' => 'Users', "action" => 'MarketingBanner']);
    $routes->connect('/token-report', ['controller' => 'Users', 'action' => 'token_report']);

    // Added By ashutosh 
     $routes->connect('/token-entries', ['controller' => 'Users', 'action' => 'token_entries']);
     $routes->connect('/token-entries-update', ['controller' => 'Users', 'action' => 'token_entries_update']);

    $routes->connect('/instructions', ['controller' => 'Users', 'action' => 'instructions']);
    $routes->connect('/reset/*', ['controller' => 'Users', 'action' => 'reset_password']);
    $routes->connect('/resetpin/*', ['controller' => 'Users', 'action' => 'reset_securepin']);
    $routes->connect('/profile', ['controller' => 'Users', 'action' => 'profile']);
    $routes->connect('/login-logs', ['controller' => 'LoginLogs', 'action' => 'index']);

    $routes->connect('/buy-tokens', ['controller' => 'PurchaseTokens', 'action' => 'index']);
    // $routes->connect('/buy-tokens-test', ['controller' => 'PurchaseTokens', 'action' => 'index']);
    $routes->connect('/transactions', ['controller' => 'Transaction', 'action' => 'index']);
    $routes->connect('/view-all-tickets', ['controller' => 'Tickets', 'action' => 'index']);
    $routes->connect('/view-and-reply/:id', ['controller' => 'Tickets', 'action' => 'viewAndReply'])->setPatterns(['id' => '\d+'])->setPass(['id']);
    $routes->connect('/create-new-ticket', ['controller' => 'Tickets', 'action' => 'create']);
    $routes->connect('/close-ticket/:id', ['controller' => 'Tickets', 'action' => 'closeTicket'])->setPatterns(['id' => '\d+'])->setPass(['id']);

//    $routes->connect('/buy-tokens', ['controller' => 'PurchaseTokens', 'action' => 'index']);
    $routes->connect('/transactions', ['controller' => 'Transaction', 'action' => 'index']);
    $routes->connect('/view-all-tickets', ['controller' => 'Tickets', 'action' => 'index']);
    $routes->connect('/view-and-reply/:id', ['controller' => 'Tickets', 'action' => 'viewAndReply'])->setPatterns(['id' => '\d+'])->setPass(['id']);

    $routes->connect('/create-new-ticket', ['controller' => 'Tickets', 'action' => 'create']);

    $routes->connect('/close-ticket/:id', ['controller' => 'Tickets', 'action' => 'closeTicket'])->setPatterns(['id' => '\d+'])->setPass(['id']);


    $routes->connect('/create-transasction', ['controller' => 'PurchaseTokens', 'action' => 'createTransaction']);

    $routes->connect('/buy-tokens-view', ['controller' => 'PurchaseTokens', 'action' => 'loadBuyTokensView']);

    $routes->connect('/ipn_coinpaymnets', ['controller' => 'Ipn', 'action' => 'index']);
    $routes->connect('/ipn_stripe', ['controller' => 'Ipn', 'action' => 'stripe']);
    $routes->connect('/ipn_payout', ['controller' => 'Ipn', 'action' => 'payout']);//added by vibhor
    $routes->connect('/ipn_square', ['controller' => 'Ipn', 'action' => 'square']);
    $routes->connect('/fetch-transaction/:txn_id', ['controller' => 'Transaction', 'action' => 'fetchTransaction'])->setPatterns(['id' => '\s+'])->setPass(['txn_id']);
    $routes->connect('/claim-tokens', ['controller' => 'PurchaseTokens', 'action' => 'claimTokens']);

    $routes->connect('/fetch-currency-prices', ['controller' => 'PurchaseTokens', 'action' => 'fetchCurrencyPrices']);

    $routes->connect('/team', ['controller' => 'Team', 'action' => 'index']);

    $routes->connect('/referral-transactions', ['controller' => 'ReferralTransactions', "action" => 'index']);


    $routes->connect('/claim-comission/:id', ['controller' => 'ReferralTransactions', 'action' => 'claim'])->setPatterns(['id' => '\d+'])->setPass(['id']);

    $routes->connect('/fetch-ether-wallet', ['controller' => 'Users', 'action' => 'etherWallet']);

    $routes->connect('/stake', ['controller' => 'Stake', 'action' => 'index']);

    $routes->connect('/stake-tokens', ['controller' => 'Stake', 'action' => 'stakeTokens']);

    $routes->connect('/stake-claim', ['controller' => 'Stake', 'action' => 'stakeClaim']);

    $routes->connect('/stake-update-mature', ['controller' => 'Stake', 'action' => 'updateMatureStake']);

    $routes->connect('/claim-token-tradedo', ['controller' => 'Tradedo', 'action' => 'claimTokenTradedo']);

    $routes->connect('/claim-token-tradedo-history', ['controller' => 'Tradedo', 'action' => 'claimTokenTradedoHistory']);

    $routes->connect('/stake-history', ['controller' => 'Stake', 'action' => 'history']);

    $routes->connect('/coin-age', ['controller' => 'Stake', 'action' => 'coinage']);

    $routes->connect('/mint-tokens', ['controller' => 'Stake', 'action' => 'mint']);

    $routes->connect('/get-wallet-balance', ['controller' => 'Stake', 'action' => 'tokenBalance']);

    $routes->connect('/internal-exchange', ['controller' => 'InternalExchange', 'action' => 'index']);

    $routes->connect('/transfer-tokens', ['controller' => 'InternalExchange', 'action' => 'createTransaction']);

    $routes->connect('/verify-order', ['controller' => 'PurchaseTokens', 'action' => 'confirmOrder']);
    $routes->connect('/user-wallet', ['controller' => 'Wallet', 'action' => 'index']);
    $routes->connect('/wallet-transfer', ['controller' => 'Wallet', 'action' => 'transfer']);
    $routes->connect('/network/update', ['controller' => 'Dashboard', 'action' => 'saveNetwork']);
   /*
    * social media integration routes added by niraj lal rahi
    *  @controller - SocialController
    * */
    $routes->connect('/social/facebook', ['controller' => 'Social', 'action' => 'facebook']);
    $routes->connect('/social/facebook-callback', ['controller' => 'Social', 'action' => 'facebookCallback']);

    $routes->connect('/social/linkedIn', ['controller' => 'Social', 'action' => 'linkedIn']);
    $routes->connect('/social/linkedIn-callback', ['controller' => 'Social', 'action' => 'linkedInCallback']);

    $routes->connect('/social/youtube', ['controller' => 'Social', 'action' => 'youtube']);
    $routes->connect('/social/youtube-callback', ['controller' => 'Social', 'action' => 'youtubeCallback']);

    $routes->connect('/social/redit', ['controller' => 'Social', 'action' => 'redit']);
    $routes->connect('/social/redit-callback', ['controller' => 'Social', 'action' => 'reditCallback']);

    $routes->connect('/social/twitter', ['controller' => 'Social', 'action' => 'twitter']);
    $routes->connect('/social/twitter-callback', ['controller' => 'Social', 'action' => 'twitterCallback']);

    /*
     * social media api integration routes are end here
     *
     **/
    $routes->connect('/social/link-update', ['controller' => 'Dashboard', 'action' => 'updateLink']);
    $routes->connect('/superdrop-report', ['controller' => 'Users', 'action' => 'superDropReport']);
    $routes->connect('/stake-new', ['controller' => 'Stake', 'action' => 'indexNew']);
    $routes->connect('/stake-history-new', ['controller' => 'Stake', 'action' => 'historyNew']);
    $routes->connect('/stake-transactions', ['controller' => 'Stake', 'action' => 'transaction']);
    $routes->connect('/stake-deposits', ['controller' => 'Stake', 'action' => 'deposit']);
    $routes->connect('/stake-graph', ['controller' => 'Stake', 'action' => 'graph']);
    $routes->connect('/aud-transactions',['controller' => 'Users','action' => 'audTransactionHistory']);
    $routes->fallbacks(DashedRoute::class);
});
/**
 * Load all plugin routes.  See the Plugin documentation on
 * how to customize the loading of plugin routes.
 */
//Web services routes

Router::connect('/wslogin', ['controller' => 'Webs', 'action' => 'login']);
Router::connect('/wsloginverify', ['controller' => 'Webs', 'action' => 'loginVerification']);
Router::connect('/wssetuppin', ['controller' => 'Webs', 'action' => 'setUpPin']);
Router::connect('/wscontactus', ['controller' => 'Webs', 'action' => 'contactUs']);
Router::connect('/wsforgetpassword', ['controller' => 'Webs', 'action' => 'forgetPassword']);
Router::connect('/wsgetcoinage', ['controller' => 'Webs', 'action' => 'getCoinAges']);
Router::connect('/wsmint', ['controller' => 'Webs', 'action' => 'mintToken']);
Router::connect('/wsstakehistory', ['controller' => 'Webs', 'action' => 'getStakingHistory']);
Router::connect('/wsstakedetails', ['controller' => 'Webs', 'action' => 'getStakingDetails']);
Router::connect('/wstransactions', ['controller' => 'Webs', 'action' => 'getAllTransactions']);
Router::connect('/wstransactiondetails', ['controller' => 'Webs', 'action' => 'getTransactionDetails']);
Router::connect('/wsgetprofile', ['controller' => 'Webs', 'action' => 'getProfileData']);
Router::connect('/wsupdateprofile', ['controller' => 'Webs', 'action' => 'updateUserProfile']);
Router::connect('/wschangepassword', ['controller' => 'Webs', 'action' => 'changePassword']);
Router::connect('/wsreferral', ['controller' => 'Webs', 'action' => 'getReferralCode']);
Router::connect('/wsresetpin', ['controller' => 'Webs', 'action' => 'sendResetPinEmail']);
Router::connect('/wsupdatepin', ['controller' => 'Webs', 'action' => 'updatePin']);
Router::connect('/wscointransfer', ['controller' => 'Webs', 'action' => 'transfer']);
Router::connect('/wsusersearch', ['controller' => 'Webs', 'action' => 'userWalletAddressSearch']);

Router::connect('/gat/pay', ['controller' => 'PaymetGateway', 'action' => 'index']);

Router::prefix('gateway', function ($routes) {
    $routes->connect('/send_otp', ['controller' => 'Wallet', 'action' => 'sendOtp']);
    $routes->connect('/verify_otp', ['controller' => 'Wallet', 'action' => 'verifyOtp']);

    $routes->connect('/balance', ['controller' => 'Wallet', 'action' => 'getWalletBalance']);
    $routes->connect('/transaction-status', ['controller' => 'Paymet', 'action' => 'getTransactionStatus']);
    $routes->connect('/transaction', ['controller' => 'Paymet', 'action' => 'transfer']);
    $routes->connect('/get_total_token', ['controller' => 'Paymet', 'action' => 'getConversionPrice']);
    $routes->connect('/login', ['controller' => 'User', 'action' => 'login']);
    $routes->connect('/registration', ['controller' => 'User', 'action' => 'registration']);

    $routes->fallbacks(DashedRoute::class);
});

Plugin::routes();



Router::prefix('payment', function ($routes) {
  // $routes->connect('/',['controller' => 'Index','action' => 'index']);
  $routes->connect('/login',['controller' => 'Users','action' => 'login']);
  $routes->connect('/two-step',['controller' => 'Users','action' => 'twoStepVerification']);
  $routes->connect('/checkout',['controller' => 'Users','action' => 'checkout']);
  $routes->connect('/fixed-checkout',['controller' => 'Users','action' => 'fixedCheckout']);
  $routes->connect('/create-token',['controller' => 'Users','action' => 'createTokens']);
  $routes->connect('/aud-payment',['controller' => 'Users','action' => 'audPayment']);
  $routes->connect('/aud-order-cancel',['controller' => 'Users','action' => 'AudOrderCancel']);

});

Router::prefix('Api', function ($routes) {
  // $routes->connect('/',['controller' => 'Index','action' => 'index']);
  $routes->connect('/login',['controller' => 'User','action' => 'login']);
  $routes->connect('/register',['controller' => 'User','action' => 'register']);
  $routes->connect('/tradezy-register',['controller' => 'User','action' => 'tradezyRegister']);
  $routes->connect('/forget-password',['controller' => 'User','action' => 'forgetPassword']);
  $routes->connect('/change-password',['controller' => 'User','action' => 'changePassword']);
  $routes->connect('/reset-password', ['controller' => 'User', 'action' => 'ResetPassword']);
  $routes->connect('/passive-wallet',['controller' => 'User','action' => 'GetPassiveWallet']);
  $routes->connect('/get-passive-wallet-for-tradezy',['controller' => 'User','action' => 'GetPassiveWalletForTradezy']);
  $routes->connect('/tradedo-transfer-token',['controller' => 'User','action' => 'UpdateTradedoToken']);
  $routes->connect('/get-details-by-email',['controller' => 'User','action' => 'GetDetailsByEmail']);
  $routes->connect('/users-list',['controller' => 'User','action' => 'UsersList']);
  $routes->connect('/tradezy-vendor-passive-details',['controller' => 'User','action' => 'TradezyVendorPassiveDetails']);
  $routes->connect('/tradezy-order-shipping-fee',['controller' => 'User','action' => 'TradezyOrderShippingFee']);
  $routes->connect('/chatezy-tokens-transfer',['controller' => 'User','action' => 'ChatezyTokensTransfer']);
  $routes->connect('/chatezy-tokens-transfer-details',['controller' => 'User','action' => 'ChatezyTokensTransferDetails']);
  $routes->connect('/chatezy-tokens-details-by-type',['controller' => 'User','action' => 'ChatezyTokensDetailsByType']);
  $routes->connect('/tradezy-wallet-by-email',['controller' => 'User','action' => 'TradezyWalletByEmail']);
  $routes->connect('/convert-in-aud',['controller' => 'User','action' => 'ConvertInAud']);
  $routes->connect('/passive-wallet-by-percentage',['controller' => 'User','action' => 'PasssiveWalletByPercentage']);
});




