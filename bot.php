<?php 

ob_start(); 
$API_KEY = "8516874282:AAHuvcCK1X67dil24nIepD5qCajSIZmxJSY";  
$admin = "6321618547";  
$channel = "@RASHIK_69";  

define('anuj',$API_KEY);
$bot = bot('getme',['bot'])->result->username;

function bot($method,$datas=[]){ 
    $url = "https://api.telegram.org/bot".anuj."/".$method; 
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
$update = json_decode(file_get_contents('php://input')); 
$update = json_decode(file_get_contents('php://input'));
$message = $update->message;
$cid = $message->chat->id;
$mid = $message->message_id;
$text = $message->text;
$fid = $message->from->id;
$name = $message->from->first_name;
$username = $message->from->username;
$from_id = $message->from->id; 

$callback = $update->callback_query;
$data = $update->callback_query->data;
$qid = $update->callback_query->id;
$id = $update->inline_query->id;
$query = $update->inline_query->query;
$query_id = $update->inline_query->from->id;
$ccid = $update->callback_query->message->chat->id;
$cmid = $update->callback_query->message->message_id;
$callname = $update->callback_query->from->first_name;
$calluser = $update->callback_query->from->username;
$fid2 = $update->callback_query->from->id;

$stat=file_get_contents("user.txt"); 
if(isset($message)){
    $user = file_get_contents("user.txt");
    if(mb_stripos($user,$fid) !==false){
    }else{
    $txt="\n$fid";
    $file=fopen("user.txt","a");
    fwrite($file,$txt);
    fclose($file);
    }
 }
 
mkdir("$cid"); 
mkdir("data"); 
mkdir("channel"); 
mkdir("files"); 
mkdir("step"); 

$num=file_get_contents("files/all.num");
$ok=file_get_contents("$cid/ok.txt"); 
$step=file_get_contents("step/$fid.txt"); 

function joinchat($id){
global $mid;
$array = array("inline_keyboard");
$channels=file_get_contents("channel/ch.txt");
$ex = explode("\n",$channels);
for($i=0;$i<=count($ex) -1;$i++){
$first_line = $ex[$i];
$first_ex = explode("@",$first_line);
$url = $first_ex[1];
$ism=bot('getChat',['chat_id'=>"@".$url,])->result->title;
$ret = bot("getChatMember",[
"chat_id"=>"@$url",
"user_id"=>$id,
]);
$stat = $ret->result->status;
if((($stat=="creator" or $stat=="administrator" or $stat=="member"))){
$array['inline_keyboard']["$i"][0]['text'] = "✅ ". $ism;
$array['inline_keyboard']["$i"][0]['url'] = "https://t.me/$url";
}else{
$array['inline_keyboard']["$i"][0]['text'] = "❌ ". $ism;
$array['inline_keyboard']["$i"][0]['url'] = "https://t.me/$url";
$uns = true;
}}

if($uns == true){
bot("sendMessage",[
"chat_id"=>$id,
"text"=>"<b>⚠️ To use the bot, subscribe to our channel below and press /start!</b>",
"parse_mode"=>"html",
"reply_to_message_id"=>$mid,
"disable_web_page_preview"=>true,
"reply_markup"=>json_encode($array),
]);
return false;
}else{
return true;
}}

$channel = file_get_contents("channel/ch.txt");

if(!file_exists("channel/ch.txt")){
file_put_contents("channel/ch.txt","@anuj_bots");
}


  if ($text == "/start"){ 
bot('sendMessage',[ 
      'chat_id'=>$cid, 
'text' =>"🖐️ hello $name 

👤 Welcome to our bot!",
'parse_mode'=>"HTML", 
'disable_web_page_preview'=>true, 
    'reply_markup'=>json_encode([ 
        'inline_keyboard'=>[ 
            [['text'=>"📣 Our channel",'url'=>"https://t.me/anuj_bots"]], 
        ] 
    ]) 
    ]);
} 

  if ($text == "/upload" ){ 
bot('sendMessage',[ 
      'chat_id'=>$cid, 
'text' =>"➕ $name send me a code",
'parse_mode'=>"HTML", 
'disable_web_page_preview'=>true, 
    'reply_markup'=>json_encode([ 
        'inline_keyboard'=>[ 
            [['text'=>"📣 Our channel",'url'=>"https://t.me/anuj_bots"]], 
        ] 
    ]) 
    ]);
file_put_contents("step/$admin.txt","upload");
} 
 
 
if($step=="upload"){
$num=file_get_contents("files/all.num");
$ok = $num + 1;
$caption = $message->caption;
$doc = $message->document;
$file_id = $doc->file_id;
$file_name= $doc->file_name;
$file_size = $doc->file_size;
$size=$file_size/1000;
$dtype = $doc->mime_type;
file_put_contents("files/all.num","$ok");
file_put_contents("files/$ok.php",$file_id);
file_put_contents("files/$ok.name",$file_name);
file_put_contents("files/$ok.like","0");
file_put_contents("files/$ok.dislile","0");
bot('sendmessage',[
'chat_id'=>$admin,
'text'=>"Powered By @ANUJ_BOTS",
]);
bot('sendmessage',[
'chat_id'=>$cid,
'text'=>"Your file uploaded ❤️ 

💾 FILE SIZE: $size KB

$reklama",
  'reply_markup'=>json_encode([
    'inline_keyboard'=>[
      [['text'=>"📄 file link",'url'=>"https://t.me/$bot?start=$ok"],],
      ]
    ])
  ]);
unlink("step/$cid.txt");
}

if(mb_stripos($text,"/start")!==false and joinchat($cid)==true){
$exp=explode(" ",$text);
$link=$exp[1];
$file=file_get_contents("files/$link.php");
$name=file_get_contents("files/$link.name");
$likes=file_get_contents("files/$link.like");
$like=substr_count($likes,"\n");
$dislikes=file_get_contents("files/$link.dislike");
$dislike=substr_count($dislikes,"\n");
 bot('sendDocument',[
   'document'=>$file,
   'chat_id'=>$cid,
   'caption'=>"$name

$reklama",
'reply_markup'=>json_encode([
    'inline_keyboard'=>[
[['text'=>"🖇️ Sharing",'url'=>"https://t.me/share/url?url=https://t.me/$bot?start=$link"]],
      ]
    ])
   ]);
}



?>