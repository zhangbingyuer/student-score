<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>学生成绩表</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 20px;
        }
        .search-box {
            flex: 1;
            max-width: 400px;
        }
        .search-box input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        .btn-add {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s;
        }
        .btn-add:hover {
            background: #218838;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #007bff;
            color: white;
            font-weight: bold;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .btn-edit {
            background: #ffc107;
            color: #333;
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            margin-right: 5px;
            transition: background 0.3s;
        }
        .btn-edit:hover {
            background: #e0a800;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s;
        }
        .btn-delete:hover {
            background: #c82333;
        }
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 20px;
            gap: 10px;
        }
        .pagination a {
            padding: 8px 12px;
            text-decoration: none;
            border: 1px solid #ddd;
            color: #007bff;
            transition: all 0.3s;
        }
        .pagination a:hover {
            background: #007bff;
            color: white;
        }
        .pagination .current {
            padding: 8px 12px;
            background: #007bff;
            color: white;
            border: 1px solid #007bff;
            text-decoration: none;
        }
        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
        }
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>byzhang's 学生成绩表</h1>

        @if(session('success'))
            <div class="message success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="message error">
                {{ session('error') }}
            </div>
        @endif

        <div class="controls">
            <div class="search-box">
                <form action="/scores" method="GET">
                    <input type="text" name="search" placeholder="搜索姓名..." value="{{ $search }}">
                </form>
            </div>
            <a href="/scores/create" class="btn-add">添加</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>姓名</th>
                    <th>成绩</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($scores as $score)
                    <tr>
                        <td>{{ $score['id'] }}</td>
                        <td>{{ $score['name'] }}</td>
                        <td>{{ $score['score'] }}</td>
                        <td>
                            <a href="/scores/{{ $score['id'] }}/edit" class="btn-edit">编辑</a>
                            <form action="/scores/{{ $score['id'] }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete" onclick="return confirm('确定要删除这条记录吗？')">删除</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if($total > $perPage)
            <div class="pagination">
                @if($page > 1)
                    <a href="/scores?page={{ $page - 1 }}{{ $search ? '&search=' . $search : '' }}">上一页</a>
                @endif

                @php
                    $startPage = max(1, $page - 2);
                    $endPage = min(ceil($total / $perPage), $page + 2);
                    if ($endPage - $startPage < 4) {
                        if ($startPage == 1) {
                            $endPage = min(ceil($total / $perPage), $startPage + 4);
                        } else {
                            $startPage = max(1, $endPage - 4);
                        }
                    }
                @endphp

                @for($i = $startPage; $i <= $endPage; $i++)
                    <a href="/scores?page={{ $i }}{{ $search ? '&search=' . $search : '' }}"
                       @if($i == $page) class="current" @endif>
                        {{ $i }}
                    </a>
                @endfor

                @if($page < ceil($total / $perPage))
                    <a href="/scores?page={{ $page + 1 }}{{ $search ? '&search=' . $search : '' }}">下一页</a>
                @endif
            </div>
        @endif
    </div>
</body>
</html>
