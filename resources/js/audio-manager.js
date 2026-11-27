/**
 * UTSOB Audio Manager
 * Handles HTML5 Web Audio safely unlocking on first user touch gesture
 * with graceful failure handling for browser autoplay policies.
 */
class UtsobAudioManager {
    constructor(audioUrl) {
        this.audioUrl = audioUrl;
        this.audio = null;
        this.isPlaying = false;
        this.isMuted = false;
        this.unlocked = false;
        this.init();
    }

    init() {
        if (!this.audioUrl) return;
        this.audio = new Audio(this.audioUrl);
        this.audio.loop = true;
        this.audio.preload = 'auto';

        this.audio.addEventListener('play', () => {
            this.isPlaying = true;
            this.notifyState();
        });

        this.audio.addEventListener('pause', () => {
            this.isPlaying = false;
            this.notifyState();
        });

        this.audio.addEventListener('ended', () => {
            this.isPlaying = false;
            this.notifyState();
        });
    }

    unlockAndPlay() {
        if (!this.audio || this.unlocked) return;
        this.unlocked = true;

        this.audio.play().then(() => {
            this.isPlaying = true;
            this.notifyState();
        }).catch(() => {
            // Browser autoplay restrictions caught gracefully
            this.isPlaying = false;
            this.notifyState();
        });
    }

    togglePlay() {
        if (!this.audio) return;
        if (this.isPlaying) {
            this.audio.pause();
            this.isPlaying = false;
        } else {
            this.audio.play().then(() => {
                this.isPlaying = true;
                this.notifyState();
            }).catch(() => {
                this.isPlaying = false;
                this.notifyState();
            });
        }
        this.notifyState();
    }

    toggleMute() {
        if (!this.audio) return;
        this.isMuted = !this.isMuted;
        this.audio.muted = this.isMuted;
        this.notifyState();
    }

    notifyState() {
        window.dispatchEvent(new CustomEvent('utsob:audio-state', {
            detail: {
                isPlaying: this.isPlaying,
                isMuted: this.isMuted,
                unlocked: this.unlocked
            }
        }));
    }
}

window.UtsobAudioManager = UtsobAudioManager;
