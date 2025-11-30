<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;   

class TodoController extends Controller
{
    public function show()
    {
        // DB から全件取得
        $list_info = Todo::all();

        // Blade に渡す
        return view('home', compact('list_info'));
        // または return view('home', ['list_info' => $list_info]);
    }

    public function add(Request $request)
    {
        $list_text = $request->list_text;

        $todo = new Todo();
        $todo->content = $list_text;
        if ($request->deadline) {
        $todo->deadline = str_replace('T', ' ', $request->deadline);
        }
        $todo->save();
        return self::show();
    }

    public function create()
    {
        return view('todo_form');
    }

    public function store(Request $request)
    {
        $todo = new Todo();
        $todo->content = $request->input('content');
        $todo->save();

        return redirect('/todos/create')->with('success', 'メモを追加しました！');
    }

    public function delete($id)
    {
        Todo::where('id', $id)->delete();
        return redirect('/');
    }

    public function getEdit($edit_id)
    {
        $todo = Todo::find($edit_id);

        if (!$todo) {
        return redirect('/')->with('error', 'データが存在しません');
        }

        return view('edit', compact('todo'));
    }
    
    public function update(Request $request)
    {
        $edit_id = $request->edit_id;
        $todo = Todo::find($edit_id);

        if (!$todo) {
            return redirect('/')->with('error', 'データが存在しません');
        }

        $todo->content = $request->edit_list;

        if ($request->edit_deadline) {
        $todo->deadline = str_replace('T', ' ', $request->edit_deadline);
        }
        else {
        $todo->deadline = null;
        }

        $todo->save();

        return self::show();
    }

    public function sortByDeadline()
    {
       // 現在の順序をセッションから取得（なければ asc）
        $currentOrder = session('deadline_order', 'asc');

    // 次に使う順序を決める（asc → desc、desc → asc）
        $nextOrder = $currentOrder === 'asc' ? 'desc' : 'asc';

    // 並び替え
        $todos = Todo::orderBy('deadline', $currentOrder)->get();

    // 今回使用した順序をセッションへ保存（次回反転させるため）
        session(['deadline_order' => $nextOrder]);

        return view('home', [
            'list_info' => $todos,
    ]);
    }

    public function search(Request $request)
    {
        $keyword = $request->input('keyword');

    // キーワードが入力されている場合
        if (!empty($keyword)) {
            $todos = Todo::where('content', 'like', '%' . $keyword . '%')
                     ->orderBy('deadline', 'asc')
                     ->get();
        }
        else {
        // 未入力なら全件表示
        $todos = Todo::orderBy('deadline', 'asc')->get();
        }

        return view('home', ['list_info' => $todos]);
    }

    public function searchByDeadline(Request $request)
    {
        $start = $request->input('start_date');
        $end = $request->input('end_date');

    // クエリを作成
        $query = Todo::query();

        if ($start) {
            $query->where('deadline', '>=', $start);
        }

        if ($end) {
        $query->where('deadline', '<=', $end);
        }

        $list_info = $query->orderBy('deadline', 'asc')->get();

        return view('home', ['list_info' => $list_info]);
    }

}
