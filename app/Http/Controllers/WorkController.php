<?php

namespace App\Http\Controllers;

use App\Models\Work;
use App\Http\Requests\StoreWorkRequest;
use App\Http\Requests\UpdateWorkRequest;
use App\Models\Tag;
use Illuminate\Support\Facades\Log;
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
        $works = Work::all()->groupBy('featured');

        return view('works.index', [
            'featuredWorks' => $works[0],
            'works' => $works[1],
            'tags' => Tag::all(),
        ]);

        // return view('works.index', [
        //     'works' => $works,
        //     'tags' => Tag::all(),
        // ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWorkRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Work $work)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Work $work)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateWorkRequest $request, Work $work)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Work $work)
    {
        //
    }
}
