<?php

namespace App\Http\Controllers;

use App\Models\Work;
use App\Http\Requests\StoreWorkRequest;
use App\Http\Requests\UpdateWorkRequest;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use stdClass;

class WorkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $works = [
        //     (object) [
        //         'id' => 1,
        //         'employer_id' => 1,
        //         'title' => 'Senior Laravel Developer',
        //         'salary' => '$80,000 - $100,000',
        //         'location' => 'New York, NY',
        //         'schedule' => 'Full Time',
        //         'url' => 'https://example.com/jobs/laravel-developer',
        //         'featured' => true,

        //         'tags' => [
        //             (object) ['id' => 1, 'name' => 'Laravel'],
        //             (object) ['id' => 2, 'name' => 'PHP'],
        //             (object) ['id' => 3, 'name' => 'Backend'],
        //         ],
        //     ],

        //     (object) [
        //         'id' => 2,
        //         'employer_id' => 2,
        //         'title' => 'Frontend Developer',
        //         'salary' => '$70,000 - $90,000',
        //         'location' => 'Remote',
        //         'schedule' => 'Full Time',
        //         'url' => 'https://example.com/jobs/frontend-developer',
        //         'featured' => false,

        //         'tags' => [
        //             (object) ['id' => 4, 'name' => 'React'],
        //             (object) ['id' => 5, 'name' => 'JavaScript'],
        //             (object) ['id' => 6, 'name' => 'Frontend'],
        //         ],
        //     ],

        //     (object) [
        //         'id' => 3,
        //         'employer_id' => 1,
        //         'title' => 'Backend PHP Developer',
        //         'salary' => '$65,000 - $85,000',
        //         'location' => 'London, UK',
        //         'schedule' => 'Part Time',
        //         'url' => 'https://example.com/jobs/php-developer',
        //         'featured' => false,

        //         'tags' => [
        //             (object) ['id' => 7, 'name' => 'PHP'],
        //             (object) ['id' => 8, 'name' => 'MySQL'],
        //             (object) ['id' => 9, 'name' => 'API'],
        //         ],
        //     ],
        // ];
        // dd($works);

        // Log::debug($works);
        $works = Work::latest()->with(['employer', 'tags'])->get()->groupBy('featured');

        return view('works.index', [
            'works' => $works[0],
            'featuredWorks' => $works[1],
            'tags' => Tag::all(),
        ]);

        // return view('works.index', [
        //     'works' => $works,
        //     'tags' => Tag::all(),
        // ]);
    }

   
    public function create()
    {
        return view('works.create');
    }

   
    public function store(Request $request)
    {
        Log::debug($request);
        $attributes = $request->validate([
            'title' => ['required'],
            'salary' => ['required'],
            'location' => ['required'],
            'schedule' => ['required', Rule::in(['Part Time', 'Full Time'])],
            'url' => ['required', 'active_url'],
            'tags' => ['nullable'],
        ]);

        $attributes['featured'] = $request->has('featured');

        $work = Auth::user()->employer->work()->create(Arr::except($attributes, 'tags'));

        if ($attributes['tags'] ?? false) {
            foreach (explode(',', $attributes['tags']) as $tag) {
                $work->tag($tag);
            }
        }

        return redirect('/');
    }


    public function show(Work $work)
    {
        //
    }

    
    public function edit(Work $work)
    {
        //
    }

    
    public function update(UpdateWorkRequest $request, Work $work)
    {
        //
    }

    
    public function destroy(Work $work)
    {
        //
    }
}
