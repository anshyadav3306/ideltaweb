<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\ClassLevel;
use App\Models\Stream;
use App\Support\SubjectSearch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SubjectCatalogueController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->filters($request);
        $subjects = $this->catalogue($filters)
            ->orderBy('class_levels.sort')->orderBy('boards.name')->orderBy('subjects.name')
            ->distinct()->select([
                'subjects.id as subject_id', 'subjects.name as subject_name',
                'class_levels.id as class_id', 'class_levels.name as class_name',
                'boards.id as board_id', 'boards.name as board_name',
                'streams.id as stream_id', 'streams.name as stream_name',
                'class_levels.sort as class_sort',
            ])->paginate(24)->withQueryString();

        return view('subjects.index', [
            'subjects' => $subjects, 'filters' => $filters,
            'boards' => Board::query()->orderBy('name')->get(),
            'classes' => ClassLevel::query()->orderBy('sort')->get(),
            'streams' => Stream::query()->orderBy('name')->get(),
        ]);
    }

    public function suggestions(Request $request): JsonResponse
    {
        $filters = $this->filters($request);
        if (trim($filters['q'] ?? '') === '') return response()->json([]);

        return response()->json($this->catalogue($filters)
            ->distinct()->orderBy('subjects.name')->limit(8)
            ->pluck('subjects.name')->values());
    }

    private function filters(Request $request): array
    {
        return $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'board' => ['nullable', 'integer', 'exists:boards,id'],
            'class' => ['nullable', 'integer', 'exists:class_levels,id'],
            'stream' => ['nullable', 'integer', 'exists:streams,id'],
        ]);

    }

    private function catalogue(array $filters)
    {
        $query = DB::table('subject_class')
            ->join('subjects', 'subjects.id', '=', 'subject_class.subject_id')
            ->join('class_levels', 'class_levels.id', '=', 'subject_class.class_level_id')
            ->leftJoin('boards', 'boards.id', '=', 'subject_class.board_id')
            ->leftJoin('streams', 'streams.id', '=', 'subject_class.stream_id')
            ->where(fn ($q) => $q->where('class_levels.group', '!=', 'school')->orWhereNotNull('subject_class.board_id'))
            ->when($filters['board'] ?? null, fn ($q, $id) => $q->where('boards.id', $id))
            ->when($filters['class'] ?? null, fn ($q, $id) => $q->where('class_levels.id', $id))
            ->when($filters['stream'] ?? null, fn ($q, $id) => $q->where(fn ($s) => $s->whereNull('streams.id')->orWhere('streams.id', $id)));

        SubjectSearch::apply($query, $filters['q'] ?? null);

        return $query;
    }
}
