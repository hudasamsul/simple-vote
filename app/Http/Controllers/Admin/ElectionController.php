<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ElectionService;
use App\Http\Requests\Election\StoreElectionRequest;
use App\Models\Election;
use App\Http\Requests\Election\UpdateElectionRequest;
use Illuminate\Http\Request;

class ElectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(
        protected ElectionService $electionService
    ) {}

    public function index()
    {
        //
        $elections = $this->electionService->getAll();

        return view('admin.elections.index', compact('elections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.elections.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreElectionRequest $request)
    {
        //
        $this->electionService->store($request->validated());

        return redirect()
            ->route('admin.elections.index')
            ->with('success', 'Election berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Election $election)
    {
        //
        return view('admin.elections.edit', compact('election'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateElectionRequest $request, Election $election)
    {
        //
        $this->electionService->update($election, $request->validated());

        return redirect()
            ->route('admin.elections.index')
            ->with('success', 'Election berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Election $election)
    {
        //
        $this->electionService->delete($election);

        return redirect()
            ->route('admin.elections.index')
            ->with('success', 'Election berhasil dihapus.');
    }

    public function activate(Election $election)
    {
        $this->electionService->activate($election);

        return redirect()
            ->route('admin.elections.index')
            ->with('success', 'Election berhasil diaktifkan.');
    }
}
