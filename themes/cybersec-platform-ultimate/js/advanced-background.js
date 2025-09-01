/**
 * Advanced Dynamic Background System
 * نظام الخلفية الديناميكية المتقدم
 */

class AdvancedDynamicBackground {
    constructor() {
        this.canvas = null;
        this.ctx = null;
        this.width = 0;
        this.height = 0;
        this.animationId = null;
        
        // عناصر النظام
        this.nodes = [];
        this.particles = [];
        this.waves = [];
        this.scanLines = [];
        this.hexagons = [];
        this.dataStreams = [];
        
        // إعدادات النظام
        this.settings = {
            nodeCount: 80,
            particleCount: 150,
            waveCount: 3,
            scanLineCount: 5,
            hexagonCount: 12,
            dataStreamCount: 8,
            connectionDistance: 120,
            mouseInfluence: 150,
            colors: {
                primary: '#00d4ff',
                secondary: '#e94560',
                accent: '#00ff88',
                warning: '#ffaa00',
                nodes: 'rgba(0, 212, 255, 0.8)',
                connections: 'rgba(0, 212, 255, 0.3)',
                particles: 'rgba(0, 255, 136, 0.6)',
                waves: 'rgba(233, 69, 96, 0.4)',
                scanLines: 'rgba(255, 170, 0, 0.5)',
                hexagons: 'rgba(0, 212, 255, 0.2)',
                dataStreams: 'rgba(0, 255, 136, 0.7)'
            }
        };
        
        this.mouse = { x: 0, y: 0 };
        this.time = 0;
        
        this.init();
    }
    
    init() {
        this.createCanvas();
        this.setupEventListeners();
        this.generateElements();
        this.animate();
    }
    
    createCanvas() {
        // إنشاء الكانفاس الرئيسي
        this.canvas = document.createElement('canvas');
        this.canvas.id = 'advanced-dynamic-background';
        this.canvas.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -10;
            pointer-events: none;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%);
        `;
        
        document.body.insertBefore(this.canvas, document.body.firstChild);
        this.ctx = this.canvas.getContext('2d');
        this.resize();
    }
    
    setupEventListeners() {
        window.addEventListener('resize', () => this.resize());
        window.addEventListener('mousemove', (e) => {
            this.mouse.x = e.clientX;
            this.mouse.y = e.clientY;
        });
        
        // تأثيرات لوحة المفاتيح
        window.addEventListener('keydown', (e) => {
            if (e.code === 'Space') {
                this.triggerPulseEffect();
            }
        });
    }
    
    resize() {
        this.width = window.innerWidth;
        this.height = window.innerHeight;
        this.canvas.width = this.width;
        this.canvas.height = this.height;
        
        // إعادة توليد العناصر عند تغيير الحجم
        this.generateElements();
    }
    
    generateElements() {
        this.generateNodes();
        this.generateParticles();
        this.generateWaves();
        this.generateScanLines();
        this.generateHexagons();
        this.generateDataStreams();
    }
    
    generateNodes() {
        this.nodes = [];
        for (let i = 0; i < this.settings.nodeCount; i++) {
            this.nodes.push({
                x: Math.random() * this.width,
                y: Math.random() * this.height,
                vx: (Math.random() - 0.5) * 0.5,
                vy: (Math.random() - 0.5) * 0.5,
                radius: Math.random() * 3 + 1,
                pulse: Math.random() * Math.PI * 2,
                pulseSpeed: 0.02 + Math.random() * 0.03,
                connections: []
            });
        }
    }
    
    generateParticles() {
        this.particles = [];
        for (let i = 0; i < this.settings.particleCount; i++) {
            this.particles.push({
                x: Math.random() * this.width,
                y: Math.random() * this.height,
                vx: (Math.random() - 0.5) * 2,
                vy: (Math.random() - 0.5) * 2,
                size: Math.random() * 2 + 0.5,
                opacity: Math.random() * 0.8 + 0.2,
                life: Math.random() * 100 + 50,
                maxLife: 150,
                color: Math.random() > 0.5 ? this.settings.colors.particles : this.settings.colors.primary
            });
        }
    }
    
    generateWaves() {
        this.waves = [];
        for (let i = 0; i < this.settings.waveCount; i++) {
            this.waves.push({
                amplitude: 50 + Math.random() * 100,
                frequency: 0.01 + Math.random() * 0.02,
                phase: Math.random() * Math.PI * 2,
                speed: 0.005 + Math.random() * 0.01,
                y: (this.height / this.settings.waveCount) * i + this.height / 4,
                opacity: 0.3 + Math.random() * 0.4
            });
        }
    }
    
    generateScanLines() {
        this.scanLines = [];
        for (let i = 0; i < this.settings.scanLineCount; i++) {
            this.scanLines.push({
                y: Math.random() * this.height,
                speed: 1 + Math.random() * 3,
                opacity: 0.1 + Math.random() * 0.3,
                width: this.width,
                height: 2 + Math.random() * 4,
                direction: Math.random() > 0.5 ? 1 : -1
            });
        }
    }
    
    generateHexagons() {
        this.hexagons = [];
        for (let i = 0; i < this.settings.hexagonCount; i++) {
            this.hexagons.push({
                x: Math.random() * this.width,
                y: Math.random() * this.height,
                size: 20 + Math.random() * 40,
                rotation: Math.random() * Math.PI * 2,
                rotationSpeed: (Math.random() - 0.5) * 0.02,
                opacity: 0.1 + Math.random() * 0.3,
                pulse: Math.random() * Math.PI * 2,
                pulseSpeed: 0.01 + Math.random() * 0.02
            });
        }
    }
    
    generateDataStreams() {
        this.dataStreams = [];
        for (let i = 0; i < this.settings.dataStreamCount; i++) {
            const stream = {
                x: Math.random() * this.width,
                y: -50,
                width: 2 + Math.random() * 4,
                height: 20 + Math.random() * 80,
                speed: 2 + Math.random() * 6,
                opacity: 0.3 + Math.random() * 0.5,
                data: [],
                lastDataTime: 0
            };
            
            // إنشاء نقاط البيانات
            for (let j = 0; j < 10; j++) {
                stream.data.push({
                    offset: j * 15,
                    intensity: Math.random()
                });
            }
            
            this.dataStreams.push(stream);
        }
    }
    
    animate() {
        this.time += 0.016; // ~60fps
        
        this.ctx.clearRect(0, 0, this.width, this.height);
        
        // رسم الطبقات بالترتيب
        this.drawWaves();
        this.drawHexagons();
        this.drawNodes();
        this.drawConnections();
        this.drawParticles();
        this.drawScanLines();
        this.drawDataStreams();
        this.drawMouseEffect();
        
        // تحديث العناصر
        this.updateNodes();
        this.updateParticles();
        this.updateWaves();
        this.updateScanLines();
        this.updateHexagons();
        this.updateDataStreams();
        
        this.animationId = requestAnimationFrame(() => this.animate());
    }
    
    drawNodes() {
        this.nodes.forEach(node => {
            const pulseSize = Math.sin(node.pulse) * 0.5 + 1;
            const distance = Math.sqrt(
                Math.pow(this.mouse.x - node.x, 2) + 
                Math.pow(this.mouse.y - node.y, 2)
            );
            
            let opacity = 0.8;
            let size = node.radius * pulseSize;
            
            // تأثير الماوس
            if (distance < this.settings.mouseInfluence) {
                const influence = 1 - (distance / this.settings.mouseInfluence);
                opacity += influence * 0.5;
                size += influence * 3;
            }
            
            this.ctx.beginPath();
            this.ctx.arc(node.x, node.y, size, 0, Math.PI * 2);
            this.ctx.fillStyle = this.settings.colors.nodes.replace('0.8', opacity.toString());
            this.ctx.fill();
            
            // هالة مضيئة
            const gradient = this.ctx.createRadialGradient(
                node.x, node.y, 0,
                node.x, node.y, size * 3
            );
            gradient.addColorStop(0, this.settings.colors.primary.replace(')', ', 0.3)').replace('rgb', 'rgba'));
            gradient.addColorStop(1, 'rgba(0, 212, 255, 0)');
            
            this.ctx.beginPath();
            this.ctx.arc(node.x, node.y, size * 3, 0, Math.PI * 2);
            this.ctx.fillStyle = gradient;
            this.ctx.fill();
        });
    }
    
    drawConnections() {
        for (let i = 0; i < this.nodes.length; i++) {
            for (let j = i + 1; j < this.nodes.length; j++) {
                const dx = this.nodes[i].x - this.nodes[j].x;
                const dy = this.nodes[i].y - this.nodes[j].y;
                const distance = Math.sqrt(dx * dx + dy * dy);
                
                if (distance < this.settings.connectionDistance) {
                    const opacity = (1 - distance / this.settings.connectionDistance) * 0.5;
                    
                    // خط متدرج
                    const gradient = this.ctx.createLinearGradient(
                        this.nodes[i].x, this.nodes[i].y,
                        this.nodes[j].x, this.nodes[j].y
                    );
                    gradient.addColorStop(0, this.settings.colors.primary.replace(')', `, ${opacity})`).replace('rgb', 'rgba'));
                    gradient.addColorStop(0.5, this.settings.colors.accent.replace(')', `, ${opacity * 1.5})`).replace('rgb', 'rgba'));
                    gradient.addColorStop(1, this.settings.colors.primary.replace(')', `, ${opacity})`).replace('rgb', 'rgba'));
                    
                    this.ctx.beginPath();
                    this.ctx.moveTo(this.nodes[i].x, this.nodes[i].y);
                    this.ctx.lineTo(this.nodes[j].x, this.nodes[j].y);
                    this.ctx.strokeStyle = gradient;
                    this.ctx.lineWidth = 1 + opacity * 2;
                    this.ctx.stroke();
                    
                    // تأثير البيانات المتدفقة
                    if (Math.random() > 0.98) {
                        this.createDataPacket(this.nodes[i], this.nodes[j]);
                    }
                }
            }
        }
    }
    
    drawParticles() {
        this.particles.forEach(particle => {
            const lifeRatio = particle.life / particle.maxLife;
            const size = particle.size * lifeRatio;
            const opacity = particle.opacity * lifeRatio;
            
            this.ctx.beginPath();
            this.ctx.arc(particle.x, particle.y, size, 0, Math.PI * 2);
            this.ctx.fillStyle = particle.color.replace(')', `, ${opacity})`).replace('rgb', 'rgba');
            this.ctx.fill();
            
            // أثر مضيء
            this.ctx.beginPath();
            this.ctx.arc(particle.x, particle.y, size * 2, 0, Math.PI * 2);
            this.ctx.fillStyle = particle.color.replace(')', `, ${opacity * 0.3})`).replace('rgb', 'rgba');
            this.ctx.fill();
        });
    }
    
    drawWaves() {
        this.waves.forEach(wave => {
            this.ctx.beginPath();
            this.ctx.moveTo(0, wave.y);
            
            for (let x = 0; x <= this.width; x += 5) {
                const y = wave.y + Math.sin(x * wave.frequency + wave.phase) * wave.amplitude;
                this.ctx.lineTo(x, y);
            }
            
            this.ctx.strokeStyle = this.settings.colors.waves.replace('0.4', wave.opacity.toString());
            this.ctx.lineWidth = 2;
            this.ctx.stroke();
        });
    }
    
    drawScanLines() {
        this.scanLines.forEach(line => {
            const gradient = this.ctx.createLinearGradient(0, line.y, this.width, line.y);
            gradient.addColorStop(0, 'rgba(255, 170, 0, 0)');
            gradient.addColorStop(0.5, this.settings.colors.scanLines);
            gradient.addColorStop(1, 'rgba(255, 170, 0, 0)');
            
            this.ctx.fillStyle = gradient;
            this.ctx.fillRect(0, line.y, line.width, line.height);
        });
    }
    
    drawHexagons() {
        this.hexagons.forEach(hex => {
            const pulseSize = Math.sin(hex.pulse) * 0.3 + 1;
            const size = hex.size * pulseSize;
            
            this.ctx.save();
            this.ctx.translate(hex.x, hex.y);
            this.ctx.rotate(hex.rotation);
            
            this.ctx.beginPath();
            for (let i = 0; i < 6; i++) {
                const angle = (i * Math.PI) / 3;
                const x = Math.cos(angle) * size;
                const y = Math.sin(angle) * size;
                
                if (i === 0) {
                    this.ctx.moveTo(x, y);
                } else {
                    this.ctx.lineTo(x, y);
                }
            }
            this.ctx.closePath();
            
            this.ctx.strokeStyle = this.settings.colors.hexagons.replace('0.2', hex.opacity.toString());
            this.ctx.lineWidth = 1;
            this.ctx.stroke();
            
            this.ctx.restore();
        });
    }
    
    drawDataStreams() {
        this.dataStreams.forEach(stream => {
            stream.data.forEach((dataPoint, index) => {
                const y = stream.y + dataPoint.offset;
                const intensity = dataPoint.intensity;
                const opacity = stream.opacity * intensity;
                
                this.ctx.fillStyle = this.settings.colors.dataStreams.replace('0.7', opacity.toString());
                this.ctx.fillRect(
                    stream.x - stream.width / 2,
                    y,
                    stream.width,
                    5 + intensity * 10
                );
            });
        });
    }
    
    drawMouseEffect() {
        if (this.mouse.x === 0 && this.mouse.y === 0) return;
        
        const time = Date.now() * 0.005;
        const radius = 50 + Math.sin(time) * 20;
        
        // دائرة مضيئة حول الماوس
        const gradient = this.ctx.createRadialGradient(
            this.mouse.x, this.mouse.y, 0,
            this.mouse.x, this.mouse.y, radius
        );
        gradient.addColorStop(0, 'rgba(0, 212, 255, 0.3)');
        gradient.addColorStop(0.7, 'rgba(0, 212, 255, 0.1)');
        gradient.addColorStop(1, 'rgba(0, 212, 255, 0)');
        
        this.ctx.beginPath();
        this.ctx.arc(this.mouse.x, this.mouse.y, radius, 0, Math.PI * 2);
        this.ctx.fillStyle = gradient;
        this.ctx.fill();
        
        // خطوط متقاطعة
        this.ctx.strokeStyle = 'rgba(0, 212, 255, 0.5)';
        this.ctx.lineWidth = 1;
        this.ctx.setLineDash([5, 5]);
        
        this.ctx.beginPath();
        this.ctx.moveTo(this.mouse.x - 20, this.mouse.y);
        this.ctx.lineTo(this.mouse.x + 20, this.mouse.y);
        this.ctx.moveTo(this.mouse.x, this.mouse.y - 20);
        this.ctx.lineTo(this.mouse.x, this.mouse.y + 20);
        this.ctx.stroke();
        
        this.ctx.setLineDash([]);
    }
    
    updateNodes() {
        this.nodes.forEach(node => {
            node.x += node.vx;
            node.y += node.vy;
            node.pulse += node.pulseSpeed;
            
            // ارتداد من الحواف
            if (node.x < 0 || node.x > this.width) node.vx *= -1;
            if (node.y < 0 || node.y > this.height) node.vy *= -1;
            
            // تأثير الماوس
            const dx = this.mouse.x - node.x;
            const dy = this.mouse.y - node.y;
            const distance = Math.sqrt(dx * dx + dy * dy);
            
            if (distance < this.settings.mouseInfluence) {
                const force = (this.settings.mouseInfluence - distance) / this.settings.mouseInfluence;
                node.vx += (dx / distance) * force * 0.01;
                node.vy += (dy / distance) * force * 0.01;
            }
        });
    }
    
    updateParticles() {
        this.particles.forEach((particle, index) => {
            particle.x += particle.vx;
            particle.y += particle.vy;
            particle.life--;
            
            // إعادة تدوير الجسيمات
            if (particle.life <= 0) {
                particle.x = Math.random() * this.width;
                particle.y = Math.random() * this.height;
                particle.life = particle.maxLife;
                particle.vx = (Math.random() - 0.5) * 2;
                particle.vy = (Math.random() - 0.5) * 2;
            }
            
            // ارتداد من الحواف
            if (particle.x < 0 || particle.x > this.width) particle.vx *= -1;
            if (particle.y < 0 || particle.y > this.height) particle.vy *= -1;
        });
    }
    
    updateWaves() {
        this.waves.forEach(wave => {
            wave.phase += wave.speed;
        });
    }
    
    updateScanLines() {
        this.scanLines.forEach(line => {
            line.y += line.speed * line.direction;
            
            if (line.y > this.height + 50 || line.y < -50) {
                line.y = line.direction > 0 ? -50 : this.height + 50;
            }
        });
    }
    
    updateHexagons() {
        this.hexagons.forEach(hex => {
            hex.rotation += hex.rotationSpeed;
            hex.pulse += hex.pulseSpeed;
        });
    }
    
    updateDataStreams() {
        this.dataStreams.forEach(stream => {
            stream.y += stream.speed;
            
            if (stream.y > this.height + 100) {
                stream.y = -100;
                stream.x = Math.random() * this.width;
            }
            
            // تحديث نقاط البيانات
            stream.data.forEach(dataPoint => {
                dataPoint.intensity = Math.max(0, dataPoint.intensity - 0.01);
                if (Math.random() > 0.95) {
                    dataPoint.intensity = Math.random();
                }
            });
        });
    }
    
    createDataPacket(nodeA, nodeB) {
        // إنشاء حزمة بيانات متحركة بين العقد
        const packet = {
            startX: nodeA.x,
            startY: nodeA.y,
            endX: nodeB.x,
            endY: nodeB.y,
            progress: 0,
            speed: 0.02,
            size: 3,
            color: this.settings.colors.accent
        };
        
        // رسم الحزمة (يمكن إضافة نظام منفصل للحزم)
    }
    
    triggerPulseEffect() {
        // تأثير النبضة عند الضغط على المسافة
        this.nodes.forEach(node => {
            node.pulseSpeed *= 2;
            setTimeout(() => {
                node.pulseSpeed /= 2;
            }, 1000);
        });
    }
    
    destroy() {
        if (this.animationId) {
            cancelAnimationFrame(this.animationId);
        }
        if (this.canvas && this.canvas.parentNode) {
            this.canvas.parentNode.removeChild(this.canvas);
        }
    }
}

// تشغيل النظام عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    // إزالة الخلفية القديمة إن وجدت
    const oldCanvas = document.getElementById('dynamic-bg-canvas');
    if (oldCanvas) {
        oldCanvas.remove();
    }
    
    // إنشاء النظام الجديد
    window.advancedBackground = new AdvancedDynamicBackground();
    
    console.log('🌟 Advanced Dynamic Background System Loaded');
});

