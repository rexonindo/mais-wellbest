<div
    wire:ignore
    x-data="(() => {
        let scanner = null;
        let session = 0;

        const loadLibrary = () => new Promise((resolve, reject) => {
            if (window.Html5Qrcode) return resolve();
            const s = document.createElement('script');
            s.src = 'https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js';
            s.onload = resolve;
            s.onerror = () => { s.remove(); reject(new Error('Scanner library failed to load')); };
            document.head.appendChild(s);
        });

        const release = async (instance) => {
            if (! instance) return;
            try { await instance.stop(); } catch (e) {}
            try { instance.clear(); } catch (e) {}
        };

        return {
            open: false,
            field: null,
            error: '',

            async start(field) {
                if (this.open) return;
                const mine = ++session;
                this.field = field;
                this.error = '';
                this.open = true;

                if (! window.isSecureContext) {
                    this.error = 'Camera needs HTTPS (or localhost).';
                    return;
                }

                try {
                    await loadLibrary();
                    await this.$nextTick();
                    await new Promise(r => requestAnimationFrame(r));
                    if (mine !== session) return;

                    const instance = new Html5Qrcode('barcode-reader');
                    await instance.start(
                        { facingMode: 'environment' },
                        {
                            fps: 10,
                            qrbox: (w, h) => ({
                                width: Math.floor(w * 0.85),
                                height: Math.floor(h * 0.6),
                            }),
                        },
                        (text) => { if (mine === session) this.found(text); },
                        () => {}
                    );

                    // Closed while the camera was still starting
                    if (mine !== session) return release(instance);
                    scanner = instance;
                } catch (e) {
                    if (mine === session) this.error = 'Cannot open camera: ' + (e.message || e);
                }
            },

            async found(text) {
                const field = this.field;
                const value = text.trim();
                await this.close();
                if (navigator.vibrate) navigator.vibrate(100);
                // Same as the user filling the field: runs afterStateUpdated
                this.$wire.set('data.' + field, value);
            },

            async close() {
                session++;
                const instance = scanner;
                scanner = null;
                await release(instance);
                this.open = false;
            },

            destroy() {
                this.close();
            },
        };
    })()"
    x-on:open-barcode-scanner.window="start($event.detail.field)"
    x-on:keydown.escape.window="close()"
>
    <div x-show="open" style="display: none;">
        <div style="position: fixed; inset: 0; z-index: 9999; background: rgba(0,0,0,.85); display: flex; align-items: center; justify-content: center; padding: 16px;">
            <div style="width: 100%; max-width: 480px; background: #fff; color: #111; border-radius: 12px; padding: 16px;">
                <p style="font-weight: 600; margin-bottom: 8px;"
                   x-text="field === 'proc_cd' ? 'Scan Process barcode' : 'Scan Work Order barcode'"></p>

                <div id="barcode-reader" style="width: 100%; min-height: 240px;"></div>

                <p x-show="error" x-text="error" style="color: #dc2626; margin-top: 8px;"></p>

                <button type="button" x-on:click="close()"
                        style="width: 100%; margin-top: 12px; padding: 10px; border-radius: 8px; background: #374151; color: #fff;">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div><?php /**PATH D:\website\mais-wellbest\resources\views/filament/forms/barcode-scanner.blade.php ENDPATH**/ ?>