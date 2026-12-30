@push('styles')
<style>
        html,body { scrollbar-width:none; }
        html::-webkit-scrollbar,body::-webkit-scrollbar { display:none; }
        .kr-inbox { --ki-bg:#fff; --ki-panel:#f8fafc; --ki-line:#e2e8f0; --ki-text:#1e293b; --ki-muted:#64748b; --ki-accent:#0284c7; --ki-active:#e0f2fe; color:var(--ki-text); background:var(--ki-bg); border:1px solid var(--ki-line); border-radius:12px; overflow:hidden; margin:20px; }
        .dark .kr-inbox { --ki-bg:#141a24; --ki-panel:#19212e; --ki-line:#303a49; --ki-text:#e5e7eb; --ki-muted:#9ca9ba; --ki-accent:#38bdf8; --ki-active:#17354a; }
        .kr-inbox * { box-sizing:border-box; }
        .ki-grid { display:grid; grid-template-columns:minmax(245px, 30%) minmax(0,1fr); height:calc(100vh - 125px); min-height:400px; }
        .kr-inbox,.kr-inbox * { scrollbar-width:none; }
        .kr-inbox *::-webkit-scrollbar { display:none; }
        .ki-side { border-right:1px solid var(--ki-line); min-width:0; min-height:0; display:flex; flex-direction:column; overflow:hidden; }
        .ki-list { flex:1; min-height:0; overflow-y:auto; overscroll-behavior:contain; }
        .ki-head { display:flex; align-items:center; justify-content:space-between; gap:8px; padding:18px 16px 12px; }
        .ki-head h1 { font-size:17px; font-weight:650; margin:0; }
        .ki-unread-total,.ki-unread-badge { display:inline-flex; align-items:center; justify-content:center; min-width:20px; height:20px; padding:0 6px; border-radius:10px; background:var(--ki-accent); color:#fff; font-size:11px; font-weight:700; line-height:1; font-variant-numeric:tabular-nums; }
        .ki-unread-total { margin-left:7px; vertical-align:2px; }
        .ki-item .ki-wa-row > .min-w-0 { flex:1; }
        .ki-tools { display:flex; gap:6px; align-items:center; }
        .ki-icon { width:30px; height:30px; border:1px solid var(--ki-line); border-radius:7px; display:grid; place-items:center; color:var(--ki-muted); cursor:pointer; background:var(--ki-panel); }
        .ki-icon svg { width:16px; height:16px; }
        .ki-icon[data-sound-toggle].active { color:var(--ki-accent); background:var(--ki-active); }
        .ki-tabs { display:flex; gap:14px; padding:0 16px; border-bottom:1px solid var(--ki-line); }
        .ki-tab { color:var(--ki-muted); font-size:13px; padding:10px 0; white-space:nowrap; border-bottom:2px solid transparent; }
        .ki-tab.current { color:var(--ki-accent); border-color:var(--ki-accent); font-weight:600; }
        .ki-count { font-size:11px; background:var(--ki-panel); border:1px solid var(--ki-line); border-radius:12px; padding:1px 6px; }
        .ki-search { padding:12px 16px; border-bottom:1px solid var(--ki-line); }
        .ki-search input { width:100%; border:1px solid var(--ki-line); border-radius:7px; background:var(--ki-panel); color:var(--ki-text); padding:8px 10px; font-size:13px; }
        .ki-item { display:block; padding:14px 16px; border-bottom:1px solid var(--ki-line); color:var(--ki-text); text-decoration:none; }
        .ki-item:hover,.ki-item.selected { background:var(--ki-active); }
        .ki-item strong,.ki-item p { display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; margin:0; }
        .ki-item p { font-size:13px; color:var(--ki-muted); margin-top:4px; }
        .ki-section-label { padding:11px 16px 5px; color:var(--ki-muted); font-size:10px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; }
        .ki-wa-avatar { width:38px; height:38px; flex:none; border-radius:50%; object-fit:cover; display:grid; place-items:center; background:var(--ki-active); color:var(--ki-accent); font-weight:700; }
        .ki-wa-logo { width:15px; height:15px; display:inline-block; margin-right:4px; vertical-align:-3px; flex:none; }
        .ki-channel-mark { display:inline-flex; width:14px; height:14px; align-items:center; justify-content:center; margin-right:4px; border-radius:50%; background:#22c55e; color:white; font-size:10px; line-height:1; vertical-align:middle; }
        .ki-wa-row { display:flex; align-items:center; gap:10px; }
        .ki-wa-people { padding:12px 20px; border-bottom:1px solid var(--ki-line); display:flex; flex-wrap:wrap; gap:10px; }
        .ki-wa-person { display:flex; align-items:center; gap:6px; max-width:160px; color:var(--ki-muted); font-size:11px; }
        .ki-wa-person .ki-wa-avatar { width:28px; height:28px; font-size:10px; }
        .ki-main { display:flex; flex-direction:column; min-width:0; min-height:0; overflow:hidden; }
        .ki-empty { flex:1; display:flex; align-items:center; justify-content:center; flex-direction:column; text-align:center; gap:12px; padding:32px; color:var(--ki-muted); }
        .ki-empty svg { width:48px; height:48px; color:var(--ki-accent); }
        .ki-empty strong { font-size:16px; color:var(--ki-text); }
        .ki-detail-head { padding:18px 22px; border-bottom:1px solid var(--ki-line); display:flex; justify-content:space-between; align-items:center; gap:12px; }
        .ki-detail-head h2 { font-size:16px; font-weight:600; margin:0; overflow-wrap:anywhere; }
        .ki-body { padding:22px; flex:1; min-height:0; overflow:auto; }
        .ki-wa-body { padding:22px; flex:1; min-height:0; overflow:auto; background:var(--ki-bg); }
        .ki-composer { position:relative; display:flex; align-items:center; gap:9px; padding:10px 14px; border-top:1px solid var(--ki-line); background:var(--ki-panel); }
        .ki-compose-round { width:38px; height:38px; flex:none; display:grid; place-items:center; border:0; border-radius:50%; background:transparent; color:var(--ki-text); font-size:24px; cursor:pointer; }
        .ki-compose-round[hidden], .ki-compose-send[hidden] { display:none !important; }
        .ki-compose-round:hover { background:var(--ki-active); }
        .ki-compose-round svg { width:21px; height:21px; }
        .ki-recording-indicator { color:#ef4444; font-size:17px; animation:ki-recording-pulse 1s ease-in-out infinite alternate; }
        @keyframes ki-recording-pulse { to { opacity:.35; } }
        .ki-audio-preview { width:min(260px,34vw); height:36px; }
        .ki-compose-cancel { width:32px; height:32px; flex:none; border:1px solid var(--ki-line); border-radius:50%; background:var(--ki-bg); color:var(--ki-muted); cursor:pointer; }
        .ki-compose-cancel[hidden], .ki-audio-preview[hidden] { display:none !important; }
        .ki-composer textarea { flex:1; min-width:0; resize:none; height:42px; min-height:42px; max-height:120px; overflow:auto; border:1px solid var(--ki-line); border-radius:22px; padding:10px 15px; background:var(--ki-bg); color:var(--ki-text); font:inherit; font-size:14px; }
        .ki-compose-send { width:38px; height:38px; flex:none; display:grid; place-items:center; border:0; border-radius:50%; background:var(--ki-accent); color:#fff; cursor:pointer; }
        form.ki-composer:has(textarea[data-chat-text]:not(:placeholder-shown)) button[data-send-text] { display:grid !important; }
        form.ki-composer:has(textarea[data-chat-text]:not(:placeholder-shown)) button[data-record-audio] { display:none !important; }
        
        .ki-emoji-menu[hidden] { display:none; } .ki-emoji-menu { width:340px; max-width:calc(100vw - 28px); height:390px; overflow:hidden; padding:0; } .ki-emoji-menu emoji-picker { width:100%; height:100%; --background:#202020; --border-color:#3a3a3a; --input-font-color:#fff; --button-hover-background:#303030; }
        .ki-compose-send svg { width:19px; height:19px; }
        .ki-compose-send:disabled { opacity:.5; cursor:not-allowed; }
        .ki-recording-bar { display:flex; align-items:center; gap:12px; width:100%; padding:5px 8px; border-radius:22px; background:#202c35; color:white; }
        .ki-recording-bar[hidden] { display:none !important; }
        .ki-composer:has(.ki-recording-bar:not([hidden])) > :not(.ki-recording-bar):not(input) { display:none !important; }
        .ki-recording-bar button { border:0; background:transparent; color:inherit; cursor:pointer; font-size:18px; }
        .ki-recording-bar .ki-record-send { margin-left:auto; width:34px; height:34px; border-radius:50%; background:#22c55e; color:#072b18; }
        .ki-recording-bar .ki-record-cancel { color:#f87171; }
        .ki-attach-menu,.ki-emoji-menu { position:absolute; z-index:20; left:14px; bottom:calc(100% - 3px); width:190px; padding:7px; border:1px solid #3a3a3a; border-radius:16px; background:#202020; color:#f5f5f5; box-shadow:0 12px 34px #0005; }
        .ki-attach-menu button { display:flex; align-items:center; gap:11px; width:100%; padding:9px 10px; border:0; border-radius:8px; background:transparent; color:inherit; text-align:left; font-size:13px; cursor:pointer; }
        .ki-attach-menu button:hover:not(:disabled) { background:#303030; }
        .ki-attach-menu button:disabled { opacity:.48; cursor:not-allowed; }
        .ki-attach-icon { width:20px; text-align:center; font-size:16px; }
        .ki-emoji-menu { left:54px; display:block; }
        .ki-composer .ki-emoji-menu { width:350px; max-width:calc(100vw - 90px); height:390px; padding:0; }
        .ki-dialog { width:min(92vw,430px); border:1px solid var(--ki-line); border-radius:14px; padding:20px; background:var(--ki-bg); color:var(--ki-text); }
        .ki-dialog::backdrop { background:#02061799; }
        .ki-dialog input,.ki-dialog textarea { width:100%; margin-top:6px; border:1px solid var(--ki-line); border-radius:8px; padding:9px 11px; background:var(--ki-panel); color:var(--ki-text); }
        .ki-dialog label { display:block; margin-top:12px; color:var(--ki-muted); font-size:12px; }
        .ki-dialog button[type=submit] { margin-top:16px; padding:9px 15px; border:0; border-radius:8px; background:var(--ki-accent); color:white; font-weight:650; cursor:pointer; }
        .ki-notice { margin:10px 16px 0; padding:9px 12px; border:1px solid var(--ki-line); border-radius:8px; font-size:13px; }
.ki-scope-tabs { display:flex; gap:16px; padding:0 14px; border-bottom:1px solid var(--ki-line); overflow-x:auto; } .ki-scope-tabs a { padding:10px 0; font-size:13px; color:var(--ki-muted); border-bottom:2px solid transparent; white-space:nowrap; } .ki-scope-tabs a.active { color:var(--ki-accent); border-color:var(--ki-accent); } .ki-scope-tabs span { font-size:11px; padding:2px 5px; border-radius:8px; background:var(--ki-active); }
.ki-head-actions { display:flex; align-items:center; gap:8px; margin-left:auto; }
        .ki-detail-head { min-height:58px; padding:8px 14px; }
        .ki-crm-actions { display:flex; align-items:center; gap:5px; margin-left:auto; flex-wrap:wrap; justify-content:flex-end; }
        .ki-crm-actions form { margin:0; }
        .ki-crm-button,.ki-finish { height:32px; min-width:32px; display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:0 8px; border:1px solid var(--ki-line); border-radius:7px; background:var(--ki-panel); color:var(--ki-text); font-size:12px; font-weight:600; line-height:1; cursor:pointer; white-space:nowrap; transition:background .15s,border-color .15s,color .15s; text-decoration:none; }
        .ki-crm-button:hover,.ki-finish:hover { border-color:var(--ki-accent); background:var(--ki-active); color:var(--ki-accent); }
        .ki-crm-stage { height:32px; width:32px; display:inline-flex; align-items:center; justify-content:center; border:1px solid var(--ki-line); border-radius:7px; background:var(--ki-panel); color:var(--ki-text); text-decoration:none; transition:background .15s,border-color .15s; }
        .ki-crm-stage:hover { border-color:var(--ki-accent); background:var(--ki-active); }
        .ki-crm-actions i { font-size:17px; line-height:1; }
        .ki-crm-button svg,.ki-finish svg { width:15px; height:15px; flex:none; }
        .ki-crm-actions :is(a,button,select):focus-visible { outline:2px solid var(--ki-accent); outline-offset:2px; }
        .ki-assignment { display:flex; align-items:center; gap:7px; padding:0; }
        .ki-assignment label { position:relative; width:32px; height:32px; display:flex; align-items:center; justify-content:center; border:1px solid var(--ki-line); border-radius:7px; background:var(--ki-panel); color:var(--ki-text); cursor:pointer; }
        .ki-assignment label:hover { border-color:var(--ki-accent); background:var(--ki-active); color:var(--ki-accent); }
        .ki-assignment label:focus-within { outline:2px solid var(--ki-accent); outline-offset:2px; }
        .ki-assignment select { position:absolute; inset:0; width:100%; height:100%; opacity:0; cursor:pointer; }
        .ki-assignment select option { background:var(--ki-panel); color:var(--ki-text); }
        @media (max-width:900px) { .ki-detail-head { align-items:flex-start; flex-wrap:wrap; } .ki-crm-actions { width:100%; justify-content:flex-start; margin-left:0; } }
        .ki-crm-dialog { width:min(94vw,440px); border:1px solid var(--ki-line); border-radius:16px; padding:0; background:var(--ki-bg); color:var(--ki-text); box-shadow:0 24px 64px #0007; }
        .ki-crm-dialog::backdrop { background:#020617a8; }
        .ki-crm-dialog-head { display:flex; align-items:flex-start; justify-content:space-between; padding:20px 22px 14px; border-bottom:1px solid var(--ki-line); }
        .ki-crm-dialog h3 { margin:0; font-size:17px; font-weight:700; }
        .ki-crm-dialog p { margin:5px 0 0; font-size:12px; color:var(--ki-muted); }
        .ki-crm-dialog-body { display:grid; gap:14px; padding:20px 22px; }
        .ki-crm-dialog label { display:grid; gap:6px; font-size:12px; font-weight:600; }
        .ki-crm-dialog input { width:100%; border:1px solid var(--ki-line); border-radius:8px; padding:10px 11px; background:var(--ki-panel); color:var(--ki-text); font-size:13px; }
        .ki-crm-dialog-foot { display:flex; align-items:center; gap:8px; padding:0 22px 20px; }
        .ki-crm-save { padding:9px 14px; border:0; border-radius:8px; background:var(--ki-accent); color:white; font-size:12px; font-weight:700; cursor:pointer; }
        .ki-crm-close { border:0; background:transparent; color:var(--ki-muted); cursor:pointer; font-size:20px; line-height:1; }
        .ki-wa-bubble { max-width:min(78%,620px); margin:0 0 12px; padding:12px 14px; border:1px solid var(--ki-line); border-radius:12px; background:var(--ki-panel); overflow-wrap:anywhere; }
        .ki-wa-bubble:has(img), .ki-wa-bubble:has(video), .ki-wa-bubble:has(audio) { width:fit-content; max-width:min(78%,360px); padding:6px; }
        .ki-wa-bubble audio { display:block; width:min(300px,68vw); max-width:100%; height:40px; }
        .ki-audio-player { width:min(300px,68vw); max-width:100%; padding:2px; border-radius:24px; background:#122c40; box-shadow:inset 0 0 0 1px rgba(255,255,255,.12); }
        .ki-audio-player audio { display:block; width:100%; height:40px; border-radius:22px; color-scheme:dark; }
        .ki-wa-bubble img, .ki-wa-bubble video { display:block; width:auto; max-width:100%; border-radius:8px; }
        .ki-wa-bubble.mine { margin-left:auto; border-color:#075985; background:#0c4a6e; color:#f0f9ff; }
        .ki-wa-bubble p { white-space:pre-wrap; margin:0; font-size:14px; }
        .ki-wa-bubble time { display:block; margin-top:7px; text-align:right; font-size:10px; opacity:.68; }
        .ki-message { padding:16px; border:1px solid var(--ki-line); background:var(--ki-panel); border-radius:10px; margin-bottom:12px; overflow-wrap:anywhere; }
        .ki-message p { white-space:pre-wrap; margin:10px 0 0; font-size:14px; }
        .ki-meta,.ki-link { font-size:12px; color:var(--ki-muted); }
        .ki-link { color:var(--ki-accent); }
        .ki-folders { position:relative; }
        .ki-folders summary { list-style:none; }
        .ki-folders summary::-webkit-details-marker { display:none; }
        .ki-menu { position:absolute; right:0; top:35px; z-index:5; min-width:145px; background:var(--ki-bg); border:1px solid var(--ki-line); border-radius:8px; padding:5px; box-shadow:0 8px 20px #0002; }
        .ki-menu a { display:block; padding:8px; font-size:13px; color:var(--ki-text); border-radius:5px; }
        .ki-menu a:hover { background:var(--ki-active); }
        .ki-pages { margin-top:auto; padding:12px 16px; font-size:12px; display:flex; justify-content:space-between; }
        .ki-channel-link { display:inline-flex; align-items:center; gap:6px; border:1px solid var(--ki-line); background:var(--ki-panel); color:var(--ki-accent); border-radius:8px; padding:7px 10px; font-size:12px; font-weight:600; text-decoration:none; white-space:nowrap; }
        .ki-channel-link:hover { background:var(--ki-active); }
        .ki-mobile-back { display:none; }
        @media(max-width:760px) { .kr-inbox { margin:0; border-radius:10px; } .ki-grid { height:calc(100dvh - 92px); min-height:0; grid-template-columns:minmax(0,1fr); grid-template-rows:minmax(0,1fr); } .kr-inbox.has-selection .ki-side,.kr-inbox:not(.has-selection) .ki-main { display:none; } .ki-side { border-right:0; } .ki-mobile-back { display:flex; align-items:center; gap:8px; min-height:42px; padding:0 12px; border-bottom:1px solid var(--ki-line); color:var(--ki-accent); font-size:13px; font-weight:600; } .ki-mobile-back svg { width:18px; height:18px; } .ki-detail-head { padding:9px 12px; } .ki-body,.ki-wa-body { padding:12px; } .ki-wa-bubble { max-width:88%; } .ki-composer { gap:3px; padding:7px 6px; } .ki-compose-round,.ki-compose-send { width:36px; height:36px; } .ki-head { padding:12px; } .ki-search { padding:9px 12px; } .ki-item { padding:12px; } .ki-crm-actions { width:auto; margin-left:auto; } }
            .ki-item { position:relative; }
        .ki-item strong { padding-inline-end:70px; }
        .ki-conversation-time { position:absolute; inset-inline-end:16px; top:14px; font-size:10px; color:var(--ki-muted); white-space:nowrap; font-variant-numeric:tabular-nums; }
        .ki-item .ki-conversation-preview { display:flex; align-items:center; gap:5px; color:var(--ki-muted); min-width:0; line-height:1.6; }
        .ki-conversation-preview > span:last-of-type { overflow:hidden; text-overflow:ellipsis; }
        .ki-preview-icon { width:15px; height:15px; flex:none; }
        .ki-delivery { flex:none; font-size:13px; letter-spacing:-3px; padding-inline-end:3px; }
        .ki-delivery.is-read { color:var(--ki-accent); }
        .ki-sr-only { position:absolute; width:1px; height:1px; overflow:hidden; clip-path:inset(50%); white-space:nowrap; }
        .ki-wa-bubble { width:fit-content; border-radius:18px 18px 18px 6px; padding:10px 13px; border-color:transparent; box-shadow:0 1px 2px #0000000d; }
        .ki-wa-bubble.mine { border-radius:18px 18px 6px 18px; border-color:transparent; }
        .ki-wa-bubble:has(audio) { padding:8px 10px; max-width:min(85%,340px); }
        .ki-audio-player { width:min(300px,62vw); padding:0; border-radius:22px; background:transparent; box-shadow:none; }
        .ki-audio-player audio { height:42px; color-scheme:light; }
        .dark .ki-audio-player audio { color-scheme:dark; }
        .ki-wa-bubble time { margin-top:5px; opacity:.75; font-size:10px; }
        .ki-wa-bubble { padding:8px 11px; margin-bottom:9px; max-width:min(76%,520px); border-radius:16px 16px 16px 5px; box-shadow:0 1px 2px #0000000a; }
        .ki-wa-bubble.mine { border-radius:16px 16px 5px 16px; }
        .ki-wa-bubble p { font-size:13px; line-height:1.45; }
        .ki-wa-bubble:has(audio) { padding:9px 10px 6px; max-width:min(90%,330px); }
        .ki-wa-bubble:has(img):not(:has(audio)), .ki-wa-bubble:has(video) { padding:5px; border-radius:16px; }
        .ki-wa-bubble img, .ki-wa-bubble video { border-radius:12px; }
        .ki-audio-player { display:flex; align-items:center; gap:9px; width:min(290px,65vw); max-width:100%; background:none; padding:0; box-shadow:none; }
        .ki-audio-player audio[hidden] { display:none !important; }
        .ki-voice-avatar { position:relative; flex:none; display:grid; place-items:center; width:34px; height:34px; border-radius:50%; background:var(--ki-active); color:var(--ki-accent); font-size:13px; font-weight:600; }
        .ki-voice-avatar img { width:34px; height:34px; border-radius:50%; object-fit:cover; }
        .ki-voice-avatar > svg { position:absolute; right:-3px; bottom:-2px; width:13px; height:13px; border-radius:6px; background:var(--ki-panel); }
        .ki-voice-play { display:grid; place-items:center; width:30px; height:30px; min-height:30px !important; flex:none; border:0; border-radius:50%; background:transparent; color:inherit; cursor:pointer; }
        .ki-voice-play svg { width:22px; height:22px; }
        .ki-voice-play:hover { background:#7dd3fc26; }
        .ki-voice-play:focus-visible, [data-voice-speed]:focus-visible { outline:2px solid var(--ki-accent); outline-offset:2px; }
        .ki-voice-track { flex:1; min-width:0; }
        .ki-voice-track input[type=range] { display:block; width:100%; height:18px; min-height:18px !important; padding:0; margin:0; border:0; background:transparent; accent-color:var(--ki-accent); cursor:pointer; }
        .ki-voice-track input[type=range] { appearance:none; -webkit-appearance:none; }
        .ki-voice-track input[type=range]::-webkit-slider-runnable-track { height:4px; border-radius:8px; background:linear-gradient(to right,currentColor var(--voice-progress,0%),#94a3b84d var(--voice-progress,0%)); }
        .ki-voice-track input[type=range]::-webkit-slider-thumb { appearance:none; -webkit-appearance:none; width:10px; height:10px; margin-top:-3px; border:0; border-radius:50%; background:currentColor; }
        .ki-voice-track input[type=range]::-moz-range-track { height:4px; border-radius:8px; background:#94a3b84d; }
        .ki-voice-track input[type=range]::-moz-range-progress { height:4px; border-radius:8px; background:currentColor; }
        .ki-voice-track input[type=range]::-moz-range-thumb { width:10px; height:10px; border:0; border-radius:50%; background:currentColor; }
        .ki-voice-track input[type=range] { color:inherit; }
        .ki-voice-play { background:#94a3b822; }
        .ki-voice-meta { display:flex; align-items:center; justify-content:space-between; gap:5px; font-size:10px; opacity:.85; font-variant-numeric:tabular-nums; }
        .ki-voice-meta button { padding:1px 4px; min-height:20px !important; background:transparent; color:inherit; border:0; border-radius:5px; font-size:10px; cursor:pointer; }
        [data-voice-error] { font-size:9px; }
        .ki-wa-bubble time { margin-top:3px; font-size:9px; }
</style>
@endpush
<x-admin::layouts>
    <x-slot:title>Correio</x-slot>
    
    <section class="kr-inbox {{ $selected ? 'has-selection' : '' }}" @if($channel !== 'email') data-wa-inbox data-latest-row-id="{{ $latestRowId }}" data-latest-incoming-id="{{ $latestIncomingId }}" data-wa-unread-total="{{ $waUnreadTotal }}" data-unread-total="{{ $unreadTotal }}" data-sync-url="{{ route('admin.mail.whatsapp.sync') }}" @endif>
        <div class="ki-grid">
            <aside class="ki-side">
                <div class="ki-head">
                    <h1>Correio @if($unreadTotal > 0)<span class="ki-unread-total" title="{{ $unreadTotal }} mensagem(ns) não visualizada(s)">{{ $unreadTotal > 99 ? '99+' : $unreadTotal }}</span>@endif</h1>
                    <div class="ki-tools">
                        <button class="ki-icon" type="button" title="Ativar ou testar som de novas mensagens" aria-label="Ativar som de novas mensagens" data-sound-toggle>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M4 9v6h4l5 4V5L8 9H4Zm13-1a6 6 0 0 1 0 8m2-11a10 10 0 0 1 0 14"/></svg>
                        </button>
                        <a class="ki-icon {{ $scope === 'archived' ? 'active' : '' }}" title="Atendimentos arquivados ({{ $scopeCounts['archived'] }})" aria-label="Atendimentos arquivados" href="{{ route('admin.mail.index', ['route'=>'inbox', 'scope'=>'archived']) }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 6h7l2 3h9v10H3z"/></svg>
                        </a>
                        @if (bouncer()->hasPermission('mail.compose'))
                            <a class="ki-icon" title="Escrever e-mail" aria-label="Escrever e-mail" href="{{ route('admin.mail.index', ['route'=>'inbox', 'list'=>1, 'compose'=>1]) }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="m4 20 4-1 12-12-4-4L4 15z M13 6l4 4"/></svg>
                            </a>
                        @endif
                    </div>
                </div>
                <form class="ki-search" method="GET" action="{{ route('admin.mail.index', ['route'=>'inbox']) }}">
                    <input name="q" value="{{ $search }}" placeholder="Buscar mensagens" aria-label="Buscar mensagens">
                    <input type="hidden" name="filter" value="{{ $filter }}">
                </form>
                <nav class="ki-scope-tabs" aria-label="Filtrar conversas"><a class="{{ $scope === 'mine' ? 'active' : '' }}" href="{{ route('admin.mail.index', ['route' => 'inbox', 'scope' => 'mine', 'q' => $search]) }}">Minhas <span>{{ $scopeCounts['mine'] }}</span></a><a class="{{ $scope === 'unassigned' ? 'active' : '' }}" href="{{ route('admin.mail.index', ['route' => 'inbox', 'scope' => 'unassigned', 'q' => $search]) }}">Não atribuídas <span>{{ $scopeCounts['unassigned'] }}</span></a><a class="{{ $scope === 'all' ? 'active' : '' }}" href="{{ route('admin.mail.index', ['route' => 'inbox', 'scope' => 'all', 'q' => $search]) }}">Todas <span>{{ $scopeCounts['all'] }}</span></a></nav>
                <div class="ki-list">
                @php($individualItems = $messages->filter(fn ($item) => !($item->type === 'whatsapp' && ($item->is_group ?? false))))
                @php($groupItems = $messages->filter(fn ($item) => $item->type === 'whatsapp' && ($item->is_group ?? false)))
                <div class="ki-section-label">Conversas individuais e e-mails</div>
                @forelse ($individualItems as $message)
                    <a class="ki-item {{ $selected?->key === $message->key ? 'selected' : '' }}" href="{{ route('admin.mail.index', ['route'=>'inbox','selected'=>$message->key,'filter'=>$filter,'scope'=>$scope,'q'=>$search]) }}">
                        @include('admin::mail.partials.conversation-time', ['message' => $message])
                        @if($message->type === 'whatsapp')<div class="ki-wa-row">@if($message->picture_url)<img class="ki-wa-avatar" src="{{ $message->picture_url }}" alt="Foto de {{ $message->name }}">@else<span class="ki-wa-avatar">{{ mb_substr($message->name ?: 'W',0,1) }}</span>@endif<div class="min-w-0"><strong>{{ $message->name ?: 'Contato' }}</strong><p><svg class="ki-wa-logo" viewBox="0 0 24 24" aria-label="WhatsApp" role="img"><circle cx="12" cy="12" r="11" fill="#25D366"/><path d="M6.5 18l1-3A7 7 0 1 1 10 18l-3.5 0Z" fill="none" stroke="white" stroke-width="1.4" stroke-linejoin="round"/><path d="M9 8.5c.3 2.5 2 4.3 4.6 5.3l1.2-1.2 1.4.8c-.3 1.4-1.5 2.1-2.5 1.9-3.4-.8-5.4-3-6-5.7-.2-1 .4-2 1.7-2.2l.9 1.5L9 8.5Z" fill="white"/></svg>{{ $message->instance_name }}</p>@include('admin::mail.partials.conversation-preview', ['message' => $message])</div>@if($message->unread_count > 0)<span class="ki-unread-badge" aria-label="{{ $message->unread_count }} mensagem(ns) não visualizada(s)">{{ $message->unread_count > 99 ? '99+' : $message->unread_count }}</span>@endif</div>@else
                            <strong>{{ $message->name ?: 'Contato' }} <span class="ki-count">E-mail</span>@if(!$message->is_read)<span style="color:var(--ki-accent)"> ●</span>@endif</strong>
                            <p>{{ $message->subject ?: '(Sem assunto)' }}</p>
                            <p>{{ \Illuminate\Support\Str::limit($message->preview ?? '', 85) }}</p>
                        @endif
                    </a>
                @empty
                    <div class="ki-empty"><span>Nenhuma mensagem nesta lista.</span></div>
                @endforelse
                @if($groupItems->isNotEmpty())<div class="ki-section-label">Grupos WhatsApp · {{ $groupTotal }}</div>@endif
                @foreach($groupItems as $message)
                    <a class="ki-item {{ $selected?->key === $message->key ? 'selected' : '' }}" href="{{ route('admin.mail.index', ['route'=>'inbox','selected'=>$message->key,'filter'=>$filter,'scope'=>$scope,'q'=>$search]) }}">
                        @include('admin::mail.partials.conversation-time', ['message' => $message])<div class="ki-wa-row">@if($message->picture_url)<img class="ki-wa-avatar" src="{{ $message->picture_url }}" alt="">@else<span class="ki-wa-avatar">{{ mb_substr($message->name ?: 'G',0,1) }}</span>@endif<div class="min-w-0"><strong>{{ $message->name ?: 'Grupo WhatsApp' }} <span class="ki-count">Grupo</span></strong><p>{{ count($message->participants ?? []) }} participantes · {{ $message->instance_name }}</p>@include('admin::mail.partials.conversation-preview', ['message' => $message])</div>@if($message->unread_count > 0)<span class="ki-unread-badge" aria-label="{{ $message->unread_count }} mensagem(ns) não visualizada(s)">{{ $message->unread_count > 99 ? '99+' : $message->unread_count }}</span>@endif</div>
                    </a>
                @endforeach
                </div>
            </aside>
            <main class="ki-main">
                @if($selected)<a class="ki-mobile-back" href="{{ route('admin.mail.index', ['route'=>'inbox','filter'=>$filter,'scope'=>$scope,'q'=>$search]) }}" aria-label="Voltar às conversas"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>Conversas</a>@endif
                @if(session('error'))<div class="ki-notice" role="alert">{{ session('error') }}</div>@endif
                @if($errors->any())<div class="ki-notice" role="alert">{{ $errors->first() }}</div>@endif
                @if($selected && $selected->type === 'whatsapp')
                    <header class="ki-detail-head">
                        <div class="ki-wa-row">@if($selected->picture_url)<img class="ki-wa-avatar" src="{{ $selected->picture_url }}" alt="Foto do perfil">@else<span class="ki-wa-avatar">{{ mb_substr($contact?->name ?: $selected->name ?: 'W',0,1) }}</span>@endif<div><h2>{{ $contact?->name ?: $selected->name }}</h2><span class="ki-meta"><svg class="ki-wa-logo" viewBox="0 0 24 24" aria-label="WhatsApp" role="img"><circle cx="12" cy="12" r="11" fill="#25D366"/><path d="M6.5 18l1-3A7 7 0 1 1 10 18l-3.5 0Z" fill="none" stroke="white" stroke-width="1.4" stroke-linejoin="round"/><path d="M9 8.5c.3 2.5 2 4.3 4.6 5.3l1.2-1.2 1.4.8c-.3 1.4-1.5 2.1-2.5 1.9-3.4-.8-5.4-3-6-5.7-.2-1 .4-2 1.7-2.2l.9 1.5L9 8.5Z" fill="white"/></svg>{{ $selected->is_group ? count($selected->participants ?? []).' participantes' : $selected->instance_name }}</span></div></div>

                        <div class="ki-crm-actions">
                            @if($crmLead && !($selected->is_group ?? false))<a class="ki-crm-stage" href="{{ route('admin.leads.view', $crmLead->id) }}" title="CRM · {{ $crmLead->pipeline_name }} · Etapa: {{ $crmLead->stage_name ?: 'Não definida' }}" aria-label="Abrir lead no CRM. Etapa: {{ $crmLead->stage_name ?: 'Não definida' }}"><i class="icon-leads" aria-hidden="true"></i></a>@endif
                            @unless($selected->is_group)<button class="ki-crm-button" type="button" title="{{ $contact ? 'Editar contato do CRM' : 'Criar contato no CRM' }}" aria-label="{{ $contact ? 'Editar contato do CRM' : 'Criar contato no CRM' }}" onclick="document.getElementById('ki-crm-contact').showModal()"><i class="icon-contact" aria-hidden="true"></i></button>
                            @endunless
                            <form class="ki-assignment" method="POST" action="{{ route('admin.mail.whatsapp.assign') }}">@csrf<input type="hidden" name="instance_name" value="{{ $selected->instance_name }}"><input type="hidden" name="remote_jid" value="{{ $selected->remote_jid }}"><label title="Atendente: {{ $assigneeUsers->firstWhere('id', $selected->assigned_user_id)?->name ?: 'não atribuído' }} · clique para atribuir"><i class="icon-user" aria-hidden="true"></i><select name="assigned_user_id" required aria-label="Atribuir atendente. Atual: {{ $assigneeUsers->firstWhere('id', $selected->assigned_user_id)?->name ?: 'não atribuído' }}" onchange="if(this.value)this.form.requestSubmit()"><option value="">Atendente</option>@foreach($assigneeUsers as $user)<option value="{{ $user->id }}" {{ (int) $selected->assigned_user_id === (int) $user->id ? 'selected' : '' }}>{{ $user->name }}</option>@endforeach</select></label></form>
                            @if((int) $selected->assigned_user_id === (int) auth()->id())<form method="POST" action="{{ route($selected->closed_at ? 'admin.mail.whatsapp.reopen' : 'admin.mail.whatsapp.finish') }}">@csrf<input type="hidden" name="instance_name" value="{{ $selected->instance_name }}"><input type="hidden" name="remote_jid" value="{{ $selected->remote_jid }}"><button class="ki-finish" type="submit" title="{{ $selected->closed_at ? 'Reabrir atendimento' : 'Finalizar atendimento e mover para Arquivadas' }}" aria-label="{{ $selected->closed_at ? 'Reabrir atendimento' : 'Finalizar e arquivar atendimento' }}"><i class="icon-folder" aria-hidden="true"></i></button></form>@endif
                        </div>
                    </header>
                    @unless($selected->is_group)
                    <dialog class="ki-crm-dialog" id="ki-crm-contact">
                        <form method="POST" action="{{ route('admin.mail.whatsapp.contact') }}">@csrf
                            <input type="hidden" name="instance_name" value="{{ $selected->instance_name }}"><input type="hidden" name="remote_jid" value="{{ $selected->remote_jid }}">
                            <div class="ki-crm-dialog-head"><div><h3>{{ $contact ? 'Contato do CRM' : 'Novo contato no CRM' }}</h3><p>Edite os dados sem sair da conversa.</p></div><button class="ki-crm-close" type="button" aria-label="Fechar" onclick="this.closest('dialog').close()">×</button></div>
                            <div class="ki-crm-dialog-body"><label>Nome<input name="name" required maxlength="255" value="{{ $contact?->name ?: $selected->name }}"></label><label>WhatsApp<input name="phone" type="tel" maxlength="40" value="{{ $contact->contact_numbers[0]['value'] ?? $contactPhone }}"></label><label>E-mail<input name="email" type="email" maxlength="255" value="{{ $contact->emails[0]['value'] ?? '' }}" placeholder="Opcional"></label></div>
                            <div class="ki-crm-dialog-foot"><button class="ki-crm-save" type="submit">Salvar contato</button>@if($contact)<a class="ki-crm-button" href="{{ route('admin.contacts.persons.view', $contact->id) }}" target="_blank" rel="noopener">Abrir ficha completa ↗</a>@endif</div>
                        </form>
                    </dialog>
                    @endunless
                    @if($selected->is_group && !empty($selected->participants))
                        <div class="ki-wa-people" aria-label="Participantes do grupo">
                            @foreach($selected->participants as $participant)
                                <div class="ki-wa-person" title="{{ $participant['name'] }}{{ $participant['is_admin'] ? ' · Admin' : '' }}">@if($participant['picture_url'])<img class="ki-wa-avatar" src="{{ $participant['picture_url'] }}" alt="">@else<span class="ki-wa-avatar">{{ mb_substr($participant['name'] ?: '?',0,1) }}</span>@endif<span class="truncate">{{ $participant['name'] }}{{ $participant['is_admin'] ? ' · Admin' : '' }}</span></div>
                            @endforeach
                        </div>
                    @endif
                    <div class="ki-wa-body" data-wa-inbox data-latest-id="{{ $latestMessageId }}" data-sync-url="{{ route('admin.mail.whatsapp.sync') }}">
                        @forelse($thread as $entry)
                            <article class="ki-wa-bubble {{ $entry->from_me ? 'mine' : '' }}">@if($selected->is_group)<strong class="mb-1 block text-xs opacity-80">{{ $entry->contact_name ?: 'Participante' }}</strong>@endif
                            <?php $mediaPayload = ['message' => \Webkul\Admin\Support\WhatsappMessage::content(json_decode($entry->payload ?: '{}', true) ?: [])]; ?>
                            @if(isset($mediaPayload['message']['imageMessage']))<a href="{{ route('admin.mail.whatsapp.media', $entry->id) }}" target="_blank"><img class="max-h-80 max-w-full rounded-lg object-contain" loading="lazy" src="{{ route('admin.mail.whatsapp.media', $entry->id) }}" alt="Imagem recebida"></a>
                            @elseif(isset($mediaPayload['message']['videoMessage']))<video class="max-h-80 max-w-full rounded-lg" controls preload="metadata" src="{{ route('admin.mail.whatsapp.media', $entry->id) }}"></video>
                            @elseif(isset($mediaPayload['message']['audioMessage']) || str_starts_with((string) $entry->body, 'Áudio:') || $entry->body === 'audioMessage')@include('admin::mail.partials.voice-player')
                            @endif
                            @if($entry->body && !in_array($entry->body, ['imageMessage', 'videoMessage', 'audioMessage']) && !str_starts_with((string) $entry->body, 'Áudio:'))<p>{{ $entry->body }}</p>
                            @endif
                            <time>{{ \Carbon\Carbon::parse($entry->sent_at)->format('d/m/Y H:i') }}{{ $entry->from_me ? ' · Enviada' : '' }}</time></article>
                        @empty<div class="ki-empty"><span>Nenhuma mensagem nesta conversa.</span></div>@endforelse
                    </div>
                    @if((int) $selected->assigned_user_id === (int) auth()->id() && ! $selected->closed_at)
                    <form class="ki-composer" method="POST" enctype="multipart/form-data" action="{{ route('admin.mail.whatsapp.send') }}" data-chat-form>
                        @csrf<input type="hidden" name="idempotency_key" value="{{ (string) \Illuminate\Support\Str::uuid() }}"><input type="hidden" name="instance_name" value="{{ $selected->instance_name }}"><input type="hidden" name="remote_jid" value="{{ $selected->remote_jid }}"><input type="hidden" name="message_type" value="text" data-message-type>
                        <input type="file" name="file" hidden data-file-picker onchange="if(this.files.length)this.form.requestSubmit()">
                        <button class="ki-compose-round" type="button" title="Anexar" aria-label="Anexar" aria-expanded="false" data-attach-toggle onclick="const menu=this.form.querySelector('[data-attach-menu]');this.form.querySelector('[data-emoji-menu]').hidden=true;menu.hidden=!menu.hidden;this.setAttribute('aria-expanded',String(!menu.hidden))">＋</button>
                        <button class="ki-compose-round" type="button" title="Emojis" aria-label="Emojis" onclick="openFullEmojiPicker(this)">☺</button>
                        <textarea name="text" rows="1" maxlength="5000" placeholder="Digite uma mensagem…" aria-label="Mensagem" data-chat-text></textarea>
                        <button class="ki-compose-round" type="button" title="Gravar áudio" aria-label="Gravar áudio" data-record-audio><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="9" y="3" width="6" height="12" rx="3"/><path d="M5 11a7 7 0 0 0 14 0M12 18v3m-4 0h8"/></svg></button>
                        <div class="ki-recording-bar" hidden data-recording-bar><button type="button" class="ki-record-cancel" title="Cancelar áudio" data-record-cancel>▣</button><span data-record-time>0:00</span><span aria-hidden="true">● ▂▃▅▂▄▆▃▂</span><button type="button" title="Pausar gravação" data-record-pause>Ⅱ</button><button type="button" class="ki-record-send" title="Enviar áudio" data-record-send>➤</button></div>
                        <audio class="ki-audio-preview" controls hidden data-audio-preview aria-label="Prévia do áudio gravado"></audio>
                        <button class="ki-compose-cancel" type="button" title="Descartar áudio" aria-label="Descartar áudio" hidden data-cancel-audio>×</button>
                        <button class="ki-compose-send" type="submit" aria-label="Enviar mensagem" title="Enviar" {{ $selected->connection_status !== 'connected' ? 'disabled' : '' }} data-send-text><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m4 12 16-8-5 16-3-6-8-2Z M12 14l8-10"/></svg></button>
                        <div class="ki-attach-menu" hidden data-attach-menu onclick="const button=event.target.closest('[data-choose-file]');if(button){const form=this.closest('form'),picker=form.querySelector('[data-file-picker]');form.querySelector('[data-message-type]').value=button.dataset.chooseFile;picker.accept=button.dataset.accept||'';picker.removeAttribute('capture');picker.value='';this.hidden=true;form.querySelector('[data-attach-toggle]').setAttribute('aria-expanded','false');picker.click()}">
                            <button type="button" data-choose-file="image_video" data-accept="image/*"><span class="ki-attach-icon" style="color:#38bdf8">▣</span>Foto</button>
                            <button type="button" data-choose-file="image_video" data-accept="video/*"><span class="ki-attach-icon" style="color:#a78bfa">▷</span>Vídeo</button>
                            <button type="button" data-choose-file="document" data-accept=".pdf,application/pdf"><span class="ki-attach-icon" style="color:#fb7185">▤</span>PDF</button>
                            <button type="button" data-choose-file="document" data-accept=""><span class="ki-attach-icon" style="color:#fbbf24">▱</span>Arquivo</button>
                        </div>
                        <div class="ki-emoji-menu" hidden data-emoji-menu><span class="ki-emoji-loading">Carregando emojis…</span></div>
                    </form>
                    <dialog class="ki-dialog" id="ki-contact-dialog"><h3 class="text-lg font-semibold">Enviar contato</h3><form method="POST" action="{{ route('admin.mail.whatsapp.send') }}">@csrf<input type="hidden" name="instance_name" value="{{ $selected->instance_name }}"><input type="hidden" name="remote_jid" value="{{ $selected->remote_jid }}"><input type="hidden" name="message_type" value="contact"><label>Nome<input name="contact_name" required maxlength="120"></label><label>Telefone com DDI<input name="contact_phone" required maxlength="30" placeholder="+55 11 99999-9999"></label><button type="submit" {{ $selected->connection_status !== 'connected' ? 'disabled' : '' }}>Enviar contato</button><button type="button" class="ml-2 text-sm text-slate-400" data-close-dialog>Cancelar</button></form></dialog>
                    <dialog class="ki-dialog" id="ki-poll-dialog"><h3 class="text-lg font-semibold">Criar enquete</h3><form method="POST" action="{{ route('admin.mail.whatsapp.send') }}">@csrf<input type="hidden" name="instance_name" value="{{ $selected->instance_name }}"><input type="hidden" name="remote_jid" value="{{ $selected->remote_jid }}"><input type="hidden" name="message_type" value="poll"><label>Pergunta<input name="poll_question" required maxlength="255"></label><label>Opções (uma por linha)<textarea name="poll_options" rows="4" required placeholder="Opção 1&#10;Opção 2"></textarea></label><button type="submit" {{ $selected->connection_status !== 'connected' ? 'disabled' : '' }}>Enviar enquete</button><button type="button" class="ml-2 text-sm text-slate-400" data-close-dialog>Cancelar</button></form></dialog>
                    <dialog class="ki-dialog" id="ki-event-dialog"><h3 class="text-lg font-semibold">Convidar para evento</h3><form method="POST" action="{{ route('admin.mail.whatsapp.send') }}">@csrf<input type="hidden" name="instance_name" value="{{ $selected->instance_name }}"><input type="hidden" name="remote_jid" value="{{ $selected->remote_jid }}"><input type="hidden" name="message_type" value="event"><label>Nome do evento<input name="event_title" required maxlength="160"></label><label>Data e hora<input type="datetime-local" name="event_at" required></label><label>Local (opcional)<input name="event_location" maxlength="255"></label><p class="mt-3 text-xs text-slate-500">O convite será enviado como mensagem no WhatsApp.</p><button type="submit" {{ $selected->connection_status !== 'connected' ? 'disabled' : '' }}>Enviar convite</button><button type="button" class="ml-2 text-sm text-slate-400" data-close-dialog>Cancelar</button></form></dialog>
                    @else
                    <div class="ki-assignment">{{ $selected->closed_at ? 'Atendimento finalizado e arquivado.' : ($selected->assigned_user_id ? 'Conversa atribuída a outro atendente.' : 'Atribua a conversa para responder.') }}</div>
                    @endif
                @elseif($selected && $selected->type === 'email')
                    @php($email = $selected->email)
                    <header class="ki-detail-head">
                        <h2>{{ $email->subject ?: '(Sem assunto)' }}</h2>
                        @if (bouncer()->hasPermission('mail.view'))
                            <a class="ki-link" href="{{ route('admin.mail.view', ['inbox', $email->id]) }}">Abrir detalhes ↗</a>
                        @endif
                    </header>
                    <div class="ki-body">
                        @foreach (collect([$email])->concat($email->emails->sortBy('created_at')) as $entry)
                            <article class="ki-message"><div class="ki-meta">{{ $entry->name ?: 'Contato' }} · {{ $entry->created_at?->format('d/m/Y H:i') }}</div><p>{{ html_entity_decode(strip_tags(preg_replace('/<br\s*\/?>|<\/p>/i', "\n", $entry->reply ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8') }}</p></article>
                        @endforeach
                    </div>
                @else
                    <div class="ki-empty">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M21 11a9 9 0 0 1-9 9H5l1.5-4A9 9 0 1 1 21 11Z"/><path d="M8 11h8"/></svg>
                        <strong>Nenhuma conversa selecionada</strong>
                        <span>As mensagens da caixa de entrada aparecerão aqui.</span>
                    </div>
                @endif
            </main>
        </div>
    </section>
    <script>
    window.openFullEmojiPicker = async button => {
        const menu=button.form.querySelector('[data-emoji-menu]');
        menu.hidden=!menu.hidden; if(menu.hidden || menu.querySelector('emoji-picker'))return;
        try {
            const [{default:Picker},{default:ptBR}]=await Promise.all([import('/vendor/emoji-picker-element/picker.js'),import('/vendor/emoji-picker-element/i18n/pt_BR.js')]);
            const picker=new Picker({locale:'pt-BR',dataSource:'/vendor/emoji-picker-data/pt.json',i18n:ptBR});
            picker.addEventListener('emoji-click',event=>{const field=button.form.querySelector('[data-chat-text]');field.setRangeText(event.detail.unicode,field.selectionStart,field.selectionEnd,'end');field.dispatchEvent(new Event('input',{bubbles:true}));field.focus();menu.hidden=true;});
            menu.replaceChildren(picker);
            if(picker.shadowRoot){const style=document.createElement('style');style.textContent='*{scrollbar-width:none!important}*::-webkit-scrollbar{display:none!important}';picker.shadowRoot.appendChild(style);}
        } catch(error) { menu.textContent='Não foi possível carregar os emojis.'; }
    };
    window.startVoiceRecording = async (event, button) => {
        event.preventDefault(); event.stopImmediatePropagation();
        const form=button.form, bar=form.querySelector('[data-recording-bar]'), time=form.querySelector('[data-record-time]'), pause=form.querySelector('[data-record-pause]');
        const file=form.querySelector('[data-file-picker]'), type=form.querySelector('[data-message-type]'), preview=form.querySelector('[data-audio-preview]'), discard=form.querySelector('[data-cancel-audio]');
        const show=message=>{let n=document.querySelector('.ki-compose-error');if(!n){n=document.createElement('div');n.className='ki-notice ki-compose-error';n.setAttribute('role','alert');form.before(n)}n.textContent=message};
        if(button._voice){button._voice.recorder.stop();return;}
        button.disabled=true; show('Solicitando acesso ao microfone…');
        try {
            if(!navigator.mediaDevices?.getUserMedia || !window.MediaRecorder) throw new Error('O navegador não disponibiliza a gravação. Abra pelo localhost no Chrome.');
            const stream=await navigator.mediaDevices.getUserMedia({audio:true});
            const mime=['audio/webm;codecs=opus','audio/webm','audio/ogg;codecs=opus'].find(t=>MediaRecorder.isTypeSupported(t));
            const recorder=mime?new MediaRecorder(stream,{mimeType:mime}):new MediaRecorder(stream);
            const state={recorder,stream,chunks:[],discard:false,send:false,start:Date.now(),timer:null}; button._voice=state;
            const finish=()=>{clearInterval(state.timer);stream.getTracks().forEach(t=>t.stop());bar.hidden=true;button._voice=null;button.disabled=false;button.title='Gravar áudio';button.setAttribute('aria-label','Gravar áudio');button.innerHTML='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="9" y="3" width="6" height="12" rx="3"/><path d="M5 11a7 7 0 0 0 14 0M12 18v3m-4 0h8"/></svg>';};
            recorder.ondataavailable=e=>{if(e.data?.size)state.chunks.push(e.data)};
            recorder.onstop=()=>{finish();if(state.discard)return;const blob=new Blob(state.chunks,{type:recorder.mimeType||'audio/webm'});if(!blob.size){show('O microfone não captou áudio. Confira o dispositivo selecionado no Chrome.');return;}const transfer=new DataTransfer();transfer.items.add(new File([blob],'mensagem-de-voz.'+(blob.type.includes('ogg')?'ogg':'webm'),{type:blob.type}));file.files=transfer.files;type.value='audio';preview.src=URL.createObjectURL(blob);preview.hidden=false;discard.hidden=false;form.querySelector('[data-send-text]').hidden=false;show('Áudio pronto. Ouça e envie.');if(state.send)form.requestSubmit();};
            bar.querySelector('[data-record-cancel]').onclick=()=>{state.discard=true;recorder.stop();};
            bar.querySelector('[data-record-send]').onclick=()=>{state.send=true;recorder.stop();};
            pause.onclick=()=>{if(recorder.state==='recording'){recorder.pause();pause.textContent='▶';}else if(recorder.state==='paused'){recorder.resume();pause.textContent='Ⅱ';}};
            recorder.start(250);bar.hidden=false;time.textContent='0:00';pause.textContent='Ⅱ';button.title='Parar gravação';button.setAttribute('aria-label','Parar gravação');button.innerHTML='■';
            state.timer=setInterval(()=>{const sec=Math.floor((Date.now()-state.start)/1000);time.textContent=Math.floor(sec/60)+':'+String(sec%60).padStart(2,'0');},500);
            show('Gravando áudio…');
        } catch(error) {button.disabled=false;show(error.name==='NotAllowedError'?'Permita o microfone para localhost no ícone ao lado do endereço.':error.name==='NotFoundError'?'Nenhum microfone encontrado no computador.':error.message||'Não foi possível iniciar a gravação.');}
    };    (() => {
        const inbox=document.querySelector('[data-wa-inbox]');
        const thread=document.querySelector('.ki-wa-body');if(thread)thread.scrollTop=thread.scrollHeight;
        if(inbox){
            const initialTitle=document.title.replace(/^\(\d+\)\s*/, '');
            const initialUnread=Number(inbox.dataset.unreadTotal)||0;
            if(initialUnread)document.title=`(${initialUnread}) ${initialTitle}`;
            let soundContext=null, polling=false;
            const soundButton=document.querySelector('[data-sound-toggle]');
            const setSoundActive=()=>{if(soundContext?.state==='running'&&soundButton){soundButton.classList.add('active');soundButton.title='Testar som de novas mensagens';soundButton.setAttribute('aria-label','Testar som de novas mensagens');}};
            document.addEventListener('pointerdown',()=>{try{soundContext ??= new (window.AudioContext||window.webkitAudioContext)();soundContext.resume().then(setSoundActive).catch(()=>{});}catch(e){}},{once:true});
            const playNewMessageSound=async()=>{try{
                soundContext ??= new (window.AudioContext||window.webkitAudioContext)();
                await soundContext.resume();
                if(soundContext.state==='running'){
                    const start=soundContext.currentTime;
                    [0,0.14].forEach((delay,index)=>{
                        const oscillator=soundContext.createOscillator(),gain=soundContext.createGain();
                        oscillator.type='sine';oscillator.frequency.value=index?880:660;
                        gain.gain.setValueAtTime(0.0001,start+delay);
                        gain.gain.exponentialRampToValueAtTime(0.22,start+delay+0.015);
                        gain.gain.exponentialRampToValueAtTime(0.0001,start+delay+0.12);
                        oscillator.connect(gain);gain.connect(soundContext.destination);
                        oscillator.start(start+delay);oscillator.stop(start+delay+0.13);
                    });
                    await new Promise(resolve=>setTimeout(resolve,350));
                }
            }catch(e){}};
            soundButton?.addEventListener('click',async()=>{try{soundContext ??= new (window.AudioContext||window.webkitAudioContext)();await soundContext.resume();setSoundActive();playNewMessageSound();}catch(e){}});
            setInterval(async()=>{
                if(polling)return;polling=true;
                try{
                    const r=await fetch(inbox.dataset.syncUrl,{headers:{Accept:'application/json'}});if(!r.ok)return;
                    const d=await r.json();
                    if(Number(d.latest_incoming_id)>Number(inbox.dataset.latestIncomingId))await playNewMessageSound();
                    if(Number(d.latest_row_id)!==Number(inbox.dataset.latestRowId)||Number(d.unread_total)!==Number(inbox.dataset.waUnreadTotal)){
                        const isListening=Array.from(document.querySelectorAll('.ki-audio-player audio')).some(audio=>!audio.paused&&!audio.ended);
                        if(!isListening)location.reload();
                    }
                }catch(e){}finally{polling=false;}
            },12000);
        }
        document.querySelectorAll('[data-chat-form]').forEach(form=>{
            let submitting=false;
            form.addEventListener('submit',event=>{if(submitting){event.preventDefault();return;}submitting=true;form.querySelectorAll('button[type="submit"]').forEach(button=>button.disabled=true);});
            const text=form.querySelector('[data-chat-text]'), type=form.querySelector('[data-message-type]'), file=form.querySelector('[data-file-picker]'), menu=form.querySelector('[data-attach-menu]'), emojiMenu=form.querySelector('[data-emoji-menu]'), send=form.querySelector('[data-send-text]'), record=form.querySelector('[data-record-audio]'), audioPreview=form.querySelector('[data-audio-preview]'), cancelAudio=form.querySelector('[data-cancel-audio]');
            const recordingBar=form.querySelector('[data-recording-bar]'), recordingTime=form.querySelector('[data-record-time]'), recordingPause=form.querySelector('[data-record-pause]');
            let discardRecording=false, sendRecording=false;
            let recorder=null,stream=null,chunks=[],recordingStartedAt=0,recordingTimer=null,recordingPending=false,cancelPending=false,audioPreviewUrl=null;
            const closeMenus=()=>{menu.hidden=true;emojiMenu.hidden=true};
            const notice=message=>{let n=document.querySelector('.ki-compose-error');if(!n){n=document.createElement('div');n.className='ki-notice ki-compose-error';n.setAttribute('role','alert');form.before(n)}n.textContent=message};

            document.addEventListener('click',event=>{if(!form.contains(event.target))closeMenus()});

            const syncComposerControls=()=>{const hasText=text.value.trim().length>0,hasAudio=!!file.files?.length,isRecording=recordingPending||recorder?.state==='recording';send.hidden=!(hasText||hasAudio);record.hidden=(hasText||hasAudio)&&!isRecording;audioPreview.hidden=!hasAudio;cancelAudio.hidden=!hasAudio;};
            syncComposerControls();
            text.addEventListener('input',()=>{syncComposerControls();type.value='text';if(text.value.trim())file.value=''});
            document.querySelectorAll('[data-close-dialog]').forEach(button=>button.addEventListener('click',()=>button.closest('dialog').close()));
            const resetRecorder=()=>{clearInterval(recordingTimer);recordingTimer=null;stream?.getTracks().forEach(track=>track.stop());stream=null;recorder=null;recordingPending=false;cancelPending=false;recordingBar.hidden=true;record.disabled=false;record.title='Gravar áudio';record.setAttribute('aria-label','Gravar áudio');record.innerHTML='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="9" y="3" width="6" height="12" rx="3"/><path d="M5 11a7 7 0 0 0 14 0M12 18v3m-4 0h8"/></svg>';syncComposerControls();};
            form.querySelector('[data-record-cancel]').addEventListener('click',()=>{discardRecording=true;sendRecording=false;if(recordingPending){cancelPending=true;recordingBar.hidden=true;return;}if(recorder?.state==='recording'||recorder?.state==='paused')recorder.stop();else resetRecorder();});
            recordingPause.addEventListener('click',()=>{if(recorder?.state==='recording'){recorder.pause();recordingPause.textContent='▶';recordingPause.title='Continuar gravação';}else if(recorder?.state==='paused'){recorder.resume();recordingPause.textContent='Ⅱ';recordingPause.title='Pausar gravação';}});
            form.querySelector('[data-record-send]').addEventListener('click',()=>{sendRecording=true;discardRecording=false;if(recorder?.state==='recording'||recorder?.state==='paused')recorder.stop();});
            const stopRecorder=()=>{if(recorder?.state==='recording'){record.disabled=true;record.title='Finalizando gravação…';recorder.stop();}};
            record.addEventListener('click',async()=>{
                if(recordingPending){cancelPending=true;record.disabled=true;record.textContent='…';record.title='Cancelando solicitação do microfone…';return;}
                if(recorder?.state==='recording'){stopRecorder();return;}
                if(record.disabled)return;
                recordingPending=true;cancelPending=false;record.disabled=false;record.textContent='…';notice('Aguardando permissão para usar o microfone…');record.title='Aguardando permissão do microfone… clique novamente para cancelar';record.setAttribute('aria-label','Aguardando permissão do microfone');syncComposerControls();
                try{
                    if(!window.isSecureContext)throw new Error('O microfone precisa de uma conexão segura. Abra o sistema em localhost ou HTTPS.');
                    if(!navigator.mediaDevices?.getUserMedia||!window.MediaRecorder)throw new Error('Este navegador não oferece gravação de áudio. Atualize o Chrome e tente novamente.');
                    const requestedStream=await navigator.mediaDevices.getUserMedia({audio:{echoCancellation:true,noiseSuppression:true,autoGainControl:true}});
                    if(cancelPending){requestedStream.getTracks().forEach(track=>track.stop());resetRecorder();return;}
                    stream=requestedStream;recordingPending=false;
                    chunks=[];
                    const preferred=['audio/ogg;codecs=opus','audio/webm;codecs=opus','audio/webm'];
                    const mimeType=preferred.find(type=>MediaRecorder.isTypeSupported(type));
                    recorder=mimeType?new MediaRecorder(stream,{mimeType}):new MediaRecorder(stream);
                    recorder.ondataavailable=event=>{if(event.data?.size)chunks.push(event.data)};
                    recorder.onerror=()=>{notice('A gravação foi interrompida pelo navegador. Tente novamente.');resetRecorder();};
                    recorder.onstop=()=>{
                        if(discardRecording){discardRecording=false;resetRecorder();return;}
                        const actualType=recorder?.mimeType||chunks[0]?.type||'audio/webm';
                        const blob=new Blob(chunks,{type:actualType});
                        if(!blob.size){notice('Nenhum áudio foi capturado. Confira o microfone e tente de novo.');resetRecorder();return;}
                        const ext=actualType.includes('ogg')?'ogg':'webm';
                        const transfer=new DataTransfer();
                        transfer.items.add(new File([blob],'mensagem-de-voz.'+ext,{type:actualType}));
                        file.files=transfer.files;type.value='audio';text.value='';
                        resetRecorder();
                        file.files=transfer.files;
                        if(audioPreviewUrl)URL.revokeObjectURL(audioPreviewUrl);
                        audioPreviewUrl=URL.createObjectURL(blob);audioPreview.src=audioPreviewUrl;
                        syncComposerControls();notice('Áudio gravado. Ouça a prévia e toque em enviar.');
                        if(sendRecording){sendRecording=false;form.requestSubmit();}
                    };
                    recorder.start(250);
                    recordingStartedAt=Date.now();
                    recordingBar.hidden=false;recordingTime.textContent='0:00';recordingPause.textContent='Ⅱ';
                    record.disabled=false;record.title='Parar gravação';record.setAttribute('aria-label','Parar gravação');syncComposerControls();
                    record.innerHTML='<span class="ki-recording-indicator" aria-hidden="true">■</span>';
                    recordingTimer=setInterval(()=>{if(recorder?.state==='recording'){const seconds=Math.floor((Date.now()-recordingStartedAt)/1000);recordingTime.textContent=`${Math.floor(seconds/60)}:${String(seconds%60).padStart(2,'0')}`;}},500);
                }catch(error){
                    resetRecorder();
                    const message=error?.name==='NotAllowedError'||error?.name==='PermissionDeniedError'?'Permita o acesso ao microfone para este site pelo ícone ao lado do endereço e tente novamente.':error?.name==='NotFoundError'?'Nenhum microfone foi encontrado. Conecte ou habilite um microfone e tente novamente.':error?.message||'Não foi possível iniciar a gravação.';
                    notice(message);
                }
            });
            cancelAudio.addEventListener('click',()=>{file.value='';type.value='text';audioPreview.removeAttribute('src');if(audioPreviewUrl)URL.revokeObjectURL(audioPreviewUrl);audioPreviewUrl=null;notice('Áudio descartado.');syncComposerControls();});
        });
    })();
    </script>
<script src="{{ url('assets/kattus-voice-player.js') }}?v={{ filemtime(public_path('assets/kattus-voice-player.js')) }}" defer></script>
</x-admin::layouts>
