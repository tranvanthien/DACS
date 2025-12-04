// Database functions for PHP backend
let currentAnimationId = null;
let currentAnimationName = 'Untitled';

// Show Save Modal
function showSaveModal() {
    document.getElementById('animationName').value = currentAnimationName;
    document.getElementById('saveModal').classList.add('active');
}

function closeSaveModal() {
    document.getElementById('saveModal').classList.remove('active');
}

// Save Animation to Database
async function saveAnimation() {
    const name = document.getElementById('animationName').value.trim();

    if (!name) {
        alert('Vui lòng nhập tên animation!');
        return;
    }

    const data = {
        name: name,
        elements: elements,
        duration: parseFloat(document.getElementById('duration').value) * 1000,
        background: canvasBackground
    };

    try {
        let url, method;

        if (currentAnimationId) {
            // Update existing
            url = 'api.php?action=update';
            data.id = currentAnimationId;
        } else {
            // Create new
            url = 'api.php?action=save';
        }

        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (result.success) {
            if (!currentAnimationId) {
                currentAnimationId = result.id;
            }
            currentAnimationName = name;
            alert('✅ ' + result.message);
            closeSaveModal();
        } else {
            alert('❌ ' + result.message);
        }
    } catch (error) {
        alert('❌ Lỗi kết nối: ' + error.message);
    }
}

// Show Load Modal
async function showLoadModal() {
    // Show modal with loading state
    const list = document.getElementById('animationList');
    list.innerHTML = '<p style="text-align:center;color:#999;padding:40px;grid-column:1/-1">⏳ Đang tải...</p>';
    document.getElementById('loadModal').classList.add('active');

    try {
        const response = await fetch('api.php?action=list');
        const result = await response.json();

        if (result.success) {
            const list = document.getElementById('animationList');
            list.innerHTML = '';

            if (result.data.length === 0) {
                list.innerHTML = '<p style="text-align:center;color:#999;padding:40px;grid-column:1/-1">📭 Chưa có animation nào. Hãy tạo animation đầu tiên!</p>';
            } else {
                result.data.forEach(anim => {
                    const item = document.createElement('div');
                    item.className = 'animation-item';

                    const isActive = anim.is_active == 1;
                    if (isActive) {
                        item.classList.add('active-animation');
                    }

                    const date = new Date(anim.updated_at).toLocaleString('vi-VN', {
                        day: '2-digit',
                        month: '2-digit',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });

                    // Parse elements để đếm số lượng
                    let elementCount = 0;
                    try {
                        // API trả về đã parse rồi, không cần parse lại
                        elementCount = 0; // Sẽ lấy từ backend sau
                    } catch (e) {
                        elementCount = 0;
                    }

                    // Random icon và gradient cho preview
                    const previewIcons = ['🎬', '🎨', '✨', '🎭', '🎪', '🎯', '🎸', '🎹', '🎮', '🎲'];
                    const gradients = [
                        'linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%)',
                        'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
                        'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
                        'linear-gradient(135deg, #fa709a 0%, #fee140 100%)',
                        'linear-gradient(135deg, #30cfd0 0%, #330867 100%)',
                        'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)',
                        'linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%)',
                        'linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%)',
                        'linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%)',
                        'linear-gradient(135deg, #fdcbf1 0%, #e6dee9 100%)'
                    ];
                    const randomIcon = previewIcons[anim.id % previewIcons.length];
                    const randomGradient = gradients[anim.id % gradients.length];

                    const views = anim.views || 0;

                    item.innerHTML = `
                        <div class="animation-preview" style="background: ${randomGradient}" id="preview-${anim.id}">
                            <div class="preview-placeholder">
                                <div class="icon">${randomIcon}</div>
                                <div class="text">LOADING...</div>
                            </div>
                            <div class="loading-spinner"></div>
                            <canvas class="preview-canvas" width="372" height="72" style="opacity: 0;"></canvas>
                            <div class="play-overlay">▶️</div>
                        </div>
                        <div class="animation-info">
                            <h4>${escapeHtml(anim.name)}</h4>
                            <div class="animation-meta">
                                <span class="animation-badge duration">⏱️ ${(anim.duration / 1000).toFixed(1)}s</span>
                                <span class="animation-badge views">👁️ ${views}</span>
                            </div>
                            <p>📅 ${date}</p>
                        </div>
                        <div class="animation-actions">
                            <button onclick="loadAnimation(${anim.id})" title="Mở để chỉnh sửa">✏️ Mở</button>
                            <button onclick="toggleActiveAnimation(${anim.id}, ${isActive})" 
                                    class="${isActive ? '' : 'btn-success'}" 
                                    style="background:${isActive ? '#ffc107' : '#28a745'}; color:${isActive ? '#000' : '#fff'}"
                                    title="${isActive ? 'Tắt hiển thị' : 'Bật hiển thị trên website'}">
                                ${isActive ? '⏸️ Tắt' : '▶️ Bật'}
                            </button>
                            <button onclick="deleteAnimation(${anim.id})" class="btn-danger" title="Xóa vĩnh viễn">🗑️</button>
                        </div>
                    `;

                    list.appendChild(item);

                    // Load và render preview animation
                    loadAnimationPreview(anim.id);
                });
            }

            document.getElementById('loadModal').classList.add('active');
        } else {
            alert('❌ ' + result.message);
        }
    } catch (error) {
        alert('❌ Lỗi kết nối: ' + error.message);
    }
}

// Helper function to escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function closeLoadModal() {
    document.getElementById('loadModal').classList.remove('active');
}

// Load Animation from Database
async function loadAnimation(id) {
    try {
        const response = await fetch('api.php?action=get&id=' + id);
        const result = await response.json();

        if (result.success) {
            const anim = result.data;

            elements = anim.elements.map(el => ensureFontProperties(el));
            currentAnimationId = anim.id;
            currentAnimationName = anim.name;
            document.getElementById('duration').value = anim.duration / 1000;

            // Load background if exists
            if (anim.background) {
                canvasBackground = anim.background;
            } else {
                // Reset to default if no background saved
                canvasBackground = {
                    type: 'color',
                    color: '#ffffff',
                    gradient: { type: 'linear', angle: 90, colors: ['#ffffff', '#000000'] },
                    image: null
                };
            }

            animationTime = 0;
            document.getElementById('timeSlider').value = 0;
            document.getElementById('currentTime').textContent = '0.0';

            render();
            closeLoadModal();

            alert('✅ Đã mở animation: ' + anim.name);
        } else {
            alert('❌ ' + result.message);
        }
    } catch (error) {
        alert('❌ Lỗi kết nối: ' + error.message);
    }
}

// Delete Animation
async function deleteAnimation(id) {
    if (!confirm('Bạn có chắc muốn xóa animation này?')) {
        return;
    }

    try {
        const response = await fetch('api.php?action=delete&id=' + id);
        const result = await response.json();

        if (result.success) {
            alert('✅ ' + result.message);
            showLoadModal(); // Refresh list
        } else {
            alert('❌ ' + result.message);
        }
    } catch (error) {
        alert('❌ Lỗi kết nối: ' + error.message);
    }
}

// New Animation
function newAnimation() {
    if (confirm('Tạo animation mới? Dữ liệu chưa lưu sẽ bị mất.')) {
        elements = [];
        selectedElement = null;
        currentAnimationId = null;
        currentAnimationName = 'Untitled';
        animationTime = 0;
        document.getElementById('timeSlider').value = 0;
        document.getElementById('currentTime').textContent = '0.0';
        document.getElementById('duration').value = 3;
        render();
    }
}

// Toggle Active Animation (bật/tắt thủ công)
async function toggleActiveAnimation(id, currentStatus) {
    try {
        let action;
        if (currentStatus) {
            // Đang bật -> Tắt
            action = 'deactivate';
        } else {
            // Đang tắt -> Bật (và tắt tất cả animation khác)
            action = 'set_active';
        }

        const response = await fetch(`api.php?action=${action}&id=${id}`);
        const result = await response.json();

        if (result.success) {
            showLoadModal(); // Refresh list
        } else {
            alert('❌ ' + result.message);
        }
    } catch (error) {
        alert('❌ Lỗi kết nối: ' + error.message);
    }
}

// Set Active Animation (chỉ 1 animation active tại 1 thời điểm)
async function setActiveAnimation(id) {
    try {
        const response = await fetch('api.php?action=set_active&id=' + id);
        const result = await response.json();

        if (result.success) {
            alert('✅ ' + result.message);
            showLoadModal(); // Refresh list
        } else {
            alert('❌ ' + result.message);
        }
    } catch (error) {
        alert('❌ Lỗi kết nối: ' + error.message);
    }
}

// Filter animations by search term
function filterAnimations() {
    const searchTerm = document.getElementById('animationSearch').value.toLowerCase();
    const items = document.querySelectorAll('.animation-item');

    let visibleCount = 0;
    items.forEach(item => {
        const name = item.querySelector('h4').textContent.toLowerCase();
        if (name.includes(searchTerm)) {
            item.style.display = '';
            visibleCount++;
        } else {
            item.style.display = 'none';
        }
    });

    // Show "no results" message if needed
    const list = document.getElementById('animationList');
    let noResultsMsg = list.querySelector('.no-results-message');

    if (visibleCount === 0 && items.length > 0) {
        if (!noResultsMsg) {
            noResultsMsg = document.createElement('p');
            noResultsMsg.className = 'no-results-message';
            noResultsMsg.style.cssText = 'text-align:center;color:#999;padding:40px;grid-column:1/-1';
            noResultsMsg.textContent = '🔍 Không tìm thấy animation nào phù hợp';
            list.appendChild(noResultsMsg);
        }
    } else if (noResultsMsg) {
        noResultsMsg.remove();
    }
}

// Load and render animation preview
async function loadAnimationPreview(animId) {
    try {
        const response = await fetch('api.php?action=get&id=' + animId);
        const result = await response.json();

        if (result.success) {
            const anim = result.data;
            const previewDiv = document.getElementById('preview-' + animId);
            if (!previewDiv) return;

            const canvas = previewDiv.querySelector('.preview-canvas');
            const placeholder = previewDiv.querySelector('.preview-placeholder');
            const spinner = previewDiv.querySelector('.loading-spinner');

            if (!canvas) return;

            const ctx = canvas.getContext('2d');
            const scale = 0.25; // 1/4 của kích thước gốc

            // Render background
            if (anim.background) {
                renderPreviewBackground(ctx, anim.background, canvas.width, canvas.height);
            } else {
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
            }

            let imagesToLoad = 0;
            let imagesLoaded = 0;

            if (anim.elements && anim.elements.length > 0) {
                anim.elements.forEach(el => {
                    if (el.type === 'image' && el.src) imagesToLoad++;
                });
            }

            const checkAllLoaded = () => {
                if (imagesToLoad === 0 || imagesLoaded >= imagesToLoad) {
                    if (placeholder) placeholder.style.display = 'none';
                    if (spinner) spinner.style.display = 'none';
                    canvas.style.opacity = '1';
                }
            };

            if (anim.elements && anim.elements.length > 0) {
                anim.elements.forEach(el => {
                    ctx.save();

                    const x = el.x * scale;
                    const y = el.y * scale;
                    const width = el.width * scale;
                    const height = el.height * scale;

                    ctx.translate(x + width / 2, y + height / 2);
                    ctx.rotate((el.rotation || 0) * Math.PI / 180);
                    ctx.translate(-(x + width / 2), -(y + height / 2));
                    ctx.globalAlpha = el.opacity !== undefined ? el.opacity : 1;

                    if (el.type === 'text') {
                        ctx.fillStyle = el.color || '#000000';
                        const fontSize = (el.fontSize || 24) * scale;
                        const fontWeight = el.fontWeight || 'normal';
                        const fontStyle = el.fontStyle || 'normal';
                        ctx.font = `${fontStyle} ${fontWeight} ${fontSize}px ${el.fontFamily || 'Arial'}`;
                        ctx.textAlign = 'left';
                        ctx.textBaseline = 'top';

                        if (el.textShadow) {
                            ctx.shadowColor = 'rgba(0,0,0,0.5)';
                            ctx.shadowBlur = 4;
                            ctx.shadowOffsetX = 2;
                            ctx.shadowOffsetY = 2;
                        }

                        ctx.fillText(el.content || '', x, y);
                        ctx.shadowColor = 'transparent';
                    } else if (el.type === 'image' && el.src) {
                        const img = new Image();
                        img.crossOrigin = 'anonymous';
                        img.onload = () => {
                            ctx.drawImage(img, x, y, width, height);
                            imagesLoaded++;
                            checkAllLoaded();
                        };
                        img.onerror = () => {
                            imagesLoaded++;
                            checkAllLoaded();
                        };
                        img.src = el.src;
                    } else if (el.type === 'shape') {
                        ctx.fillStyle = el.color || '#000000';

                        if (el.shape === 'rectangle' || el.shape === 'square') {
                            ctx.fillRect(x, y, width, height);
                        } else if (el.shape === 'circle' || el.shape === 'ellipse') {
                            ctx.beginPath();
                            ctx.ellipse(x + width / 2, y + height / 2, width / 2, height / 2, 0, 0, Math.PI * 2);
                            ctx.fill();
                        }
                    }

                    ctx.restore();
                });
            }

            checkAllLoaded();
        }
    } catch (error) {
        console.error('Error loading preview:', error);
        const previewDiv = document.getElementById('preview-' + animId);
        if (previewDiv) {
            const placeholder = previewDiv.querySelector('.preview-placeholder');
            const spinner = previewDiv.querySelector('.loading-spinner');
            if (placeholder) placeholder.innerHTML = '<div class="icon">❌</div><div class="text">ERROR</div>';
            if (spinner) spinner.style.display = 'none';
        }
    }
}

// Render background for preview
function renderPreviewBackground(ctx, bg, width, height) {
    if (bg.type === 'color') {
        ctx.fillStyle = bg.color || '#ffffff';
        ctx.fillRect(0, 0, width, height);
    } else if (bg.type === 'gradient') {
        let gradient;
        if (bg.gradient.type === 'linear') {
            const angle = (bg.gradient.angle || 90) * Math.PI / 180;
            const x1 = width / 2 - Math.cos(angle) * width / 2;
            const y1 = height / 2 - Math.sin(angle) * height / 2;
            const x2 = width / 2 + Math.cos(angle) * width / 2;
            const y2 = height / 2 + Math.sin(angle) * height / 2;
            gradient = ctx.createLinearGradient(x1, y1, x2, y2);
        } else {
            gradient = ctx.createRadialGradient(width / 2, height / 2, 0, width / 2, height / 2, width / 2);
        }

        const colors = bg.gradient.colors || ['#ffffff', '#000000'];
        gradient.addColorStop(0, colors[0]);
        gradient.addColorStop(1, colors[1]);

        ctx.fillStyle = gradient;
        ctx.fillRect(0, 0, width, height);
    } else if (bg.type === 'image' && bg.image) {
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.onload = () => {
            ctx.drawImage(img, 0, 0, width, height);
        };
        img.src = bg.image;
    }
}
