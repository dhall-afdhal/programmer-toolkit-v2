/**
 * API Client - REST API Client dengan Rate Limiting
 * 
 * @version 2.0.0
 */

export class APIClient {
    constructor(baseURL, options = {}) {
        this.baseURL = baseURL;
        this.defaultHeaders = {
            'Content-Type': 'application/json',
            ...options.headers
        };
        this.timeout = options.timeout || 30000;
        this.retries = options.retries || 0;
        this.rateLimiter = options.rateLimiter || null;
    }

    /**
     * GET request
     * @param {string} endpoint
     * @param {Object} params
     * @param {Object} headers
     * @returns {Promise}
     */
    async get(endpoint, params = {}, headers = {}) {
        const url = this.buildURL(endpoint, params);
        return this.request(url, {
            method: 'GET',
            headers: { ...this.defaultHeaders, ...headers }
        });
    }

    /**
     * POST request
     * @param {string} endpoint
     * @param {Object} data
     * @param {Object} headers
     * @returns {Promise}
     */
    async post(endpoint, data = {}, headers = {}) {
        return this.request(this.buildURL(endpoint), {
            method: 'POST',
            headers: { ...this.defaultHeaders, ...headers },
            body: JSON.stringify(data)
        });
    }

    /**
     * PUT request
     * @param {string} endpoint
     * @param {Object} data
     * @param {Object} headers
     * @returns {Promise}
     */
    async put(endpoint, data = {}, headers = {}) {
        return this.request(this.buildURL(endpoint), {
            method: 'PUT',
            headers: { ...this.defaultHeaders, ...headers },
            body: JSON.stringify(data)
        });
    }

    /**
     * PATCH request
     * @param {string} endpoint
     * @param {Object} data
     * @param {Object} headers
     * @returns {Promise}
     */
    async patch(endpoint, data = {}, headers = {}) {
        return this.request(this.buildURL(endpoint), {
            method: 'PATCH',
            headers: { ...this.defaultHeaders, ...headers },
            body: JSON.stringify(data)
        });
    }

    /**
     * DELETE request
     * @param {string} endpoint
     * @param {Object} headers
     * @returns {Promise}
     */
    async delete(endpoint, headers = {}) {
        return this.request(this.buildURL(endpoint), {
            method: 'DELETE',
            headers: { ...this.defaultHeaders, ...headers }
        });
    }

    /**
     * Make request
     * @param {string} url
     * @param {Object} options
     * @returns {Promise}
     */
    async request(url, options = {}) {
        // Rate limiting
        if (this.rateLimiter) {
            await this.rateLimiter.wait();
        }

        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), this.timeout);

        try {
            let response;
            let attempts = 0;

            while (attempts <= this.retries) {
                try {
                    response = await fetch(url, {
                        ...options,
                        signal: controller.signal
                    });
                    break;
                } catch (error) {
                    attempts++;
                    if (attempts > this.retries) {
                        throw error;
                    }
                    await this.sleep(1000 * attempts); // Exponential backoff
                }
            }

            clearTimeout(timeoutId);

            if (!response.ok) {
                const error = await response.json().catch(() => ({ message: response.statusText }));
                throw new Error(error.message || `HTTP ${response.status}`);
            }

            return await response.json();
        } catch (error) {
            clearTimeout(timeoutId);
            if (error.name === 'AbortError') {
                throw new Error('Request timeout');
            }
            throw error;
        }
    }

    /**
     * Build URL with query parameters
     * @param {string} endpoint
     * @param {Object} params
     * @returns {string}
     */
    buildURL(endpoint, params = {}) {
        const url = new URL(endpoint, this.baseURL);
        Object.keys(params).forEach(key => {
            url.searchParams.append(key, params[key]);
        });
        return url.toString();
    }

    /**
     * Sleep helper
     * @param {number} ms
     * @returns {Promise}
     */
    sleep(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }
}

/**
 * Rate Limiter
 */
export class RateLimiter {
    constructor(maxRequests, windowMs) {
        this.maxRequests = maxRequests;
        this.windowMs = windowMs;
        this.requests = [];
    }

    async wait() {
        const now = Date.now();
        
        // Remove old requests outside the window
        this.requests = this.requests.filter(time => now - time < this.windowMs);

        if (this.requests.length >= this.maxRequests) {
            const oldestRequest = this.requests[0];
            const waitTime = this.windowMs - (now - oldestRequest);
            if (waitTime > 0) {
                await new Promise(resolve => setTimeout(resolve, waitTime));
            }
        }

        this.requests.push(Date.now());
    }
}

