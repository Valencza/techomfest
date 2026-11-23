async function initialize(locale) {
    try {
        await fetchTranslation(locale); // Tunggu hingga fetchTranslation selesai

        const event = new Event('translationsLoaded');
        document.dispatchEvent(event);
    } catch (error) {
        console.error('Error fetching translations:', error);
    }
}

async function fetchTranslation(locale) {

    try {
        let response = await fetch(`/locale/${locale}`, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json'
            }
        });

        if (response.headers.get('content-type')?.includes('application/json')) {
            let data = await response.json();
            window.translations = data;
        } else {
            throw new Error('Invalid JSON response');
        }
    } catch (error) {
        console.error('Error:', error);
    }
}
