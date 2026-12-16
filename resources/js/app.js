import './bootstrap';

document.addEventListener('DOMContentLoaded', async () => {
    const widget = document.querySelector('#latest-books');
    if (!widget) return;

    const loading = widget.querySelector('[data-loading]');
    const error = widget.querySelector('[data-error]');
    const books = widget.querySelector('[data-books]');

    try {
        const response = await fetch(widget.dataset.booksEndpoint, {
            headers: { Accept: 'application/json' },
        });
        const result = await response.json();
        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Koleksi buku gagal dimuat.');
        }

        const items = result.data.items;
        if (items.length === 0) {
            loading.textContent = 'Belum ada buku di katalog.';
            return;
        }
        loading.classList.add('hidden');

        for (const book of items) {
            const card = document.createElement('a');
            card.className = 'book-card';
            card.href = `/buku/${encodeURIComponent(book.id)}`;

            const cover = document.createElement('div');
            cover.className = 'book-card-cover';
            if (book.sampul_url) {
                const image = document.createElement('img');
                image.src = book.sampul_url;
                image.alt = `Sampul ${book.judul}`;
                cover.append(image);
            } else {
                cover.textContent = '▤';
                cover.setAttribute('aria-hidden', 'true');
            }

            const info = document.createElement('div');
            info.className = 'book-card-info';
            const title = document.createElement('strong');
            title.textContent = book.judul;
            const author = document.createElement('span');
            author.textContent = book.penulis;
            info.append(title, author);
            card.append(cover, info);
            books.append(card);
        }
    } catch (exception) {
        loading.classList.add('hidden');
        error.textContent = exception.message || 'Terjadi kesalahan saat memuat katalog.';
        error.classList.remove('hidden');
    }
});
