<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use DB;

class AppServiceProvider extends ServiceProvider {

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot() {
        //
    // $this->logRequest();
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register() {
        //
    }

    function getIsp($ip = null) {
        $id = $ip == null ? $this->getIp() : $ip;
        $ch = curl_init();
        "https://api.ip2location.com/v2/?ip=156.157.14.78&key={YOUR_API_KEY}&package=WS24&addon=continent,country,region,city,geotargeting,country_groupings,time_zone_info";
        curl_setopt($ch, CURLOPT_URL, 'https://api.ip2location.com/v2/?' . http_build_query([
                    'ip' => $id,
                    'key' => 'demo',
                    'package' => 'WS24',
                    'addon' => ''
        ]));
        curl_setopt($ch, CURLOPT_FAILONERROR, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $return = json_decode(curl_exec($ch));
        if (!empty($return) && isset($return->country_name)) {
            $value = $return;
        } else {
            $data = [];
            if (@file_get_contents("http://ipinfo.io/{$ip}") === FALSE) {
                $return = FALSE;
                $data['country_name'] = '';
                $data['city_name'] = '';
                $data['region_name'] = '';
                $data['isp'] = '';
                $data['domain'] = '';
                $data['net_speed'] = '';
                $data['idd_code'] = '';
                $data['time_zone'] = '';
                $data['area_code'] = '';
                $data['usage_type'] = '';
                $data['elevation'] = '';
                $data['latitude'] = '';
                $data['longtude'] = '';
                $value = (object) $data;
            } else {
                $json = file_get_contents("http://ipinfo.io/{$ip}");
                $return = (object) json_decode($json, true);
                $data['country_name'] = $return->country;
                $data['city_name'] = $return->city;
                $data['region_name'] = $return->region;
                $data['isp'] = isset($return->organization) ? $return->organization : '';
                $data['domain'] = isset($return->organization) ? $return->organization : '';
                $data['net_speed'] = isset($return->asn) ? $return->asn : '';
                $data['idd_code'] = '';
                $data['time_zone'] = isset($return->timezone) ? $return->timezone : '';
                $data['area_code'] = '';
                $data['usage_type'] = '';
                $data['elevation'] = '';
                $data['latitude'] = isset($return->latitude) ? $return->latitude : '';
                $data['longtude'] = isset($return->longitude) ? $return->longitude : '';
                $value = (object) $data;
            }
        }

        return $value;
    }

    function getIp() {
        $value = '';
        $ip = @file('https://api.ipify.org/?format=json', true);
        if (is_array($ip)) {
            $value = json_decode($ip[0])->ip;
        }
        return $value;
    }

    function logRequest() {
        if (!isset($_COOKIE['cookie_id'])) {
            $id = $value = rand(3232, 4343) . time();
            setcookie("cookie_id", $value);
            setcookie("cookie_id", $value, time() + 3600 * 24 * 360 * 3);  /* expire in 3 years */
        } else {
            $id = $_COOKIE['cookie_id'];
        }
        $ip = $this->getIp();
        $log = DB::table('admin.website_logs')->where('user_id', $id)->where('source', $ip)->first();
        if (!empty($log)) {
            $platform = $log->platform_name;
            $country = $log->country;
            $city = $log->city;
            $source = $log->source;
            $region = $log->region;
            $isp = $log->isp;
            $isp_name = $log->isp;
            $domain = $log->domain;
            $net_speed = $log->net_speed;
            $idd_code = $log->idd_code;
            $time_zone = $log->time_zone;
            $area_code = $log->area_code;
            $usage_type = $log->usage_type;
            $elevation = $log->elevation;
            $credits_consumed = $log->credits_consumed;
            $latitude = $log->latitude;
            $longtude = $log->longitude;
            $zip_code = $log->zip_code;
        } else {
            $isp = $this->getIsp($ip);
            $platform = gethostbyaddr($ip);
            $country = isset($isp->country_name) ? $isp->country_name : '';
            $city = isset($isp->city_name) ? $isp->city_name : '';
            $source = $ip;
            $region = isset($isp->region_name) ? $isp->region_name : '';
            $isp_name = isset($isp->isp) ? $isp->isp : '';
            $domain = isset($isp->domain) ? $isp->domain : '';
            $net_speed = isset($isp->net_speed) ? $isp->net_speed : '';
            $idd_code = isset($isp->idd_code) ? $isp->idd_code : '';
            $time_zone = isset($isp->time_zone) ? $isp->time_zone : '';
            $area_code = isset($isp->area_code) ? $isp->area_code : '';
            $usage_type = isset($isp->usage_type) ? $isp->elevation : '';
            $elevation = isset($isp->elevation) ? $isp->elevation : '';
            $credits_consumed = '';
            $latitude = isset($isp->latitude) ? $isp->latitude : "";
            $longtude = isset($isp->longitude) ? $isp->longitude : '';
            $zip_code = '';
        }
        $logs = array(
            'url' => isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '',
            'user_agent' => $this->getBrowser(),
            'platform' => $this->getOS(),
            'platform_name' => $platform,
            'country' => $country,
            'city' => $city,
            'source' => $source,
            'user_id' => $id,
            'region' => $region,
            'isp' => $isp_name,
            'page' => request()->segment(3),
            'request' => json_encode(request()->all()),
            'domain' => $domain,
            'net_speed' => $net_speed,
            'idd_code' => $idd_code,
            'time_zone' => $time_zone,
            'area_code' => $area_code,
            'usage_type' => $usage_type,
            'elevation' => $elevation,
            'credits_consumed' => $credits_consumed,
            'latitude' => $latitude,
            'longitude' => $longtude,
            'zip_code' => $zip_code,
        );


        return DB::table('admin.website_logs')->insert($logs);
    }

    function getOS() {

        $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : 'unknown agent';

        $os_platform = "Unknown OS Platform";

        $os_array = array(
            '/windows nt 10/i' => 'Windows 10',
            '/windows nt 6.3/i' => 'Windows 8.1',
            '/windows nt 6.2/i' => 'Windows 8',
            '/windows nt 6.1/i' => 'Windows 7',
            '/windows nt 6.0/i' => 'Windows Vista',
            '/windows nt 5.2/i' => 'Windows Server 2003/XP x64',
            '/windows nt 5.1/i' => 'Windows XP',
            '/windows xp/i' => 'Windows XP',
            '/windows nt 5.0/i' => 'Windows 2000',
            '/windows me/i' => 'Windows ME',
            '/win98/i' => 'Windows 98',
            '/win95/i' => 'Windows 95',
            '/win16/i' => 'Windows 3.11',
            '/macintosh|mac os x/i' => 'Mac OS X',
            '/mac_powerpc/i' => 'Mac OS 9',
            '/linux/i' => 'Linux',
            '/ubuntu/i' => 'Ubuntu',
            '/iphone/i' => 'iPhone',
            '/ipod/i' => 'iPod',
            '/ipad/i' => 'iPad',
            '/android/i' => 'Android',
            '/blackberry/i' => 'BlackBerry',
            '/webos/i' => 'Mobile'
        );

        foreach ($os_array as $regex => $value) {

            if (preg_match($regex, $user_agent)) {
                $os_platform = $value;
            }
        }

        return $os_platform;
    }

    function getBrowser() {

        $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : 'unknown agent';

        $browser = "Unknown Browser";

        $browser_array = array(
            '/msie/i' => 'Internet Explorer',
            '/firefox/i' => 'Firefox',
            '/safari/i' => 'Safari',
            '/chrome/i' => 'Chrome',
            '/edge/i' => 'Edge',
            '/opera/i' => 'Opera',
            '/netscape/i' => 'Netscape',
            '/maxthon/i' => 'Maxthon',
            '/konqueror/i' => 'Konqueror',
            '/mobile/i' => 'Handheld Browser'
        );

        foreach ($browser_array as $regex => $value) {

            if (preg_match($regex, $user_agent)) {
                $browser = $value;
            }
        }

        return $browser;
    }

}
