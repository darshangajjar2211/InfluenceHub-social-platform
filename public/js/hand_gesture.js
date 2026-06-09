// Hand Gesture Tracking for Scrolling and Clicking using MediaPipe
document.addEventListener('DOMContentLoaded', () => {
    // 1. Inject Camera & Cursor Elements
    const gestureUI = `
        <video id="gesture-video" style="display: none;"></video>
        <canvas id="gesture-canvas" width="160" height="120" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999; border-radius: 8px; border: 2px solid #4f46e5; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transform: scaleX(-1); background: #000;"></canvas>
        <div id="gesture-cursor" style="position: fixed; top: 0; left: 0; width: 20px; height: 20px; background-color: rgba(79, 70, 229, 0.8); border: 2px solid white; border-radius: 50%; pointer-events: none; z-index: 10000; transform: translate(-50%, -50%); transition: transform 0.1s; display: none;"></div>
        <div id="gesture-status" style="position: fixed; bottom: 150px; right: 20px; background: rgba(0,0,0,0.7); color: white; padding: 5px 10px; border-radius: 4px; font-size: 12px; z-index: 9999;">Initializing Camera...</div>
    `;
    document.body.insertAdjacentHTML('beforeend', gestureUI);

    const videoElement = document.getElementById('gesture-video');
    const canvasElement = document.getElementById('gesture-canvas');
    const canvasCtx = canvasElement.getContext('2d');
    const cursorElement = document.getElementById('gesture-cursor');
    const statusElement = document.getElementById('gesture-status');

    let isPinching = false;
    let isScrolling = false;
    let lastScrollY = 0;
    
    // To smooth cursor movement
    let cursorX = window.innerWidth / 2;
    let cursorY = window.innerHeight / 2;
    
    // Load MediaPipe Hands
    const hands = new Hands({locateFile: (file) => {
        return `https://cdn.jsdelivr.net/npm/@mediapipe/hands/${file}`;
    }});
    
    hands.setOptions({
        maxNumHands: 1,
        modelComplexity: 1,
        minDetectionConfidence: 0.7,
        minTrackingConfidence: 0.7
    });

    hands.onResults(onResults);

    const camera = new Camera(videoElement, {
        onFrame: async () => {
            await hands.send({image: videoElement});
        },
        width: 640,
        height: 480
    });
    
    camera.start()
        .then(() => {
            statusElement.innerText = "Gesture Control Active ✋\n1 Finger: Move | Pinch: Click | 2 Fingers: Scroll";
            setTimeout(() => { statusElement.style.display = 'none'; }, 5000);
        })
        .catch(err => {
            statusElement.innerText = "Camera Access Denied";
            console.error(err);
        });

    function getDistance(p1, p2) {
        return Math.sqrt(Math.pow(p1.x - p2.x, 2) + Math.pow(p1.y - p2.y, 2));
    }

    function onResults(results) {
        canvasCtx.save();
        canvasCtx.clearRect(0, 0, canvasElement.width, canvasElement.height);
        canvasCtx.drawImage(results.image, 0, 0, canvasElement.width, canvasElement.height);
        
        if (results.multiHandLandmarks && results.multiHandLandmarks.length > 0) {
            cursorElement.style.display = 'block';
            const landmarks = results.multiHandLandmarks[0];
            
            // Draw Hand on small canvas
            drawConnectors(canvasCtx, landmarks, HAND_CONNECTIONS, {color: '#ffffff', lineWidth: 2});
            drawLandmarks(canvasCtx, landmarks, {color: '#4f46e5', lineWidth: 1, radius: 2});

            // 1. Moving Cursor (Index Finger Tip - Landmark 8)
            // Note: Camera is mirrored horizontally in reality, so we flip X
            const indexTip = landmarks[8];
            const targetX = (1 - indexTip.x) * window.innerWidth;
            const targetY = indexTip.y * window.innerHeight;
            
            // Smooth movement
            cursorX += (targetX - cursorX) * 0.3;
            cursorY += (targetY - cursorY) * 0.3;
            
            cursorElement.style.left = `${cursorX}px`;
            cursorElement.style.top = `${cursorY}px`;

            // 2. Clicking (Pinch detection between Thumb(4) and Index(8))
            const thumbTip = landmarks[4];
            const pinchDistance = getDistance(thumbTip, indexTip);
            
            if (pinchDistance < 0.05) { // Pinch threshold
                if (!isPinching) {
                    isPinching = true;
                    cursorElement.style.transform = 'translate(-50%, -50%) scale(0.5)';
                    cursorElement.style.backgroundColor = 'rgba(239, 68, 68, 0.8)'; // Red on click
                    
                    // Simulate Click
                    simulateClick(cursorX, cursorY);
                }
            } else {
                if (isPinching) {
                    isPinching = false;
                    cursorElement.style.transform = 'translate(-50%, -50%) scale(1)';
                    cursorElement.style.backgroundColor = 'rgba(79, 70, 229, 0.8)';
                }
            }

            // 3. Scrolling (Two fingers up - Index(8) and Middle(12))
            const middleTip = landmarks[12];
            const ringTip = landmarks[16];
            const pinkyTip = landmarks[20];
            
            // Check if index and middle are up, and ring/pinky are down
            const isTwoFingersUp = indexTip.y < landmarks[6].y && 
                                   middleTip.y < landmarks[10].y && 
                                   ringTip.y > landmarks[14].y && 
                                   pinkyTip.y > landmarks[18].y;

            if (isTwoFingersUp && !isPinching) {
                cursorElement.style.backgroundColor = 'rgba(34, 197, 94, 0.8)'; // Green on scroll
                const currentY = (indexTip.y + middleTip.y) / 2;
                
                if (isScrolling) {
                    const deltaY = currentY - lastScrollY;
                    // Multiply by a factor for scroll speed
                    const scrollContainer = document.querySelector('.overflow-y-auto') || window;
                    scrollContainer.scrollBy(0, deltaY * 1500); 
                }
                
                lastScrollY = currentY;
                isScrolling = true;
            } else {
                isScrolling = false;
                if(!isPinching) {
                    cursorElement.style.backgroundColor = 'rgba(79, 70, 229, 0.8)';
                }
            }
        } else {
            cursorElement.style.display = 'none';
            isScrolling = false;
        }
        canvasCtx.restore();
    }

    function simulateClick(x, y) {
        const element = document.elementFromPoint(x, y);
        if (element) {
            // Trigger standard click event
            const clickEvent = new MouseEvent('click', {
                view: window,
                bubbles: true,
                cancelable: true,
                clientX: x,
                clientY: y
            });
            element.dispatchEvent(clickEvent);
            
            // Focus if it's an input
            if(element.tagName === 'INPUT' || element.tagName === 'TEXTAREA') {
                element.focus();
            }
        }
    }
});
