<!DOCTYPE html>
<html>
<head>
    <title>Test Banner Real Size</title>
    <style>
        body { margin: 0; padding: 20px; font-family: Arial; }
        .banner {
            position: relative;
            width: 100%;
            background: #f0f0f0;
        }
        .banner img {
            width: 100%;
            display: block;
        }
        canvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 2px solid red;
        }
        .info {
            position: fixed;
            top: 10px;
            right: 10px;
            background: rgba(0,0,0,0.9);
            color: white;
            padding: 15px;
            font-family: monospace;
            font-size: 12px;
            z-index: 9999;
            max-width: 300px;
        }
    </style>
</head>
<body>
    <h1>Test Banner với Canvas</h1>
    
    <div class="info" id="info">Loading...</div>
    
    <div class="banner">
        <img src="../ltt-banner-1.png" alt="Banner">
        <canvas id="testCanvas"></canvas>
    </div>

    <script>
        const canvas = document.getElementById('testCanvas');
        const ctx = canvas.getContext('2d');
        const banner = document.querySelector('.banner');
        const img = document.querySelector('.banner img');

        function resize() {
            const rect = banner.getBoundingClientRect();
            canvas.width = rect.width;
            canvas.height = rect.height;
            
            draw();
            updateInfo();
        }

        function draw() {
            // Clear
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            
            // Design size
            const designW = 1200;
            const designH = 200;
            
            // Scale factors
            const scaleX = canvas.width / designW;
            const scaleY = canvas.height / designH;
            
            // Draw test elements at design positions
            // Element 1: Top-left (0, 0, 200, 50)
            ctx.fillStyle = 'rgba(255, 0, 0, 0.5)';
            ctx.fillRect(0 * scaleX, 0 * scaleY, 200 * scaleX, 50 * scaleY);
            ctx.fillStyle = 'white';
            ctx.font = `${16 * Math.min(scaleX, scaleY)}px Arial`;
            ctx.fillText('TOP-LEFT', 10 * scaleX, 30 * scaleY);
            
            // Element 2: Center (500, 75, 200, 50)
            ctx.fillStyle = 'rgba(0, 255, 0, 0.5)';
            ctx.fillRect(500 * scaleX, 75 * scaleY, 200 * scaleX, 50 * scaleY);
            ctx.fillStyle = 'white';
            ctx.fillText('CENTER', 510 * scaleX, 105 * scaleY);
            
            // Element 3: Bottom-right (1000, 150, 200, 50)
            ctx.fillStyle = 'rgba(0, 0, 255, 0.5)';
            ctx.fillRect(1000 * scaleX, 150 * scaleY, 200 * scaleX, 50 * scaleY);
            ctx.fillStyle = 'white';
            ctx.fillText('BOTTOM-RIGHT', 1010 * scaleX, 180 * scaleY);
            
            // Draw border
            ctx.strokeStyle = 'yellow';
            ctx.lineWidth = 2;
            ctx.strokeRect(0, 0, canvas.width, canvas.height);
        }

        function updateInfo() {
            const scaleX = canvas.width / 1200;
            const scaleY = canvas.height / 200;
            
            document.getElementById('info').innerHTML = `
<strong>BANNER:</strong>
Width: ${banner.offsetWidth}px
Height: ${banner.offsetHeight}px
Ratio: ${(banner.offsetWidth / banner.offsetHeight).toFixed(2)}:1

<strong>IMAGE:</strong>
Display: ${img.offsetWidth} x ${img.offsetHeight}
Natural: ${img.naturalWidth} x ${img.naturalHeight}
Ratio: ${(img.naturalWidth / img.naturalHeight).toFixed(2)}:1

<strong>CANVAS:</strong>
Width: ${canvas.width}px
Height: ${canvas.height}px

<strong>DESIGN:</strong>
Width: 1200px
Height: 200px
Ratio: 6:1

<strong>SCALE:</strong>
X: ${scaleX.toFixed(3)}
Y: ${scaleY.toFixed(3)}
Diff: ${Math.abs(scaleX - scaleY).toFixed(3)}

<strong>STATUS:</strong>
${Math.abs(scaleX - scaleY) < 0.01 ? '✅ Tỷ lệ khớp!' : '⚠️ Tỷ lệ KHÔNG khớp!'}
            `.trim();
        }

        img.addEventListener('load', resize);
        window.addEventListener('resize', resize);
        
        if (img.complete) {
            resize();
        }
        
        setInterval(updateInfo, 500);
    </script>
</body>
</html>
