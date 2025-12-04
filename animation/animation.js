// Animation Editor - Version: Multiple Sticker Upload Support (Updated)
// Last update: Support multiple file upload with detailed logging
let elements = [];
let selectedElement = null;
let animationTime = 0;
let isPlaying = false;
let animationFrame = null;
let startTime = 0;

// Background settings
let canvasBackground = {
    type: 'color', // 'color', 'gradient', 'image'
    color: '#ffffff',
    gradient: {
        type: 'linear', // 'linear', 'radial'
        angle: 90,
        colors: ['#ffffff', '#000000']
    },
    image: null
};

// Undo/Redo
let history = [];
let historyIndex = -1;
const MAX_HISTORY = 50;

// Settings
let gridEnabled = true;
let snapEnabled = true;
let autoResizeFontEnabled = true;
const GRID_SIZE = 20;

// Font weight options for each font family
const fontWeightOptions = {
    'Arial': ['normal', 'bold', '300', '400', '500', '600', '700', '800', '900'],
    'Times New Roman': ['normal', 'bold', '400', '700'],
    'Courier New': ['normal', 'bold', '400', '700'],
    'Georgia': ['normal', 'bold', '400', '700'],
    'Verdana': ['normal', 'bold', '400', '700'],
    'Comic Sans MS': ['normal', 'bold', '400', '700'],
    'Impact': ['normal', 'bold', '400', '700'],
    'Trebuchet MS': ['normal', 'bold', '400', '700'],
    'Tahoma': ['normal', 'bold', '400', '700'],
    'Palatino': ['normal', 'bold', '400', '700'],
    'Garamond': ['normal', 'bold', '400', '700'],
    'Bookman': ['normal', 'bold', '400', '700'],
    'Arial Black': ['normal', 'bold', '900'],
    'Lucida Console': ['normal', 'bold', '400', '700'],
    'monospace': ['normal', 'bold', '400', '700']
};

// Helper function to ensure text elements have font properties
function ensureFontProperties(element) {
    if (element.type === 'text') {
        element.fontFamily = element.fontFamily || 'Arial';
        element.fontWeight = element.fontWeight || 'normal';
        element.fontStyle = element.fontStyle || 'normal';
        element.textDecoration = element.textDecoration || 'none';
    }
    return element;
}

// Get available font weights for a font family
function getAvailableFontWeights(fontFamily) {
    return fontWeightOptions[fontFamily] || ['normal', 'bold', '400', '700'];
}

// Get font weight label
function getFontWeightLabel(weight) {
    const labels = {
        'normal': 'Bình thường (400)',
        'bold': 'Đậm (700)',
        'lighter': 'Nhẹ',
        '100': '100 - Thin',
        '200': '200 - Extra Light',
        '300': '300 - Light',
        '400': '400 - Normal',
        '500': '500 - Medium',
        '600': '600 - Semi Bold',
        '700': '700 - Bold',
        '800': '800 - Extra Bold',
        '900': '900 - Black'
    };
    return labels[weight] || weight;
}

// Generate font weight options based on font family
function generateFontWeightOptions(fontFamily, currentWeight) {
    const weights = getAvailableFontWeights(fontFamily);
    let html = '';

    weights.forEach(weight => {
        const selected = weight === currentWeight ? 'selected' : '';
        const label = getFontWeightLabel(weight);
        html += `<option value="${weight}" ${selected}>${label}</option>`;
    });

    return html;
}

// Render throttle
let lastRenderTime = 0;
const RENDER_THROTTLE = 16; // ~60fps

// Audio
let audioElements = [];
let audioContext = null;

// Helper function: Tạo animation object đầy đủ với tất cả thuộc tính
function createAnimationObject(options = {}) {
    return {
        type: options.type || 'none',
        duration: options.duration || 1000,
        delay: options.delay || 0,
        easing: options.easing || 'ease-in-out',
        iterations: options.iterations || 1,
        direction: options.direction || 'normal',
        fillMode: options.fillMode || 'forwards',
        startTime: options.startTime || 0,
        startX: options.startX !== undefined ? options.startX : options.x || 0,
        startY: options.startY !== undefined ? options.startY : options.y || 0,
        endX: options.endX !== undefined ? options.endX : options.x || 0,
        endY: options.endY !== undefined ? options.endY : options.y || 0,
        startOpacity: options.startOpacity !== undefined ? options.startOpacity : 1,
        endOpacity: options.endOpacity !== undefined ? options.endOpacity : 1,
        startScale: options.startScale !== undefined ? options.startScale : 1,
        endScale: options.endScale !== undefined ? options.endScale : 1,
        startRotation: options.startRotation || 0,
        endRotation: options.endRotation || 0,
        effectType: options.effectType || options.type || 'none'
    };
}

// Animation Effects Presets
const animationEffects = {
    'none': {
        name: '⚪ None',
        apply: (el) => {
            el.animation.type = 'none';
            el.animation.duration = 1000;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.startY = el.y;
            el.animation.endX = el.x;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.startRotation = 0;
            el.animation.endRotation = 0;
        }
    },
    'fadeIn': {
        name: '✨ Fade In',
        apply: (el) => {
            el.animation.type = 'fadeIn';
            el.animation.duration = 1000;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startOpacity = 0;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
        }
    },
    'fadeOut': {
        name: '💨 Fade Out',
        apply: (el) => {
            el.animation.type = 'fadeOut';
            el.animation.duration = 1000;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 0;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
        }
    },
    'slideLeft': {
        name: '⬅️ Slide Left',
        apply: (el) => {
            el.animation.type = 'slideLeft';
            el.animation.duration = 800;
            el.animation.delay = 0;
            el.animation.easing = 'ease-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = 800;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
        }
    },
    'slideRight': {
        name: '➡️ Slide Right',
        apply: (el) => {
            el.animation.type = 'slideRight';
            el.animation.duration = 800;
            el.animation.delay = 0;
            el.animation.easing = 'ease-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = -200;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
        }
    },
    'slideUp': {
        name: '⬆️ Slide Up',
        apply: (el) => {
            el.animation.type = 'slideUp';
            el.animation.duration = 800;
            el.animation.delay = 0;
            el.animation.easing = 'ease-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = 450;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
        }
    },
    'slideDown': {
        name: '⬇️ Slide Down',
        apply: (el) => {
            el.animation.type = 'slideDown';
            el.animation.duration = 800;
            el.animation.delay = 0;
            el.animation.easing = 'ease-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = -200;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
        }
    },
    'zoomIn': {
        name: '🔍 Zoom In',
        apply: (el) => {
            el.animation.type = 'zoomIn';
            el.animation.duration = 600;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startScale = 0;
            el.animation.endScale = 1;
            el.animation.startOpacity = 0;
            el.animation.endOpacity = 1;
        }
    },
    'zoomOut': {
        name: '🔎 Zoom Out',
        apply: (el) => {
            el.animation.type = 'zoomOut';
            el.animation.duration = 600;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startScale = 1;
            el.animation.endScale = 3;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 0;
        }
    },
    'rotateIn': {
        name: '🔄 Rotate In',
        apply: (el) => {
            el.animation.type = 'rotateIn';
            el.animation.duration = 800;
            el.animation.delay = 0;
            el.animation.easing = 'ease-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startRotation = -360;
            el.animation.endRotation = 0;
            el.animation.startOpacity = 0;
            el.animation.endOpacity = 1;
            el.animation.startScale = 0.5;
            el.animation.endScale = 1;
        }
    },
    'rotateOut': {
        name: '🌀 Rotate Out',
        apply: (el) => {
            el.animation.type = 'rotateOut';
            el.animation.duration = 800;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startRotation = 0;
            el.animation.endRotation = 360;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 0;
            el.animation.startScale = 1;
            el.animation.endScale = 0.5;
        }
    },
    'bounce': {
        name: '⚡ Bounce',
        apply: (el) => {
            el.animation.type = 'bounce';
            el.animation.duration = 1000;
            el.animation.delay = 0;
            el.animation.easing = 'cubic-bezier(0.68, -0.55, 0.265, 1.55)';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startY = -200;
            el.animation.endY = el.y;
            el.animation.startScale = 0.8;
            el.animation.endScale = 1;
        }
    },
    'flip': {
        name: '🔃 Flip',
        apply: (el) => {
            el.animation.type = 'flip';
            el.animation.duration = 800;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startRotation = 0;
            el.animation.endRotation = 180;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
        }
    },
    'swing': {
        name: '↔️ Swing',
        apply: (el) => {
            el.animation.type = 'swing';
            el.animation.duration = 1000;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 3;
            el.animation.direction = 'alternate';
            el.animation.fillMode = 'forwards';
            el.animation.startRotation = -15;
            el.animation.endRotation = 15;
        }
    },
    'pulse': {
        name: '💓 Pulse',
        apply: (el) => {
            el.animation.type = 'pulse';
            el.animation.duration = 800;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 3;
            el.animation.direction = 'alternate';
            el.animation.fillMode = 'forwards';
            el.animation.startScale = 1;
            el.animation.endScale = 1.2;
        }
    },
    'shake': {
        name: '📳 Shake',
        apply: (el) => {
            el.animation.type = 'shake';
            el.animation.duration = 500;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 5;
            el.animation.direction = 'alternate';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x - 10;
            el.animation.endX = el.x + 10;
        }
    },
    'slideInLeft': {
        name: '⬅️ Slide In Left',
        apply: (el) => {
            el.animation.type = 'slideInLeft';
            el.animation.duration = 800;
            el.animation.delay = 200;
            el.animation.easing = 'ease-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = -200;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
        }
    },
    'slideInRight': {
        name: '➡️ Slide In Right',
        apply: (el) => {
            el.animation.type = 'slideInRight';
            el.animation.duration = 800;
            el.animation.delay = 0;
            el.animation.easing = 'ease-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = 800;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
        }
    },
    'slideInTop': {
        name: '⬆️ Slide In Top',
        apply: (el) => {
            el.animation.type = 'slideInTop';
            el.animation.duration = 800;
            el.animation.delay = 0;
            el.animation.easing = 'ease-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = -200;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
        }
    },
    'slideInBottom': {
        name: '⬇️ Slide In Bottom',
        apply: (el) => {
            el.animation.type = 'slideInBottom';
            el.animation.duration = 800;
            el.animation.delay = 0;
            el.animation.easing = 'ease-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = 450;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
        }
    },
    'slideOutLeft': {
        name: '⬅️ Slide Out Left',
        apply: (el) => {
            el.animation.type = 'slideOutLeft';
            el.animation.duration = 800;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = -200;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
        }
    },
    'slideOutRight': {
        name: '➡️ Slide Out Right',
        apply: (el) => {
            el.animation.type = 'slideOutRight';
            el.animation.duration = 800;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = 800;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
        }
    },
    'slideOutTop': {
        name: '⬆️ Slide Out Top',
        apply: (el) => {
            el.animation.type = 'slideOutTop';
            el.animation.duration = 800;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = -200;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
        }
    },
    'slideOutBottom': {
        name: '⬇️ Slide Out Bottom',
        apply: (el) => {
            el.animation.type = 'slideOutBottom';
            el.animation.duration = 800;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = 450;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
        }
    },
    'bounceIn': {
        name: '🎾 Bounce In',
        apply: (el) => {
            el.animation.type = 'bounceIn';
            el.animation.duration = 1000;
            el.animation.delay = 0;
            el.animation.easing = 'cubic-bezier(0.68, -0.55, 0.265, 1.55)';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startY = -200;
            el.animation.endY = el.y;
            el.animation.startScale = 0.3;
            el.animation.endScale = 1;
            el.animation.startOpacity = 0;
            el.animation.endOpacity = 1;
        }
    },
    'bounceOut': {
        name: '🎾 Bounce Out',
        apply: (el) => {
            el.animation.type = 'bounceOut';
            el.animation.duration = 1000;
            el.animation.delay = 0;
            el.animation.easing = 'cubic-bezier(0.68, -0.55, 0.265, 1.55)';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startY = el.y;
            el.animation.endY = 450;
            el.animation.startScale = 1;
            el.animation.endScale = 0.3;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 0;
        }
    },
    'flipInX': {
        name: '🔄 Flip In X',
        apply: (el) => {
            el.animation.type = 'flipInX';
            el.animation.duration = 800;
            el.animation.delay = 0;
            el.animation.easing = 'ease-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startRotation = -90;
            el.animation.endRotation = 0;
            el.animation.startOpacity = 0;
            el.animation.endOpacity = 1;
            el.animation.startScale = 0.8;
            el.animation.endScale = 1;
        }
    },
    'flipOutX': {
        name: '🔄 Flip Out X',
        apply: (el) => {
            el.animation.type = 'flipOutX';
            el.animation.duration = 800;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startRotation = 0;
            el.animation.endRotation = 90;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 0;
            el.animation.startScale = 1;
            el.animation.endScale = 0.8;
        }
    },
    'rollIn': {
        name: '🎲 Roll In',
        apply: (el) => {
            el.animation.type = 'rollIn';
            el.animation.duration = 1000;
            el.animation.delay = 0;
            el.animation.easing = 'ease-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = -200;
            el.animation.endX = el.x;
            el.animation.startRotation = -360;
            el.animation.endRotation = 0;
            el.animation.startOpacity = 0;
            el.animation.endOpacity = 1;
        }
    },
    'rollOut': {
        name: '🎲 Roll Out',
        apply: (el) => {
            el.animation.type = 'rollOut';
            el.animation.duration = 1000;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = 800;
            el.animation.startRotation = 0;
            el.animation.endRotation = 360;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 0;
        }
    },
    'lightSpeedIn': {
        name: '⚡ Light Speed In',
        apply: (el) => {
            el.animation.type = 'lightSpeedIn';
            el.animation.duration = 500;
            el.animation.delay = 0;
            el.animation.easing = 'ease-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = 800;
            el.animation.endX = el.x;
            el.animation.startOpacity = 0;
            el.animation.endOpacity = 1;
            el.animation.startScale = 0.8;
            el.animation.endScale = 1;
        }
    },
    'lightSpeedOut': {
        name: '⚡ Light Speed Out',
        apply: (el) => {
            el.animation.type = 'lightSpeedOut';
            el.animation.duration = 500;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = 800;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 0;
            el.animation.startScale = 1;
            el.animation.endScale = 0.8;
        }
    },
    'rubberBand': {
        name: '🎸 Rubber Band',
        apply: (el) => {
            el.animation.type = 'rubberBand';
            el.animation.duration = 1000;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 2;
            el.animation.direction = 'alternate';
            el.animation.fillMode = 'forwards';
            el.animation.startScale = 1;
            el.animation.endScale = 1.25;
            el.animation.startRotation = -5;
            el.animation.endRotation = 5;
        }
    },
    'jello': {
        name: '🍮 Jello',
        apply: (el) => {
            el.animation.type = 'jello';
            el.animation.duration = 1000;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 2;
            el.animation.direction = 'alternate';
            el.animation.fillMode = 'forwards';
            el.animation.startRotation = -12;
            el.animation.endRotation = 12;
            el.animation.startScale = 0.9;
            el.animation.endScale = 1.1;
        }
    },
    'heartBeat': {
        name: '💗 Heart Beat',
        apply: (el) => {
            el.animation.type = 'heartBeat';
            el.animation.duration = 600;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 3;
            el.animation.direction = 'alternate';
            el.animation.fillMode = 'forwards';
            el.animation.startScale = 1;
            el.animation.endScale = 1.3;
        }
    },
    'flash': {
        name: '⚡ Flash',
        apply: (el) => {
            el.animation.type = 'flash';
            el.animation.duration = 500;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 4;
            el.animation.direction = 'alternate';
            el.animation.fillMode = 'forwards';
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 0;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
        }
    },
    'wobble': {
        name: '🌊 Wobble',
        apply: (el) => {
            el.animation.type = 'wobble';
            el.animation.duration = 1000;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 3;
            el.animation.direction = 'alternate';
            el.animation.fillMode = 'forwards';
            el.animation.startRotation = -5;
            el.animation.endRotation = 5;
            el.animation.startX = el.x - 10;
            el.animation.endX = el.x + 10;
        }
    },
    'tada': {
        name: '🎉 Tada',
        apply: (el) => {
            el.animation.type = 'tada';
            el.animation.duration = 1000;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 2;
            el.animation.direction = 'alternate';
            el.animation.fillMode = 'forwards';
            el.animation.startScale = 0.9;
            el.animation.endScale = 1.1;
            el.animation.startRotation = -3;
            el.animation.endRotation = 3;
        }
    },
    'swing': {
        name: '🎪 Swing',
        apply: (el) => {
            el.animation.startRotation = -15;
            el.animation.endRotation = 15;
            el.animation.easing = 'swing';
        }
    },
    'hinge': {
        name: '🚪 Hinge',
        apply: (el) => {
            el.animation.type = 'hinge';
            el.animation.duration = 2000;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startRotation = 0;
            el.animation.endRotation = 80;
            el.animation.startY = el.y;
            el.animation.endY = 450;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 0;
        }
    },
    'jackInTheBox': {
        name: '🎁 Jack In Box',
        apply: (el) => {
            el.animation.type = 'jackInTheBox';
            el.animation.duration = 1000;
            el.animation.delay = 0;
            el.animation.easing = 'ease-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startScale = 0.1;
            el.animation.endScale = 1;
            el.animation.startRotation = 30;
            el.animation.endRotation = 0;
            el.animation.startOpacity = 0;
            el.animation.endOpacity = 1;
        }
    },
    'backInLeft': {
        name: '↩️ Back In Left',
        apply: (el) => {
            el.animation.type = 'backInLeft';
            el.animation.duration = 800;
            el.animation.delay = 0;
            el.animation.easing = 'ease-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = -200;
            el.animation.endX = el.x;
            el.animation.startScale = 0.7;
            el.animation.endScale = 1;
            el.animation.startOpacity = 0.7;
            el.animation.endOpacity = 1;
        }
    },
    'backInRight': {
        name: '↪️ Back In Right',
        apply: (el) => {
            el.animation.type = 'backInRight';
            el.animation.duration = 800;
            el.animation.delay = 0;
            el.animation.easing = 'ease-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = 800;
            el.animation.endX = el.x;
            el.animation.startScale = 0.7;
            el.animation.endScale = 1;
            el.animation.startOpacity = 0.7;
            el.animation.endOpacity = 1;
        }
    },
    'backOutLeft': {
        name: '↩️ Back Out Left',
        apply: (el) => {
            el.animation.type = 'backOutLeft';
            el.animation.duration = 800;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = -200;
            el.animation.startScale = 1;
            el.animation.endScale = 0.7;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 0.7;
        }
    },
    'backOutRight': {
        name: '↪️ Back Out Right',
        apply: (el) => {
            el.animation.type = 'backOutRight';
            el.animation.duration = 800;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = 800;
            el.animation.startScale = 1;
            el.animation.endScale = 0.7;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 0.7;
        }
    }
};

// Text Effects (riêng cho text elements)
const textEffects = {
    'typewriter': {
        name: '⌨️ Typewriter',
        params: {
            speed: { label: 'Tốc độ', min: 0.5, max: 5, default: 2, step: 0.1 },
            cursor: { label: 'Hiện con trỏ', type: 'checkbox', default: true }
        },
        apply: (el) => {
            el.animation.type = 'typewriter';
            el.animation.duration = 2000;
            el.animation.delay = 0;
            el.animation.easing = 'linear';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.textEffect = 'typewriter';
            el.animation.textParams = el.animation.textParams || {
                speed: 2,
                cursor: true
            };
        }
    },
    'wave': {
        name: '🌊 Wave Text',
        params: {
            amplitude: { label: 'Biên độ', min: 5, max: 50, default: 20, step: 1 },
            frequency: { label: 'Tần số', min: 0.5, max: 5, default: 2, step: 0.1 },
            speed: { label: 'Tốc độ', min: 0.5, max: 5, default: 2, step: 0.1 }
        },
        apply: (el) => {
            el.animation.type = 'wave';
            el.animation.duration = 2000;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 'infinite';
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.textEffect = 'wave';
            el.animation.textParams = el.animation.textParams || {
                amplitude: 20,
                frequency: 2,
                speed: 2
            };
        }
    },
    'glitch': {
        name: '⚡ Glitch',
        params: {
            intensity: { label: 'Cường độ', min: 1, max: 20, default: 5, step: 1 },
            frequency: { label: 'Tần suất', min: 0.1, max: 1, default: 0.5, step: 0.1 },
            colorShift: { label: 'Dịch màu', type: 'checkbox', default: true }
        },
        apply: (el) => {
            el.animation.type = 'glitch';
            el.animation.duration = 1000;
            el.animation.delay = 0;
            el.animation.easing = 'linear';
            el.animation.iterations = 'infinite';
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.textEffect = 'glitch';
            el.animation.textParams = el.animation.textParams || {
                intensity: 5,
                frequency: 0.5,
                colorShift: true
            };
        }
    },
    'neon': {
        name: '💡 Neon',
        params: {
            glowStrength: { label: 'Độ sáng', min: 5, max: 50, default: 20, step: 1 },
            pulseSpeed: { label: 'Tốc độ nhấp nháy', min: 0.5, max: 5, default: 1.5, step: 0.1 },
            glowColor: { label: 'Màu phát sáng', type: 'color', default: '#00ffff' }
        },
        apply: (el) => {
            el.animation.type = 'neon';
            el.animation.duration = 1500;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 'infinite';
            el.animation.direction = 'alternate';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 0.5;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.textEffect = 'neon';
            el.animation.textParams = el.animation.textParams || {
                glowStrength: 20,
                pulseSpeed: 1.5,
                glowColor: '#00ffff'
            };
        }
    },
    'rainbow': {
        name: '🌈 Rainbow',
        params: {
            speed: { label: 'Tốc độ', min: 0.5, max: 5, default: 3, step: 0.1 },
            saturation: { label: 'Độ bão hòa', min: 50, max: 100, default: 100, step: 5 },
            brightness: { label: 'Độ sáng', min: 50, max: 100, default: 100, step: 5 }
        },
        apply: (el) => {
            el.animation.type = 'rainbow';
            el.animation.duration = 3000;
            el.animation.delay = 0;
            el.animation.easing = 'linear';
            el.animation.iterations = 'infinite';
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.textEffect = 'rainbow';
            el.animation.textParams = el.animation.textParams || {
                speed: 3,
                saturation: 100,
                brightness: 100
            };
        }
    },
    'blur': {
        name: '🌫️ Blur In',
        params: {
            maxBlur: { label: 'Độ mờ tối đa', min: 5, max: 50, default: 20, step: 1 },
            fadeIn: { label: 'Fade in cùng lúc', type: 'checkbox', default: true }
        },
        apply: (el) => {
            el.animation.type = 'blur';
            el.animation.duration = 1000;
            el.animation.delay = 0;
            el.animation.easing = 'ease-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 0;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.textEffect = 'blur';
            el.animation.textParams = el.animation.textParams || {
                maxBlur: 20,
                fadeIn: true
            };
        }
    },
    'shadow': {
        name: '👤 Shadow',
        apply: (el) => {
            el.animation.type = 'shadow';
            el.animation.duration = 2000;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 'infinite';
            el.animation.direction = 'alternate';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.textEffect = 'shadow';
        }
    },
    'split': {
        name: '✂️ Split',
        apply: (el) => {
            el.animation.type = 'split';
            el.animation.duration = 1500;
            el.animation.delay = 0;
            el.animation.easing = 'ease-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 0;
            el.animation.endOpacity = 1;
            el.animation.startScale = 0.5;
            el.animation.endScale = 1;
            el.animation.textEffect = 'split';
        }
    },
    'bounce3d': {
        name: '🎲 3D Bounce',
        apply: (el) => {
            el.animation.type = 'bounce3d';
            el.animation.duration = 2000;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 'infinite';
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.textEffect = 'bounce3d';
        }
    },
    'rotate3d': {
        name: '🔄 3D Rotate',
        apply: (el) => {
            el.animation.type = 'rotate3d';
            el.animation.duration = 1500;
            el.animation.delay = 0;
            el.animation.easing = 'ease-out';
            el.animation.iterations = 1;
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 0;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.textEffect = 'rotate3d';
        }
    },
    'flicker': {
        name: '� FlickLer',
        apply: (el) => {
            el.animation.type = 'flicker';
            el.animation.duration = 1000;
            el.animation.delay = 0;
            el.animation.easing = 'linear';
            el.animation.iterations = 'infinite';
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.textEffect = 'flicker';
        }
    },
    'zoom': {
        name: '🔎 Zoom Loop',
        apply: (el) => {
            el.animation.type = 'zoom';
            el.animation.duration = 1500;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 'infinite';
            el.animation.direction = 'alternate';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.textEffect = 'zoom';
        }
    },
    'wiggle': {
        name: '🐛 Wiggle',
        apply: (el) => {
            el.animation.type = 'wiggle';
            el.animation.duration = 1000;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 'infinite';
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.textEffect = 'wiggle';
        }
    },
    'colorShift': {
        name: '🎨 Color Shift',
        apply: (el) => {
            el.animation.type = 'colorShift';
            el.animation.duration = 3000;
            el.animation.delay = 0;
            el.animation.easing = 'linear';
            el.animation.iterations = 'infinite';
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.textEffect = 'colorShift';
        }
    },
    'float': {
        name: '☁️ Float',
        apply: (el) => {
            el.animation.type = 'float';
            el.animation.duration = 2000;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 'infinite';
            el.animation.direction = 'alternate';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.textEffect = 'float';
        }
    },
    'vibrate': {
        name: '📳 Vibrate',
        apply: (el) => {
            el.animation.type = 'vibrate';
            el.animation.duration = 500;
            el.animation.delay = 0;
            el.animation.easing = 'linear';
            el.animation.iterations = 'infinite';
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.textEffect = 'vibrate';
        }
    },
    'glow': {
        name: '✨ Glow Pulse',
        apply: (el) => {
            el.animation.type = 'glow';
            el.animation.duration = 1500;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 'infinite';
            el.animation.direction = 'alternate';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.textEffect = 'glow';
        }
    },
    'skew': {
        name: '📐 Skew Wave',
        apply: (el) => {
            el.animation.type = 'skew';
            el.animation.duration = 2000;
            el.animation.delay = 0;
            el.animation.easing = 'ease-in-out';
            el.animation.iterations = 'infinite';
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.textEffect = 'skew';
        }
    },
    'flip3d': {
        name: '🔃 Flip 3D Loop',
        apply: (el) => {
            el.animation.type = 'flip3d';
            el.animation.duration = 2000;
            el.animation.delay = 0;
            el.animation.easing = 'linear';
            el.animation.iterations = 'infinite';
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.textEffect = 'flip3d';
        }
    },
    'matrix': {
        name: '🟢 Matrix',
        apply: (el) => {
            el.animation.type = 'matrix';
            el.animation.duration = 1000;
            el.animation.delay = 0;
            el.animation.easing = 'linear';
            el.animation.iterations = 'infinite';
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.textEffect = 'matrix';
        }
    },
    'fire': {
        name: '🔥 Fire',
        apply: (el) => {
            el.animation.type = 'fire';
            el.animation.duration = 1500;
            el.animation.delay = 0;
            el.animation.easing = 'linear';
            el.animation.iterations = 'infinite';
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.textEffect = 'fire';
        }
    },
    'electric': {
        name: '⚡ Electric',
        apply: (el) => {
            el.animation.type = 'electric';
            el.animation.duration = 1000;
            el.animation.delay = 0;
            el.animation.easing = 'linear';
            el.animation.iterations = 'infinite';
            el.animation.direction = 'normal';
            el.animation.fillMode = 'forwards';
            el.animation.startX = el.x;
            el.animation.endX = el.x;
            el.animation.startY = el.y;
            el.animation.endY = el.y;
            el.animation.startOpacity = 1;
            el.animation.endOpacity = 1;
            el.animation.startScale = 1;
            el.animation.endScale = 1;
            el.animation.textEffect = 'electric';
        }
    }
};

// Add Text Element
function addText() {
    const element = {
        id: Date.now(),
        type: 'text',
        content: 'Văn bản',
        x: 100,
        y: 100,
        width: 200,
        height: 60,
        fontSize: 32,
        fontFamily: 'Arial',
        fontWeight: 'normal',
        fontStyle: 'normal',
        textDecoration: 'none',
        color: '#000000',
        bgColor: 'transparent',
        rotation: 0,
        opacity: 1,
        animation: createAnimationObject({
            type: 'none',
            duration: 1000,
            delay: 0,
            easing: 'ease-in-out',
            iterations: 1,
            direction: 'normal',
            fillMode: 'forwards',
            startTime: 0,
            x: 100,
            y: 100,
            startX: 100,
            startY: 100,
            endX: 100,
            endY: 100,
            startOpacity: 1,
            endOpacity: 1,
            startScale: 1,
            endScale: 1,
            startRotation: 0,
            endRotation: 0,
            effectType: 'none'
        })
    };
    elements.push(element);
    selectElement(element);
    render();
    saveHistory();
}

// Create SVG for complex shapes with image fill
function createShapeSVGWithImage(shapeType, width, height, imageUrl) {
    const viewBox = `0 0 ${width} ${height}`;
    const clipId = `clip-${Date.now()}-${Math.random().toString(36).substr(2, 9)}`;
    let clipPath = '';

    switch (shapeType) {
        case 'triangle':
            clipPath = `<polygon points="${width / 2},0 ${width},${height} 0,${height}"/>`;
            break;
        case 'star':
            const cx = width / 2;
            const cy = height / 2;
            const outerRadius = Math.min(width, height) / 2;
            const innerRadius = outerRadius * 0.4;
            let points = '';
            for (let i = 0; i < 10; i++) {
                const radius = i % 2 === 0 ? outerRadius : innerRadius;
                const angle = (i * Math.PI / 5) - Math.PI / 2;
                const x = cx + radius * Math.cos(angle);
                const y = cy + radius * Math.sin(angle);
                points += `${x},${y} `;
            }
            clipPath = `<polygon points="${points}"/>`;
            break;
        case 'heart':
            const w = width;
            const h = height;
            clipPath = `<path d="M ${w / 2} ${h * 0.9} 
                    C ${w / 2} ${h * 0.9}, ${w * 0.1} ${h * 0.5}, ${w * 0.1} ${h * 0.3}
                    C ${w * 0.1} ${h * 0.1}, ${w * 0.3} 0, ${w / 2} ${h * 0.2}
                    C ${w * 0.7} 0, ${w * 0.9} ${h * 0.1}, ${w * 0.9} ${h * 0.3}
                    C ${w * 0.9} ${h * 0.5}, ${w / 2} ${h * 0.9}, ${w / 2} ${h * 0.9} Z"/>`;
            break;
        case 'diamond':
            clipPath = `<polygon points="${width / 2},0 ${width},${height / 2} ${width / 2},${height} 0,${height / 2}"/>`;
            break;
        case 'hexagon':
            const hw = width / 2;
            const hh = height / 2;
            const r = Math.min(hw, hh);
            let hexPoints = '';
            for (let i = 0; i < 6; i++) {
                const angle = (i * Math.PI / 3) - Math.PI / 2;
                const x = hw + r * Math.cos(angle);
                const y = hh + r * Math.sin(angle);
                hexPoints += `${x},${y} `;
            }
            clipPath = `<polygon points="${hexPoints}"/>`;
            break;
        default:
            clipPath = `<rect width="${width}" height="${height}"/>`;
    }

    return `<svg width="100%" height="100%" viewBox="${viewBox}" preserveAspectRatio="none" style="pointer-events: none;">
        <defs>
            <clipPath id="${clipId}">
                ${clipPath}
            </clipPath>
        </defs>
        <image href="${imageUrl}" width="${width}" height="${height}" clip-path="url(#${clipId})" preserveAspectRatio="xMidYMid slice"/>
    </svg>`;
}

// Create SVG for complex shapes
function createShapeSVG(shapeType, width, height, color) {
    const viewBox = `0 0 ${width} ${height}`;
    let path = '';

    switch (shapeType) {
        case 'triangle':
            path = `<polygon points="${width / 2},0 ${width},${height} 0,${height}" fill="${color}"/>`;
            break;
        case 'star':
            const cx = width / 2;
            const cy = height / 2;
            const outerRadius = Math.min(width, height) / 2;
            const innerRadius = outerRadius * 0.4;
            let points = '';
            for (let i = 0; i < 10; i++) {
                const radius = i % 2 === 0 ? outerRadius : innerRadius;
                const angle = (i * Math.PI / 5) - Math.PI / 2;
                const x = cx + radius * Math.cos(angle);
                const y = cy + radius * Math.sin(angle);
                points += `${x},${y} `;
            }
            path = `<polygon points="${points}" fill="${color}"/>`;
            break;
        case 'heart':
            const w = width;
            const h = height;
            path = `<path d="M ${w / 2} ${h * 0.9} 
                    C ${w / 2} ${h * 0.9}, ${w * 0.1} ${h * 0.5}, ${w * 0.1} ${h * 0.3}
                    C ${w * 0.1} ${h * 0.1}, ${w * 0.3} 0, ${w / 2} ${h * 0.2}
                    C ${w * 0.7} 0, ${w * 0.9} ${h * 0.1}, ${w * 0.9} ${h * 0.3}
                    C ${w * 0.9} ${h * 0.5}, ${w / 2} ${h * 0.9}, ${w / 2} ${h * 0.9} Z" 
                    fill="${color}"/>`;
            break;
        case 'diamond':
            path = `<polygon points="${width / 2},0 ${width},${height / 2} ${width / 2},${height} 0,${height / 2}" fill="${color}"/>`;
            break;
        case 'hexagon':
            const hw = width / 2;
            const hh = height / 2;
            const r = Math.min(hw, hh);
            let hexPoints = '';
            for (let i = 0; i < 6; i++) {
                const angle = (i * Math.PI / 3) - Math.PI / 2;
                const x = hw + r * Math.cos(angle);
                const y = hh + r * Math.sin(angle);
                hexPoints += `${x},${y} `;
            }
            path = `<polygon points="${hexPoints}" fill="${color}"/>`;
            break;
        default:
            path = `<rect width="${width}" height="${height}" fill="${color}"/>`;
    }

    return `<svg width="100%" height="100%" viewBox="${viewBox}" preserveAspectRatio="none" style="pointer-events: none;">${path}</svg>`;
}

// Show Shape Modal
function showShapeModal() {
    const modal = document.getElementById('shapeModal');
    modal.classList.add('active');
}

function closeShapeModal() {
    document.getElementById('shapeModal').classList.remove('active');
}

// Add Shape Element with specific type
function addShapeType(shapeType) {
    const element = {
        id: Date.now(),
        type: 'shape',
        shapeType: shapeType, // rectangle, square, circle, triangle, star, heart, diamond, hexagon, ellipse
        x: 150,
        y: 150,
        width: 150,
        height: 150,
        bgColor: '#007acc',
        rotation: 0,
        opacity: 1,
        borderRadius: 0,
        animation: createAnimationObject({
            type: 'none',
            duration: 1000,
            delay: 0,
            easing: 'ease-in-out',
            iterations: 1,
            direction: 'normal',
            fillMode: 'forwards',
            startTime: 0,
            x: 150,
            y: 150,
            startX: 150,
            startY: 150,
            endX: 150,
            endY: 150,
            startOpacity: 1,
            endOpacity: 1,
            startScale: 1,
            endScale: 1,
            startRotation: 0,
            endRotation: 0,
            effectType: 'none'
        })
    };

    // Adjust size for specific shapes
    if (shapeType === 'square' || shapeType === 'circle') {
        element.width = 150;
        element.height = 150;
    } else if (shapeType === 'star' || shapeType === 'heart') {
        element.width = 120;
        element.height = 120;
    }

    elements.push(element);
    selectElement(element);
    render();
    saveHistory();
    closeShapeModal();
}

// Legacy function for backward compatibility
function addShape() {
    addShapeType('rectangle');
}

// Get shape name in Vietnamese
function getShapeName(shapeType) {
    const names = {
        'rectangle': 'Chữ nhật',
        'square': 'Vuông',
        'circle': 'Tròn',
        'ellipse': 'Elip',
        'triangle': 'Tam giác',
        'star': 'Ngôi sao',
        'heart': 'Trái tim',
        'diamond': 'Kim cương',
        'hexagon': 'Lục giác'
    };
    return names[shapeType] || shapeType;
}

// Upload image to fill shape
function uploadShapeFillImage(elementId) {
    const input = document.createElement('input');
    input.type = 'file';
    input.accept = 'image/*';
    input.onchange = (e) => {
        const file = e.target.files[0];
        if (file) {
            const formData = new FormData();
            formData.append('image', file);

            fetch('api.php?action=upload', {
                method: 'POST',
                body: formData
            })
                .then(res => res.text().then(text => {
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        throw new Error('Server error: ' + text.substring(0, 100));
                    }
                }))
                .then(data => {
                    if (data.success) {
                        const element = elements.find(el => el.id === elementId);
                        if (element) {
                            element.fillImage = data.url;
                            render();
                            updateProperties();
                            saveHistory();
                        }
                    } else {
                        alert('❌ Upload thất bại: ' + (data.error || 'Lỗi không xác định'));
                    }
                })
                .catch(err => {
                    console.error('Upload error:', err);
                    alert('❌ Lỗi upload: ' + err.message);
                });
        }
    };
    input.click();
}

// Remove fill image from shape
function removeShapeFillImage(elementId) {
    const element = elements.find(el => el.id === elementId);
    if (element) {
        delete element.fillImage;
        render();
        updateProperties();
        saveHistory();
    }
}

// Add Image Element
function addImage() {
    document.getElementById('imageInput').click();
}

document.getElementById('imageInput').onchange = function (e) {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (event) {
        const element = {
            id: Date.now(),
            type: 'image',
            src: event.target.result,
            x: 100,
            y: 100,
            width: 200,
            height: 200,
            rotation: 0,
            opacity: 1,
            animation: createAnimationObject({
                type: 'none',
                duration: 1000,
                delay: 0,
                easing: 'ease-in-out',
                iterations: 1,
                direction: 'normal',
                fillMode: 'forwards',
                startTime: 0,
                x: 100,
                y: 100,
                startX: 100,
                startY: 100,
                endX: 100,
                endY: 100,
                startOpacity: 1,
                endOpacity: 1,
                startScale: 1,
                endScale: 1,
                startRotation: 0,
                endRotation: 0,
                effectType: 'none'
            })
        };
        elements.push(element);
        selectElement(element);
        render();
        saveHistory();
    };
    reader.readAsDataURL(file);
};

// Select Element
function selectElement(element) {
    selectedElement = element;
    render();
    updateProperties();
}

// Render Canvas
function render(force = false) {
    // Throttle render when not playing (except when forced)
    if (!force && !isPlaying) {
        const now = Date.now();
        if (now - lastRenderTime < RENDER_THROTTLE) {
            return;
        }
        lastRenderTime = now;
    }

    const canvas = document.getElementById('canvas');
    canvas.innerHTML = '';

    // Apply background
    applyCanvasBackground(canvas);

    // Render in reverse order so first element in array appears on top
    [...elements].reverse().forEach(el => {
        // Ensure font properties exist for text elements
        ensureFontProperties(el);

        const div = document.createElement('div');
        div.className = 'element';
        if (selectedElement && selectedElement.id === el.id) {
            div.classList.add('selected');
        }

        // Calculate animation state
        const anim = el.animation;
        const endTime = anim.startTime + anim.duration;

        // Check if element should be visible at current time
        // Element visible from startTime onwards (không ẩn sau khi kết thúc)
        const isVisible = animationTime >= anim.startTime;

        // Hide element if before start time
        if (!isVisible) {
            div.style.display = 'none';
            canvas.appendChild(div);
            return; // Skip rendering this element
        }

        // Calculate progress - clamp to [0, 1] and keep at 1 after animation ends
        let progress;
        if (animationTime < anim.startTime) {
            progress = 0;
        } else if (animationTime > endTime) {
            progress = 1; // Giữ ở vị trí cuối
        } else {
            progress = (animationTime - anim.startTime) / anim.duration;
        }

        const currentX = lerp(anim.startX, anim.endX, progress);
        const currentY = lerp(anim.startY, anim.endY, progress);
        const currentOpacity = lerp(anim.startOpacity, anim.endOpacity, progress);
        const currentScale = lerp(anim.startScale, anim.endScale, progress);
        const currentRotation = lerp(anim.startRotation, anim.endRotation, progress);

        div.style.left = currentX + 'px';
        div.style.top = currentY + 'px';
        div.style.width = el.width + 'px';
        div.style.height = el.height + 'px';
        div.style.opacity = currentOpacity;
        div.style.transform = `scale(${currentScale}) rotate(${currentRotation}deg)`;

        if (el.type === 'text') {
            // Apply text effects - check both textEffect and effectType
            const textEffect = el.animation.textEffect || el.animation.effectType;
            const params = el.animation.textParams || {};

            if (textEffect === 'typewriter') {
                const speed = params.speed || 2;
                const showCursor = params.cursor !== false;

                // Tính toán progress dựa trên độ dài text
                const textLength = el.content.length;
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
                const charCount = Math.ceil(el.content.length * adjustedProgress);
                div.textContent = el.content.substring(0, charCount);
                if (showCursor && adjustedProgress < 1) {
                    div.textContent += '|';
                }
            } else if (textEffect === 'wave') {
                const amplitude = params.amplitude || 20;
                const frequency = params.frequency || 2;
                const speed = params.speed || 2;
                div.innerHTML = '';
                const fragment = document.createDocumentFragment();
                el.content.split('').forEach((char, i) => {
                    const span = document.createElement('span');
                    span.textContent = char === ' ' ? '\u00A0' : char;
                    span.style.display = 'inline-block';
                    const offset = Math.sin((progress * Math.PI * speed) + (i * frequency * 0.5)) * amplitude;
                    span.style.transform = `translateY(${offset}px)`;
                    fragment.appendChild(span);
                });
                div.appendChild(fragment);
            } else if (textEffect === 'glitch') {
                const intensity = params.intensity || 5;
                const frequency = params.frequency || 0.5;
                const colorShift = params.colorShift !== false;
                div.textContent = el.content;
                if (Math.random() > (1 - frequency)) {
                    if (colorShift) {
                        div.style.textShadow = `${Math.random() * intensity - intensity / 2}px ${Math.random() * intensity - intensity / 2}px 0 rgba(255,0,0,0.7), ${Math.random() * intensity - intensity / 2}px ${Math.random() * intensity - intensity / 2}px 0 rgba(0,255,0,0.7)`;
                    } else {
                        const tx = Math.random() * intensity - intensity / 2;
                        const ty = Math.random() * intensity - intensity / 2;
                        div.style.transform += ` translate(${tx}px, ${ty}px)`;
                    }
                } else {
                    div.style.textShadow = 'none';
                }
            } else if (textEffect === 'neon') {
                const glowStrength = params.glowStrength || 20;
                const pulseSpeed = params.pulseSpeed || 1.5;
                const glowColor = params.glowColor || el.color;
                div.textContent = el.content;
                const glow = Math.sin(progress * Math.PI * pulseSpeed * 2) * glowStrength + glowStrength;
                div.style.textShadow = `0 0 ${glow}px ${glowColor}, 0 0 ${glow * 2}px ${glowColor}`;
            } else if (textEffect === 'rainbow') {
                const speed = params.speed || 3;
                const saturation = params.saturation || 100;
                const brightness = params.brightness || 100;
                div.innerHTML = '';
                const fragment = document.createDocumentFragment();
                el.content.split('').forEach((char, i) => {
                    const span = document.createElement('span');
                    span.textContent = char === ' ' ? '\u00A0' : char;
                    const hue = ((progress * 360 * speed) + (i * 30)) % 360;
                    span.style.color = `hsl(${hue}, ${saturation}%, ${brightness / 2}%)`;
                    fragment.appendChild(span);
                });
                div.appendChild(fragment);
            } else if (textEffect === 'blur') {
                const maxBlur = params.maxBlur || 20;
                const fadeIn = params.fadeIn !== false;
                div.textContent = el.content;
                const blurAmount = (1 - progress) * maxBlur;
                div.style.filter = `blur(${blurAmount}px)`;
                if (fadeIn) {
                    div.style.opacity = progress;
                }
            } else if (textEffect === 'shadow') {
                div.textContent = el.content;
                const shadowSize = Math.sin(progress * Math.PI * 2) * 10;
                div.style.textShadow = `${shadowSize}px ${shadowSize}px 10px rgba(0,0,0,0.5)`;
            } else if (textEffect === 'split') {
                div.innerHTML = '';
                el.content.split('').forEach((char, i) => {
                    const span = document.createElement('span');
                    span.textContent = char;
                    span.style.display = 'inline-block';
                    const charProgress = Math.max(0, Math.min(1, (progress - (i * 0.05)) * 2));
                    span.style.opacity = charProgress;
                    span.style.transform = `scale(${charProgress})`;
                    div.appendChild(span);
                });
            } else if (textEffect === 'bounce3d') {
                div.innerHTML = '';
                el.content.split('').forEach((char, i) => {
                    const span = document.createElement('span');
                    span.textContent = char;
                    span.style.display = 'inline-block';
                    const bounceY = Math.abs(Math.sin((progress * Math.PI * 3) + (i * 0.3))) * 20;
                    span.style.transform = `translateY(-${bounceY}px) rotateX(${bounceY}deg)`;
                    div.appendChild(span);
                });
            } else if (textEffect === 'rotate3d') {
                div.innerHTML = '';
                el.content.split('').forEach((char, i) => {
                    const span = document.createElement('span');
                    span.textContent = char;
                    span.style.display = 'inline-block';
                    const charProgress = Math.max(0, Math.min(1, (progress - (i * 0.05)) * 2));
                    const rotateY = (1 - charProgress) * 180;
                    span.style.transform = `rotateY(${rotateY}deg)`;
                    span.style.opacity = charProgress;
                    div.appendChild(span);
                });
            } else if (textEffect === 'flicker') {
                div.textContent = el.content;
                const flickerOpacity = Math.random() > 0.1 ? 1 : 0.3;
                div.style.opacity = flickerOpacity;
            } else if (textEffect === 'zoom') {
                div.textContent = el.content;
                const zoomScale = 1 + Math.sin(progress * Math.PI * 4) * 0.15;
                div.style.transform = `scale(${zoomScale})`;
            } else if (textEffect === 'wiggle') {
                div.innerHTML = '';
                el.content.split('').forEach((char, i) => {
                    const span = document.createElement('span');
                    span.textContent = char;
                    span.style.display = 'inline-block';
                    const wiggleX = Math.sin((progress * Math.PI * 6) + (i * 0.8)) * 3;
                    const wiggleY = Math.cos((progress * Math.PI * 6) + (i * 0.8)) * 3;
                    span.style.transform = `translate(${wiggleX}px, ${wiggleY}px)`;
                    div.appendChild(span);
                });
            } else if (textEffect === 'colorShift') {
                div.innerHTML = '';
                el.content.split('').forEach((char, i) => {
                    const span = document.createElement('span');
                    span.textContent = char;
                    const hue = ((progress * 360 * 2) + (i * 20)) % 360;
                    span.style.color = `hsl(${hue}, 80%, 60%)`;
                    div.appendChild(span);
                });
            } else if (textEffect === 'float') {
                div.innerHTML = '';
                el.content.split('').forEach((char, i) => {
                    const span = document.createElement('span');
                    span.textContent = char;
                    span.style.display = 'inline-block';
                    const floatY = Math.sin((progress * Math.PI * 2) + (i * 0.4)) * 8;
                    span.style.transform = `translateY(${floatY}px)`;
                    div.appendChild(span);
                });
            } else if (textEffect === 'vibrate') {
                div.textContent = el.content;
                const vibrateX = (Math.random() - 0.5) * 4;
                const vibrateY = (Math.random() - 0.5) * 4;
                div.style.transform = `translate(${vibrateX}px, ${vibrateY}px)`;
            } else if (textEffect === 'glow') {
                div.textContent = el.content;
                const glowIntensity = (Math.sin(progress * Math.PI * 3) + 1) * 15;
                div.style.textShadow = `0 0 ${glowIntensity}px ${el.color}, 0 0 ${glowIntensity * 2}px ${el.color}, 0 0 ${glowIntensity * 3}px ${el.color}`;
            } else if (textEffect === 'skew') {
                div.innerHTML = '';
                el.content.split('').forEach((char, i) => {
                    const span = document.createElement('span');
                    span.textContent = char;
                    span.style.display = 'inline-block';
                    const skewX = Math.sin((progress * Math.PI * 4) + (i * 0.5)) * 15;
                    span.style.transform = `skewX(${skewX}deg)`;
                    div.appendChild(span);
                });
            } else if (textEffect === 'flip3d') {
                div.textContent = el.content;
                const flipAngle = (progress * 360) % 360;
                div.style.transform = `rotateY(${flipAngle}deg)`;
            } else if (textEffect === 'matrix') {
                div.innerHTML = '';
                const chars = '01アイウエオカキクケコ';
                el.content.split('').forEach((char, i) => {
                    const span = document.createElement('span');
                    if (Math.random() > 0.95) {
                        span.textContent = chars[Math.floor(Math.random() * chars.length)];
                    } else {
                        span.textContent = char;
                    }
                    span.style.color = '#00ff00';
                    span.style.textShadow = '0 0 5px #00ff00';
                    div.appendChild(span);
                });
            } else if (textEffect === 'fire') {
                div.textContent = el.content;
                const fireColors = ['#ff0000', '#ff4500', '#ff8c00', '#ffd700', '#ffff00'];
                const colorIndex = Math.floor((progress * fireColors.length * 3) % fireColors.length);
                div.style.color = fireColors[colorIndex];
                const fireGlow = Math.sin(progress * Math.PI * 8) * 10 + 15;
                div.style.textShadow = `0 0 ${fireGlow}px ${fireColors[colorIndex]}, 0 -5px ${fireGlow * 2}px ${fireColors[colorIndex]}`;
                const fireShake = (Math.random() - 0.5) * 2;
                div.style.transform = `translateY(${fireShake}px)`;
            } else if (textEffect === 'electric') {
                div.textContent = el.content;
                if (Math.random() > 0.8) {
                    const electricColors = ['#00ffff', '#0080ff', '#ffffff'];
                    const color = electricColors[Math.floor(Math.random() * electricColors.length)];
                    div.style.color = color;
                    div.style.textShadow = `0 0 10px ${color}, ${Math.random() * 10 - 5}px ${Math.random() * 10 - 5}px 20px ${color}`;
                } else {
                    div.style.color = el.color;
                    div.style.textShadow = 'none';
                }
            } else {
                div.textContent = el.content;
            }

            div.style.fontSize = el.fontSize + 'px';
            div.style.fontFamily = el.fontFamily || 'Arial';
            div.style.fontWeight = el.fontWeight || 'normal';
            div.style.fontStyle = el.fontStyle || 'normal';
            div.style.textDecoration = el.textDecoration || 'none';
            div.style.color = el.color;
            div.style.backgroundColor = el.bgColor;
            div.style.whiteSpace = 'pre-wrap'; // Cho phép xuống dòng
            div.style.wordWrap = 'break-word'; // Ngắt từ dài
            div.style.overflowWrap = 'break-word'; // Ngắt từ dài (modern)
            div.style.overflow = 'hidden'; // Ẩn phần tràn
            div.style.textOverflow = 'ellipsis'; // Hiển thị ... nếu quá dài
            div.style.display = 'flex';
            div.style.alignItems = 'center';
            div.style.justifyContent = 'center';
        } else if (el.type === 'shape') {
            const shapeType = el.shapeType || 'rectangle';

            // If shape has fill image, use it
            if (el.fillImage) {
                if (shapeType === 'rectangle' || shapeType === 'square') {
                    div.style.backgroundImage = `url(${el.fillImage})`;
                    div.style.backgroundSize = 'cover';
                    div.style.backgroundPosition = 'center';
                    div.style.borderRadius = el.borderRadius + 'px';
                } else if (shapeType === 'circle' || shapeType === 'ellipse') {
                    div.style.backgroundImage = `url(${el.fillImage})`;
                    div.style.backgroundSize = 'cover';
                    div.style.backgroundPosition = 'center';
                    div.style.borderRadius = '50%';
                } else {
                    // Use SVG with clip-path for complex shapes
                    const svg = createShapeSVGWithImage(shapeType, el.width, el.height, el.fillImage);
                    div.innerHTML = svg;
                    div.style.overflow = 'hidden';
                }
            } else {
                // No fill image, use background color
                if (shapeType === 'rectangle' || shapeType === 'square') {
                    div.style.backgroundColor = el.bgColor;
                    div.style.borderRadius = el.borderRadius + 'px';
                } else if (shapeType === 'circle') {
                    div.style.backgroundColor = el.bgColor;
                    div.style.borderRadius = '50%';
                } else if (shapeType === 'ellipse') {
                    div.style.backgroundColor = el.bgColor;
                    div.style.borderRadius = '50%';
                } else {
                    // Use SVG for complex shapes
                    const svg = createShapeSVG(shapeType, el.width, el.height, el.bgColor);
                    div.innerHTML = svg;
                    div.style.overflow = 'visible';
                }
            }
        } else if (el.type === 'image') {
            // Use img tag for GIF animation support
            const img = document.createElement('img');
            img.src = el.src;
            img.style.width = '100%';
            img.style.height = '100%';
            img.style.objectFit = 'cover';
            img.style.objectPosition = 'center';
            img.style.pointerEvents = 'none'; // Allow parent div to handle events
            img.draggable = false;
            div.appendChild(img);
        }

        div.onclick = (e) => {
            e.stopPropagation();
            selectElement(el);
        };

        // Double-click to edit text
        if (el.type === 'text') {
            div.ondblclick = (e) => {
                if (isPlaying) return;
                e.preventDefault();
                e.stopPropagation();

                // Make div editable
                div.contentEditable = true;
                div.style.outline = '2px solid #00d4ff';
                div.style.cursor = 'text';
                div.focus();

                // Select all text
                const range = document.createRange();
                range.selectNodeContents(div);
                const sel = window.getSelection();
                sel.removeAllRanges();
                sel.addRange(range);

                // Handle blur (when user clicks outside)
                const onBlur = () => {
                    div.contentEditable = false;
                    div.style.outline = '';
                    div.style.cursor = 'move';

                    // Update content
                    el.content = div.textContent || '';

                    // Update properties panel
                    updateProperties();

                    // Re-render to apply text effects
                    render();
                    saveHistory();

                    div.removeEventListener('blur', onBlur);
                };

                div.addEventListener('blur', onBlur);

                // Handle Enter key to finish editing
                const onKeyDown = (e) => {
                    if (e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        div.blur();
                    }
                    if (e.key === 'Escape') {
                        // Cancel editing - restore original content
                        div.textContent = el.content;
                        div.blur();
                    }
                };

                div.addEventListener('keydown', onKeyDown);
            };
        }

        // Make draggable
        div.onmousedown = (e) => {
            if (isPlaying) return;
            // Don't drag if in edit mode
            if (div.contentEditable === 'true') return;
            // Allow drag if clicking on div or its SVG children (for shapes)
            if (e.target !== div && !div.contains(e.target)) return; // Ignore if clicking outside
            if (e.target.classList && e.target.classList.contains('resize-handle')) return; // Ignore resize handles
            if (e.target.classList && e.target.classList.contains('rotate-handle')) return; // Ignore rotate handle
            e.preventDefault();
            e.stopPropagation();

            selectElement(el);

            const startX = e.clientX;
            const startY = e.clientY;
            const elemStartX = el.animation.startX;
            const elemStartY = el.animation.startY;

            const onMouseMove = (e) => {
                const dx = e.clientX - startX;
                const dy = e.clientY - startY;
                const newX = snapToGrid(elemStartX + dx);
                const newY = snapToGrid(elemStartY + dy);

                // Update both start and end positions so element stays in place
                el.animation.startX = newX;
                el.animation.startY = newY;
                el.animation.endX = newX;
                el.animation.endY = newY;
                el.x = newX;
                el.y = newY;

                render();
                updateProperties();
            };

            const onMouseUp = () => {
                document.removeEventListener('mousemove', onMouseMove);
                document.removeEventListener('mouseup', onMouseUp);
                saveHistory();
            };

            document.addEventListener('mousemove', onMouseMove);
            document.addEventListener('mouseup', onMouseUp);
        };

        // Add resize handles if selected
        if (selectedElement && selectedElement.id === el.id && !isPlaying) {
            // 8 resize handles
            const handles = ['nw', 'n', 'ne', 'e', 'se', 's', 'sw', 'w'];
            handles.forEach(pos => {
                const handle = document.createElement('div');
                handle.className = `resize-handle ${pos}`;
                handle.onmousedown = (e) => createResizeHandler(e, el, pos);
                div.appendChild(handle);
            });

            // Rotate handle
            const rotateLine = document.createElement('div');
            rotateLine.className = 'rotate-line';
            div.appendChild(rotateLine);

            const rotateHandle = document.createElement('div');
            rotateHandle.className = 'rotate-handle';
            rotateHandle.onmousedown = (e) => createRotateHandler(e, el);
            div.appendChild(rotateHandle);
        }

        canvas.appendChild(div);
    });

    renderLayers();
}

// Create Resize Handler
function createResizeHandler(e, el, position) {
    e.preventDefault();
    e.stopPropagation();

    const startX = e.clientX;
    const startY = e.clientY;
    const startWidth = el.width;
    const startHeight = el.height;
    const startPosX = el.animation.startX;
    const startPosY = el.animation.startY;
    const startFontSize = el.fontSize || 32;

    const onMouseMove = (e) => {
        const dx = e.clientX - startX;
        const dy = e.clientY - startY;

        let newWidth = startWidth;
        let newHeight = startHeight;
        let newX = startPosX;
        let newY = startPosY;

        // Calculate new dimensions based on handle position
        if (position.includes('e')) {
            newWidth = Math.max(20, startWidth + dx);
        }
        if (position.includes('w')) {
            newWidth = Math.max(20, startWidth - dx);
            newX = startPosX + (startWidth - newWidth);
        }
        if (position.includes('s')) {
            newHeight = Math.max(20, startHeight + dy);
        }
        if (position.includes('n')) {
            newHeight = Math.max(20, startHeight - dy);
            newY = startPosY + (startHeight - newHeight);
        }

        // Apply snap to grid
        if (snapEnabled) {
            newWidth = Math.round(newWidth / GRID_SIZE) * GRID_SIZE;
            newHeight = Math.round(newHeight / GRID_SIZE) * GRID_SIZE;
        }

        el.width = newWidth;
        el.height = newHeight;
        el.animation.startX = newX;
        el.animation.startY = newY;
        el.x = newX;
        el.y = newY;

        // Auto-adjust font size for text elements
        if (el.type === 'text' && autoResizeFontEnabled) {
            // Calculate scale factor based on width change
            const scaleFactor = newWidth / startWidth;
            let newFontSize = Math.round(startFontSize * scaleFactor);

            // Limit font size between 8 and 200
            newFontSize = Math.max(8, Math.min(200, newFontSize));

            el.fontSize = newFontSize;
        }

        render();
        updateProperties();
    };

    const onMouseUp = () => {
        document.removeEventListener('mousemove', onMouseMove);
        document.removeEventListener('mouseup', onMouseUp);
        saveHistory();
    };

    document.addEventListener('mousemove', onMouseMove);
    document.addEventListener('mouseup', onMouseUp);
}

// Create Rotate Handler
function createRotateHandler(e, el) {
    e.preventDefault();
    e.stopPropagation();

    const rect = e.target.parentElement.getBoundingClientRect();
    const centerX = rect.left + rect.width / 2;
    const centerY = rect.top + rect.height / 2;
    const startAngle = Math.atan2(e.clientY - centerY, e.clientX - centerX) * 180 / Math.PI;
    const startRotation = el.animation.startRotation || 0;

    const onMouseMove = (e) => {
        const currentAngle = Math.atan2(e.clientY - centerY, e.clientX - centerX) * 180 / Math.PI;
        let newRotation = startRotation + (currentAngle - startAngle);

        // Snap to 15 degree increments if shift is held
        if (e.shiftKey) {
            newRotation = Math.round(newRotation / 15) * 15;
        }

        el.animation.startRotation = newRotation;
        el.animation.endRotation = newRotation;
        el.rotation = newRotation;

        render();
        updateProperties();
    };

    const onMouseUp = () => {
        document.removeEventListener('mousemove', onMouseMove);
        document.removeEventListener('mouseup', onMouseUp);
        saveHistory();
    };

    document.addEventListener('mousemove', onMouseMove);
    document.addEventListener('mouseup', onMouseUp);
}

// Render Layers List
let draggedLayerIndex = null;

function renderLayers() {
    const list = document.getElementById('layersList');
    list.innerHTML = '';

    elements.forEach((el, index) => {
        const item = document.createElement('div');
        item.className = 'layer-item';
        if (selectedElement && selectedElement.id === el.id) {
            item.classList.add('active');
        }

        // Make draggable
        item.draggable = true;
        item.dataset.index = index;
        item.dataset.id = el.id;

        const name = el.type === 'text' ? `Chữ: ${el.content.substring(0, 15)}` :
            el.type === 'shape' ? 'Hình' : 'Ảnh';

        const nameSpan = document.createElement('span');
        nameSpan.style.cursor = 'move';
        nameSpan.style.userSelect = 'none';
        nameSpan.style.pointerEvents = 'none'; // Prevent blocking drag events
        nameSpan.textContent = `☰ ${name}`;

        const deleteBtn = document.createElement('button');
        deleteBtn.textContent = '🗑️';
        deleteBtn.style.padding = '4px 8px';
        deleteBtn.style.fontSize = '12px';
        deleteBtn.style.pointerEvents = 'auto'; // Allow button clicks
        deleteBtn.onclick = (e) => {
            e.stopPropagation();
            deleteElement(el.id);
        };

        item.appendChild(nameSpan);
        item.appendChild(deleteBtn);

        item.onclick = (e) => {
            if (e.target !== deleteBtn) {
                selectElement(el);
            }
        };

        // Drag events
        item.addEventListener('dragstart', (e) => {
            console.log('🎯 Drag start:', index, name);
            draggedLayerIndex = index;
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', index.toString());
            setTimeout(() => {
                item.classList.add('dragging');
            }, 0);
        });

        item.addEventListener('dragend', (e) => {
            console.log('🏁 Drag end');
            item.classList.remove('dragging');
            document.querySelectorAll('.layer-item').forEach(i => {
                i.classList.remove('drag-over');
            });
            draggedLayerIndex = null;
        });

        item.addEventListener('dragover', (e) => {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';

            if (draggedLayerIndex !== null && draggedLayerIndex !== index) {
                item.classList.add('drag-over');
            }
        });

        item.addEventListener('dragleave', (e) => {
            item.classList.remove('drag-over');
        });

        item.addEventListener('drop', (e) => {
            e.preventDefault();
            e.stopPropagation();

            console.log('📦 Drop:', draggedLayerIndex, '→', index);

            item.classList.remove('drag-over');

            if (draggedLayerIndex === null || draggedLayerIndex === index) return;

            // Reorder elements array
            const [movedElement] = elements.splice(draggedLayerIndex, 1);
            elements.splice(index, 0, movedElement);

            console.log('✅ Reordered! New order:', elements.map(e => e.type));

            // Re-render
            render();
            saveHistory();
        });

        list.appendChild(item);
    });

    // Also render timeline tracks
    renderTimelineTracks();
}

// Render Timeline Tracks (CapCut style)
function renderTimelineTracks() {
    const tracks = document.getElementById('timelineTracks');
    const ruler = document.getElementById('timelineRuler');
    const duration = parseFloat(document.getElementById('duration').value) * 1000;
    const pixelsPerSecond = 100; // 100px = 1 second

    // Clear existing (except playhead)
    const playhead = document.getElementById('playhead');
    tracks.innerHTML = '';
    tracks.appendChild(playhead);
    ruler.innerHTML = '';

    // Render ruler markers
    const totalWidth = (duration / 1000) * pixelsPerSecond;
    for (let i = 0; i <= duration / 1000; i++) {
        const marker = document.createElement('div');
        marker.className = 'timeline-marker';
        marker.style.left = (i * pixelsPerSecond + 105) + 'px'; // +105 for label width
        marker.textContent = i + 's';
        ruler.appendChild(marker);
    }

    // Render tracks for each element
    elements.forEach((el, index) => {
        const track = document.createElement('div');
        track.className = 'timeline-track';

        // Track label
        const label = document.createElement('div');
        label.className = 'track-label';
        const name = el.type === 'text' ? el.content.substring(0, 10) :
            el.type === 'shape' ? 'Hình' : 'Ảnh';
        label.textContent = name;
        label.title = el.type === 'text' ? el.content : name;
        track.appendChild(label);

        // Track content
        const content = document.createElement('div');
        content.className = 'track-content';

        // Clip
        const clip = document.createElement('div');
        clip.className = 'timeline-clip';
        if (selectedElement && selectedElement.id === el.id) {
            clip.classList.add('selected');
        }

        const anim = el.animation;
        const startPos = (anim.startTime / 1000) * pixelsPerSecond;
        const clipWidth = (anim.duration / 1000) * pixelsPerSecond;

        clip.style.left = startPos + 'px';
        clip.style.width = clipWidth + 'px';

        // Display name and duration
        const startTime = (anim.startTime / 1000).toFixed(1);
        const endTime = ((anim.startTime + anim.duration) / 1000).toFixed(1);
        const clipText = document.createElement('span');
        clipText.style.pointerEvents = 'none';
        clipText.textContent = `${name} (${startTime}s - ${endTime}s)`;
        clip.appendChild(clipText);

        // Tooltip
        clip.title = `Bắt đầu: ${startTime}s\nKết thúc: ${endTime}s\nThời lượng: ${(anim.duration / 1000).toFixed(1)}s`;

        // Add resize handles
        const leftHandle = document.createElement('div');
        leftHandle.className = 'clip-handle left';

        // Left handle - resize start time
        leftHandle.onmousedown = (e) => {
            e.preventDefault();
            e.stopPropagation();

            const startX = e.clientX;
            const startLeft = parseFloat(clip.style.left);
            const startWidth = parseFloat(clip.style.width);

            const onMouseMove = (e) => {
                const dx = e.clientX - startX;
                const newLeft = Math.max(0, startLeft + dx);
                const newWidth = Math.max(20, startWidth - dx); // Min 20px

                clip.style.left = newLeft + 'px';
                clip.style.width = newWidth + 'px';

                el.animation.startTime = (newLeft / pixelsPerSecond) * 1000;
                el.animation.duration = (newWidth / pixelsPerSecond) * 1000;

                updateProperties();
            };

            const onMouseUp = () => {
                document.removeEventListener('mousemove', onMouseMove);
                document.removeEventListener('mouseup', onMouseUp);
                saveHistory();
            };

            document.addEventListener('mousemove', onMouseMove);
            document.addEventListener('mouseup', onMouseUp);
        };

        clip.appendChild(leftHandle);

        const rightHandle = document.createElement('div');
        rightHandle.className = 'clip-handle right';

        // Right handle - resize duration
        rightHandle.onmousedown = (e) => {
            e.preventDefault();
            e.stopPropagation();

            const startX = e.clientX;
            const startWidth = parseFloat(clip.style.width);

            const onMouseMove = (e) => {
                const dx = e.clientX - startX;
                const newWidth = Math.max(20, startWidth + dx); // Min 20px

                clip.style.width = newWidth + 'px';
                el.animation.duration = (newWidth / pixelsPerSecond) * 1000;

                updateProperties();
            };

            const onMouseUp = () => {
                document.removeEventListener('mousemove', onMouseMove);
                document.removeEventListener('mouseup', onMouseUp);
                saveHistory();
            };

            document.addEventListener('mousemove', onMouseMove);
            document.addEventListener('mouseup', onMouseUp);
        };

        clip.appendChild(rightHandle);

        // Click to select
        clip.onclick = (e) => {
            if (e.target.classList.contains('clip-handle')) return;
            e.stopPropagation();
            selectElement(el);
        };

        // Drag to move (middle of clip)
        clip.onmousedown = (e) => {
            if (e.target.classList.contains('clip-handle')) return;
            e.preventDefault();
            e.stopPropagation();

            const startX = e.clientX;
            const startLeft = parseFloat(clip.style.left);

            const onMouseMove = (e) => {
                const dx = e.clientX - startX;
                const newLeft = Math.max(0, startLeft + dx);
                clip.style.left = newLeft + 'px';
                el.animation.startTime = (newLeft / pixelsPerSecond) * 1000;

                updateProperties();
            };

            const onMouseUp = () => {
                document.removeEventListener('mousemove', onMouseMove);
                document.removeEventListener('mouseup', onMouseUp);
                saveHistory();
            };

            document.addEventListener('mousemove', onMouseMove);
            document.addEventListener('mouseup', onMouseUp);
        };

        content.appendChild(clip);
        track.appendChild(content);
        tracks.appendChild(track);
    });
}

// Delete Element
function deleteElement(id) {
    elements = elements.filter(el => el.id !== id);
    if (selectedElement && selectedElement.id === id) {
        selectedElement = null;
    }
    render();
    updateProperties();
    saveHistory();
}

// Canvas Background Functions
function applyCanvasBackground(canvas) {
    if (canvasBackground.type === 'color') {
        canvas.style.background = canvasBackground.color;
    } else if (canvasBackground.type === 'gradient') {
        const grad = canvasBackground.gradient;
        if (grad.type === 'linear') {
            canvas.style.background = `linear-gradient(${grad.angle}deg, ${grad.colors.join(', ')})`;
        } else if (grad.type === 'radial') {
            canvas.style.background = `radial-gradient(circle, ${grad.colors.join(', ')})`;
        }
    } else if (canvasBackground.type === 'image' && canvasBackground.image) {
        canvas.style.backgroundImage = `url(${canvasBackground.image})`;
        canvas.style.backgroundSize = 'cover';
        canvas.style.backgroundPosition = 'center';
    }
}

function setBackgroundColor(color) {
    canvasBackground.type = 'color';
    canvasBackground.color = color;
    render(true);
    saveHistory();
}

function setBackgroundGradient(type, angle, colors) {
    canvasBackground.type = 'gradient';
    canvasBackground.gradient = { type, angle, colors };
    render(true);
    saveHistory();
}

function setBackgroundImage(imageUrl) {
    canvasBackground.type = 'image';
    canvasBackground.image = imageUrl;
    render(true);
    saveHistory();
}

function uploadBackgroundImage() {
    const input = document.createElement('input');
    input.type = 'file';
    input.accept = 'image/*';
    input.onchange = (e) => {
        const file = e.target.files[0];
        if (file) {
            const formData = new FormData();
            formData.append('image', file);

            fetch('api.php?action=upload', {
                method: 'POST',
                body: formData
            })
                .then(res => {
                    // Debug: Log response text
                    return res.text().then(text => {
                        console.log('Response text:', text);
                        try {
                            return JSON.parse(text);
                        } catch (e) {
                            console.error('JSON parse error:', e);
                            console.error('Response was:', text);
                            throw new Error('Server trả về không phải JSON: ' + text.substring(0, 100));
                        }
                    });
                })
                .then(data => {
                    if (data.success) {
                        setBackgroundImage(data.url);
                        closeBackgroundModal();
                        console.log('✅ Upload ảnh nền thành công!');
                    } else {
                        alert('❌ Upload thất bại: ' + (data.error || 'Lỗi không xác định'));
                    }
                })
                .catch(err => {
                    console.error('Upload error:', err);
                    alert('❌ Lỗi upload: ' + err.message);
                });
        }
    };
    input.click();
}

function showBackgroundPanel() {
    const panel = document.getElementById('backgroundPanel');
    if (panel) {
        panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
    }
}

// Apply Effect Preset
// Debounce for effect changes
let effectChangeTimeout = null;
let isApplyingEffect = false;
let currentEffectTab = 'general'; // Track current tab

// Switch between effect tabs
function switchEffectTab(tab) {
    currentEffectTab = tab;

    // Update tab buttons
    const tabGeneral = document.getElementById('tabGeneral');
    const tabText = document.getElementById('tabText');

    if (tabGeneral) {
        tabGeneral.style.background = tab === 'general' ? '#007acc' : '#3c3c3c';
    }
    if (tabText) {
        tabText.style.background = tab === 'text' ? '#007acc' : '#3c3c3c';
    }

    // Update effect grid
    const effectGrid = document.getElementById('effectGrid');
    if (!effectGrid) return;

    const currentEffect = selectedElement.animation.textEffect || selectedElement.animation.effectType || 'none';
    let html = '';

    if (tab === 'general') {
        // Show general effects
        for (const [key, effect] of Object.entries(animationEffects)) {
            const activeClass = currentEffect === key ? 'active' : '';
            html += `<button class="effect-btn ${activeClass}" onclick="applyEffect('${key}')">${effect.name}</button>`;
        }
    } else if (tab === 'text') {
        // Show text effects
        for (const [key, effect] of Object.entries(textEffects)) {
            const activeClass = currentEffect === key ? 'active' : '';
            html += `<button class="effect-btn ${activeClass}" onclick="applyTextEffect('${key}')">${effect.name}</button>`;
        }
    }

    effectGrid.innerHTML = html;

    // Show text effect parameters section if on text tab
    updateTextEffectParams();
}

function applyEffect(effectKey) {
    if (!selectedElement) return;

    const effect = animationEffects[effectKey];
    if (effect) {
        // Preserve important properties before reset
        const preservedProps = {
            startTime: selectedElement.animation.startTime || 0,
            duration: selectedElement.animation.duration || 1000,
            delay: selectedElement.animation.delay || 0
        };

        // Clear ALL previous effect properties
        delete selectedElement.animation.effectType;
        delete selectedElement.animation.textEffect;

        // Reset to default state first
        selectedElement.animation.startX = selectedElement.x;
        selectedElement.animation.startY = selectedElement.y;
        selectedElement.animation.endX = selectedElement.x;
        selectedElement.animation.endY = selectedElement.y;
        selectedElement.animation.startOpacity = 1;
        selectedElement.animation.endOpacity = 1;
        selectedElement.animation.startScale = 1;
        selectedElement.animation.endScale = 1;
        selectedElement.animation.startRotation = 0;
        selectedElement.animation.endRotation = 0;

        // Apply new effect
        effect.apply(selectedElement);

        // Restore preserved properties
        selectedElement.animation.startTime = preservedProps.startTime;

        // Set effectType for tracking (đảm bảo lưu cả type và effectType)
        selectedElement.animation.type = effectKey;
        selectedElement.animation.effectType = effectKey;

        // Ensure all required properties exist
        if (!selectedElement.animation.easing) selectedElement.animation.easing = 'ease-in-out';
        if (!selectedElement.animation.iterations) selectedElement.animation.iterations = 1;
        if (!selectedElement.animation.direction) selectedElement.animation.direction = 'normal';
        if (!selectedElement.animation.fillMode) selectedElement.animation.fillMode = 'forwards';

        render(true); // Force render

        // Only update active button, don't rebuild entire panel
        updateEffectButtonsActive(effectKey);

        // Debounce history saving
        clearTimeout(effectChangeTimeout);
        effectChangeTimeout = setTimeout(() => {
            saveHistory();
        }, 500);
    }
}

// Apply text effect
function applyTextEffect(effectKey) {
    if (!selectedElement || selectedElement.type !== 'text') return;

    const effect = textEffects[effectKey];
    if (effect) {
        // Preserve important properties before reset
        const preservedProps = {
            startTime: selectedElement.animation.startTime || 0,
            duration: selectedElement.animation.duration || 1000,
            delay: selectedElement.animation.delay || 0,
            textParams: selectedElement.animation.textParams // Giữ lại textParams cũ
        };

        // Clear ALL previous effect properties
        delete selectedElement.animation.effectType;
        delete selectedElement.animation.textEffect;

        // Reset to default state first
        selectedElement.animation.startX = selectedElement.x;
        selectedElement.animation.startY = selectedElement.y;
        selectedElement.animation.endX = selectedElement.x;
        selectedElement.animation.endY = selectedElement.y;
        selectedElement.animation.startOpacity = 1;
        selectedElement.animation.endOpacity = 1;
        selectedElement.animation.startScale = 1;
        selectedElement.animation.endScale = 1;
        selectedElement.animation.startRotation = 0;
        selectedElement.animation.endRotation = 0;

        // Apply new effect
        effect.apply(selectedElement);

        // Restore preserved properties
        selectedElement.animation.startTime = preservedProps.startTime;

        // Merge textParams: giữ lại giá trị cũ nếu có, chỉ thêm params mới
        if (preservedProps.textParams && effect.params) {
            const oldParams = preservedProps.textParams;
            const newParams = selectedElement.animation.textParams || {};

            // Merge: ưu tiên giá trị cũ nếu key trùng
            for (const key in effect.params) {
                if (oldParams[key] !== undefined) {
                    newParams[key] = oldParams[key]; // Giữ giá trị cũ
                }
            }
            selectedElement.animation.textParams = newParams;
        }

        // Set effectType for tracking
        selectedElement.animation.type = effectKey;
        selectedElement.animation.effectType = effectKey;

        // Ensure all required properties exist
        if (!selectedElement.animation.easing) selectedElement.animation.easing = 'ease-in-out';
        if (!selectedElement.animation.iterations) selectedElement.animation.iterations = 1;
        if (!selectedElement.animation.direction) selectedElement.animation.direction = 'normal';
        if (!selectedElement.animation.fillMode) selectedElement.animation.fillMode = 'forwards';

        render(true); // Force render

        // Update text effect parameters section
        updateTextEffectParams();

        // Debounce history saving
        clearTimeout(effectChangeTimeout);
        effectChangeTimeout = setTimeout(() => {
            saveHistory();
        }, 500);
    }
}

// Update text effect parameters section
function updateTextEffectParams() {
    const paramsContainer = document.getElementById('textEffectParams');
    if (!paramsContainer) return;

    if (!selectedElement || selectedElement.type !== 'text') {
        paramsContainer.innerHTML = '';
        return;
    }

    const textEffect = selectedElement.animation.textEffect || selectedElement.animation.effectType;

    if (!textEffect || !textEffects[textEffect] || !textEffects[textEffect].params) {
        paramsContainer.innerHTML = '';
        return;
    }

    const params = textEffects[textEffect].params;
    const currentParams = selectedElement.animation.textParams || {};

    let html = `
        <div class="prop-group" style="background: #2d2d30; padding: 10px; border-radius: 4px; border: 1px solid #00d4ff; margin-top: 10px;">
            <label style="color: #00d4ff; font-weight: bold;">✨ THÔNG SỐ HIỆU ỨNG</label>
    `;

    for (const [key, param] of Object.entries(params)) {
        const value = currentParams[key] !== undefined ? currentParams[key] : param.default;

        if (param.type === 'color') {
            html += `<label>${param.label}: <input type="color" id="textParam_${key}" value="${value}" onchange="updateTextParam('${key}', this.value)"></label>`;
        } else if (param.type === 'checkbox') {
            html += `<label><input type="checkbox" id="textParam_${key}" ${value ? 'checked' : ''} onchange="updateTextParam('${key}', this.checked)"> ${param.label}</label>`;
        } else {
            html += `<label>${param.label}: <input type="range" id="textParam_${key}" min="${param.min}" max="${param.max}" step="${param.step}" value="${value}" oninput="updateTextParam('${key}', this.value)"> <span id="textParam_${key}_value">${value}</span></label>`;
        }
    }

    html += `</div>`;
    paramsContainer.innerHTML = html;
}

// Update text parameter value
function updateTextParam(key, value) {
    if (!selectedElement || !selectedElement.animation.textParams) return;

    // Convert value to appropriate type
    const textEffect = selectedElement.animation.textEffect || selectedElement.animation.effectType;
    const param = textEffects[textEffect]?.params[key];

    if (param) {
        if (param.type === 'checkbox') {
            selectedElement.animation.textParams[key] = value;
        } else if (param.type === 'color') {
            selectedElement.animation.textParams[key] = value;
        } else {
            selectedElement.animation.textParams[key] = parseFloat(value);
            // Update display value
            const valueSpan = document.getElementById(`textParam_${key}_value`);
            if (valueSpan) valueSpan.textContent = value;
        }
    }

    render();

    // Debounce history saving
    clearTimeout(propertyTimeout);
    propertyTimeout = setTimeout(() => {
        saveHistory();
    }, 500);
}

// Update only effect buttons active state (without rebuilding panel)
function updateEffectButtonsActive(activeKey) {
    const buttons = document.querySelectorAll('.effect-btn');
    buttons.forEach(btn => {
        // Remove active from all
        btn.classList.remove('active');

        // Find which effect this button represents
        const btnText = btn.textContent.trim();
        for (const [key, effect] of Object.entries(animationEffects)) {
            if (effect.name === btnText && key === activeKey) {
                btn.classList.add('active');
                break;
            }
        }
    });
}

// Update Properties Panel
function updateProperties() {
    const panel = document.getElementById('propertiesPanel');

    if (!selectedElement) {
        panel.innerHTML = '<p style="color: #888;">Chọn một phần tử để chỉnh sửa</p>';
        return;
    }

    // Save scroll position
    const scrollTop = panel.scrollTop;

    const el = selectedElement;
    const anim = el.animation;
    // Check both effectType and textEffect for current effect
    const currentEffect = anim.textEffect || anim.effectType || 'none';

    let html = `
        <div class="prop-group">
            <label style="color: #007acc; font-weight: bold; font-size: 14px;">🎭 HIỆU ỨNG</label>
            <div style="display: flex; gap: 5px; margin-bottom: 8px;">
                <button id="tabGeneral" onclick="switchEffectTab('general')" style="flex: 1; padding: 6px; font-size: 11px; background: #007acc;">Chung</button>
                ${el.type === 'text' ? '<button id="tabText" onclick="switchEffectTab(\'text\')" style="flex: 1; padding: 6px; font-size: 11px; background: #3c3c3c;">Chữ</button>' : ''}
            </div>
            <div class="effect-grid" id="effectGrid">
    `;

    // Add effect buttons (default: general effects)
    for (const [key, effect] of Object.entries(animationEffects)) {
        const activeClass = currentEffect === key ? 'active' : '';
        html += `<button class="effect-btn ${activeClass}" onclick="applyEffect('${key}')">${effect.name}</button>`;
    }

    html += `
            </div>
            <div id="textEffectParams"></div>
        </div>
        
        <div class="prop-group">
            <label style="color: #007acc; font-weight: bold; font-size: 14px;">⚙️ TÙY CHỈNH</label>
        </div>
        
        <div class="prop-group">
            <label>Vị trí bắt đầu X: <input type="number" id="startX" value="${anim.startX}"></label>
            <label>Vị trí bắt đầu Y: <input type="number" id="startY" value="${anim.startY}"></label>
        </div>
        
        <div class="prop-group">
            <label>Vị trí kết thúc X: <input type="number" id="endX" value="${anim.endX}"></label>
            <label>Vị trí kết thúc Y: <input type="number" id="endY" value="${anim.endY}"></label>
        </div>
        
        <div class="prop-group">
            <label>Chiều rộng: <input type="number" id="width" value="${el.width}"></label>
            <label>Chiều cao: <input type="number" id="height" value="${el.height}"></label>
        </div>
        
        <div class="prop-group">
            <label>Độ mờ bắt đầu: <input type="range" id="startOpacity" min="0" max="1" step="0.1" value="${anim.startOpacity}"> ${anim.startOpacity}</label>
            <label>Độ mờ kết thúc: <input type="range" id="endOpacity" min="0" max="1" step="0.1" value="${anim.endOpacity}"> ${anim.endOpacity}</label>
        </div>
        
        <div class="prop-group">
            <label>Tỷ lệ bắt đầu: <input type="range" id="startScale" min="0" max="3" step="0.1" value="${anim.startScale}"> ${anim.startScale}</label>
            <label>Tỷ lệ kết thúc: <input type="range" id="endScale" min="0" max="3" step="0.1" value="${anim.endScale}"> ${anim.endScale}</label>
        </div>
        
        <div class="prop-group">
            <label>Góc xoay bắt đầu: <input type="number" id="startRotation" value="${anim.startRotation}">°</label>
            <label>Góc xoay kết thúc: <input type="number" id="endRotation" value="${anim.endRotation}">°</label>
        </div>
        
        <div class="prop-group" style="background: #2d2d30; padding: 10px; border-radius: 4px; border: 1px solid #007acc;">
            <label style="color: #00d4ff; font-weight: bold;">⏱️ THỜI GIAN HIỂN THỊ</label>
            <label>Bắt đầu: <input type="number" id="startTime" value="${anim.startTime / 1000}" step="0.1" min="0"> giây</label>
            <label>Thời lượng: <input type="number" id="animDuration" value="${anim.duration / 1000}" step="0.1" min="0.1"> giây</label>
            <label style="color: #999; font-size: 11px;">Kết thúc: ${((anim.startTime + anim.duration) / 1000).toFixed(1)}s</label>
            <div style="display: flex; gap: 5px; margin-top: 8px;">
                <button onclick="setTimeToStart()" style="flex: 1; padding: 5px; font-size: 11px;">⏮️ Về đầu</button>
                <button onclick="setTimeToEnd()" style="flex: 1; padding: 5px; font-size: 11px;">⏭️ Về cuối</button>
            </div>
        </div>
    `;

    if (el.type === 'text') {
        html += `
            <div class="prop-group">
                <label>Nội dung: <input type="text" id="textContent" value="${el.content}"></label>
                <label>Cỡ chữ: <input type="number" id="fontSize" value="${el.fontSize}"></label>
                <label>Kiểu chữ: 
                    <select id="fontFamily" style="width: 100%; padding: 8px; background: #3c3c3c; border: 1px solid #555; color: #fff; border-radius: 3px; font-size: 14px;">
                        <option value="Arial" style="font-family: Arial;" ${el.fontFamily === 'Arial' ? 'selected' : ''}>Arial</option>
                        <option value="Times New Roman" style="font-family: 'Times New Roman';" ${el.fontFamily === 'Times New Roman' ? 'selected' : ''}>Times New Roman</option>
                        <option value="Courier New" style="font-family: 'Courier New';" ${el.fontFamily === 'Courier New' ? 'selected' : ''}>Courier New</option>
                        <option value="Georgia" style="font-family: Georgia;" ${el.fontFamily === 'Georgia' ? 'selected' : ''}>Georgia</option>
                        <option value="Verdana" style="font-family: Verdana;" ${el.fontFamily === 'Verdana' ? 'selected' : ''}>Verdana</option>
                        <option value="Comic Sans MS" style="font-family: 'Comic Sans MS';" ${el.fontFamily === 'Comic Sans MS' ? 'selected' : ''}>Comic Sans MS</option>
                        <option value="Impact" style="font-family: Impact;" ${el.fontFamily === 'Impact' ? 'selected' : ''}>Impact</option>
                        <option value="Trebuchet MS" style="font-family: 'Trebuchet MS';" ${el.fontFamily === 'Trebuchet MS' ? 'selected' : ''}>Trebuchet MS</option>
                        <option value="Tahoma" style="font-family: Tahoma;" ${el.fontFamily === 'Tahoma' ? 'selected' : ''}>Tahoma</option>
                        <option value="Palatino" style="font-family: Palatino;" ${el.fontFamily === 'Palatino' ? 'selected' : ''}>Palatino</option>
                        <option value="Garamond" style="font-family: Garamond;" ${el.fontFamily === 'Garamond' ? 'selected' : ''}>Garamond</option>
                        <option value="Bookman" style="font-family: Bookman;" ${el.fontFamily === 'Bookman' ? 'selected' : ''}>Bookman</option>
                        <option value="Arial Black" style="font-family: 'Arial Black';" ${el.fontFamily === 'Arial Black' ? 'selected' : ''}>Arial Black</option>
                        <option value="Lucida Console" style="font-family: 'Lucida Console';" ${el.fontFamily === 'Lucida Console' ? 'selected' : ''}>Lucida Console</option>
                        <option value="monospace" style="font-family: monospace;" ${el.fontFamily === 'monospace' ? 'selected' : ''}>Monospace</option>
                    </select>
                </label>
                <label>Độ đậm: 
                    <select id="fontWeight" style="width: 100%; padding: 5px; background: #3c3c3c; border: 1px solid #555; color: #fff; border-radius: 3px;">
                        ${generateFontWeightOptions(el.fontFamily || 'Arial', el.fontWeight || 'normal')}
                    </select>
                </label>
                <label>Kiểu dáng: 
                    <select id="fontStyle" style="width: 100%; padding: 5px; background: #3c3c3c; border: 1px solid #555; color: #fff; border-radius: 3px;">
                        <option value="normal" ${el.fontStyle === 'normal' ? 'selected' : ''}>Bình thường</option>
                        <option value="italic" ${el.fontStyle === 'italic' ? 'selected' : ''}>Nghiêng</option>
                        <option value="oblique" ${el.fontStyle === 'oblique' ? 'selected' : ''}>Xiên</option>
                    </select>
                </label>
                <label>Gạch chân: 
                    <select id="textDecoration" style="width: 100%; padding: 5px; background: #3c3c3c; border: 1px solid #555; color: #fff; border-radius: 3px;">
                        <option value="none" ${el.textDecoration === 'none' ? 'selected' : ''}>Không</option>
                        <option value="underline" ${el.textDecoration === 'underline' ? 'selected' : ''}>Gạch dưới</option>
                        <option value="overline" ${el.textDecoration === 'overline' ? 'selected' : ''}>Gạch trên</option>
                        <option value="line-through" ${el.textDecoration === 'line-through' ? 'selected' : ''}>Gạch ngang</option>
                    </select>
                </label>
                <label>Màu chữ: <input type="color" id="textColor" value="${el.color}"></label>
            </div>
        `;
    }

    if (el.type === 'shape') {
        html += `
            <div class="prop-group">
                <label>Loại hình: <strong>${getShapeName(el.shapeType || 'rectangle')}</strong></label>
                <label>Màu nền: <input type="color" id="bgColor" value="${el.bgColor}"></label>
                <label>Bo góc: <input type="number" id="borderRadius" value="${el.borderRadius}"></label>
            </div>
            <div class="prop-group" style="background: #2d2d30; padding: 10px; border-radius: 4px; border: 1px solid #007acc;">
                <label style="color: #00d4ff; font-weight: bold;">🖼️ ẢNH TRONG HÌNH</label>
                ${el.fillImage ? `
                    <div style="margin: 10px 0;">
                        <img src="${el.fillImage}" style="max-width: 100%; border-radius: 4px;">
                    </div>
                    <button onclick="removeShapeFillImage(${el.id})" style="background: #ff4444; width: 100%;">🗑️ Xóa ảnh</button>
                ` : `
                    <button onclick="uploadShapeFillImage(${el.id})" style="width: 100%;">📤 Tải ảnh lên</button>
                `}
                <p style="font-size: 11px; color: #999; margin-top: 8px;">Ảnh sẽ được cắt theo hình dạng</p>
            </div>
        `;
    }

    html += '<button class="btn-danger" onclick="deleteElement(' + el.id + ')">🗑️ Xóa</button>';

    panel.innerHTML = html;

    // Restore scroll position
    panel.scrollTop = scrollTop;

    // Update text effect params if applicable
    updateTextEffectParams();

    // Add event listeners
    const inputs = panel.querySelectorAll('input');
    inputs.forEach(input => {
        input.oninput = () => applyProperties();
    });

    const selects = panel.querySelectorAll('select');
    selects.forEach(select => {
        select.onchange = () => {
            // If font family changed, update font weight options
            if (select.id === 'fontFamily' && selectedElement && selectedElement.type === 'text') {
                const newFontFamily = select.value;
                const fontWeightSelect = document.getElementById('fontWeight');
                if (fontWeightSelect) {
                    const currentWeight = fontWeightSelect.value;
                    fontWeightSelect.innerHTML = generateFontWeightOptions(newFontFamily, currentWeight);
                }
            }
            applyProperties();
        };
    });
}

// Apply Properties
let propertyTimeout = null;

function applyProperties() {
    if (!selectedElement) return;

    const el = selectedElement;
    const anim = el.animation;

    const getValue = (id) => {
        const elem = document.getElementById(id);
        return elem ? elem.value : null;
    };

    anim.startX = parseFloat(getValue('startX')) || anim.startX;
    anim.startY = parseFloat(getValue('startY')) || anim.startY;
    anim.endX = parseFloat(getValue('endX')) || anim.endX;
    anim.endY = parseFloat(getValue('endY')) || anim.endY;

    el.width = parseFloat(getValue('width')) || el.width;
    el.height = parseFloat(getValue('height')) || el.height;

    anim.startOpacity = parseFloat(getValue('startOpacity')) || anim.startOpacity;
    anim.endOpacity = parseFloat(getValue('endOpacity')) || anim.endOpacity;
    anim.startScale = parseFloat(getValue('startScale')) || anim.startScale;
    anim.endScale = parseFloat(getValue('endScale')) || anim.endScale;
    anim.startRotation = parseFloat(getValue('startRotation')) || anim.startRotation;
    anim.endRotation = parseFloat(getValue('endRotation')) || anim.endRotation;

    anim.startTime = (parseFloat(getValue('startTime')) || 0) * 1000;
    anim.duration = (parseFloat(getValue('animDuration')) || 1) * 1000;

    if (el.type === 'text') {
        el.content = getValue('textContent') || el.content;
        el.fontSize = parseFloat(getValue('fontSize')) || el.fontSize;
        el.fontFamily = getValue('fontFamily') || el.fontFamily || 'Arial';
        el.fontWeight = getValue('fontWeight') || el.fontWeight || 'normal';
        el.fontStyle = getValue('fontStyle') || el.fontStyle || 'normal';
        el.textDecoration = getValue('textDecoration') || el.textDecoration || 'none';
        el.color = getValue('textColor') || el.color;
    }

    if (el.type === 'shape') {
        el.bgColor = getValue('bgColor') || el.bgColor;
        el.borderRadius = parseFloat(getValue('borderRadius')) || el.borderRadius;
    }

    render();
    renderTimelineTracks(); // Update timeline when properties change

    // Debounce history saving
    clearTimeout(propertyTimeout);
    propertyTimeout = setTimeout(() => {
        saveHistory();
    }, 500);
}

// Linear interpolation
function lerp(start, end, t) {
    return start + (end - start) * t;
}

// Quick time adjustment functions
function setTimeToStart() {
    if (!selectedElement) return;
    selectedElement.animation.startTime = 0;
    updateProperties();
    renderTimelineTracks();
    saveHistory();
}

function setTimeToEnd() {
    if (!selectedElement) return;
    const duration = parseFloat(document.getElementById('duration').value) * 1000;
    selectedElement.animation.startTime = Math.max(0, duration - selectedElement.animation.duration);
    updateProperties();
    renderTimelineTracks();
    saveHistory();
}

// Timeline
document.getElementById('timeSlider').oninput = function () {
    animationTime = parseFloat(this.value);
    document.getElementById('currentTime').textContent = (animationTime / 1000).toFixed(1);
    updatePlayhead();
    render();
};

function updatePlayhead() {
    const duration = parseFloat(document.getElementById('duration').value) * 1000;
    const pixelsPerSecond = 100;
    const position = (animationTime / 1000) * pixelsPerSecond + 105; // +105 for label width
    document.getElementById('playhead').style.left = position + 'px';
}

// Toggle Play/Pause
function togglePlayPause() {
    if (isPlaying) {
        stopAnimation();
    } else {
        playAnimation();
    }
}

// Play Animation
function playAnimation() {
    if (isPlaying) return;
    isPlaying = true;

    // Update button icon
    const btn = document.getElementById('playPauseBtn');
    if (btn) btn.textContent = '⏸️';

    startTime = performance.now() - animationTime;

    function animate() {
        if (!isPlaying) return;

        const currentTime = performance.now();
        animationTime = currentTime - startTime;

        const duration = parseFloat(document.getElementById('duration').value) * 1000;

        if (animationTime >= duration) {
            animationTime = 0;
            startTime = currentTime;
        }

        document.getElementById('timeSlider').value = animationTime;
        document.getElementById('currentTime').textContent = (animationTime / 1000).toFixed(1);
        updatePlayhead();
        render();

        animationFrame = requestAnimationFrame(animate);
    }

    animate();
}

// Stop Animation
function stopAnimation() {
    isPlaying = false;

    // Update button icon
    const btn = document.getElementById('playPauseBtn');
    if (btn) btn.textContent = '▶️';

    if (animationFrame) {
        cancelAnimationFrame(animationFrame);
    }
}

// Reset Animation
function resetAnimation() {
    stopAnimation();
    animationTime = 0;
    document.getElementById('timeSlider').value = 0;
    document.getElementById('currentTime').textContent = '0.0';
    updatePlayhead();
    render();
}

// Export Animation
function exportAnimation() {
    const data = {
        elements: elements,
        duration: parseFloat(document.getElementById('duration').value) * 1000
    };

    const json = JSON.stringify(data, null, 2);
    const blob = new Blob([json], { type: 'application/json' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'animation.json';
    a.click();
    URL.revokeObjectURL(url);

    console.log('✅ Animation đã được export!');
}

// Initialize
render();
saveHistory();

// Keyboard Shortcuts
document.addEventListener('keydown', (e) => {
    // Ctrl+Z - Undo
    if (e.ctrlKey && e.key === 'z' && !e.shiftKey) {
        e.preventDefault();
        undo();
    }
    // Ctrl+Y or Ctrl+Shift+Z - Redo
    else if ((e.ctrlKey && e.key === 'y') || (e.ctrlKey && e.shiftKey && e.key === 'z')) {
        e.preventDefault();
        redo();
    }
    // Ctrl+D - Duplicate
    else if (e.ctrlKey && e.key === 'd') {
        e.preventDefault();
        duplicateElement();
    }
    // Ctrl+C - Copy
    else if (e.ctrlKey && e.key === 'c' && selectedElement) {
        e.preventDefault();
        copyElement();
    }
    // Ctrl+V - Paste
    else if (e.ctrlKey && e.key === 'v') {
        e.preventDefault();
        pasteElement();
    }
    // Delete - Remove element
    else if (e.key === 'Delete' && selectedElement) {
        e.preventDefault();
        deleteElement(selectedElement.id);
    }
    // Arrow keys - Move element
    else if (selectedElement && !isPlaying) {
        const step = e.shiftKey ? 10 : 1;
        if (e.key === 'ArrowLeft') {
            e.preventDefault();
            selectedElement.animation.startX -= step;
            selectedElement.x = selectedElement.animation.startX;
            render();
            updateProperties();
            saveHistory();
        } else if (e.key === 'ArrowRight') {
            e.preventDefault();
            selectedElement.animation.startX += step;
            selectedElement.x = selectedElement.animation.startX;
            render();
            updateProperties();
            saveHistory();
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            selectedElement.animation.startY -= step;
            selectedElement.y = selectedElement.animation.startY;
            render();
            updateProperties();
            saveHistory();
        } else if (e.key === 'ArrowDown') {
            e.preventDefault();
            selectedElement.animation.startY += step;
            selectedElement.y = selectedElement.animation.startY;
            render();
            updateProperties();
            saveHistory();
        }
    }
});

// Undo/Redo Functions
function saveHistory() {
    // Remove any history after current index
    history = history.slice(0, historyIndex + 1);

    // Add current state
    history.push(JSON.stringify({
        elements: elements,
        selectedId: selectedElement ? selectedElement.id : null
    }));

    // Limit history size
    if (history.length > MAX_HISTORY) {
        history.shift();
    } else {
        historyIndex++;
    }
}

function undo() {
    if (historyIndex > 0) {
        historyIndex--;
        restoreHistory();
    }
}

function redo() {
    if (historyIndex < history.length - 1) {
        historyIndex++;
        restoreHistory();
    }
}

function restoreHistory() {
    const state = JSON.parse(history[historyIndex]);
    elements = state.elements;

    if (state.selectedId) {
        selectedElement = elements.find(el => el.id === state.selectedId);
    } else {
        selectedElement = null;
    }

    render();
    updateProperties();
}

// Copy/Paste
let clipboard = null;

function copyElement() {
    if (selectedElement) {
        clipboard = JSON.parse(JSON.stringify(selectedElement));
        console.log('Element copied');
    }
}

function pasteElement() {
    if (clipboard) {
        const newElement = JSON.parse(JSON.stringify(clipboard));
        newElement.id = Date.now();
        newElement.x += 20;
        newElement.y += 20;
        newElement.animation.startX += 20;
        newElement.animation.startY += 20;
        newElement.animation.endX += 20;
        newElement.animation.endY += 20;

        elements.push(newElement);
        selectElement(newElement);
        render();
        saveHistory();
    }
}

function duplicateElement() {
    if (selectedElement) {
        copyElement();
        pasteElement();
    }
}

// Layer Management
function moveLayerUp() {
    if (!selectedElement) return;

    const index = elements.findIndex(el => el.id === selectedElement.id);
    if (index < elements.length - 1) {
        [elements[index], elements[index + 1]] = [elements[index + 1], elements[index]];
        render();
        saveHistory();
    }
}

function moveLayerDown() {
    if (!selectedElement) return;

    const index = elements.findIndex(el => el.id === selectedElement.id);
    if (index > 0) {
        [elements[index], elements[index - 1]] = [elements[index - 1], elements[index]];
        render();
        saveHistory();
    }
}

function moveLayerToTop() {
    if (!selectedElement) return;

    const index = elements.findIndex(el => el.id === selectedElement.id);
    if (index !== -1) {
        const element = elements.splice(index, 1)[0];
        elements.push(element);
        render();
        saveHistory();
    }
}

function moveLayerToBottom() {
    if (!selectedElement) return;

    const index = elements.findIndex(el => el.id === selectedElement.id);
    if (index !== -1) {
        const element = elements.splice(index, 1)[0];
        elements.unshift(element);
        render();
        saveHistory();
    }
}

// Grid & Snap
function toggleGrid() {
    gridEnabled = document.getElementById('gridToggle').checked;
    const canvas = document.getElementById('canvas');
    if (gridEnabled) {
        canvas.classList.remove('no-grid');
    } else {
        canvas.classList.add('no-grid');
    }
}

function toggleSnap() {
    snapEnabled = document.getElementById('snapToggle').checked;
}

function toggleAutoResizeFont() {
    autoResizeFontEnabled = document.getElementById('autoResizeFontToggle').checked;
}

function snapToGrid(value) {
    if (snapEnabled) {
        return Math.round(value / GRID_SIZE) * GRID_SIZE;
    }
    return value;
}

// Audio Support
function addAudio() {
    document.getElementById('audioInput').click();
}

document.getElementById('audioInput').onchange = function (e) {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (event) {
        const audio = {
            id: Date.now(),
            type: 'audio',
            name: file.name,
            src: event.target.result,
            startTime: 0,
            volume: 1.0
        };

        audioElements.push(audio);
        console.log('✅ Đã thêm âm thanh: ' + file.name);
        saveHistory();
    };
    reader.readAsDataURL(file);
};

// Templates
const templates = {
    intro: {
        name: '🎬 Intro',
        icon: '🎬',
        create: () => {
            elements = [];

            // Title
            elements.push({
                id: Date.now(),
                type: 'text',
                content: 'CHÀO MỪNG',
                x: 200,
                y: 150,
                width: 400,
                height: 80,
                fontSize: 48,
                fontFamily: 'Arial',
                fontWeight: 'bold',
                fontStyle: 'normal',
                textDecoration: 'none',
                color: '#ffffff',
                bgColor: 'transparent',
                rotation: 0,
                opacity: 1,
                animation: {
                    startTime: 0,
                    duration: 2000,
                    startX: 200,
                    startY: 150,
                    endX: 200,
                    endY: 150,
                    startOpacity: 0,
                    endOpacity: 1,
                    startScale: 0.5,
                    endScale: 1,
                    startRotation: 0,
                    endRotation: 0,
                    effectType: 'zoomIn'
                }
            });

            // Subtitle
            elements.push({
                id: Date.now() + 1,
                type: 'text',
                content: 'Đến với video của chúng tôi',
                x: 200,
                y: 250,
                width: 400,
                height: 60,
                fontSize: 24,
                fontFamily: 'Arial',
                fontWeight: 'normal',
                fontStyle: 'normal',
                textDecoration: 'none',
                color: '#cccccc',
                bgColor: 'transparent',
                rotation: 0,
                opacity: 1,
                animation: {
                    startTime: 500,
                    duration: 2000,
                    startX: -200,
                    startY: 250,
                    endX: 200,
                    endY: 250,
                    startOpacity: 0,
                    endOpacity: 1,
                    startScale: 1,
                    endScale: 1,
                    startRotation: 0,
                    endRotation: 0,
                    effectType: 'slideRight'
                }
            });
        }
    },
    outro: {
        name: '👋 Outro',
        icon: '👋',
        create: () => {
            elements = [];

            elements.push({
                id: Date.now(),
                type: 'text',
                content: 'CẢM ƠN',
                x: 250,
                y: 150,
                width: 300,
                height: 80,
                fontSize: 48,
                fontFamily: 'Arial',
                fontWeight: 'bold',
                fontStyle: 'normal',
                textDecoration: 'none',
                color: '#007acc',
                bgColor: 'transparent',
                rotation: 0,
                opacity: 1,
                animation: {
                    startTime: 0,
                    duration: 2000,
                    startX: 250,
                    startY: 150,
                    endX: 250,
                    endY: 150,
                    startOpacity: 1,
                    endOpacity: 1,
                    startScale: 1,
                    endScale: 1.2,
                    startRotation: 0,
                    endRotation: 0,
                    effectType: 'pulse'
                }
            });

            elements.push({
                id: Date.now() + 1,
                type: 'text',
                content: 'Đừng quên đăng ký kênh!',
                x: 200,
                y: 250,
                width: 400,
                height: 60,
                fontSize: 28,
                fontFamily: 'Arial',
                fontWeight: 'normal',
                fontStyle: 'normal',
                textDecoration: 'none',
                color: '#ffffff',
                bgColor: 'transparent',
                rotation: 0,
                opacity: 1,
                animation: {
                    startTime: 500,
                    duration: 2000,
                    startX: 200,
                    startY: 450,
                    endX: 200,
                    endY: 250,
                    startOpacity: 0,
                    endOpacity: 1,
                    startScale: 1,
                    endScale: 1,
                    startRotation: 0,
                    endRotation: 0,
                    effectType: 'slideUp'
                }
            });
        }
    },
    lower_third: {
        name: '📊 Lower Third',
        icon: '📊',
        create: () => {
            elements = [];

            // Background bar
            elements.push({
                id: Date.now(),
                type: 'shape',
                x: 0,
                y: 350,
                width: 500,
                height: 100,
                bgColor: '#007acc',
                rotation: 0,
                opacity: 0.9,
                borderRadius: 0,
                animation: {
                    startTime: 0,
                    duration: 1000,
                    startX: -500,
                    startY: 350,
                    endX: 0,
                    endY: 350,
                    startOpacity: 0,
                    endOpacity: 0.9,
                    startScale: 1,
                    endScale: 1,
                    startRotation: 0,
                    endRotation: 0,
                    effectType: 'slideRight'
                }
            });

            // Name
            elements.push({
                id: Date.now() + 1,
                type: 'text',
                content: 'TÊN CỦA BẠN',
                x: 20,
                y: 360,
                width: 460,
                height: 40,
                fontSize: 32,
                fontFamily: 'Arial',
                fontWeight: 'bold',
                fontStyle: 'normal',
                textDecoration: 'none',
                color: '#ffffff',
                bgColor: 'transparent',
                rotation: 0,
                opacity: 1,
                animation: {
                    startTime: 300,
                    duration: 1000,
                    startX: -480,
                    startY: 360,
                    endX: 20,
                    endY: 360,
                    startOpacity: 0,
                    endOpacity: 1,
                    startScale: 1,
                    endScale: 1,
                    startRotation: 0,
                    endRotation: 0,
                    effectType: 'slideRight'
                }
            });

            // Title
            elements.push({
                id: Date.now() + 2,
                type: 'text',
                content: 'Chức vụ / Vai trò',
                x: 20,
                y: 400,
                width: 460,
                height: 30,
                fontSize: 20,
                fontFamily: 'Arial',
                fontWeight: 'normal',
                fontStyle: 'normal',
                textDecoration: 'none',
                color: '#e0e0e0',
                bgColor: 'transparent',
                rotation: 0,
                opacity: 1,
                animation: {
                    startTime: 500,
                    duration: 1000,
                    startX: -480,
                    startY: 400,
                    endX: 20,
                    endY: 400,
                    startOpacity: 0,
                    endOpacity: 1,
                    startScale: 1,
                    endScale: 1,
                    startRotation: 0,
                    endRotation: 0,
                    effectType: 'slideRight'
                }
            });
        }
    },
    call_to_action: {
        name: '📢 Call to Action',
        icon: '📢',
        create: () => {
            elements = [];

            // Button background
            elements.push({
                id: Date.now(),
                type: 'shape',
                x: 250,
                y: 180,
                width: 300,
                height: 90,
                bgColor: '#ff0000',
                rotation: 0,
                opacity: 1,
                borderRadius: 45,
                animation: {
                    startTime: 0,
                    duration: 1500,
                    startX: 250,
                    startY: 180,
                    endX: 250,
                    endY: 180,
                    startOpacity: 0,
                    endOpacity: 1,
                    startScale: 0,
                    endScale: 1,
                    startRotation: 0,
                    endRotation: 0,
                    effectType: 'zoomIn'
                }
            });

            // Button text
            elements.push({
                id: Date.now() + 1,
                type: 'text',
                content: 'ĐĂNG KÝ NGAY',
                x: 250,
                y: 195,
                width: 300,
                height: 60,
                fontSize: 32,
                fontFamily: 'Arial',
                fontWeight: 'bold',
                fontStyle: 'normal',
                textDecoration: 'none',
                color: '#ffffff',
                bgColor: 'transparent',
                rotation: 0,
                opacity: 1,
                animation: {
                    startTime: 500,
                    duration: 2000,
                    startX: 250,
                    startY: 195,
                    endX: 250,
                    endY: 195,
                    startOpacity: 0,
                    endOpacity: 1,
                    startScale: 0.8,
                    endScale: 1.1,
                    startRotation: 0,
                    endRotation: 0,
                    effectType: 'pulse'
                }
            });
        }
    },
    social_media: {
        name: '📱 Social Media',
        icon: '📱',
        create: () => {
            elements = [];

            const socials = [
                { icon: '📘', text: 'Facebook', x: 100, delay: 0 },
                { icon: '📷', text: 'Instagram', x: 300, delay: 200 },
                { icon: '🐦', text: 'Twitter', x: 500, delay: 400 }
            ];

            socials.forEach((social, i) => {
                // Icon
                elements.push({
                    id: Date.now() + i * 2,
                    type: 'text',
                    content: social.icon,
                    x: social.x,
                    y: 150,
                    width: 80,
                    height: 80,
                    fontSize: 64,
                    fontFamily: 'Arial',
                    fontWeight: 'normal',
                    fontStyle: 'normal',
                    textDecoration: 'none',
                    color: '#000000',
                    bgColor: 'transparent',
                    rotation: 0,
                    opacity: 1,
                    animation: {
                        startTime: social.delay,
                        duration: 1500,
                        startX: social.x,
                        startY: -100,
                        endX: social.x,
                        endY: 150,
                        startOpacity: 0,
                        endOpacity: 1,
                        startScale: 0.5,
                        endScale: 1,
                        startRotation: -180,
                        endRotation: 0,
                        effectType: 'bounce'
                    }
                });

                // Text
                elements.push({
                    id: Date.now() + i * 2 + 1,
                    type: 'text',
                    content: social.text,
                    x: social.x - 20,
                    y: 240,
                    width: 120,
                    height: 40,
                    fontSize: 18,
                    fontFamily: 'Arial',
                    fontWeight: 'normal',
                    fontStyle: 'normal',
                    textDecoration: 'none',
                    color: '#333333',
                    bgColor: 'transparent',
                    rotation: 0,
                    opacity: 1,
                    animation: {
                        startTime: social.delay + 300,
                        duration: 1000,
                        startX: social.x - 20,
                        startY: 240,
                        endX: social.x - 20,
                        endY: 240,
                        startOpacity: 0,
                        endOpacity: 1,
                        startScale: 1,
                        endScale: 1,
                        startRotation: 0,
                        endRotation: 0,
                        effectType: 'fadeIn'
                    }
                });
            });
        }
    }
};

// Icon/Emoji collection
const iconCollection = [
    // Smileys & Emotion
    '😀', '😃', '😄', '😁', '😆', '😅', '🤣', '😂', '🙂', '🙃', '😉', '😊', '😇', '🥰', '😍', '🤩', '😘', '😗', '😚', '😙',
    '😋', '😛', '😜', '🤪', '😝', '🤑', '🤗', '🤭', '🤫', '🤔', '🤐', '🤨', '😐', '😑', '😶', '😏', '😒', '🙄', '😬', '🤥',
    '😌', '😔', '😪', '🤤', '😴', '😷', '🤒', '🤕', '🤢', '🤮', '🤧', '🥵', '🥶', '😎', '🤓', '🧐', '😕', '😟', '🙁', '☹️',
    '😮', '😯', '😲', '😳', '🥺', '😦', '😧', '😨', '😰', '😥', '😢', '😭', '😱', '😖', '😣', '😞', '😓', '😩', '😫', '🥱',
    '😤', '😡', '😠', '🤬', '😈', '👿', '💀', '☠️', '💩', '🤡', '👹', '👺', '👻', '👽', '👾', '🤖', '😺', '😸', '😹', '😻',
    '😼', '😽', '🙀', '😿', '😾',
    // Hearts & Love
    '❤️', '🧡', '💛', '💚', '💙', '💜', '🖤', '🤍', '🤎', '💔', '❣️', '💕', '💞', '💓', '💗', '💖', '💘', '💝', '💟',
    // Hand gestures
    '👋', '🤚', '🖐️', '✋', '🖖', '👌', '🤏', '✌️', '🤞', '🤟', '🤘', '🤙', '👈', '👉', '👆', '🖕', '👇', '☝️', '👍', '👎',
    '✊', '👊', '🤛', '🤜', '👏', '🙌', '👐', '🤲', '🤝', '🙏', '✍️', '💅', '🤳', '💪', '🦾', '🦿', '🦵', '🦶',
    // People
    '👶', '👧', '🧒', '👦', '👩', '🧑', '👨', '👩‍🦱', '🧑‍🦱', '👨‍🦱', '👩‍🦰', '🧑‍🦰', '👨‍🦰', '👱‍♀️', '👱', '👱‍♂️',
    '👩‍🦳', '🧑‍🦳', '👨‍🦳', '👩‍🦲', '🧑‍🦲', '👨‍🦲', '🧔', '👵', '🧓', '👴', '👲', '👳‍♀️', '👳', '👳‍♂️', '🧕', '👮‍♀️',
    '👮', '👮‍♂️', '👷‍♀️', '👷', '👷‍♂️', '💂‍♀️', '💂', '💂‍♂️', '🕵️‍♀️', '🕵️', '🕵️‍♂️', '👩‍⚕️', '🧑‍⚕️', '👨‍⚕️',
    // Animals
    '🐶', '🐱', '🐭', '🐹', '🐰', '🦊', '🐻', '🐼', '🐨', '🐯', '🦁', '🐮', '🐷', '🐽', '🐸', '🐵', '🙈', '🙉', '🙊', '🐒',
    '🐔', '🐧', '🐦', '🐤', '🐣', '🐥', '🦆', '🦅', '🦉', '🦇', '🐺', '🐗', '🐴', '🦄', '🐝', '🐛', '🦋', '🐌', '🐞', '🐜',
    '🦟', '🦗', '🕷️', '🕸️', '🦂', '🐢', '🐍', '🦎', '🦖', '🦕', '🐙', '🦑', '🦐', '🦞', '🦀', '🐡', '🐠', '🐟', '🐬', '🐳',
    '🐋', '🦈', '🐊', '🐅', '🐆', '🦓', '🦍', '🦧', '🐘', '🦛', '🦏', '🐪', '🐫', '🦒', '🦘', '🐃', '🐂', '🐄', '🐎', '🐖',
    '🐏', '🐑', '🦙', '🐐', '🦌', '🐕', '🐩', '🦮', '🐕‍🦺', '🐈', '🐓', '🦃', '🦚', '🦜', '🦢', '🦩', '🕊️', '🐇', '🦝', '🦨',
    '🦡', '🦦', '🦥', '🐁', '🐀', '🐿️', '🦔',
    // Nature
    '🌸', '💮', '🏵️', '🌹', '🥀', '🌺', '🌻', '🌼', '🌷', '🌱', '🌲', '🌳', '🌴', '🌵', '🌾', '🌿', '☘️', '🍀', '🍁', '🍂',
    '🍃', '🌍', '🌎', '🌏', '🌐', '🌑', '🌒', '🌓', '🌔', '🌕', '🌖', '🌗', '🌘', '🌙', '🌚', '🌛', '🌜', '☀️', '🌝', '🌞',
    '⭐', '🌟', '✨', '⚡', '☄️', '💥', '🔥', '🌈', '☁️', '⛅', '⛈️', '🌤️', '🌥️', '🌦️', '🌧️', '🌨️', '🌩️', '🌪️', '🌫️', '🌬️',
    '💨', '💧', '💦', '☔', '☂️', '🌊', '🌀',
    // Food & Drink
    '🍏', '🍎', '🍐', '🍊', '🍋', '🍌', '🍉', '🍇', '🍓', '🍈', '🍒', '🍑', '🥭', '🍍', '🥥', '🥝', '🍅', '🍆', '🥑', '🥦',
    '🥬', '🥒', '🌶️', '🌽', '🥕', '🧄', '🧅', '🥔', '🍠', '🥐', '🥯', '🍞', '🥖', '🥨', '🧀', '🥚', '🍳', '🧈', '🥞', '🧇',
    '🥓', '🥩', '🍗', '🍖', '🦴', '🌭', '🍔', '🍟', '🍕', '🥪', '🥙', '🧆', '🌮', '🌯', '🥗', '🥘', '🥫', '🍝', '🍜', '🍲',
    '🍛', '🍣', '🍱', '🥟', '🦪', '🍤', '🍙', '🍚', '🍘', '🍥', '🥠', '🥮', '🍢', '🍡', '🍧', '🍨', '🍦', '🥧', '🧁', '🍰',
    '🎂', '🍮', '🍭', '🍬', '🍫', '🍿', '🍩', '🍪', '🌰', '🥜', '🍯', '🥛', '🍼', '☕', '🍵', '🧃', '🥤', '🍶', '🍺', '🍻',
    '🥂', '🍷', '🥃', '🍸', '🍹', '🧉', '🍾', '🧊',
    // Activities & Sports
    '⚽', '🏀', '🏈', '⚾', '🥎', '🎾', '🏐', '🏉', '🥏', '🎱', '🪀', '🏓', '🏸', '🏒', '🏑', '🥍', '🏏', '🥅', '⛳', '🪁',
    '🏹', '🎣', '🤿', '🥊', '🥋', '🎽', '🛹', '🛷', '⛸️', '🥌', '🎿', '⛷️', '🏂', '🪂', '🏋️', '🤼', '🤸', '🤺', '⛹️', '🤾',
    '🏌️', '🏇', '🧘', '🏊', '🤽', '🚣', '🧗', '🚴', '🚵', '🎪', '🎭', '🎨', '🎬', '🎤', '🎧', '🎼', '🎹', '🥁', '🎷', '🎺',
    '🎸', '🪕', '🎻', '🎲', '♟️', '🎯', '🎳', '🎮', '🎰', '🧩',
    // Travel & Places
    '🚗', '🚕', '🚙', '🚌', '🚎', '🏎️', '🚓', '🚑', '🚒', '🚐', '🚚', '🚛', '🚜', '🦯', '🦽', '🦼', '🛴', '🚲', '🛵', '🏍️',
    '🛺', '🚨', '🚔', '🚍', '🚘', '🚖', '🚡', '🚠', '🚟', '🚃', '🚋', '🚞', '🚝', '🚄', '🚅', '🚈', '🚂', '🚆', '🚇', '🚊',
    '🚉', '✈️', '🛫', '🛬', '🛩️', '💺', '🛰️', '🚀', '🛸', '🚁', '🛶', '⛵', '🚤', '🛥️', '🛳️', '⛴️', '🚢', '⚓', '⛽', '🚧',
    '🚦', '🚥', '🚏', '🗺️', '🗿', '🗽', '🗼', '🏰', '🏯', '🏟️', '🎡', '🎢', '🎠', '⛲', '⛱️', '🏖️', '🏝️', '🏜️', '🌋', '⛰️',
    '🏔️', '🗻', '🏕️', '⛺', '🏠', '🏡', '🏘️', '🏚️', '🏗️', '🏭', '🏢', '🏬', '🏣', '🏤', '🏥', '🏦', '🏨', '🏪', '🏫', '🏩',
    '💒', '🏛️', '⛪', '🕌', '🕍', '🛕', '🕋',
    // Objects
    '⌚', '📱', '📲', '💻', '⌨️', '🖥️', '🖨️', '🖱️', '🖲️', '🕹️', '🗜️', '💾', '💿', '📀', '📼', '📷', '📸', '📹', '🎥', '📽️',
    '🎞️', '📞', '☎️', '📟', '📠', '📺', '📻', '🎙️', '🎚️', '🎛️', '🧭', '⏱️', '⏲️', '⏰', '🕰️', '⌛', '⏳', '📡', '🔋', '🔌',
    '💡', '🔦', '🕯️', '🪔', '🧯', '🛢️', '💸', '💵', '💴', '💶', '💷', '💰', '💳', '💎', '⚖️', '🧰', '🔧', '🔨', '⚒️', '🛠️',
    '⛏️', '🔩', '⚙️', '🧱', '⛓️', '🧲', '🔫', '💣', '🧨', '🪓', '🔪', '🗡️', '⚔️', '🛡️', '🚬', '⚰️', '⚱️', '🏺', '🔮', '📿',
    '🧿', '💈', '⚗️', '🔭', '🔬', '🕳️', '💊', '💉', '🩸', '🩹', '🩺', '🌡️', '🧬', '🦠', '🧫', '🧪', '🌐', '🗺️', '🧳', '🧨',
    // Symbols
    '❤️', '🧡', '💛', '💚', '💙', '💜', '🖤', '🤍', '🤎', '💔', '❣️', '💕', '💞', '💓', '💗', '💖', '💘', '💝', '💟', '☮️',
    '✝️', '☪️', '🕉️', '☸️', '✡️', '🔯', '🕎', '☯️', '☦️', '🛐', '⛎', '♈', '♉', '♊', '♋', '♌', '♍', '♎', '♏', '♐',
    '♑', '♒', '♓', '🆔', '⚛️', '🉑', '☢️', '☣️', '📴', '📳', '🈶', '🈚', '🈸', '🈺', '🈷️', '✴️', '🆚', '💮', '🉐', '㊙️',
    '㊗️', '🈴', '🈵', '🈹', '🈲', '🅰️', '🅱️', '🆎', '🆑', '🅾️', '🆘', '❌', '⭕', '🛑', '⛔', '📛', '🚫', '💯', '💢', '♨️',
    '🚷', '🚯', '🚳', '🚱', '🔞', '📵', '🚭', '❗', '❕', '❓', '❔', '‼️', '⁉️', '🔅', '🔆', '〽️', '⚠️', '🚸', '🔱', '⚜️',
    '🔰', '♻️', '✅', '🈯', '💹', '❇️', '✳️', '❎', '🌐', '💠', 'Ⓜ️', '🌀', '💤', '🏧', '🚾', '♿', '🅿️', '🈳', '🈂️', '🛂',
    '🛃', '🛄', '🛅', '🚹', '🚺', '🚼', '🚻', '🚮', '🎦', '📶', '🈁', '🔣', 'ℹ️', '🔤', '🔡', '🔠', '🆖', '🆗', '🆙', '🆒',
    '🆕', '🆓', '0️⃣', '1️⃣', '2️⃣', '3️⃣', '4️⃣', '5️⃣', '6️⃣', '7️⃣', '8️⃣', '9️⃣', '🔟', '🔢', '#️⃣', '*️⃣', '⏏️', '▶️', '⏸️',
    '⏯️', '⏹️', '⏺️', '⏭️', '⏮️', '⏩', '⏪', '⏫', '⏬', '◀️', '🔼', '🔽', '➡️', '⬅️', '⬆️', '⬇️', '↗️', '↘️', '↙️', '↖️',
    '↕️', '↔️', '↪️', '↩️', '⤴️', '⤵️', '🔀', '🔁', '🔂', '🔄', '🔃', '🎵', '🎶', '➕', '➖', '➗', '✖️', '♾️', '💲', '💱',
    '™️', '©️', '®️', '〰️', '➰', '➿', '🔚', '🔙', '🔛', '🔝', '🔜', '✔️', '☑️', '🔘', '🔴', '🟠', '🟡', '🟢', '🔵', '🟣',
    '⚫', '⚪', '🟤', '🔺', '🔻', '🔸', '🔹', '🔶', '🔷', '🔳', '🔲', '▪️', '▫️', '◾', '◽', '◼️', '◻️', '🟥', '🟧', '🟨',
    '🟩', '🟦', '🟪', '⬛', '⬜', '🟫', '🔈', '🔇', '🔉', '🔊', '🔔', '🔕', '📣', '📢', '👁️‍🗨️', '💬', '💭', '🗯️', '♠️', '♣️',
    '♥️', '♦️', '🃏', '🎴', '🀄', '🕐', '🕑', '🕒', '🕓', '🕔', '🕕', '🕖', '🕗', '🕘', '🕙', '🕚', '🕛', '🕜', '🕝', '🕞',
    '🕟', '🕠', '🕡', '🕢', '🕣', '🕤', '🕥', '🕦', '🕧'
];

let allIcons = [...iconCollection];

// Add Icon
function addIcon() {
    showIconModal();
}

function showIconModal() {
    const modal = document.getElementById('iconModal');
    const grid = document.getElementById('iconGrid');

    grid.innerHTML = '';

    allIcons.forEach(icon => {
        const item = document.createElement('div');
        item.className = 'icon-item';
        item.textContent = icon;
        item.onclick = () => {
            createIconElement(icon);
            closeIconModal();
        };
        grid.appendChild(item);
    });

    modal.classList.add('active');
}

function closeIconModal() {
    document.getElementById('iconModal').classList.remove('active');
    document.getElementById('iconSearch').value = '';
    allIcons = [...iconCollection];
}

function filterIcons() {
    const search = document.getElementById('iconSearch').value.toLowerCase();
    const grid = document.getElementById('iconGrid');

    if (!search) {
        allIcons = [...iconCollection];
    } else {
        // Simple filter - you can enhance this with emoji names/keywords
        allIcons = iconCollection;
    }

    grid.innerHTML = '';
    allIcons.forEach(icon => {
        const item = document.createElement('div');
        item.className = 'icon-item';
        item.textContent = icon;
        item.onclick = () => {
            createIconElement(icon);
            closeIconModal();
        };
        grid.appendChild(item);
    });
}

function createIconElement(icon) {
    const element = {
        id: Date.now(),
        type: 'text',
        content: icon,
        x: 100,
        y: 100,
        width: 100,
        height: 100,
        fontSize: 64,
        fontFamily: 'Arial',
        fontWeight: 'normal',
        fontStyle: 'normal',
        textDecoration: 'none',
        color: '#000000',
        bgColor: 'transparent',
        rotation: 0,
        opacity: 1,
        animation: createAnimationObject({
            type: 'none',
            duration: 1000,
            delay: 0,
            easing: 'ease-in-out',
            iterations: 1,
            direction: 'normal',
            fillMode: 'forwards',
            startTime: 0,
            x: 100,
            y: 100,
            startX: 100,
            startY: 100,
            endX: 100,
            endY: 100,
            startOpacity: 1,
            endOpacity: 1,
            startScale: 1,
            endScale: 1,
            startRotation: 0,
            endRotation: 0,
            effectType: 'none'
        })
    };
    elements.push(element);
    selectElement(element);
    render();
    saveHistory();
}

// Export Video (Placeholder - requires server-side processing)
function exportVideo() {
    console.log('🎬 Tính năng xuất video đang được phát triển!\n\nHiện tại bạn có thể:\n1. Xuất HTML và quay màn hình\n2. Sử dụng công cụ screen recorder\n3. Hoặc đợi cập nhật tính năng này');
}


// Export HTML
function exportHTML() {
    const duration = parseFloat(document.getElementById('duration').value) * 1000;

    const html = `<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Animation</title>
    <style>
        body { margin: 0; display: flex; justify-content: center; align-items: center; height: 100vh; background: #000; }
        #canvas { width: 800px; height: 450px; background: #fff; position: relative; overflow: hidden; }
        .element { position: absolute; }
    </style>
</head>
<body>
    <div id="canvas"></div>
    <script>
        const elements = ${JSON.stringify(elements)};
        const duration = ${duration};
        const canvas = document.getElementById('canvas');
        
        function lerp(start, end, t) {
            return start + (end - start) * t;
        }
        
        elements.forEach(el => {
            // Ensure font properties exist for text elements
            ensureFontProperties(el);
            
            const div = document.createElement('div');
            div.className = 'element';
            div.style.width = el.width + 'px';
            div.style.height = el.height + 'px';
            
            if (el.type === 'text') {
                div.textContent = el.content;
                div.style.fontSize = el.fontSize + 'px';
                div.style.fontFamily = el.fontFamily || 'Arial';
                div.style.fontWeight = el.fontWeight || 'normal';
                div.style.fontStyle = el.fontStyle || 'normal';
                div.style.textDecoration = el.textDecoration || 'none';
                div.style.color = el.color;
                div.style.backgroundColor = el.bgColor;
                div.style.display = 'flex';
                div.style.alignItems = 'center';
                div.style.justifyContent = 'center';
                div.style.whiteSpace = 'pre-wrap';
                div.style.wordWrap = 'break-word';
                div.style.overflowWrap = 'break-word';
                div.style.overflow = 'hidden';
                div.style.textOverflow = 'ellipsis';
                div.style.fontWeight = 'bold';
                div.style.whiteSpace = 'pre';
            } else if (el.type === 'shape') {
                div.style.backgroundColor = el.bgColor;
                div.style.borderRadius = el.borderRadius + 'px';
            } else if (el.type === 'image') {
                div.style.backgroundImage = 'url(' + el.src + ')';
                div.style.backgroundSize = 'cover';
                div.style.backgroundPosition = 'center';
            }
            
            canvas.appendChild(div);
            el._div = div;
        });
        
        let startTime = performance.now();
        
        function animate() {
            const currentTime = performance.now() - startTime;
            const animationTime = currentTime % duration;
            
            elements.forEach(el => {
                const anim = el.animation;
                const endTime = anim.startTime + anim.duration;
                
                // Check if element should be visible at current time
                // Element visible from startTime onwards (không ẩn sau khi kết thúc)
                const isVisible = animationTime >= anim.startTime;
                
                // Hide element if before start time
                if (!isVisible) {
                    el._div.style.display = 'none';
                    return;
                } else {
                    el._div.style.display = 'flex';
                }
                
                // Calculate progress - keep at 1 after animation ends
                let progress;
                if (animationTime < anim.startTime) {
                    progress = 0;
                } else if (animationTime > endTime) {
                    progress = 1; // Giữ ở vị trí cuối
                } else {
                    progress = (animationTime - anim.startTime) / anim.duration;
                }
                
                const x = lerp(anim.startX, anim.endX, progress);
                const y = lerp(anim.startY, anim.endY, progress);
                const opacity = lerp(anim.startOpacity, anim.endOpacity, progress);
                const scale = lerp(anim.startScale, anim.endScale, progress);
                const rotation = lerp(anim.startRotation, anim.endRotation, progress);
                
                el._div.style.left = x + 'px';
                el._div.style.top = y + 'px';
                el._div.style.opacity = opacity;
                
                // Base transform
                let baseTransform = 'scale(' + scale + ') rotate(' + rotation + 'deg)';
                
                // Apply text effects
                if (el.type === 'text' && (anim.textEffect || anim.effectType)) {
                    const textEffect = anim.textEffect || anim.effectType;
                    
                    if (textEffect === 'typewriter') {
                        // Tính toán progress dựa trên độ dài text
                        const textLength = el.content.length;
                        let threshold;
                        
                        if (textLength <= 20) {
                            threshold = 0.95;
                        } else if (textLength <= 50) {
                            threshold = 0.90;
                        } else if (textLength <= 100) {
                            threshold = 0.85;
                        } else {
                            threshold = 0.80;
                        }
                        
                        const adjustedProgress = progress >= threshold ? 1 : (progress / threshold);
                        const charCount = Math.ceil(el.content.length * adjustedProgress);
                        el._div.textContent = el.content.substring(0, charCount);
                    } else if (textEffect === 'wave') {
                        el._div.innerHTML = '';
                        el.content.split('').forEach((char, i) => {
                            const span = document.createElement('span');
                            span.textContent = char;
                            span.style.display = 'inline-block';
                            const offset = Math.sin((progress * Math.PI * 2) + (i * 0.5)) * 10;
                            span.style.transform = 'translateY(' + offset + 'px)';
                            el._div.appendChild(span);
                        });
                    } else if (textEffect === 'glitch') {
                        if (Math.random() > 0.9) {
                            el._div.style.textShadow = (Math.random() * 10 - 5) + 'px ' + (Math.random() * 10 - 5) + 'px 0 rgba(255,0,0,0.7), ' + (Math.random() * 10 - 5) + 'px ' + (Math.random() * 10 - 5) + 'px 0 rgba(0,255,0,0.7)';
                        } else {
                            el._div.style.textShadow = 'none';
                        }
                    } else if (textEffect === 'neon') {
                        const glow = Math.sin(progress * Math.PI * 4) * 20 + 20;
                        el._div.style.textShadow = '0 0 ' + glow + 'px ' + el.color + ', 0 0 ' + (glow * 2) + 'px ' + el.color;
                    } else if (textEffect === 'rainbow') {
                        el._div.innerHTML = '';
                        el.content.split('').forEach((char, i) => {
                            const span = document.createElement('span');
                            span.textContent = char;
                            const hue = ((progress * 360) + (i * 30)) % 360;
                            span.style.color = 'hsl(' + hue + ', 100%, 50%)';
                            el._div.appendChild(span);
                        });
                    } else if (textEffect === 'blur') {
                        const blurAmount = (1 - progress) * 20;
                        el._div.style.filter = 'blur(' + blurAmount + 'px)';
                    } else if (textEffect === 'shadow') {
                        const shadowSize = Math.sin(progress * Math.PI * 2) * 10;
                        el._div.style.textShadow = shadowSize + 'px ' + shadowSize + 'px 10px rgba(0,0,0,0.5)';
                    } else if (textEffect === 'split') {
                        el._div.innerHTML = '';
                        el.content.split('').forEach((char, i) => {
                            const span = document.createElement('span');
                            span.textContent = char;
                            span.style.display = 'inline-block';
                            const charProgress = Math.max(0, Math.min(1, (progress - (i * 0.05)) * 2));
                            span.style.opacity = charProgress;
                            span.style.transform = 'scale(' + charProgress + ')';
                            el._div.appendChild(span);
                        });
                    } else if (textEffect === 'bounce3d') {
                        el._div.innerHTML = '';
                        el.content.split('').forEach((char, i) => {
                            const span = document.createElement('span');
                            span.textContent = char;
                            span.style.display = 'inline-block';
                            const bounceY = Math.abs(Math.sin((progress * Math.PI * 3) + (i * 0.3))) * 20;
                            span.style.transform = 'translateY(-' + bounceY + 'px) rotateX(' + bounceY + 'deg)';
                            el._div.appendChild(span);
                        });
                    } else if (textEffect === 'rotate3d') {
                        el._div.innerHTML = '';
                        el.content.split('').forEach((char, i) => {
                            const span = document.createElement('span');
                            span.textContent = char;
                            span.style.display = 'inline-block';
                            const charProgress = Math.max(0, Math.min(1, (progress - (i * 0.05)) * 2));
                            const rotateY = (1 - charProgress) * 180;
                            span.style.transform = 'rotateY(' + rotateY + 'deg)';
                            span.style.opacity = charProgress;
                            el._div.appendChild(span);
                        });
                    } else if (textEffect === 'flicker') {
                        const flickerOpacity = Math.random() > 0.1 ? 1 : 0.3;
                        el._div.style.opacity = flickerOpacity;
                    } else if (textEffect === 'zoom') {
                        const zoomScale = 1 + Math.sin(progress * Math.PI * 4) * 0.15;
                        el._div.style.transform = 'scale(' + zoomScale + ')';
                    } else if (textEffect === 'wiggle') {
                        el._div.innerHTML = '';
                        el.content.split('').forEach((char, i) => {
                            const span = document.createElement('span');
                            span.textContent = char;
                            span.style.display = 'inline-block';
                            const wiggleX = Math.sin((progress * Math.PI * 6) + (i * 0.8)) * 3;
                            const wiggleY = Math.cos((progress * Math.PI * 6) + (i * 0.8)) * 3;
                            span.style.transform = 'translate(' + wiggleX + 'px, ' + wiggleY + 'px)';
                            el._div.appendChild(span);
                        });
                    } else if (textEffect === 'colorShift') {
                        el._div.innerHTML = '';
                        el.content.split('').forEach((char, i) => {
                            const span = document.createElement('span');
                            span.textContent = char;
                            const hue = ((progress * 360 * 2) + (i * 20)) % 360;
                            span.style.color = 'hsl(' + hue + ', 80%, 60%)';
                            el._div.appendChild(span);
                        });
                    } else if (textEffect === 'float') {
                        el._div.innerHTML = '';
                        el.content.split('').forEach((char, i) => {
                            const span = document.createElement('span');
                            span.textContent = char;
                            span.style.display = 'inline-block';
                            const floatY = Math.sin((progress * Math.PI * 2) + (i * 0.4)) * 8;
                            span.style.transform = 'translateY(' + floatY + 'px)';
                            el._div.appendChild(span);
                        });
                    } else if (textEffect === 'vibrate') {
                        const vibrateX = (Math.random() - 0.5) * 4;
                        const vibrateY = (Math.random() - 0.5) * 4;
                        el._div.style.transform = 'translate(' + vibrateX + 'px, ' + vibrateY + 'px)';
                    } else if (textEffect === 'glow') {
                        const glowIntensity = (Math.sin(progress * Math.PI * 3) + 1) * 15;
                        el._div.style.textShadow = '0 0 ' + glowIntensity + 'px ' + el.color + ', 0 0 ' + (glowIntensity * 2) + 'px ' + el.color + ', 0 0 ' + (glowIntensity * 3) + 'px ' + el.color;
                    } else if (textEffect === 'skew') {
                        el._div.innerHTML = '';
                        el.content.split('').forEach((char, i) => {
                            const span = document.createElement('span');
                            span.textContent = char;
                            span.style.display = 'inline-block';
                            const skewX = Math.sin((progress * Math.PI * 4) + (i * 0.5)) * 15;
                            span.style.transform = 'skewX(' + skewX + 'deg)';
                            el._div.appendChild(span);
                        });
                    } else if (textEffect === 'flip3d') {
                        const flipAngle = (progress * 360) % 360;
                        el._div.style.transform = 'rotateY(' + flipAngle + 'deg)';
                    } else if (textEffect === 'matrix') {
                        el._div.innerHTML = '';
                        const chars = '01アイウエオカキクケコ';
                        el.content.split('').forEach((char, i) => {
                            const span = document.createElement('span');
                            if (Math.random() > 0.95) {
                                span.textContent = chars[Math.floor(Math.random() * chars.length)];
                            } else {
                                span.textContent = char;
                            }
                            span.style.color = '#00ff00';
                            span.style.textShadow = '0 0 5px #00ff00';
                            el._div.appendChild(span);
                        });
                    } else if (textEffect === 'fire') {
                        const fireColors = ['#ff0000', '#ff4500', '#ff8c00', '#ffd700', '#ffff00'];
                        const colorIndex = Math.floor((progress * fireColors.length * 3) % fireColors.length);
                        el._div.style.color = fireColors[colorIndex];
                        const fireGlow = Math.sin(progress * Math.PI * 8) * 10 + 15;
                        el._div.style.textShadow = '0 0 ' + fireGlow + 'px ' + fireColors[colorIndex] + ', 0 -5px ' + (fireGlow * 2) + 'px ' + fireColors[colorIndex];
                        const fireShake = (Math.random() - 0.5) * 2;
                        el._div.style.transform = 'translateY(' + fireShake + 'px)';
                    } else if (textEffect === 'electric') {
                        if (Math.random() > 0.8) {
                            const electricColors = ['#00ffff', '#0080ff', '#ffffff'];
                            const color = electricColors[Math.floor(Math.random() * electricColors.length)];
                            el._div.style.color = color;
                            el._div.style.textShadow = '0 0 10px ' + color + ', ' + (Math.random() * 10 - 5) + 'px ' + (Math.random() * 10 - 5) + 'px 20px ' + color;
                        } else {
                            el._div.style.color = el.color;
                            el._div.style.textShadow = 'none';
                        }
                    }
                }
            });
            
            requestAnimationFrame(animate);
        }
        
        animate();
    </script>
</body>
</html>`;

    const blob = new Blob([html], { type: 'text/html' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'animation.html';
    a.click();
    URL.revokeObjectURL(url);

    console.log('✅ HTML đã được export! Mở file để xem animation.');
}


// Sticker Management (using IndexedDB for unlimited storage)
let stickerList = [];

// Load stickers from IndexedDB
async function loadStickers() {
    try {
        if (!db) {
            await initStickerDB();
            await migrateFromLocalStorage();
        }
        stickerList = await getAllStickersFromDB();
        console.log(`📦 Loaded ${stickerList.length} stickers`);
    } catch (e) {
        console.error('❌ Error loading stickers:', e);
        stickerList = [];
    }
}

// Save single sticker to IndexedDB
async function saveSticker(sticker) {
    try {
        const id = await saveStickerToDB(sticker);
        sticker.id = id;
        console.log(`✅ Saved: ${sticker.name}`);
        return id;
    } catch (e) {
        console.error('❌ Error saving:', e);
        throw e;
    }
}

// Legacy compatibility
function saveStickers() {
    console.log('ℹ️ Using IndexedDB');
}

// Show Sticker Modal
async function showStickerModal() {
    console.log('🎨 Opening sticker modal...');
    await loadStickers();
    refreshStickerGrid();

    const modal = document.getElementById('stickerModal');
    if (modal) {
        modal.classList.add('active');
        console.log('✅ Sticker modal opened');
    } else {
        console.error('❌ Sticker modal not found!');
    }
}

// Close Sticker Modal
function closeStickerModal() {
    document.getElementById('stickerModal').classList.remove('active');
}

// Background Modal Functions
function showBackgroundModal() {
    const modal = document.getElementById('backgroundModal');
    modal.classList.add('active');

    // Set current values
    if (canvasBackground.type === 'color') {
        document.getElementById('bgColorPicker').value = canvasBackground.color;
    } else if (canvasBackground.type === 'gradient') {
        document.getElementById('gradientType').value = canvasBackground.gradient.type;
        document.getElementById('gradientAngle').value = canvasBackground.gradient.angle;
        document.getElementById('gradientColor1').value = canvasBackground.gradient.colors[0] || '#ffffff';
        document.getElementById('gradientColor2').value = canvasBackground.gradient.colors[1] || '#000000';
    }
}

function closeBackgroundModal() {
    document.getElementById('backgroundModal').classList.remove('active');
}

function applyBackgroundColor() {
    const color = document.getElementById('bgColorPicker').value;
    setBackgroundColor(color);
    closeBackgroundModal();
}

function applyBackgroundGradient() {
    const type = document.getElementById('gradientType').value;
    const angle = parseInt(document.getElementById('gradientAngle').value) || 90;
    const color1 = document.getElementById('gradientColor1').value;
    const color2 = document.getElementById('gradientColor2').value;
    setBackgroundGradient(type, angle, [color1, color2]);
    closeBackgroundModal();
}

// Upload Sticker
function uploadSticker(event) {
    const files = event.target.files;
    console.log('📤 uploadSticker called, files:', files ? files.length : 0);

    if (!files || files.length === 0) {
        console.warn('⚠️ No files selected');
        return;
    }

    let uploadCount = 0;
    let successCount = 0;
    const totalFiles = files.length;

    console.log(`🔄 Processing ${totalFiles} file(s)...`);

    // Process each file
    Array.from(files).forEach((file, index) => {
        const fileSizeKB = (file.size / 1024).toFixed(2);
        console.log(`📄 File ${index + 1}/${totalFiles}: ${file.name} (${file.type}, ${fileSizeKB} KB)`);

        // Check file type
        if (!file.type.match('image/png') && !file.type.match('image/gif')) {
            console.warn(`⚠️ Skipping ${file.name} - Only PNG/GIF accepted`);
            uploadCount++;
            checkComplete();
            return;
        }

        // Warn if file is too large
        if (file.size > 1024 * 1024) { // > 1MB
            console.warn(`⚠️ Warning: ${file.name} is large (${fileSizeKB} KB). May cause storage issues.`);
        }

        const reader = new FileReader();

        reader.onload = async function (e) {
            console.log(`✅ File loaded: ${file.name}`);

            const sticker = {
                name: file.name,
                data: e.target.result
            };

            try {
                await saveSticker(sticker);
                stickerList.push(sticker);
                console.log(`💾 Saved to IndexedDB. Total: ${stickerList.length}`);
                uploadCount++;
                successCount++;
                checkComplete();
            } catch (error) {
                console.error(`❌ Failed to save ${file.name}:`, error);
                uploadCount++;
                checkComplete();
            }
        };

        reader.onerror = function (error) {
            console.error(`❌ Error reading file ${file.name}:`, error);
            uploadCount++;
            checkComplete();
        };

        reader.readAsDataURL(file);
    });

    function checkComplete() {
        console.log(`📊 Progress: ${uploadCount}/${totalFiles}`);

        if (uploadCount === totalFiles) {
            console.log(`🎉 All files processed! Success: ${successCount}, Failed: ${totalFiles - successCount}`);

            // Refresh the sticker grid
            refreshStickerGrid();

            // Reset input
            event.target.value = '';

            // Log success message (no alert popup)
            if (successCount > 0) {
                console.log(`✅ Đã upload thành công ${successCount} sticker!`);
            } else {
                console.warn(`❌ Không có file nào được upload. Chỉ chấp nhận PNG/GIF.`);
            }
        }
    }
}

// Refresh Sticker Grid (helper function)
function refreshStickerGrid() {
    console.log('🔄 Refreshing sticker grid...');

    const grid = document.getElementById('stickerGrid');
    if (!grid) {
        console.error('❌ Sticker grid not found!');
        return;
    }

    grid.innerHTML = '';

    if (stickerList.length === 0) {
        grid.innerHTML = '<p style="text-align:center;color:#999;padding:20px;">Chưa có sticker. Upload file PNG/GIF để bắt đầu!</p>';
        console.log('📝 No stickers to display');
    } else {
        console.log(`📝 Displaying ${stickerList.length} sticker(s)`);

        stickerList.forEach((sticker, index) => {
            const item = document.createElement('div');
            item.className = 'sticker-item';

            const img = document.createElement('img');
            img.src = sticker.data;
            img.alt = sticker.name;

            const deleteBtn = document.createElement('button');
            deleteBtn.className = 'delete-sticker';
            deleteBtn.textContent = '🗑️';
            deleteBtn.onclick = (e) => {
                e.stopPropagation();
                deleteSticker(index);
            };

            item.appendChild(img);
            item.appendChild(deleteBtn);

            item.onclick = () => {
                createStickerElement(sticker.data);
                closeStickerModal();
            };

            grid.appendChild(item);
        });

        console.log('✅ Sticker grid refreshed');
    }
}

// Delete Sticker
async function deleteSticker(index) {
    console.log(`🗑️ Deleting sticker at index ${index}`);
    const sticker = stickerList[index];

    try {
        await deleteStickerFromDB(sticker.id);
        stickerList.splice(index, 1);
        refreshStickerGrid();
        console.log(`✅ Deleted. Remaining: ${stickerList.length}`);
    } catch (e) {
        console.error('❌ Error deleting:', e);
    }
}

// Clear all stickers
async function clearAllStickers() {
    console.log('🗑️ Clearing all stickers...');
    try {
        await clearAllStickersFromDB();
        stickerList = [];
        refreshStickerGrid();
        console.log('✅ Đã xóa tất cả sticker!');
    } catch (e) {
        console.error('❌ Error clearing:', e);
    }
}

// Create Sticker Element
function createStickerElement(imageData) {
    const img = new Image();
    img.onload = function () {
        const element = {
            id: Date.now(),
            type: 'image',
            src: imageData,
            x: 100,
            y: 100,
            width: Math.min(img.width, 200),
            height: Math.min(img.height, 200),
            rotation: 0,
            opacity: 1,
            animation: createAnimationObject({
                type: 'none',
                duration: 1000,
                delay: 0,
                easing: 'ease-in-out',
                x: 100,
                y: 100,
                startX: 100,
                startY: 100,
                endX: 100,
                endY: 100,
                startOpacity: 1,
                endOpacity: 1,
                startScale: 1,
                endScale: 1,
                startRotation: 0,
                endRotation: 0
            })
        };
        elements.push(element);
        selectElement(element);
        render();
        saveHistory();
    };
    img.src = imageData;
}

// Initialize stickers on load (IndexedDB)
console.log('🚀 Initializing sticker system with IndexedDB...');
initStickerDB().then(() => {
    console.log('✅ IndexedDB ready');
    return loadStickers();
}).then(() => {
    console.log(`📦 Loaded ${stickerList.length} sticker(s)`);
    getDBSize().then(size => {
        if (size) {
            console.log(`💾 Storage: ${size.used} MB / ${size.quota} MB (${size.percentage}%)`);
        }
    });
}).catch(e => {
    console.error('❌ Initialization error:', e);
});
