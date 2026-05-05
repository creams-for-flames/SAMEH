<?php

use Intervention\Image\ImageManager;
use \Illuminate\Support\Arr;
use \App\Models\Tag;

/**
 * @return mixed
 */
function ql()
{
    return \DB::getQueryLog();
}

/**
 * @param $key
 * @param null $default
 * @return mixed
 */
function settings($key, $default = null)
{
    return \Illuminate\Support\Arr::get(app('settings'), $key, $default);
}


/**
 * @param $format
 * @param null $time
 * @return false|int|null|string
 */
function format_date($format, $time = null)
{
    if ($time instanceof Carbon\Carbon) {
        $time = $time->timestamp;
    } elseif ($time instanceof DateTime) {
        $time = $time->getTimestamp();
    } elseif (is_numeric($time))
        $time = $time;
    elseif (strtotime($time))
        $time = strtotime($time);
    else
        $time = time();
    if (is_null($time)) $time = time();
    $ar_vars = [
        'January' => 'يناير',
        'Jan' => 'يناير',
        'February' => 'فبراير',
        'Feb' => 'فبراير',
        'March' => 'مارس',
        'Mar' => 'مارس',
        'April' => 'ابريل',
        'Apr' => 'ابريل',
        'May' => 'مايو',
        'June' => 'يونيو',
        'Jun' => 'يونيو',
        'July' => 'يوليو',
        'Jul' => 'يوليو',
        'August' => 'اغسطس',
        'Aug' => 'اغسطس',
        'September' => 'سبتمبر',
        'Sep' => 'سبتمبر',
        'October' => 'أكتوبر',
        'Oct' => 'أكتوبر',
        'November' => 'نوفمبر',
        'Nov' => 'نوفمبر',
        'December' => 'ديسمبر',
        'Dec' => 'ديسمبر',
        'am' => 'ص',
        'AM' => 'صباحا',
        'pm' => 'م',
        'PM' => 'مساءاً',
        'Sat' => 'السبت',
        'Saturday' => 'السبت',
        'Sun' => 'الأحد',
        'Sunday' => 'الأحد',
        'Mon' => 'الإثنين',
        'Monday' => 'الإثنين',
        'Tue' => 'الثلاثاء',
        'Tuesday' => 'الثلاثاء',
        'Wed' => 'الأربعاء',
        'Wednesday' => 'الأربعاء',
        'Thu' => 'الخميس',
        'Thursday' => 'الخميس',
        'Fri' => 'الجمعة',
        'Friday' => 'الجمعة',
    ];
    $time = date($format, $time);
    if (app()->getLocale() == 'ar')
        $time = str_replace(array_keys($ar_vars), array_values($ar_vars), $time);
//    $time_array = explode(' ', $time);
//    $time_array = array_reverse($time_array);
//    $time = implode(' ', $time_array);
    return $time;
}

/**
 * @param null $string
 * @param string $separator
 * @return mixed|null|string
 */
function slug($string = null, $separator = "-")
{
    if (is_null($string)) {
        return "";
    }
    // Remove spaces from the beginning and from the end of the string
    $string = trim($string);
    // Lower case everything
    // using mb_strtolower() function is important for non-Latin UTF-8 string | more info: http://goo.gl/QL2tzK
    $string = mb_strtolower($string, "UTF-8");;
    // Make alphanumeric (removes all other characters)
    // this makes the string safe especially when used as a part of a URL
    $string = preg_replace('/\s+/', '-', $string);
    // this keeps latin characters and arabic charactrs as well
//    $string = preg_replace("/[^a-z0-9_\ءاأإآؤئبتثجحخدذرزسشصضطظعغفقكلمنهويةى]/u", "", $string);
    $string = preg_replace("/[^a-z0-9_\s\-ءاأإآؤئبتثجحخدذرزسشصضطظعغفقكلمنهويةى]/u", "", $string);
    // Remove multiple dashes or whitespaces
    $string = mbereg_replace("/[\s-]+/", " ", $string);
    $search = array('quot', ';', ',', '"', '\'', '،', '&', ':', '|', '/', '.', '\\', ' ', '---', '--');
    $string = str_replace($search, '-', $string);
    // Convert whitespaces and underscore to the given separator
    $string = mbereg_replace("/[\s_]/", $separator, $string);
    return trim(\Illuminate\Support\Str::limit(trim($string, '-'), 50, ''), '-');
//    return mb_substr(trim($string, '-'), 0, 65);
}


function _slug($string = null, $separator = "-")
{
    if (is_null($string)) {
        return "";
    }
    $string = htmlentities($string);
    // Remove spaces from the beginning and from the end of the string
    $string = trim($string);
    // Lower case everything
    // using mb_strtolower() function is important for non-Latin UTF-8 string | more info: http://goo.gl/QL2tzK
    $string = mb_strtolower($string, "UTF-8");;
    // Make alphanumeric (removes all other characters)
    // this makes the string safe especially when used as a part of a URL
    // this keeps latin characters and arabic charactrs as well
    $string = mb_ereg_replace("/[^a-z0-9_\s-ءاأإآؤئبتثجحخدذرزسشصضطظعغفقكلمنهويةى]/u", "", $string);
//    $string = preg_replace("/[^a-z0-9_\s-ءاأإآؤئبتثجحخدذرزسشصضطظعغفقكلمنهويةى]/u", "", $string);
    // Remove multiple dashes or whitespaces
    $string = mb_ereg_replace("/[\s-]+/", " ", $string);
    $search = array('quot', ';', ',', '"', '\'', '،', '&', ':', '|', '/', '.', '\\', ' ', '---', '--');
    $string = str_replace($search, '-', $string);
    // Convert whitespaces and underscore to the given separator
    $string = mb_ereg_replace("/[\s_]/", $separator, $string);
    return mb_substr(trim($string, '-'), 0, 65);
}

/**
 * @param $url
 * @param int $timeout
 * @return bool|mixed|string
 */
function url_content($url, $timeout = 15)
{
    $content = get_content_curl($url, $timeout);
    if ($content)
        return $content;
    else
        return file_get_contents($url);
}

/**
 * @param $url
 * @param int $timeout
 * @return bool|mixed
 */
function get_content_curl($url, $timeout = 1)
{
    $ch = curl_init();
    if (!$ch) return false;
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
    curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
    $string = curl_exec($ch);
    curl_close($ch);
    return $string;
}


/**
 * @param $record
 * @param array $tags
 */
function sync_tags($record, $tags = [], $hidden = 0)
{
    if (is_array($tags)) {
        $status = request('status');
        request()->merge(['stauts' => 1]);
        $tags = array_filter($tags);
        if ($record) {
            $tags_to_sync = [];
            $old_tags_ids = Arr::pluck($record->tags()->get()->toArray(), 'id');
            foreach ($tags as $tag) {
                $tag = trim($tag);
                if (!empty($tag)) {
                    $old_tag = Tag::where('ar_title', $tag)->first();
                    if ($old_tag) {
                        if (!in_array($old_tag->id, $old_tags_ids)) $old_tag->increment('reputation');
                        $tags_to_sync[] = $old_tag->id;
                    } else {
                        $new_tag = Tag::create(['ar_title' => $tag, 'status' => 1, 'reputation' => 1]);
                        $tags_to_sync[] = $new_tag->id;
                    }
                }
            }
            $removed_tags = array_diff($old_tags_ids, $tags_to_sync);
            if (!empty($removed_tags)) Tag::whereRaw("id in (" . implode(',', $removed_tags) . ")")->decrement('reputation');
            $record->tags()->sync($tags_to_sync);
        }
        request()->merge(['stauts' => $status]);
    }
}

/**
 * @param $controller
 * @param null $action
 * @return bool
 */
function has_permission($route, $guard = null)
{
    if (!auth($guard)->check())
        return false;
//    if (auth($guard)->user()->type == 'developer')
//        return true;
    if (Arr::get(app('admin_permissions'), "$route"))
        return true;
    return false;
}

/**
 * @return mixed
 */
function get_client_ip()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP']))   //check ip from share internet
    {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))   //to check ip is pass from proxy
    {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

/**
 * @param $name
 * @param $subdomains
 * @return mixed
 */
function cdn_hostname($name, $subdomains)
{
    $host = abs(crc32(basename($name)) % count($subdomains));
    $hostname = $subdomains[$host];
    return $hostname;
}

/**
 * @param $img
 * @param null $dimensions
 * @param bool $debug
 * @return string
 */
function img($img, $dimensions = null, $debug = false)
{
    $ext = pathinfo($img, PATHINFO_EXTENSION);
    if (!$ext)
        $img = 'uploads/images/default.jpg';
    if (empty($img))
        $img = 'uploads/images/default.jpg';
    $_base = url('');
    if ($ext == 'svg')
        return $_base . "/$img";
    if ($dimensions) {
        return $_base . "/thumb/$dimensions/$img";
    } else return $_base . "/$img";
    return $_base . "/uploads/images/$dimensions/$img";
}

/**
 * @param null $record
 */
function generate_og($record = null)
{
    if ($record) {
        if (is_array($record))
            $record = json_decode(json_encode($record));
        $img = @$record->img ? @$record->img : @$record->cover;
        if (@$record->social_img)
            $img = $record->social_img;
        if ($img)
            $img = img($img, '1200x630');
        $description = @$record->description;
        $title = @$record->title ? @$record->title : @$record->name;
        $title = strip_tags($title);
        $type = @$record->og_type ? @$record->og_type : 'article';
        $published_time = @$record->published_at ? @$record->published_at : @$record->created_at;
        $modified_time = @$record->updated_at;
        if ($published_time && $modified_time)
            $add = [
                ['attr' => 'property', 'key' => 'article:published_time', 'content' => $published_time->toIso8601String()],
                ['attr' => 'property', 'key' => 'article:modified_time', 'content' => $modified_time->toIso8601String()]
            ];
        else $add = [];
        $page_title = $title . ' - ' . settings('app.name');
        if (isset($record->tags))
            $tags = implode(',', Arr::pluck($record->tags, 'title'));
        else $tags = implode(',', explode(' ', $title));
    } else {
        $description = settings('og.description');
        $img = settings('og.image');
        $type = 'website';
        $slogan = settings('app.slogan');
        $page_title = $title = settings('app.name') . ($slogan ? ' - ' . $slogan : '');
        $tags = settings('og.keywords');
    }
//    $url = trim(urldecode(App::$httpRequest->getUrl()), '/');
    $url = trim(urldecode(url()->current()), '/');
    $og = [
        ['attr' => 'name', 'key' => 'robots', 'content' => 'noodp,noydir'],
        ['attr' => 'name', 'key' => 'robots', 'content' => 'index,follow'],
        ['attr' => 'name', 'key' => 'robots', 'content' => 'ALL'],
        ['attr' => 'name', 'key' => 'og:type', 'content' => 'article'],
        ['attr' => 'name', 'key' => 'og:title', 'content' => $title],
        ['attr' => 'property', 'key' => 'og:description', 'content' => $description],
        ['attr' => 'property', 'key' => 'og:image', 'content' => $img],
        ['attr' => 'property', 'key' => 'og:image:width', 'content' => 1200],
        ['attr' => 'property', 'key' => 'og:image:height', 'content' => 630],
        ['attr' => 'property', 'key' => 'og:url', 'content' => $url],
        ['attr' => 'property', 'key' => 'og:site_name', 'content' => settings('app.name')],
        ['attr' => 'name', 'key' => 'twitter:card', 'content' => 'summary_large_image'],
        ['attr' => 'name', 'key' => 'twitter:domain', 'content' => $url],
        ['attr' => 'name', 'key' => 'twitter:site', 'content' => settings('og.twitter.site')],
        ['attr' => 'name', 'key' => 'twitter:creator', 'content' => settings('og.twitter.creator')],
        ['attr' => 'name', 'key' => 'twitter:image:src', 'content' => $img],
        ['attr' => 'name', 'key' => 'twitter:description', 'content' => $description],
        ['attr' => 'name', 'key' => 'twitter:title', 'content' => $title],
        ['attr' => 'name', 'key' => 'twitter:url', 'content' => $url],
        ['attr' => 'name', 'key' => 'description', 'content' => $description],
        ['attr' => 'name', 'key' => 'keywords', 'content' => $tags],
        ['attr' => 'name', 'key' => 'author', 'content' => settings('og.author')],
        ['attr' => 'name', 'key' => 'rating', 'content' => 'General'],
        ['attr' => 'name', 'key' => 'fb:app_id', 'content' => settings('social.facebook.app_id')],
        ['attr' => 'name', 'key' => 'copyright', 'content' => settings('app.copyright')],
    ];
    if (!empty($add)) $og = array_merge($og, $add);
    app()->singleton('og', function () use ($og, $page_title, $url) {
        view('front.layout.og', ['data' => $og, 'page_title' => $page_title, 'url' => $url])->render();
    });
}


/**
 * @param $digit
 * @param int $length
 * @return string
 */
function digits($digit, $length = 2)
{
    return str_pad(floor($digit), $length, '0', STR_PAD_LEFT);
}

if (!function_exists('getallheaders')) {
    /**
     * Get all HTTP header key/values as an associative array for the current request.
     *
     * @return string[string] The HTTP header key/value pairs.
     */
    function getallheaders()
    {
        $headers = array();
        $copy_server = array(
            'CONTENT_TYPE' => 'Content-Type',
            'CONTENT_LENGTH' => 'Content-Length',
            'CONTENT_MD5' => 'Content-Md5',
        );
        foreach ($_SERVER as $key => $value) {
            if (substr($key, 0, 5) === 'HTTP_') {
                $key = substr($key, 5);
                if (!isset($copy_server[$key]) || !isset($_SERVER[$key])) {
                    $key = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', $key))));
                    $headers[$key] = $value;
                }
            } elseif (isset($copy_server[$key])) {
                $headers[$copy_server[$key]] = $value;
            }
        }
        if (!isset($headers['Authorization'])) {
            if (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
                $headers['Authorization'] = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
            } elseif (isset($_SERVER['PHP_AUTH_USER'])) {
                $basic_pass = isset($_SERVER['PHP_AUTH_PW']) ? $_SERVER['PHP_AUTH_PW'] : '';
                $headers['Authorization'] = 'Basic ' . base64_encode($_SERVER['PHP_AUTH_USER'] . ':' . $basic_pass);
            } elseif (isset($_SERVER['PHP_AUTH_DIGEST'])) {
                $headers['Authorization'] = $_SERVER['PHP_AUTH_DIGEST'];
            }
        }
        return $headers;
    }
}
/**
 * @param $needle
 * @param $array
 * @return int|null|string
 */
function multidimensional_array_search($needle, $array)
{
    foreach ($array as $key => $value) {
        if (in_array($needle, $value)) return $key;
    }
    return null;
}

/**
 * @param $bytes
 * @return string
 */
function size_format($bytes)
{
    if ($bytes >= 1073741824) {
        $bytes = number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        $bytes = number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        $bytes = number_format($bytes / 1024, 2) . ' kB';
    } elseif ($bytes > 1) {
        $bytes = $bytes . ' bytes';
    } elseif ($bytes == 1) {
        $bytes = $bytes . ' byte';
    } else {
        $bytes = '0 bytes';
    }
    return $bytes;
}

/**
 * @return array
 * @throws Exception
 */
function array_combine_values()
{
    if (func_num_args() < 2)
        throw new Exception('array_combine_values() expects at least 2 parameters, 0 given');
    $function_args = func_get_args();
    $keys = array_shift($function_args);
    $data = [];
    if (count($keys) != count($function_args))
        throw new Exception('$keys  == $function_args');
    for ($i = 0; $i < count($function_args[0]); $i++) {
        $values = array_column($function_args, $i);
        if (count($values) != count($keys))
            throw new Exception('array_combine_values() expects at all arrays equal values.');
        for ($j = 0; $j < count($keys); $j++)
            $data[$i][$keys[$j]] = $values[$j];
    }
    return $data;
}

/**
 * @param $array
 * @return string
 */
function replace_query($array)
{
    $query = request()->all();
    $query = array_merge($query, $array);
    return request()->fullUrlWithQuery($query);
}

/**
 * @param $record
 * @param $route
 * @return string
 */
function get_redirect_url($record, $route)
{
    $redirect_url = '';
    $status = request()->input('status', 'save');
    switch ($status) {
        case 'draft';
            $redirect_url = route("admin.$route.edit", $record);
            break;
        case 'preview';
            $redirect_url = route("admin.$route.edit", $record);
            break;
        case 'save_redirect';
            $redirect_url = route("admin.$route.index");
            break;
        case 'save';
            $redirect_url = back()->getTargetUrl();
            break;
    }
    return $redirect_url;
}

/**
 * @return array|int|null|string
 */
function get_status()
{
    $status = request()->input('status', 'save');
    if (in_array($status, ['draft', 'preview']))
        $status = 0;
    else
        $status = 1;
    return $status;
}


/**
 * @param $n
 * @return bool|string
 */
function bd_nice_number($n)
{
    // first strip any formatting;
    $n = (0 + str_replace(",", "", $n));
    // is this a number?
    if (!is_numeric($n)) return false;
    // now filter it;
    if ($n > 1000000000000) return round(($n / 1000000000000), 1) . ' T';
    else if ($n > 1000000000) return round(($n / 1000000000), 1) . ' B';
    else if ($n > 1000000) return round(($n / 1000000), 1) . ' M';
    else if ($n > 1000) return round(($n / 1000), 1) . ' K';
    return number_format($n);
}

function upload($file)
{
    if (!$file->isExecutable()) {
        /**@var $file \Illuminate\Http\UploadedFile */
        try {
            Image::make($file->getRealPath());
            $is_image = true;
        } catch (Exception $exception) {
            $is_image = false;
        }
        if ($is_image) {
            $ext = $file->guessExtension();
            $path = "uploads/images/" . date('Y/m/');

            if (!Storage::disk('public')->exists($path))
                Storage::disk('public')->makeDirectory($path);
            $path .= str_random(5) . '.' . $ext;
            File::put(public_path($path), $file->get());
            return $path;
        } else
            return false;
    }
}

function clean($string)
{
    return str_replace('-', ' ', slug($string));
}

function asset($path, $secure = null)
{
    if (config('cdn.active'))
        return (env('APP_HTTPS_URL') ? 'https:' : 'http:') . cdn_hostname($path, config('cdn.alternatives.assets', [])) . "/$path";
    return app('url')->asset($path, $secure);
}
