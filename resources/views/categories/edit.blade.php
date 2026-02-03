<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать категорию</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            color: #f59e0b;
        }

        .card-header p {
            color: #718096;
            font-size: 0.95rem;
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

        input[type="text"] {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.2s ease;
            background: #f8fafc;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #f59e0b;
            background: white;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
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
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            flex: 1;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.6);
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #475569;
            padding: 12px 20px;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
        }

        .btn i {
            font-size: 0.9rem;
        }

        /* Helper text */
        .helper-text {
            font-size: 0.85rem;
            color: #718096;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .helper-text i {
            color: #f59e0b;
            font-size: 0.75rem;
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

        /* Input icons */
        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 1rem;
        }

        .input-wrapper input {
            padding-left: 45px;
        }

        /* Current value badge */
        .current-value {
            background: #fef3c7;
            color: #92400e;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 12px;
            font-weight: 500;
        }

        .current-value i {
            color: #f59e0b;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <!-- Header -->
        <div class="card-header">
            <h1>
                <i class="fas fa-pen"></i>
                Редактировать категорию
            </h1>
            <p>Измените название категории</p>
        </div>

        <!-- Form -->
        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Название категории -->
            <div class="form-group">
                <label for="name">
                    Название категории
                </label>
                <div class="current-value">
                    <i class="fas fa-info-circle"></i>
                    Текущее название: <strong>{{ $category->name }}</strong>
                </div>
                <div class="input-wrapper">
                    <i class="fas fa-tag input-icon"></i>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ $category->name }}"
                        placeholder="Введите новое название"
                        required
                    >
                </div>
                <div class="helper-text">
                    <i class="fas fa-info-circle"></i>
                    Введите новое название для категории
                </div>
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i>
                    Отмена
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Сохранить изменения
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Auto-focus and select text in input
    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('name');
        nameInput.focus();
        nameInput.select();
    });

    // Form validation feedback
    const form = document.querySelector('form');
    const nameInput = document.getElementById('name');
    const originalValue = nameInput.value;

    nameInput.addEventListener('input', function() {
        if (this.value.trim().length > 0) {
            if (this.value !== originalValue) {
                this.style.borderColor = '#f59e0b';
            } else {
                this.style.borderColor = '#e2e8f0';
            }
        } else {
            this.style.borderColor = '#ef4444';
        }
    });

    // Confirm before submit if no changes
    form.addEventListener('submit', function(e) {
        if (nameInput.value === originalValue) {
            e.preventDefault();
            if (confirm('Вы не внесли изменений. Вернуться к списку категорий?')) {
                window.location.href = '{{ route("categories.index") }}';
            }
        }
    });
</script>
</body>
</html>
