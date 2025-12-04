<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tạo Animation - PHP Version</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #1e1e1e; color: #fff; }
        
        .header {
            background: #2d2d30;
            padding: 8px 12px;
            display: flex;
            gap: 6px;
            align-items: center;
            border-bottom: 2px solid #007acc;
        }
        
        .header h1 { font-size: 16px; margin-right: 10px; }
        
        button {
            padding: 6px 10px;
            background: #007acc;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 12px;
        }
        
        button:hover { background: #005a9e; }
        button:active { transform: scale(0.98); }
        
        .container {
            display: flex;
            height: calc(100vh - 42px);
        }
        
        .sidebar {
            width: 200px;
            background: #252526;
            padding: 10px;
            overflow-y: auto;
        }
        
        .sidebar h3 {
            margin-bottom: 8px;
            color: #007acc;
            font-size: 13px;
        }
        
        .layer-item {
            background: #3c3c3c;
            padding: 6px 8px;
            margin-bottom: 4px;
            border-radius: 3px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.2s ease;
            border: 2px solid transparent;
            font-size: 12px;
        }
        
        .layer-item:hover { background: #4c4c4c; }
        .layer-item.active { background: #007acc; }
        
        .layer-item.dragging {
            opacity: 0.5;
            cursor: grabbing;
        }
        
        .layer-item.drag-over {
            border-color: #00d4ff;
            background: #4c4c4c;
            transform: translateY(-2px);
        }
        
        .canvas-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #1e1e1e;
            position: relative;
            overflow: auto;
        }
        
        #canvas {
            width: 1488px;
            height: 287px;
            background: #fff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
        }
        
        .element {
            position: absolute;
            cursor: move;
            user-select: none;
        }
        
        .element.selected {
            outline: 2px dashed #007acc;
            outline-offset: 2px;
        }

        .resize-handle {
            position: absolute;
            width: 12px;
            height: 12px;
            background: #007acc;
            border: 2px solid #fff;
            border-radius: 50%;
            z-index: 100;
        }

        .resize-handle.nw { top: -6px; left: -6px; cursor: nwse-resize; }
        .resize-handle.ne { top: -6px; right: -6px; cursor: nesw-resize; }
        .resize-handle.sw { bottom: -6px; left: -6px; cursor: nesw-resize; }
        .resize-handle.se { bottom: -6px; right: -6px; cursor: nwse-resize; }
        .resize-handle.n { top: -6px; left: 50%; margin-left: -6px; cursor: ns-resize; }
        .resize-handle.s { bottom: -6px; left: 50%; margin-left: -6px; cursor: ns-resize; }
        .resize-handle.w { top: 50%; left: -6px; margin-top: -6px; cursor: ew-resize; }
        .resize-handle.e { top: 50%; right: -6px; margin-top: -6px; cursor: ew-resize; }

        .rotate-handle {
            position: absolute;
            width: 12px;
            height: 12px;
            background: #00d4ff;
            border: 2px solid #fff;
            border-radius: 50%;
            top: -30px;
            left: 50%;
            margin-left: -6px;
            cursor: grab;
            z-index: 100;
        }

        .rotate-handle:active {
            cursor: grabbing;
        }

        .rotate-line {
            position: absolute;
            width: 2px;
            height: 24px;
            background: #00d4ff;
            top: -24px;
            left: 50%;
            margin-left: -1px;
            z-index: 99;
        }
        
        .timeline {
            width: 100%;
            background: #252526;
            border-top: 2px solid #007acc;
            padding: 10px;
            max-height: 180px;
            overflow-y: auto;
        }
        
        .timeline-controls {
            display: flex;
            gap: 8px;
            margin-bottom: 8px;
            align-items: center;
            font-size: 11px;
        }
        
        .timeline-container {
            position: relative;
            min-height: 120px;
        }
        
        .timeline-ruler {
            height: 20px;
            background: #2d2d30;
            border-bottom: 1px solid #555;
            position: relative;
            margin-bottom: 3px;
        }
        
        .timeline-marker {
            position: absolute;
            top: 0;
            height: 100%;
            border-left: 1px solid #666;
            font-size: 10px;
            color: #999;
            padding-left: 3px;
        }
        
        .timeline-tracks {
            position: relative;
            min-height: 90px;
        }
        
        .timeline-track {
            height: 35px;
            border-bottom: 1px solid #3c3c3c;
            position: relative;
            display: flex;
            align-items: center;
            padding: 3px 0;
        }
        
        .track-label {
            position: absolute;
            left: 0;
            width: 70px;
            padding: 3px;
            background: #2d2d30;
            font-size: 10px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            border-right: 1px solid #555;
        }
        
        .track-content {
            margin-left: 75px;
            flex: 1;
            position: relative;
            height: 100%;
        }
        
        .timeline-clip {
            position: absolute;
            height: 28px;
            background: #007acc;
            border-radius: 3px;
            cursor: move;
            display: flex;
            align-items: center;
            padding: 0 6px;
            font-size: 10px;
            white-space: nowrap;
            overflow: hidden;
            border: 2px solid transparent;
            transition: all 0.2s;
        }
        
        .timeline-clip:hover {
            border-color: #00d4ff;
            z-index: 5;
        }
        
        .timeline-clip.selected {
            border-color: #ffff00;
            z-index: 10;
        }
        
        .clip-handle {
            position: absolute;
            width: 8px;
            height: 100%;
            background: rgba(255,255,255,0.3);
            cursor: ew-resize;
            top: 0;
        }
        
        .clip-handle.left { left: 0; }
        .clip-handle.right { right: 0; }
        
        .playhead {
            position: absolute;
            width: 2px;
            height: 100%;
            background: #ff0000;
            top: 0;
            left: 0;
            z-index: 100;
            pointer-events: none;
        }
        
        .playhead::before {
            content: '';
            position: absolute;
            top: -5px;
            left: -5px;
            width: 12px;
            height: 12px;
            background: #ff0000;
            border-radius: 50%;
        }
        
        .layer-controls {
            display: flex;
            gap: 3px;
            margin-bottom: 6px;
        }
        
        .layer-controls button {
            padding: 3px 6px;
            font-size: 10px;
            flex: 1;
        }
        
        .properties {
            width: 260px;
            background: #252526;
            padding: 10px;
            overflow-y: auto;
        }
        
        .properties h3 {
            font-size: 13px;
            margin-bottom: 8px;
            color: #007acc;
        }
        
        .prop-group {
            margin-bottom: 12px;
        }
        
        .prop-group label {
            display: block;
            margin-bottom: 4px;
            font-size: 11px;
            color: #ccc;
        }
        
        .prop-group input, .prop-group select {
            width: 100%;
            padding: 5px;
            background: #3c3c3c;
            border: 1px solid #555;
            color: #fff;
            border-radius: 3px;
            font-size: 11px;
        }
        
        .effect-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px;
            margin-top: 6px;
            max-height: 300px;
            overflow-y: auto;
        }
        
        .effect-btn {
            padding: 5px;
            background: #3c3c3c;
            border: 2px solid #555;
            color: #fff;
            border-radius: 3px;
            cursor: pointer;
            font-size: 10px;
            transition: all 0.2s;
        }
        
        .effect-btn:hover {
            background: #4c4c4c;
            border-color: #007acc;
        }
        
        .effect-btn.active {
            background: #007acc;
            border-color: #007acc;
        }
        
        .btn-danger {
            background: #d13438;
            width: 100%;
            margin-top: 10px;
        }
        
        .btn-danger:hover { background: #a82a2d; }
        
        input[type="range"] {
            width: 100%;
            cursor: pointer;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.85);
            backdrop-filter: blur(10px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .modal.active { display: flex; }
        
        .modal-content {
            background: linear-gradient(145deg, #2d2d30 0%, #1f1f23 100%);
            padding: 30px;
            border-radius: 20px;
            min-width: 400px;
            max-width: 600px;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: slideUp 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        @keyframes slideUp {
            from { 
                opacity: 0;
                transform: translateY(30px) scale(0.95);
            }
            to { 
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        @media (max-width: 1400px) {
            .animation-list {
                grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            }
        }
        
        @media (max-width: 1024px) {
            .modal-content {
                max-width: 95vw !important;
                min-width: 90vw !important;
            }
            
            .animation-list {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            }
        }
        
        @media (max-width: 768px) {
            .animation-list {
                grid-template-columns: 1fr;
            }
            
            .modal-content {
                min-width: 90vw;
                max-width: 90vw;
                padding: 20px;
            }
            
            .animation-preview {
                height: 160px;
            }
        }
        
        .modal-content h2 {
            margin-bottom: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 24px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .modal-content input[type="text"] {
            width: 100%;
            padding: 12px 16px;
            margin-bottom: 20px;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        
        .modal-content input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 20px rgba(102, 126, 234, 0.3);
        }
        
        .modal-content input[type="text"]::placeholder {
            color: #888;
        }
        
        .animation-list {
            max-height: 600px;
            overflow-y: auto;
            margin-bottom: 20px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 25px;
            padding: 5px;
        }
        
        .animation-item {
            background: linear-gradient(145deg, #2a2a2e 0%, #1f1f23 100%);
            padding: 0;
            border-radius: 16px;
            display: flex;
            flex-direction: column;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(255, 255, 255, 0.05);
            overflow: hidden;
            position: relative;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }
        
        .animation-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            opacity: 0;
            transition: opacity 0.4s ease;
        }
        
        .animation-item:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 60px rgba(102, 126, 234, 0.4);
            border-color: rgba(102, 126, 234, 0.5);
        }
        
        .animation-item:hover::before {
            opacity: 1;
        }
        
        .animation-item.active-animation {
            background: linear-gradient(145deg, #1a3a52 0%, #0f2537 100%);
            border: 2px solid #00d4ff;
            box-shadow: 0 0 40px rgba(0, 212, 255, 0.3), 0 8px 32px rgba(0, 0, 0, 0.3);
        }
        
        .animation-item.active-animation::before {
            opacity: 1;
            background: linear-gradient(90deg, #00d4ff 0%, #0099cc 100%);
            height: 4px;
        }
        
        .animation-item.active-animation::after {
            content: '✓ ACTIVE';
            position: absolute;
            top: 12px;
            right: 12px;
            background: linear-gradient(135deg, #00d4ff 0%, #0099cc 100%);
            color: #000;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: bold;
            z-index: 10;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(0, 212, 255, 0.4);
            animation: pulse 2s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.9; }
        }
        
        .animation-preview {
            width: 100%;
            height: 120px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 56px;
            position: relative;
            overflow: hidden;
        }
        
        .animation-preview .preview-canvas {
            width: calc(100% - 20px);
            height: calc(100% - 20px);
            object-fit: contain;
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }
        
        .animation-preview:hover .preview-canvas {
            transform: scale(1.05);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.4);
        }
        
        .animation-preview .play-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 70px;
            height: 70px;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(10px);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            z-index: 2;
            opacity: 0;
            transition: all 0.3s ease;
            pointer-events: none;
            border: 3px solid rgba(255, 255, 255, 0.3);
        }
        
        .animation-preview:hover .play-overlay {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1.1);
        }
        
        .animation-preview .loading-spinner {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 50px;
            height: 50px;
            border: 5px solid rgba(255, 255, 255, 0.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            z-index: 3;
        }
        
        .animation-preview .preview-placeholder {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: rgba(255, 255, 255, 0.8);
            z-index: 1;
        }
        
        .animation-preview .preview-placeholder .icon {
            font-size: 64px;
            margin-bottom: 10px;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.3));
            animation: float 3s ease-in-out infinite;
        }
        
        .animation-preview .preview-placeholder .text {
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 1.5px;
        }
        
        .animation-preview::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 10s linear infinite;
        }
        
        .animation-preview::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 3s ease-in-out infinite;
        }
        
        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }
        
        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .animation-preview .preview-icon {
            position: relative;
            z-index: 1;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.3));
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        /* Loading spinner */
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Smooth transitions */
        .animation-item * {
            transition: all 0.2s ease;
        }
        
        /* Scrollbar styling */
        .animation-list::-webkit-scrollbar {
            width: 8px;
        }
        
        .animation-list::-webkit-scrollbar-track {
            background: #1e1e1e;
            border-radius: 4px;
        }
        
        .animation-list::-webkit-scrollbar-thumb {
            background: #555;
            border-radius: 4px;
        }
        
        .animation-list::-webkit-scrollbar-thumb:hover {
            background: #007acc;
        }
        
        .animation-info {
            padding: 16px;
            flex: 1;
            background: rgba(255, 255, 255, 0.02);
        }
        
        .animation-info h4 {
            margin-bottom: 12px;
            color: #fff;
            font-size: 17px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            line-height: 1.4;
        }
        
        .animation-info h4::before {
            content: '🎬';
            font-size: 20px;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
        }
        
        .animation-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 10px;
        }
        
        .animation-badge {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            padding: 6px 12px;
            border-radius: 12px;
            font-size: 11px;
            color: #999;
            display: flex;
            align-items: center;
            gap: 5px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
        }
        
        .animation-badge:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: translateY(-2px);
        }
        
        .animation-badge.duration { 
            color: #00d4ff;
            border-color: rgba(0, 212, 255, 0.2);
        }
        .animation-badge.elements { 
            color: #ffa500;
            border-color: rgba(255, 165, 0, 0.2);
        }
        .animation-badge.views { 
            color: #90ee90;
            border-color: rgba(144, 238, 144, 0.2);
        }
        
        .animation-info p {
            font-size: 12px;
            color: #888;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .animation-actions {
            display: flex;
            gap: 0;
            background: rgba(0, 0, 0, 0.2);
        }
        
        .animation-actions button {
            flex: 1;
            padding: 14px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 0;
            border: none;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            background: transparent;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .animation-actions button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: left 0.5s ease;
        }
        
        .animation-actions button:hover::before {
            left: 100%;
        }
        
        .animation-actions button:last-child {
            border-right: none;
            border-bottom-right-radius: 16px;
        }
        
        .animation-actions button:first-child {
            border-bottom-left-radius: 16px;
        }
        
        .animation-actions button:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transform: translateY(-2px);
        }
        
        .animation-actions button.btn-danger {
            color: #ff6b6b;
        }
        
        .animation-actions button.btn-danger:hover {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: #fff;
        }
        
        .animation-actions button.btn-success {
            color: #51cf66;
        }
        
        .animation-actions button.btn-success:hover {
            background: linear-gradient(135deg, #51cf66 0%, #37b24d 100%);
            color: #fff;
        }
        
        .icon-grid {
            display: grid;
            grid-template-columns: repeat(8, 1fr);
            gap: 8px;
            margin-bottom: 15px;
            max-height: 400px;
            overflow-y: auto;
        }
        
        .icon-item {
            background: #3c3c3c;
            padding: 12px;
            border-radius: 4px;
            cursor: pointer;
            text-align: center;
            font-size: 32px;
            transition: all 0.2s;
            border: 2px solid transparent;
        }
        
        .icon-item:hover {
            background: #4c4c4c;
            transform: scale(1.1);
            border-color: #007acc;
        }
        
        .sticker-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 15px;
            max-height: 400px;
            overflow-y: auto;
        }
        
        .sticker-item {
            background: #3c3c3c;
            padding: 10px;
            border-radius: 4px;
            cursor: pointer;
            text-align: center;
            transition: all 0.2s;
            border: 2px solid transparent;
            position: relative;
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .sticker-item img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        
        .sticker-item:hover {
            background: #4c4c4c;
            transform: scale(1.05);
            border-color: #007acc;
        }
        
        .shape-btn {
            transition: all 0.2s;
        }
        
        .shape-btn:hover {
            background: #4c4c4c !important;
            transform: scale(1.05);
            border-color: #007acc !important;
        }
        
        .sticker-item .delete-sticker {
            position: absolute;
            top: 5px;
            right: 5px;
            background: #d13438;
            color: white;
            border: none;
            border-radius: 3px;
            padding: 3px 6px;
            font-size: 10px;
            cursor: pointer;
            opacity: 0;
            transition: opacity 0.2s;
        }
        
        .sticker-item:hover .delete-sticker {
            opacity: 1;
        }
        
        .settings-panel {
            background: #3c3c3c;
            padding: 8px;
            border-radius: 3px;
            margin-bottom: 10px;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 6px;
            font-size: 11px;
        }
        
        .checkbox-group input[type="checkbox"] {
            width: auto;
        }
        
        .checkbox-group label {
            margin: 0;
        }
        
        #canvas {
            background-image: 
                linear-gradient(rgba(0,0,0,.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0,0,0,.05) 1px, transparent 1px);
            background-size: 20px 20px;
        }
        
        #canvas.no-grid {
            background-image: none;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎬 Animation Studio</h1>
        <button onclick="showSaveModal()">💾</button>
        <button onclick="showLoadModal()">📂</button>
        <button onclick="newAnimation()">📄</button>
        <div style="border-left: 1px solid #555; height: 20px; margin: 0 3px;"></div>
        <button onclick="addText()">➕ Chữ</button>
        <button onclick="showShapeModal()">⬜ Hình</button>
        <button onclick="addImage()">🖼️ Ảnh</button>
        <button onclick="addIcon()">😀 Icon</button>
        <button onclick="showStickerModal()">🎨 Sticker</button>
        <div style="border-left: 1px solid #555; height: 20px; margin: 0 3px;"></div>
        <button onclick="showBackgroundModal()">🎨 Nền</button>
        <div style="border-left: 1px solid #555; height: 20px; margin: 0 3px;"></div>
        <button id="playPauseBtn" onclick="togglePlayPause()">▶️</button>
        <button onclick="resetAnimation()">🔄</button>
    </div>
    
    <div class="container">
        <div class="sidebar">
            <h3>Lớp</h3>
            <div class="layer-controls">
                <button onclick="moveLayerUp()" title="Di chuyển lên">⬆️</button>
                <button onclick="moveLayerDown()" title="Di chuyển xuống">⬇️</button>
                <button onclick="moveLayerToTop()" title="Lên trên cùng">⏫</button>
                <button onclick="moveLayerToBottom()" title="Xuống dưới cùng">⏬</button>
            </div>
            <div id="layersList"></div>
        </div>
        
        <div class="canvas-area">
            <div id="canvas"></div>
            
            <div class="timeline">
                <div class="timeline-controls">
                    <span><span id="currentTime">0.0</span>s</span>
                    <input type="range" id="timeSlider" min="0" max="5000" value="0" style="flex: 1;">
                    <span>Tổng: <input type="number" id="duration" value="3" min="1" max="10" style="width:40px">s</span>
                </div>
                <div class="timeline-container">
                    <div class="timeline-ruler" id="timelineRuler"></div>
                    <div class="timeline-tracks" id="timelineTracks">
                        <div class="playhead" id="playhead"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="properties">
            <h3>Thuộc tính</h3>
            <div class="settings-panel">
                <div class="checkbox-group">
                    <input type="checkbox" id="gridToggle" checked onchange="toggleGrid()">
                    <label for="gridToggle">Hiển thị lưới</label>
                </div>
                <div class="checkbox-group">
                    <input type="checkbox" id="snapToggle" checked onchange="toggleSnap()">
                    <label for="snapToggle">Căn chỉnh lưới</label>
                </div>
                <div class="checkbox-group">
                    <input type="checkbox" id="autoResizeFontToggle" checked onchange="toggleAutoResizeFont()">
                    <label for="autoResizeFontToggle">Tự động resize chữ</label>
                </div>
            </div>
            <div id="propertiesPanel">
                <p style="color: #888;">Chọn một phần tử để chỉnh sửa</p>
            </div>
        </div>
    </div>
    
    <!-- Save Modal -->
    <div id="saveModal" class="modal">
        <div class="modal-content">
            <h2>💾 Lưu Animation</h2>
            <input type="text" id="animationName" placeholder="Nhập tên animation...">
            <button onclick="saveAnimation()">Lưu</button>
            <button onclick="closeSaveModal()" style="background: #555; margin-left: 10px;">Hủy</button>
        </div>
    </div>
    
    <!-- Load Modal -->
    <div id="loadModal" class="modal">
        <div class="modal-content" style="max-width: 1200px; min-width: 800px;">
            <h2>📂 Danh Sách Animation</h2>
            <input type="text" id="animationSearch" placeholder="🔍 Tìm kiếm animation..." 
                   style="margin-bottom: 15px;" 
                   oninput="filterAnimations()">
            <div id="animationList" class="animation-list"></div>
            <button onclick="closeLoadModal()" style="background: #555; width: 100%;">Đóng</button>
        </div>
    </div>
    
    <!-- Icon Picker Modal -->
    <div id="iconModal" class="modal">
        <div class="modal-content">
            <h2>😀 Chọn Icon/Emoji</h2>
            <input type="text" id="iconSearch" placeholder="Tìm kiếm icon..." style="margin-bottom: 15px;" oninput="filterIcons()">
            <div class="icon-grid" id="iconGrid"></div>
            <button onclick="closeIconModal()" style="background: #555;">Đóng</button>
        </div>
    </div>
    
    <!-- Sticker Picker Modal -->
    <div id="stickerModal" class="modal">
        <div class="modal-content">
            <h2>🎨 Chọn Sticker</h2>
            <div id="stickerUploadArea" style="margin-bottom: 15px;">
                <button onclick="document.getElementById('stickerUpload').click()">📤 Upload Sticker (PNG/GIF)</button>
                <button onclick="clearAllStickers()" style="background: #d13438; margin-left: 10px;">🗑️ Xóa tất cả</button>
                <input type="file" id="stickerUpload" accept="image/png,image/gif" multiple style="display:none" onchange="uploadSticker(event)">
                <p style="font-size: 11px; color: #999; margin-top: 8px;">💡 Tip: Dùng file nhỏ (< 500KB) để tránh đầy bộ nhớ</p>
            </div>
            <div class="sticker-grid" id="stickerGrid">
                <p style="text-align:center;color:#999;padding:20px;">Chưa có sticker. Upload file PNG để bắt đầu!</p>
            </div>
            <button onclick="closeStickerModal()" style="background: #555;">Đóng</button>
        </div>
    </div>

    <!-- Background Modal -->
    <div id="backgroundModal" class="modal">
        <div class="modal-content" style="max-width: 500px;">
            <h2>🎨 Chọn Nền Canvas</h2>
            
            <div style="margin-bottom: 20px;">
                <h3 style="color: #007acc; font-size: 14px; margin-bottom: 10px;">🎨 Màu đơn</h3>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="color" id="bgColorPicker" value="#ffffff" style="width: 60px; height: 40px; cursor: pointer;">
                    <button onclick="applyBackgroundColor()">Áp dụng màu</button>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <h3 style="color: #007acc; font-size: 14px; margin-bottom: 10px;">🌈 Gradient</h3>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <div style="display: flex; gap: 10px;">
                        <select id="gradientType" style="flex: 1; padding: 8px; background: #3c3c3c; color: #fff; border: 1px solid #555; border-radius: 3px;">
                            <option value="linear">Linear</option>
                            <option value="radial">Radial</option>
                        </select>
                        <input type="number" id="gradientAngle" value="90" min="0" max="360" placeholder="Góc" style="width: 80px; padding: 8px; background: #3c3c3c; color: #fff; border: 1px solid #555; border-radius: 3px;">
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <input type="color" id="gradientColor1" value="#ffffff" style="width: 60px; height: 40px; cursor: pointer;">
                        <input type="color" id="gradientColor2" value="#000000" style="width: 60px; height: 40px; cursor: pointer;">
                        <button onclick="applyBackgroundGradient()" style="flex: 1;">Áp dụng gradient</button>
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <h3 style="color: #007acc; font-size: 14px; margin-bottom: 10px;">🖼️ Hình ảnh</h3>
                <button onclick="uploadBackgroundImage()">📤 Upload ảnh nền</button>
            </div>

            <button onclick="closeBackgroundModal()" style="background: #555;">Đóng</button>
        </div>
    </div>

    <!-- Shape Picker Modal -->
    <div id="shapeModal" class="modal">
        <div class="modal-content" style="max-width: 600px;">
            <h2>⬜ Chọn Hình Dạng</h2>
            
            <div class="shape-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin: 20px 0;">
                <button onclick="addShapeType('rectangle')" class="shape-btn" style="padding: 30px; font-size: 40px; background: #3c3c3c; border: 2px solid #555; border-radius: 8px; cursor: pointer;">
                    ▭<br><span style="font-size: 12px;">Chữ nhật</span>
                </button>
                <button onclick="addShapeType('square')" class="shape-btn" style="padding: 30px; font-size: 40px; background: #3c3c3c; border: 2px solid #555; border-radius: 8px; cursor: pointer;">
                    ◼<br><span style="font-size: 12px;">Vuông</span>
                </button>
                <button onclick="addShapeType('circle')" class="shape-btn" style="padding: 30px; font-size: 40px; background: #3c3c3c; border: 2px solid #555; border-radius: 8px; cursor: pointer;">
                    ●<br><span style="font-size: 12px;">Tròn</span>
                </button>
                <button onclick="addShapeType('ellipse')" class="shape-btn" style="padding: 30px; font-size: 40px; background: #3c3c3c; border: 2px solid #555; border-radius: 8px; cursor: pointer;">
                    ⬭<br><span style="font-size: 12px;">Elip</span>
                </button>
                <button onclick="addShapeType('triangle')" class="shape-btn" style="padding: 30px; font-size: 40px; background: #3c3c3c; border: 2px solid #555; border-radius: 8px; cursor: pointer;">
                    ▲<br><span style="font-size: 12px;">Tam giác</span>
                </button>
                <button onclick="addShapeType('star')" class="shape-btn" style="padding: 30px; font-size: 40px; background: #3c3c3c; border: 2px solid #555; border-radius: 8px; cursor: pointer;">
                    ★<br><span style="font-size: 12px;">Ngôi sao</span>
                </button>
                <button onclick="addShapeType('heart')" class="shape-btn" style="padding: 30px; font-size: 40px; background: #3c3c3c; border: 2px solid #555; border-radius: 8px; cursor: pointer;">
                    ♥<br><span style="font-size: 12px;">Trái tim</span>
                </button>
                <button onclick="addShapeType('diamond')" class="shape-btn" style="padding: 30px; font-size: 40px; background: #3c3c3c; border: 2px solid #555; border-radius: 8px; cursor: pointer;">
                    ◆<br><span style="font-size: 12px;">Kim cương</span>
                </button>
                <button onclick="addShapeType('hexagon')" class="shape-btn" style="padding: 30px; font-size: 40px; background: #3c3c3c; border: 2px solid #555; border-radius: 8px; cursor: pointer;">
                    ⬡<br><span style="font-size: 12px;">Lục giác</span>
                </button>
            </div>

            <button onclick="closeShapeModal()" style="background: #555;">Đóng</button>
        </div>
    </div>
    <input type="file" id="imageInput" accept="image/*" style="display:none">
    <input type="file" id="audioInput" accept="audio/*" style="display:none">
    
    <script src="sticker-storage.js?v=<?php echo time(); ?>"></script>
    <script src="animation.js?v=<?php echo time(); ?>&bust=<?php echo rand(); ?>"></script>
    <script src="animation-db.js?v=<?php echo time(); ?>&bust=<?php echo rand(); ?>"></script>
    <script>
        // Inline Sticker Upload Handler (to avoid cache issues)
        function handleStickerUpload(event) {
            console.log('🎯 INLINE handleStickerUpload called!');
            const files = event.target.files;
            console.log('📁 Files selected:', files ? files.length : 0);
            
            if (!files || files.length === 0) {
                console.warn('⚠️ No files selected');
                alert('⚠️ Không có file nào được chọn!');
                return;
            }
            
            let processed = 0;
            let success = 0;
            const total = files.length;
            
            console.log(`🔄 Processing ${total} file(s)...`);
            
            Array.from(files).forEach((file, index) => {
                console.log(`📄 File ${index + 1}: ${file.name} (${file.type})`);
                
                if (!file.type.match('image/png') && !file.type.match('image/gif')) {
                    console.warn(`⚠️ Skipped: ${file.name}`);
                    processed++;
                    checkDone();
                    return;
                }
                
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    console.log(`✅ Loaded: ${file.name}`);
                    
                    // Add to stickerList (from animation.js)
                    if (typeof stickerList !== 'undefined') {
                        stickerList.push({
                            name: file.name,
                            data: e.target.result
                        });
                        console.log(`💾 Added to stickerList. Total: ${stickerList.length}`);
                        
                        // Save to localStorage
                        if (typeof saveStickers === 'function') {
                            saveStickers();
                            console.log('💾 Saved to localStorage');
                        }
                    } else {
                        console.error('❌ stickerList not found!');
                    }
                    
                    success++;
                    processed++;
                    checkDone();
                };
                
                reader.onerror = function() {
                    console.error(`❌ Error: ${file.name}`);
                    processed++;
                    checkDone();
                };
                
                reader.readAsDataURL(file);
            });
            
            function checkDone() {
                console.log(`📊 Progress: ${processed}/${total}`);
                
                if (processed === total) {
                    console.log(`🎉 Done! Success: ${success}/${total}`);
                    
                    // Refresh grid
                    if (typeof refreshStickerGrid === 'function') {
                        refreshStickerGrid();
                        console.log('🔄 Grid refreshed');
                    } else if (typeof showStickerModal === 'function') {
                        showStickerModal();
                        console.log('🔄 Modal refreshed');
                    }
                    
                    // Reset input
                    event.target.value = '';
                    
                    // Show message
                    if (success > 0) {
                        alert(`✅ Đã upload thành công ${success} sticker!`);
                    } else {
                        alert(`❌ Không có file nào được upload. Chỉ chấp nhận PNG/GIF.`);
                    }
                }
            }
        }
        
        // Auto-load animation from URL parameter
        window.addEventListener('DOMContentLoaded', () => {
            console.log('🚀 Page loaded - Inline script active');
            
            const urlParams = new URLSearchParams(window.location.search);
            const loadId = urlParams.get('load');
            
            if (loadId) {
                setTimeout(() => {
                    loadAnimation(parseInt(loadId));
                }, 500);
            }
            
            // Debug: Check drag and drop after page loads
            setTimeo
    </script>
</body>
</html>
