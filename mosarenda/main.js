const modal = document.querySelector('.modalWindow');
const modalBtn = document.querySelector('.modalClose');
const bookingButtons = document.querySelectorAll('.arendaJilyaCardBtn, .introBtn');
const propertyField = document.createElement('input'); // Создаём скрытое поле

// Настройка скрытого поля для объекта
propertyField.type = 'hidden';
propertyField.name = 'property';
document.querySelector('.modalApplicationInfo').appendChild(propertyField);

// Открытие модалки
bookingButtons.forEach(button => {
  button.addEventListener('click', (e) => {
    e.preventDefault();
    
    // Определяем название объекта
    let propertyTitle = 'Общая заявка';
    if (button.classList.contains('arendaJilyaCardBtn')) {
      propertyTitle = button.closest('.arendaJilyaCardBg').querySelector('.arendaJilyaCardTitle').textContent;
    }
    
    propertyField.value = propertyTitle;
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden'; // Блокируем скролл
  });
});

// Закрытие модалки
modalBtn.addEventListener('click', () => {
  modal.style.display = 'none';
  document.body.style.overflow = 'auto'; // Возвращаем скролл
});

// Закрытие по клику вне модалки
modal.addEventListener('click', (e) => {
  if (e.target === modal) {
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
  }
});

// Валидация телефона
const phoneInput = document.querySelector('input[name="phone"]');
phoneInput.addEventListener('input', (e) => {
  e.target.value = e.target.value
    .replace(/\D/g, '')
    .replace(/(\d{1})(\d{3})(\d{3})(\d{2})(\d{2})/, '+$1 ($2) $3-$4-$5');
});

// Функция для показа уведомлений
function showToast(message, isSuccess = true) {
  const toast = document.createElement('div');
  toast.className = `toast ${isSuccess ? 'success' : 'error'}`;
  toast.textContent = message;
  document.body.appendChild(toast);
  
  // Анимация появления
  setTimeout(() => {
    toast.style.opacity = '1';
    toast.style.transform = 'translateY(0)';
  }, 10);
  
  // Автоудаление через 3 секунды
  setTimeout(() => {
    toast.style.opacity = '0';
    setTimeout(() => toast.remove(), 300);
  }, 3000);
}

// Обработка отправки формы
document.querySelector('.modalApplicationInfo').addEventListener('submit', async (e) => {
  e.preventDefault();
  
  const form = e.target;
  const formData = new FormData(form);
  
  try {
    const response = await fetch('submit.php', {
      method: 'POST',
      body: formData
    });

    if (response.ok) {
      modal.style.display = 'none';
      document.body.style.overflow = 'auto';
      showToast('✅ Заявка успешно отправлена!');
      form.reset();
    } else {
      const errorText = await response.text();
      showToast(`❌ Ошибка: ${errorText}`, false);
    }
  } catch (error) {
    showToast(`⚠️ Сетевая ошибка: ${error.message}`, false);
  }
});