interface ApiRequestOptions {
    headers?: Record<string, string>;
}

export async function fetchFromApi<T>(endpoint: string, options: ApiRequestOptions = {}): Promise<T> {
    const baseUrl = import.meta.env.VITE_NGROK_URL ?? '';

    const response = await fetch(`${baseUrl}${endpoint}`, {
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'ngrok-skip-browser-warning': 'true',
            ...options.headers,
        },
    });

    if (!response.ok) {
        throw new Error(`API request failed: ${response.status} ${response.statusText}`);
    }

    return response.json();
}
