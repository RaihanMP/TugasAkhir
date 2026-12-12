(() => {
    const photoInput = document.getElementById('tryonPhotoInput');
    const photoPreview = document.getElementById('tryonPhotoPreview');
    const resultPhoto = document.getElementById('tryonResultPhoto');
    const photoPlaceholder = document.getElementById('photoPlaceholder');
    const resultPlaceholder = document.getElementById('tryonResultPlaceholder');
    const resultOverlay = document.getElementById('tryonHijabOverlay');
    const resultLabel = document.getElementById('tryonResultLabel');
    const resultFrame = document.getElementById('tryonResultFrame');
    const photoMessage = document.getElementById('tryonPhotoMessage');
    const selectedProduct = document.getElementById('tryonSelectedProduct');
    const scale = document.getElementById('tryonScale');
    const scaleOutput = document.getElementById('tryonScaleOutput');
    const positionX = document.getElementById('tryonPositionX');
    const positionXOutput = document.getElementById('tryonPositionXOutput');
    const position = document.getElementById('tryonPosition');
    const positionOutput = document.getElementById('tryonPositionOutput');
    let currentObjectUrl = null;

    const colorToHsl = (hex) => {
        const value = hex.replace('#', '');
        const channels = [0, 2, 4].map((index) => parseInt(value.slice(index, index + 2), 16) / 255);
        const max = Math.max(...channels);
        const min = Math.min(...channels);
        const difference = max - min;
        let hue = 0;
        if (difference) {
            if (max === channels[0]) hue = ((channels[1] - channels[2]) / difference) % 6;
            else if (max === channels[1]) hue = (channels[2] - channels[0]) / difference + 2;
            else hue = (channels[0] - channels[1]) / difference + 4;
            hue *= 60;
            if (hue < 0) hue += 360;
        }
        const lightness = (max + min) / 2;
        const saturation = difference ? difference / (1 - Math.abs(2 * lightness - 1)) : 0;
        return { hue, saturation };
    };

    const chooseProduct = (button) => {
        document.querySelectorAll('.tryon-product-choice').forEach((choice) => {
            const active = choice === button;
            choice.classList.toggle('is-selected', active);
            choice.setAttribute('aria-pressed', String(active));
        });
        const color = button.dataset.color || '#b9967c';
        resultFrame.style.setProperty('--hijab-color', color);
        const target = colorToHsl(color);
        const hueShift = ((target.hue - 344 + 540) % 360) - 180;
        const saturation = Math.max(0.12, Math.min(1.8, target.saturation / 0.3));
        resultOverlay.style.filter = `hue-rotate(${hueShift}deg) saturate(${saturation})`;
        selectedProduct.textContent = `Hijab dipilih: ${button.dataset.name || 'Koleksi YSR'} — ${button.dataset.tone || ''}`;
    };

    document.querySelectorAll('.tryon-product-choice').forEach((button) => {
        button.addEventListener('click', () => chooseProduct(button));
    });
    const initialChoice = document.querySelector('.tryon-product-choice.is-selected') || document.querySelector('.tryon-product-choice');
    if (initialChoice) chooseProduct(initialChoice);

    photoInput?.addEventListener('change', () => {
        const file = photoInput.files?.[0];
        if (!file) return;

        if (!file.type.startsWith('image/')) {
            photoMessage.textContent = 'Pilih file foto berformat JPG, PNG, atau WebP.';
            photoInput.value = '';
            return;
        }
        if (file.size > 10 * 1024 * 1024) {
            photoMessage.textContent = 'Ukuran foto maksimal 10 MB. Pilih foto yang lebih kecil.';
            photoInput.value = '';
            return;
        }

        if (currentObjectUrl) URL.revokeObjectURL(currentObjectUrl);
        currentObjectUrl = URL.createObjectURL(file);
        photoPreview.src = currentObjectUrl;
        resultPhoto.src = currentObjectUrl;
        photoPreview.hidden = false;
        resultPhoto.hidden = false;
        photoPlaceholder.hidden = true;
        resultPlaceholder.hidden = true;
        resultOverlay.hidden = false;
        resultLabel.hidden = false;
        photoMessage.textContent = `${file.name} dipilih. Foto tetap berada di perangkatmu.`;
    });

    scale?.addEventListener('input', () => {
        resultFrame.style.setProperty('--hijab-scale', Number(scale.value) / 100);
        scaleOutput.value = `${scale.value}%`;
    });
    positionX?.addEventListener('input', () => {
        resultFrame.style.setProperty('--hijab-x', `${positionX.value}px`);
        positionXOutput.value = positionX.value;
    });
    position?.addEventListener('input', () => {
        resultFrame.style.setProperty('--hijab-y', `${position.value}px`);
        positionOutput.value = position.value;
    });

    let dragStartX = null;
    let dragPositionX = 0;
    resultOverlay?.addEventListener('pointerdown', (event) => {
        if (resultOverlay.hidden) return;
        dragStartX = event.clientX;
        dragPositionX = Number(positionX.value);
        resultOverlay.setPointerCapture(event.pointerId);
        event.preventDefault();
    });
    resultOverlay?.addEventListener('pointermove', (event) => {
        if (dragStartX === null) return;
        const min = Number(positionX.min);
        const max = Number(positionX.max);
        positionX.value = String(Math.max(min, Math.min(max, dragPositionX + event.clientX - dragStartX)));
        positionX.dispatchEvent(new Event('input', { bubbles: true }));
    });
    const stopDragging = () => { dragStartX = null; };
    resultOverlay?.addEventListener('pointerup', stopDragging);
    resultOverlay?.addEventListener('pointercancel', stopDragging);

    window.addEventListener('pagehide', () => {
        if (currentObjectUrl) URL.revokeObjectURL(currentObjectUrl);
    });
})();
