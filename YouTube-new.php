<?php

error_reporting(0);
header('Content-Type: application/json', false);
if (function_exists('fastcgi_finish_request')) {
fastcgi_finish_request();
}
$token = "8123789157:AAF-BqyTO-5NsvtuP0hPF1tBA5CgWw-aMb4";
$admin = "7045482567";
define('API_KEY',$token);
echo file_get_contents("https://api.telegram.org/bot" . API_KEY . "/setwebhook?url=" . $_SERVER['SERVER_NAME'] . "" . $_SERVER['SCRIPT_NAME']);
            function bot($method,$datas=[]){
    $url = "https://api.telegram.org/bot".API_KEY."/".$method;
$ch = curl_init();
    curl_setopt($ch,CURLOPT_URL,$url);
    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
    curl_setopt($ch,CURLOPT_POSTFIELDS,$datas);
    $res = curl_exec($ch);
    if(curl_error($ch)){
        var_dump(curl_error($ch));
    }else{
        return json_decode($res);
    }
}
function SendChatAction($chat_id, $action)
{
    return bot('sendChatAction', [
        'chat_id' => $chat_id,
        'action' => $action
    ]);
}
function SendMessage($chat_id, $text, $parse_mode = "MARKDOWN", $disable_web_page_preview = true, $reply_to_message_id = null, $reply_markup)
{
    return bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => $text,
        'parse_mode' => $parse_mode,
        'disable_web_page_preview' => $disable_web_page_preview,
        'disable_notification' => false,
        'reply_to_message_id' => $reply_to_message_id,
        'reply_markup' => $reply_markup
    ]);
}
function SendAudio($chat_id,$audio,$caption,$message_id,$parse_mode,$reply_markup)
{
	return bot('SendAudio',[
	'chat_id'=>$chat_id,
	'audio'=>$audio,
	'caption' =>$caption,
	'reply_to_message_id'=>$message_id,
	        'parse_mode' => $parse_mode,
        'reply_markup' => $reply_markup
	]);
	}
	function Sendvoice($chat_id,$voice,$caption,$message_id,$parse_mode,$reply_markup)
{
	return bot('Sendvoice',[
	'chat_id'=>$chat_id,
	'voice'=>$voice,
	'caption' =>$caption,
	'reply_to_message_id'=>$message_id,
	        'parse_mode' => $parse_mode,
        'reply_markup' => $reply_markup
	]);
	}
	function Sendphoto($chat_id,$photo,$caption,$message_id,$parse_mode,$reply_markup)
{
	return bot('Sendphoto',[
	'chat_id'=>$chat_id,
	'photo'=>$photo,
	'caption' =>$caption,
	'reply_to_message_id'=>$message_id,
	        'parse_mode' => $parse_mode,
        'reply_markup' => $reply_markup
	]);
	}
	function Sendvideo($chat_id,$video,$caption,$message_id,$parse_mode,$reply_markup)
{
	return bot('Sendvideo',[
	'chat_id'=>$chat_id,
	'video'=>$video,
	'caption' =>$caption,
	'reply_to_message_id'=>$message_id,
	        'parse_mode' => $parse_mode,
        'reply_markup' => $reply_markup
	]);
	}
	function Senddocument($chat_id,$document,$caption,$message_id,$parse_mode,$reply_markup)
{
	return bot('Senddocument',[
	'chat_id'=>$chat_id,
	'document'=>$document,
	'caption' =>$caption,
	'reply_to_message_id'=>$message_id,
	        'parse_mode' => $parse_mode,
        'reply_markup' => $reply_markup
	]);
	}
	function Sendsticker($chat_id,$sticker,$message_id,$parse_mode,$reply_markup)
{
	return bot('Sendsticker',[
	'chat_id'=>$chat_id,
	'sticker'=>$sticker,
	'reply_to_message_id'=>$message_id,
	        'parse_mode' => $parse_mode,
        'reply_markup' => $reply_markup
	]);
	}
function em($chat_id,$message_id,$text,$parsmde,$keyboard){
    return bot('edittext',[ 
    'chat_id'=>$chat_id, 
    'message_id'=>$message_id,
    'text'=>$text,
    'parse_mode'=>$parsmde,
    'reply_markup'=>$keyboard
	]);
	}
	function de($chat_id,$message_id)
    {
    return bot('deletemessage',[ 
    'chat_id'=>$chat_id, 
    'message_id'=>$message_id,
	]);
	}
function GroupMedia($chat_id,$media,$parse_mode,$message_id,$reply_markup)
{
return bot('sendMediaGroup', [
  'chat_id' => $chat_id,
  'media' =>$media,
'parse_mode' => $parse_mode,
  'reply_to_message_id'=>$message_id,
'reply_markup' => $reply_markup
]);
}
function EditMedia($media,$parse_mode,$reply_markup)
{
return bot('editMessageMedia',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
'media'=>json_encode($media),
'reply_to_message_id'=>$message_id,
'parse_mode' => $parse_mode,
'reply_markup' => $reply_markup
]);
}
function ckquery($chat_id,$text,$show)
{
return bot('answercallbackquery',[
'callback_query_id' =>$chat_id,
'text'=>$text,
'show_alert'=>$show,
]);
}
function editMarkup($chat_id,$message_id,$parse_mode,$key)
{
return bot('editMessageReplyMarkup',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'parse_mode'=>$parse_mode,
'reply_markup'=>$key,
]);
}
$header = array('origin: https://www.bigconverter.com','referer: https://www.bigconverter.com/v19/','user-agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/95.0.4638.69 Safari/537.36');
function Get_mp3($video =null, $header =null)
{
$curl  = curl_init();
curl_setopt($curl, CURLOPT_URL,"https://www.bigconverter.com/inc/processfile.php");
curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
curl_setopt($curl, CURLOPT_POSTFIELDS, 'type=mp3&search_txt='.$video);
curl_setopt($curl, CURLOPT_COOKIEJAR, "cookie.txt");
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$result = curl_exec($curl);
curl_close($curl);
preg_match_all('/(<h5 class="media-heading">(.*?)<\/h5>)|(data-link="(.*?)")/', $result, $matches);
unset($matches[4][0]);
if( $matches[2][0]!=null ){
$response = array();
$response[ok] = 1;
$response[result][title] = $matches[2][0];
for($i=1;$i<=count($matches[4]);$i++){
$response[result][download][video][mp3][$i] = $matches[4][$i]; 
}
}
else{
$response[ok] = 0;
$response[result] = "something is wrong";
}
return json_encode($response,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
}
function unescapeUTF8EscapeSeq($str){
return preg_replace_callback("/\\\u([0-9a-f]{4})/i",create_function('$matches','return html_entity_decode(\'&#x\'.$matches[1].\';\', ENT_QUOTES, \'UTF-8\');'),$str);
}
function search($search){
$contents = file_get_contents('https://www.youtube.com/results?search_query='.urlencode($search));  
$getti = '#"title":{"runs":\[{"text":"(.*?)\"#';
preg_match_all($getti,$contents,$endti);
$idvid = '#"videoId":"(.*?)"#';
preg_match_all($idvid,$contents,$vidid);
$runsTitle=[$endti[1][0],$endti[1][1],$endti[1][2],$endti[1][3],$endti[1][4],$endti[1][5],$endti[1][6],$endti[1][7],$endti[1][8],$endti[1][9],$endti[1][10],$endti[1][11],$endti[1][12],$endti[1][13],$endti[1][14],$endti[1][15],$endti[1][16],$endti[1][17],$endti[1][18],$endti[1][19],$endti[1][20],$endti[1][21],$endti[1][22]];
$runsId=[$vidid[1][0],$vidid[1][4],$vidid[1][8],$vidid[1][12],$vidid[1][16],$vidid[1][20],$vidid[1][24],$vidid[1][28],$vidid[1][32],$vidid[1][36],$vidid[1][40],$vidid[1][44],$vidid[1][48],$vidid[1][52],$vidid[1][56],$vidid[1][60],$vidid[1][64],$vidid[1][68],$vidid[1][72],$vidid[1][76],$vidid[1][80],$vidid[1][84],$vidid[1][88]];
$array['ok'] = true;
for ($i = 0; $i < 23; $i++){
$title = str_replace('",', null, preg_replace('#[0-9@=|()!-/"\}]]#', null,unescapeUTF8EscapeSeq($runsTitle[$i])));
$yidr = $runsId[$i];
$array['url'][] = [
'Title' =>$title,
'Id'   =>$yidr,
];
}
function Get_mp4($video =null, $header =null)
{
$curl  = curl_init();
curl_setopt($curl, CURLOPT_URL,"https://www.bigconverter.com/inc/processfile.php");
curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
curl_setopt($curl, CURLOPT_POSTFIELDS, 'type=mp4&search_txt='.$video);
curl_setopt($curl, CURLOPT_COOKIEJAR, "cookie.txt");
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$result = curl_exec($curl);
curl_close($curl);
preg_match_all('/(<h5 class="media-heading">(.*?)<\/h5>)|(data-link="(.*?)")/', $result, $matches);
unset($matches[4][0]);
if( $matches[2][0]!=null ){
$response = array();
$response[ok] = 1;
$response[result][title] = $matches[2][0];
for($i=1;$i<=count($matches[4]);$i++){
$response[result][download][video][mp3][$i] = $matches[4][$i]; 
}
}
else{
$response[ok] = 0;
$response[result] = "something is wrong";
}
return json_encode($response,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
}
header("Content-Type: application/json; charset=UTF-8");
return json_encode($array, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
function li($value){
$value = "https://www.youtube.com/watch?v=".$value;
$curl = curl_init();
$headers = array('Host: api.snappea.com','Origin: https://www.snappea.com','Referer: https://www.snappea.com/en/videoInfo?key='.$value.'&searchType=link','user-agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/95.0.4638.69 Safari/537.36');
curl_setopt($curl, CURLOPT_URL, 'https://api.snappea.com/v1/video/details?url='.$value);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
$result = curl_exec($curl);
curl_close($curl);
return $result;
}
function Getformat($search){
$infoid = json_decode(videoInfo($search), true);
$obj = json_decode(file_get_contents("https://www.youtube.com/oembed?url=http://www.youtube.com/watch?v=".$search."&format=json"));
$array ="• ".mb_strimwidth($infoid['title'],0, 40, "..")."\n👤 [".$obj->{'author_name'}."](".$obj->{'author_url'}.")\n- ".Getduration($infoid[duration])." - 👁 ".CountFormat($infoid[viewCount]);
return $array;
}
function thumb($search){
$obj = json_decode(file_get_contents("https://www.youtube.com/oembed?url=http://www.youtube.com/watch?v=".$search."&format=json"));
return $obj->{'thumbnail_url'};
}
function videoInfo($vid){
$FunctionGet = json_decode(li($vid), true);
$array['title'] = $FunctionGet[videoInfo][title];
$array['thumbnail'] = $FunctionGet[videoInfo][thumbnail];
$array['duration'] = $FunctionGet[videoInfo][duration];
$array['expires'] = $FunctionGet[videoInfo][expires];
$array['viewCount'] = $FunctionGet[videoInfo][viewCount];
$array['size'] = $FunctionGet[videoInfo][downloadInfoList][6][partList][0][size];
return json_encode($array, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
function CountFormat($num){
if ($num > 1000) {
$x = round($num);
$x_number_format = number_format($x);
$x_array = explode(',', $x_number_format);
$x_parts = array('K', 'M', 'B', 'T');
$x_count_parts = count($x_array) - 1;
$x_display = $x;
$x_display = $x_array[0] . ((int) $x_array[1][0] !== 0 ? '.' . $x_array[1][0] : '');
$x_display .= $x_parts[$x_count_parts - 1];
return $x_display;
}
return $num;
}
function Getduration($duration){
$seconds = $duration;
$minutes = (int) ($seconds / 60);
$hours   = (int) ($minutes / 60);
if ($minutes >= 1){
$sec = $seconds - ($minutes *60);
if($sec <= 9){
$sec = "0".$sec;
}else{
$sec = $sec;
}
$lin = $minutes.":".$sec;
}else{
if($seconds <= 9){
$seconds = "00:0".$seconds;
}else{
$seconds = "00:".$seconds;
}
$lin = $seconds;
}
return $lin;
}
function url($vid){
$FunctionGet = json_decode(li($vid), true);
$urlList = $FunctionGet[videoInfo][downloadInfoList][6][partList][0][urlList][0];
$array['results'] = $urlList;
return json_encode($array, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
function is_idvid($vid){
if (preg_match('#youtube.com#',$vid)) {
parse_str($vid, $etc);
$vid = $etc['https://www_youtube_com/watch?v'];
if (!$vid){
$vid = $etc['http://www_youtube_com/watch?v'];
}
}elseif(preg_match('#youtu.be#', $vid)){
$ex = explode("/", $vid);
$vid = $ex[3];
}
return $vid;
}
function q($q){
$contents = file_get_contents('https://www.youtube.com/results?search_query='.urlencode($q));  
$getti = '#"title":{"runs":\[{"text":"(.*?)\"#';
preg_match_all($getti,$contents,$endti);
$idvid = '#"videoId":"(.*?)"#';
preg_match_all($idvid,$contents,$vidid);
$runsTitle=[$endti[1][0],$endti[1][1],$endti[1][2],$endti[1][3],$endti[1][4],$endti[1][5],$endti[1][6],$endti[1][7],$endti[1][8],$endti[1][9],$endti[1][10],$endti[1][11],$endti[1][12],$endti[1][13],$endti[1][14],$endti[1][15],$endti[1][16],$endti[1][17],$endti[1][18],$endti[1][19],$endti[1][20],$endti[1][21],$endti[1][22]];
$runsId=[$vidid[1][0],$vidid[1][4],$vidid[1][8],$vidid[1][12],$vidid[1][16],$vidid[1][20],$vidid[1][24],$vidid[1][28],$vidid[1][32],$vidid[1][36],$vidid[1][40],$vidid[1][44],$vidid[1][48],$vidid[1][52],$vidid[1][56],$vidid[1][60],$vidid[1][64],$vidid[1][68],$vidid[1][72],$vidid[1][76],$vidid[1][80],$vidid[1][84],$vidid[1][88]];
$array['ok'] = true;
for ($i = 0; $i < 23; $i++){
$title = str_replace('",', null, preg_replace('#[0-9@=|()!-/"\}]]#', null,$runsTitle[$i]));
$yidr = $runsId[$i];
$array['results'][] = [
'title' => $title,
'url'   => $yidr
];
}
return json_encode($array, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
#----------(CarloS)----------#
$update = json_decode(file_get_contents('php://input'));
if($update->message){
	$message = $update->message;
$message_id = $update->message->message_id;
$username = $message->from->username;
$chat_id = $message->chat->id;
$title = $message->chat->title;
$text = $message->text;
$user = $message->from->username;
$name = $message->from->first_name;
$from_id = $message->from->id;
}
if($update->callback_query){
$data = $update->callback_query->data;
$chat_id = $update->callback_query->message->chat->id;
$title = $update->callback_query->message->chat->title;
$message_id = $update->callback_query->message->message_id;
$name = $update->callback_query->message->chat->first_name;
$user = $update->callback_query->message->chat->username;
$from_id = $update->callback_query->from->id;
}
if($update->edited_message){
	$message = $update->edited_message;
	$message_id = $message->message_id;
$username = $message->from->username;
$chat_id = $message->chat->id;
$chat_id = $message->chat->id;
$text = $message->text;
$user = $message->from->username;
$name = $message->from->first_name;
$from_id = $message->from->id;
	}
	if($update->channel_post){
	$message = $update->channel_post;
	$message_id = $message->message_id;
$chat_id = $message->chat->id;
$text = $message->text;
$user = $message->chat->username;
$title = $message->chat->title;
$name = $message->author_signature;
$from_id = $message->chat->id;
	}
	if($update->edited_channel_post){
	$message = $update->edited_channel_post;
	$message_id = $message->message_id;
$chat_id = $message->chat->id;
$text = $message->text;
$user = $message->chat->username;
$name = $message->author_signature;
$from_id = $message->chat->id;
	}
	if($update->inline_query){
		$inline = $update->inline_query;
		$message = $inline;
		$user = $message->from->username;
$name = $message->from->first_name;
$from_id = $message->from->id;
$query = $message->query;
$text = $query;
		}
	if($update->chosen_inline_result){
		$message = $update->chosen_inline_result;
		$user = $message->from->username;
$name = $message->from->first_name;
$from_id = $message->from->id;
$inline_message_id = $message->inline_message_id;
$message_id = $inline_message_id;
$text = $message->query;
$query = $text;
		}
		$tc = $update->message->chat->type;
		$re = $update->message->reply_to_message;
		$re_id = $update->message->reply_to_message->from->id;
$re_user = $update->message->reply_to_message->from->username;
$re_name = $update->message->reply_to_message->from->first_name;
$re_messagid = $update->message->reply_to_message->message_id;
$re_chatid = $update->message->reply_to_message->chat->id;
$photo = $message->photo;
$video = $message->video;
$sticker = $message->sticker;
$file = $message->document;
$audio = $message->audio;
$voice = $message->voice;
$caption = $message->caption;
$photo_id = $message->photo[0]->file_id;
$video_id= $message->video->file_id;
$sticker_id = $message->sticker->file_id;
$file_id = $message->document->file_id;
$music_id = $message->audio->file_id;
$voice_id = $message->voice->file_id;
$forward = $message->forward_from_chat;
$forward_id = $message->forward_from_chat->id;
$title = $message->chat->title;
if($re){
	$forward_type = $re->forward_from->type;
$forward_name = $re->forward_from->first_name;
$forward_user = $re->forward_from->username;
	}else{
$forward_type = $message->forward_from->type;
$forward_name = $message->forward_from->first_name;
$forward_user = $message->forward_from->username;
$forward_id = $message->forward_from->id;
if($forward_name == null){
	$forward = $message->forward_from_chat;
$forward_id = $message->forward_from_chat->id;
$forward_title = $message->forward_from_chat->title;
	}
}
# # # # # # # # 
$title = $message->chat->title;
mkdir("data");
$setbot = json_decode(file_get_contents(IDBot.".json"),true);
$usebot = json_decode(file_get_contents(IDBot."use.json"),true);
# # # # # # # # 
$start = "*
اهلأ بك عزيزي : #name
في بوت تحميل من جميع مواقع تواصل الجتماعي
*——————";
if($text == "/start"){
$car = str_replace('#name',$name,$start);
$car = str_replace('#user',$user,$car);
$car = str_replace('#id',$id,$car);
SendMessage($chat_id,$car,MARKDOWN,true,$message_id,null);
}
# # # # # # # # 
if(preg_match('/بحث /', $text) ){
if(!strstr($text,"://") && !strstr($text,"dl_") && !strstr($text,"https://")){
$ex = explode('بحث ',$text)[1];
$vr = bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>'• يتم البحث عن "'.$ex.'"',
'reply_to_message_id'=>$message_id,
])->result->message_id;
$FunctionGet = json_decode(q($ex), true);
$y = '• نتائج البحث لـ "'.$ex.'"';
for ($i=0; $i < 5; $i++) {
$infoid = json_decode(videoInfo($FunctionGet['results'][$i]['url']), true);
$t =$t."\n\n- ".mb_strimwidth($infoid['title'],0, 40, "..")."\n- ".Getduration($infoid[duration])." - 👁 ".CountFormat($infoid[viewCount])."\n- /dl_".str_replace('-','vo',$FunctionGet['results'][$i]['url']);
}
bot('EditMessageText',[
'chat_id' =>$chat_id,
'message_id'=>$vr,
'text'=>$y."\n".$t,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'التالي •','callback_data' =>"qq!!".$ex."!!10"]],
]])
]);
$usebot[$from_id]["vr"] = $vr;
$usebot[$from_id]["msg"] = $message_id;
file_put_contents(IDBot."use.json",json_encode($usebot,128|32|256));
}
}
if(strstr($data,"qq!!")){
$trs = explode('!!',$data)[1];
$dfo = explode('!!',$data)[2];
$FunctionGet = json_decode(q($trs), true);
$y = '• نتائج البحث لـ "'.$trs.'"';
if($dfo == 0){
for ($i= 0; $i < 5; $i++) {
$infoid = json_decode(videoInfo($FunctionGet['results'][$i]['url']), true);
$t =$t."\n\n- ".mb_strimwidth($infoid['title'],0, 40, "..")."\n- ".Getduration($infoid[duration])." - 👁 ".CountFormat($infoid[viewCount])."\n- /dl_".str_replace('-','vo',$FunctionGet['results'][$i]['url']);
}
bot('EditMessageText',[
'chat_id' =>$chat_id,
'message_id'=>$message_id,
'text'=>$y."\n".$t,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'التالي •','callback_data' =>"qq!!".$trs."!!10"]],
]])
]);return false;
}
if($dfo == 20){
for ($i= ($dfo - 5); $i < $dfo; $i++) {
$infoid = json_decode(videoInfo($FunctionGet['results'][$i]['url']), true);
$t =$t."\n\n- ".mb_strimwidth($infoid['title'],0, 40, "..")."\n- ".Getduration($infoid[duration])." - 👁 ".CountFormat($infoid[viewCount])."\n- /dl_".str_replace('-','vo',$FunctionGet['results'][$i]['url']);
}
bot('EditMessageText',[
'chat_id' =>$chat_id,
'message_id'=>$message_id,
'text'=>$y."\n".$t,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'السابق •','callback_data' =>"qq!!".$trs."!!".($dfo -5)]],
]])
]);return false;
}
for ($i= ($dfo - 5); $i < $dfo; $i++) {
$infoid = json_decode(videoInfo($FunctionGet['results'][$i]['url']), true);
$t =$t."\n\n- ".mb_strimwidth($infoid['title'],0, 40, "..")."\n- ".Getduration($infoid[duration])." - ".CountFormat($infoid[viewCount])."\n- /dl_".str_replace('-','vo',$FunctionGet['results'][$i]['url']);
}
bot('EditMessageText',[
'chat_id' =>$chat_id,
'message_id'=>$message_id,
'text'=>$y."\n".$t,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'السابق •','callback_data' =>"qq!!".$trs."!!".($dfo -5)],['text'=>'التالي •','callback_data' =>"qq!!".$trs."!!".($dfo +5)]],
]])
]);
}
if(preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $text)){
unset($usebot[$from_id]["msg"]);
file_put_contents(IDBot."use.json",json_encode($usebot,128|32|256));
preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $text, $match);
$FunctionGet = json_decode(li($match[1]), true);
$urlList = $FunctionGet[videoInfo][downloadInfoList][5][partList][0][urlList][0];
$bytes   = $FunctionGet[videoInfo][downloadInfoList][5][partList][0][size];
$dl_id = $match[1];
if($bytes > 52428800){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>'• عذرا لا يمكن تحميل فيديو بحجم ↫ "*'.number_format($bytes / 1048576,0) . 'MB*"'."\n[- اضغط هنا للتحميل من موقع خارجي]($urlList)",
'parse_mode'=>'MarkDown','disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
]);
}else{
bot('deleteMessage',['chat_id'=>$chatId,'message_id' =>$messageId]);
$rt = bot('sendmessage', ['chat_id' => $chat_id, 'text' => "انتظر قليلاً.",'reply_to_message_id'=>$usebot[$from_id]["msg"]])->result->message_id;
bot('sendphoto',[
'chat_id'=>$chat_id,
'photo'=>thumb($dl_id),
"caption"=>Getformat($dl_id),
'parse_mode'=>'MarkDown','disable_web_page_preview'=>true,
'reply_to_message_id'=>$usebot[$from_id]["msg"],
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'فيديو مرئي','callback_data' =>"vid#".$dl_id]],
[['text'=>'ملف صوتي','callback_data' =>"au#".$dl_id],['text'=>'بصمه صوتيه','callback_data' =>"vo#".$dl_id]],
]])
]);
bot('deleteMessage',['chat_id'=>$chat_id,'message_id' =>$rt]);
}
}
if(strstr($text,"dl_")){
de($chat_id,$usebot[$from_id]["vr"]);
unset($usebot[$from_id]["vr"]);
file_put_contents(IDBot."use.json",json_encode($usebot,128|32|256));
$text = str_replace("@".$UserBot, "", $text);
$dld = str_replace("vo", "-", $text);
$dl_id = explode('_', $dld)[1];
$FunctionGet = json_decode(li($dl_id), true);
$urlList = $FunctionGet[videoInfo][downloadInfoList][5][partList][0][urlList][0];
$bytes   = $FunctionGet[videoInfo][downloadInfoList][5][partList][0][size];
if($bytes > 52428800){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>'• عذرا لا يمكن تحميل فيديو بحجم ↫ "*'.number_format($bytes / 1048576,0) . 'MB*"'."\n[- اضغط هنا للتحميل من موقع خارجي]($urlList)",
'parse_mode'=>'MarkDown','disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
]);
}else{
bot('deleteMessage',['chat_id'=>$chatId,'message_id' =>$messageId]);
$rt = bot('sendmessage', ['chat_id' => $chat_id, 'text' => "انتظر قليلاً.",'reply_to_message_id'=>$usebot[$from_id]["msg"]])->result->message_id;
bot('sendphoto',[
'chat_id'=>$chat_id,
'photo'=>thumb($dl_id),
"caption"=>Getformat($dl_id),
'parse_mode'=>'MarkDown',
'reply_to_message_id'=>$usebot[$from_id]["msg"],
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'فيديو مرئي','callback_data' =>"vid#".$dl_id]],
[['text'=>'ملف صوتي','callback_data' =>"au#".$dl_id],['text'=>'بصمه صوتيه','callback_data' =>"vo#".$dl_id]],
]])
]);
bot('deleteMessage',['chat_id'=>$chat_id,'message_id' =>$rt]);
}
}
# # # # # # # #
$exGet = explode("#",$data);
# # # # # # # #
if($exGet[0] == "au"){
$FunctionGet = json_decode(li($exGet[1]), true);
$download = json_decode(Get_mp3('https://www.youtube.com/watch?v='.$exGet[1], $header), 1);
$rand = rand(1, 5);
$videoo = $download[result][download][video][mp3][$rand];
$urlList = $FunctionGet[videoInfo][downloadInfoList][5][partList][0][urlList][0];
$id_msg = bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"• *جاري المعالجة*...",
"parse_mode"=>"markdown",
'reply_to_message_id'=>$usebot[$from_id]["msg"],
])->result->message_id;
bot('deleteMessage',['chat_id'=>$chat_id,'message_id' =>$message_id,]);
$bj = bot('sendaudio',[
'chat_id'=>$chat_id,
'title'=>$FunctionGet['videoInfo']['title'],
"audio"=>curl_file_create($videoo,'audio/mp3','Black.mp3'),
'thumb'=>curl_file_create(thumb($exGet[1])),
"caption"=>Getformat($exGet[1]),
'parse_mode'=>'MarkDown',
'reply_to_message_id'=>$usebot[$from_id]["msg"],
'disable_web_page_preview'=>true,
])->ok;
unset($usebot[$from_id]["msg"]);
file_put_contents(IDBot."use.json",json_encode($usebot,128|32|256));
if(!$bj){
bot("editmessagetext",[
"chat_id"=>$chat_id,
"text"=>"• حدث *خطأ* غير معروف.",
"parse_mode"=>"markdown",
"message_id"=>$id_msg,
]);return false;
}else{
bot("editmessagetext",[
"chat_id"=>$chat_id,
"text"=>"• تم *'التحميل*",
"parse_mode"=>"markdown",
"message_id"=>$id_msg,
]);
}
}
# # # # # # #
if($exGet[0] == "vo"){
$FunctionGet = json_decode(li($exGet[1]), true);
$download = json_decode(Get_mp3('https://www.youtube.com/watch?v='.$exGet[1], $header), 1);
$rand = rand(1, 5);
$videoo = $download[result][download][video][mp3][$rand];
$urlList = $FunctionGet[videoInfo][downloadInfoList][5][partList][0][urlList][0];
$id_msg = bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"• *جاري المعالجة*...",
"parse_mode"=>"markdown",
'reply_to_message_id'=>$usebot[$from_id]["msg"],
])->result->message_id;
bot('deleteMessage',['chat_id'=>$chat_id,'message_id' =>$message_id,]);
$bj = bot('sendvoice',[
'chat_id'=>$chat_id,
"voice"=>curl_file_create($videoo,'audio/mp3','Black.mp3'),
'thumb'=>curl_file_create(thumb($exGet[1])),
"caption"=>Getformat($exGet[1]),
'parse_mode'=>'MarkDown',
'reply_to_message_id'=>$usebot[$from_id]["msg"],
'disable_web_page_preview'=>true,
])->ok;
unset($usebot[$from_id]["msg"]);
file_put_contents(IDBot."use.json",json_encode($usebot,128|32|256));
if(!$bj){
bot("editmessagetext",[
"chat_id"=>$chat_id,
"text"=>"• حدث *خطأ* غير معروف.",
"parse_mode"=>"markdown",
"message_id"=>$id_msg,
]);return false;
}else{
bot("editmessagetext",[
"chat_id"=>$chat_id,
"text"=>"• تم *'التحميل*",
"parse_mode"=>"markdown",
"message_id"=>$id_msg,
]);
}
}
# # # # # # #
if($exGet[0] == "vid"){
$FunctionGet = json_decode(li($exGet[1]), true);
$download = json_decode(Get_mp3('https://www.youtube.com/watch?v='.$exGet[1], $header), 1);
$rand = rand(1, 5);
$videoo = $download[result][download][video][mp3][$rand];
$urlList = $FunctionGet[videoInfo][downloadInfoList][5][partList][0][urlList][0];
$id_msg = bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"• *جاري المعالجة*...",
"parse_mode"=>"markdown",
'reply_to_message_id'=>$usebot[$from_id]["msg"],
])->result->message_id;
bot('deleteMessage',['chat_id'=>$chat_id,'message_id' =>$message_id,]);
$bj = bot('sendvideo',[
'chat_id'=>$chat_id,
"video"=>curl_file_create($videoo,'video/Mp4','Black.mp3'),
'thumb'=>curl_file_create(thumb($exGet[1])),
"caption"=>Getformat($exGet[1]),
'parse_mode'=>'MarkDown',
'reply_to_message_id'=>$usebot[$from_id]["msg"],
'disable_web_page_preview'=>true,
])->ok;
unset($usebot[$from_id]["msg"]);
file_put_contents(IDBot."use.json",json_encode($usebot,128|32|256));
if(!$bj){
bot("editmessagetext",[
"chat_id"=>$chat_id,
"text"=>"• حدث *خطأ* غير معروف.",
"parse_mode"=>"markdown",
"message_id"=>$id_msg,
]);return false;
}else{
bot("editmessagetext",[
"chat_id"=>$chat_id,
"text"=>"• تم *'التحميل*",
"parse_mode"=>"markdown",
"message_id"=>$id_msg,
]);
}
}
if(preg_match("/(.*?)tiktok(.*?)/",$text)){
$api =json_decode(file_get_contents('http://carlos.zzz.com.ua/Api/pro/TikTok.php?url='.$text),true);
$url = $api["links"][0]["url"];
$x = curl_file_create($url,"type","Black.mp4");
bot('sendMessage',[
 'chat_id'=>$chat_id,
 'text'=>'انتظر قليلاً.',
'reply_to_message_id'=>$message->message_id, 
 ]);
 sleep(1);
bot('editMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id + 1,
'text'=>"• جاري المعالجة...",
]);
sleep(1);
bot('editMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id + 1,
'text'=>"• الان اختر نوع تحميل من التيكتوك .",
'reply_to_message_id'=>$message->message_id, 
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"• بعلامه مائية •",'callback_data'=>"open3#$text"]],
[['text'=>"• بدون علامه مائية •",'callback_data'=>"open0#$text"]],
[['text'=>"• الصوت فقط •",'callback_data'=>"open4#$text"]],
]])
]);
}
$ex = explode("#",$data);
if($ex[0] == "open0"){
$api =json_decode(file_get_contents('http://carlos.zzz.com.ua/Api/pro/TikTok.php?url='.$ex[1]),true);
$url = $api["links"][0]["a"];
$x = curl_file_create($url,"type","Black.mp4");
bot('Sendvideo',[
'chat_id'=>$from_id,
'message_id'=>$message_id,
'video'=>$x,
'caption'=>"• تم التحميل الفيديو بنجاح .",
]);
bot('deleteMessage',['chat_id'=>$chat_id,'message_id' =>$message_id,]);
}
if($ex[0] == "open3"){
$api =json_decode(file_get_contents('http://carlos.zzz.com.ua/Api/pro/TikTok.php?url='.$ex[1]),true);
$url = $api["links"][3]["a"];
$x = curl_file_create($url,"type","Black.mp4");
bot('Sendvideo',[
'chat_id'=>$from_id,
'message_id'=>$message_id,
'video'=>$x,
'caption'=>"• تم التحميل الفيديو بنجاح .",
]);
bot('deleteMessage',['chat_id'=>$chat_id,'message_id' =>$message_id,]);
}
if($ex[0] == "open4"){
$api =json_decode(file_get_contents('http://carlos.zzz.com.ua/Api/pro/TikTok.php?url='.$ex[1]),true);
$url = $api["links"][3]["a"];
$xx = curl_file_create($url,"type","Black.ogg");
bot('Sendvoice',[
'chat_id'=>$from_id,
'message_id'=>$message_id,
'voice'=>$xx,
'caption'=>"• تم تحميل الصوت الفيديو بنجاح .",
]);
bot('deleteMessage',['chat_id'=>$chat_id,'message_id' =>$message_id,]);
}
if(preg_match("/(.*?)instagram(.*?)/",$text)){
if(!preg_match("/(.*?)stories(.*?)/",$text)){
$url =json_decode(file_get_contents('http://carlos.zzz.com.ua/Api/pro/ReelsInsta.php?url='.$text),true);
$CD = ["mp4"=>"video","jpg"=>"photo"];
$ar = array();
for ($i = 0; $i <= count($url["links"]) -1; $i++) {
$send = $url["links"][$i]["type"];
$ar[] = ["type"=>"$CD[$send]","media" =>$url["links"][$i]["url"]];
}
bot('sendMediaGroup', [
  'chat_id' => $chat_id,
  'media' =>json_encode($ar),
 ]);
}
}
if(preg_match("/@(.*?)/",$text)){  
$txt = str_replace("@","",$text);
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=> "⌁︙نتيجة البحث 🔍.
⌁︙حساب المستخدم:  $txt ،

⌁︙أختر ما تود تحميله:",
'parse_mode'=>'markdown',
"reply_markup"=>json_encode([
"inline_keyboard"=>[                       
[['text'=>" الستوريات ♡",'callback_data'=>"story#$txt"]],
]])
]);
}
$Z = explode("#",$data);
if($Z[0] == "story"){
    $url =json_decode(file_get_contents('https://ammxx.ml/API/INSTA/info.php?user='.$Z[1]),true);
    $med =['jpg'=>"photo",'mp4'=>"video"];
    $ar = array();
    foreach($url["result"]["image"] as $Bot5) {
    $send = $Bot5["type"];
    $ar[] = ["type"=>"photo","media" =>$Bot5];
    }
    bot('sendMediaGroup', [
      'chat_id' => $chat_id,
      'media' =>json_encode($ar),
     ]);
     foreach($url["result"]["video"] as $Bot5) {
        $send = $Bot5["type"];
        $ar[] = ["type"=>"video","media" =>$Bot5];
        }
        bot('sendMediaGroup', [
          'chat_id' => $chat_id,
          'media' =>json_encode($ar),
         ]);
    }
if(preg_match("/(.*?)twitter.com(.*?)/",$text)){
$usebot[$from_id]["do"] = $text;
file_put_contents(IDBot."use.json",json_encode($usebot,128|32|256));
bot('sendMessage',[
 'chat_id'=>$chat_id,
 'text'=>'انتظر قليلاً.',
'reply_to_message_id'=>$message->message_id, 
 ]);
 sleep(1);
bot('editMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id + 1,
'text'=>"• جاري المعالجة...",
]);
sleep(1);
bot('editMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id + 1,
'text'=>"• اختر الجودة الان ...",
'reply_to_message_id'=>$message->message_id, 
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"• 598p •",'callback_data'=>"twi0#0"]],
[['text'=>"• HD •",'callback_data'=>"twi1#1"]],
[['text'=>"• FHD •",'callback_data'=>"twi2#2"]],
]])
]);
bot('deleteMessage',['chat_id'=>$chat_id,'message_id' =>$message_id,]);
}
$ex = explode("#",$data);
if($ex[0] == "twi0" or $ex[0] == "twi1" or $ex[0] == "twi2"){
$api =json_decode(file_get_contents('http://carlos.zzz.com.ua/Api/pro/twitter.php?url='.$usebot[$from_id]["do"]),true);
$url = $api["medias"][$ex[1]]["url"];
bot('Sendvideo',[
'chat_id'=>$from_id,
'message_id'=>$message_id,
'video'=>curl_file_create($url,'audio/mp4','Black.mp4'),
'caption'=>"• تم التحميل الفيديو بنجاح .",
]);
bot('deleteMessage',['chat_id'=>$chat_id,'message_id' =>$message_id,]);
}
if(preg_match("/(.*?)l.likee.video(.*?)/",$text)){
$api = json_decode(file_get_contents("http://carlos.zzz.com.ua/Api/pro/liki.php?vid=".$text),1);
bot('sendvideo',[
'chat_id'=>$chat_id,
'video'=>$api["result"]["WithoutWatermark"],
'caption'=>"• تم التحميل الفيديو بنجاح .",
'parse_mode'=>"MarkDown",'disable_web_page_preview'=>true,
]);
bot('deleteMessage',['chat_id'=>$chat_id,'message_id' =>$message_id,]);
}