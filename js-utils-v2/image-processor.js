/**
 * Image Processor - Image Processing Utilities untuk Browser
 * 
 * @version 2.0.0
 */

export class ImageProcessor {
    /**
     * Resize image
     * @param {string|File} source - Image source (URL or File)
     * @param {number} width - Target width
     * @param {number} height - Target height
     * @param {boolean} maintainAspectRatio - Maintain aspect ratio
     * @returns {Promise<Blob>}
     */
    async resize(source, width, height, maintainAspectRatio = true) {
        const img = await this.loadImage(source);
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');

        let targetWidth = width;
        let targetHeight = height;

        if (maintainAspectRatio) {
            const ratio = Math.min(width / img.width, height / img.height);
            targetWidth = img.width * ratio;
            targetHeight = img.height * ratio;
        }

        canvas.width = targetWidth;
        canvas.height = targetHeight;

        ctx.drawImage(img, 0, 0, targetWidth, targetHeight);

        return new Promise(resolve => {
            canvas.toBlob(resolve, 'image/jpeg', 0.9);
        });
    }

    /**
     * Compress image
     * @param {string|File} source - Image source
     * @param {number} quality - Quality (0-1)
     * @param {string} format - Output format
     * @returns {Promise<Blob>}
     */
    async compress(source, quality = 0.8, format = 'image/jpeg') {
        const img = await this.loadImage(source);
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');

        canvas.width = img.width;
        canvas.height = img.height;

        ctx.drawImage(img, 0, 0);

        return new Promise(resolve => {
            canvas.toBlob(resolve, format, quality);
        });
    }

    /**
     * Crop image
     * @param {string|File} source - Image source
     * @param {number} x - X position
     * @param {number} y - Y position
     * @param {number} width - Crop width
     * @param {number} height - Crop height
     * @returns {Promise<Blob>}
     */
    async crop(source, x, y, width, height) {
        const img = await this.loadImage(source);
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');

        canvas.width = width;
        canvas.height = height;

        ctx.drawImage(img, x, y, width, height, 0, 0, width, height);

        return new Promise(resolve => {
            canvas.toBlob(resolve, 'image/jpeg', 0.9);
        });
    }

    /**
     * Apply filter to image
     * @param {string|File} source - Image source
     * @param {string} filter - CSS filter string
     * @returns {Promise<Blob>}
     */
    async filter(source, filter) {
        const img = await this.loadImage(source);
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');

        canvas.width = img.width;
        canvas.height = img.height;

        ctx.filter = filter;
        ctx.drawImage(img, 0, 0);

        return new Promise(resolve => {
            canvas.toBlob(resolve, 'image/jpeg', 0.9);
        });
    }

    /**
     * Convert image to base64
     * @param {string|File} source - Image source
     * @returns {Promise<string>}
     */
    async toBase64(source) {
        const blob = await this.compress(source);
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.onloadend = () => resolve(reader.result);
            reader.onerror = reject;
            reader.readAsDataURL(blob);
        });
    }

    /**
     * Load image from source
     * @param {string|File} source - Image source
     * @returns {Promise<HTMLImageElement>}
     */
    loadImage(source) {
        return new Promise((resolve, reject) => {
            const img = new Image();

            if (source instanceof File) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    img.src = e.target.result;
                };
                reader.onerror = reject;
                reader.readAsDataURL(source);
            } else {
                img.src = source;
            }

            img.onload = () => resolve(img);
            img.onerror = reject;
        });
    }
}

