<?php
require '/var/www/html/vendor/autoload.php';
require '/review/packages/Webkul/Admin/src/Support/ConversationPreview.php';
use Webkul\Admin\Support\ConversationPreview as Preview;
function check($condition, $label) { if (!$condition) throw new RuntimeException($label); echo "PASS $label\n"; }
foreach ([true,false] as $outgoing) {
    $p=Preview::make('audioMessage',$outgoing,['seconds'=>94,'status'=>'READ']);
    check($p['kind']==='audio' && $p['duration']==='1:34','audio duration '.($outgoing?'sent':'received'));
    check($p['status']===($outgoing?'read':null),'ticks direction '.($outgoing?'sent':'received'));
}
check(Preview::make('audioMessage',false)['duration']===null,'missing duration not invented');
check(Preview::make('Áudio: mensagem.webm',true)['kind']==='audio','locally recorded audio');
check(Preview::make('foto.png',false,['type'=>'imageMessage'])['text']==='Foto','photo hides file name');
check(Preview::make('caption',false,['type'=>'videoMessage'])['text']==='Vídeo','video label');
foreach (['SERVER_ACK'=>'sent','DELIVERY_ACK'=>'delivered','READ'=>'read','PENDING'=>'pending','ERROR'=>'failed'] as $state=>$expected) check(Preview::make('oi',true,['status'=>$state])['status']===$expected,'status '.$state);
check(Preview::make('oi',true)['status']===null,'unknown status not invented');
$compiler=new Illuminate\View\Compilers\BladeCompiler(new Illuminate\Filesystem\Filesystem(),sys_get_temp_dir());
$root='/review/packages/Webkul/Admin/src/Resources/views/mail/partials/';
foreach ([true,false] as $outgoing) {
    $message=(object)['list_preview'=>Preview::make('audioMessage',$outgoing,['seconds'=>94,'status'=>'READ'])];
    ob_start(); eval('?>'.$compiler->compileString(file_get_contents($root.'conversation-preview.blade.php'))); $html=ob_get_clean();
    check(str_contains($html,'1:34') && !str_contains($html,'audioMessage'),'render audio preview');
    check(str_contains($html,'aria-label="Lida"')===$outgoing,'render sent-only ticks');
}
foreach (['conversation-preview','conversation-time'] as $name) {
    $file=tempnam(sys_get_temp_dir(),'blade').'.php'; file_put_contents($file,$compiler->compileString(file_get_contents($root.$name.'.blade.php')));
    exec(PHP_BINARY.' -l '.escapeshellarg($file),$out,$code); check($code===0,'Blade syntax '.$name); unlink($file);
}
$app=require '/var/www/html/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
config(['app.timezone'=>'America/Sao_Paulo']);
Carbon\Carbon::setTestNow(Carbon\Carbon::parse('2026-12-30 12:00:00','America/Sao_Paulo'));
foreach (['2026-12-30 10:15:00'=>'10:15','2026-12-29 23:59:00'=>'Ontem','2026-12-27 14:00:00'=>'27/12','2025-12-30 14:00:00'=>'30/12/2025'] as $stamp=>$label) {
    $message=(object)['sent_at'=>$stamp]; ob_start(); eval('?>'.$compiler->compileString(file_get_contents($root.'conversation-time.blade.php'))); $html=ob_get_clean();
    check(str_contains($html,'>'.$label.'</time>'),'time '.$label);
}
Carbon\Carbon::setTestNow();
check(Preview::make('protocolMessage',false)['text']==='Mensagem','technical protocol label hidden');
$selected=(object)['picture_url'=>'https://example.com/avatar.png','name'=>'Contato de teste','channel_picture_url'=>'https://example.com/channel.png','instance_name'=>'Test channel'];
$entry=(object)['id'=>123,'from_me'=>false];
ob_start(); eval('?>'.$compiler->compileString(file_get_contents($root.'voice-player.blade.php'))); $html=ob_get_clean();
check(str_contains($html,'data-voice-play') && str_contains($html,'data-voice-seek') && str_contains($html,'data-voice-speed'),'custom player controls rendered');
check(str_contains($html,'avatar.png') && !str_contains($html,'audio controls'),'avatar and hidden native audio');
$entry->from_me=true;
ob_start(); eval('?>'.$compiler->compileString(file_get_contents($root.'voice-player.blade.php'))); $html=ob_get_clean();
check(str_contains($html,'channel.png') && !str_contains($html,'avatar.png'),'outgoing audio uses channel avatar');
require '/review/packages/Webkul/Admin/src/Support/WhatsappMessage.php';
$audio=['audioMessage'=>['seconds'=>10,'mimetype'=>'audio/ogg']];
foreach ([$audio,['ephemeralMessage'=>['message'=>$audio]],['viewOnceMessageV2'=>['message'=>['ephemeralMessage'=>['message'=>$audio]]]]] as $content) {
    check(Webkul\Admin\Support\WhatsappMessage::content(['message'=>$content])===$audio,'wrapped audio content');
}
