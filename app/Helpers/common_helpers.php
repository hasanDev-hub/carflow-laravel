<?php

use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

if (!function_exists('user')) {
    function user($data){
        return Auth::user()[$data]??'';
    }
}

// Global Settings
if (!function_exists('get_image')) {
    function get_image($url)
    {
        if(is_file(public_path($url)) && file_exists(public_path($url))){
            return asset($url);
        }else{
            return asset('storage/image/placeholder.jpg');
        }
    }
}

if (! function_exists('get_settings')) {
    function get_settings($type = "", $return_type = "") {
        $value = DB::table('system_settings')->where('key', $type)->value('value');
        if($return_type === true){
            return json_decode($value, true);
        }elseif($return_type === 'decode'){
            return json_decode($value, true);
        }elseif($return_type == "object"){
            return json_decode($value);
        }else{
            return $value;
        }
    }
}


if ( ! function_exists('get_all_language'))
{
    function get_all_language(){
        return DB::table('languages')->select('name')->distinct()->get();
    }
}

if ( ! function_exists('get_phrase'))
{
    function get_phrase($phrase = '', $value_replace = array()) {
        $active_language = get_settings('language');
        Session(['active_language' => get_settings('language')]);

        $query = DB::table('languages')->where('name', $active_language)->where('phrase', $phrase);
        if($query->count() > 0){
            $tValue = $query->value('translated');
        }else{
            $tValue = $phrase;
            $all_language = get_all_language();

            if($all_language->count() > 0){
                foreach($all_language as $language){
                    if(DB::table('languages')->where('name', $language->name)->where('phrase', $phrase)->get()->count() == 0){
                        DB::table('languages')->insert(array('name' => strtolower($language->name), 'phrase' => $phrase, 'translated' => $phrase));
                    }
                }
            }else{
                DB::table('languages')->insert(array('name' => 'english', 'phrase' => $phrase, 'translated' => $phrase));
            }
        }

        if(count($value_replace) > 0){
            $translated_value_arr = explode('____', $tValue);
            $tValue = '';
            foreach($translated_value_arr as $key => $value){

                if(array_key_exists($key,$value_replace)){
                    $tValue .= $value.$value_replace[$key];
                }else{
                    $tValue .= $value;
                }
            }
        }

        return $tValue;
    }
}
if (!function_exists('slugify')) {
    function slugify($string)
    {
        $string = preg_replace('~[^\\pL\d]+~u', '-', $string);
        $string = trim($string, '-');
        return strtolower($string);
    }
}
if (!function_exists('ellipsis')) {
    function ellipsis($long_string, $max_character = 30)
    {
        $long_string = strip_tags($long_string);
        $short_string = strlen($long_string) > $max_character ? mb_substr($long_string, 0, $max_character) . "..." : $long_string;
        return $short_string;
    }
}
if (!function_exists('set_config')) {
    function set_config($key = '', $value='')
    {
        $config = json_decode(file_get_contents(base_path('config/config.json')), true);

        $config[$key] = $value;

        file_put_contents(base_path('config/config.json'), json_encode($config));
    }
}
// Global Settings
if (!function_exists('get_settings')) {
    function get_settings($key = '', $type='')
    {
       $global_settings = DB::table('system_settings')->where('Key', $key)->value('value');


        if($type == 'json') {
            $global_settings = json_decode($global_settings);
        }

        return $global_settings;
    }
}
if (!function_exists('currency')) {
    function currency($price = "")
    {
        $currency_position = DB::table('system_settings')->where('key', 'currency_position')->value('value');
        $code = DB::table('system_settings')->where('key', 'system_currency')->value('value');
        $symbol = DB::table('currencies')->where('code', $code)->value('symbol');

        if($currency_position == 'left'){
            return $symbol.''.$price;
        } else {
            return $price.''.$symbol;
        }
    }
}
// Fronted Settings
if (!function_exists('get_frontend_settings')) {
    function get_frontend_settings($type = '', $description='')
    {
       $frontend_settings = DB::table('frontend_settings')->where('type', $type)->value('description');
        if($type == 'json') {
            $frontend_settings = json_decode($frontend_settings);
        }
        return $frontend_settings;
    }
}

// subscription checker
if(!function_exists('check_subscription')) {
    function check_subscription($id){
        $subscription = Subscription::where('user_id', $id)->orderBy('id', 'DESC')->first();
        if($subscription){
            $targetTimestamp = strtotime($subscription->expire_date);
            $currentTimestamp = strtotime(date("Y-m-d H:i:s"));
            if ($targetTimestamp > $currentTimestamp) {
                if($subscription->status == 1){
                    return 1;
                }else{
                    return 0;
                }
            } else {
                return 0;
            }
        }else{
            return 0;
        }
    }
}

// schedule time
if(!function_exists('schedule_time')) {
    function schedule_time($startTimeString, $endTimeString){

    // Create DateTime objects from the strings
    $startTime = new DateTime($startTimeString);
    $endTime = new DateTime($endTimeString);

    // Calculate the time gap (difference) between the two times
    $timeGap = $startTime->diff($endTime);

    // Output the time gap in a human-readable format
    echo $timeGap->format("%H hours and %i minutes");

    }
}

if(!function_exists('check_subscription_status')){
    function check_subscription_status($user_id = ""){
        $has_subscription = Subscription::where('user_id', $user_id)->get()->count();
        $current_subscription = Subscription::where('user_id', $user_id)->orderBy('id', 'DESC')->first();

        $today = date("Y-m-d");
        $today_time = strtotime($today);
        if(isset($current_subscription->expire_date) && $has_subscription > 0){
            if(strtotime($current_subscription->expire_date) < $today_time){
                if($current_subscription->status == 1){
                    return 1;
                }else{
                    return 0;
                }
            }else{
                return 0;
            }
        }else{
            return 0;
        }
   
    }

}
