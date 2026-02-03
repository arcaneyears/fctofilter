<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $category->name }}</title>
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
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        /* Back Button */
        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 10px 20px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .back-button:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateX(-5px);
        }

        /* Header Card */
        .header-card {
            background: white;
            border-radius: 20px;
            padding: 30px 40px;
            margin-bottom: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.4s ease;
        }

        .header-card h1 {
            font-size: 2rem;
            color: #1a202c;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-card h1 i {
            color: #667eea;
        }

        /* Parent Category Badge */
        .parent-info {
            background: #f0f4ff;
            border-left: 4px solid #667eea;
            padding: 12px 16px;
            border-radius: 8px;
            margin-top: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .parent-info i {
            color: #667eea;
        }

        .parent-info a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .parent-info a:hover {
            text-decoration: underline;
        }

        /* Subcategories Section */
        .section-card {
            background: white;
            border-radius: 20px;
            padding: 30px 40px;
            margin-bottom: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.4s ease;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .section-header h2 {
            font-size: 1.5rem;
            color: #1a202c;
            font-weight: 700;
        }

        .section-header i {
            color: #667eea;
            font-size: 1.3rem;
        }

        /* Subcategories Grid */
        .subcategories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 12px;
            list-style: none;
        }

        .subcategory-item {
            background: linear-gradient(135deg, #f0f4ff 0%, #e8f0fe 100%);
            border: 2px solid #e0e7ff;
            border-radius: 12px;
            padding: 16px;
            transition: all 0.3s ease;
        }

        .subcategory-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
            border-color: #667eea;
        }

        .subcategory-item a {
            text-decoration: none;
            color: #1a202c;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .subcategory-item i {
            color: #667eea;
        }

        /* Add Product Form */
        .add-product-form {
            background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
            border: 2px solid #bbf7d0;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
        }

        .form-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
            color: #166534;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .form-title i {
            color: #22c55e;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 12px;
        }

        .form-grid input {
            padding: 12px 16px;
            border: 2px solid #d1fae5;
            border-radius: 10px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.2s ease;
            background: white;
        }

        .form-grid input:focus {
            outline: none;
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
        }

        .btn-add-product {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 10px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-move {
            background: linear-gradient(royalblue  );
            color: white;
            padding: 12px 24px;
            border-radius: 10px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }



        .btn-add-product:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(34, 197, 94, 0.4);
        }

        /* Products List */
        .product-list {
            list-style: none;
        }

        .product-card {
            background: #fafafa;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .product-card:hover {
            border-color: #667eea;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .product-info {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .product-name {
            font-weight: 600;
            color: #1a202c;
            font-size: 1.05rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .product-name i {
            color: #667eea;
            font-size: 0.9rem;
        }

        .product-price {
            color: #059669;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .btn-delete {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            padding: 10px 18px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #718096;
        }

        .empty-state i {
            font-size: 3rem;
            color: #cbd5e0;
            margin-bottom: 16px;
        }

        .empty-state p {
            font-size: 1.05rem;
        }

        /* Animations */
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

        /* Responsive */
        @media (max-width: 768px) {
            .header-card,
            .section-card {
                padding: 24px 20px;
            }

            .header-card h1 {
                font-size: 1.5rem;
            }

            .section-header h2 {
                font-size: 1.2rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .subcategories-grid {
                grid-template-columns: 1fr;
            }

            .product-card {
                flex-direction: column;
                gap: 12px;
                align-items: stretch;
            }

            .btn-delete {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Back Button -->
    <a href="{{ route('categories.index') }}" class="back-button">
        <i class="fas fa-arrow-left"></i>
        Назад к категориям
    </a>

    <!-- Header -->
    <div class="header-card">
        <h1>
            <i class="fas fa-folder-open"></i>
            {{ $category->name }}
        </h1>

        {{-- Родитель --}}
        @if($category->parent)
            <div class="parent-info">
                <i class="fas fa-level-up-alt"></i>
                <span>Родительская категория:</span>
                <a href="{{ route('categories.show', $category->parent->id) }}">
                    {{ $category->parent->name }}
                </a>
            </div>
        @endif
    </div>

    {{-- Подкатегории --}}
    @if($category->children->count())
        <div class="section-card">
            <div class="section-header">
                <i class="fas fa-folder"></i>
                <h2>Подкатегории</h2>
            </div>
            <ul class="subcategories-grid">
                @foreach($category->children as $child)
                    <li class="subcategory-item">
                        <a href="{{ route('categories.show', $child->id) }}">
                            <i class="fas fa-folder"></i>
                            {{ $child->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Продукты --}}
    <div class="section-card">
        <div class="section-header">
            <i class="fas fa-box"></i>
            <h2>Продукты</h2>
        </div>

        <!-- Add Product Form -->
        <form action="{{ route('products.store', $category->id) }}" method="POST" class="add-product-form">
            @csrf
            <div class="form-title">
                <i class="fas fa-plus-circle"></i>
                Добавить новый продукт
            </div>
            <div class="form-grid">
                <input
                    type="text"
                    name="name"
                    placeholder="Название продукта"
                    required
                >
                <input
                    type="number"
                    name="price"
                    step="0.01"
                    placeholder="Цена в $"
                    required
                >
                <button type="submit" class="btn-add-product">
                    <i class="fas fa-plus"></i>
                    Добавить
                </button>
            </div>
        </form>

        <!-- Products List -->
        @if($category->products->count())
            <ul class="product-list">
                @foreach($category->products as $product)
                    <li class="product-card">
                        <div class="product-info">
                            <div class="product-name">
                                <i class="fas fa-tag"></i>
                                {{ $product->name }}
                            </div>
                            <div class="product-price">
                                {{ $product->price }} $
                            </div>
                        </div>

                        <div>
                            <form action="{{ route('products.showMoveForm', $product->id) }}" method="GET">
                                <button type="submit" class="btn-move">
                                    <i class="fas fa-arrows-alt"></i>
                                    Переместить
                                </button>
                            </form>
                        <br>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="btn-delete"
{{--                                onclick="return confirm('Вы уверены, что хотите удалить продукт \'{{ $product->name }}\'?')"--}}
                            >
                                <i class="fas fa-trash"></i>
                                Удалить
                            </button>
                        </form>
                        </div>

                    </li>
                @endforeach
            </ul>
        @else
            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <p>В этой категории пока нет продуктов</p>
            </div>
        @endif
    </div>
</div>
</body>
</html>
