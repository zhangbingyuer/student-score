<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ScoreController extends Controller
{
    private $scores;

    public function __construct()
    {
        // 初始化数据，如果没有在 session 中则创建
        if (!session()->has('scores')) {
            $this->scores = [
                ['id' => 1, 'name' => 'zhang1', 'score' => 67],
                ['id' => 2, 'name' => 'zhang2', 'score' => 68],
                ['id' => 3, 'name' => 'zhang3', 'score' => 69],
                ['id' => 4, 'name' => 'zhang4', 'score' => 70],
                ['id' => 5, 'name' => 'zhang5', 'score' => 71],
                ['id' => 6, 'name' => 'zhang6', 'score' => 72],
                ['id' => 7, 'name' => 'li4', 'score' => 80],
                ['id' => 8, 'name' => 'wang5', 'score' => 83],
                ['id' => 9, 'name' => 'zhang7', 'score' => 73],
                ['id' => 10, 'name' => 'zhang8', 'score' => 74],
                ['id' => 11, 'name' => 'zhang9', 'score' => 75],
                ['id' => 12, 'name' => 'zhang10', 'score' => 76],
                ['id' => 13, 'name' => 'wang6', 'score' => 84],
                ['id' => 14, 'name' => 'wang7', 'score' => 85],
                ['id' => 15, 'name' => 'zhang11', 'score' => 77],
                ['id' => 16, 'name' => 'zhang12', 'score' => 78],
                ['id' => 17, 'name' => 'li5', 'score' => 81],
                ['id' => 18, 'name' => 'wang8', 'score' => 86],
                ['id' => 19, 'name' => 'zhang13', 'score' => 79],
                ['id' => 20, 'name' => 'wang9', 'score' => 87],
            ];
            session()->put('scores', $this->scores);
        } else {
            $this->scores = session('scores');
        }
    }

    public function index(Request $request)
    {
        $search = $request->input('search');
        $page = $request->input('page', 1);
        $perPage = 8;

        // 直接从 session 获取最新数据
        $currentScores = session('scores', []);

        // 过滤数据
        $filteredScores = $currentScores;
        if ($search) {
            $filteredScores = array_filter($currentScores, function($score) use ($search) {
                return stripos($score['name'], $search) !== false;
            });
        }

        // 分页
        $total = count($filteredScores);
        $offset = ($page - 1) * $perPage;
        $paginatedScores = array_slice($filteredScores, $offset, $perPage);

        $scores = collect($paginatedScores);

        return view('scores', compact('scores', 'search', 'page', 'total', 'perPage'));
    }

    public function create()
    {
        return view('create-score');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'score' => 'required|integer|min:0|max:100'
        ]);

        // 获取当前 scores 数据
        $currentScores = session('scores', []);

        // 生成新的 ID
        $newId = !empty($currentScores) ? max(array_column($currentScores, 'id')) + 1 : 1;

        $newScore = [
            'id' => $newId,
            'name' => $validated['name'],
            'score' => $validated['score']
        ];

        // 添加新数据
        $currentScores[] = $newScore;

        // 保存到 session
        session()->put('scores', $currentScores);

        // 更新当前实例的 scores
        $this->scores = $currentScores;

        return redirect('/scores')->with('success', '成绩添加成功！');
    }

    public function edit($id)
    {
        // 直接从 session 获取最新数据
        $currentScores = session('scores', []);
        $score = collect($currentScores)->firstWhere('id', $id);

        if (!$score) {
            return redirect('/scores')->with('error', '成绩不存在！');
        }

        return view('edit-score', compact('score'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'score' => 'required|integer|min:0|max:100'
        ]);

        // 直接从 session 获取最新数据
        $currentScores = session('scores', []);

        // 找到要更新的记录的索引
        $found = false;
        foreach ($currentScores as $index => $score) {
            if ($score['id'] == $id) {
                $currentScores[$index] = [
                    'id' => $id,
                    'name' => $validated['name'],
                    'score' => $validated['score']
                ];
                $found = true;
                break;
            }
        }

        if (!$found) {
            return redirect('/scores')->with('error', '成绩不存在！');
        }

        session()->put('scores', $currentScores);

        return redirect('/scores')->with('success', '成绩更新成功！');
    }

    public function destroy($id)
    {
        // 直接从 session 获取最新数据
        $currentScores = session('scores', []);

        // 找到并删除记录
        $found = false;
        foreach ($currentScores as $index => $score) {
            if ($score['id'] == $id) {
                unset($currentScores[$index]);
                $found = true;
                break;
            }
        }

        if (!$found) {
            return redirect('/scores')->with('error', '成绩不存在！');
        }

        // 重新索引数组
        $currentScores = array_values($currentScores);
        session()->put('scores', $currentScores);

        return redirect('/scores')->with('success', '成绩删除成功！');
    }
}
