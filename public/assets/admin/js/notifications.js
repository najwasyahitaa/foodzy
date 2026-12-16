document.addEventListener('DOMContentLoaded', function () {
    const countElement = document.getElementById('notification-count');
    const listElement = document.getElementById('notification-list');

    if (!countElement || !listElement) {
        return;
    }

    const notificationUrl = listElement.dataset.url;

    function loadNotifications() {
        fetch(notificationUrl)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Gagal mengambil notifikasi');
                }

                return response.json();
            })
            .then(result => {
                countElement.textContent = result.count;

                if (result.count === 0) {
                    listElement.innerHTML = `
                        <li class="text-center text-muted p-3">
                            Belum ada pesanan baru.
                        </li>
                    `;
                    return;
                }

                listElement.innerHTML = '';

                result.notifications.forEach(notification => {
                    const item = document.createElement('li');

                    const panel = document.createElement('div');
                    panel.className = 'timeline-panel';

                    const icon = document.createElement('div');
                    icon.className = 'media me-2 media-info';
                    icon.textContent = 'ORD';

                    const body = document.createElement('div');
                    body.className = 'media-body';

                    const title = document.createElement('h6');
                    title.className = 'mb-1';
                    title.textContent = 'Pesanan baru masuk';

                    const description = document.createElement('small');
                    description.className = 'd-block';
                    description.textContent =
                        notification.order_code + ' - ' + notification.customer_name;

                    body.appendChild(title);
                    body.appendChild(description);

                    panel.appendChild(icon);
                    panel.appendChild(body);
                    item.appendChild(panel);

                    listElement.appendChild(item);
                });
            })
            .catch(error => {
                listElement.innerHTML = `
                    <li class="text-center text-danger p-3">
                        Notifikasi gagal dimuat.
                    </li>
                `;

                console.error(error);
            });
    }

    loadNotifications();
    setInterval(loadNotifications, 30000);
});