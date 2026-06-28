export async function fetchApi(url, options = {}) {
    const token = localStorage.getItem('token')

    const response = await fetch(`/api${url}`, {
        ...options,
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json',
            ...(options.headers || {}),
        }
    })

    if (response.status === 401) {
        localStorage.removeItem('token')
        window.location = '/login'
        return
    }

    return response
}
