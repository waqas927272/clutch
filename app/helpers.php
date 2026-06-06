<?php

use App\Http\Controllers\PaystackController;
use App\Models\Attachment;
use App\Models\ChatAttachment;
use App\Models\Listing;
use App\Models\Order;
use App\Models\Review;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

if (!function_exists('display_welcome_message')) {
    function display_welcome_message()
    {
        $welcomeMessage = '';

        if (auth()->check()) {
            $welcomeMessage .= '<span class="ml-2">' . auth()->user()->getFullName() . '</span>';
            $welcomeMessage .= '<!-- Display welcome message -->';
            $welcomeMessage .= '<span>&nbsp;Welcome to ' . config('app.name') . '!</span>';
        }

        return $welcomeMessage;
    }
}



function tm_salt()
{
    return "tm_salt_E7wPq1K#sT!zX2vR@9yHj4B*mF3G%uL8iD&oN5A6";
}
function tm_curr($return = false)
{
    if ($return) {
        return "₦";
    }
    echo "₦";
}
function gmap_api_key()
{
    return "AIzaSyDHrouXMU1tozzlEpqq5IYFT1fEczaYFMk";
}


function tm_paystack_sk()
{
    return payStackKeys(false)['secret_key'];
}
function tm_paystack_pk()
{
    return payStackKeys(false)['public_key'];
}

/**
 * Retrieves PayStack API keys.
 *
 * @param bool $test Specifies whether to fetch test API keys. Defaults to false (fetches live keys).
 *
 * @return array Returns an array containing PayStack API keys (secret_key and public_key).
 */
function payStackKeys($test = false)
{
    // API Configuration - Test Mode
    $testApiKey = [
        'secret_key' => 'sk_test_ab81c176e77848d5c91ae0504b287ebc00dc61f7',
        'public_key' => 'pk_test_06c43f28737153732513617505ce2384adaf7264'
    ];

    // API Configuration - Live Mode
    $liveApiKey = [
        'secret_key' => 'sk_live_cded7ba8bee607fe15a749bf683cdae0eaffc3b7',
        'public_key' => 'pk_live_5e8e00e9e218ecc0189158acfb0b151da6118acf'
    ];

    // Return keys based on mode
    return $test ? $testApiKey : $liveApiKey;
}

/**
 * terragon_api_key
 * Defines the terragon API key
 *
 * @param bool $test If true, returns the test API key; otherwise, returns the live API key.
 * @return string
 */
function terragon_api_key($test = false)
{
    // Replace 'TEST_API_KEY' and 'LIVE_API_KEY' with your actual API keys
    $testApiKey = 'TEST_API_KEY';
    $liveApiKey = '31fc52fa8b214511afb154d16478dff6';

    return $test ? $testApiKey : $liveApiKey;
}

/**
 * sendSMS
 *
 * @param  string $title
 * @param  string $message
 * @param  array|int $phone 10-digit phone number 
 * @param  array $params
 * 
 * @return void
 * 
 * Usage: sendSMS('Clutch SMS', 'Welcome to Clutch', '1234567890')
 */
function sendSMS($title, $message, $phone, $params)
{
    $sms = new App\Http\Controllers\MessageController();
    $sms->sendSmsCampaign($title, $message, $phone, $params);
}

function tm_get_listing_fee($str = true)
{
    return $str ? (strval(tm_curr(true)) . "5,000") : 5000;
}
function tm_get_tracker_fee($str = true)
{
    return $str ? (strval(tm_curr(true)) . "15,000") : 15000;
}
function get_otp_amount()
{
    $role = DB::table('users')->where('role', 'admin')->first();
    if ($role) {
        return tm_curr(true) . $role->profile_fee;
    }
}
function check_state($menu)
{
    $list = [
        // 'users' => [
        //     'dashboard_users',
        //     'edit_user',
        //     'add_user',
        // ],
        'driver_dashboard' => [
            'driver.dashboard',

        ],
        'driver_profile' => [
            'driver.profile',
        ],
        'driver_book' => [
            'driver.book'
        ],
        'driver_reservations' => [
            'driver.order.index',
            'driver.order.get',
        ],
        'driver_transactions' => [
            'driver.transaction.index',
        ],
        'driver_wallet' => [
            'driver.wallet',
        ],
        'driver_referrals' => [
            'driver.referrals',
        ],
        'driver_refund_request' => [
            'driver.refund.request',
        ],
        'driver_chats' => [
            'driver.chats',
        ],
        'single_listing' => [
            'driver.book',
        ],

        // Owner
        'owner_dashboard' => [
            'owner.dashboard',
        ],
        'owner_orders' => [
            'owner.order.index',
        ],
        'owner_chats' => [
            'owner.chats',
        ],
        'owner_listings' => [
            'owner.listing.create',
            'owner.listing.index',
        ],
        'owner_wallet' => [
            'owner.wallet',
        ],
        'owner_referrals' => [
            'owner.referral',
        ],
        'owner_settings' => [
            'owner.settings',
        ],
        'owner_financials' => [
            'owner.transaction.index',
        ],
        'owner_refund_request' => [
            'owner.refund.request',
        ],
        'owner_referrals' => [
            'owner.referrals',
        ],

        // Admin
        'admin_users' => [
            'admin.users.index',
            'admin.drivers.index',
            'admin.owners.index',
            'admin.mods.index',
        ],
        "admin_drivers" => [
            'admin.drivers.index',
        ],
        "admin_owners" => [
            'admin.owners.index',
        ],
        "admin_mods" => [
            'admin.mods.index',
        ],
        "admin_listings" => [
            'admin.listings.index',
        ],
        "admin_make_model" => [
            'admin.make.model.index',
        ],
        "admin_banks" => [
            'admin.banks.index',
        ],
        "admin_refunds" => [
            'admin.refund.request',
        ],
        "admin_reservations" => [
            'admin.reservations.index',
        ],
        "admin_payment" => [
            'admin.payment.index',
        ],
        "admin_analytics" => [
            'admin.analytics.index',
        ],
        'admin_content' => [
            "admin.faqs.index",
            "admin.terms.index",
            "admin.privacy.index",
        ],
        "admin_faqs" => [
            'admin.faqs.index',
        ],
        "admin_terms" => [
            'admin.terms.index',
        ],
        "admin_privacy" => [
            'admin.privacy.index',
        ],

    ];
    if (isset($list[$menu])) {
        return in_array(Route::currentRouteName(), $list[$menu]) ? true : false;
    } else {
        return false;
    }
}
function active_state($menu)
{
    if (gettype($menu) == 'string') {
        if (check_state($menu)) {
            return 'active';
        }
    } elseif (gettype($menu) == 'array') {
        foreach ($menu as $m) {
            if (check_state($m)) {
                return 'active';
            }
        }
        return '';
    }
}
function tm_notifiers($errors)
{
    if (Session::has('msg')) {
        echo "notifier.success('" . Session::get('msg') . "');";
    }
    if (Session::has('emsg')) {
        echo "notifier.alert('" . Session::get('emsg') . "');";
    }
    if (Session::has('errors_array')) {

        foreach (Session::get('errors_array') as $e) {
            echo "notifier.alert('$e');";
        }
    }
    if (isset($errors)) {
        foreach ($errors->all() as $e) {
            echo "notifier.alert('$e');";
        }
    }
    if (Session::has('wmsg')) {
        echo "notifier.warning('" . Session::get('wmsg') . "');";
    }
}
function chats_html($chats, $return = false)
{
    ob_start();
    $me = auth()->user();
    foreach ($chats as $c) :
?>
        <?php if ($me->id == $c->sender_id) : ?>

            <div class="text send" id="chat_<?= $c->id ?>">
                <div class="text_area">
                    <span><?= $c->text ?></span>
                    <div class="time">
                        <div class="icon">
                            <!-- <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 3.25V6.75C7 6.82292 6.97656 6.88281 6.92969 6.92969C6.88281 6.97656 6.82292 7 6.75 7H4.25C4.17708 7 4.11719 6.97656 4.07031 6.92969C4.02344 6.88281 4 6.82292 4 6.75V6.25C4 6.17708 4.02344 6.11719 4.07031 6.07031C4.11719 6.02344 4.17708 6 4.25 6H6V3.25C6 3.17708 6.02344 3.11719 6.07031 3.07031C6.11719 3.02344 6.17708 3 6.25 3H6.75C6.82292 3 6.88281 3.02344 6.92969 3.07031C6.97656 3.11719 7 3.17708 7 3.25ZM9.67969 8.13281C9.67969 8.13281 9.77474 7.97005 9.96484 7.64453C10.1549 7.31901 10.25 6.77083 10.25 6C10.25 5.22917 10.0599 4.51823 9.67969 3.86719C9.29948 3.21615 8.78385 2.70052 8.13281 2.32031C7.48177 1.9401 6.77083 1.75 6 1.75C5.22917 1.75 4.51823 1.9401 3.86719 2.32031C3.21615 2.70052 2.70052 3.21615 2.32031 3.86719C1.9401 4.51823 1.75 5.22917 1.75 6C1.75 6.77083 1.9401 7.48177 2.32031 8.13281C2.70052 8.78385 3.21615 9.29948 3.86719 9.67969C4.51823 10.0599 5.22917 10.25 6 10.25C6.77083 10.25 7.48177 10.0599 8.13281 9.67969C8.78385 9.29948 9.29948 8.78385 9.67969 8.13281ZM11.1953 2.98828C11.1953 2.98828 11.3294 3.2181 11.5977 3.67773C11.8659 4.13737 12 4.91146 12 6C12 7.08854 11.7318 8.09245 11.1953 9.01172C10.6589 9.93099 9.93099 10.6589 9.01172 11.1953C8.09245 11.7318 7.08854 12 6 12C4.91146 12 3.90755 11.7318 2.98828 11.1953C2.06901 10.6589 1.34115 9.93099 0.804688 9.01172C0.268229 8.09245 0 7.08854 0 6C0 4.91146 0.268229 3.90755 0.804688 2.98828C1.34115 2.06901 2.06901 1.34115 2.98828 0.804688C3.90755 0.268229 4.91146 0 6 0C7.08854 0 8.09245 0.268229 9.01172 0.804688C9.93099 1.34115 10.6589 2.06901 11.1953 2.98828Z" fill="#8F92A1"/></svg> -->
                            (<?= ucfirst($c->status) ?>)
                        </div>
                        <span><?= $c->getDate() ?></span>
                    </div>
                    <div class="triangle_icon"><svg width="13" height="10" viewBox="0 0 13 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0 0H13L3 10L0 0Z" fill="#141F2B" />
                        </svg></div>
                </div>
                <div class="img" style="background-image: url(<?= $me->getProfilePic() ?>);"></div>
            </div>

        <?php else : ?>

            <div class="text receive" id="chat_<?= $c->id ?>">
                <div class="img" style="background-image: url(<?= $c->getUser()->getProfilePic() ?>);"></div>
                <div class="text_area">
                    <div class="triangle_icon"><svg width="14" height="10" viewBox="0 0 14 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M14 0.5L0 0L10 10L14 0.5Z" fill="#eaf0fd" />
                        </svg></div>
                    <span><?= $c->text ?></span>
                    <div class="time">

                        <span><?= $c->getDate() ?></span>
                    </div>
                </div>
            </div>

        <?php
        endif;
    endforeach;

    $html = ob_get_clean();
    if ($return) {
        return $html;
    }
    echo $html;
}
// function chats_data($chats)
// {
//     $me = auth()->user();
//     $chatData = [];

//     foreach ($chats as $c) {
//         $chat = [
//             'id' => $c->id,
//             'sender_id' => $c->sender_id,
//             'receiver_id' => $c->receiver_id,
//             'text' => $c->text,
//             'status' => ucfirst($c->status),
//             'date' => $c->getDate(),
//             'is_sender' => $me->id == $c->sender_id,
//             'profile_pic' => $me->getProfilePic(),
//             'user_profile_pic' => $c->getUser()->getProfilePic(),
//             'chat_media' => $c->chatmedia,
//         ];

//         $chatData[] = $chat;
//     }

//     return $chatData;
// }

function chats_data($chats)
{
    $me = auth()->user();
    $chatData = [];

    foreach ($chats as $c) {
        $chat = [
            'id' => $c->id,
            'sender_id' => $c->sender_id,
            'receiver_id' => $c->receiver_id,
            'text' => $c->text,
            'status' => ucfirst($c->status),
            'date' => $c->getDate(),
            'is_sender' => $me->id == $c->sender_id,
            'profile_pic' => $me->getProfilePic(),
            'user_profile_pic' => $c->getUser()->getProfilePic(),
        ];

        // Check if the chat message is an image, doc, or csv
        if ($c->file_path) {
            // Assuming file_path stores the path to the file
            $file_extension = pathinfo($c->file_path, PATHINFO_EXTENSION);

            switch ($file_extension) {
                case 'jpg':
                case 'jpeg':
                case 'png':
                case 'gif':
                case 'bmp':
                case 'tiff':
                case 'tif':
                case 'svg':
                case 'webp':
                case 'jfif':
                case 'avif':
                    $chat['type'] = 'image';
                    break;
                case 'doc':
                case 'docx':
                    $chat['type'] = 'doc';
                    break;
                case 'csv':
                    $chat['type'] = 'csv';
                    break;
                case 'pdf':
                    $chat['type'] = 'pdf';
                    break;
                default:
                    $chat['type'] = 'other';
                    break;
            }


            $chat['file'] = $c->file_path;
            // If you want to differentiate between text and file messages, you can add a 'type' attribute
            $chat['image'] = $c->getChatPic(); // Assuming getChatPic() returns the image path
        }


        $chatData[] = $chat;
    }

    return $chatData;
}




function chats_see($g_chats, $receiver_id)
{
    $me = auth()->user();
    $chatData = [];

    foreach ($g_chats as $c) {

        $chat = [
            'id' => $c->id,
            'sender_id' => $c->sender_id,
            'receiver_id' => $c->receiver_id,
            'name' => $c->receiver->firstname,
            'sender_name' => $c->sender->firstname,
            'receieve_role' => $c->receiver->role,
            'sender_role' => $c->sender->role,
            'text' => $c->text,
            'status' => ucfirst($c->status),
            'date' => $c->getDate(),
            'is_sender' => $receiver_id == $c->sender_id,
            'profile_pic' => $me->getProfilePic(),
            'user_profile_pic' => $c->getUser()->getProfilePic(),
        ];

        $chatData[] = $chat;
    }

    return $chatData;
}

function chat_rooms($chats, $return = false, $active = 0)
{
    ob_start();
    foreach ($chats as $u) :
        $unseen = auth()->user()->getAllUnreadTexts($u->id);
        $unseen_count = count($unseen);
        $latest_text = auth()->user()->getLatestText($u->id);
        ?>
        <div class="contact <?= $u->check_online() ? 'online' : '' ?> <?= $active == $u->id ? 'active' : '' ?> " data-id="<?= $u->id ?>" onclick="load_messages(this, <?= $u->id ?>)">
            <div class="image_left">
                <div class="img" style="background-image: url(<?= $u->getProfilePic() ?>);"></div>
            </div>
            <div class="right_main">
                <div class="title_row">
                    <div class="title"><?= $u->getFullName() ?></div>
                    <div class="online_icon"> <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="8" height="8" rx="4" fill="#2DB82D" />
                        </svg></div>
                    <div class="time"><?= $latest_text->getDate() ?></div>
                </div>
                <div class="summ_row <?= $unseen_count ? 'unread' : '' ?>">
                    <?= $latest_text->text ?>
                    <div class="pill"><?= $unseen_count ?></div>
                </div>
            </div>
        </div>
    <?php
    endforeach;
    $html = ob_get_clean();
    if ($return) {
        return $html;
    }
    echo $html;
}

function chat_rooms_admin($chats, $return = false, $active = 0)
{
    ob_start();
    foreach ($chats as $u) :
        $unseen = auth()->user()->getAllUnreadTexts($u->id);
        $unseen_count = count($unseen);
        $latest_text = auth()->user()->getLatestText($u->id);
    ?>
        <div class="contact <?= $u->check_online() ? 'online' : '' ?> <?= $active == $u->id ? 'active' : '' ?> " data-id="<?= $u->id ?>" onclick="load_messages(this, <?= $u->id ?>)">
            <div class="image_left">
                <div class="img" style="background-image: url(<?= $u->getProfilePic() ?>);"></div>
            </div>
            <div class="right_main">
                <div class="title_row">
                    <div class="title"><?= $u->getFullName() ?></div>
                    <div class="online_icon"> <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="8" height="8" rx="4" fill="#2DB82D" />
                        </svg></div>
                    <div class="time"></div>
                </div>
                <div class="summ_row <?= $unseen_count ? 'unread' : '' ?>">

                    <div class="pill"><?= $unseen_count ?></div>
                </div>
            </div>
        </div>
    <?php
    endforeach;
    $html = ob_get_clean();
    if ($return) {
        return $html;
    }
    echo $html;
}

function chat_rooms_data($chats, $active = 0)
{
    $user = auth()->user();
    $chatRoomData = [];

    foreach ($chats as $u) {
        $unseen = $user->getAllUnreadTexts($u->id);
        $unseen_count = count($unseen);
        $latest_text = $user->getLatestText($u->id);

        $chatRoom = [
            'id' => $u->id,
            'is_online' => $u->check_online(),
            'is_active' => $active == $u->id,
            'full_name' => $u->getFullName(),
            'latest_text_date' => $latest_text->getDate(),
            'latest_text' => $latest_text->text,
            'unseen_count' => $unseen_count,
            'profile_pic' => $u->getProfilePic(),
        ];

        $chatRoomData[] = $chatRoom;
    }

    return $chatRoomData;
}

function get_languages()
{
    return ["Afar", "Afrikaans", "Akan", "Albanian", "Amharic", "Arabic", "Aragonese", "Armenian", "Assamese", "Avaric", "Avestan", "Aymara", "Azerbaijani", "Bambara", "Bashkir", "Basque", "Belarusian", "Bengali", "Bihari", "Bislama", "Bosnian", "Breton", "Bulgarian", "Burmese", "Catalan", "Chamorro", "Chechen", "Chichewa", "Chinese", "Chuvash", "Cornish", "Corsican", "Cree", "Croatian", "Czech", "Danish", "Divehi", "Dutch", "Dzongkha", "English", "Esperanto", "Estonian", "Ewe", "Faroese", "Fijian", "Finnish", "French", "Frisian", "Galician", "Georgian", "German", "Greek", "Greenlandic", "Guarani", "Gujarati", "Haitian Creole", "Hausa", "Hebrew", "Herero", "Hindi", "Hiri Motu", "Hungarian", "Icelandic", "Ido", "Igbo", "Indonesian", "Interlingua", "Interlingue", "Inuktitut", "Inupiaq", "Irish", "Italian", "Japanese", "Javanese", "Kalaallisut", "Kannada", "Kanuri", "Kashmiri", "Kazakh", "Khmer", "Kikuyu", "Kinyarwanda", "Kirundi", "Komi", "Kongo", "Korean", "Kurdish", "Kwanyama", "Kyrgyz", "Lao", "Latin", "Latvian", "Limburgish", "Lingala", "Lithuanian", "Luba-Katanga", "Luxembourgish", "Macedonian", "Malagasy", "Malay", "Malayalam", "Maltese", "Manx", "Maori", "Marathi", "Marshallese", "Mongolian", "Nauru", "Navajo", "Ndonga", "Nepali", "North Ndebele", "Northern Sami", "Norwegian", "Norwegian Bokmål", "Norwegian Nynorsk", "Nuosu", "Occitan", "Ojibwe", "Old Church Slavonic", "Oriya", "Oromo", "Ossetian", "Pali", "Pashto", "Persian", "Polish", "Portuguese", "Punjabi", "Pāli", "Quechua", "Romanian", "Romansh", "Rundi", "Russian", "Samoan", "Sango", "Sanskrit", "Sardinian", "Scots Gaelic", "Serbian", "Shona", "Sindhi", "Sinhalese", "Slovak", "Slovenian", "Somali", "South Ndebele", "Southern Sotho", "Spanish", "Sundanese", "Swahili", "Swati", "Swedish", "Tagalog", "Tahitian", "Tajik", "Tamil", "Tatar", "Telugu", "Thai", "Tibetan", "Tigrinya", "Tongan", "Tsonga", "Tswana", "Turkish", "Turkmen", "Twi", "Uighur", "Ukrainian", "Urdu", "Uzbek", "Venda", "Vietnamese", "Volapük", "Walloon", "Welsh", "Western Frisian", "Wolof", "Xhosa", "Yiddish", "Yoruba", "Zhuang", "Zulu"];
}
function tm_get_banks()
{
    $paystack = new PaystackController();
    return $paystack->getBanks('nigeria');
}
function tm_get_bank($value, $key = 'code')
{
    $banks = tm_get_banks();
    foreach ($banks as $b) {
        if ($b->$key == $value) {
            return $b;
        }
    }
}
function tm_get_receiving_addr($key = false)
{
    $data = [
        'bank' => "044",
        'account' => '1234-1234-1234-1234',
        'name' => 'John Doe',
    ];
    if ($key && isset($data[$key])) {
        return $data[$key];
    }
    return $data;
}
function get_dash()
{
    $currentPath = request()->path();
    $segments = explode('/', $currentPath);

    if (!empty($segments)) {
        $firstSegment = $segments[0];
        return (in_array($firstSegment, ['driver', 'owner', 'admin'])) ? $firstSegment : 'base';
    }
    return 'none';
}
function tm_stepper($step)
{
    ?>
    <div class="stepper">
        <div class="step <?= $step >= 1 ? 'complete' : '' ?>">
            <div class="icon" onclick="window.location = '<?= route('driver.profile', ['step' => 2]) ?>'">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="10" cy="10" r="10" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10C0 7.34784 1.05357 4.8043 2.92893 2.92893C4.8043 1.05357 7.34784 0 10 0C12.6522 0 15.1957 1.05357 17.0711 2.92893C18.9464 4.8043 20 7.34784 20 10C20 12.6522 18.9464 15.1957 17.0711 17.0711C15.1957 18.9464 12.6522 20 10 20C7.34784 20 4.8043 18.9464 2.92893 17.0711C1.05357 15.1957 0 12.6522 0 10ZM9.42933 14.28L15.1867 7.08267L14.1467 6.25067L9.23733 12.3853L5.76 9.488L4.90667 10.512L9.42933 14.2813V14.28Z" />
                </svg>
            </div>
            <div class="text">
                Sign up
            </div>
        </div>

        <div class="step <?= $step >= 2 ? 'complete' : '' ?>">
            <div class="icon" onclick="window.location = '<?= route('driver.profile', ['step' => 2]) ?>'">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="10" cy="10" r="10" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10C0 7.34784 1.05357 4.8043 2.92893 2.92893C4.8043 1.05357 7.34784 0 10 0C12.6522 0 15.1957 1.05357 17.0711 2.92893C18.9464 4.8043 20 7.34784 20 10C20 12.6522 18.9464 15.1957 17.0711 17.0711C15.1957 18.9464 12.6522 20 10 20C7.34784 20 4.8043 18.9464 2.92893 17.0711C1.05357 15.1957 0 12.6522 0 10ZM9.42933 14.28L15.1867 7.08267L14.1467 6.25067L9.23733 12.3853L5.76 9.488L4.90667 10.512L9.42933 14.2813V14.28Z" />
                </svg>
            </div>
            <div class="text">
                Background Check
            </div>
        </div>

        <div class="step <?= $step >= 3 ? 'complete' : '' ?>">
            <div class="icon" onclick="window.location = '<?= route('driver.profile', ['step' => 3]) ?>'">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="10" cy="10" r="10" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10C0 7.34784 1.05357 4.8043 2.92893 2.92893C4.8043 1.05357 7.34784 0 10 0C12.6522 0 15.1957 1.05357 17.0711 2.92893C18.9464 4.8043 20 7.34784 20 10C20 12.6522 18.9464 15.1957 17.0711 17.0711C15.1957 18.9464 12.6522 20 10 20C7.34784 20 4.8043 18.9464 2.92893 17.0711C1.05357 15.1957 0 12.6522 0 10ZM9.42933 14.28L15.1867 7.08267L14.1467 6.25067L9.23733 12.3853L5.76 9.488L4.90667 10.512L9.42933 14.2813V14.28Z" />
                </svg>
            </div>
            <div class="text">
                One-Time Payment
            </div>
        </div>

        <div class="step <?= $step >= 4 ? 'complete' : '' ?>">
            <div class="icon" onclick="window.location = '<?= route('driver.profile', ['step' => 4]) ?>'">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="10" cy="10" r="10" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10C0 7.34784 1.05357 4.8043 2.92893 2.92893C4.8043 1.05357 7.34784 0 10 0C12.6522 0 15.1957 1.05357 17.0711 2.92893C18.9464 4.8043 20 7.34784 20 10C20 12.6522 18.9464 15.1957 17.0711 17.0711C15.1957 18.9464 12.6522 20 10 20C7.34784 20 4.8043 18.9464 2.92893 17.0711C1.05357 15.1957 0 12.6522 0 10ZM9.42933 14.28L15.1867 7.08267L14.1467 6.25067L9.23733 12.3853L5.76 9.488L4.90667 10.512L9.42933 14.2813V14.28Z" />
                </svg>
            </div>
            <div class="text">
                Pending Verification
            </div>
        </div>
        <div class="step <?= $step >= 5 ? 'complete' : '' ?>">
            <div class="icon" onclick="window.location = '<?= route('driver.profile', ['step' => 5]) ?>'">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="10" cy="10" r="10" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10C0 7.34784 1.05357 4.8043 2.92893 2.92893C4.8043 1.05357 7.34784 0 10 0C12.6522 0 15.1957 1.05357 17.0711 2.92893C18.9464 4.8043 20 7.34784 20 10C20 12.6522 18.9464 15.1957 17.0711 17.0711C15.1957 18.9464 12.6522 20 10 20C7.34784 20 4.8043 18.9464 2.92893 17.0711C1.05357 15.1957 0 12.6522 0 10ZM9.42933 14.28L15.1867 7.08267L14.1467 6.25067L9.23733 12.3853L5.76 9.488L4.90667 10.512L9.42933 14.2813V14.28Z" />
                </svg>
            </div>
            <div class="text">Drive
            </div>
        </div>
    </div>
<?php
}

function tm_stepper_owner($step)
{
?>
    <div class="stepper">
        <div class="step <?= $step >= 1 ? 'complete' : '' ?>">
            <div class="icon" onclick="window.location = '<?= route('owner.profile', ['step' => 2]) ?>'">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="10" cy="10" r="10" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10C0 7.34784 1.05357 4.8043 2.92893 2.92893C4.8043 1.05357 7.34784 0 10 0C12.6522 0 15.1957 1.05357 17.0711 2.92893C18.9464 4.8043 20 7.34784 20 10C20 12.6522 18.9464 15.1957 17.0711 17.0711C15.1957 18.9464 12.6522 20 10 20C7.34784 20 4.8043 18.9464 2.92893 17.0711C1.05357 15.1957 0 12.6522 0 10ZM9.42933 14.28L15.1867 7.08267L14.1467 6.25067L9.23733 12.3853L5.76 9.488L4.90667 10.512L9.42933 14.2813V14.28Z" />
                </svg>
            </div>
            <div class="text">
                Sign up
            </div>
        </div>

        <div class="step <?= $step >= 2 ? 'complete' : '' ?>">
            <div class="icon" onclick="window.location = '<?= route('owner.profile', ['step' => 2]) ?>'">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="10" cy="10" r="10" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10C0 7.34784 1.05357 4.8043 2.92893 2.92893C4.8043 1.05357 7.34784 0 10 0C12.6522 0 15.1957 1.05357 17.0711 2.92893C18.9464 4.8043 20 7.34784 20 10C20 12.6522 18.9464 15.1957 17.0711 17.0711C15.1957 18.9464 12.6522 20 10 20C7.34784 20 4.8043 18.9464 2.92893 17.0711C1.05357 15.1957 0 12.6522 0 10ZM9.42933 14.28L15.1867 7.08267L14.1467 6.25067L9.23733 12.3853L5.76 9.488L4.90667 10.512L9.42933 14.2813V14.28Z" />
                </svg>
            </div>
            <div class="text">
                Background Check
            </div>
        </div>

        <!-- <div class="step <?= $step >= 3 ? 'complete' : '' ?>">
            <div class="icon" onclick="window.location = '<?= route('owner.profile', ['step' => 3]) ?>'">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="10" cy="10" r="10" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10C0 7.34784 1.05357 4.8043 2.92893 2.92893C4.8043 1.05357 7.34784 0 10 0C12.6522 0 15.1957 1.05357 17.0711 2.92893C18.9464 4.8043 20 7.34784 20 10C20 12.6522 18.9464 15.1957 17.0711 17.0711C15.1957 18.9464 12.6522 20 10 20C7.34784 20 4.8043 18.9464 2.92893 17.0711C1.05357 15.1957 0 12.6522 0 10ZM9.42933 14.28L15.1867 7.08267L14.1467 6.25067L9.23733 12.3853L5.76 9.488L4.90667 10.512L9.42933 14.2813V14.28Z" />
                </svg>
            </div>
            <div class="text">
                One-Time Payment
            </div>
        </div> -->

        <div class="step <?= $step >= 4 ? 'complete' : '' ?>">
            <div class="icon" onclick="window.location = '<?= route('owner.profile', ['step' => 4]) ?>'">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="10" cy="10" r="10" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10C0 7.34784 1.05357 4.8043 2.92893 2.92893C4.8043 1.05357 7.34784 0 10 0C12.6522 0 15.1957 1.05357 17.0711 2.92893C18.9464 4.8043 20 7.34784 20 10C20 12.6522 18.9464 15.1957 17.0711 17.0711C15.1957 18.9464 12.6522 20 10 20C7.34784 20 4.8043 18.9464 2.92893 17.0711C1.05357 15.1957 0 12.6522 0 10ZM9.42933 14.28L15.1867 7.08267L14.1467 6.25067L9.23733 12.3853L5.76 9.488L4.90667 10.512L9.42933 14.2813V14.28Z" />
                </svg>
            </div>
            <div class="text">
                Pending Verification
            </div>
        </div>
        <div class="step <?= $step >= 5 ? 'complete' : '' ?>">
            <div class="icon" onclick="window.location = '<?= route('owner.profile', ['step' => 5]) ?>'">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="10" cy="10" r="10" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10C0 7.34784 1.05357 4.8043 2.92893 2.92893C4.8043 1.05357 7.34784 0 10 0C12.6522 0 15.1957 1.05357 17.0711 2.92893C18.9464 4.8043 20 7.34784 20 10C20 12.6522 18.9464 15.1957 17.0711 17.0711C15.1957 18.9464 12.6522 20 10 20C7.34784 20 4.8043 18.9464 2.92893 17.0711C1.05357 15.1957 0 12.6522 0 10ZM9.42933 14.28L15.1867 7.08267L14.1467 6.25067L9.23733 12.3853L5.76 9.488L4.90667 10.512L9.42933 14.2813V14.28Z" />
                </svg>
            </div>
            <div class="text">
                List
            </div>
        </div>
    </div>
    <?php
}
function tm_listing_stepper($step = 0, $edit = false, $return = false)
{
    if ($edit) {
        ob_start();
    ?>
        <ul>
            <li class="step <?= $step >= 0 ? 'complete' : '' ?>" onclick="go_to_step(0)">
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M30 15C30 23.2843 23.2843 30 15 30C6.71573 30 0 23.2843 0 15C0 6.71573 6.71573 0 15 0C23.2843 0 30 6.71573 30 15Z" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.142822 14.9997C0.142822 11.0594 1.70812 7.28039 4.49438 4.49413C7.28063 1.70788 11.0596 0.142578 15 0.142578C18.9403 0.142578 22.7193 1.70788 25.5056 4.49413C28.2918 7.28039 29.8571 11.0594 29.8571 14.9997C29.8571 18.9401 28.2918 22.7191 25.5056 25.5053C22.7193 28.2916 18.9403 29.8569 15 29.8569C11.0596 29.8569 7.28063 28.2916 4.49438 25.5053C1.70812 22.7191 0.142822 18.9401 0.142822 14.9997ZM14.1521 21.3586L22.7059 10.6654L21.1607 9.42928L13.8669 18.5436L8.70054 14.239L7.43273 15.7604L14.1521 21.3606V21.3586Z" fill="#8F92A1" />
                </svg>
                Start
            </li>
            <li class="step <?= $step >= 1 ? 'complete' : '' ?>" onclick="go_to_step(1)">
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M30 15C30 23.2843 23.2843 30 15 30C6.71573 30 0 23.2843 0 15C0 6.71573 6.71573 0 15 0C23.2843 0 30 6.71573 30 15Z" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.142822 14.9997C0.142822 11.0594 1.70812 7.28039 4.49438 4.49413C7.28063 1.70788 11.0596 0.142578 15 0.142578C18.9403 0.142578 22.7193 1.70788 25.5056 4.49413C28.2918 7.28039 29.8571 11.0594 29.8571 14.9997C29.8571 18.9401 28.2918 22.7191 25.5056 25.5053C22.7193 28.2916 18.9403 29.8569 15 29.8569C11.0596 29.8569 7.28063 28.2916 4.49438 25.5053C1.70812 22.7191 0.142822 18.9401 0.142822 14.9997ZM14.1521 21.3586L22.7059 10.6654L21.1607 9.42928L13.8669 18.5436L8.70054 14.239L7.43273 15.7604L14.1521 21.3606V21.3586Z" fill="#8F92A1" />
                </svg>
                Pickup Address
            </li>
            <li class="step <?= $step >= 2 ? 'complete' : '' ?>" onclick="go_to_step(2)">
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M30 15C30 23.2843 23.2843 30 15 30C6.71573 30 0 23.2843 0 15C0 6.71573 6.71573 0 15 0C23.2843 0 30 6.71573 30 15Z" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.142822 14.9997C0.142822 11.0594 1.70812 7.28039 4.49438 4.49413C7.28063 1.70788 11.0596 0.142578 15 0.142578C18.9403 0.142578 22.7193 1.70788 25.5056 4.49413C28.2918 7.28039 29.8571 11.0594 29.8571 14.9997C29.8571 18.9401 28.2918 22.7191 25.5056 25.5053C22.7193 28.2916 18.9403 29.8569 15 29.8569C11.0596 29.8569 7.28063 28.2916 4.49438 25.5053C1.70812 22.7191 0.142822 18.9401 0.142822 14.9997ZM14.1521 21.3586L22.7059 10.6654L21.1607 9.42928L13.8669 18.5436L8.70054 14.239L7.43273 15.7604L14.1521 21.3606V21.3586Z" fill="#8F92A1" />
                </svg>
                Car Info
            </li>
            <li class="step <?= $step >= 3 ? 'complete' : '' ?>" onclick="go_to_step(3)">
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M30 15C30 23.2843 23.2843 30 15 30C6.71573 30 0 23.2843 0 15C0 6.71573 6.71573 0 15 0C23.2843 0 30 6.71573 30 15Z" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.142822 14.9997C0.142822 11.0594 1.70812 7.28039 4.49438 4.49413C7.28063 1.70788 11.0596 0.142578 15 0.142578C18.9403 0.142578 22.7193 1.70788 25.5056 4.49413C28.2918 7.28039 29.8571 11.0594 29.8571 14.9997C29.8571 18.9401 28.2918 22.7191 25.5056 25.5053C22.7193 28.2916 18.9403 29.8569 15 29.8569C11.0596 29.8569 7.28063 28.2916 4.49438 25.5053C1.70812 22.7191 0.142822 18.9401 0.142822 14.9997ZM14.1521 21.3586L22.7059 10.6654L21.1607 9.42928L13.8669 18.5436L8.70054 14.239L7.43273 15.7604L14.1521 21.3606V21.3586Z" fill="#8F92A1" />
                </svg>
                Pricing
            </li>
            <li class="step <?= $step >= 4 ? 'complete' : '' ?>" onclick="go_to_step(4)">
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M30 15C30 23.2843 23.2843 30 15 30C6.71573 30 0 23.2843 0 15C0 6.71573 6.71573 0 15 0C23.2843 0 30 6.71573 30 15Z" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.142822 14.9997C0.142822 11.0594 1.70812 7.28039 4.49438 4.49413C7.28063 1.70788 11.0596 0.142578 15 0.142578C18.9403 0.142578 22.7193 1.70788 25.5056 4.49413C28.2918 7.28039 29.8571 11.0594 29.8571 14.9997C29.8571 18.9401 28.2918 22.7191 25.5056 25.5053C22.7193 28.2916 18.9403 29.8569 15 29.8569C11.0596 29.8569 7.28063 28.2916 4.49438 25.5053C1.70812 22.7191 0.142822 18.9401 0.142822 14.9997ZM14.1521 21.3586L22.7059 10.6654L21.1607 9.42928L13.8669 18.5436L8.70054 14.239L7.43273 15.7604L14.1521 21.3606V21.3586Z" fill="#8F92A1" />
                </svg>
                Car Images
            </li>
            <li class="step <?= $step >= 5 ? 'complete' : '' ?>" onclick="go_to_step(5)">
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M30 15C30 23.2843 23.2843 30 15 30C6.71573 30 0 23.2843 0 15C0 6.71573 6.71573 0 15 0C23.2843 0 30 6.71573 30 15Z" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.142822 14.9997C0.142822 11.0594 1.70812 7.28039 4.49438 4.49413C7.28063 1.70788 11.0596 0.142578 15 0.142578C18.9403 0.142578 22.7193 1.70788 25.5056 4.49413C28.2918 7.28039 29.8571 11.0594 29.8571 14.9997C29.8571 18.9401 28.2918 22.7191 25.5056 25.5053C22.7193 28.2916 18.9403 29.8569 15 29.8569C11.0596 29.8569 7.28063 28.2916 4.49438 25.5053C1.70812 22.7191 0.142822 18.9401 0.142822 14.9997ZM14.1521 21.3586L22.7059 10.6654L21.1607 9.42928L13.8669 18.5436L8.70054 14.239L7.43273 15.7604L14.1521 21.3606V21.3586Z" fill="#8F92A1" />
                </svg>
                Documents
            </li>
        </ul>
    <?php
    } else {
        ob_start();
    ?>
        <ul>
            <li class="step <?= $step >= 0 ? 'complete' : '' ?>" onclick="go_to_step(0)">
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M30 15C30 23.2843 23.2843 30 15 30C6.71573 30 0 23.2843 0 15C0 6.71573 6.71573 0 15 0C23.2843 0 30 6.71573 30 15Z" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.142822 14.9997C0.142822 11.0594 1.70812 7.28039 4.49438 4.49413C7.28063 1.70788 11.0596 0.142578 15 0.142578C18.9403 0.142578 22.7193 1.70788 25.5056 4.49413C28.2918 7.28039 29.8571 11.0594 29.8571 14.9997C29.8571 18.9401 28.2918 22.7191 25.5056 25.5053C22.7193 28.2916 18.9403 29.8569 15 29.8569C11.0596 29.8569 7.28063 28.2916 4.49438 25.5053C1.70812 22.7191 0.142822 18.9401 0.142822 14.9997ZM14.1521 21.3586L22.7059 10.6654L21.1607 9.42928L13.8669 18.5436L8.70054 14.239L7.43273 15.7604L14.1521 21.3606V21.3586Z" fill="#8F92A1" />
                </svg>
                Start
            </li>
            <li class="step <?= $step >= 1 ? 'complete' : '' ?>" onclick="go_to_step(1)">
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M30 15C30 23.2843 23.2843 30 15 30C6.71573 30 0 23.2843 0 15C0 6.71573 6.71573 0 15 0C23.2843 0 30 6.71573 30 15Z" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.142822 14.9997C0.142822 11.0594 1.70812 7.28039 4.49438 4.49413C7.28063 1.70788 11.0596 0.142578 15 0.142578C18.9403 0.142578 22.7193 1.70788 25.5056 4.49413C28.2918 7.28039 29.8571 11.0594 29.8571 14.9997C29.8571 18.9401 28.2918 22.7191 25.5056 25.5053C22.7193 28.2916 18.9403 29.8569 15 29.8569C11.0596 29.8569 7.28063 28.2916 4.49438 25.5053C1.70812 22.7191 0.142822 18.9401 0.142822 14.9997ZM14.1521 21.3586L22.7059 10.6654L21.1607 9.42928L13.8669 18.5436L8.70054 14.239L7.43273 15.7604L14.1521 21.3606V21.3586Z" fill="#8F92A1" />
                </svg>
                Pickup Address
            </li>
            <li class="step <?= $step >= 2 ? 'complete' : '' ?>" onclick="go_to_step(2)">
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M30 15C30 23.2843 23.2843 30 15 30C6.71573 30 0 23.2843 0 15C0 6.71573 6.71573 0 15 0C23.2843 0 30 6.71573 30 15Z" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.142822 14.9997C0.142822 11.0594 1.70812 7.28039 4.49438 4.49413C7.28063 1.70788 11.0596 0.142578 15 0.142578C18.9403 0.142578 22.7193 1.70788 25.5056 4.49413C28.2918 7.28039 29.8571 11.0594 29.8571 14.9997C29.8571 18.9401 28.2918 22.7191 25.5056 25.5053C22.7193 28.2916 18.9403 29.8569 15 29.8569C11.0596 29.8569 7.28063 28.2916 4.49438 25.5053C1.70812 22.7191 0.142822 18.9401 0.142822 14.9997ZM14.1521 21.3586L22.7059 10.6654L21.1607 9.42928L13.8669 18.5436L8.70054 14.239L7.43273 15.7604L14.1521 21.3606V21.3586Z" fill="#8F92A1" />
                </svg>
                Car Info
            </li>
            <!-- <li class="step <?= $step >= 3 ? 'complete' : '' ?>" onclick="go_to_step(3)">
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M30 15C30 23.2843 23.2843 30 15 30C6.71573 30 0 23.2843 0 15C0 6.71573 6.71573 0 15 0C23.2843 0 30 6.71573 30 15Z" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.142822 14.9997C0.142822 11.0594 1.70812 7.28039 4.49438 4.49413C7.28063 1.70788 11.0596 0.142578 15 0.142578C18.9403 0.142578 22.7193 1.70788 25.5056 4.49413C28.2918 7.28039 29.8571 11.0594 29.8571 14.9997C29.8571 18.9401 28.2918 22.7191 25.5056 25.5053C22.7193 28.2916 18.9403 29.8569 15 29.8569C11.0596 29.8569 7.28063 28.2916 4.49438 25.5053C1.70812 22.7191 0.142822 18.9401 0.142822 14.9997ZM14.1521 21.3586L22.7059 10.6654L21.1607 9.42928L13.8669 18.5436L8.70054 14.239L7.43273 15.7604L14.1521 21.3606V21.3586Z" fill="#8F92A1" />
                </svg>
                Protection Plan
            </li> -->
            <li class="step <?= $step >= 3 ? 'complete' : '' ?>" onclick="go_to_step(3)">
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M30 15C30 23.2843 23.2843 30 15 30C6.71573 30 0 23.2843 0 15C0 6.71573 6.71573 0 15 0C23.2843 0 30 6.71573 30 15Z" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.142822 14.9997C0.142822 11.0594 1.70812 7.28039 4.49438 4.49413C7.28063 1.70788 11.0596 0.142578 15 0.142578C18.9403 0.142578 22.7193 1.70788 25.5056 4.49413C28.2918 7.28039 29.8571 11.0594 29.8571 14.9997C29.8571 18.9401 28.2918 22.7191 25.5056 25.5053C22.7193 28.2916 18.9403 29.8569 15 29.8569C11.0596 29.8569 7.28063 28.2916 4.49438 25.5053C1.70812 22.7191 0.142822 18.9401 0.142822 14.9997ZM14.1521 21.3586L22.7059 10.6654L21.1607 9.42928L13.8669 18.5436L8.70054 14.239L7.43273 15.7604L14.1521 21.3606V21.3586Z" fill="#8F92A1" />
                </svg>
                Pricing
            </li>
            <li class="step <?= $step >= 4 ? 'complete' : '' ?>" onclick="go_to_step(4)">
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M30 15C30 23.2843 23.2843 30 15 30C6.71573 30 0 23.2843 0 15C0 6.71573 6.71573 0 15 0C23.2843 0 30 6.71573 30 15Z" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.142822 14.9997C0.142822 11.0594 1.70812 7.28039 4.49438 4.49413C7.28063 1.70788 11.0596 0.142578 15 0.142578C18.9403 0.142578 22.7193 1.70788 25.5056 4.49413C28.2918 7.28039 29.8571 11.0594 29.8571 14.9997C29.8571 18.9401 28.2918 22.7191 25.5056 25.5053C22.7193 28.2916 18.9403 29.8569 15 29.8569C11.0596 29.8569 7.28063 28.2916 4.49438 25.5053C1.70812 22.7191 0.142822 18.9401 0.142822 14.9997ZM14.1521 21.3586L22.7059 10.6654L21.1607 9.42928L13.8669 18.5436L8.70054 14.239L7.43273 15.7604L14.1521 21.3606V21.3586Z" fill="#8F92A1" />
                </svg>
                Car Images
            </li>
            <li class="step <?= $step >= 5 ? 'complete' : '' ?>" onclick="go_to_step(5)">
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M30 15C30 23.2843 23.2843 30 15 30C6.71573 30 0 23.2843 0 15C0 6.71573 6.71573 0 15 0C23.2843 0 30 6.71573 30 15Z" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.142822 14.9997C0.142822 11.0594 1.70812 7.28039 4.49438 4.49413C7.28063 1.70788 11.0596 0.142578 15 0.142578C18.9403 0.142578 22.7193 1.70788 25.5056 4.49413C28.2918 7.28039 29.8571 11.0594 29.8571 14.9997C29.8571 18.9401 28.2918 22.7191 25.5056 25.5053C22.7193 28.2916 18.9403 29.8569 15 29.8569C11.0596 29.8569 7.28063 28.2916 4.49438 25.5053C1.70812 22.7191 0.142822 18.9401 0.142822 14.9997ZM14.1521 21.3586L22.7059 10.6654L21.1607 9.42928L13.8669 18.5436L8.70054 14.239L7.43273 15.7604L14.1521 21.3606V21.3586Z" fill="#8F92A1" />
                </svg>
                Documents
            </li>
            <!-- <li class="step <?= $step >= 7 ? 'complete' : '' ?>" onclick="go_to_step(7)">
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M30 15C30 23.2843 23.2843 30 15 30C6.71573 30 0 23.2843 0 15C0 6.71573 6.71573 0 15 0C23.2843 0 30 6.71573 30 15Z" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.142822 14.9997C0.142822 11.0594 1.70812 7.28039 4.49438 4.49413C7.28063 1.70788 11.0596 0.142578 15 0.142578C18.9403 0.142578 22.7193 1.70788 25.5056 4.49413C28.2918 7.28039 29.8571 11.0594 29.8571 14.9997C29.8571 18.9401 28.2918 22.7191 25.5056 25.5053C22.7193 28.2916 18.9403 29.8569 15 29.8569C11.0596 29.8569 7.28063 28.2916 4.49438 25.5053C1.70812 22.7191 0.142822 18.9401 0.142822 14.9997ZM14.1521 21.3586L22.7059 10.6654L21.1607 9.42928L13.8669 18.5436L8.70054 14.239L7.43273 15.7604L14.1521 21.3606V21.3586Z" fill="#8F92A1" />
                </svg>
                Add Tracker
            </li> -->

            <li class="step <?= $step >= 6 ? 'complete' : '' ?>" onclick="go_to_step(6)">
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M30 15C30 23.2843 23.2843 30 15 30C6.71573 30 0 23.2843 0 15C0 6.71573 6.71573 0 15 0C23.2843 0 30 6.71573 30 15Z" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.142822 14.9997C0.142822 11.0594 1.70812 7.28039 4.49438 4.49413C7.28063 1.70788 11.0596 0.142578 15 0.142578C18.9403 0.142578 22.7193 1.70788 25.5056 4.49413C28.2918 7.28039 29.8571 11.0594 29.8571 14.9997C29.8571 18.9401 28.2918 22.7191 25.5056 25.5053C22.7193 28.2916 18.9403 29.8569 15 29.8569C11.0596 29.8569 7.28063 28.2916 4.49438 25.5053C1.70812 22.7191 0.142822 18.9401 0.142822 14.9997ZM14.1521 21.3586L22.7059 10.6654L21.1607 9.42928L13.8669 18.5436L8.70054 14.239L7.43273 15.7604L14.1521 21.3606V21.3586Z" fill="#8F92A1" />
                </svg>
                Payment
            </li>


        </ul>
    <?php
    }
    $html = ob_get_clean();
    if ($return) {
        return $html;
    }
    echo $html;
}
function driver_main_nav($user)
{
    ?>
    <ul>
        <li class="<?= active_state('driver_reservations') ?>">
            <a href="<?= route('driver.order.index') ?>"><img src="<?= asset('/img/car.png') ?>" class="img"><img src="<?= asset('/img/car-hover.png') ?>" alt="user" class="hover-img">My Reservations</a>
        </li>
        <li class="<?= active_state('driver_dashboard') ?> ">
            <a href="<?= route('driver.dashboard') ?>"><img src="<?= asset('/img/aside-clock.png') ?>" class="img" alt="user"><img src="<?= asset('/img/aside-clock-hover.png') ?>" class="hover-img" alt="#">Driver Dashboard</a>
        </li>
        <li class="<?= active_state('driver_transactions') ?>">
            <a href="<?= route('driver.transaction.index') ?>"><img src="<?= asset('/img/aside-icon.png') ?>" class="img" alt="user"><img src="<?= asset('/img/transaction-hover.png') ?>" class="hover-img" alt="#"> Transactions</a>
        </li>
        <li class="<?= active_state('driver_referrals') ?>">
            <a href="<?= route('driver.referrals') ?>"><img src="<?= asset('/img/Group 1000006261.png') ?>" class="img" alt="user"> <img src="<?= asset('/img/profiles-hover.png') ?>" class="hover-img" alt="#"> Refer and Earn</a>
        </li>
        <li class="<?= active_state('driver_refund_request') ?>">
            <a href="<?= route('driver.refund.request') ?>"><img src="<?= asset('/img/Group 1000006261.png') ?>" class="img" alt="user"> <img src="<?= asset('/img/profiles-hover.png') ?>" class="hover-img" alt="#"> Refunds</a>
        </li>
        <li class="">
            <a href="<?= route('home') ?>">
                <img src="<?= asset('/img/homeIcon.png') ?>" style="opacity: .65;" class="img" alt="user">
                <img src="<?= asset('/img/homeIconHover.png') ?>" class="hover-img" alt="user">
                Home</a>
        </li>
    </ul>
<?php
}
function driver_secondary_nav()
{
    $countMessages = auth()->user()->getUnseenMessages();
?>
    <ul style="position : relative">
        <li class="<?= active_state('driver_chats') ?>">
            <?php
            if ($countMessages >= 1) { ?>
                <p class="MessageCount"><?php echo $countMessages ?></p>
            <?php } ?>
            <a href="<?= route('driver.chats') ?>">
                <img src="<?= asset('/img/fluent_chat-32-regular.png') ?>" class="img" alt="user">
                <img src="<?= asset('/img/chat-hover.png') ?>" class="hover-img" alt="#">
                Message
                <?php if ($countMessages > 0) : ?>
                    <span class="message-count" id="msg_count" style="position: absolute;
        right: 7px;
        top: -8px;
        background: #ff2f2f;
        height: 20px;
        width: 20px;
        border-radius: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 15px;"><?= $countMessages ?></span>
                <?php endif; ?>
            </a>
        </li>
        <li>
            <a href="<?= route('logout') ?>">
                <img src="<?= asset('/img/log-out.png') ?>" class="img" alt="user">
                <img src="<?= asset('/img/log-out-hover.png') ?>" class="hover-img" alt="#"> logout
            </a>
        </li>
    </ul>

<?php
}



function owner_main_nav()
{
?>
    <ul>
        <li class="link <?= active_state('owner_dashboard') ?>">
            <a href="<?= route('owner.dashboard') ?>">
                <img src="<?= asset('/img/user.png') ?>" class="img">
                <img src="<?= asset('/img/user-hover.png') ?>" alt="user" class="hover-img">
                <span class="text">Owner Dashboard</span>
            </a>
        </li>
        <li class="link <?= active_state('owner_orders') ?>">
            <a href="<?= route('owner.order.index') ?>">
                <img src="<?= asset('/img/car.png') ?>" class="img">
                <img src="<?= asset('/img/car-hover.png') ?>" alt="car" class="hover-img">
                <span class="text">Rentals</span>
            </a>
        </li>
        <li class="link <?= active_state('owner_listings') ?>">
            <a href="<?= route('owner.listing.index') ?>">
                <img src="<?= asset('/img/listing.png') ?>" class="img">
                <img src="<?= asset('/img/listing-hover.png') ?>" alt="listing" class="hover-img">
                <span class="text">Listings</span>
            </a>
        </li>
        <li class="link <?= active_state('owner_financials') ?>">
            <a href="<?= route('owner.transaction.index') ?>">
                <img src="<?= asset('/img/coin.png') ?>" class="img">
                <img src="<?= asset('/img/coin-hover.png') ?>" alt="coin" class="hover-img">
                <span class="text">Financial</span>
            </a>
        </li>
        <li class="link <?= active_state('owner_insurance') ?>">
            <a href="<?= route('owner.insurance.index') ?>">
                <img src="<?= asset('/img/coin.png') ?>" class="img">
                <img src="<?= asset('/img/coin-hover.png') ?>" alt="coin" class="hover-img">
                <span class="text">Insurance</span>
            </a>
        </li>
        <li class="link <?= active_state('owner_wallet') ?>">
            <a href="<?= route('owner.wallet') ?>">
                <img src="<?= asset('/img/wallet.png') ?>" class="img">
                <img src="<?= asset('/img/wallet-hover.png') ?>" alt="wallet" class="hover-img">
                <span class="text">My Wallet</span>
            </a>
        </li>
        <li class="link <?= active_state('owner_refund_request') ?>">
            <a href="<?= route('owner.refund.request') ?>">
                <img src="<?= asset('/img/wallet.png') ?>" class="img">
                <img src="<?= asset('/img/wallet-hover.png') ?>" alt="wallet" class="hover-img">
                <span class="text">Refunds</span>
            </a>
        </li>
        <li class="<?= active_state('owner_referrals') ?>">
            <a href="<?= route('owner.referrals') ?>"><img src="<?= asset('/img/Group 1000006261.png') ?>" class="img" alt="user"> <img src="<?= asset('/img/profiles-hover.png') ?>" class="hover-img" alt="#"> Refer and Earn</a>
        </li>
        <li class="">
            <a href="<?= route('home') ?>">
                <img src="<?= asset('/img/homeIcon.png') ?>" style="opacity: .65;" class="img" alt="user">
                <img src="<?= asset('/img/homeIconHover.png') ?>" class="hover-img" alt="user">
                Home</a>
        </li>
    </ul>
<?php
}
function owner_secondary_nav()
{
    $countMessages = auth()->user()->getUnseenMessages();
?>
    <?php
    if ($countMessages > 1) { ?>
        <p class="MessageCount"><?php echo $countMessages ?></p>
    <?php } ?>
    <ul>
        <li class="link <?= active_state('owner_chats') ?>">
            <a href="<?= route('owner.chats') ?>">
                <img src="<?= asset('/img/fluent_chat-32-regular.png') ?>" class="img" alt="user">
                <img src="<?= asset('/img/chat-hover.png') ?>" class="hover-img" alt="#">
                <span class="text">Message</span>
                <?php if ($countMessages > 0) : ?>
                    <span class="message-count" id="msg_count" style="position: absolute;
        right: 7px;
        top: -8px;
        background: #ff2f2f;
        height: 20px;
        width: 20px;
        border-radius: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 15px;"><?= $countMessages ?></span>
                <?php endif; ?>
            </a>
        </li>
        <li class="link <?= active_state('owner_settings') ?>">
            <a href="<?= route('owner.settings') ?>">
                <img src="<?= asset('/img/settings.png') ?>" class="img" alt="settings">
                <img src="<?= asset('/img/settings-hover.png') ?>" class="hover-img" alt="#">
                <span class="text">Settings</span>
            </a>
        </li>

    </ul>

<?php
}

function admin_main_nav()
{
?>

    <ul class="admin_primary_nav">
        <li class="dropdownNav link">
            <a href="javascript:void(0)" onclick="this.parentElement.querySelector('ul').classList.toggle('active')">
                <input type="checkbox">
                <img src="<?= asset('/img/user-list.png') ?>" class="img">
                <img src="<?= asset('/img/user-list-active.png') ?>" alt="user" class="hover-img">
                Users
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                    <path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z" />
                </svg>
            </a>
            <ul class="accordion">
                <!-- <li class="link <?= check_state('users.index') ?>">
                    <a class="active" href="<?= route('admin.users.index') ?>">
                        <img src="<?= asset('/img/user.png') ?>" class="img" alt="user">
                        <img src="<?= asset('/img/user-hover.png') ?>" class="hover-img" alt="#">
                        Users
                    </a>
                </li> -->
                <li class="link <?= active_state('admin_drivers') ?>">
                    <a class="active" href="<?= route('admin.drivers.index') ?>">
                        <img src="<?= asset('/img/car.png') ?>" class="img" alt="user">
                        <img src="<?= asset('/img/car-hover.png') ?>" class="hover-img" alt="#">
                        Drivers
                    </a>
                </li>
                <li class="link <?= active_state('admin_owners') ?>">
                    <a class="active" href="<?= route('admin.owners.index') ?>">
                        <img src="<?= asset('/img/user.png') ?>" class="img" alt="user">
                        <img src="<?= asset('/img/user-hover.png') ?>" class="hover-img" alt="#">
                        Owners
                    </a>
                </li>
                <li class="link <?= active_state('admin_mods') ?>">
                    <a href="<?= route('admin.mods.index') ?>">
                        <img src="<?= asset('/img/moderator.png') ?>" class="img" alt="user">
                        <img src="<?= asset('/img/moderator-hover.png') ?>" class="hover-img" alt="#">
                        Moderators
                    </a>
                </li>
            </ul>
        </li>
        <li class="link <?= active_state('admin_listings') ?>">
            <a href="<?= route('admin.listings.index') ?>">
                <img src="<?= asset('/img/Group.png') ?>" class="img" alt="user">
                <img src="<?= asset('/img/listing-hover.png') ?>" class="hover-img" alt="#">
                Listing
            </a>
        </li>

        <li class="link <?= active_state('admin_refunds') ?>">
            <a href="<?= route('admin.refund.request') ?>">
                <img src="<?= asset('/img/Group.png') ?>" class="img" alt="user">
                <img src="<?= asset('/img/listing-hover.png') ?>" class="hover-img" alt="#">
                Refunds
            </a>
        </li>

        <li class="link <?= active_state('admin_reservations') ?>">
            <a href="<?= route('admin.reservations.index') ?>">
                <img src="<?= asset('/img/reservation.png') ?>" class="img" alt="user">
                <img src="<?= asset('/img/reservation-hover.png') ?>" class="hover-img" alt="#">
                Reservation
            </a>
        </li>

        <li class="link <?= active_state('admin_make_model') ?>">
            <a href="<?= route('admin.make.model.index') ?>">
                <img src="<?= asset('/img/reservation.png') ?>" class="img" alt="user">
                <img src="<?= asset('/img/reservation-hover.png') ?>" class="hover-img" alt="#">
                Make & Model
            </a>
        </li>

        <li class="link <?= active_state('admin_banks') ?>">
            <a href="<?= route('admin.banks.index') ?>">
                <img src="<?= asset('/img/reservation.png') ?>" class="img" alt="user">
                <img src="<?= asset('/img/reservation-hover.png') ?>" class="hover-img" alt="#">
                Banks
            </a>
        </li>

        <li class="link <?= active_state('admin_withdraw') ?>">
            <a href="<?= route('admin.withdraw.index') ?>">
                <img src="<?= asset('/img/reservation.png') ?>" class="img" alt="user">
                <img src="<?= asset('/img/reservation-hover.png') ?>" class="hover-img" alt="#">
                Withdraw
            </a>
        </li>

        <?php
        if (auth()->user()->role == 'admin') {
        ?>
            <li class="link <?= active_state('admin_payment') ?>">
                <a href="<?= route('admin.payment.index') ?>">
                    <img src="<?= asset('/img/payment-management.png') ?>" class="img" alt="user">
                    <img src="<?= asset('/img/payment-management-hover.png') ?>" class="hover-img" alt="#">
                    Payment
                    Management
                </a>
            </li>
            <li class="link <?= active_state('admin_analytics') ?>">
                <a href="<?= route('admin.analytics.index') ?>">
                    <img src="<?= asset('/img/reporting-analysis.png') ?>" class="img" alt="user">
                    <img src="<?= asset('/img/reporting-analysis-hover.png') ?>" class="hover-img" alt="#">
                    Reporting
                    and
                    Analytics
                </a>
            </li>
        <?php
        }
        ?>
        <li class="dropdownNav link  ">
            <a href="<?= "javascript:void(0)" ?>" class="active" onclick="this.parentElement.querySelector('ul').classList.toggle('active')">
                <input type="checkbox">
                <img src="<?= asset('/img/content-management.png') ?>" class="img">
                <img src="<?= asset('/img/content-management-hover.png') ?>" alt="user" class="hover-img">Content
                Management
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                    <path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z" />
                </svg>
            </a>
            <ul class="accordion">
                <li class="link <?= active_state('admin_faqs') ?>">
                    <a href="<?= route('admin.faqs.index') ?>">
                        <img src="<?= asset('/img/faq.png') ?>" class="img" alt="user">
                        <img src="<?= asset('/img/faq-hover.png') ?>" class="hover-img" alt="#">
                        Faqs
                    </a>
                </li>
                <li class="link <?= active_state('admin_terms') ?>">
                    <a href="<?= route('admin.terms.index') ?>">
                        <img src="<?= asset('/img/terms-service.png') ?>" class="img" alt="user">
                        <img src="<?= asset('/img/terms-service-hover.png') ?>" class="hover-img" alt="#">
                        Terms of Services
                    </a>
                </li>
                <li class="link <?= active_state('admin_privacy') ?>">
                    <a href="<?= route('admin.privacy.index') ?>">
                        <img src="<?= asset('/img/settings.png') ?>" class="img" alt="user"> <img src="<?= asset('/img/settings-hover.png') ?>" class="hover-img" alt="#">Privacy
                        Policy
                    </a>
                </li>
            </ul>
        </li>
    </ul>
<?php
}

function admin_secondary_nav()
{
    $countMessages = auth()->user()->getUnseenMessages();
?>
    <ul>
        <li class="link <?= active_state('owner_chats') ?>">
            <a href="<?= route('admin.chats') ?>">
                <img src="<?= asset('/img/fluent_chat-32-regular.png') ?>" class="img" alt="user">
                <img src="<?= asset('/img/chat-hover.png') ?>" class="hover-img" alt="#">
                <span class="text">Message</span>
                <?php if ($countMessages > 0) : ?>
                    <span class="message-count" id="msg_count" style="position: absolute;
        right: 7px;
        top: -8px;
        background: #ff2f2f;
        height: 20px;
        width: 20px;
        border-radius: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 15px;"><?= $countMessages ?></span>
                <?php endif; ?>
            </a>
        </li>
        <!-- <li class="link <?= active_state('owner_settings') ?>">
            <a href="<?= route('admin.settings') ?>">
                <img src="<?= asset('/img/settings.png') ?>" class="img" alt="settings">
                <img src="<?= asset('/img/settings-hover.png') ?>" class="hover-img" alt="#">
                <span class="text">Settings</span>
            </a>
        </li> -->

        <li class="link <?= active_state('owner_settings') ?>">
            <a href="<?= route('admin.referals.index') ?>">
                <img src="<?= asset('/img/settings.png') ?>" class="img" alt="settings">
                <img src="<?= asset('/img/settings-hover.png') ?>" class="hover-img" alt="#">
                <span class="text">Referals</span>
            </a>
        </li>

        <li class="link">
            <a href="<?= route('logout') ?>">
                <img src="<?= asset('/img/log-out.png') ?>" class="img" alt="user">
                <img src="<?= asset('/img/log-out-hover.png') ?>" class="hover-img" alt="#">
                <span class="text">Logout</span>
            </a>
        </li>
    </ul>

<?php
}
function static_main_nav()
{
?>
    <a class="logo" href="<?= route('home') ?>">
        <img src="<?= asset('img/logos/alt_colored.png') ?>" alt="">
    </a>
    <ul class="links">
        <div class="close_button" onclick="document.body.classList.toggle('nav_open')">
            <span class="bar"></span>
            <span class="bar"></span>
        </div>
        <li class="link">
            <a href="<?= route('car-rental') ?>">
                Rent a car 
            </a>
        </li>
        <li class="link">
            <a href="<?= route('list-your-car') ?>">
                Become a host
            </a>
        </li>        
        <li class="link">
            <a href="<?= route('about') ?>">
                How it works
            </a>
        </li>
        <li class="link">
            <a href="<?= route('contact') ?>">
                Help
            </a>
        </li>
        <div class="right rightButtons">
            <?php if (auth()->check()) : ?>
                <!-- User is logged in, display dashboard link -->
                <div class="link"><a href="<?= route('dashboard') ?>">Dashboard</a></div>
            <?php else : ?>
                <!-- User is not logged in, display login and register links -->
                <div class="link"><a href="<?= route('login') ?>">Login</a></div>
                <div class="link"><a href="<?= route('register') ?>">Register</a></div>
            <?php endif; ?>
            <a href="<?= route('owner.listing.create') ?>" class="link button blue_button">Become a Host</a>
        </div>
    </ul>
    <div class="right">
        <?php if (auth()->check()) : ?>
            <!-- User is logged in, display dashboard link -->
            <div class="link"><a href="<?= route('dashboard') ?>">Dashboard</a></div>
        <?php else : ?>
            <!-- User is not logged in, display login and register links -->
            <div class="link"><a href="<?= route('login') ?>">Login</a></div>
            <div class="link"><a href="<?= route('register') ?>">Register</a></div>
        <?php endif; ?>
        <a href="<?= route('owner.listing.create') ?>" class="link button blue_button">List your car</a>
    </div>
    <div class="hamburger" onclick="document.body.classList.toggle('nav_open')">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
    </div>

<?php
}


function get_random_number($max)
{
    return substr(str_shuffle(str_repeat("0123456789abcdefghijklmnopqrstuvwxyz", 5)), 0, $max);
}

function get_ranges($start, $end, $numRanges = 5)
{
    // Calculate the interval size
    $intervalSize = ($end - $start) / $numRanges;

    // Initialize an array to store the ranges
    $ranges = [];

    // Create the ranges
    for ($i = 0; $i < $numRanges; $i++) {
        $rangeStart = $start + ($i * $intervalSize);
        $rangeEnd = $start + (($i + 1) * $intervalSize);
        $ranges[] = [$rangeStart, $rangeEnd];
    }

    // Ensure the last range ends exactly at the specified end value
    $ranges[$numRanges - 1][1] = $end;

    return $ranges;
}

function getStarsHtml($ids, $side)
{
    if ($side == 'driver') {
        $avg = Review::where('driver_id', $ids)->avg('rating');
    } else {
        $avg = Review::where('owner_id', $ids)->avg('rating');
    }


    $filledStars = (int) $avg;
    $halfStar = $avg - $filledStars >=  0.5 ? true : false;

    $html = '';
    for ($i =  1; $i <=  5; $i++) {
        if ($i <= $filledStars) {
            $html .= '<svg style="margin-right: -84px" width="100" height="10" viewBox="0  0  61  10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.26316  8.03684L8.51579  10L7.65263  6.3L10.5263  3.81053L6.74211  3.48947L5.26316  0L3.78421  3.48947L0  3.81053L2.87368  6.3L2.01053  10L5.26316  8.03684Z" fill="#FFD748" /></svg>';
        } elseif ($halfStar) {
            $html .= '<svg style="margin-right: -84px" width="100" height="10" viewBox="0  0  61  10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.26316  8.03684L8.51579  10L7.65263  6.3L10.5263  3.81053L6.74211  3.48947L5.26316  0L3.78421  3.48947L0  3.81053L2.87368  6.3L2.01053  10L5.26316  8.03684Z" fill="#FFD748" /></svg>';
            $halfStar = false;
        } else {
            $html .= '<svg style="margin-right: -84px" width="100" height="10" viewBox="0  0  61  10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.26316  8.03684L8.51579  10L7.65263  6.3L10.5263  3.81053L6.74211  3.48947L5.26316  0L3.78421  3.48947L0  3.81053L2.87368  6.3L2.01053  10L5.26316  8.03684Z" fill="#E0E0E0" /></svg>';
        }
    }

    return $html;
}

function getStarsHtmlMobile($idss, $sides)
{
    if ($sides == 'driver') {
        $avg = Review::where('driver_id', $idss)->avg('rating');
    } else {
        $avg = Review::where('owner_id', $idss)->avg('rating');
    }


    $filledStars = (int) $avg;
    $halfStar = $avg - $filledStars >=  0.5 ? true : false;

    $html = '';
    for ($j =  1; $j <=  5; $j++) {
        if ($j <= $filledStars) {
            $html .= '<svg style="" width="10" height="10" viewBox="0  0  13  12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.5 9.64421L10.517 12L9.451 7.56L13 4.57263L8.3265 4.18737L6.5 0L4.6735 4.18737L0 4.57263L3.549 7.56L2.483 12L6.5 9.64421Z" fill="#FFC700" /></svg>';
        } elseif ($halfStar) {
            $html .= '<svg style="" width="10" height="10" viewBox="0  0  13  12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.5 9.64421L10.517 12L9.451 7.56L13 4.57263L8.3265 4.18737L6.5 0L4.6735 4.18737L0 4.57263L3.549 7.56L2.483 12L6.5 9.64421Z" fill="#FFC700" /></svg>';
            $halfStar = false;
        } else {
            $html .= '<svg style="" width="10" height="10" viewBox="0  0  13  12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.5 9.64421L10.517 12L9.451 7.56L13 4.57263L8.3265 4.18737L6.5 0L4.6735 4.18737L0 4.57263L3.549 7.56L2.483 12L6.5 9.64421Z" fill="#FFC700" /></svg>';
        }
    }

    return $html;
}


function getReceipt($order_id)
{
    $attachment = Attachment::where('attachment_type', Order::class)
        ->where('attachment_id', $order_id)
        ->where('key', 'order_bank_receipt')->first();
    if ($attachment) {
        return $attachment->file;
    }

    return null;
}

function getListingReceipt($listing_id)
{
    $attachment = Attachment::where('attachment_type', Listing::class)
        ->where('attachment_id', $listing_id)
        ->where('key', 'transaction_receipt')->first();
    if ($attachment) {
        return $attachment->file;
    }

    return null;
}

// function adminTotalBalance()
// {
//     $admin_revnew = Transaction::select('admin_amount')->sum('admin_amount');

//     if ($admin_revnew > 0) {
//         return number_format($admin_revnew) ?? '0';
//     } else {
//         return 0;
//     }
// }

function adminTotalBalance($fromDate = null, $toDate = null, $searchType = null, $searchDate = null)
{
    $query = Transaction::query();

    if ($searchType == 'daily' && $searchDate) {
        // Filter for a specific day
        $query->whereDate('date', $searchDate);
    } elseif ($searchType == 'weekly' && $searchDate) {
        // Filter for the entire week starting from the given date
        $startDate = Carbon::parse($searchDate)->startOfWeek();
        $endDate = Carbon::parse($searchDate)->endOfWeek();
        $query->whereBetween('date', [$startDate, $endDate]);
    } elseif ($searchType == 'monthly' && $searchDate) {
        // Filter for the entire month starting from the given date
        $startDate = Carbon::parse($searchDate)->startOfMonth();
        $endDate = Carbon::parse($searchDate)->endOfMonth();
        $query->whereBetween('date', [$startDate, $endDate]);
    } elseif ($fromDate && $toDate) {
        // Filter based on the provided date range
        $query->whereBetween('date', [$fromDate, $toDate]);
    }

    $admin_revnew = $query->select('admin_amount')->sum('admin_amount');

    if ($admin_revnew > 0) {
        return number_format($admin_revnew);
    } else {
        return 0;
    }
}


function ownerBalance($owner_id, $fromDate = null, $toDate = null)
{
    $query = Transaction::where('owner_id', $owner_id)
        ->where('status', 'completed');

    if ($fromDate && $toDate) {
        $timestampFrom = strtotime($fromDate);
        $formattedFrom = date('Y-m-d', $timestampFrom);

        $timestampTo = strtotime($toDate);
        $formattedTo = date('Y-m-d', $timestampTo);

        $query->where(function ($query) use ($formattedFrom, $formattedTo) {
            $query->where('date', '>=', $formattedFrom)
                ->where('date', '<=', $formattedTo);
        });
    }

    $owner_revnew = $query->sum('owner_amount');

    if ($owner_revnew > 0) {
        return number_format($owner_revnew);
    } else {
        return 0;
    }
}


// function ownerBalance($owner_id)
// {

//     $owner_revnew = Transaction::select('owner_id', 'owner_amount', 'owner_amount')
//         ->where('owner_id', $owner_id)
//         ->where('status', 'completed')
//         ->sum('owner_amount');

//     // Check if owner revenue is not empty
//     if (isset($owner_revnew) && $owner_revnew > 0) {
//         return number_format($owner_revnew);
//     } else {
//         return 0;
//     }
// }
