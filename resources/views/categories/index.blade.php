
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Категории</title>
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

        .btn-create {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }

        .btn-move {

            color: royalblue;
            background: linear-gradient(lightskyblue);


        }

        /* Category Tree */
        .category-tree {
            list-style: none;
        }

        .category-tree > li {
            margin-bottom: 20px;
        }

        .category-tree ul {
            list-style: none;
            margin-top: 12px;
        }

        /* Category Item */
        .category-item {
            background: white;
            border-radius: 16px;
            padding: 20px 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            /*transition: all 0.3s ease;*/
            border: 2px solid transparent;
        }

        .category-item:hover {
            /*transform: translateY(-2px);*/
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            border-color: #667eea;
        }

        .parent-category {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9ff 100%);
        }

        .child-category {
            background: linear-gradient(135deg, #e8f0fe 0%, #f0f4ff 100%);
            margin-left: 40px;
            margin-top: 12px;
            border-left: 4px solid #667eea;
        }

        /* Clickable category name */
        .category-name {
            font-weight: 600;
            font-size: 1.1rem;
            color: #1a202c;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
            padding: 4px 8px;
            border-radius: 8px;
            text-decoration: none;
        }

        .category-name:hover {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }

        .parent-category .category-name::before {
            content: '📁';
            font-size: 1.3rem;
        }

        .child-category .category-name::before {
            content: '📄';
            font-size: 1.1rem;
        }

        /* Actions */
        .category-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            position: relative;
        }

        .btn {
            padding: 8px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;

            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        .btn i {
            font-size: 0.85rem;
        }

        .btn-add {
            background: #e8f5e9;
            color: #388e3c;
        }

        .btn-add:hover {
            background: #c8e6c9;
        }

        .btn-edit {
            background: #fff3e0;
            color: #f57c00;
        }

        .btn-edit:hover {
            background: #ffe0b2;
        }

        .btn-delete {
            background: #ffebee;
            color: #d32f2f;
        }

        .btn-delete:hover {
            background: #ffcdd2;
        }

        /* Three dots menu */
        .menu-trigger {
            background: #f1f5f9;
            color: #64748b;
            padding: 8px 12px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-size: 1.2rem;
            /*transition: all 0.2s ease;*/
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /*.menu-trigger:hover {*/
        /*    background: #e2e8f0;*/
        /*    color: #475569;*/
        /*}*/

        .dropdown-menu {
            position: absolute;
            right: 0;
            top: 45px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            min-width: 180px;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
        }

        .dropdown-menu.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-menu .btn {
            width: 100%;
            justify-content: flex-start;
            border-radius: 0;
            padding: 12px 16px;
        }

        .dropdown-menu .btn:first-child {
            border-radius: 12px 12px 0 0;
        }

        .dropdown-menu .btn:last-child {
            border-radius: 0 0 12px 12px;
        }

        .dropdown-menu form {
            display: block;
            margin: 0;
        }

        .btn-logout {
            background: #f1f5f9;
            color: #ef4444;
            padding: 10px 18px;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.95rem;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background: #fee2e2;
            transform: translateY(-2px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
            }

            .page-header h1 {
                justify-content: center;
                font-size: 1.5rem;
            }

            .category-item {
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }

            .category-actions {
                justify-content: center;
            }

            .child-category {
                margin-left: 20px;
            }

            .btn {
                flex: 1;
                justify-content: center;
            }
        }

        /* Animation */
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

        .category-item {
            animation: fadeIn 0.4s ease;
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Header -->
    <div class="page-header">
        <h1>
            <i class="fas fa-layer-group"></i>
            Категории
        </h1>
        <a href="{{ route('categories.create') }}" class="btn-create">
            <i class="fas fa-plus"></i>
            Создать категорию
        </a>

        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i>
                Выйти
            </button>
        </form>
    </div>

    <!-- Category Tree -->
    <ul class="category-tree">
        @foreach($categories as $category)
            <li>
                <div class="category-item parent-category">
                    <a href="{{ route('categories.show', $category->id) }}" class="category-name">
                        {{ $category->name }}
                    </a>

                    <div class="category-actions">
                        <a href="{{ route('categories.create') }}?parent_id={{ $category->id }}"  class="btn btn-add">
                            <i class="fas fa-plus"></i>
                            Подкатегория
                        </a>

                        <button class="menu-trigger" onclick="toggleMenu(event)">
                            <i class="fas fa-ellipsis-vertical"></i>
                        </button>

                        <div class="dropdown-menu">
                            <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-edit">
                                <i class="fas fa-pen"></i>
                                Переименовать
                            </a>



                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete" >
                                    <i class="fas fa-trash"></i>
                                    Удалить
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                @if($category->children->count())
                    <ul>
                        @foreach($category->children as $child)
                            <li>
                                <div class="category-item child-category">
                                    <a href="{{ route('categories.show', $child->id) }}" class="category-name">
                                        {{ $child->name }}
                                    </a>

                                    <div class="category-actions">
                                        <button class="menu-trigger" onclick="toggleMenu(event)">
                                            <i class="fas fa-ellipsis-vertical"></i>
                                        </button>

                                        <div class="dropdown-menu">
                                            <a href="{{ route('categories.edit', $child->id) }}" class="btn btn-edit">
                                                <i class="fas fa-pen"></i>
                                                Переименовать
                                            </a>

                                            <a href="{{ route('categories.showMoveForm', $child->id) }}" class="btn btn-move">
                                                <i class="fas fa-pen"></i>
                                                Переместить
                                            </a>

                                            <form action="{{ route('categories.destroy', $child->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-delete" >
                                                    <i class="fas fa-trash"></i>
                                                    Удалить
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @endforeach
    </ul>
</div>

<script>
    // Toggle dropdown menu
    function toggleMenu(event) {
        event.stopPropagation();
        const button = event.currentTarget;
        const menu = button.nextElementSibling;

        // Close all other menus
        document.querySelectorAll('.dropdown-menu').forEach(m => {
            if (m !== menu) {
                m.classList.remove('active');
            }
        });

        // Toggle current menu
        menu.classList.toggle('active');
    }

    // Close menu when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.category-actions')) {
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                menu.classList.remove('active');
            });
        }
    });

    // Prevent category link from being triggered when clicking on actions
    document.querySelectorAll('.category-actions').forEach(actions => {
        actions.addEventListener('click', function(event) {
            event.stopPropagation();
        });
    });
</script>
</body>

