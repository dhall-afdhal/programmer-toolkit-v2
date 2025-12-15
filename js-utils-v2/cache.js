/**
 * Cache Utilities - In-memory, LocalStorage, dan SessionStorage Cache
 * 
 * @version 2.0.0
 */

/**
 * Memory Cache
 */
export class MemoryCache {
    constructor() {
        this.cache = new Map();
    }

    /**
     * Set cache
     * @param {string} key
     * @param {*} value
     * @param {number} ttl - Time to live in milliseconds
     */
    set(key, value, ttl = 3600000) {
        const expires = Date.now() + ttl;
        this.cache.set(key, { value, expires });
    }

    /**
     * Get cache
     * @param {string} key
     * @param {*} defaultValue
     * @returns {*}
     */
    get(key, defaultValue = null) {
        const item = this.cache.get(key);

        if (!item) {
            return defaultValue;
        }

        if (Date.now() > item.expires) {
            this.delete(key);
            return defaultValue;
        }

        return item.value;
    }

    /**
     * Delete cache
     * @param {string} key
     */
    delete(key) {
        this.cache.delete(key);
    }

    /**
     * Clear all cache
     */
    clear() {
        this.cache.clear();
    }

    /**
     * Check if key exists and is valid
     * @param {string} key
     * @returns {boolean}
     */
    has(key) {
        const item = this.cache.get(key);
        if (!item) return false;
        if (Date.now() > item.expires) {
            this.delete(key);
            return false;
        }
        return true;
    }
}

/**
 * LocalStorage Cache
 */
export class LocalStorageCache {
    /**
     * Set cache
     * @param {string} key
     * @param {*} value
     * @param {number} ttl - Time to live in milliseconds
     */
    set(key, value, ttl = 3600000) {
        const data = {
            value,
            expires: Date.now() + ttl
        };
        try {
            localStorage.setItem(key, JSON.stringify(data));
        } catch (e) {
            console.error('LocalStorage quota exceeded');
        }
    }

    /**
     * Get cache
     * @param {string} key
     * @param {*} defaultValue
     * @returns {*}
     */
    get(key, defaultValue = null) {
        try {
            const item = localStorage.getItem(key);
            if (!item) return defaultValue;

            const data = JSON.parse(item);
            if (Date.now() > data.expires) {
                this.delete(key);
                return defaultValue;
            }

            return data.value;
        } catch (e) {
            return defaultValue;
        }
    }

    /**
     * Delete cache
     * @param {string} key
     */
    delete(key) {
        localStorage.removeItem(key);
    }

    /**
     * Clear all cache
     */
    clear() {
        localStorage.clear();
    }

    /**
     * Check if key exists and is valid
     * @param {string} key
     * @returns {boolean}
     */
    has(key) {
        try {
            const item = localStorage.getItem(key);
            if (!item) return false;

            const data = JSON.parse(item);
            if (Date.now() > data.expires) {
                this.delete(key);
                return false;
            }
            return true;
        } catch (e) {
            return false;
        }
    }
}

/**
 * SessionStorage Cache
 */
export class SessionStorageCache {
    /**
     * Set cache
     * @param {string} key
     * @param {*} value
     * @param {number} ttl - Time to live in milliseconds
     */
    set(key, value, ttl = 3600000) {
        const data = {
            value,
            expires: Date.now() + ttl
        };
        try {
            sessionStorage.setItem(key, JSON.stringify(data));
        } catch (e) {
            console.error('SessionStorage quota exceeded');
        }
    }

    /**
     * Get cache
     * @param {string} key
     * @param {*} defaultValue
     * @returns {*}
     */
    get(key, defaultValue = null) {
        try {
            const item = sessionStorage.getItem(key);
            if (!item) return defaultValue;

            const data = JSON.parse(item);
            if (Date.now() > data.expires) {
                this.delete(key);
                return defaultValue;
            }

            return data.value;
        } catch (e) {
            return defaultValue;
        }
    }

    /**
     * Delete cache
     * @param {string} key
     */
    delete(key) {
        sessionStorage.removeItem(key);
    }

    /**
     * Clear all cache
     */
    clear() {
        sessionStorage.clear();
    }

    /**
     * Check if key exists and is valid
     * @param {string} key
     * @returns {boolean}
     */
    has(key) {
        try {
            const item = sessionStorage.getItem(key);
            if (!item) return false;

            const data = JSON.parse(item);
            if (Date.now() > data.expires) {
                this.delete(key);
                return false;
            }
            return true;
        } catch (e) {
            return false;
        }
    }
}

