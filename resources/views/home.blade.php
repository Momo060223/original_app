<!doctype html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>to do list</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container">

    <div class="list_area">

        <!-- 追加フォーム -->
        <div class="list_form">
            <h2>仕事を追加</h2>

            <div class="add_area">
                <form action="/add" method="post">
                    @csrf
                    <input class="list_text" type="text" name="list_text" placeholder="仕事を入力">

                    <label for="deadline">締め切り:</label>
                    <input type="datetime-local" name="deadline" id="deadline">

                    <input type="submit" value="追加">
                </form>
            </div>

            <!-- 締め切り順検索 -->
            <div class="deadline_area">
                <h2>締め切りを検索</h2>
                <form action="/sort/deadline" method="get">
                    <button type="submit">締め切り順に並び替え</button>
                </form>
                <form action="/search/deadline" method="get">
                    <label for="start_date">締め切り開始:</label>
                    <input type="datetime-local" name="start_date">
                    <label for="end_date">締め切り終了:</label>
                    <input type="datetime-local" name="end_date">
                    <button type="submit">締め切りを検索</button>
                </form>
            </div>

            <!-- キーワード検索 -->
            <div class="search_area">
                <h2>キーワード検索</h2>
                <form action="/search" method="get">
                    <input type="text" name="keyword" placeholder="キーワードを検索">
                    <button type="submit">検索</button>
                </form>
            </div>
        </div>

        <!-- 表示エリア -->
        <div class="list_show">
            @if ($list_info->isEmpty())
                <p>該当するデータがありません。</p>
            @else
                @foreach($list_info as $todo)
                    <div class="list_item">
                        <div class="item_content">
                            <div class="deadline_text">締め切り：{{ $todo->deadline ?? '未設定' }}</div>
                            <div class="created_at">作成：{{ $todo->created_at }}</div>
                        </div>

                        <div class="list_title">{{ $todo->content }}</div>

                        <div class="btn_area">
                            <form class="edit_form" action="/edit/{{ $todo->id }}">
                                <input type="submit" value="編集">
                            </form>
                            <form class="del_area" action="/delete/{{ $todo->id }}" method="post">
                                @csrf
                                <input type="submit" value="削除">
                            </form>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

    </div>
</div>
</body>
</html>
