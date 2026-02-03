<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Создать категорию</title>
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
            color: #667eea;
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

        input[type="text"],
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

        input[type="text"]:focus,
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

        .optional-label {
            color: #a0aec0;
            font-weight: 400;
            font-size: 0.85rem;
            margin-left: 4px;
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            flex: 1;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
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

        .info-box {
            background: linear-gradient(135deg, #f3e8ff 0%, #e9d5ff 100%);
            border: 2px solid #d8b4fe;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
        }

        .helper-text i {
            color: #667eea;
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

        .input-wrapper input,
        .input-wrapper select {
            padding-left: 45px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <!-- Header -->
        <div class="card-header">
            <h1>
                <i class="fas fa-plus-circle"></i>
                Создать категорию
            </h1>
            <p>Заполните форму для создания новой категории</p>
        </div>

        <!-- Form -->
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <!-- Название категории -->
            <div class="form-group">
                <label for="name">
                    Название категории
                </label>
                <div class="input-wrapper">
                    <i class="fas fa-tag input-icon"></i>
                    <input type="text" id="name" name="name" placeholder="Введите название категории" required>
                </div>
            </div>

            <!-- Родительская категория -->

            <div class="form-group" >
                <label for="parent_id">
                    Родительская категория
                    @if(!$parent_id)
                    <span class="optional-label">(опционально)</span>
                    @endif
                </label>
                <div class="input-wrapper">

                    <i class="fas fa-folder input-icon"></i>



                    <select id="parent_id" name="parent_id">
                        @if(!$parent_id)
                        <option value= {{$parent_id}}>Родительская категория</option>

                        @foreach($categories as $cat)
                            @if(!$cat->parent_id)

                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endif
                        @endforeach
                        @else()
                            <option value= {{$parent_id}}>{{\App\Models\Category::find($parent_id)->name}}</option>

                        @endif

                    </select>

                </div>
                @if(!$parent_id)
                <div class="helper-text">
                    <i class="fas fa-info-circle"></i>
                    Выберите родительскую категорию для создания подкатегории
                </div>
                @endif
            </div>



            <!-- Порядок -->
            <div class="form-group">
                <label for="order">
                    Порядок сортировки
                    <span class="optional-label">(опционально)</span>
                </label>
                <div class="input-wrapper">
                    <i class="fas fa-sort-numeric-down input-icon"></i>
                    <input type="number" id="order" name="order" value="1" min="1" placeholder="1">
                </div>
                <div class="helper-text">
                    <i class="fas fa-info-circle"></i>
                    Чем меньше число, тем выше будет категория в списке
                </div>
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Назад
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check"></i>
                    Создать категорию
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Auto-focus first input
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('name').focus();
    });

    // Form validation feedback
    const form = document.querySelector('form');
    const nameInput = document.getElementById('name');

    nameInput.addEventListener('input', function() {
        if (this.value.trim().length > 0) {
            this.style.borderColor = '#48bb78';
        } else {
            this.style.borderColor = '#e2e8f0';
        }
    });
</script>
</body>
</html>
