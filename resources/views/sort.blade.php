<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сортировка товаров и категорий</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header */
        .page-header {
            background: white;
            border-radius: 20px;
            padding: 30px 40px;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .page-header h1 {
            font-size: 2rem;
            color: #1a202c;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-header h1 i {
            color: #667eea;
        }

        .back-link {
            background: #f1f5f9;
            color: #475569;
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            background: #e2e8f0;
        }

        /* Main Grid */
        .main-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        /* Card */
        .card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.4s ease;
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f1f5f9;
        }

        .card-header h2 {
            font-size: 1.4rem;
            color: #1a202c;
            font-weight: 700;
        }

        .card-header i {
            font-size: 1.3rem;
        }

        .card-header i.fa-box {
            color: #667eea;
        }

        .card-header i.fa-folder {
            color: #f59e0b;
        }

        /* Form */
        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        input[type="number"],
        select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.2s ease;
            background: #f8fafc;
        }

        input[type="number"]:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23667eea' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            padding-right: 45px;
        }

        .helper-text {
            font-size: 0.85rem;
            color: #718096;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .helper-text i {
            color: #667eea;
            font-size: 0.75rem;
        }

        /* Buttons */
        .btn {
            width: 100%;
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }

        .btn-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
        }

        .btn-warning:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.6);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* Alert Messages */
        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.3s ease;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 2px solid #6ee7b7;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 2px solid #fca5a5;
        }

        .alert i {
            font-size: 1.2rem;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Loading State */
        .loading {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Info Box */
        .info-box {
            background: linear-gradient(135deg, #e0e7ff 0%, #ddd6fe 100%);
            border: 2px solid #c7d2fe;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 20px;
        }

        .info-box h3 {
            color: #4c1d95;
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-box p {
            color: #5b21b6;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        /* Responsive */
        @media (max-width: 968px) {
            .main-grid {
                grid-template-columns: 1fr;
            }

            .page-header {
                flex-direction: column;
                align-items: stretch;
            }

            .page-header h1 {
                justify-content: center;
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Header -->
    <div class="page-header">
        <h1>
            <i class="fas fa-sort"></i>
            Сортировка и перемещение
        </h1>
        <a href="{{ route('categories.index') }}" class="back-link">
            <i class="fas fa-arrow-left"></i>
            Назад к категориям
        </a>
    </div>

    <!-- Info Box -->
    <div class="info-box">
        <h3>
            <i class="fas fa-info-circle"></i>
            Как это работает
        </h3>
        <p>
            Укажите ID товара или категории, новый порядок сортировки, и при необходимости - новую категорию для перемещения.
            Система автоматически пересчитает порядок остальных элементов.
        </p>
    </div>

    <!-- Main Grid -->
    <div class="main-grid">
        <!-- Product Sort Form -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-box"></i>
                <h2>Сортировка товара</h2>
            </div>

            <div id="product-message"></div>

            <form id="product-form">
                <input type="hidden" name="type" value="product">

                <div class="form-group">
                    <label for="product-id">ID товара</label>
                    <input
                        type="number"
                        id="product-id"
                        name="id"
                        placeholder="Введите ID товара"
                        required
                        min="1"
                    >
                    <div class="helper-text">
                        <i class="fas fa-info-circle"></i>
                        Укажите ID товара, который нужно переместить
                    </div>
                </div>

                <div class="form-group">
                    <label for="product-order">Новый порядок</label>
                    <input
                        type="number"
                        id="product-order"
                        name="new_order"
                        placeholder="Введите новый порядок"
                        required
                        min="0"
                    >
                    <div class="helper-text">
                        <i class="fas fa-info-circle"></i>
                        Меньшее число = выше в списке
                    </div>
                </div>

                <div class="form-group">
                    <label for="product-category">Новая категория (опционально)</label>
                    <select id="product-category" name="new_category_id">
                        <option value="">Оставить в текущей категории</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <div class="helper-text">
                        <i class="fas fa-info-circle"></i>
                        Выберите, если нужно переместить в другую категорию
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Применить сортировку
                </button>
            </form>
        </div>

        <!-- Category Sort Form -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-folder"></i>
                <h2>Сортировка категории</h2>
            </div>

            <div id="category-message"></div>

            <form id="category-form">
                <input type="hidden" name="type" value="category">

                <div class="form-group">
                    <label for="category-id">ID категории</label>
                    <input
                        type="number"
                        id="category-id"
                        name="id"
                        placeholder="Введите ID категории"
                        required
                        min="1"
                    >
                    <div class="helper-text">
                        <i class="fas fa-info-circle"></i>
                        Укажите ID категории, которую нужно переместить
                    </div>
                </div>

                <div class="form-group">
                    <label for="category-order">Новый порядок</label>
                    <input
                        type="number"
                        id="category-order"
                        name="new_order"
                        placeholder="Введите новый порядок"
                        required
                        min="0"
                    >
                    <div class="helper-text">
                        <i class="fas fa-info-circle"></i>
                        Меньшее число = выше в списке
                    </div>
                </div>

                <div class="form-group">
                    <label for="category-parent">Новая родительская категория (опционально)</label>
                    <select id="category-parent" name="new_category_id">
                        <option value="">Без родительской категории</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <div class="helper-text">
                        <i class="fas fa-info-circle"></i>
                        Выберите, если нужно сделать подкатегорией
                    </div>
                </div>

                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save"></i>
                    Применить сортировку
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    // Get CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // Handle Product Form
    document.getElementById('product-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const btn = this.querySelector('button[type="submit"]');
        const originalContent = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="loading"></span> Обработка...';

        const formData = new FormData(this);
        const data = Object.fromEntries(formData);

        // Convert empty string to null for new_category_id
        if (!data.new_category_id) {
            data.new_category_id = null;
        }

        try {
            const response = await fetch('{{ route("products.sort") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (response.ok) {
                showMessage('product-message', 'success', result.message || 'Товар успешно отсортирован!');
                this.reset();
            } else {
                const errorMsg = result.messages
                    ? Object.values(result.messages).flat().join(', ')
                    : result.error || 'Произошла ошибка';
                showMessage('product-message', 'error', errorMsg);
            }
        } catch (error) {
            showMessage('product-message', 'error', 'Ошибка соединения с сервером');
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalContent;
        }
    });

    // Handle Category Form
    document.getElementById('category-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const btn = this.querySelector('button[type="submit"]');
        const originalContent = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="loading"></span> Обработка...';

        const formData = new FormData(this);
        const data = Object.fromEntries(formData);

        // Convert empty string to null for new_category_id
        if (!data.new_category_id) {
            data.new_category_id = null;
        }

        try {
            const response = await fetch('{{ route("products.sort") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (response.ok) {
                showMessage('category-message', 'success', result.message || 'Категория успешно отсортирована!');
                this.reset();
            } else {
                const errorMsg = result.messages
                    ? Object.values(result.messages).flat().join(', ')
                    : result.error || 'Произошла ошибка';
                showMessage('category-message', 'error', errorMsg);
            }
        } catch (error) {
            showMessage('category-message', 'error', 'Ошибка соединения с сервером');
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalContent;
        }
    });

    // Show message function
    function showMessage(elementId, type, message) {
        const messageDiv = document.getElementById(elementId);
        const alertClass = type === 'success' ? 'alert-success' : 'alert-error';
        const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';

        messageDiv.innerHTML = `
                <div class="alert ${alertClass}">
                    <i class="fas ${icon}"></i>
                    <span>${message}</span>
                </div>
            `;

        // Auto-hide after 5 seconds
        setTimeout(() => {
            messageDiv.innerHTML = '';
        }, 5000);
    }
</script>
</body>
</html>
