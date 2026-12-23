const motionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');

function initMascotMessages(mascot) {
    const speech = mascot.querySelector('[data-magic-speech]');
    if (!speech) return;

    const messages = JSON.parse(speech.dataset.messages);
    let index = 0;
    let showTimer;
    let hideTimer;

    function pause() {
        window.clearTimeout(showTimer);
        window.clearTimeout(hideTimer);
        speech.classList.remove('is-visible');
    }

    function show() {
        pause();
        if (document.hidden) return;
        if (mascot.classList.contains('magic-intro')) {
            showTimer = window.setTimeout(show, 500);
            return;
        }
        speech.textContent = messages[index];
        index = (index + 1) % messages.length;
        speech.classList.add('is-visible');
        hideTimer = window.setTimeout(() => speech.classList.remove('is-visible'), 5000);
        showTimer = window.setTimeout(show, 25000);
    }

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) pause();
        else showTimer = window.setTimeout(show, 1000);
    });
    window.addEventListener('pagehide', pause);
    window.addEventListener('pageshow', event => {
        if (event.persisted) show();
    });
    showTimer = window.setTimeout(show, 6000);
}

function initMascot() {
    const mascot = document.querySelector('[data-magic-assistant]');
    if (!mascot) return;
    if (!document.querySelector('[data-gift-assistant]')) initMascotMessages(mascot);
    if (motionPreference.matches) return;

    const character = mascot.querySelector('[data-magic-character]');
    const clearestFrame = character.src;
    const animatedFrame = character.dataset.animatedSrc;
    const launcher = mascot.querySelector('.magic-mascot');

    const stop = () => {
        mascot.classList.remove('magic-intro');
        character.src = clearestFrame;
    };
    const wave = () => {
        if (!motionPreference.matches) character.src = animatedFrame;
    };

    launcher.addEventListener('pointerenter', wave);
    launcher.addEventListener('pointerleave', () => {
        if (!mascot.classList.contains('magic-intro')) character.src = clearestFrame;
    });
    launcher.addEventListener('focus', wave);
    launcher.addEventListener('blur', () => {
        if (!mascot.classList.contains('magic-intro')) character.src = clearestFrame;
    });
    motionPreference.addEventListener('change', event => {
        if (event.matches) stop();
    });

    try {
        const key = 'togift-premium-intro';
        if (sessionStorage.getItem(key)) return;
        const animation = new Image();
        animation.src = animatedFrame;
        const assets = [animation, mascot.querySelector('[data-magic-sleigh]'), mascot.querySelector('[data-magic-parcel]')];
        Promise.all(assets.map(asset => asset.decode())).then(() => {
            if (motionPreference.matches) return;
            sessionStorage.setItem(key, '1');
            wave();
            mascot.classList.add('magic-intro');
            window.setTimeout(stop, 5600);
        }).catch(() => { /* Leave the static launcher visible if an asset cannot load. */ });
    } catch {
        // Browsers that block session storage still receive an accessible static launcher.
    }
}

function scrollToLatest(transcript) {
    transcript.scrollTop = transcript.scrollHeight;
}

function typeReply(assistant, transcript) {
    const reply = assistant.querySelector('[data-assistant-type]');
    if (!reply || motionPreference.matches) return;

    const text = Array.from(reply.textContent);
    const recommendations = reply.parentElement.querySelector('[data-assistant-recommendations]');
    reply.textContent = '';
    if (recommendations) recommendations.hidden = true;

    let index = 0;
    const batch = Math.max(3, Math.ceil(text.length / 140));
    const timer = window.setInterval(() => {
        // Do not force the user back down if they have scrolled up to read an earlier turn.
        const nearBottom = transcript.scrollHeight - transcript.scrollTop - transcript.clientHeight < 100;
        index = Math.min(text.length, index + batch);
        reply.textContent = text.slice(0, index).join('');
        if (index === text.length || motionPreference.matches) {
            window.clearInterval(timer);
            reply.textContent = text.join('');
            if (recommendations) recommendations.hidden = false;
            const announcement = assistant.querySelector('[data-assistant-announcement]');
            announcement.textContent = announcement.dataset.ready;
        }
        if (nearBottom) scrollToLatest(transcript);
    }, 20);
}

function initLiveCamera(form, image, fallback, refreshImage) {
    const open = form.querySelector('[data-gift-camera-open]');
    const panel = form.querySelector('[data-camera-panel]');
    const video = panel.querySelector('[data-camera-video]');
    const capture = panel.querySelector('[data-camera-capture]');
    const status = panel.querySelector('[data-camera-status]');
    let stream;
    let generation = 0;
    let facingMode = 'environment';

    function stop() {
        generation++;
        stream?.getTracks().forEach(track => track.stop());
        stream = undefined;
        video.srcObject = null;
        capture.disabled = true;
    }
    function close() {
        stop();
        panel.hidden = true;
    }
    async function start() {
        stop();
        const request = generation;
        panel.hidden = false;
        status.textContent = '';
        try {
            const next = await navigator.mediaDevices.getUserMedia({ audio: false, video: { facingMode: { ideal: facingMode }, width: { ideal: 1280 }, height: { ideal: 720 } } });
            if (request !== generation) {
                next.getTracks().forEach(track => track.stop());
                return;
            }
            stream = next;
            video.srcObject = stream;
            await video.play();
            if (request === generation) capture.disabled = false;
        } catch {
            if (request !== generation) return;
            stop();
            status.textContent = panel.dataset.error;
        }
    }
    open.addEventListener('click', () => {
        if (!navigator.mediaDevices?.getUserMedia || typeof DataTransfer === 'undefined') {
            fallback.click();
            return;
        }
        if (panel.hidden) start();
        else close();
    });
    panel.querySelector('[data-camera-close]').addEventListener('click', close);
    panel.querySelector('[data-camera-switch]').addEventListener('click', () => {
        facingMode = facingMode === 'environment' ? 'user' : 'environment';
        start();
    });
    capture.addEventListener('click', () => {
        if (!video.videoWidth || !video.videoHeight) return;
        const request = generation;
        const canvas = document.createElement('canvas');
        const scale = Math.min(1, 1280 / Math.max(video.videoWidth, video.videoHeight));
        canvas.width = Math.max(1, Math.round(video.videoWidth * scale));
        canvas.height = Math.max(1, Math.round(video.videoHeight * scale));
        canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
        capture.disabled = true;
        canvas.toBlob(blob => {
            if (request !== generation) return;
            try {
                if (!blob || blob.size > 5 * 1024 * 1024) throw new Error('Invalid capture');
                const transfer = new DataTransfer();
                transfer.items.add(new File([blob], 'camera.jpg', { type: 'image/jpeg' }));
                image.files = transfer.files;
                refreshImage();
                close();
            } catch {
                status.textContent = panel.dataset.error;
                capture.disabled = false;
            }
        }, 'image/jpeg', 0.85);
    });
    image.addEventListener('change', close);
    form.addEventListener('submit', close);
    window.addEventListener('pagehide', close);
    document.addEventListener('visibilitychange', () => { if (document.hidden) close(); });
}

export function initGiftAssistant() {
    initMascot();

    const assistant = document.querySelector('[data-gift-assistant]');
    if (!assistant) return;

    const history = assistant.querySelector('[data-assistant-history]');
    const mobile = window.matchMedia('(max-width: 767.98px)');
    const adaptHistory = () => { history.open = !mobile.matches; };
    adaptHistory();
    mobile.addEventListener('change', adaptHistory);

    const transcript = assistant.querySelector('[data-assistant-transcript]');
    const form = assistant.querySelector('[data-assistant-form]');
    const input = form.querySelector('[name="message"]');
    const button = form.querySelector('[data-assistant-submit]');
    const loading = form.querySelector('[data-assistant-loading]');
    const image = form.querySelector('[data-gift-image]');
    const camera = form.querySelector('[data-gift-camera]');
    const preview = form.querySelector('[data-gift-preview]');
    const remove = form.querySelector('[data-gift-remove]');
    let previewUrl;
    function refreshImage() {
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        const file = image.files[0];
        preview.hidden = remove.hidden = !file;
        if (file) {
            previewUrl = URL.createObjectURL(file);
            preview.src = previewUrl;
        } else preview.removeAttribute('src');
    }
    initLiveCamera(form, image, camera, refreshImage);
    image.addEventListener('change', refreshImage);
    camera.addEventListener('change', () => {
        if (camera.files.length) image.files = camera.files;
        camera.value = '';
        refreshImage();
    });
    remove.addEventListener('click', () => { image.value = ''; refreshImage(); });
    const hasContent = () => input.value.trim() || image.files.length;
    const isNewestPage = !new URLSearchParams(location.search).has('page')
        || new URLSearchParams(location.search).get('page') === '1';

    if (isNewestPage) scrollToLatest(transcript);
    typeReply(assistant, transcript);

    function resizeInput() {
        input.style.height = 'auto';
        input.style.height = Math.min(input.scrollHeight, 132) + 'px';
    }

    input.addEventListener('input', resizeInput);
    input.addEventListener('keydown', event => {
        if (event.key !== 'Enter' || event.shiftKey || event.isComposing || mobile.matches || button.disabled) return;
        event.preventDefault();
        if (hasContent()) form.requestSubmit();
    });

    assistant.querySelectorAll('[data-assistant-example]').forEach(example => {
        example.addEventListener('click', () => {
            input.value = example.querySelector('span').textContent.trim();
            resizeInput();
            input.focus();
        });
    });

    form.addEventListener('submit', event => {
        if (!hasContent() || button.disabled) {
            event.preventDefault();
            return;
        }
        button.disabled = true;
        loading.hidden = false;
    });

    window.addEventListener('pageshow', event => {
        if (!event.persisted || input.disabled) return;
        button.disabled = false;
        loading.hidden = true;
    });

    resizeInput();
}
