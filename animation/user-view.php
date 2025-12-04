<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animation Display</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, sans-serif; 
            background: #000;
            overflow: hidden;
        }
        
        #canvas {
            display: block;
            background: #fff;
            width: 800px;
            height: 450px;
            margin: auto;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            box-shadow: 0 0 30px rgba(0,0,0,0.5);
        }
        
        .loading {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #fff;
            font-size: 24px;
            text-align: center;
        }
        
        .error {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #ff4444;
            font-size: 18px;
            text-align: center;
            padding: 20px;
            background: rgba(0,0,0,0.8);
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <canvas id="canvas"></canvas>
    <div class="loading" id="loading">Đang tải animation...</div>
    
    <script>
        const canvas = document.getElementById('canvas');
        const ctx = canvas.getContext('2d');
        const loading = document.getElementById('loading');
        
        // Set canvas size - giống với animation-app.php
        canvas.width = 800;
        canvas.height = 450;
        
        let elements = [];
        let animationDuration = 3000;
        let startTime = null;
        let isPlaying = false;
        let loadedImages = {};
        let canvasBackground = {
            type: 'color',
            color: '#ffffff',
            gradient: { type: 'linear', angle: 90, colors: ['#ffffff', '#000000'] },
            image: null
        };
        
        // Không cần resize vì canvas có kích thước cố định
        
        // Load active animation
        async function loadActiveAnimation() {
            try {
                const response = await fetch('api.php?action=get_active');
                const result = await response.json();
                
                if (result.success && result.data) {
                    elements = result.data.elements;
                    animationDuration = result.data.duration;
                    
                    // Load background if exists
                    if (result.data.background) {
                        canvasBackground = result.data.background;
                    }
                    
                    // Preload images
                    await preloadImages();
                    
                    loading.style.display = 'none';
                    startAnimation();
                } else {
                    showError('Không có animation nào được kích hoạt');
                }
            } catch (error) {
                showError('Lỗi khi tải animation: ' + error.message);
            }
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
                    img.onerror = reject;
                    img.src = el.src;
                });
            });
            
            await Promise.all(promises);
        }
        
        // Show error
        function showError(message) {
            loading.innerHTML = `<div class="error">${message}</div>`;
        }
        
        // Draw background
        function drawBackground() {
            if (canvasBackground.type === 'color') {
                ctx.fillStyle = canvasBackground.color;
                ctx.fillRect(0, 0, canvas.width, canvas.height);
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
                } else {
                    img.onload = () => {
                        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                    };
                }
            }
        }
        
        // Start animation
        function startAnimation() {
            isPlaying = true;
            startTime = performance.now();
            animate();
        }
        
        // Animation loop
        function animate(currentTime) {
            if (!isPlaying) return;
            
            if (!startTime) startTime = currentTime;
            const elapsed = currentTime - startTime;
            
            // Clear canvas
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            
            // Draw background
            drawBackground();
            
            // Draw all elements in reverse order (same as animation editor)
            // First element in array appears on top
            [...elements].reverse().forEach(element => {
                drawElement(element, elapsed);
            });
            
            // Loop animation
            if (elapsed >= animationDuration) {
                startTime = currentTime;
            }
            
            requestAnimationFrame(animate);
        }
        
        // Draw element
        function drawElement(element, time) {
            const anim = element.animation || {};
            const startTime = anim.startTime || 0;
            const duration = anim.duration || 1000;
            const delay = anim.delay || 0;
            
            // Check if animation should start
            if (time < startTime + delay) return;
            
            // Calculate progress
            const animTime = time - startTime - delay;
            let progress = Math.min(animTime / duration, 1);
            
            // Apply easing
            progress = applyEasing(progress, anim.easing || 'linear');
            
            // Handle iterations
            const iterations = anim.iterations || 1;
            if (iterations !== 'infinite' && animTime > duration * iterations) {
                progress = anim.fillMode === 'forwards' ? 1 : 0;
            }
            
            // Calculate current values
            const x = lerp(anim.startX ?? element.x, anim.endX ?? element.x, progress);
            const y = lerp(anim.startY ?? element.y, anim.endY ?? element.y, progress);
            const opacity = lerp(anim.startOpacity ?? 1, anim.endOpacity ?? 1, progress);
            const scale = lerp(anim.startScale ?? 1, anim.endScale ?? 1, progress);
            const rotation = lerp(anim.startRotation ?? 0, anim.endRotation ?? 0, progress);
            
            // Save context
            ctx.save();
            
            // Apply transformations - vẽ từ góc trên-trái giống animation-app
            ctx.globalAlpha = opacity;
            
            // Translate to element position + center for rotation
            const centerX = x + element.width / 2;
            const centerY = y + element.height / 2;
            ctx.translate(centerX, centerY);
            ctx.rotate(rotation * Math.PI / 180);
            ctx.scale(scale, scale);
            ctx.translate(-element.width / 2, -element.height / 2);
            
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
            
            // Calculate progress for text effects
            const startTime = anim.startTime || 0;
            const duration = anim.duration || 1000;
            const animTime = time - startTime;
            const progress = Math.min(Math.max(animTime / duration, 0), 1);
            
            ctx.font = `${element.fontSize || 24}px ${element.fontFamily || 'Arial'}`;
            ctx.textBaseline = 'top';
            
            // Background
            if (element.bgColor && element.bgColor !== 'transparent') {
                ctx.fillStyle = element.bgColor;
                ctx.fillRect(0, 0, element.width, element.height);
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
            } else if (textEffect === 'blur') {
                drawBlur(element, progress, params);
            } else if (textEffect === 'shadow') {
                drawShadow(element, progress, params);
            } else if (textEffect === 'split') {
                drawSplit(element, progress, params);
            } else if (textEffect === 'bounce3d') {
                drawBounce3d(element, progress, params);
            } else if (textEffect === 'rotate3d') {
                drawRotate3d(element, progress, params);
            } else if (textEffect === 'flicker') {
                drawFlicker(element, progress, params);
            } else if (textEffect === 'zoom') {
                drawZoom(element, progress, params);
            } else if (textEffect === 'wiggle') {
                drawWiggle(element, progress, params);
            } else if (textEffect === 'colorShift') {
                drawColorShift(element, progress, params);
            } else if (textEffect === 'float') {
                drawFloat(element, progress, params);
            } else if (textEffect === 'vibrate') {
                drawVibrate(element, progress, params);
            } else if (textEffect === 'glow') {
                drawGlow(element, progress, params);
            } else if (textEffect === 'skew') {
                drawSkew(element, progress, params);
            } else if (textEffect === 'flip3d') {
                drawFlip3d(element, progress, params);
            } else if (textEffect === 'matrix') {
                drawMatrix(element, progress, params);
            } else if (textEffect === 'fire') {
                drawFire(element, progress, params);
            } else if (textEffect === 'electric') {
                drawElectric(element, progress, params);
            } else {
                // Default text rendering
                ctx.fillStyle = element.color || '#000';
                ctx.fillText(element.content || '', 0, 0);
            }
        }
        
        // Typewriter effect
        function drawTypewriter(element, progress, params) {
            const speed = params.speed || 2;
            const showCursor = params.cursor !== false;
            const charCount = Math.floor(element.content.length * progress);
            const text = element.content.substring(0, charCount);
            
            ctx.fillStyle = element.color || '#000';
            ctx.fillText(text + (showCursor && progress < 1 ? '|' : ''), 0, 0);
        }
        
        // Wave effect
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
        
        // Glitch effect
        function drawGlitch(element, progress, params) {
            const intensity = params.intensity || 5;
            const frequency = params.frequency || 0.5;
            const colorShift = params.colorShift !== false;
            
            ctx.fillStyle = element.color || '#000';
            
            if (Math.random() > (1 - frequency)) {
                const offsetX = (Math.random() - 0.5) * intensity;
                const offsetY = (Math.random() - 0.5) * intensity;
                
                if (colorShift) {
                    // Draw with color shift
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
        
        // Neon effect
        function drawNeon(element, progress, params) {
            const glowStrength = params.glowStrength || 20;
            const pulseSpeed = params.pulseSpeed || 1.5;
            const glowColor = params.glowColor || element.color;
            
            const glow = Math.sin(progress * Math.PI * pulseSpeed * 2) * glowStrength + glowStrength;
            
            ctx.shadowBlur = glow;
            ctx.shadowColor = glowColor;
            ctx.fillStyle = element.color || '#fff';
            ctx.fillText(element.content, 0, 0);
            
            // Reset shadow
            ctx.shadowBlur = 0;
        }
        
        // Rainbow effect
        function drawRainbow(element, progress, params) {
            const speed = params.speed || 3;
            const saturation = params.saturation || 100;
            const brightness = params.brightness || 100;
            
            let x = 0;
            for (let i = 0; i < element.content.length; i++) {
                const char = element.content[i];
                const hue = ((progress * 360 * speed) + (i * 30)) % 360;
                ctx.fillStyle = `hsl(${hue}, ${saturation}%, ${brightness/2}%)`;
                ctx.fillText(char, x, 0);
                x += ctx.measureText(char).width;
            }
        }
        
        // Blur effect (Canvas không hỗ trợ blur tốt, dùng shadow thay thế)
        function drawBlur(element, progress, params) {
            const maxBlur = params.maxBlur || 20;
            const fadeIn = params.fadeIn !== false;
            
            const blurAmount = (1 - progress) * maxBlur;
            
            ctx.shadowBlur = blurAmount;
            ctx.shadowColor = element.color || '#000';
            ctx.fillStyle = element.color || '#000';
            
            if (fadeIn) {
                ctx.globalAlpha *= progress;
            }
            
            ctx.fillText(element.content, 0, 0);
            
            // Reset
            ctx.shadowBlur = 0;
        }
        
        // Shadow effect
        function drawShadow(element, progress, params) {
            const shadowSize = Math.sin(progress * Math.PI * 2) * 10;
            ctx.shadowOffsetX = shadowSize;
            ctx.shadowOffsetY = shadowSize;
            ctx.shadowBlur = 10;
            ctx.shadowColor = 'rgba(0,0,0,0.5)';
            ctx.fillStyle = element.color || '#000';
            ctx.fillText(element.content, 0, 0);
            ctx.shadowBlur = 0;
        }
        
        // Split effect
        function drawSplit(element, progress, params) {
            ctx.fillStyle = element.color || '#000';
            let x = 0;
            for (let i = 0; i < element.content.length; i++) {
                const char = element.content[i];
                const charProgress = Math.max(0, Math.min(1, (progress - (i * 0.05)) * 2));
                ctx.globalAlpha *= charProgress;
                ctx.fillText(char, x, 0);
                ctx.globalAlpha /= charProgress || 1;
                x += ctx.measureText(char).width;
            }
        }
        
        // Bounce 3D effect
        function drawBounce3d(element, progress, params) {
            ctx.fillStyle = element.color || '#000';
            let x = 0;
            for (let i = 0; i < element.content.length; i++) {
                const char = element.content[i];
                const bounceY = Math.abs(Math.sin((progress * Math.PI * 3) + (i * 0.3))) * 20;
                ctx.fillText(char, x, -bounceY);
                x += ctx.measureText(char).width;
            }
        }
        
        // Rotate 3D effect
        function drawRotate3d(element, progress, params) {
            ctx.fillStyle = element.color || '#000';
            let x = 0;
            for (let i = 0; i < element.content.length; i++) {
                const char = element.content[i];
                const charProgress = Math.max(0, Math.min(1, (progress - (i * 0.05)) * 2));
                ctx.globalAlpha *= charProgress;
                ctx.fillText(char, x, 0);
                ctx.globalAlpha /= charProgress || 1;
                x += ctx.measureText(char).width;
            }
        }
        
        // Flicker effect
        function drawFlicker(element, progress, params) {
            const flickerOpacity = Math.random() > 0.1 ? 1 : 0.3;
            ctx.globalAlpha *= flickerOpacity;
            ctx.fillStyle = element.color || '#000';
            ctx.fillText(element.content, 0, 0);
        }
        
        // Zoom effect
        function drawZoom(element, progress, params) {
            const zoomScale = 1 + Math.sin(progress * Math.PI * 4) * 0.15;
            ctx.save();
            ctx.scale(zoomScale, zoomScale);
            ctx.fillStyle = element.color || '#000';
            ctx.fillText(element.content, 0, 0);
            ctx.restore();
        }
        
        // Wiggle effect
        function drawWiggle(element, progress, params) {
            ctx.fillStyle = element.color || '#000';
            let x = 0;
            for (let i = 0; i < element.content.length; i++) {
                const char = element.content[i];
                const wiggleX = Math.sin((progress * Math.PI * 4) + (i * 0.5)) * 3;
                const wiggleY = Math.cos((progress * Math.PI * 4) + (i * 0.5)) * 3;
                ctx.fillText(char, x + wiggleX, wiggleY);
                x += ctx.measureText(char).width;
            }
        }
        
        // Color Shift effect
        function drawColorShift(element, progress, params) {
            let x = 0;
            for (let i = 0; i < element.content.length; i++) {
                const char = element.content[i];
                const hue = ((progress * 360) + (i * 60)) % 360;
                ctx.fillStyle = `hsl(${hue}, 70%, 50%)`;
                ctx.fillText(char, x, 0);
                x += ctx.measureText(char).width;
            }
        }
        
        // Float effect
        function drawFloat(element, progress, params) {
            ctx.fillStyle = element.color || '#000';
            let x = 0;
            for (let i = 0; i < element.content.length; i++) {
                const char = element.content[i];
                const floatY = Math.sin((progress * Math.PI * 2) + (i * 0.5)) * 10;
                ctx.fillText(char, x, floatY);
                x += ctx.measureText(char).width;
            }
        }
        
        // Vibrate effect
        function drawVibrate(element, progress, params) {
            const vibrateX = (Math.random() - 0.5) * 4;
            const vibrateY = (Math.random() - 0.5) * 4;
            ctx.fillStyle = element.color || '#000';
            ctx.fillText(element.content, vibrateX, vibrateY);
        }
        
        // Glow effect
        function drawGlow(element, progress, params) {
            const glowIntensity = (Math.sin(progress * Math.PI * 3) + 1) * 15;
            ctx.shadowBlur = glowIntensity;
            ctx.shadowColor = element.color || '#000';
            ctx.fillStyle = element.color || '#000';
            ctx.fillText(element.content, 0, 0);
            ctx.shadowBlur = 0;
        }
        
        // Skew effect
        function drawSkew(element, progress, params) {
            ctx.fillStyle = element.color || '#000';
            let x = 0;
            for (let i = 0; i < element.content.length; i++) {
                const char = element.content[i];
                const skewY = Math.sin((progress * Math.PI * 2) + (i * 0.3)) * 5;
                ctx.fillText(char, x, skewY);
                x += ctx.measureText(char).width;
            }
        }
        
        // Flip 3D effect
        function drawFlip3d(element, progress, params) {
            ctx.save();
            const flipAngle = (progress * 360) % 360;
            const scaleX = Math.abs(Math.cos(flipAngle * Math.PI / 180));
            ctx.scale(scaleX, 1);
            ctx.fillStyle = element.color || '#000';
            ctx.fillText(element.content, 0, 0);
            ctx.restore();
        }
        
        // Matrix effect
        function drawMatrix(element, progress, params) {
            const chars = '01アイウエオカキクケコ';
            let x = 0;
            for (let i = 0; i < element.content.length; i++) {
                const char = Math.random() > 0.7 ? chars[Math.floor(Math.random() * chars.length)] : element.content[i];
                ctx.fillStyle = '#00ff00';
                ctx.fillText(char, x, 0);
                x += ctx.measureText(element.content[i]).width;
            }
        }
        
        // Fire effect
        function drawFire(element, progress, params) {
            let x = 0;
            for (let i = 0; i < element.content.length; i++) {
                const char = element.content[i];
                const flicker = Math.random() * 0.3;
                const hue = 0 + Math.random() * 60; // Red to yellow
                ctx.fillStyle = `hsl(${hue}, 100%, ${50 + flicker * 50}%)`;
                const offsetY = Math.random() * 5 - 2.5;
                ctx.fillText(char, x, offsetY);
                x += ctx.measureText(char).width;
            }
        }
        
        // Electric effect
        function drawElectric(element, progress, params) {
            ctx.fillStyle = '#00ffff';
            ctx.shadowBlur = 15;
            ctx.shadowColor = '#00ffff';
            
            if (Math.random() > 0.7) {
                const offsetX = (Math.random() - 0.5) * 3;
                const offsetY = (Math.random() - 0.5) * 3;
                ctx.fillText(element.content, offsetX, offsetY);
            } else {
                ctx.fillText(element.content, 0, 0);
            }
            
            ctx.shadowBlur = 0;
        }
        
        // Draw shape
        function drawShape(element) {
            const w = element.width || 100;
            const h = element.height || 100;
            const shapeType = element.shapeType || 'rectangle';
            
            // If shape has fill image, draw it with clipping
            if (element.fillImage) {
                const img = new Image();
                img.src = element.fillImage;
                if (img.complete) {
                    drawShapeWithImage(element, img);
                } else {
                    img.onload = () => {
                        drawShapeWithImage(element, img);
                    };
                }
                return;
            }
            
            ctx.fillStyle = element.bgColor || '#ccc';
            
            switch(shapeType) {
                case 'rectangle':
                case 'square':
                    const radius = element.borderRadius || 0;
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
                    ctx.ellipse(w/2, h/2, w/2, h/2, 0, 0, Math.PI * 2);
                    ctx.fill();
                    break;
                    
                case 'triangle':
                    ctx.beginPath();
                    ctx.moveTo(w/2, 0);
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
                    ctx.moveTo(w/2, h*0.9);
                    ctx.bezierCurveTo(w/2, h*0.9, w*0.1, h*0.5, w*0.1, h*0.3);
                    ctx.bezierCurveTo(w*0.1, h*0.1, w*0.3, 0, w/2, h*0.2);
                    ctx.bezierCurveTo(w*0.7, 0, w*0.9, h*0.1, w*0.9, h*0.3);
                    ctx.bezierCurveTo(w*0.9, h*0.5, w/2, h*0.9, w/2, h*0.9);
                    ctx.closePath();
                    ctx.fill();
                    break;
                    
                case 'diamond':
                    ctx.beginPath();
                    ctx.moveTo(w/2, 0);
                    ctx.lineTo(w, h/2);
                    ctx.lineTo(w/2, h);
                    ctx.lineTo(0, h/2);
                    ctx.closePath();
                    ctx.fill();
                    break;
                    
                case 'hexagon':
                    const hw = w / 2;
                    const hh = h / 2;
                    const r = Math.min(hw, hh);
                    ctx.beginPath();
                    for (let i = 0; i < 6; i++) {
                        const angle = (i * Math.PI / 3) - Math.PI / 2;
                        const x = hw + r * Math.cos(angle);
                        const y = hh + r * Math.sin(angle);
                        if (i === 0) ctx.moveTo(x, y);
                        else ctx.lineTo(x, y);
                    }
                    ctx.closePath();
                    ctx.fill();
                    break;
                    
                default:
                    ctx.fillRect(0, 0, w, h);
            }
        }
        
        // Draw shape with image fill
        function drawShapeWithImage(element, img) {
            const w = element.width || 100;
            const h = element.height || 100;
            const shapeType = element.shapeType || 'rectangle';
            
            ctx.save();
            
            // Create clipping path based on shape type
            ctx.beginPath();
            switch(shapeType) {
                case 'rectangle':
                case 'square':
                    const radius = element.borderRadius || 0;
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
                    ctx.ellipse(w/2, h/2, w/2, h/2, 0, 0, Math.PI * 2);
                    break;
                    
                case 'triangle':
                    ctx.moveTo(w/2, 0);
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
                    ctx.moveTo(w/2, h*0.9);
                    ctx.bezierCurveTo(w/2, h*0.9, w*0.1, h*0.5, w*0.1, h*0.3);
                    ctx.bezierCurveTo(w*0.1, h*0.1, w*0.3, 0, w/2, h*0.2);
                    ctx.bezierCurveTo(w*0.7, 0, w*0.9, h*0.1, w*0.9, h*0.3);
                    ctx.bezierCurveTo(w*0.9, h*0.5, w/2, h*0.9, w/2, h*0.9);
                    break;
                    
                case 'diamond':
                    ctx.moveTo(w/2, 0);
                    ctx.lineTo(w, h/2);
                    ctx.lineTo(w/2, h);
                    ctx.lineTo(0, h/2);
                    break;
                    
                case 'hexagon':
                    const hw = w / 2;
                    const hh = h / 2;
                    const r = Math.min(hw, hh);
                    for (let i = 0; i < 6; i++) {
                        const angle = (i * Math.PI / 3) - Math.PI / 2;
                        const x = hw + r * Math.cos(angle);
                        const y = hh + r * Math.sin(angle);
                        if (i === 0) ctx.moveTo(x, y);
                        else ctx.lineTo(x, y);
                    }
                    break;
                    
                default:
                    ctx.rect(0, 0, w, h);
            }
            
            ctx.closePath();
            ctx.clip();
            
            // Draw image within clipping path
            ctx.drawImage(img, 0, 0, w, h);
            
            ctx.restore();
        }
        
        // Draw image
        function drawImage(element) {
            const img = loadedImages[element.id];
            if (img) {
                const w = element.width || img.width;
                const h = element.height || img.height;
                ctx.drawImage(img, 0, 0, w, h);
            }
        }
        
        // Linear interpolation
        function lerp(start, end, t) {
            return start + (end - start) * t;
        }
        
        // Easing functions
        function applyEasing(t, easing) {
            switch(easing) {
                case 'ease-in': return t * t;
                case 'ease-out': return t * (2 - t);
                case 'ease-in-out': return t < 0.5 ? 2 * t * t : -1 + (4 - 2 * t) * t;
                default: return t;
            }
        }
        
        // Start loading
        loadActiveAnimation();
    </script>
</body>
</html>
