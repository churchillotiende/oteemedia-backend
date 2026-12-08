self.addEventListener("push", (event) => {
	const notification = event.data.json();

	event.waitUntil(
		self.registration.showNotification(notification.title, {
			body: notification.body,
			icon: "./images/logo.png",
			data: {
				url: notification.url
			}
		})
	);
});

self.addEventListener("notificationclick", (event) => {
	event.notification.close(); // Close the notification
	event.waitUntil(
		clients.openWindow(event.notification.data.url)
	);
});
