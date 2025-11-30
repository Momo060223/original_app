<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <title>Todo追加</title>
</head>
<body>
    <h1>Todoの追加</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="/todos/store" method="POST">
        @csrf
        <input type="text" name="content" placeholder="仕事メモを入力" required>
        <button type="submit">追加</button>
    </form>
</body>
</html>
