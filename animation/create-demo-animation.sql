-- SQL để tạo một animation demo đơn giản
-- Chạy script này để tạo animation test

-- Xóa animation demo cũ nếu có
DELETE FROM animations WHERE name = 'Demo Banner Animation';

-- Tạo animation demo mới
INSERT INTO animations (name, elements, duration, background, is_active) VALUES (
    'Demo Banner Animation',
    '[
        {
            "id": 1,
            "type": "text",
            "content": "Chào mừng đến với THCS Lý Tự Trọng",
            "x": 200,
            "y": 150,
            "width": 400,
            "height": 60,
            "fontSize": 32,
            "color": "#ffffff",
            "fontFamily": "Arial",
            "fontWeight": "bold",
            "animation": {
                "type": "fadeIn",
                "duration": 1500,
                "delay": 0,
                "easing": "ease-in-out",
                "iterations": 1,
                "direction": "normal",
                "fillMode": "forwards",
                "startTime": 0,
                "startX": 200,
                "startY": 150,
                "endX": 200,
                "endY": 150,
                "startOpacity": 0,
                "endOpacity": 1,
                "startScale": 1,
                "endScale": 1,
                "startRotation": 0,
                "endRotation": 0
            }
        },
        {
            "id": 2,
            "type": "text",
            "content": "Nơi ươm mầm tri thức",
            "x": 250,
            "y": 230,
            "width": 300,
            "height": 40,
            "fontSize": 24,
            "color": "#ffeb3b",
            "fontFamily": "Arial",
            "fontWeight": "normal",
            "animation": {
                "type": "slideInLeft",
                "duration": 1000,
                "delay": 500,
                "easing": "ease-out",
                "iterations": 1,
                "direction": "normal",
                "fillMode": "forwards",
                "startTime": 500,
                "startX": -200,
                "startY": 230,
                "endX": 250,
                "endY": 230,
                "startOpacity": 1,
                "endOpacity": 1,
                "startScale": 1,
                "endScale": 1,
                "startRotation": 0,
                "endRotation": 0
            }
        },
        {
            "id": 3,
            "type": "shape",
            "shapeType": "star",
            "x": 100,
            "y": 100,
            "width": 50,
            "height": 50,
            "color": "#ffeb3b",
            "animation": {
                "type": "zoomIn",
                "duration": 800,
                "delay": 1000,
                "easing": "ease-in-out",
                "iterations": 1,
                "direction": "normal",
                "fillMode": "forwards",
                "startTime": 1000,
                "startX": 100,
                "startY": 100,
                "endX": 100,
                "endY": 100,
                "startOpacity": 0,
                "endOpacity": 1,
                "startScale": 0,
                "endScale": 1,
                "startRotation": 0,
                "endRotation": 360
            }
        },
        {
            "id": 4,
            "type": "shape",
            "shapeType": "star",
            "x": 650,
            "y": 100,
            "width": 50,
            "height": 50,
            "color": "#ffeb3b",
            "animation": {
                "type": "zoomIn",
                "duration": 800,
                "delay": 1200,
                "easing": "ease-in-out",
                "iterations": 1,
                "direction": "normal",
                "fillMode": "forwards",
                "startTime": 1200,
                "startX": 650,
                "startY": 100,
                "endX": 650,
                "endY": 100,
                "startOpacity": 0,
                "endOpacity": 1,
                "startScale": 0,
                "endScale": 1,
                "startRotation": 0,
                "endRotation": -360
            }
        }
    ]',
    3,
    '{"type":"gradient","gradient":{"type":"linear","angle":135,"colors":["#667eea","#764ba2"]}}',
    0
);

-- Lấy ID của animation vừa tạo
SELECT LAST_INSERT_ID() as animation_id;

-- Hướng dẫn kích hoạt
SELECT 'Animation demo đã được tạo! Để kích hoạt, chạy lệnh sau:' as message;
SELECT CONCAT('UPDATE animations SET is_active=1 WHERE id=', LAST_INSERT_ID(), ';') as command;
