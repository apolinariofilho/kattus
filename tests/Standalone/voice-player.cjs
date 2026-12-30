const fs = require('node:fs');
const vm = require('node:vm');
const assert = require('node:assert/strict');
class Element {
    constructor() { this.events = {}; this.attributes = {}; this.style = { setProperty() {} }; this.classList = { toggle() {} }; }
    addEventListener(event, handler) { (this.events[event] ??= []).push(handler); }
    async emit(event) { for (const handler of this.events[event] ?? []) await handler(); }
    setAttribute(key, value) { this.attributes[key] = value; }
}
function fixture() {
    const elements = Object.fromEntries(['audio', 'play', 'symbol', 'seek', 'time', 'speed', 'error'].map(key => [key, new Element()]));
    Object.assign(elements.audio, { paused: true, ended: false, duration: 20, currentTime: 0, playbackRate: 1, async play() { this.paused = false; await this.emit('play'); }, pause() { this.paused = true; this.emit('pause'); }, load() {} });
    const player = new Element();
    player.querySelector = selector => elements[selector === 'audio' ? 'audio' : selector.slice(12, -1)];
    return { player, ...elements };
}
let players = [];
const window = new Element();
let mutate;
vm.runInNewContext(fs.readFileSync('public/assets/kattus-voice-player.js', 'utf8'), {
    document: { readyState: 'loading', body: {}, querySelectorAll(selector) { return selector.endsWith(' audio') ? players.map(p => p.audio) : players.map(p => p.player); } },
    window, MutationObserver: class { constructor(callback) { mutate = callback; } observe() {} },
});
(async () => {
    // Vue replaces the original DOM before load. Only the final players get listeners.
    players = [fixture(), fixture()];
    await window.emit('load');
    const [received, sent] = players;
    await received.play.emit('click');
    assert.equal(received.audio.paused, false);
    assert.equal(received.play.attributes['aria-label'], 'Pausar áudio');
    await sent.play.emit('click');
    assert.equal(sent.audio.paused, false);
    assert.equal(received.audio.paused, true);
    sent.seek.value = 500; await sent.seek.emit('input');
    assert.equal(sent.audio.currentTime, 10);
    await sent.speed.emit('click'); assert.equal(sent.audio.playbackRate, 1.5);
    await sent.play.emit('click'); assert.equal(sent.audio.paused, true);
    mutate(); mutate();
    assert.equal(sent.play.events.click.length, 1);
    const added = fixture(); players.push(added); mutate();
    await added.play.emit('click'); assert.equal(added.audio.paused, false);
    added.audio.play = async () => { throw new Error('unavailable'); };
    added.audio.paused = true; await added.play.emit('click');
    assert.equal(added.error.hidden, false);
    console.log('PASS received/sent play, pause, seek, speed, exclusive playback, Vue mount, replacement nodes, no duplicate listeners, visible error');
})().catch(error => { console.error(error); process.exitCode = 1; });
