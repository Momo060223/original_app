<!doctype html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todoリスト|編集</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container">
    <div class="list_area">
        <div class="list_form">
            <h2>仕事を編集</h2>
            <form action="{{ url('/update') }}" method="post">
                @csrf
                <input type="hidden" name="edit_id" value="{{ $todo->id }}">
                
                <label for="edit_list">仕事内容:</label>
                <input class="list_text" type="text" name="edit_list" value="{{ $todo->content }}">

                <label for="edit_deadline">締め切り:</label>
                <input type="datetime-local" name="edit_deadline" value="{{ $todo->deadline ? str_replace(' ', 'T', $todo->deadline) : '' }}">

                <input type="submit" value="更新">
            </form>
        </div>
    </div>
</div>
</body>
</html>
