<?php

namespace App\Http\Controllers;

use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SearchController extends Controller
{
    public function __invoke()
    {
        $works = Work::query()
                ->with(['employer', 'tags'])
                ->where('title', 'LIKE', '%'.request('q').'%')->get();
        
        return view('results', ['works' => $works]);
    }
}
