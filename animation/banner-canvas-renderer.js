// Banner Canvas Renderer - Giống user-view.php nhưng cho banner
(function (animationData) {
    console.log('🎬 Banner Canvas Renderer Loading...');
    console.log('📊 Animation Data:', animationData);
    console.log('📝 Elements count:', animationData.elements.length);

    const canvas = document.getElementById('banner-animation-canvas');
    if (!canvas) {
        console.error('❌ Canvas not found!');
        return;
    }

    const ctx = canvas.getContext('2d');
    let elements = animationData.elements || [];
    let animationDuration = (animationData.duration || 3) * 1000;
    let startTime = null;
    let isPlaying = false;
    let loadedImages = {};
    let canvasBackground = animationData.background || { type: 'color', color: 'transparent' };
    const baseUrl = animationData.baseUrl || '/';

    // Create container for GIF images (overlay on canvas)
    let gifContainer = document.getElementById('banner-gif-container');
    if (!gifContainer) {
        gifContainer = document.createElement('div');
        gifContainer.id = 'banner-gif-container';
        gifContainer.style.position = 'absolute';
        gifContainer.style.top = '0';
        gifContainer.style.left = '0';
        gifContainer.style.width = '100%';
        gifContainer.style.height = '100%';
        gifContainer.style.pointerEvents = 'none';
        gifContainer.style.zIndex = '11'; // Above canvas (z-index: 10)
        canvas.parentElement.appendChild(gifContainer);
    }

    console.log('🔗 Base URL:', baseUrl);

    // Helper: Fix image path
    function fixImagePath(path) {
        if (!path) return path;

        // Don't modify data URLs (base64 images/GIFs)
        if (path.startsWith('data:')) {
            console.log('🔗 Data URL detected, keeping as-is');
            return path;
        }

        if (path.startsWith('http://') || path.startsWith('https://')) return path;

        // Remove leading slash
        if (path.startsWith('/')) {
            path = path.substring(1);
        }

        // Fix animation uploads path
        if (path.startsWith('uploads/')) {
            path = 'animation/' + path;
        }

        // Add base URL
        const fullPath = baseUrl + path;
        console.log('🔗 Fixed path:', path, '→', fullPath);
        return fullPath;
    }

    // Resize canvas to match banner size
    function resizeCanvas() {
        const banner = document.querySelector('.banner');
        if (banner) {
            const rect = banner.getBoundingClientRect();
            canvas.width = rect.width;
            canvas.height = rect.height;
            console.log(`📐 Canvas resized to banner: ${canvas.width}x${canvas.height}`);
            console.log(`📐 Banner rect:`, rect);
        }
    }

    // Wait for images to load before resizing
    window.addEventListener('load', function () {
        setTimeout(resizeCanvas, 100);
    });

    // Initial resize
    resizeCanvas();

    // Resize on window resize
    let resizeTimeout;
    window.addEventListener('resize', function () {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(resizeCanvas, 100);
    });

    // Calculate scale factor từ design size 1488x287 sang banner thực tế
    function getScaleFactor() {
        const designWidth = 1488;
        const designHeight = 287;

        const scaleX = canvas.width / designWidth;
        const scaleY = canvas.height / designHeight;

        // Trả về scale riêng cho X và Y để fill toàn bộ banner
        return { scaleX: scaleX, scaleY: scaleY };
    }

    // Preload images
    async function preloadImages() {
        const imageElements = elements.filter(el => el.type === 'image');
        const promises = imageElements.map(el => {
            return new Promise((resolve, reject) => {
                const img = new Image();
                img.onload = () => {
                    loadedImages[el.id] = img;
                    resolve();
                };
                img.onerror = () => {
                    console.warn(`Failed to load image: ${el.src}`);
                    resolve(); // Continue even if image fails
                };
                img.src = el.src;
            });
        });

        await Promise.all(promises);
        console.log(`✅ Preloaded ${Object.keys(loadedImages).length} images`);
    }

    // Draw background
    function drawBackground() {
        if (canvasBackground.type === 'color') {
            if (canvasBackground.color === 'transparent') {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
            } else {
                ctx.fillStyle = canvasBackground.color;
                ctx.fillRect(0, 0, canvas.width, canvas.height);
            }
        } else if (canvasBackground.type === 'gradient') {
            const grad = canvasBackground.gradient;
            let gradient;

            if (grad.type === 'linear') {
                const angle = (grad.angle || 90) * Math.PI / 180;
                const x1 = canvas.width / 2 - Math.cos(angle) * canvas.width / 2;
                const y1 = canvas.height / 2 - Math.sin(angle) * canvas.height / 2;
                const x2 = canvas.width / 2 + Math.cos(angle) * canvas.width / 2;
                const y2 = canvas.height / 2 + Math.sin(angle) * canvas.height / 2;
                gradient = ctx.createLinearGradient(x1, y1, x2, y2);
            } else if (grad.type === 'radial') {
                gradient = ctx.createRadialGradient(
                    canvas.width / 2, canvas.height / 2, 0,
                    canvas.width / 2, canvas.height / 2, Math.max(canvas.width, canvas.height) / 2
                );
            }

            if (gradient && grad.colors) {
                grad.colors.forEach((color, index) => {
                    gradient.addColorStop(index / (grad.colors.length - 1), color);
                });
                ctx.fillStyle = gradient;
                ctx.fillRect(0, 0, canvas.width, canvas.height);
            }
        } else if (canvasBackground.type === 'image' && canvasBackground.image) {
            const img = new Image();
            img.src = canvasBackground.image;
            if (img.complete) {
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
            }
        }
    }

    // Calculate actual animation duration (when last element finishes)
    function calculateActualDuration() {
        let maxEndTime = 0;

        elements.forEach(element => {
            const anim = element.animation || {};
            const elementStartTime = anim.startTime || 0;
            const duration = anim.duration || 1000;
            const delay = anim.delay || 0;
            const endTime = elementStartTime + delay + duration;

            if (endTime > maxEndTime) {
                maxEndTime = endTime;
            }
        });

        // Nếu không có elements hoặc tất cả endTime = 0, dùng animationDuration mặc định
        return maxEndTime > 0 ? maxEndTime : animationDuration;
    }

    // Start animation
    function startAnimation() {
        isPlaying = true;
        startTime = performance.now();

        // Tính duration thực tế dựa trên elements
        const actualDuration = calculateActualDuration();
        console.log('✅ Animation started');
        console.log(`⏱️ Total duration: ${animationDuration}ms`);
        console.log(`⏱️ Actual duration (last element ends): ${actualDuration}ms`);

        // Cập nhật animationDuration thành actual duration
        animationDuration = actualDuration;

        animate();
    }

    // Animation loop
    function animate(currentTime) {
        if (!isPlaying) return;

        if (!startTime) startTime = currentTime;
        let elapsed = currentTime - startTime;

        // Loop animation - Reset về 0 khi hết duration
        if (elapsed >= animationDuration) {
            startTime = currentTime;
            elapsed = 0;
            console.log('🔄 Animation loop - Restarting from 0');
        }

        // Clear canvas
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        // Draw background
        drawBackground();

        // Clear old GIF elements that are no longer in elements array
        const currentGifIds = elements.filter(el => el.type === 'image' && el.src && el.src.toLowerCase().endsWith('.gif')).map(el => 'gif-' + el.id);
        Array.from(gifContainer.children).forEach(child => {
            if (!currentGifIds.includes(child.id)) {
                child.remove();
            }
        });

        // Draw all elements in reverse order
        [...elements].reverse().forEach(element => {
            drawElement(element, elapsed);
        });

        requestAnimationFrame(animate);
    }

    // Draw element
    function drawElement(element, time) {
        const anim = element.animation || {};
        const elementStartTime = anim.startTime || 0;
        const duration = anim.duration || 1000;
        const delay = anim.delay || 0;

        // Calculate animation progress
        let progress = 0;
        const animTime = time - elementStartTime - delay;

        if (time < elementStartTime + delay) {
            // Element chưa bắt đầu - hiển thị ở vị trí đầu
            progress = 0;
        } else if (animTime >= duration) {
            // Animation đã kết thúc - giữ ở vị trí cuối (fillMode: forwards)
            progress = 1;
        } else {
            // Đang trong quá trình animation
            progress = Math.min(animTime / duration, 1);
            // Apply easing
            progress = applyEasing(progress, anim.easing || 'linear');
        }

        // Get scale factor
        const scaleFactor = getScaleFactor();

        // Calculate current values with scaling
        const x = lerp(anim.startX ?? element.x, anim.endX ?? element.x, progress) * scaleFactor.scaleX;
        const y = lerp(anim.startY ?? element.y, anim.endY ?? element.y, progress) * scaleFactor.scaleY;
        const width = element.width * scaleFactor.scaleX;
        const height = element.height * scaleFactor.scaleY;
        const opacity = lerp(anim.startOpacity ?? 1, anim.endOpacity ?? 1, progress);
        const scale = lerp(anim.startScale ?? 1, anim.endScale ?? 1, progress);
        const rotation = lerp(anim.startRotation ?? 0, anim.endRotation ?? 0, progress);

        // Store scaled dimensions and current animation values for drawing functions
        element._scaledX = x;
        element._scaledY = y;
        element._scaledWidth = width * scale;
        element._scaledHeight = height * scale;
        element._scaleFactor = Math.min(scaleFactor.scaleX, scaleFactor.scaleY);
        element._currentOpacity = opacity;
        element._currentRotation = rotation;
        element._currentScale = scale;

        // Check if it's a GIF - draw directly without canvas transformations
        const isGif = element.type === 'image' && element.src &&
            (element.src.toLowerCase().endsWith('.gif') ||
                element.src.toLowerCase().includes('data:image/gif'));

        if (isGif) {
            console.log('🎬 Drawing GIF:', {
                id: element.id,
                src: element.src.substring(0, 50) + '...',
                isDataUrl: element.src.startsWith('data:')
            });
            drawGifImage(element);
            return; // Skip canvas drawing for GIF
        }

        // Save context
        ctx.save();

        // Apply transformations
        ctx.globalAlpha = opacity;

        // Translate to element position + center for rotation
        const centerX = x + width / 2;
        const centerY = y + height / 2;
        ctx.translate(centerX, centerY);
        ctx.rotate(rotation * Math.PI / 180);
        ctx.scale(scale, scale);
        ctx.translate(-width / 2, -height / 2);

        // Draw based on type
        if (element.type === 'text') {
            drawText(element, time);
        } else if (element.type === 'shape') {
            drawShape(element);
        } else if (element.type === 'image') {
            drawImage(element);
        }

        // Restore context
        ctx.restore();
    }

    // Draw text with effects
    function drawText(element, time) {
        const anim = element.animation || {};
        const textEffect = anim.textEffect || anim.effectType;
        const params = anim.textParams || {};

        // Calculate progress for text effects - Không loop ở đây
        const elementStartTime = anim.startTime || 0;
        const duration = anim.duration || 1000;

        // Calculate progress giống như drawElement
        const animTime = time - elementStartTime;
        let progress = Math.min(Math.max(animTime / duration, 0), 1);

        progress = Math.min(Math.max(progress, 0), 1);

        const scaledFontSize = (element.fontSize || 24) * (element._scaleFactor || 1);
        const fontWeight = element.fontWeight || 'normal';
        const fontStyle = element.fontStyle || 'normal';
        const fontFamily = element.fontFamily || 'Arial';
        ctx.font = `${fontStyle} ${fontWeight} ${scaledFontSize}px ${fontFamily}`;
        ctx.textBaseline = 'top';

        // Background
        if (element.bgColor && element.bgColor !== 'transparent') {
            ctx.fillStyle = element.bgColor;
            ctx.fillRect(0, 0, element._scaledWidth || element.width, element._scaledHeight || element.height);
        }

        // Apply text effects
        if (textEffect === 'typewriter') {
            drawTypewriter(element, progress, params);
        } else if (textEffect === 'wave') {
            drawWave(element, progress, params);
        } else if (textEffect === 'glitch') {
            drawGlitch(element, progress, params);
        } else if (textEffect === 'neon') {
            drawNeon(element, progress, params);
        } else if (textEffect === 'rainbow') {
            drawRainbow(element, progress, params);
        } else {
            // Default text rendering with word wrap
            ctx.fillStyle = element.color || '#000';
            const text = element.content || '';
            const maxWidth = element._scaledWidth || element.width;
            const lineHeight = scaledFontSize * 1.2;

            // Draw text with word wrap
            wrapText(ctx, text, 0, 0, maxWidth, lineHeight);
        }
    }

    // Helper: Wrap text to fit width
    function wrapText(ctx, text, x, y, maxWidth, lineHeight) {
        const words = text.split(' ');
        let line = '';
        let currentY = y;

        for (let i = 0; i < words.length; i++) {
            const testLine = line + words[i] + ' ';
            const metrics = ctx.measureText(testLine);
            const testWidth = metrics.width;

            if (testWidth > maxWidth && i > 0) {
                ctx.fillText(line, x, currentY);
                line = words[i] + ' ';
                currentY += lineHeight;
            } else {
                line = testLine;
            }
        }
        ctx.fillText(line, x, currentY);
    }

    // Helper: Draw text decoration (underline, overline, line-through)
    function drawTextDecoration(element, text, x, y) {
        const decoration = element.textDecoration || 'none';
        if (decoration === 'none') return;

        const textWidth = ctx.measureText(text).width;
        const fontSize = (element.fontSize || 24) * (element._scaleFactor || 1);

        ctx.strokeStyle = element.color || '#000';
        ctx.lineWidth = Math.max(1, fontSize / 20);
        ctx.beginPath();

        if (decoration === 'underline') {
            const underlineY = y + fontSize * 1.1;
            ctx.moveTo(x, underlineY);
            ctx.lineTo(x + textWidth, underlineY);
        } else if (decoration === 'overline') {
            ctx.moveTo(x, y);
            ctx.lineTo(x + textWidth, y);
        } else if (decoration === 'line-through') {
            const middleY = y + fontSize * 0.5;
            ctx.moveTo(x, middleY);
            ctx.lineTo(x + textWidth, middleY);
        }

        ctx.stroke();
    }

    // Text effect: Typewriter
    function drawTypewriter(element, progress, params) {
        const speed = params.speed || 2;
        const showCursor = params.cursor !== false;

        // Tính toán progress dựa trên độ dài text
        // Text dài cần threshold thấp hơn để hiển thị đủ chữ
        const textLength = element.content.length;
        let threshold;

        if (textLength <= 20) {
            threshold = 0.95; // Text ngắn
        } else if (textLength <= 50) {
            threshold = 0.90; // Text trung bình
        } else if (textLength <= 100) {
            threshold = 0.85; // Text dài
        } else {
            threshold = 0.80; // Text rất dài
        }

        // Đảm bảo hiển thị đủ chữ khi progress >= threshold
        const adjustedProgress = progress >= threshold ? 1 : (progress / threshold);
        const charCount = Math.ceil(element.content.length * adjustedProgress);
        const text = element.content.substring(0, charCount);
        const displayText = text + (showCursor && adjustedProgress < 1 ? '|' : '');

        ctx.fillStyle = element.color || '#000';

        // Use word wrap for long text
        const maxWidth = element._scaledWidth || element.width;
        const fontSize = (element.fontSize || 24) * (element._scaleFactor || 1);
        const lineHeight = fontSize * 1.2;
        wrapText(ctx, displayText, 0, 0, maxWidth, lineHeight);
    }

    // Text effect: Wave
    function drawWave(element, progress, params) {
        const amplitude = params.amplitude || 20;
        const frequency = params.frequency || 2;
        const speed = params.speed || 2;

        ctx.fillStyle = element.color || '#000';

        let x = 0;
        for (let i = 0; i < element.content.length; i++) {
            const char = element.content[i];
            const offset = Math.sin(progress * Math.PI * speed + i * frequency * 0.5) * amplitude;
            ctx.fillText(char, x, offset);
            x += ctx.measureText(char).width;
        }
    }

    // Text effect: Glitch
    function drawGlitch(element, progress, params) {
        const intensity = params.intensity || 5;
        const frequency = params.frequency || 0.5;
        const colorShift = params.colorShift !== false;

        ctx.fillStyle = element.color || '#000';

        if (Math.random() > (1 - frequency)) {
            const offsetX = (Math.random() - 0.5) * intensity;
            const offsetY = (Math.random() - 0.5) * intensity;

            if (colorShift) {
                ctx.fillStyle = 'rgba(255, 0, 0, 0.7)';
                ctx.fillText(element.content, offsetX, offsetY);
                ctx.fillStyle = 'rgba(0, 255, 0, 0.7)';
                ctx.fillText(element.content, -offsetX, -offsetY);
            } else {
                ctx.fillText(element.content, offsetX, offsetY);
            }
        } else {
            ctx.fillText(element.content, 0, 0);
        }
    }

    // Text effect: Neon
    function drawNeon(element, progress, params) {
        const glowStrength = params.glowStrength || 20;
        const pulseSpeed = params.pulseSpeed || 1.5;
        const glowColor = params.glowColor || element.color;

        const glow = Math.sin(progress * Math.PI * pulseSpeed * 2) * glowStrength + glowStrength;

        ctx.shadowBlur = glow;
        ctx.shadowColor = glowColor;
        ctx.fillStyle = element.color || '#fff';
        ctx.fillText(element.content, 0, 0);

        ctx.shadowBlur = 0;
    }

    // Text effect: Rainbow
    function drawRainbow(element, progress, params) {
        const speed = params.speed || 3;
        const saturation = params.saturation || 100;
        const brightness = params.brightness || 100;

        let x = 0;
        for (let i = 0; i < element.content.length; i++) {
            const char = element.content[i];
            const hue = ((progress * 360 * speed) + (i * 30)) % 360;
            ctx.fillStyle = `hsl(${hue}, ${saturation}%, ${brightness / 2}%)`;
            ctx.fillText(char, x, 0);
            x += ctx.measureText(char).width;
        }
    }

    // Draw shape with image fill
    function drawShapeWithImage(element, img) {
        const w = element._scaledWidth || element.width || 100;
        const h = element._scaledHeight || element.height || 100;
        const shapeType = element.shapeType || 'rectangle';

        // Create clipping path for shape
        ctx.save();
        ctx.beginPath();

        switch (shapeType) {
            case 'rectangle':
            case 'square':
                const radius = (element.borderRadius || 0) * (element._scaleFactor || 1);
                if (radius > 0) {
                    ctx.moveTo(radius, 0);
                    ctx.lineTo(w - radius, 0);
                    ctx.arcTo(w, 0, w, radius, radius);
                    ctx.lineTo(w, h - radius);
                    ctx.arcTo(w, h, w - radius, h, radius);
                    ctx.lineTo(radius, h);
                    ctx.arcTo(0, h, 0, h - radius, radius);
                    ctx.lineTo(0, radius);
                    ctx.arcTo(0, 0, radius, 0, radius);
                } else {
                    ctx.rect(0, 0, w, h);
                }
                break;

            case 'circle':
            case 'ellipse':
                ctx.ellipse(w / 2, h / 2, w / 2, h / 2, 0, 0, Math.PI * 2);
                break;

            case 'triangle':
                ctx.moveTo(w / 2, 0);
                ctx.lineTo(w, h);
                ctx.lineTo(0, h);
                break;

            case 'star':
                const cx = w / 2;
                const cy = h / 2;
                const outerRadius = Math.min(w, h) / 2;
                const innerRadius = outerRadius * 0.4;
                for (let i = 0; i < 10; i++) {
                    const radius = i % 2 === 0 ? outerRadius : innerRadius;
                    const angle = (i * Math.PI / 5) - Math.PI / 2;
                    const x = cx + radius * Math.cos(angle);
                    const y = cy + radius * Math.sin(angle);
                    if (i === 0) ctx.moveTo(x, y);
                    else ctx.lineTo(x, y);
                }
                break;

            case 'heart':
                ctx.moveTo(w / 2, h * 0.9);
                ctx.bezierCurveTo(w / 2, h * 0.9, w * 0.1, h * 0.5, w * 0.1, h * 0.3);
                ctx.bezierCurveTo(w * 0.1, h * 0.1, w * 0.3, 0, w / 2, h * 0.2);
                ctx.bezierCurveTo(w * 0.7, 0, w * 0.9, h * 0.1, w * 0.9, h * 0.3);
                ctx.bezierCurveTo(w * 0.9, h * 0.5, w / 2, h * 0.9, w / 2, h * 0.9);
                break;

            case 'diamond':
                ctx.moveTo(w / 2, 0);
                ctx.lineTo(w, h / 2);
                ctx.lineTo(w / 2, h);
                ctx.lineTo(0, h / 2);
                break;

            case 'hexagon':
                const hw = w / 2;
                const hh = h / 2;
                ctx.moveTo(hw, 0);
                ctx.lineTo(w, hh / 2);
                ctx.lineTo(w, h - hh / 2);
                ctx.lineTo(hw, h);
                ctx.lineTo(0, h - hh / 2);
                ctx.lineTo(0, hh / 2);
                break;
        }

        ctx.closePath();
        ctx.clip();

        // Draw image inside clipping path
        ctx.drawImage(img, 0, 0, w, h);

        ctx.restore();
    }

    // Draw shape
    function drawShape(element) {
        const w = element._scaledWidth || element.width || 100;
        const h = element._scaledHeight || element.height || 100;
        const shapeType = element.shapeType || 'rectangle';

        // Debug log
        if (element.type === 'shape') {
            console.log('🔷 Drawing shape:', {
                id: element.id,
                shapeType: shapeType,
                hasFillImage: !!element.fillImage,
                fillImage: element.fillImage,
                bgColor: element.bgColor
            });
        }

        // If shape has fill image, draw it with clipping
        if (element.fillImage) {
            console.log('🖼️ Shape has fillImage, loading:', element.fillImage);
            const img = new Image();
            const fixedPath = fixImagePath(element.fillImage);
            console.log('🔗 Fixed image path:', fixedPath);
            img.src = fixedPath;

            img.onload = () => {
                console.log('✅ FillImage loaded successfully:', fixedPath);
                drawShapeWithImage(element, img);
            };

            img.onerror = () => {
                console.error('❌ Failed to load fillImage:', fixedPath);
                // Draw placeholder color on error
                ctx.fillStyle = element.bgColor || '#ccc';
                ctx.fillRect(0, 0, w, h);
            };

            if (img.complete) {
                console.log('✅ FillImage already cached:', fixedPath);
                drawShapeWithImage(element, img);
            } else {
                // Draw placeholder color while loading
                ctx.fillStyle = element.bgColor || '#ccc';
                ctx.fillRect(0, 0, w, h);
            }
            return;
        }

        ctx.fillStyle = element.bgColor || '#ccc';

        switch (shapeType) {
            case 'rectangle':
            case 'square':
                const radius = (element.borderRadius || 0) * (element._scaleFactor || 1);
                if (radius > 0) {
                    ctx.beginPath();
                    ctx.moveTo(radius, 0);
                    ctx.lineTo(w - radius, 0);
                    ctx.arcTo(w, 0, w, radius, radius);
                    ctx.lineTo(w, h - radius);
                    ctx.arcTo(w, h, w - radius, h, radius);
                    ctx.lineTo(radius, h);
                    ctx.arcTo(0, h, 0, h - radius, radius);
                    ctx.lineTo(0, radius);
                    ctx.arcTo(0, 0, radius, 0, radius);
                    ctx.closePath();
                    ctx.fill();
                } else {
                    ctx.fillRect(0, 0, w, h);
                }
                break;

            case 'circle':
            case 'ellipse':
                ctx.beginPath();
                ctx.ellipse(w / 2, h / 2, w / 2, h / 2, 0, 0, Math.PI * 2);
                ctx.fill();
                break;

            case 'triangle':
                ctx.beginPath();
                ctx.moveTo(w / 2, 0);
                ctx.lineTo(w, h);
                ctx.lineTo(0, h);
                ctx.closePath();
                ctx.fill();
                break;

            case 'star':
                const cx = w / 2;
                const cy = h / 2;
                const outerRadius = Math.min(w, h) / 2;
                const innerRadius = outerRadius * 0.4;
                ctx.beginPath();
                for (let i = 0; i < 10; i++) {
                    const radius = i % 2 === 0 ? outerRadius : innerRadius;
                    const angle = (i * Math.PI / 5) - Math.PI / 2;
                    const x = cx + radius * Math.cos(angle);
                    const y = cy + radius * Math.sin(angle);
                    if (i === 0) ctx.moveTo(x, y);
                    else ctx.lineTo(x, y);
                }
                ctx.closePath();
                ctx.fill();
                break;

            case 'heart':
                ctx.beginPath();
                ctx.moveTo(w / 2, h * 0.9);
                ctx.bezierCurveTo(w / 2, h * 0.9, w * 0.1, h * 0.5, w * 0.1, h * 0.3);
                ctx.bezierCurveTo(w * 0.1, h * 0.1, w * 0.3, 0, w / 2, h * 0.2);
                ctx.bezierCurveTo(w * 0.7, 0, w * 0.9, h * 0.1, w * 0.9, h * 0.3);
                ctx.bezierCurveTo(w * 0.9, h * 0.5, w / 2, h * 0.9, w / 2, h * 0.9);
                ctx.closePath();
                ctx.fill();
                break;

            case 'diamond':
                ctx.beginPath();
                ctx.moveTo(w / 2, 0);
                ctx.lineTo(w, h / 2);
                ctx.lineTo(w / 2, h);
                ctx.lineTo(0, h / 2);
                ctx.closePath();
                ctx.fill();
                break;

            case 'hexagon':
                const hw = w / 2;
                const hh = h / 2;
                ctx.beginPath();
                ctx.moveTo(hw, 0);
                ctx.lineTo(w, hh / 2);
                ctx.lineTo(w, h - hh / 2);
                ctx.lineTo(hw, h);
                ctx.lineTo(0, h - hh / 2);
                ctx.lineTo(0, hh / 2);
                ctx.closePath();
                ctx.fill();
                break;
        }
    }

    // Draw image
    function drawImage(element) {
        const img = loadedImages[element.id];
        if (img) {
            const targetW = element._scaledWidth || element.width || img.width;
            const targetH = element._scaledHeight || element.height || img.height;

            // Giữ tỷ lệ khung hình gốc của ảnh
            const imgAspect = img.width / img.height;
            const targetAspect = targetW / targetH;

            let drawW, drawH, offsetX = 0, offsetY = 0;

            if (imgAspect > targetAspect) {
                // Ảnh rộng hơn -> fit theo chiều cao
                drawH = targetH;
                drawW = drawH * imgAspect;
                offsetX = (targetW - drawW) / 2;
            } else {
                // Ảnh cao hơn -> fit theo chiều rộng
                drawW = targetW;
                drawH = drawW / imgAspect;
                offsetY = (targetH - drawH) / 2;
            }

            ctx.drawImage(img, offsetX, offsetY, drawW, drawH);
        }
    }

    // Draw GIF image (using HTML img element for animation)
    function drawGifImage(element) {
        // Check if img element already exists
        let imgElement = document.getElementById('gif-' + element.id);

        if (!imgElement) {
            // Create new img element
            imgElement = document.createElement('img');
            imgElement.id = 'gif-' + element.id;
            const fixedSrc = fixImagePath(element.src);
            imgElement.src = fixedSrc;
            imgElement.style.position = 'absolute';
            imgElement.style.objectFit = 'contain'; // Changed from 'cover' to 'contain' to show full GIF
            imgElement.style.pointerEvents = 'none';
            imgElement.style.zIndex = '11';
            gifContainer.appendChild(imgElement);

            console.log('🎬 Created GIF element:', {
                id: imgElement.id,
                src: fixedSrc,
                originalSrc: element.src
            });

            // Check if GIF loads successfully
            imgElement.onload = () => {
                console.log('✅ GIF loaded successfully:', fixedSrc);
            };

            imgElement.onerror = () => {
                console.error('❌ Failed to load GIF:', fixedSrc);
            };
        }

        // Update position and size based on scaled values
        const x = element._scaledX || element.x || 0;
        const y = element._scaledY || element.y || 0;
        const width = element._scaledWidth || element.width || 100;
        const height = element._scaledHeight || element.height || 100;
        const opacity = element._currentOpacity !== undefined ? element._currentOpacity : (element.opacity || 1);
        const rotation = element._currentRotation !== undefined ? element._currentRotation : (element.rotation || 0);

        imgElement.style.left = x + 'px';
        imgElement.style.top = y + 'px';
        imgElement.style.width = width + 'px';
        imgElement.style.height = height + 'px';
        imgElement.style.opacity = opacity;
        imgElement.style.transform = `rotate(${rotation}deg)`;
        imgElement.style.transformOrigin = 'center center';
    }

    // Helper functions
    function lerp(start, end, t) {
        return start + (end - start) * t;
    }

    function applyEasing(t, easing) {
        switch (easing) {
            case 'ease-in': return t * t;
            case 'ease-out': return t * (2 - t);
            case 'ease-in-out': return t < 0.5 ? 2 * t * t : -1 + (4 - 2 * t) * t;
            default: return t;
        }
    }

    // Initialize
    preloadImages().then(() => {
        startAnimation();
    }).catch(err => {
        console.error('Error preloading images:', err);
        startAnimation(); // Start anyway
    });

})(window.bannerAnimationData);
