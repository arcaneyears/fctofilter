<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Переместить товар</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            max-width: 600px;
            width: 100%;
        }

        /* Card */
        .card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.4s ease;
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

        /* Header */
        .card-header {
            margin-bottom: 30px;
        }

        .card-header h1 {
            font-size: 1.8rem;
            color: #1a202c;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
        }

        .card-header h1 i {
            color: #8b5cf6;
        }

        .card-header p {
            color: #718096;
            font-size: 0.95rem;
        }

        /* Current Info Box */
        .info-box {
            background: linear-gradient(135deg, #f3e8ff 0%, #e9d5ff 100%);
            border: 2px solid #d8b4fe;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
        }

        .info-box h3 {
            color: #6b21a8;
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #d8b4fe;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #7c3aed;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .info-value {
            color: #6b21a8;
            font-weight: 700;
            font-size: 1rem;
        }

        /* Form */
        .form-group {
            margin-bottom: 24px;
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
            border-color: #8b5cf6;
            background: white;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
        }

        select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%238b5cf6' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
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
            color: #8b5cf6;
            font-size: 0.75rem;
        }

        /* Buttons */
        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 32px;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-family: inherit;
            text-decoration: none;
            justify-content: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            color: white;
            flex: 1;
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4);
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 92, 246, 0.6);
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #475569;
            padding: 12px 20px;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn i {
            font-size: 0.9rem;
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

        /* Responsive */
        @media (max-width: 640px) {
            .card {
                padding: 30px 24px;
            }

            .card-header h1 {
                font-size: 1.5rem;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .btn-primary {
                width: 100%;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <!-- Header -->
        <div class="card-header">
            <h1>
                <i class="fas fa-arrows-alt"></i>
                Переместить товар
            </h1>
            <p>Выберите новую категорию и порядок для товара</p>
        </div>

        <!-- Current Info -->
        <div class="info-box">
            <h3>
                <i class="fas fa-info-circle"></i>
                Текущая информация о товаре
            </h3>
            <div class="info-item">
                <span class="info-label">ID товара:</span>
                <span class="info-value">#{{ $product->id }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Название:</span>
                <span class="info-value">{{ $product->name }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Текущая категория:</span>
                <span class="info-value">{{ $product->category->name }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Текущий порядок:</span>
                <span class="info-value">{{ $product->order }}</span>
            </div>
        </div>

        <!-- Message Container -->
        <div id="message"></div>

        <!-- Form -->
        <form id="move-form">
            <input type="hidden" name="type" value="product">
            <input type="hidden" name="id" value="{{ $product->id }}">

            <div class="form-group">
                <label for="new_category_id">
                    Новая категория
                </label>
                <select id="new_category_id" name="new_category_id" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $cat->id == $product->category_id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                <div class="helper-text">
                    <i class="fas fa-info-circle"></i>
                    Выберите категорию, куда переместить товар
                </div>
            </div>

            <div class="form-group">
                <label for="new_order">
                    Новый порядок сортировки
                </label>
                <input
                    type="number"
                    id="new_order"
                    name="new_order"
                    value="{{ $product->order }}"
                    min="0"
                    required
                >
                <div class="helper-text">
                    <i class="fas fa-info-circle"></i>
                    Меньшее число = выше в списке
                </div>
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <a href="{{ route('categories.show', $product->category_id) }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i>
                    Отмена
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check"></i>
                    Применить перемещение
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Get CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // Handle form submission
    document.getElementById('move-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const btn = this.querySelector('button[type="submit"]');
        const originalContent = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="loading"></span> Перемещение...';

        const formData = new FormData(this);
        const data = Object.fromEntries(formData);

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
                showMessage('success', 'Товар успешно перемещен!');

                // Redirect after 1.5 seconds
                setTimeout(() => {
                    window.location.href = '{{ route("categories.show", $product->category_id) }}';
                }, 1500);
            } else {
                const errorMsg = result.messages
                    ? Object.values(result.messages).flat().join(', ')
                    : result.error || 'Произошла ошибка';
                showMessage('error', errorMsg);
                btn.disabled = false;
                btn.innerHTML = originalContent;
            }
        } catch (error) {
            showMessage('error', 'Ошибка соединения с сервером');
            btn.disabled = false;
            btn.innerHTML = originalContent;
        }
    });

    // Show message function
    function showMessage(type, message) {
        const messageDiv = document.getElementById('message');
        const alertClass = type === 'success' ? 'alert-success' : 'alert-error';
        const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';

        messageDiv.innerHTML = `
                <div class="alert ${alertClass}">
                    <i class="fas ${icon}"></i>
                    <span>${message}</span>
                </div>
            `;

        // Auto-hide error messages after 5 seconds
        if (type === 'error') {
            setTimeout(() => {
                messageDiv.innerHTML = '';
            }, 5000);
        }
    }
</script>
</body>
</html>
