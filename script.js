// Premium AI Talking Head Generator - Enhanced JavaScript
// Advanced functionality with professional features

// Language data with comprehensive translations
const languages = {
    uz: {
        "app-title": "AI Gapiruvchi Personaj",
        "app-subtitle": "Premium Animatsiya Generatori",
        "hero-title": "Rasmingizni Gapiradigan Qiling",
        "hero-description": "AI texnologiyasi yordamida har qanday rasmni video ovoziga mos ravishda gapiradigan animatsiyaga aylantiring. Professional sifat va tabiiy mimika kafolati.",
        "image-upload-title": "Rasm Yuklash",
        "image-upload-desc": "JPG, PNG, WEBP format • Maksimal 25MB • HD sifat",
        "select-image-btn": "Rasm Tanlang",
        "video-upload-title": "Video Yuklash",
        "video-upload-desc": "MP4, MOV, AVI format • Maksimal 100MB • Aniq ovoz",
        "select-video-btn": "Video Tanlang",
        "options-title": "Professional Parametrlar",
        "emotion-label": "Emotsiya",
        "quality-label": "Sifat",
        "fps-label": "FPS",
        "style-label": "Uslub",
        "generate-text": "Premium Animatsiya Yaratish",
        "processing-title": "AI Qayta Ishlamoqda",
        "processing-desc": "Professional sifatda animatsiya yaratilmoqda",
        "result-title": "🎉 Premium Animatsiya Tayyor!",
        "download-text": "HD Video Yuklab Olish",
        "error-no-files": "Iltimos, rasm va video yuklang",
        "error-file-size": "Fayl hajmi juda katta",
        "error-invalid-format": "Noto'g'ri fayl formati",
        "success-upload": "Muvaffaqiyatli yuklandi",
        "success-generation": "Animatsiya muvaffaqiyatli yaratildi!",
        "processing-audio": "Audio tahlil qilinmoqda...",
        "processing-face": "Yuz aniqlanmoqda...",
        "processing-sync": "Lip-sync yaratilmoqda...",
        "processing-render": "Video render qilinmoqda...",
        "processing-finalize": "Yakunlanmoqda...",
        "drag-drop-image": "Rasmni bu yerga sudrab tashlang",
        "drag-drop-video": "Videoni bu yerga sudrab tashlang",
        "file-too-large": "Fayl hajmi chegaradan oshib ketdi",
        "unsupported-format": "Qo'llab-quvvatlanmaydigan format",
        "upload-error": "Yuklashda xatolik yuz berdi",
        "generation-error": "Animatsiya yaratishda xatolik",
        "network-error": "Tarmoq xatoligi",
        "server-error": "Server xatoligi"
    },
    ru: {
        "app-title": "AI Говорящий Персонаж",
        "app-subtitle": "Премиум Генератор Анимации",
        "hero-title": "Заставьте Ваше Фото Говорить",
        "hero-description": "Превратите любую фотографию в говорящую анимацию, синхронизированную с голосом из видео с помощью AI. Профессиональное качество и естественная мимика гарантированы.",
        "image-upload-title": "Загрузка Изображения",
        "image-upload-desc": "JPG, PNG, WEBP формат • Максимум 25MB • HD качество",
        "select-image-btn": "Выберите Изображение",
        "video-upload-title": "Загрузка Видео",
        "video-upload-desc": "MP4, MOV, AVI формат • Максимум 100MB • Четкий звук",
        "select-video-btn": "Выберите Видео",
        "options-title": "Профессиональные Параметры",
        "emotion-label": "Эмоция",
        "quality-label": "Качество",
        "fps-label": "FPS",
        "style-label": "Стиль",
        "generate-text": "Создать Премиум Анимацию",
        "processing-title": "AI Обрабатывает",
        "processing-desc": "Создается анимация профессионального качества",
        "result-title": "🎉 Премиум Анимация Готова!",
        "download-text": "Скачать HD Видео",
        "error-no-files": "Пожалуйста, загрузите изображение и видео",
        "error-file-size": "Размер файла слишком большой",
        "error-invalid-format": "Неверный формат файла",
        "success-upload": "Успешно загружено",
        "success-generation": "Анимация успешно создана!",
        "processing-audio": "Анализ аудио...",
        "processing-face": "Обнаружение лица...",
        "processing-sync": "Создание lip-sync...",
        "processing-render": "Рендеринг видео...",
        "processing-finalize": "Завершение...",
        "drag-drop-image": "Перетащите изображение сюда",
        "drag-drop-video": "Перетащите видео сюда",
        "file-too-large": "Размер файла превышает лимит",
        "unsupported-format": "Неподдерживаемый формат",
        "upload-error": "Ошибка загрузки",
        "generation-error": "Ошибка создания анимации",
        "network-error": "Ошибка сети",
        "server-error": "Ошибка сервера"
    },
    en: {
        "app-title": "AI Talking Character",
        "app-subtitle": "Premium Animation Generator",
        "hero-title": "Make Your Photo Talk",
        "hero-description": "Transform any photo into a talking animation synchronized with video audio using AI technology. Professional quality and natural facial expressions guaranteed.",
        "image-upload-title": "Upload Image",
        "image-upload-desc": "JPG, PNG, WEBP format • Max 25MB • HD quality",
        "select-image-btn": "Select Image",
        "video-upload-title": "Upload Video",
        "video-upload-desc": "MP4, MOV, AVI format • Max 100MB • Clear audio",
        "select-video-btn": "Select Video",
        "options-title": "Professional Parameters",
        "emotion-label": "Emotion",
        "quality-label": "Quality",
        "fps-label": "FPS",
        "style-label": "Style",
        "generate-text": "Create Premium Animation",
        "processing-title": "AI Processing",
        "processing-desc": "Creating professional quality animation",
        "result-title": "🎉 Premium Animation Ready!",
        "download-text": "Download HD Video",
        "error-no-files": "Please upload both image and video",
        "error-file-size": "File size is too large",
        "error-invalid-format": "Invalid file format",
        "success-upload": "Successfully uploaded",
        "success-generation": "Animation created successfully!",
        "processing-audio": "Analyzing audio...",
        "processing-face": "Detecting face...",
        "processing-sync": "Creating lip-sync...",
        "processing-render": "Rendering video...",
        "processing-finalize": "Finalizing...",
        "drag-drop-image": "Drag and drop image here",
        "drag-drop-video": "Drag and drop video here",
        "file-too-large": "File size exceeds limit",
        "unsupported-format": "Unsupported format",
        "upload-error": "Upload error occurred",
        "generation-error": "Animation generation error",
        "network-error": "Network error",
        "server-error": "Server error"
    }
};

// Global state management
class AppState {
    constructor() {
        this.selectedLanguage = 'uz';
        this.uploadedImage = null;
        this.uploadedVideo = null;
        this.currentUploadId = null;
        this.isProcessing = false;
        this.processingStage = 0;
        this.settings = {
            emotion: 'neutral',
            quality: '1080p',
            fps: '30',
            style: 'realistic',
            lipSyncAccuracy: 8,
            faceStabilization: 5,
            audioSensitivity: 7
        };
    }

    reset() {
        this.uploadedImage = null;
        this.uploadedVideo = null;
        this.currentUploadId = null;
        this.isProcessing = false;
        this.processingStage = 0;
    }
}

// Initialize app state
const appState = new AppState();

// Enhanced notification system
class NotificationManager {
    constructor() {
        this.container = document.getElementById('notification-container');
        this.notifications = new Map();
    }

    show(type, message, duration = 5000, persistent = false) {
        const id = Date.now() + Math.random();
        const notification = this.createNotification(type, message, id, persistent);
        
        this.container.appendChild(notification);
        this.notifications.set(id, notification);

        // Animate in
        setTimeout(() => {
            notification.classList.remove('translate-x-full', 'opacity-0');
        }, 100);

        // Auto remove if not persistent
        if (!persistent) {
            setTimeout(() => {
                this.remove(id);
            }, duration);
        }

        return id;
    }

    createNotification(type, message, id, persistent) {
        const notification = document.createElement('div');
        notification.className = `notification transform translate-x-full opacity-0 transition-all duration-300 max-w-sm p-4 rounded-xl shadow-lg border`;
        
        const icons = {
            success: 'fas fa-check-circle',
            error: 'fas fa-exclamation-circle',
            warning: 'fas fa-exclamation-triangle',
            info: 'fas fa-info-circle',
            loading: 'fas fa-spinner fa-spin'
        };

        const colors = {
            success: 'bg-green-500/90 border-green-400 text-white',
            error: 'bg-red-500/90 border-red-400 text-white',
            warning: 'bg-yellow-500/90 border-yellow-400 text-white',
            info: 'bg-blue-500/90 border-blue-400 text-white',
            loading: 'bg-purple-500/90 border-purple-400 text-white'
        };

        notification.classList.add(...colors[type].split(' '));
        
        notification.innerHTML = `
            <div class="flex items-center space-x-3">
                <i class="${icons[type]}"></i>
                <span class="font-medium">${message}</span>
                ${!persistent ? '<button class="ml-auto text-white/80 hover:text-white" onclick="notificationManager.remove(' + id + ')"><i class="fas fa-times"></i></button>' : ''}
            </div>
        `;

        return notification;
    }

    remove(id) {
        const notification = this.notifications.get(id);
        if (notification) {
            notification.classList.add('translate-x-full', 'opacity-0');
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
                this.notifications.delete(id);
            }, 300);
        }
    }

    clear() {
        this.notifications.forEach((notification, id) => {
            this.remove(id);
        });
    }
}

// Initialize notification manager
const notificationManager = new NotificationManager();

// Enhanced file validation
class FileValidator {
    static validateImage(file) {
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        const maxSize = 25 * 1024 * 1024; // 25MB

        if (!allowedTypes.includes(file.type)) {
            return { valid: false, error: 'unsupported-format' };
        }

        if (file.size > maxSize) {
            return { valid: false, error: 'file-too-large' };
        }

        return { valid: true };
    }

    static validateVideo(file) {
        const allowedTypes = ['video/mp4', 'video/mov', 'video/avi', 'video/quicktime'];
        const maxSize = 100 * 1024 * 1024; // 100MB

        if (!allowedTypes.includes(file.type)) {
            return { valid: false, error: 'unsupported-format' };
        }

        if (file.size > maxSize) {
            return { valid: false, error: 'file-too-large' };
        }

        return { valid: true };
    }

    static formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
}

// Enhanced drag and drop functionality
class DragDropManager {
    constructor() {
        this.setupDragAndDrop();
    }

    setupDragAndDrop() {
        const dropZones = document.querySelectorAll('[data-drop-zone]');
        
        dropZones.forEach(zone => {
            const type = zone.getAttribute('data-drop-zone');
            
            zone.addEventListener('dragover', (e) => {
                e.preventDefault();
                zone.classList.add('dragover');
                this.showDropIndicator(zone, type);
            });

            zone.addEventListener('dragleave', (e) => {
                e.preventDefault();
                if (!zone.contains(e.relatedTarget)) {
                    zone.classList.remove('dragover');
                    this.hideDropIndicator(zone);
                }
            });

            zone.addEventListener('drop', (e) => {
                e.preventDefault();
                zone.classList.remove('dragover');
                this.hideDropIndicator(zone);
                
                const files = Array.from(e.dataTransfer.files);
                if (files.length > 0) {
                    this.handleFileDrop(files[0], type);
                }
            });
        });
    }

    showDropIndicator(zone, type) {
        const indicator = zone.querySelector('.drop-indicator');
        if (!indicator) {
            const div = document.createElement('div');
            div.className = 'drop-indicator absolute inset-0 bg-blue-500/20 border-2 border-dashed border-blue-400 rounded-3xl flex items-center justify-center';
            div.innerHTML = `
                <div class="text-center">
                    <i class="fas fa-cloud-upload-alt text-4xl text-blue-400 mb-2"></i>
                    <p class="text-blue-400 font-medium">${languages[appState.selectedLanguage][`drag-drop-${type}`]}</p>
                </div>
            `;
            zone.style.position = 'relative';
            zone.appendChild(div);
        }
    }

    hideDropIndicator(zone) {
        const indicator = zone.querySelector('.drop-indicator');
        if (indicator) {
            indicator.remove();
        }
    }

    handleFileDrop(file, type) {
        if (type === 'image') {
            const validation = FileValidator.validateImage(file);
            if (validation.valid) {
                handleImageUpload({ target: { files: [file] } });
            } else {
                notificationManager.show('error', languages[appState.selectedLanguage][validation.error]);
            }
        } else if (type === 'video') {
            const validation = FileValidator.validateVideo(file);
            if (validation.valid) {
                handleVideoUpload({ target: { files: [file] } });
            } else {
                notificationManager.show('error', languages[appState.selectedLanguage][validation.error]);
            }
        }
    }
}

// Initialize drag and drop
const dragDropManager = new DragDropManager();

// Enhanced processing simulation
class ProcessingManager {
    constructor() {
        this.stages = [
            { name: 'analysis', duration: 15, message: 'processing-audio' },
            { name: 'face-detection', duration: 20, message: 'processing-face' },
            { name: 'lip-sync', duration: 35, message: 'processing-sync' },
            { name: 'rendering', duration: 25, message: 'processing-render' },
            { name: 'finalization', duration: 5, message: 'processing-finalize' }
        ];
        this.currentStage = 0;
        this.progress = 0;
    }

    start() {
        appState.isProcessing = true;
        this.currentStage = 0;
        this.progress = 0;
        this.updateUI();
        this.processNextStage();
    }

    processNextStage() {
        if (this.currentStage >= this.stages.length) {
            this.complete();
            return;
        }

        const stage = this.stages[this.currentStage];
        const stepElement = document.getElementById(`step-${stage.name}`);
        
        // Update step UI
        if (stepElement) {
            const icon = stepElement.querySelector('.w-8');
            const text = stepElement.querySelector('span:last-child');
            const status = stepElement.querySelector('span:last-child');
            
            icon.className = 'w-8 h-8 bg-yellow-500 rounded-full flex items-center justify-center animate-pulse';
            status.textContent = languages[appState.selectedLanguage]['processing-desc'];
            status.className = 'text-yellow-400 text-sm loading-dots';
        }

        // Simulate processing time
        const duration = stage.duration * 100; // Convert to milliseconds
        const interval = setInterval(() => {
            this.progress += 100 / duration;
            
            if (this.progress >= (this.currentStage + 1) * (100 / this.stages.length)) {
                clearInterval(interval);
                
                // Mark stage as complete
                if (stepElement) {
                    const icon = stepElement.querySelector('.w-8');
                    const status = stepElement.querySelector('span:last-child');
                    
                    icon.className = 'w-8 h-8 bg-green-500 rounded-full flex items-center justify-center';
                    icon.innerHTML = '<i class="fas fa-check text-white text-sm"></i>';
                    status.textContent = '✓ Tayyor';
                    status.className = 'text-green-400 text-sm';
                }
                
                this.currentStage++;
                setTimeout(() => this.processNextStage(), 500);
            }
            
            this.updateProgress();
        }, 50);
    }

    updateProgress() {
        const progressBar = document.getElementById('progress-bar');
        const progressText = document.getElementById('progress-text');
        
        if (progressBar) {
            progressBar.style.width = Math.min(this.progress, 100) + '%';
        }
        
        if (progressText) {
            progressText.textContent = Math.round(Math.min(this.progress, 100)) + '% bajarildi';
        }
    }

    updateUI() {
        const progressSection = document.getElementById('progress-section');
        const resultSection = document.getElementById('result-section');
        
        if (progressSection) progressSection.classList.remove('hidden');
        if (resultSection) resultSection.classList.add('hidden');
    }

    complete() {
        appState.isProcessing = false;
        setTimeout(() => {
            this.showResult();
        }, 1000);
    }

    showResult() {
        const progressSection = document.getElementById('progress-section');
        const resultSection = document.getElementById('result-section');
        const generateBtn = document.getElementById('generate-btn');

        if (progressSection) progressSection.classList.add('hidden');
        if (resultSection) resultSection.classList.remove('hidden');

        // Reset generate button
        if (generateBtn) {
            generateBtn.disabled = false;
            generateBtn.innerHTML = `
                <i class="fas fa-magic text-2xl"></i>
                <span>${languages[appState.selectedLanguage]['generate-text']}</span>
                <i class="fas fa-arrow-right"></i>
            `;
        }

        // Update result stats
        this.updateResultStats();
        
        notificationManager.show('success', languages[appState.selectedLanguage]['success-generation']);
    }

    updateResultStats() {
        const processingTime = document.getElementById('processing-time');
        const fileSize = document.getElementById('file-size');
        const accuracyScore = document.getElementById('accuracy-score');
        
        if (processingTime) processingTime.textContent = '2:34';
        if (fileSize) fileSize.textContent = '15.2 MB';
        if (accuracyScore) accuracyScore.textContent = '98.5%';
    }
}

// Initialize processing manager
const processingManager = new ProcessingManager();

// Main application initialization
function initializeApp() {
    setupEventListeners();
    updateLanguage();
    setupAdvancedSettings();
    
    // Show welcome notification
    setTimeout(() => {
        notificationManager.show('info', 'Premium AI Talking Head Generator ga xush kelibsiz!', 3000);
    }, 1000);
}

function setupEventListeners() {
    // Language selector
    const languageSelector = document.getElementById('language-selector');
    if (languageSelector) {
        languageSelector.addEventListener('change', function() {
            appState.selectedLanguage = this.value;
            updateLanguage();
            notificationManager.show('success', 'Til muvaffaqiyatli o\'zgartirildi', 2000);
        });
    }

    // File uploads
    const imageUpload = document.getElementById('image-upload');
    const videoUpload = document.getElementById('video-upload');

    if (imageUpload) imageUpload.addEventListener('change', handleImageUpload);
    if (videoUpload) videoUpload.addEventListener('change', handleVideoUpload);

    // Remove buttons
    const removeImage = document.getElementById('remove-image');
    const removeVideo = document.getElementById('remove-video');

    if (removeImage) removeImage.addEventListener('click', removeImageFile);
    if (removeVideo) removeVideo.addEventListener('click', removeVideoFile);

    // Generate button
    const generateBtn = document.getElementById('generate-btn');
    if (generateBtn) generateBtn.addEventListener('click', handleGenerate);

    // Action buttons
    const downloadBtn = document.getElementById('download-btn');
    const shareBtn = document.getElementById('share-btn');
    const newAnimationBtn = document.getElementById('new-animation-btn');

    if (downloadBtn) downloadBtn.addEventListener('click', handleDownload);
    if (shareBtn) shareBtn.addEventListener('click', handleShare);
    if (newAnimationBtn) newAnimationBtn.addEventListener('click', handleNewAnimation);

    // Settings change listeners
    const settingsElements = ['emotion-select', 'quality-select', 'fps-select', 'style-select'];
    settingsElements.forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.addEventListener('change', function() {
                const setting = id.replace('-select', '').replace('-', '');
                appState.settings[setting] = this.value;
                notificationManager.show('info', 'Sozlamalar saqlandi', 2000);
            });
        }
    });
}

function setupAdvancedSettings() {
    const advancedToggle = document.getElementById('advanced-toggle');
    const advancedSettings = document.getElementById('advanced-settings');
    const advancedIcon = document.getElementById('advanced-icon');

    if (advancedToggle && advancedSettings && advancedIcon) {
        advancedToggle.addEventListener('click', () => {
            const isHidden = advancedSettings.classList.contains('hidden');
            
            if (isHidden) {
                advancedSettings.classList.remove('hidden');
                advancedIcon.classList.add('rotate-90');
            } else {
                advancedSettings.classList.add('hidden');
                advancedIcon.classList.remove('rotate-90');
            }
        });
    }

    // Range sliders
    const sliders = ['lip-sync-accuracy', 'face-stabilization', 'audio-sensitivity'];
    sliders.forEach(id => {
        const slider = document.getElementById(id);
        if (slider) {
            slider.addEventListener('input', function() {
                const setting = id.replace('-', '');
                appState.settings[setting] = parseInt(this.value);
            });
        }
    });
}

function updateLanguage() {
    const langData = languages[appState.selectedLanguage];
    
    // Update all text elements
    Object.keys(langData).forEach(key => {
        const element = document.getElementById(key);
        if (element) {
            if (element.tagName === 'INPUT' && element.type === 'button') {
                element.value = langData[key];
            } else {
                element.textContent = langData[key];
            }
        }
    });

    // Update HTML lang attribute
    document.documentElement.lang = appState.selectedLanguage;
}

function handleImageUpload(event) {
    const file = event.target.files[0];
    if (!file) return;

    const validation = FileValidator.validateImage(file);
    if (!validation.valid) {
        notificationManager.show('error', languages[appState.selectedLanguage][validation.error]);
        return;
    }

    appState.uploadedImage = file;

    // Show preview
    const reader = new FileReader();
    reader.onload = function(e) {
        const previewContainer = document.getElementById('image-preview');
        const previewImage = document.getElementById('preview-image');
        const filename = document.getElementById('image-filename');
        const imageInfo = document.getElementById('image-info');

        if (previewImage) previewImage.src = e.target.result;
        if (filename) filename.textContent = file.name;
        if (imageInfo) {
            imageInfo.textContent = `${FileValidator.formatFileSize(file.size)} • ${file.type}`;
        }
        if (previewContainer) previewContainer.classList.remove('hidden');
    };
    reader.readAsDataURL(file);

    notificationManager.show('success', languages[appState.selectedLanguage]['success-upload']);
}

function handleVideoUpload(event) {
    const file = event.target.files[0];
    if (!file) return;

    const validation = FileValidator.validateVideo(file);
    if (!validation.valid) {
        notificationManager.show('error', languages[appState.selectedLanguage][validation.error]);
        return;
    }

    appState.uploadedVideo = file;

    // Show preview
    const reader = new FileReader();
    reader.onload = function(e) {
        const previewContainer = document.getElementById('video-preview');
        const previewVideo = document.getElementById('preview-video');
        const filename = document.getElementById('video-filename');
        const videoInfo = document.getElementById('video-info');

        if (previewVideo) {
            previewVideo.src = e.target.result;
            previewVideo.addEventListener('loadedmetadata', () => {
                const duration = Math.round(previewVideo.duration);
                const minutes = Math.floor(duration / 60);
                const seconds = duration % 60;
                if (videoInfo) {
                    videoInfo.textContent = `${FileValidator.formatFileSize(file.size)} • ${minutes}:${seconds.toString().padStart(2, '0')} • ${file.type}`;
                }
            });
        }
        if (filename) filename.textContent = file.name;
        if (previewContainer) previewContainer.classList.remove('hidden');
    };
    reader.readAsDataURL(file);

    notificationManager.show('success', languages[appState.selectedLanguage]['success-upload']);
}

function removeImageFile() {
    appState.uploadedImage = null;
    const previewContainer = document.getElementById('image-preview');
    const imageUpload = document.getElementById('image-upload');
    
    if (previewContainer) previewContainer.classList.add('hidden');
    if (imageUpload) imageUpload.value = '';
    
    notificationManager.show('info', 'Rasm o\'chirildi', 2000);
}

function removeVideoFile() {
    appState.uploadedVideo = null;
    const previewContainer = document.getElementById('video-preview');
    const videoUpload = document.getElementById('video-upload');
    
    if (previewContainer) previewContainer.classList.add('hidden');
    if (videoUpload) videoUpload.value = '';
    
    notificationManager.show('info', 'Video o\'chirildi', 2000);
}

function handleGenerate() {
    // Validate inputs
    if (!appState.uploadedImage || !appState.uploadedVideo) {
        notificationManager.show('error', languages[appState.selectedLanguage]['error-no-files']);
        return;
    }

    if (appState.isProcessing) {
        notificationManager.show('warning', 'Animatsiya allaqachon yaratilmoqda...');
        return;
    }

    // Disable generate button
    const generateBtn = document.getElementById('generate-btn');
    if (generateBtn) {
        generateBtn.disabled = true;
        generateBtn.innerHTML = `
            <i class="fas fa-spinner animate-spin text-2xl"></i>
            <span>Qayta ishlanmoqda...</span>
        `;
    }

    // Start processing
    processingManager.start();
    
    notificationManager.show('info', 'Premium animatsiya yaratish boshlandi!', 3000);
}

function handleDownload() {
    // Simulate download
    const link = document.createElement('a');
    link.href = 'data:text/plain;charset=utf-8,Premium AI Talking Head Animation';
    link.download = 'premium_talking_head_animation.mp4';
    link.click();
    
    notificationManager.show('success', 'Video yuklab olinmoqda...', 3000);
}

function handleShare() {
    if (navigator.share) {
        navigator.share({
            title: 'Premium AI Talking Head Animation',
            text: 'AI yordamida yaratilgan ajoyib animatsiya!',
            url: window.location.href
        });
    } else {
        // Fallback to clipboard
        navigator.clipboard.writeText(window.location.href);
        notificationManager.show('success', 'Havola nusxalandi!', 3000);
    }
}

function handleNewAnimation() {
    // Reset application state
    appState.reset();
    
    // Hide result section
    const resultSection = document.getElementById('result-section');
    if (resultSection) resultSection.classList.add('hidden');
    
    // Clear previews
    removeImageFile();
    removeVideoFile();
    
    // Scroll to top
    window.scrollTo({ top: 0, behavior: 'smooth' });
    
    notificationManager.show('info', 'Yangi animatsiya uchun tayyor!', 2000);
}

// Enhanced error handling
window.addEventListener('error', (event) => {
    console.error('Application error:', event.error);
    notificationManager.show('error', 'Kutilmagan xatolik yuz berdi', 5000);
});

window.addEventListener('unhandledrejection', (event) => {
    console.error('Unhandled promise rejection:', event.reason);
    notificationManager.show('error', 'Tarmoq xatoligi', 5000);
});

// Performance monitoring
const performanceObserver = new PerformanceObserver((list) => {
    for (const entry of list.getEntries()) {
        if (entry.entryType === 'navigation') {
            console.log('Page load time:', entry.loadEventEnd - entry.loadEventStart, 'ms');
        }
    }
});

if (typeof PerformanceObserver !== 'undefined') {
    performanceObserver.observe({ entryTypes: ['navigation'] });
}

// Initialize app when DOM is loaded
document.addEventListener('DOMContentLoaded', initializeApp);

// Service worker registration for PWA capabilities
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js')
            .then((registration) => {
                console.log('SW registered: ', registration);
            })
            .catch((registrationError) => {
                console.log('SW registration failed: ', registrationError);
            });
    });
}

// Export for global access
window.appState = appState;
window.notificationManager = notificationManager;
window.processingManager = processingManager;