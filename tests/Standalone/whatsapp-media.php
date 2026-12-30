<?php
// Isolated fixtures only: no production DB, network, credentials or storage.
require '/var/www/html/vendor/autoload.php';
$app = require '/var/www/html/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
require '/review/packages/Webkul/Admin/src/Support/WhatsappMessage.php';
require '/review/packages/Webkul/Admin/src/Http/Controllers/Settings/EvolutionSettingsController.php';
use Illuminate\Support\Facades\{Auth, Cache, Crypt, DB, Http, Storage};
function check($condition, $label) { if (!$condition) throw new RuntimeException($label); echo "PASS $label\n"; }
config(['app.key'=>'base64:'.base64_encode(str_repeat('x',32)), 'cache.default'=>'array', 'filesystems.disks.local.root'=>sys_get_temp_dir().'/kattus-media-test-'.getmypid()]);
Storage::forgetDisk('local');
Auth::swap(new class { public function id() { return 42; } });
$fixtures = new class {
    public $entry;
    public bool $allowed = true;
    public function table($name) { return new class($this,$name) {
        public function __construct(private $fixtures, private $name) {}
        public function where(...$args) { return $this; }
        public function first() {
            return match($this->name) {
                'evolution_messages'=>$this->fixtures->entry,
                'evolution_instances'=>(object)['id'=>1],
                'evolution_settings'=>(object)['server_url'=>'https://evolution.example.test','api_key_encrypted'=>Crypt::encryptString('fixture-only')],
            };
        }
        public function exists() { return $this->fixtures->allowed; }
    }; }
};
DB::swap($fixtures);
// A generated silent WAV fixture, never user audio.
$pcm = str_repeat("\0",1600);
$wav = 'RIFF'.pack('V',36+strlen($pcm)).'WAVEfmt '.pack('VvvVVvv',16,1,1,8000,16000,2,16).'data'.pack('V',strlen($pcm)).$pcm;
Http::preventStrayRequests();
Http::fake(['*/getBase64FromMediaMessage/*'=>Http::response(['base64'=>base64_encode($wav)])]);
$controller = new Webkul\Admin\Http\Controllers\Settings\EvolutionSettingsController();
foreach ([false,true] as $sent) {
    $fixtures->entry=(object)['id'=>$sent?2:1,'instance_name'=>'Fixture','message_id'=>'test','body'=>'audioMessage','from_me'=>$sent,'payload'=>json_encode(['message'=>['ephemeralMessage'=>['message'=>['audioMessage'=>['mimetype'=>'audio/wav']]]]])];
    $app->instance('request', Illuminate\Http\Request::create('/media','GET'));
    $response=$controller->whatsappMedia($fixtures->entry->id);
    check($response->getStatusCode()===200 && $response->getContent()===$wav && $response->headers->get('Content-Type')==='audio/wav',($sent?'sent':'received').' bytes and MIME');
    $app->instance('request', Illuminate\Http\Request::create('/media','GET',[],[],[],['HTTP_RANGE'=>'bytes=44-99']));
    $response=$controller->whatsappMedia($fixtures->entry->id);
    check($response->getStatusCode()===206 && $response->getContent()===substr($wav,44,56),'range playback and seek '.($sent?'sent':'received'));
}
$fixtures->allowed=false;
try { $controller->whatsappMedia(2); throw new RuntimeException('authorization missing'); }
catch (Symfony\Component\HttpKernel\Exception\HttpException $e) { check($e->getStatusCode()===403,'media requires channel access'); }
$fixtures->allowed=true;
Http::swap(new Illuminate\Http\Client\Factory());
Http::preventStrayRequests();
Http::fake(function ($request) {
    if (str_contains($request->url(),'fetchProfilePictureUrl')) return Http::response(['profilePictureUrl'=>strlen($request['number'])===13?'https://example.test/contact.jpg':null]);
    if (str_contains($request->url(),'fetchInstances')) return Http::response([['name'=>'Fixture','profilePicUrl'=>'https://example.test/channel.jpg']]);
    return Http::response([]);
});
$profiles=$controller->participantProfiles('Fixture',[['id'=>'556198765432@s.whatsapp.net']]);
check($profiles[0]['picture_url']==='https://example.test/contact.jpg','normalized contact number and ninth-digit fallback');
check($controller->channelPicture('Fixture')==='https://example.test/channel.jpg','channel avatar from Connections metadata');
Http::swap(new Illuminate\Http\Client\Factory());
Http::preventStrayRequests();
Http::fake(function ($request) {
    if (str_contains($request->url(),'findContacts') && ($request['where']['remoteJid'] ?? null)==='123@s.whatsapp.net') return Http::response([['id'=>'contact-uuid','remoteJid'=>'123@s.whatsapp.net','profilePicUrl'=>'https://example.test/stored-contact.jpg']]);
    return Http::response([]);
});
$profiles=$controller->participantProfiles('Fixture',[['id'=>'123@s.whatsapp.net']]);
check($profiles[0]['picture_url']==='https://example.test/stored-contact.jpg','stored contact photo fallback matches exact JID');
foreach ([1,2] as $id) Storage::disk('local')->delete('evolution-media/'.$id.'.audio-wav');
