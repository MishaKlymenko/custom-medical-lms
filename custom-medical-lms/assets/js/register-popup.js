document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('course-modal');
    const closeBtn = document.getElementById('course-modal-close');
    const form = document.getElementById('course-register-form');
    const messageBox = document.getElementById('form-message');

    // Відкриття модалки
    document.querySelectorAll('.register-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const courseTitle = this.dataset.course || '';
            form.querySelector('input[name="course_title"]').value = courseTitle;
            modal.style.display = 'block';
        });
    });

    // Закриття модалки
    closeBtn.addEventListener('click', function () {
        modal.style.display = 'none';
    });

    // Відправка форми через REST API
	form.addEventListener('submit', function (e) {
		e.preventDefault();

		const formData = Object.fromEntries(new FormData(form).entries());
		formData.course_title = form.querySelector('input[name="course_title"]').value;

		fetch(medilexData.restUrl, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': medilexData.nonce
			},
			body: JSON.stringify(formData)
		})
		.then(res => res.json())
		.then(data => {
			if (data.success) {
				messageBox.textContent = data.message;
				messageBox.style.color = 'green';
				form.reset();
			} else {
				messageBox.textContent = data.message || 'Помилка при відправці.';
				messageBox.style.color = 'red';
			}
		})
		.catch(() => {
			messageBox.textContent = 'Помилка з’єднання з сервером.';
			messageBox.style.color = 'red';
		});
	});

});
