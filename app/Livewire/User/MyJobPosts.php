<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\Jab;
use Illuminate\Support\Facades\Auth;

class MyJobPosts extends Component
{
    public $editingJobId;
    public $title, $description, $job_type, $start_date, $end_date, $wage;

    public $jobTypes = ['Harvesting', 'Planting', 'Irrigation', 'Weeding', 'Other'];

    protected $rules = [
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'job_type' => 'required|string|max:255',
        'start_date' => 'required|date',
        'end_date' => 'nullable|date|after_or_equal:start_date',
        'wage' => 'required|numeric|min:0',
    ];

    public function edit(Jab $job)
    {
        $this->editingJobId = $job->id;
        $this->title = $job->title;
        $this->description = $job->description;
        $this->job_type = $job->job_type;
        $this->start_date = $job->start_date;
        $this->end_date = $job->end_date;
        $this->wage = $job->wage;
    }

    public function update()
    {
        $this->validate();

        $job = Job::findOrFail($this->editingJobId);

        $job->update([
            'title' => $this->title,
            'description' => $this->description,
            'job_type' => $this->job_type,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'wage' => $this->wage,
        ]);

        session()->flash('message', 'Job updated successfully!');
        $this->resetEditing();
    }

    public function delete(Jab $job)
    {
        $job->delete();
        session()->flash('message', 'Job deleted successfully!');
    }

    public function resetEditing()
    {
        $this->editingJobId = null;
        $this->reset(['title','description','job_type','start_date','end_date','wage']);
    }

    public function render()
    {
        $jobs = Jab::where('user_id', Auth::id())->latest()->get();

        return view('livewire.user.my-job-posts', compact('jobs'))->layout('layouts.app');
    }
}
